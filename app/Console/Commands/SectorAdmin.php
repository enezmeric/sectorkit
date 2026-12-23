<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\DemoLogin;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

#[Signature('sector:admin')]
#[Description('Create an admin, or set a new password for an existing one')]
class SectorAdmin extends Command
{
    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->components->error('Run this command in a terminal, it asks for a password.');

            return self::FAILURE;
        }

        $email = text('Admin email', required: true, validate: ['email' => 'email']);
        $secret = password('Admin password (at least 10 characters)', required: true, validate: ['password' => 'min:10']);

        if ($user = User::query()->firstWhere('email', $email)) {
            $user->password = $secret;
            $user->is_admin = true;
            $user->save();
        } else {
            User::createAdmin('Admin', $email, $secret);
        }

        // The trial login has done its job.
        User::query()->where('email', DemoLogin::NAME)->delete();
        $this->components->info("Ready: {$email}");

        return self::SUCCESS;
    }
}
