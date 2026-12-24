<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'role')) {
            return;
        }

        foreach (['admin', 'instruktur'] as $name) {
            Role::findOrCreate($name, 'web');
        }

        User::query()->select(['id', 'role'])->orderBy('id')->chunk(100, function ($users) {
            foreach ($users as $user) {
                if (! in_array($user->role, ['admin', 'instruktur'], true)) {
                    continue;
                }
                $role = $user->role;
                $user->syncRoles([$role]);
            }
        });

        Schema::table('users', fn ($table) => $table->dropColumn('role'));
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'role')) {
            return;
        }

        Schema::table('users', fn ($table) => $table->string('role')->default('admin'));
        User::query()->with('roles')->chunk(100, function ($users) {
            foreach ($users as $user) {
                $user->forceFill(['role' => $user->roles->first()?->name ?? 'admin'])->save();
            }
        });
    }
};
