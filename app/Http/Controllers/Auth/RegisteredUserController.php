<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest as AuthRegisterRequest;
use App\Http\Requests\RegisterRequest;
use App\Mail\welcomeMail;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(AuthRegisterRequest $request)
    {
        $user = User::create($request->validated());

      event(new Registered($user));
       Mail::to($user->email)->send(new welcomeMail($user));

        return response()->json([
        'message' => 'User registered successfully',
          'user' => $user,
          ], 201);
    }
}
