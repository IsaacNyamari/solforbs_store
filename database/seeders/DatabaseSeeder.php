<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database. Deployments run this every time, so
     * everything here must be safe to repeat.
     */
    public function run(): void
    {
        // Demo accounts have a publicly known password: never create them on a
        // live server. Add production seeders above this line.
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $this->seedDemoAccount('admin@rapidtechstore.test', 'Store Admin', admin: true);
        $this->seedDemoAccount('test@example.com', 'Test User');
    }

    private function seedDemoAccount(string $email, string $name, bool $admin = false): void
    {
        if (User::query()->where('email', $email)->exists()) {
            return;
        }

        $factory = $admin ? User::factory()->admin() : User::factory();
        $factory->create(['name' => $name, 'email' => $email]);
    }
}
