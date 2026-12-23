<?php

namespace App\Console\Commands;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\User;
use App\Models\WorkingHour;
use App\Support\Settings;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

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
            foreach (['services' => Service::class, 'team' => TeamMember::class, 'posts' => Post::class, 'faqs' => Faq::class, 'pages' => Page::class] as $key => $model) {
                foreach ($content[$key] ?? [] as $position => $record) {
                    $model::query()->create(in_array($key, ['services', 'team', 'faqs'], true) ? ['position' => $position + 1, ...$record] : $record);
                }
            }

            foreach ($content['hours'] ?? [] as $weekday => $times) {
                WorkingHour::query()->create(['weekday' => $weekday, ...$times]);
            }

            $settings->put($content['settings']);
        });

        $this->components->info('Demo content loaded.');
    }

    private function createAdmin(): void
    {
        // For unattended installs. There is deliberately no default password.
        $email = config('sector.admin.email');
        $secret = config('sector.admin.password');

        if (! $email || ! $secret) {
            if (! $this->input->isInteractive()) {
                $this->components->warn('No admin created. Set ADMIN_EMAIL and ADMIN_PASSWORD, or run this command in a terminal.');

                return;
            }

            $email = text('Admin email', required: true, validate: ['email' => 'email']);
            $secret = password('Admin password (at least 10 characters)', required: true, validate: ['password' => 'min:10']);
        }

        $user = new User(['name' => 'Admin', 'email' => $email, 'password' => $secret]);
        $user->is_admin = true;
        $user->save();

        $this->components->info("Admin created: {$email}");
    }
}
