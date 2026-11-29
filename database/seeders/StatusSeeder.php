<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (['open', 'paused', 'in_progress', 'resolved'] as $name) {
            Status::query()->firstOrCreate(['name' => $name]);
        }
    }
}
