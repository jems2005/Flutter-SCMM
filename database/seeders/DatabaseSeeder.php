<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Club;
use App\Models\Member;
use App\Models\Activity;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        Club::factory(5)->create();
        Member::factory(15)->create();
        Activity::factory(10)->create();
    }
}
