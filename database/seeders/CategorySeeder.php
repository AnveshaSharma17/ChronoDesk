<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        
        // Some nice predefined default categories with aesthetic colors
        $categories = [
            ['name' => 'Work', 'color' => '#3B82F6'],
            ['name' => 'Personal', 'color' => '#10B981'],
            ['name' => 'Fitness', 'color' => '#F59E0B'],
            ['name' => 'Meetings', 'color' => '#8B5CF6'],
            ['name' => 'Important', 'color' => '#EF4444'],
            ['name' => 'Chores', 'color' => '#64748B'],
        ];

        foreach ($users as $user) {
            foreach ($categories as $cat) {
                Category::firstOrCreate([
                    'user_id' => $user->id,
                    'name' => $cat['name'],
                ], [
                    'color' => $cat['color']
                ]);
            }
        }
    }
}
