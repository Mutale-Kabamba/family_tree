<?php

namespace App\Http\Controllers;

use App\Models\FamilyMember;
use App\Models\Partnership;
use App\Models\User;
use App\Services\AccountProvisioningService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $user->load(['familyMember.children', 'familyMember.parents', 'createdMembers']);

        $member = $user->familyMember;
        $createdMembers = $user->createdMembers()->with(['user', 'children'])->get();
        $spouses = $member ? $member->spouses : collect();

        // Available spouses for select (if creating partnerships)
        $potentialSpouses = FamilyMember::where('id', '!=', $member?->id ?? 0)
            ->where('generation_level', $user->generation_level)
            ->get();

        // ---- 1. Family Lineage KPI Stats ----
        $lineageStats = [
            'total_members'       => FamilyMember::count(),
            'living_members'      => FamilyMember::whereNull('death_date')->count(),
            'deceased_members'    => FamilyMember::whereNotNull('death_date')->count(),
            'total_generations'   => FamilyMember::max('generation_level') ?? 0,
            'total_partnerships'  => Partnership::count(),
            'total_user_accounts' => User::count(),
        ];

        // ---- 2. My Family KPI Stats ----
        $myFamilyStats = [
            'my_role'                 => $member?->dynamic_role ?? $user->generation_role_name,
            'my_generation'           => $user->generation_level,
            'target_level'            => $user->generation_level < 4 ? ($user->generation_level + 1) : null,
            'my_children_count'       => $member ? $member->children()->count() : 0,
            'my_descendants'          => $member ? $member->descendant_count : 0,
            'my_spouses_count'        => $spouses->count(),
            'my_created_count'        => $createdMembers->count(),
            'my_provisioned_accounts' => $createdMembers->reject(fn($m) => is_null($m->user_id))->count(),
        ];

        return view('dashboard', [
            'user'              => $user,
            'member'            => $member,
            'createdMembers'    => $createdMembers,
            'spouses'           => $spouses,
            'potentialSpouses'  => $potentialSpouses,
            'lineageStats'      => $lineageStats,
            'myFamilyStats'     => $myFamilyStats,
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $member = $user->familyMember;

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'maiden_name' => 'nullable|string|max:255',
            'gender' => 'required|in:male,female,other',
            'birth_date' => 'nullable|date',
            'bio' => 'nullable|string|max:1000',
        ]);

        $user->update(['name' => "{$request->first_name} {$request->last_name}"]);

        if ($member) {
            $member->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'maiden_name' => $request->maiden_name,
                'gender' => $request->gender,
                'birth_date' => $request->birth_date,
                'bio' => $request->bio,
            ]);
        }

        return back()->with('success', 'Your personal profile has been updated successfully.');
    }

    public function addSpouse(Request $request)
    {
        $user = Auth::user();
        $member = $user->familyMember;

        if (!$member) {
            return back()->with('error', 'Profile record not found.');
        }

        $request->validate([
            'spouse_first_name' => 'required|string|max:255',
            'spouse_last_name' => 'required|string|max:255',
            'spouse_gender' => 'required|in:male,female,other',
            'status' => 'required|in:married,fiance,girlfriend,co-parent,divorced,widowed,partnered',
            'marriage_date' => 'nullable|date',
        ]);

        $spouse = FamilyMember::create([
            'created_by_user_id' => $user->id,
            'first_name' => $request->spouse_first_name,
            'last_name' => $request->spouse_last_name,
            'gender' => $request->spouse_gender,
            'generation_level' => $user->generation_level,
        ]);

        Partnership::create([
            'person_1_id' => $member->id,
            'person_2_id' => $spouse->id,
            'status' => $request->status,
            'marriage_date' => $request->marriage_date,
        ]);

        return back()->with('success', 'Spouse / Partner added successfully.');
    }

    public function addOffspring(Request $request, AccountProvisioningService $provisioningService)
    {
        $user = Auth::user();

        if ($user->generation_level >= 4) {
            return back()->with('error', 'Level 4 users cannot create offspring.');
        }

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'maiden_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:users,email',
            'gender' => 'required|in:male,female,other',
            'birth_date' => 'nullable|date',
            'relationship_type' => 'required|in:biological,adoptive,step',
            'bio' => 'nullable|string|max:1000',
        ]);

        $result = $provisioningService->provisionOffspring($user, $request->all());

        $passwordNotice = $result['user'] ? " Provisioned User Account: {$result['user']->email} (Temp Password: {$result['plain_password']})" : "";

        return back()->with('success', "Generation Level " . ($user->generation_level + 1) . " offspring added successfully!" . $passwordNotice);
    }

    public function resetChildPassword(Request $request, int $userId)
    {
        $creator = Auth::user();
        $targetUser = User::findOrFail($userId);

        if ($targetUser->generation_level !== ($creator->generation_level + 1)) {
            return back()->with('error', 'Unauthorized password reset attempt.');
        }

        $newPassword = Str::random(10);
        $targetUser->update(['password' => Hash::make($newPassword)]);

        return back()->with('success', "Credentials reset for {$targetUser->email}. New Password: {$newPassword}");
    }
}
