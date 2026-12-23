<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

#[Signature('sector:publish')]
#[Description('Copy the public files of the active sector pack to public/sector')]
class SectorPublish extends Command
{
    public function handle(): int
    {
        File::deleteDirectory(public_path('sector'));
        File::copyDirectory(sector()->path('public'), public_path('sector'));
        $this->components->info('Published the ['.sector()->name.'] sector pack.');

        return self::SUCCESS;
    }
}
