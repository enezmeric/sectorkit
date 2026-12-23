<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Tests\TestCase;

class DemoLoginTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.url' => 'http://localhost:8000', 'sector.admin.email' => null, 'sector.admin.password' => null]);
        $this->app['env'] = 'local';
        // Laravel skips the form token only when the environment is called "testing".
        $this->withoutMiddleware(PreventRequestForgery::class);
    }

    private function install(): void
    {
        $this->artisan('sector:install', ['--no-demo' => true, '--no-interaction' => true])->assertSuccessful();
    }

    private function signIn(array $server = [], string $host = 'http://localhost:8000')
    {
        return $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1', ...$server])->post("{$host}/admin/login", ['email' => 'admin', 'password' => 'admin']);
    }

    public function test_trial_login_works_on_your_own_computer(): void
    {
        $this->install();

        $this->get('http://localhost:8000/admin/login')->assertSee('<strong>admin</strong>', false);
        $this->signIn()->assertSessionHasNoErrors();
        $this->assertAuthenticated();
        $this->get('http://localhost:8000/admin')->assertOk()->assertSee('trial login');
    }

    public function test_trial_account_is_not_created_on_a_real_site(): void
    {
        config(['app.url' => 'https://clinic.example']);
        $this->install();
        $this->app['env'] = 'production';
        config(['app.url' => 'http://localhost']);
        $this->install();

        $this->assertSame(0, User::query()->count());
    }

    public function test_trial_login_is_refused_anywhere_else(): void
    {
        $this->install();

        $this->signIn(['REMOTE_ADDR' => '192.168.1.20'])->assertSessionHasErrors('email');
        $this->signIn(['HTTP_X_FORWARDED_FOR' => '203.0.113.5'])->assertSessionHasErrors('email');
        $this->signIn(host: 'http://my-tunnel.example')->assertSessionHasErrors('email');

        $this->app['env'] = 'production';
        $this->signIn()->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->get('http://localhost:8000/admin/login')->assertDontSee('<strong>admin</strong>', false);
    }

    public function test_an_open_trial_session_stops_when_the_site_goes_live(): void
    {
        $this->install();
        $this->actingAs(User::query()->firstOrFail());
        $this->get('http://localhost:8000/admin')->assertOk();

        $this->app['env'] = 'production';
        $this->get('http://localhost:8000/admin')->assertForbidden();
    }

    public function test_setting_your_own_email_ends_the_trial_login(): void
    {
        $this->install();
        $this->signIn();
        $this->put('http://localhost:8000/admin/account', [
            'name' => 'Owner', 'email' => 'owner@example.com', 'locale' => 'en', 'current_password' => 'admin',
            'password' => 'my own long secret', 'password_confirmation' => 'my own long secret',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('users', ['email' => 'admin']);
        $this->get('http://localhost:8000/admin')->assertOk()->assertDontSee('trial login');
    }

    public function test_admin_command_creates_an_admin_and_removes_the_trial_account(): void
    {
        $this->install();

        $this->artisan('sector:admin')
            ->expectsQuestion('Admin email', 'owner@example.com')
            ->expectsQuestion('Admin password (at least 10 characters)', 'my own long secret')
            ->assertSuccessful();

        $this->assertSame(['owner@example.com'], User::query()->pluck('email')->all());
        $this->assertTrue(password_verify('my own long secret', User::query()->value('password')));
    }
}
