<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-admin 
                            {--name= : The name of the administrator} 
                            {--email= : The email of the administrator} 
                            {--password= : The password of the administrator}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create or update a local administrator user securely';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = $this->option('name');
        $email = $this->option('email');
        $password = $this->option('password');

        // Interactive prompts if options are missing
        if (empty($name)) {
            $name = $this->ask('Enter administrator name', 'Local Administrator');
        }

        if (empty($email)) {
            $email = $this->ask('Enter administrator email', 'admin@example.test');
        }

        if (empty($password)) {
            $password = $this->secret('Enter administrator password (minimum 8 characters)');
            if (empty($password)) {
                $password = 'password';
                $this->warn('No password entered. Using default password: "password"');
            }
        }

        // Validation
        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        // Idempotent creation
        $userExists = User::where('email', $email)->exists();

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        if ($userExists) {
            $this->info("Administrator user [{$email}] updated successfully!");
        } else {
            $this->info("Administrator user [{$email}] created successfully!");
        }

        return self::SUCCESS;
    }
}
