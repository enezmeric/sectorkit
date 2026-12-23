<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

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
