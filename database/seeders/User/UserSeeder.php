<?php

namespace Database\Seeders\User;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;

class UserSeeder extends DatabaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($group = 1; $group <= 2; $group++) {

            $registration_index = fake()->unique()->word();

            // Создаем 1 запись с role_id = 1
            User::factory()
                ->withRegistrationGroup($registration_index, 2, true)
                ->create();

            // Создаем 5 записей с role_id = 2 и тем же registration_index, is_active = false
            User::factory()
                ->count(5)
                ->withRegistrationGroup($registration_index, 1, false)
                ->create();

            // Создаем 5 записей с role_id = 2 и тем же registration_index, is_active = true
            User::factory()
                ->count(5)
                ->withRegistrationGroup($registration_index, 1, true)
                ->create();
        }
    }
}
