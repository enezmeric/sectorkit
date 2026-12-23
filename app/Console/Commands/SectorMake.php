<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

#[Signature('sector:make {name : Folder name, for example "barber" or "law-firm"}')]
#[Description('Create the starting files of a new sector pack')]
class SectorMake extends Command
{
    public function handle(): int
    {
        $name = $this->argument('name');

        if (! preg_match('/^[a-z0-9-]+$/', $name)) {
            $this->components->error('Use lowercase letters, numbers and dashes only.');

            return self::FAILURE;
        }

        $target = config('sector.path')."/{$name}";

        if (File::exists($target)) {
            $this->components->error("The sector pack [{$name}] already exists.");

            return self::FAILURE;
        }

        File::copyDirectory(base_path('stubs/sector'), $target);
        File::replaceInFile('{{ title }}', Str::headline($name), "{$target}/sector.php");

        $this->components->info("Created [sectors/{$name}].");
        $this->components->bulletList([
            "Set SECTOR={$name} in .env",
            'Edit sector.php, content.php and public/theme.css',
            'Run php artisan migrate:fresh && php artisan sector:install to see it (this erases the current site content)',
        ]);

        return self::SUCCESS;
    }
}
