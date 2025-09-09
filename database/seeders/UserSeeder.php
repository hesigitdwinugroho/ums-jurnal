<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            // Pastikan role 'admin' sudah ada
            if (!Role::where('name', 'admin')->exists()) {
                Role::create(['name' => 'admin', 'guard_name' => 'web']);
            }
            $admin = User::create([
                'name' => 'Admin UMS',
                'username' => 'admin',
                'email' => 'admin@ums.ac.id',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]);
            $admin->assignRole('admin');
        User::create([
            'name' => 'Kaprodi UMS',
            'username' => 'kaprodi',
            'email' => 'kaprodi@ums.ac.id',
            'password' => Hash::make('kaprodi123'),
            'role' => 'kaprodi',
        ]);
        User::create([
            'name' => 'Dekan UMS',
            'username' => 'dekan',
            'email' => 'dekan@ums.ac.id',
            'password' => Hash::make('dekan123'),
            'role' => 'dekan',
        ]);
    }
}
