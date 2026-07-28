<?php

namespace App\Policies;

use App\Models\FamilyMember;
use App\Models\User;

class FamilyMemberPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(?User $user): bool
    {
        return true; // Everyone can view full family tree
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, FamilyMember $familyMember): bool
    {
        return true; // Everyone can view individual member details
    }

    /**
     * Determine whether the user can update the model.
     * User can update only their own linked profile or spouse.
     */
    public function update(User $user, FamilyMember $familyMember): bool
    {
        // Direct profile owner
        if ($familyMember->user_id === $user->id) {
            return true;
        }

        // Creator of the profile if no user assigned yet
        if ($familyMember->created_by_user_id === $user->id && !$familyMember->user_id) {
            return true;
        }

        // Spouse of user
        $userMember = $user->familyMember;
        if ($userMember) {
            $isSpouse = $userMember->spouses->contains(fn($s) => $s['member']->id === $familyMember->id);
            if ($isSpouse) {
                return true;
            }
        }

        return false;
    }

    /**
     * Determine whether the user can create an offspring for a parent member.
     * Rules:
     * - User level N can create offspring ONLY for level N+1.
     * - Parent must be the user's own family member profile.
     */
    public function createOffspring(User $user, FamilyMember $parentMember): bool
    {
        if ($user->generation_level >= 4) {
            return false;
        }

        // Ensure user is creating child for themselves or their spouse
        $userMember = $user->familyMember;
        if (!$userMember) {
            return false;
        }

        return $parentMember->id === $userMember->id;
    }
}
