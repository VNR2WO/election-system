<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class AuthService
{
    public function __construct(private ActivityLogger $activityLogger) {}

    /**
     * Register a new regular user account with pending approval status.
     *
     * @param  array{name: string, email: string, password: string}  $validated
     */
    public function register(array $validated, ?UploadedFile $photo = null): User
    {
        $photoPath = null;

        if ($photo !== null) {
            $photoPath = $photo->store('users', 'local');

            if ($photoPath === false) {
                throw new RuntimeException('Unable to store the profile photo.');
            }
        }

        try {
            return DB::transaction(function () use ($validated, $photoPath): User {
                $user = new User;
                $user->fill([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                ]);
                $user->role = UserRole::User;
                $user->status = UserStatus::Pending;
                $user->photo = $photoPath;
                $user->save();

                $this->activityLogger->log(
                    'user.registered',
                    "New user registration submitted by {$user->name} ({$user->email}).",
                    $user,
                    $user,
                );

                return $user;
            });
        } catch (Throwable $exception) {
            if ($photoPath !== null) {
                Storage::disk('local')->delete($photoPath);
            }

            throw $exception;
        }
    }

    public function approveUser(User $user, User $admin): User
    {
        return DB::transaction(function () use ($user, $admin): User {
            $user->status = UserStatus::Approved;
            $user->reviewed_by = $admin->id;
            $user->reviewed_at = now();
            $user->rejection_reason = null;
            $user->save();

            $this->activityLogger->log(
                'user.approved',
                "Approved registration for {$user->name} ({$user->email}).",
                $user,
                $admin,
            );

            return $user;
        });
    }

    public function rejectUser(User $user, User $admin, string $reason): User
    {
        return DB::transaction(function () use ($user, $admin, $reason): User {
            $user->status = UserStatus::Rejected;
            $user->reviewed_by = $admin->id;
            $user->reviewed_at = now();
            $user->rejection_reason = $reason;
            $user->save();

            $this->activityLogger->log(
                'user.rejected',
                "Rejected registration for {$user->name} ({$user->email}). Reason: {$reason}",
                $user,
                $admin,
            );

            return $user;
        });
    }

    public function deactivateUser(User $user, User $admin): User
    {
        return DB::transaction(function () use ($user, $admin): User {
            $user->status = UserStatus::Inactive;
            $user->save();

            $this->activityLogger->log(
                'user.deactivated',
                "Deactivated user account {$user->name} ({$user->email}).",
                $user,
                $admin,
            );

            return $user;
        });
    }

    /**
     * Update an existing user's account details, role, or status as administrator.
     *
     * @param  array{name: string, email: string, role: string, status: string, rejection_reason?: ?string, password?: ?string}  $validated
     */
    public function updateUser(User $user, array $validated, User $admin): User
    {
        return DB::transaction(function () use ($user, $validated, $admin): User {
            $oldStatus = $user->status;
            $oldRole = $user->role;

            $user->fill([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            if (! empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }

            $user->role = UserRole::from($validated['role']);
            $user->status = UserStatus::from($validated['status']);

            if ($user->status === UserStatus::Approved && $oldStatus !== UserStatus::Approved) {
                $user->reviewed_by = $admin->id;
                $user->reviewed_at = now();
                $user->rejection_reason = null;
            } elseif ($user->status === UserStatus::Rejected) {
                $user->reviewed_by = $admin->id;
                $user->reviewed_at = now();
                $user->rejection_reason = $validated['rejection_reason'] ?? $user->rejection_reason;
            }

            $user->save();

            $this->activityLogger->log(
                'user.updated',
                "Updated user account {$user->name} ({$user->email}) [role: {$oldRole->value} -> {$user->role->value}, status: {$oldStatus->value} -> {$user->status->value}].",
                $user,
                $admin,
            );

            return $user;
        });
    }

    /**
     * Update the authenticated user's own profile details.
     *
     * @param  array{name: string, email: string, password?: ?string}  $validated
     */
    public function updateProfile(
        User $user,
        array $validated,
        ?UploadedFile $photo = null,
        bool $removePhoto = false,
    ): User {
        $oldPhotoPath = $user->photo;
        $newPhotoPath = null;

        if ($photo !== null) {
            $newPhotoPath = $photo->store('users', 'local');

            if ($newPhotoPath === false) {
                throw new RuntimeException('Unable to store the profile photo.');
            }
        }

        try {
            $updated = DB::transaction(function () use (
                $user,
                $validated,
                $newPhotoPath,
                $removePhoto,
            ): User {
                $user->fill([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                ]);

                if (! empty($validated['password'])) {
                    $user->password = Hash::make($validated['password']);
                }

                if ($newPhotoPath !== null) {
                    $user->photo = $newPhotoPath;
                } elseif ($removePhoto) {
                    $user->photo = null;
                }

                $user->save();

                $this->activityLogger->log(
                    'user.profile_updated',
                    "User {$user->name} updated their profile information.",
                    $user,
                    $user,
                );

                return $user;
            });

            if ($oldPhotoPath !== null && ($newPhotoPath !== null || $removePhoto)) {
                Storage::disk('local')->delete($oldPhotoPath);
            }

            return $updated;
        } catch (Throwable $exception) {
            if ($newPhotoPath !== null) {
                Storage::disk('local')->delete($newPhotoPath);
            }

            throw $exception;
        }
    }
}
