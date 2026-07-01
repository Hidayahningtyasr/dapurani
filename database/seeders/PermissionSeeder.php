<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Daftar permission untuk role pemilik
        $permissions = [
            [
                'name' => 'Login ke sistem',
                'slug' => 'login-system',
                'description' => 'Izin untuk login ke dalam sistem',
                'roles' => ['pemilik', 'admin']
            ],
            [
                'name' => 'Melihat laporan',
                'slug' => 'view-reports',
                'description' => 'Izin untuk melihat berbagai laporan',
                'roles' => ['pemilik']
            ],
            [
                'name' => 'Melihat stok & bahan baku',
                'slug' => 'view-inventory',
                'description' => 'Izin untuk melihat stok dan bahan baku',
                'roles' => ['pemilik', 'admin']
            ],
            [
                'name' => 'Melihat produk & harga',
                'slug' => 'view-products',
                'description' => 'Izin untuk melihat daftar produk dan harganya',
                'roles' => ['pemilik', 'admin']
            ],
            [
                'name' => 'Melihat aktivitas admin',
                'slug' => 'view-admin-activity',
                'description' => 'Izin untuk melihat aktivitas admin',
                'roles' => ['pemilik']
            ],
            [
                'name' => 'Menyetujui data penting',
                'slug' => 'approve-important-data',
                'description' => 'Izin untuk menyetujui data-data penting',
                'roles' => ['pemilik']
            ],
            [
                'name' => 'Kelola Permissions',
                'slug' => 'manage_permissions',
                'description' => 'Izin untuk mengelola permissions dan akses',
                'roles' => ['pemilik', 'admin']
            ],
        ];

        foreach ($permissions as $permissionData) {
            // Buat permission
            $permission = Permission::updateOrCreate(
                ['slug' => $permissionData['slug']],
                [
                    'name' => $permissionData['name'],
                    'description' => $permissionData['description']
                ]
            );

            // Hubungkan permission dengan role-role yang sesuai
            foreach ($permissionData['roles'] as $role) {
                $permission->roles()->updateOrCreate(
                    [
                        'permission_id' => $permission->id,
                        'role' => $role
                    ]
                );
            }
        }

        // Berikan permission ke user berdasarkan role
        $admin = User::where('email', 'admin@dapurani.com')->first();
        $pemilik = User::where('email', 'pemilik@dapurani.com')->first();
        
        if ($admin) {
            // Dapatkan semua permission yang terkait dengan role admin
            $adminPermissionIds = [];
            foreach ($permissions as $permissionData) {
                if (in_array('admin', $permissionData['roles'])) {
                    $permission = Permission::where('slug', $permissionData['slug'])->first();
                    if ($permission) {
                        $adminPermissionIds[] = $permission->id;
                    }
                }
            }
            
            $admin->permissions()->sync($adminPermissionIds);
        }
        
        if ($pemilik) {
            // Dapatkan semua permission yang terkait dengan role pemilik
            $pemilikPermissionIds = [];
            foreach ($permissions as $permissionData) {
                if (in_array('pemilik', $permissionData['roles'])) {
                    $permission = Permission::where('slug', $permissionData['slug'])->first();
                    if ($permission) {
                        $pemilikPermissionIds[] = $permission->id;
                    }
                }
            }
            
            $pemilik->permissions()->sync($pemilikPermissionIds);
        }
    }
}
