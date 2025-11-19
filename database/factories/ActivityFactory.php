<?php
namespace Database\Factories;
use App\Models\Activity;
use App\Models\Club;
use Illuminate\Database\Eloquent\Factories\Factory;
class ActivityFactory extends Factory {
protected $model = Activity::class;
public function definition() {
return [
'title' => $this->faker->sentence(3),
'event_date' => $this->faker->date(),
'club_id' => Club::inRandomOrder()->first()->id ?? Club::factory(),
];
}
}
