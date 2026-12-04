<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $masterPermissions = [
            'pasien.view', 'pasien.create', 'pasien.edit', 'pasien.delete',
            'poli.view', 'poli.create', 'poli.edit', 'poli.delete',
            'dokter.view', 'dokter.create', 'dokter.edit', 'dokter.delete',
            'perawat.view', 'perawat.create', 'perawat.edit', 'perawat.delete',
            'spesialisasi.view', 'spesialisasi.create', 'spesialisasi.edit', 'spesialisasi.delete',
            'kamar.view', 'kamar.create', 'kamar.edit', 'kamar.delete',
            'tempat_tidur.view', 'tempat_tidur.create', 'tempat_tidur.edit', 'tempat_tidur.delete',
            'obat.view', 'obat.create', 'obat.edit', 'obat.delete',
            'users.view', 'users.create', 'users.edit', 'users.delete',
            'roles.view', 'roles.create', 'roles.edit', 'roles.delete',
        ];

        $permissions = array_merge([
            'dashboard.view',
            'users.manage', 'roles.manage',
            'kunjungan.view', 'kunjungan.create', 'kunjungan.edit',
            'jadwal.view', 'jadwal.manage',
            'pemeriksaan.create',
            'rekam_medis.view', 'rekam_medis.create',
            'rawat_inap.manage',
            'obat.manage', 'resep.manage', 'farmasi.manage',
            'tagihan.view', 'pembayaran.manage',
            'laporan.view', 'laporan.export',
        ], $masterPermissions);

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $adminPermissions = array_merge($masterPermissions, [
            'dashboard.view', 'kunjungan.view', 'kunjungan.create', 'kunjungan.edit',
            'jadwal.view', 'jadwal.manage', 'tagihan.view', 'pembayaran.manage',
            'laporan.view', 'laporan.export',
        ]);

        // Admin tidak diberi izin menghapus pengguna dan role; itu khusus Super Admin.
        $adminPermissions = array_values(array_diff($adminPermissions, [
            'users.delete', 'roles.delete',
        ]));

        $rolePermissions = [
            'Super Admin' => $permissions,
            'Admin' => $adminPermissions,
            'Dokter' => [
                'dashboard.view', 'pasien.view', 'kunjungan.view', 'kunjungan.edit',
                'jadwal.view', 'rekam_medis.view', 'rekam_medis.create',
            ],
            'Perawat' => [
                'dashboard.view', 'pasien.view', 'kunjungan.view', 'kunjungan.edit',
                'pemeriksaan.create',
            ],
            'Petugas Pendaftaran' => [
                'dashboard.view', 'pasien.view', 'pasien.create', 'pasien.edit',
                'kunjungan.view', 'kunjungan.create', 'kunjungan.edit', 'jadwal.view',
            ],
            'Farmasi' => [
                'dashboard.view', 'obat.manage', 'obat.view', 'obat.create',
                'obat.edit', 'resep.manage', 'farmasi.manage',
            ],
            'Kasir' => [
                'dashboard.view', 'tagihan.view', 'pembayaran.manage', 'laporan.view',
            ],
        ];

        foreach ($rolePermissions as $roleName => $permissionNames) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
            $role->syncPermissions($permissionNames);
        }

        $users = [
            ['name' => 'Super Admin', 'email' => 'superadmin@simrs.test', 'role' => 'Super Admin'],
            ['name' => 'Test User', 'email' => 'test@example.com', 'role' => 'Super Admin'],
            ['name' => 'Admin SIMRS', 'email' => 'admin@simrs.test', 'role' => 'Admin'],
            ['name' => 'Dokter Demo', 'email' => 'dokter@simrs.test', 'role' => 'Dokter'],
            ['name' => 'Perawat Demo', 'email' => 'perawat@simrs.test', 'role' => 'Perawat'],
            ['name' => 'Petugas Pendaftaran', 'email' => 'pendaftaran@simrs.test', 'role' => 'Petugas Pendaftaran'],
            ['name' => 'Farmasi Demo', 'email' => 'farmasi@simrs.test', 'role' => 'Farmasi'],
            ['name' => 'Kasir Demo', 'email' => 'kasir@simrs.test', 'role' => 'Kasir'],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                ['name' => $data['name'], 'password' => 'password']
            );
            $user->syncRoles([$data['role']]);
        }
    }
}
