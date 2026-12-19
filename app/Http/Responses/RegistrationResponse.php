<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\RegisterResponse;
use Symfony\Component\HttpFoundation\Response;

class RegistrationResponse implements RegisterResponse
{
    public function toResponse($request): Response
    {
        return $request->wantsJson()
            ? response()->json(['ok' => true], 201)
            : redirect()->route('verification.notice');
    }
}
