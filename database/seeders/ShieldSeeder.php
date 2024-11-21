<?php

namespace Database\Seeders;

use BezhanSalleh\FilamentShield\Support\Utils;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class ShieldSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $rolesWithPermissions = '[
        {"name":"system","guard_name":"web","permissions":["view_kod","view_any_kod","create_kod","update_kod","restore_kod","restore_any_kod","replicate_kod","reorder_kod","delete_kod","delete_any_kod","force_delete_kod","force_delete_any_kod","view_qr::kod","view_any_qr::kod","create_qr::kod","update_qr::kod","restore_qr::kod","restore_any_qr::kod","replicate_qr::kod","reorder_qr::kod","delete_qr::kod","delete_any_qr::kod","force_delete_qr::kod","force_delete_any_qr::kod","view_shield::role","view_any_shield::role","create_shield::role","update_shield::role","delete_shield::role","delete_any_shield::role","view_team","view_any_team","create_team","update_team","restore_team","restore_any_team","replicate_team","reorder_team","delete_team","delete_any_team","force_delete_team","force_delete_any_team","view_user","view_any_user","create_user","update_user","restore_user","restore_any_user","replicate_user","reorder_user","delete_user","delete_any_user","force_delete_user","force_delete_any_user","widget_kodCount","widget_UsersCount"]},
        {"name":"super","guard_name":"web","permissions":["view_kod","view_any_kod","create_kod","update_kod","restore_kod","restore_any_kod","replicate_kod","reorder_kod","delete_kod","delete_any_kod","force_delete_kod","force_delete_any_kod","view_qr::kod","view_any_qr::kod","create_qr::kod","update_qr::kod","restore_qr::kod","restore_any_qr::kod","replicate_qr::kod","reorder_qr::kod","delete_qr::kod","delete_any_qr::kod","force_delete_qr::kod","force_delete_any_qr::kod","view_shield::role","view_any_shield::role","create_shield::role","update_shield::role","delete_shield::role","delete_any_shield::role","view_team","view_any_team","create_team","update_team","restore_team","restore_any_team","replicate_team","reorder_team","delete_team","delete_any_team","force_delete_team","force_delete_any_team","view_user","view_any_user","create_user","update_user","restore_user","restore_any_user","replicate_user","reorder_user","delete_user","delete_any_user","force_delete_user","force_delete_any_user","widget_kodCount","widget_UsersCount"]},
        {"name":"hq","guard_name":"web","permissions":["view_kod","view_any_kod","create_kod","update_kod","restore_kod","restore_any_kod","replicate_kod","reorder_kod","delete_kod","delete_any_kod","force_delete_kod","force_delete_any_kod","view_qr::kod","view_any_qr::kod","create_qr::kod","update_qr::kod","restore_qr::kod","restore_any_qr::kod","replicate_qr::kod","reorder_qr::kod","delete_qr::kod","delete_any_qr::kod","force_delete_qr::kod","force_delete_any_qr::kod","view_shield::role","view_any_shield::role","create_shield::role","update_shield::role","delete_shield::role","delete_any_shield::role","view_team","view_any_team","create_team","update_team","restore_team","restore_any_team","replicate_team","reorder_team","delete_team","delete_any_team","force_delete_team","force_delete_any_team","view_user","view_any_user","create_user","update_user","restore_user","restore_any_user","replicate_user","reorder_user","delete_user","delete_any_user","force_delete_user","force_delete_any_user","widget_kodCount","widget_UsersCount"]},
        {"name":"admin","guard_name":"web","permissions":["view_kod","view_any_kod","create_kod","update_kod","restore_kod","restore_any_kod","replicate_kod","reorder_kod","delete_kod","delete_any_kod","force_delete_kod","force_delete_any_kod","view_qr::kod","view_any_qr::kod","create_qr::kod","update_qr::kod","restore_qr::kod","restore_any_qr::kod","replicate_qr::kod","reorder_qr::kod","delete_qr::kod","delete_any_qr::kod","force_delete_qr::kod","force_delete_any_qr::kod","view_shield::role","view_any_shield::role","create_shield::role","update_shield::role","delete_shield::role","delete_any_shield::role","view_team","view_any_team","create_team","update_team","restore_team","restore_any_team","replicate_team","reorder_team","delete_team","delete_any_team","force_delete_team","force_delete_any_team","view_user","view_any_user","create_user","update_user","restore_user","restore_any_user","replicate_user","reorder_user","delete_user","delete_any_user","force_delete_user","force_delete_any_user","widget_kodCount","widget_UsersCount"]},
        {"name":"koder","guard_name":"web","permissions":["view_kod","view_any_kod","create_kod","update_kod","restore_kod","restore_any_kod","replicate_kod","reorder_kod","delete_kod","delete_any_kod","force_delete_kod","force_delete_any_kod","view_qr::kod","view_any_qr::kod","create_qr::kod","update_qr::kod","restore_qr::kod","restore_any_qr::kod","replicate_qr::kod","reorder_qr::kod","delete_qr::kod","delete_any_qr::kod","force_delete_qr::kod","force_delete_any_qr::kod","view_shield::role","view_any_shield::role","create_shield::role","update_shield::role","delete_shield::role","delete_any_shield::role","view_team","view_any_team","create_team","update_team","restore_team","restore_any_team","replicate_team","reorder_team","delete_team","delete_any_team","force_delete_team","force_delete_any_team","view_user","view_any_user","create_user","update_user","restore_user","restore_any_user","replicate_user","reorder_user","delete_user","delete_any_user","force_delete_user","force_delete_any_user","widget_kodCount","widget_UsersCount"]}
        ]';
        $directPermissions = '[]';

        static::makeRolesWithPermissions($rolesWithPermissions);
        static::makeDirectPermissions($directPermissions);

        $this->command->info('Shield Seeding Completed.');
    }

    protected static function makeRolesWithPermissions(string $rolesWithPermissions): void
    {
        if (! blank($rolePlusPermissions = json_decode($rolesWithPermissions, true))) {
            /** @var Model $roleModel */
            $roleModel = Utils::getRoleModel();
            /** @var Model $permissionModel */
            $permissionModel = Utils::getPermissionModel();

            foreach ($rolePlusPermissions as $rolePlusPermission) {
                $role = $roleModel::firstOrCreate([
                    'name' => $rolePlusPermission['name'],
                    'guard_name' => $rolePlusPermission['guard_name'],
                ]);

                if (! blank($rolePlusPermission['permissions'])) {
                    $permissionModels = collect($rolePlusPermission['permissions'])
                        ->map(fn ($permission) => $permissionModel::firstOrCreate([
                            'name' => $permission,
                            'guard_name' => $rolePlusPermission['guard_name'],
                        ]))
                        ->all();

                    $role->syncPermissions($permissionModels);
                }
            }
        }
    }

    public static function makeDirectPermissions(string $directPermissions): void
    {
        if (! blank($permissions = json_decode($directPermissions, true))) {
            /** @var Model $permissionModel */
            $permissionModel = Utils::getPermissionModel();

            foreach ($permissions as $permission) {
                if ($permissionModel::whereName($permission)->doesntExist()) {
                    $permissionModel::create([
                        'name' => $permission['name'],
                        'guard_name' => $permission['guard_name'],
                    ]);
                }
            }
        }
    }
}
