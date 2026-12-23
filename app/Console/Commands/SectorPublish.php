<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

#[Signature('sector:publish')]
#[Description('Copy the public files of the active sector pack to the web folder')]
class SectorPublish extends Command
{
    public function handle(): int
    {
        File::deleteDirectory(config('sector.public'));
        File::copyDirectory(sector()->path('public'), config('sector.public'));
        $this->components->info('Published the ['.sector()->name.'] sector pack.');

        return self::SUCCESS;
    }
}
