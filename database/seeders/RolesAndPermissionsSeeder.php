<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'view dashboard',

            'view users',
            'create users',
            'edit users',
            'delete users',

            'view categories',
            'create categories',
            'edit categories',
            'delete categories',

            'view subcategories',
            'create subcategories',
            'edit subcategories',
            'delete subcategories',

            'view posts',
            'create posts',
            'edit posts',
            'delete posts',
            'publish posts',

            'view authors',
            'create authors',
            'edit authors',
            'delete authors',

            'view tags',
            'create tags',
            'edit tags',
            'delete tags',

            'view media',
            'create media',
            'edit media',
            'delete media',

            'view homepage sections',
            'create homepage sections',
            'edit homepage sections',
            'delete homepage sections',

            'view banners',
            'create banners',
            'edit banners',
            'delete banners',

            'view newsletters',
            'create newsletters',
            'edit newsletters',
            'delete newsletters',
            'send newsletters',

            'view subscribers',
            'delete subscribers',

            'view social links',
            'create social links',
            'edit social links',
            'delete social links',

            'view site settings',
            'edit site settings',

            'view redirects',
            'create redirects',
            'edit redirects',
            'delete redirects',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $superAdmin = Role::firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => 'web',
        ]);

        $editor = Role::firstOrCreate([
            'name' => 'Editor',
            'guard_name' => 'web',
        ]);

        $author = Role::firstOrCreate([
            'name' => 'Author',
            'guard_name' => 'web',
        ]);

        $superAdmin->syncPermissions(
            Permission::all()
        );

        $editor->syncPermissions([
            'view dashboard',

            'view categories',
            'create categories',
            'edit categories',

            'view subcategories',
            'create subcategories',
            'edit subcategories',

            'view posts',
            'create posts',
            'edit posts',
            'delete posts',
            'publish posts',

            'view authors',
            'create authors',
            'edit authors',

            'view tags',
            'create tags',
            'edit tags',

            'view media',
            'create media',
            'edit media',

            'view homepage sections',
            'edit homepage sections',

            'view banners',
            'create banners',
            'edit banners',

            'view newsletters',
            'create newsletters',
            'edit newsletters',
            'send newsletters',

            'view subscribers',

            'view social links',
            'edit social links',

            'view site settings',

            'view redirects',
            'create redirects',
            'edit redirects',
        ]);

        $author->syncPermissions([
            'view dashboard',

            'view posts',
            'create posts',
            'edit posts',

            'view categories',

            'view subcategories',

            'view authors',

            'view tags',
            'create tags',
            'edit tags',

            'view media',
            'create media',
        ]);
    }
}