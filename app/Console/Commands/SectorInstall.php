<?php

namespace App\Console\Commands;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\QuoteQuestion;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\User;
use App\Models\WorkingHour;
use App\Support\DemoLogin;
use App\Support\Settings;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

#[Signature('sector:install {--no-demo : Skip the demo content} {--no-admin : Do not create an admin account}')]
#[Description('Prepare the database, load the active sector pack and create the first admin')]
class SectorInstall extends Command
{
    public function handle(Settings $settings): int
    {
        $database = config('database.connections.sqlite.database');

        if (config('database.default') === 'sqlite' && $database !== ':memory:' && ! is_file($database)) {
            touch($database);
        }

        $this->call('migrate', ['--force' => true]);

        if (! is_link(public_path('storage'))) {
            $this->call('storage:link');
        }

        $this->call('sector:publish');

        if (! $this->option('no-demo')) {
            $this->loadDemo($settings);
        }

        if (! $this->option('no-admin') && User::query()->where('is_admin', true)->doesntExist()) {
            $this->createAdmin();
        }

        $this->components->info('Ready. Site: '.config('app.url').' Admin: '.route('admin.login'));

        return self::SUCCESS;
    }

    private function loadDemo(Settings $settings): void
    {
        if ($settings->all() !== [] || Service::query()->exists()) {
            $this->components->warn('This site already has content, demo content was not loaded.');

            return;
        }

        $content = require sector()->path('content.php');

        DB::transaction(function () use ($content, $settings) {
            // People first, because a service can name who offers it.
            foreach (['team' => TeamMember::class, 'services' => Service::class, 'posts' => Post::class, 'faqs' => Faq::class, 'pages' => Page::class, 'questions' => QuoteQuestion::class] as $key => $model) {
                foreach ($content[$key] ?? [] as $position => $record) {
                    foreach (array_intersect(['image', 'photo'], array_keys($record)) as $column) {
                        $record[$column] = $this->picture($record[$column]);
                    }

                    if (isset($record['by'])) {
                        $record['team_ids'] = TeamMember::query()->whereIn('name', $record['by'])->pluck('id')->all();
                        unset($record['by']);
                    }

                    $model::query()->create(in_array($key, ['services', 'team', 'faqs', 'questions'], true) ? ['position' => $position + 1, ...$record] : $record);
                }
            }

            foreach ($content['hours'] ?? [] as $weekday => $times) {
                WorkingHour::query()->create(['weekday' => $weekday, ...$times]);
            }

            foreach (array_intersect(['logo', 'cover_image', 'place_image'], array_keys($content['settings'])) as $name) {
                $content['settings'][$name] = $this->picture($content['settings'][$name]);
            }

            $settings->put($content['settings']);
        });

        $this->components->info('Demo content loaded.');
    }

    private function createAdmin(): void
    {
        $email = config('sector.admin.email');
        $secret = config('sector.admin.password');

        if ($email && $secret) {
            User::createAdmin('Admin', $email, $secret);
            $this->components->info("Admin created: {$email}");
        } elseif (DemoLogin::allowedByConfig()) {
            User::createAdmin('Admin', DemoLogin::NAME, DemoLogin::NAME);
            $this->components->warn('Trial login: admin / admin. It works only on this computer. Set your own under Account, or run: php artisan sector:admin');
        } elseif ($this->input->isInteractive()) {
            $this->call('sector:admin');
        } else {
            $this->components->warn('No admin created. Run: php artisan sector:admin');
        }
    }

    /** Copy a demo picture to the public disk, the way an upload would arrive there. */
    private function picture(?string $file): ?string
    {
        if (! $file) {
            return null;
        }

        $target = "uploads/demo-{$file}";
        Storage::disk('public')->put($target, File::get(sector()->path("media/{$file}")));

        return $target;
    }
}
