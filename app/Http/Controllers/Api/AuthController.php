<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

           $client = Client::where('email', trim($request->email))->first();

        if (!$client || !Hash::check($request->password, $client->password)) {
            return response()->json([
                'message' => 'بيانات الدخول غير صحيحة'
            ], 401);

        }
         // 🚫 إذا الحساب محظور
         if ($client->bloque == 1) {
            return response()->json([
                'message' => 'Compte bloqué'
            ], 403);
         }

    // 🚫 إذا الحساب غير مفعل
    if ($client->valide == 0) {
        return response()->json([
            'message' => 'Compte non validé'
        ], 403);
        }


        $token = $client->createToken('client-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'client' => $client
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'تم تسجيل الخروج بنجاح'
        ]);
    }
}
