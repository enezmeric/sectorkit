<?php

namespace App\Console\Commands;

use App\Models\Service;
use App\Support\Sector;
use App\Support\Settings;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

use function Laravel\Prompts\select;

#[Signature('sector:use {name? : Folder name inside sectors/, for example "barber"} {--force : Replace the current content without asking}')]
#[Description('Switch the site to another sector pack and load its demo content')]
class SectorUse extends Command
{
    /** Everything a pack fills or refers to. Admin accounts stay. */
    private const TABLES = ['appointment_holds', 'appointments', 'quotes', 'quote_questions', 'messages', 'closures', 'working_hours', 'pages', 'faqs', 'posts', 'team_members', 'services', 'settings'];

    public function handle(Settings $settings): int
    {
        $name = $this->argument('name') ?? ($this->input->isInteractive() ? select('Which sector pack?', Sector::available()) : null);

        if (! in_array($name, Sector::available(), true)) {
            $this->components->error('Choose one of: '.implode(', ', Sector::available()));

            return self::FAILURE;
        }

        $this->callSilently('migrate', ['--force' => true]);

        if (($settings->all() !== [] || Service::query()->exists()) && ! $this->option('force')
            && ! $this->components->confirm('This erases the services, team, texts, settings, appointments and messages of this site. Continue?')) {
            return self::FAILURE;
        }

        $this->remember($name);

        config(['sector.active' => $name]);
        $this->laravel->forgetInstance(Sector::class);
        DB::transaction(fn () => array_map(fn (string $table) => DB::table($table)->delete(), self::TABLES));
        $settings->flush();

        return $this->call('sector:install');
    }

    /** Write the choice to .env. */
    private function remember(string $name): void
    {
        $file = $this->laravel->environmentFilePath();
        $env = is_file($file) ? File::get($file) : '';
        $line = "SECTOR={$name}";

        File::put($file, preg_match('/^SECTOR=.*$/m', $env)
            ? preg_replace('/^SECTOR=.*$/m', $line, $env)
            : rtrim($env)."\n{$line}\n");

        if ($this->laravel->configurationIsCached()) {
            $this->callSilently('config:clear');
        }
    }
}
