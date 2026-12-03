<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create {--name= : Nama admin} {--email= : Email login}';

    protected $description = 'Membuat akun admin, atau mengatur ulang password admin yang sudah ada';

    public function handle(): int
    {
        $email = $this->option('email') ?: $this->ask('Email');
        $existing = User::where('email', $email)->first();

        if ($existing && ! $this->confirm("Akun {$email} sudah ada. Jadikan admin dan atur ulang password?")) {
            return self::SUCCESS;
        }

        $name = $existing?->name ?? ($this->option('name') ?: $this->ask('Nama'));
        $password = $this->secret('Password (min. 10 karakter, huruf & angka)');

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password, 'password_confirmation' => $this->secret('Ulangi password')],
            [
                'name' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', 'confirmed', Password::min(10)->letters()->numbers()],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = $existing ?? new User(['name' => $name, 'email' => $email]);
        $user->password = $password;
        $user->is_admin = true;
        $user->save();

        $this->info("Admin {$email} siap digunakan. Login di ".route('login'));

        return self::SUCCESS;
    }
}
