<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserLoginRequest;
use App\Http\Requests\UserValidateRequst;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function store(UserValidateRequst $request)
    {

        $data = $request->validated();

        // upload avatar
        if ($request->hasFile('avatar')) {
            $data['avatar'] = Storage::disk('public')->putFile('avatars', $request->avatar);
        }

        // create the user
        $user = User::create($data);

        // login the user
        Auth::login($user);

        // redirect to the home page
        return redirect()->route('dashboard')->with('message', 'Welcome to laravel Inertia vue app');
    }

    public function login(UserLoginRequest $request)
    {
        $credentials = $request->validated();

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            return redirect()->route('home');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/register');
    }

    public function destroy(User $user)
    {
        Gate::authorize('delete', $user);

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        return back()->with('message', 'User deleted successfully');
    }
}
