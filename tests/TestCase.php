<?php

namespace Tests;

use App\Models\User;
use App\Support\Sector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected string $sector = 'doctor';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        // Test this pack whatever .env says, and leave the files of the local site alone.
        config(['sector.active' => $this->sector, 'sector.public' => sys_get_temp_dir().'/sectorkit-public']);
        app()->forgetInstance(Sector::class);
        View::replaceNamespace('sector', config('sector.path')."/{$this->sector}/views");

        Lang::addPath(config('sector.path')."/{$this->sector}/lang");
        Lang::setLoaded([]);

        // A Monday morning, before opening time.
        $this->travelTo('2027-06-07 07:00');
        $this->artisan('sector:install', ['--no-admin' => true, '--no-interaction' => true])->assertSuccessful();
    }

    protected function admin(array $attributes = []): User
    {
        $user = new User(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'correct horse battery', ...$attributes]);
        $user->is_admin = true;
        $user->save();

        return $user->fresh();
    }
}
