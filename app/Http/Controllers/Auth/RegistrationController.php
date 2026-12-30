<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    public function store(RegisterRequest $request): JsonResponse
    {
        $user = User::create([
            ...$request->safe()->only(['email', 'password', 'department']),
            'name' => $request->validated('first_name').' '.$request->validated('last_name'),
            'terms_accepted_at' => now(),
            'email_updates' => $request->boolean('email_updates'),
        ]);

        event(new Registered($user));
        Auth::login($user);

        return response()->json(['name' => $user->name], 201);
    }
}
