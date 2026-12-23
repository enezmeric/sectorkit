<?php

namespace Tests\Feature;

use App\Models\TeamMember;
use App\Support\Sector;
use App\Support\Settings;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class SectorPackTest extends TestCase
{
    private string $path;

    protected function setUp(): void
    {
        parent::setUp();
        $this->path = sys_get_temp_dir().'/sectorkit-'.bin2hex(random_bytes(6));
        File::makeDirectory($this->path);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->path);
        parent::tearDown();
    }

    private function useNewPack(string $name): void
    {
        config(['sector.path' => $this->path]);
        $this->artisan('sector:make', ['name' => $name])->assertSuccessful();

        config(['sector.active' => $name]);
        app()->forgetInstance(Sector::class);
        View::replaceNamespace('sector', "{$this->path}/{$name}/views");
    }

    public function test_a_new_pack_works_without_any_view_of_its_own(): void
    {
        $this->useNewPack('barber');

        foreach (['services', 'team_members', 'posts', 'faqs', 'pages', 'working_hours', 'settings'] as $table) {
            DB::table($table)->delete();
        }
        app(Settings::class)->flush();
        $content = require sector()->path('content.php');
        app(Settings::class)->put($content['settings']);
        TeamMember::query()->create($content['team'][0]);

        foreach (['/en', '/tr', '/en/services', '/en/team/deniz-ornek', '/tr/iletisim', '/en/appointment', '/sitemap.xml', '/llms.txt'] as $path) {
            $this->get($path)->assertOk();
        }

        $this->get('/en')->assertSee('Demo Business')->assertDontSee('Doctors')->assertDontSee('112');
    }

    public function test_booking_disappears_when_a_pack_does_not_use_it(): void
    {
        $this->useNewPack('museum');
        File::replaceInFile("['appointments']", '[]', "{$this->path}/museum/sector.php");
        app()->forgetInstance(Sector::class);

        $this->get('/en')->assertOk()->assertDontSee('Book an appointment');
        $this->get('/en/appointment')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/en/appointment');
        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertDontSee('/admin/appointments');
    }

    public function test_a_pack_name_cannot_leave_the_folder(): void
    {
        $this->artisan('sector:make', ['name' => '../evil'])->assertFailed();
        $this->expectException(\InvalidArgumentException::class);
        new Sector('../config');
    }

    public function test_both_languages_have_the_same_keys(): void
    {
        foreach (['site', 'admin', 'mail'] as $file) {
            $this->assertSame(
                array_keys(Arr::dot(require lang_path("en/{$file}.php"))),
                array_keys(Arr::dot(require lang_path("tr/{$file}.php"))),
                $file,
            );
        }
    }
}
