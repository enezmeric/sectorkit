<?php

namespace Tests;

use App\Models\User;
use App\Support\Sector;
use Illuminate\Database\Eloquent\Model;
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

    /**
     * Id of a demo record. Not 1 on MySQL or PostgreSQL: their id counters
     * keep counting when the transaction around a test is rolled back.
     *
     * @param  class-string<Model>  $model
     */
    protected function demoId(string $model, int $skip = 0): int
    {
        return $model::query()->orderBy('id')->skip($skip)->value('id');
    }

    protected function admin(array $attributes = []): User
    {
        $user = new User(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'correct horse battery', ...$attributes]);
        $user->is_admin = true;
        $user->save();

        return $user->fresh();
    }
}
