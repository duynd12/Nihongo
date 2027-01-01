<?php

namespace Database\Seeders;

use App\Domain\Identity\Enums\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        // Demo accounts exist only for local development (password: "password").
        if (! app()->environment('local')) {
            return;
        }

        foreach ([Role::Admin, Role::Editor, Role::Student] as $role) {
            User::factory()
                ->create([
                    'name' => $role->label(),
                    'email' => "{$role->value}@nihongo-visual.test",
                ])
                ->assignRole($role->value);
        }

        // Unreviewed sample lessons so the public pages have something to show locally.
        $this->call(DemoContentSeeder::class);
        // The rest of N5 (lessons 1–25) from database/content/n5, also unreviewed.
        $this->call(N5CurriculumSeeder::class);
        $this->call(N5KanjiSeeder::class);
        $this->call(N5DiagramSeeder::class);
        $this->call(N5ExerciseSeeder::class);
        // N4 (lessons 26–50 and kanji), same rules.
        $this->call(N4CurriculumSeeder::class);
        $this->call(N4KanjiSeeder::class);
        $this->call(N4DiagramSeeder::class);
        $this->call(N4ExerciseSeeder::class);
    }
}
