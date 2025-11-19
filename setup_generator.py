import os

def write(path, content):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, "w", encoding="utf-8") as f:
        f.write(content)

print("🚀 Adding factories and futuristic design...")

# -----------------------------
# 1. Futuristic layout update
# -----------------------------
write("resources/views/layouts/app.blade.php", r"""
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SCMM - Futuristic Manager</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#0f0f12; color:#e0e0e0; font-family:'Segoe UI', sans-serif; }
nav { background: rgba(15,15,18,0.85); backdrop-filter: blur(10px); }
.neon-btn { color:#0ff; border:1px solid #0ff; text-shadow:0 0 5px #0ff,0 0 10px #0ff; transition:0.3s; }
.neon-btn:hover { box-shadow:0 0 10px #0ff,0 0 20px #0ff; transform:scale(1.05);}
.fade-up { animation: fadeUp 1s ease-out; }
.zoom-in { animation: zoomIn 0.8s ease-out; }
@keyframes fadeUp { from {opacity:0; transform:translateY(30px);} to {opacity:1; transform:translateY(0);} }
@keyframes zoomIn { from { transform: scale(0.5); opacity:0;} to {transform:scale(1); opacity:1;} }
.container { padding-top:2rem;}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
<div class="container">
<a class="navbar-brand fw-bold text-info" href="/">SCMM</a>
<div class="collapse navbar-collapse">
<ul class="navbar-nav ms-auto">
<li class="nav-item"><a href="/" class="nav-link">Home</a></li>
<li class="nav-item"><a href="/about" class="nav-link">About</a></li>
<li class="nav-item"><a href="/clubs" class="nav-link">Clubs</a></li>
<li class="nav-item"><a href="/members" class="nav-link">Members</a></li>
<li class="nav-item"><a href="/activities" class="nav-link">Activities</a></li>
</ul>
</div>
</div>
</nav>
<div class="container fade-up">
@yield('content')
</div>
</body>
</html>
""")

# -----------------------------
# 2. Landing Page update
# -----------------------------
write("resources/views/welcome.blade.php", r"""
@extends('layouts.app')
@section('content')
<div class="text-center mt-5 zoom-in">
<h1 class="display-3 fw-bold text-info" style="text-shadow:0 0 10px #0ff,0 0 20px #0ff;">Welcome to SCMM</h1>
<p class="lead mt-3 text-white-50">Manage your school clubs, members, and activities with futuristic style.</p>
<a href="/clubs" class="btn neon-btn btn-lg mt-3">Explore Clubs</a>
</div>
@endsection
""")

# -----------------------------
# 3. Factories
# -----------------------------
factories = {
"ClubFactory": r"""<?php
namespace Database\Factories;
use App\Models\Club;
use Illuminate\Database\Eloquent\Factories\Factory;
class ClubFactory extends Factory {
protected $model = Club::class;
public function definition() {
return [
'name' => $this->faker->company(),
'category' => $this->faker->word(),
'description' => $this->faker->paragraph(),
];
}
}
""",
"MemberFactory": r"""<?php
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
""",
"ActivityFactory": r"""<?php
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
"""
}

for name, content in factories.items():
    write(f"database/factories/{name}.php", content)

print("✅ Factories and futuristic layout added successfully!")
print("Next steps:")
print("1️⃣ Run: php artisan migrate --seed")
print("2️⃣ Run: php artisan serve")
