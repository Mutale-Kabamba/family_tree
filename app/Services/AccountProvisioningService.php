<?php

namespace App\Services;

use App\Models\FamilyMember;
use App\Models\ParentChild;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AccountProvisioningService
{
    /**
     * Create offspring family member and provision user account.
     *
     * @param User $creator The logged in user creating the offspring (Level N)
     * @param array $data Offspring details (first_name, last_name, email, gender, birth_date, relationship_type, bio)
     * @return array Contains 'family_member', 'user', and 'plain_password'
     */
    public function provisionOffspring(User $creator, array $data): array
    {
        $targetGeneration = $creator->generation_level + 1;

        if ($targetGeneration > 4) {
            throw new \InvalidArgumentException("Cannot create offspring beyond Generation Level 4.");
        }

        return DB::transaction(function () use ($creator, $data, $targetGeneration) {
            // Generate temporary password if email is provided
            $plainPassword = Str::random(10);
            $user = null;

            if (!empty($data['email'])) {
                $user = User::create([
                    'name' => "{$data['first_name']} {$data['last_name']}",
                    'email' => $data['email'],
                    'password' => Hash::make($plainPassword),
                    'generation_level' => $targetGeneration,
                    'is_active' => true,
                ]);
            }

            // Create FamilyMember
            $parentMember = $creator->familyMember;

            $familyMember = FamilyMember::create([
                'user_id' => $user?->id,
                'created_by_user_id' => $creator->id,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'maiden_name' => $data['maiden_name'] ?? null,
                'gender' => $data['gender'] ?? 'other',
                'birth_date' => $data['birth_date'] ?? null,
                'death_date' => $data['death_date'] ?? null,
                'bio' => $data['bio'] ?? null,
                'generation_level' => $targetGeneration,
            ]);

            // Connect Parent-Child link
            if ($parentMember) {
                ParentChild::create([
                    'parent_id' => $parentMember->id,
                    'child_id' => $familyMember->id,
                    'relationship_type' => $data['relationship_type'] ?? 'biological',
                ]);
            }

            return [
                'family_member' => $familyMember,
                'user' => $user,
                'plain_password' => $plainPassword,
            ];
        });
    }

    /**
     * Provision user account for an existing family member who doesn't have an account.
     */
    public function provisionAccountForMember(FamilyMember $member, string $email): array
    {
        if ($member->user_id) {
            throw new \RuntimeException("This family member already has a registered user account.");
        }

        $plainPassword = Str::random(10);

        $user = User::create([
            'name' => $member->full_name,
            'email' => $email,
            'password' => Hash::make($plainPassword),
            'generation_level' => $member->generation_level,
            'is_active' => true,
        ]);

        $member->update(['user_id' => $user->id]);

        return [
            'user' => $user,
            'plain_password' => $plainPassword,
        ];
    }
}
