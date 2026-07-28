<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\FamilyMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'gender' => 'required|in:male,female,other',
            'birth_date' => 'nullable|date',
            'bio' => 'nullable|string|max:1000',
        ]);

        $user = User::create([
            'name' => "{$request->first_name} {$request->last_name}",
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'generation_level' => 1, // Level 1 Root Account
            'is_active' => true,
        ]);

        FamilyMember::create([
            'user_id' => $user->id,
            'created_by_user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'birth_date' => $request->birth_date,
            'bio' => $request->bio,
            'generation_level' => 1,
        ]);

        Auth::login($user);

        return redirect('/dashboard')->with('success', 'Root Level 1 Ancestor account registered successfully!');
    }
}
