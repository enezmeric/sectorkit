<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class SectorUseTest extends TestCase
{
    private string $folder;

    protected function setUp(): void
    {
        parent::setUp();
        $this->folder = sys_get_temp_dir().'/sectorkit-env-'.bin2hex(random_bytes(6));
        File::makeDirectory($this->folder);
        File::put("{$this->folder}/.env", "APP_NAME=Test\nSECTOR=doctor\nLAST=1\n");
        $this->app->useEnvironmentPath($this->folder);
        $this->app->loadEnvironmentFrom('.env');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->folder);
        parent::tearDown();
    }

    public function test_it_switches_the_pack_and_keeps_the_admin(): void
    {
        $this->admin();
        $this->post('/en/appointment', ['team_member_id' => $this->demoId(TeamMember::class), 'time' => '2027-06-08 10:00', 'name' => 'A', 'phone' => '+90 555 111 22 33', 'consent' => '1']);
        $this->assertDatabaseCount('appointment_holds', 6);

        $this->artisan('sector:use', ['name' => 'barber', '--force' => true])->assertSuccessful();

        $this->assertSame("APP_NAME=Test\nSECTOR=barber\nLAST=1\n", File::get("{$this->folder}/.env"));
        $this->assertDatabaseEmpty('appointments');
        $this->assertDatabaseEmpty('appointment_holds');
        $this->assertDatabaseHas('team_members', ['name' => 'Selin Aras']);
        $this->assertSame(1, User::query()->count());
        $this->assertFileExists(config('sector.public').'/fonts/OFL.txt');
    }

    public function test_it_asks_before_it_erases_anything(): void
    {
        $this->artisan('sector:use', ['name' => 'barber'])
            ->expectsConfirmation('This erases the services, team, texts, settings, appointments and messages of this site. Continue?', 'no')
            ->assertFailed();

        $this->assertStringContainsString('SECTOR=doctor', File::get("{$this->folder}/.env"));
        $this->assertDatabaseMissing('team_members', ['name' => 'Selin Aras']);
    }

    public function test_an_unknown_pack_changes_nothing(): void
    {
        $this->artisan('sector:use', ['name' => 'spaceship', '--force' => true])->assertFailed();
        $this->assertDatabaseHas('settings', ['key' => 'name']);
    }

    public function test_older_appointments_keep_their_time_after_the_update(): void
    {
        // Rolling migrations back is DDL, which commits the transaction
        // RefreshDatabase wraps this test in on MySQL. End that transaction
        // on purpose and leave a freshly migrated, empty database behind,
        // so the next test starts from the same place on every database.
        DB::commit();

        try {
            // Back to before appointment_holds existed.
            $since = count(array_filter(glob(database_path('migrations/*.php')), fn (string $file) => basename($file) >= '2026_12_24'));
            $this->artisan('migrate:rollback', ['--step' => $since])->assertSuccessful();
            $team = $this->demoId(TeamMember::class);
            $row = ['team_member_id' => $team, 'name' => 'A', 'phone' => '1', 'locale' => 'en', 'consented_at' => now(), 'starts_at' => '2027-06-08 10:00:00', 'ends_at' => '2027-06-08 10:30:00'];
            DB::table('appointments')->insert([
                [...$row, 'reference' => 'AAAA1111', 'status' => 'confirmed', 'slot_key' => "{$team}|2027-06-08 10:00"],
                [...$row, 'reference' => 'BBBB2222', 'status' => 'cancelled', 'slot_key' => null],
            ]);
            $this->artisan('migrate')->assertSuccessful();

            $this->assertSame(["{$team}|2027-06-08 10:00", "{$team}|2027-06-08 10:25"], [DB::table('appointment_holds')->min('slot_key'), DB::table('appointment_holds')->max('slot_key')]);
            $this->assertSame(2, Appointment::query()->count());
        } finally {
            $this->artisan('migrate:fresh')->assertSuccessful();
            DB::beginTransaction();
        }
    }
}
