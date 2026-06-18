<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login','register']]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
        
        $req_email = $request->input('email');
        $req_user = User::where('email', $req_email)->first();
        if(!$req_user){
            return response()->json([
                'status' => 'error',
                'message' => 'User Not Found!',
            ], 404);
        }
        
        $credentials = $request->only('email', 'password');

        $token = Auth::guard('api')->attempt($credentials);
        if (!$token) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized',
            ], 401);
        }

        $user = Auth::guard('api')->user()->fresh();
        $payment_received = $user->channel && count($user->channel->payments) > 0 && $user->payment_receipts()->where('payment_id', $user->channel->payments->last()->id)->exists() ? 'yes' : 'no';
        $audio_tracks = Auth::guard('api')->user()->channel->categorys;
        return response()->json([
                'status'            => 'success',
                'user'              => $user,
                'audio_tracks'      => $audio_tracks,
                'payment_received'  => $payment_received,
                'authorisation'     => [
                    'token' => $token,
                    'type' => 'bearer',
                ]
            ]);

    }

    public function logout()
    {
        Auth::logout();
        return response()->json([
            'status' => 'success',
            'message' => 'Successfully logged out',
        ]);
    }

    public function refresh()
    {
        return response()->json([
            'status' => 'success',
            'user' => Auth::user(),
            'authorisation' => [
                'token' => Auth::refresh(),
                'type' => 'bearer',
            ]
        ]);
    }
}
