<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\User;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{

    /**
     * Seed the application's database.
     */

    public function run(): void
    {
        // Preventing accidental seeding in production.

        if (App::environment('production')) {
            $this->command->error('Cannot seed database in production environment!');
            return;
        }

        // Disable foreign key checks for clean truncation.

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Truncate all tables.

        $this->truncateTables();

        // Re-enable foreign key checks.

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Calling individual seeders.

        $this->callSeeders();
        $this->command->info('Database seeding completed successfully!' . PHP_EOL);

        // Calling individual factories.
    
        // $this->callFactories();
    }

    /**
     * Truncate all relevant tables.
     */

    private function truncateTables(): void
    {

        $this->command->warn('Truncating tables...' . PHP_EOL);

        $tables = [
            'user_lesson_progress', // FK: User, Lesson
            'enrollments',          // FK: User, Course
            'lessons',              // FK: Course
            'courses',
            'users',
        ];

        foreach ($tables as $table) {
            DB::table($table)->truncate();
            $this->command->line("✓ Truncated: {$table}");
        }

    }

    /**
     * Call individual seeder classes.
     */

    private function callSeeders(): void
    {

        $this->command->warn(PHP_EOL . 'Running seeders...' . PHP_EOL);

        $seeders = [
            UserSeeder::class,
            CourseSeeder::class,
            LessonSeeder::class,
        ];

        foreach ($seeders as $seeder) {
            $this->call($seeder);
        }

    }

    /**
     * Call individual factories classes.
     */

    private function callFactories(): void
    {
        // If you want to fill the database with extra fake data:

        User::factory(50)->create();

        lesson::factory(10)
            ->has(\App\Models\Lesson::factory()->count(5))
            ->create();
    }

}