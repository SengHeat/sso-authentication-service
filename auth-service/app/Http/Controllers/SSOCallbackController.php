<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use SengHeat\LaravelSso\Events\SSOLoginFailed;
use SengHeat\LaravelSso\Events\SSOLoginSucceeded;
use SengHeat\LaravelSso\Events\SSOUserCreated;
use SengHeat\LaravelSso\Facades\SSO;

class SSOCallbackController extends Controller
{
    public function redirect(string $provider): RedirectResponse
    {
        if (! SSO::isEnabled($provider)) {
            abort(404, "SSO provider [{$provider}] is not enabled.");
        }

        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider): JsonResponse
    {
        if (! SSO::isEnabled($provider)) {
            abort(404, "SSO provider [{$provider}] is not enabled.");
        }

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Throwable $e) {
            event(new SSOLoginFailed($provider, $e->getMessage()));

            return response()->json(['error' => 'SSO authentication failed.'], 401);
        }

        $userModel = SSO::userModel();
        $isNewUser = false;
        $user      = $userModel::where('email', $socialUser->getEmail())->first();

        $plainToken = Str::random(80);

        if (! $user) {
            $isNewUser = true;
            $user = $userModel::create([
                'name'              => $socialUser->getName() ?? $socialUser->getNickname() ?? 'User',
                'email'             => $socialUser->getEmail(),
                'sso_provider'      => $provider,
                'sso_provider_id'   => $socialUser->getId(),
                'sso_token'         => $socialUser->token,
                'sso_avatar'        => $socialUser->getAvatar(),
                'api_token'         => hash('sha256', $plainToken),
                'email_verified_at' => now(),
                'password'          => null,
            ]);

            event(new SSOUserCreated($user, $provider));
        } else {
            $user->forceFill([
                'sso_provider'    => $provider,
                'sso_provider_id' => $socialUser->getId(),
                'sso_token'       => $socialUser->token,
                'sso_avatar'      => $socialUser->getAvatar(),
                'api_token'       => hash('sha256', $plainToken),
            ])->save();
        }

        Auth::login($user);

        event(new SSOLoginSucceeded($user, $provider, $isNewUser));

        return response()->json([
            'user'  => $user,
            'token' => $plainToken,
        ]);
    }
}
