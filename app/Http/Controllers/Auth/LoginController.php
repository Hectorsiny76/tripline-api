<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegistrationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class LoginController extends Controller
{

    public function login(RegistrationRequest $request)
    {
        try {

            $validated = $request->validated();

            $user = User::where('email', $validated['email'])->first();

            if(Hash::check($validated['password'], $user->password)){

                $token = $user->createToken('auth_token')->plainTextToken;

                return response()->json([
                    'token' => $token,
                ], Response::HTTP_OK);
            } else {
                return response()->json(['message' => 'Las credenciales no son correctas'], Response::HTTP_UNAUTHORIZED);
            }

        } catch (\Exception $e)
        {
            return response()->json(['error' => $e], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

}
