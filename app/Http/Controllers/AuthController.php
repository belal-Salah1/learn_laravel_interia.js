<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserValidateRequst;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function store(UserValidateRequst $request)
    {
        // create the user
        $data = $request->validated();
        $user = User::create($data);

        // login the user
        Auth::login($user);

        // redirect to the home page
        return redirect()->route('home');

    }
}
