<?php

namespace App\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class Lab10TestAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Lab 10 Student',
                'email' => 'student.lab10@example.test',
                'password' => env('LAB10_STUDENT_PASSWORD'),
                'is_admin' => false,
            ],
            [
                'name' => 'Lab 10 Administrator',
                'email' => 'admin.lab10@example.test',
                'password' => env('LAB10_ADMIN_PASSWORD'),
                'is_admin' => true,
            ],
        ];

        foreach ($accounts as $account) {
            if (
                ! is_string($account['password']) ||
                $account['password'] === ''
            ) {
                throw new \RuntimeException(
                    'A required Lab 10 test password is missing.'
                );
            }

            $user = User::firstOrNew([
                'email' => $account['email'],
            ]);

            $user->forceFill([
                'name' => $account['name'],
                'password' => $account['password'],
                'is_admin' => $account['is_admin'],
                'email_verified_at' => now(),
            ]);

            $user->save();

            $role = $account['is_admin']
                ? 'administrator'
                : 'student';

            echo "Prepared {$account['email']} ({$role})" . PHP_EOL;
        }
    }
}
