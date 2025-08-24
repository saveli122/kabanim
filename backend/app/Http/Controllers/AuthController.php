<?php

namespace App\Http\Controllers;

use App\Actions\Auth\IssuePersonalAccessToken;
use App\Actions\Auth\LoginUser;
use App\Http\Requests\Auth\IssueTokenRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AuthController extends Controller
{
    public function __construct(
        private readonly ResponseFactory $responseFactory,
        private readonly LoginUser $loginUser,
        private readonly IssuePersonalAccessToken $issueToken,
    ) {}

    /**
     * SPA login: сессионная аутентификация (куки).
     * Требует предварительного GET /sanctum/csrf-cookie.
     * @throws AuthenticationException
     */
    public function login(LoginRequest $request): JsonResponse
    {
        ($this->loginUser)($request->email, $request->password, $request->boolean('remember'));

        return $this->responseFactory->json(null, 204);
    }

    /**
     * SPA logout: завершает сессию и инвалидацию токена CSRF.
     */
    public function logout(Request $request): JsonResponse
    {
        auth('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->responseFactory->json(null, 204);
    }

    /**
     * Выдать персональный токен (для Postman/скриптов/бота).
     * Если пользователь уже в сессии — просто выдать токен.
     * Если нет — провалидировать email/password и выдать токен.
     * @throws AuthenticationException
     */
    public function issueToken(IssueTokenRequest $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            $user = ($this->loginUser)($request->email, $request->password, remember: false);
        }

        $issued = ($this->issueToken)(
            user: $user,
            name: $request->token_name,
            abilities: ['*'],
            ttlDays: 7
        );

        return $this->responseFactory->json($issued, 201);
    }

    /**
     * Текущий пользователь.
     */
    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    /**
     * Отозвать текущий токен доступа (если был Bearer).
     */
    public function revokeCurrentToken(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();
        return $this->responseFactory->json(null, 204);
    }
}
