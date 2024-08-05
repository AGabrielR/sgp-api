<?php

namespace App\Http\Controllers;

use App\Domain\Services\EventService;
use App\Domain\Services\PermissionService;
use App\Domain\Services\RoleService;
use App\Domain\Services\UserService;
use App\Http\Requests\Auth\ChangeOnlineUserPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\SavePermissionsByEventRequest;
use App\Http\Resources\Auth\LoginResource;
use App\Http\Resources\Auth\PermissionsByEventResource;
use App\Http\Resources\Auth\RoleAndPermissionsResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

/**
 * @group Authentication
 * @unauthenticated
 *
 * APIs for auth
 */
class AuthController extends Controller
{

    public function __construct(
        private UserService       $userService,
        private EventService      $eventService,
        private PermissionService $permissionService,
        private RoleService       $roleService,
    ) {}

    /**
     * Sign-in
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

            $token = $this->userService->findForLogin($email, $password);
            $user  = new LoginResource(auth()->user());

            setRedisSession($user->jsonSerialize());

            return $this->buildSuccessResponse(
                __('message.auth.success'),
                [
                    'authorization' => $token,
                    'user'          => $user,
                ],
            );
        } catch (UnauthorizedHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_UNAUTHORIZED);
        }
    }

    /**
     * Save Permissions and Role by Event
     *
     * @authenticated
     *
     * @bodyParam event_uuid string required Uuid do evento selecionado. Example: 6e54a1a8-99ec-45a1-9c9e-61c01f89117b
     *
     * @response 200 {
     *      "message": "Permissões salvas com sucesso!",
     *      "data": {
     *          "role": {
     *              "uuid": "4ace9486-e99e-4768-beaf-c4372ad1d3df",
     *              "name": "Administrador",
     *              "is_admin": true,
     *              "is_evaluator": false
     *          },
     *          "permissions": {
     *              "evaluations": [
     *                  "create",
     *                  "inactivate",
     *                  "show"
     *              ],
     *              "events": [
     *                  "create",
     *                  "update"
     *              ],
     *              "knowledge-areas": [
     *                  "create",
     *                  "inactivate",
     *                  "list",
     *                  "update"
     *              ],
     *              "projects": [
     *                  "create",
     *                  "inactivate",
     *                  "update"
     *              ],
     *              "reports": [
     *                  "access"
     *              ],
     *              "users": [
     *                  "create",
     *                  "inactivate",
     *                  "update"
     *              ]
     *          }
     *      }
     * }
     *
     * @response 401 scenario="Sem acesso ao evento" {"message": "Usuário sem permissão para isso!"}
     */
    public function savePermissionsByEvent(SavePermissionsByEventRequest $request): JsonResponse
    {
        try {
            $this->eventService->saveEventToSession($request->get('event_uuid'));

            $session = getRedisSession();

            $eventUuid = $session['event']['event_uuid'];
            $role      = $this->roleService->findRoleByEventUuid($eventUuid);

            addToRedisSession('role', $role);

            $permissions = $this->permissionService->findPermissionsByEventAndRole($eventUuid, $role->uuid);

            $permissions = PermissionsByEventResource::collection($permissions);

            $permissionsFormatted = '{' . str_replace([
                    '{',
                    '}',
                ], '', substr(json_encode($permissions->jsonSerialize()), 1, -1)) . '}';

            $permissionsArrayFormatted = json_decode($permissionsFormatted, true);

            addToRedisSession('permissions', $permissionsArrayFormatted);

            $rolePermissions = [
                'role'        => $role,
                'permissions' => $permissionsArrayFormatted,
            ];

            return $this->buildSuccessResponse(__('message.auth.permissions_success'), new RoleAndPermissionsResource($rolePermissions));
        } catch (NotFoundHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_NOT_FOUND);
        } catch (UnauthorizedHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_UNAUTHORIZED);
        }
    }

    public function changeOnlineUserPassword(ChangeOnlineUserPasswordRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();
                $data     = $request->validated();
                $newPassword = $data['new_password'];

                $userSession = getRedisSession();
                $userOnlineUuid = $userSession['uuid'];
                $userOnlineIsTemporaryPassword = $userSession['temporary_password'];

                $this->userService->changeUserPassword($userOnlineUuid, $newPassword, $userOnlineIsTemporaryPassword);
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->buildErrorResponse($exception->getMessage());
        }

        return $this->buildSuccessResponse(__('message.user.password_changed'), []);
    }
}
