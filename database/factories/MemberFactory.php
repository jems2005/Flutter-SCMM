<?php
namespace Database\Factories;
use App\Models\Member;
use App\Models\Club;
use Illuminate\Database\Eloquent\Factories\Factory;
class MemberFactory extends Factory {
protected $model = Member::class;
public function definition() {
return [
'name' => $this->faker->name(),
'grade_level' => $this->faker->numberBetween(7,12),
'club_id' => Club::inRandomOrder()->first()->id ?? Club::factory(),
];
}
}
