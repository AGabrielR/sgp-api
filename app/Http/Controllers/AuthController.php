<?php

namespace App\Http\Controllers;

use App\Domain\Services\UserService;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\Auth\LoginResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

//use Illuminate\Http\Request;

/**
 * @group Authentication
 * @unauthenticated
 *
 * APIs for auth
 */

class AuthController extends Controller
{

    public function __construct(
        private UserService $userService
    ){
    }

    /**
     * BodyParameters
     *
     * @bodyParam email string required O email do usuário que está tentando autenticar. Example: test@example.com
     * @bodyParam password string required A senha do usuário que está tentando autenticar. Example: password
     *
     * @response 200 {
     *     "message": "Usuário autenticado com sucesso",
     *     "data": {
     *         "authorization": {
     *             "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L2FwaS9hdXRoL2xvZ2luIiwiaWF0IjoxNjkxODU0MDIwLCJleHAiOjE2OTE4NTc2MjAsIm5iZiI6MTY5MTg1NDAyMCwianRpIjoiRnZxWW1mS1JudzJNbExuOCIsInN1YiI6IjE5MmRkZWVmLTQzZWUtMzZmNS1iMjc4LTJjYzhmN2VkY2M3OCIsInBydiI6IjIzYmQ1Yzg5NDlmNjAwYWRiMzllNzAxYzQwMDg3MmRiN2E1OTc2ZjcifQ.zZydeG4oNuB-pX9AKOXQbtJVCD8HLLsUDAAgs9Zb1f4",
     *             "type": "bearer"
     *         },
     *         "user": {
     *             "uuid": "192ddeef-43ee-36f5-b278-2cc8f7edcc78",
     *             "name": "Test User",
     *             "email": "test@example.com"
     *         }
     *     }
     * }
     *
     * @response status=401 scenario="Credenciais inválidas" {"message": "As credenciais informadas estão incorretas"}
     *
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $email    = $request->get('email');
            $password = $request->get('password');

            $token    = $this->userService->findForLogin($email, $password);
            $user     = New LoginResource(auth()->user());

            return $this->buildSuccessResponse(
                __('message.auth.success'),
                [
                    'authorization' => $token,
                    'user'          => $user,
                ]
            );
        } catch (UnauthorizedHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_UNAUTHORIZED);
        }
    }
}
