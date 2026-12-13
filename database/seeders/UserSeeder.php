<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrNew(['email' => 'admin@elections.ph']);
        $admin->name = 'COMELEC System Administrator';
        if (! $admin->exists) {
            $admin->password = Hash::make('Password123!');
        }
        $admin->role = UserRole::Admin;
        $admin->status = UserStatus::Approved;
        $admin->email_verified_at ??= now();
        $admin->reviewed_at ??= now();
        $admin->save();

        $encoder = User::query()->firstOrNew(['email' => 'encoder@elections.ph']);
        $encoder->name = 'Juan Dela Cruz';
        if (! $encoder->exists) {
            $encoder->password = Hash::make('Password123!');
        }
        $encoder->role = UserRole::User;
        $encoder->status = UserStatus::Approved;
        $encoder->email_verified_at ??= now();
        $encoder->reviewed_by ??= $admin->id;
        $encoder->reviewed_at ??= now();
        $encoder->save();

        $pending = User::query()->firstOrNew(['email' => 'pending@elections.ph']);
        $pending->name = 'Maria Santos';
        if (! $pending->exists) {
            $pending->password = Hash::make('Password123!');
        }
        $pending->role = UserRole::User;
        $pending->status = UserStatus::Pending;
        $pending->save();
    }
}
