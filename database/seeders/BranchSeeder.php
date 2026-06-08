<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        Branch::create(['name' => 'Sydney', 'city' => 'Sydney', 'state' => 'NSW']);
        Branch::create(['name' => 'Brisbane', 'city' => 'Brisbane', 'state' => 'QLD']);
    }
}
