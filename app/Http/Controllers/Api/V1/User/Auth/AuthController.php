<?php

namespace App\Http\Controllers\Api\V1\User\Auth;

use App\Models\User;
use App\Jobs\SendEmailJob;
use App\Mail\SendSmsToMail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache; 
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'role'     => $request->role ?? 'user',
        ]);
    
        $user->verification_token = Str::random(64);
        $user->save();
    
        Cache::forever('user_' . $user->id, $user);
    
        SendEmailJob::dispatch($user, 'Sms email');
        return $this->success([], ('auth.verify_queued'), 201);
    }
    

    public function login(LoginRequest $request)
    {
        if (! Auth::attempt($request->validated())) {
            return $this->error(('auth.failed'), 401);
        }

        $user  = $request->user();
        $token = $user->createToken('api')->plainTextToken;

        Cache::forever('user_token_' . $user->id, $token);
        return $this->success([
            'token' => $token,
            'user'  => $user,
        ], ('messages.login_success'));
    }

    public function logout()
    {
        $user = request()->user();
        Cache::forget('user_token_' . $user->id);
        $user->currentAccessToken()->delete();

        return $this->success([], ('messages.logout_success'));
    }


public function emailVerify(Request $request, $id, $hash)
{
    $user = User::findOrFail($id);

    if (! URL::hasValidSignature($request)) {
        return $this->error(('messages.error'), 403);
    }
    if (! hash_equals(sha1($user->getEmailForVerification()), $hash)) {
        return $this->error(('messages.invalid_hash'), 403);
    }

    if ($user->hasVerifiedEmail()) {
        return $this->success([], ('messages.success'));
    }

    $user->markEmailAsVerified();
    event(new Verified($user));

    return $this->success([], ('messages.success'));
}

    public function verifyByToken(Request $request)
{
    $token = $request->query('token');

    if (!$token) {
        return $this->error(('messages.error'), 400);
    }

    $user = User::where('verification_token', $token)->firstOrFail();

    $user->email_verified_at = now();
    $user->verification_token = null;
    $user->save();

    return $this->success([], __('messages.success'));
}
}