<?php

namespace App\Http\Responses;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final readonly class TokenResponse implements Responsable
{
    public function __construct(
        private string $token,
        private int $status = Response::HTTP_OK,
    ) {}

    /**
     * Create an HTTP response that represents the object.
     */
    public function toResponse($request): Response
    {
        return new JsonResponse(
            data: [
                'token' => $this->token,
                'type' => 'Bearer',
                'expires' => config('jwt.ttl', 3600),
            ],
            status: $this->status,
        );
    }
}
