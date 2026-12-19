<?php

namespace App\Http\Responses;

use App\Enums\UserRole;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): Response
    {
        if ($request->wantsJson()) {
            return response()->json(['ok' => true]);
        }

        $target = $request->user()->role === UserRole::SuperAdmin
            ? route('super.dashboard')
            : route('admin.dashboard');

        return redirect()->intended($target);
    }
}
