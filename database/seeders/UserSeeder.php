<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * User Seeder
 * 
 * This seeder creates sample users for the application.
 * 
 * Created Users:
 * - 1 Admin User
 * - 7 Customer Users (from various cities)
 * - 2 Vendor Users
 * - 2 Test Users (with minimal data)
 * 
 * All users have password: password123
 * 
 * Usage:
 * php artisan db:seed --class=UserSeeder
 * 
 * Or include in DatabaseSeeder.php:
 * $this->call(UserSeeder::class);
 */
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'username' => 'admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'dob' => '1990-01-15',
                'gender' => 'male',
                'address' => 'Jl. Admin No. 1, Jakarta Pusat',
                'city' => 'Jakarta',
                'contact_no' => '+62 812 3456 7890',
                'paypal_id' => 'admin@paypal.com',
            ]
        );

        // Customer Users
        User::updateOrCreate(
            ['email' => 'john@example.com'],
            [
                'username' => 'johndoe',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'dob' => '1995-05-20',
                'gender' => 'male',
                'address' => 'Jl. Sudirman No. 123, Jakarta Selatan',
                'city' => 'Jakarta',
                'contact_no' => '+62 813 9876 5432',
                'paypal_id' => 'john.doe@paypal.com',
            ]
        );

        User::updateOrCreate(
            ['email' => 'jane@example.com'],
            [
                'username' => 'janedoe',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'dob' => '1998-08-12',
                'gender' => 'female',
                'address' => 'Jl. Thamrin No. 45, Jakarta Pusat',
                'city' => 'Jakarta',
                'contact_no' => '+62 815 1234 5678',
                'paypal_id' => 'jane.doe@paypal.com',
            ]
        );

        User::updateOrCreate(
            ['email' => 'bob@example.com'],
            [
                'username' => 'bobsmith',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'dob' => '1992-03-25',
                'gender' => 'male',
                'address' => 'Jl. Gatot Subroto No. 88, Jakarta Selatan',
                'city' => 'Jakarta',
                'contact_no' => '+62 817 5555 6666',
                'paypal_id' => 'bob.smith@paypal.com',
            ]
        );

        // Vendor Users
        User::updateOrCreate(
            ['email' => 'vendor1@example.com'],
            [
                'username' => 'vendor1',
                'password' => Hash::make('password123'),
                'role' => 'vendor',
                'dob' => '1988-11-10',
                'gender' => 'male',
                'address' => 'Jl. Kuningan No. 22, Jakarta Selatan',
                'city' => 'Jakarta',
                'contact_no' => '+62 818 7777 8888',
                'paypal_id' => 'vendor1@paypal.com',
            ]
        );

        User::updateOrCreate(
            ['email' => 'vendor2@example.com'],
            [
                'username' => 'vendor2',
                'password' => Hash::make('password123'),
                'role' => 'vendor',
                'dob' => '1993-07-18',
                'gender' => 'female',
                'address' => 'Jl. Senopati No. 99, Jakarta Selatan',
                'city' => 'Jakarta',
                'contact_no' => '+62 819 4444 3333',
                'paypal_id' => 'vendor2@paypal.com',
            ]
        );

        // Additional Customers from different cities
        User::updateOrCreate(
            ['email' => 'alice@example.com'],
            [
                'username' => 'alice',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'dob' => '1997-12-05',
                'gender' => 'female',
                'address' => 'Jl. Dipati Ukur No. 15, Coblong',
                'city' => 'Bandung',
                'contact_no' => '+62 822 1111 2222',
                'paypal_id' => 'alice@paypal.com',
            ]
        );

        User::updateOrCreate(
            ['email' => 'charlie@example.com'],
            [
                'username' => 'charlie',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'dob' => '1994-04-22',
                'gender' => 'male',
                'address' => 'Jl. Malioboro No. 50, Yogyakarta',
                'city' => 'Yogyakarta',
                'contact_no' => '+62 823 9999 8888',
                'paypal_id' => 'charlie@paypal.com',
            ]
        );

        User::updateOrCreate(
            ['email' => 'diana@example.com'],
            [
                'username' => 'diana',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'dob' => '1996-09-30',
                'gender' => 'female',
                'address' => 'Jl. Pemuda No. 123, Semarang Tengah',
                'city' => 'Semarang',
                'contact_no' => '+62 824 5555 4444',
                'paypal_id' => 'diana@paypal.com',
            ]
        );

        User::updateOrCreate(
            ['email' => 'edward@example.com'],
            [
                'username' => 'edward',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'dob' => '1991-06-14',
                'gender' => 'male',
                'address' => 'Jl. Basuki Rahmat No. 77, Surabaya Pusat',
                'city' => 'Surabaya',
                'contact_no' => '+62 825 6666 7777',
                'paypal_id' => 'edward@paypal.com',
            ]
        );

        // Users with minimal data (optional fields null)
        User::updateOrCreate(
            ['email' => 'test1@example.com'],
            [
                'username' => 'testuser1',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'dob' => null,
                'gender' => null,
                'address' => null,
                'city' => null,
                'contact_no' => null,
                'paypal_id' => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'test2@example.com'],
            [
                'username' => 'testuser2',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'dob' => null,
                'gender' => null,
                'address' => null,
                'city' => null,
                'contact_no' => null,
                'paypal_id' => null,
            ]
        );

        $this->command->info('✅ Created/Updated ' . User::count() . ' users successfully!');
        $this->command->info('');
        $this->command->info('📋 Login Credentials:');
        $this->command->info('   Admin: admin@example.com / password123');
        $this->command->info('   Customer: john@example.com / password123');
        $this->command->info('   Vendor: vendor1@example.com / password123');
    }
}
