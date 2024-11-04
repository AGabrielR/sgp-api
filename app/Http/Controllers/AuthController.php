<?php

namespace App\Http\Controllers;

use App\Domain\Services\EventService;
use App\Domain\Services\PasswordTokenService;
use App\Domain\Services\UserService;
use App\Http\Requests\Auth\ChangeOnlineUserPasswordRequest;
use App\Http\Requests\Auth\ChangeUserPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\SavePermissionsByEventRequest;
use App\Http\Requests\Auth\SignUpRequest;
use App\Http\Resources\Auth\LoginResource;
use App\Http\Resources\Auth\RoleAndPermissionsResource;
use App\Http\Resources\Auth\SignUpResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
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
        private UserService          $userService,
        private EventService         $eventService,
        private PasswordTokenService $passwordTokenService,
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
            $rolePermissions = $this->eventService->saveEventPermission($request->get('event_uuid'));

            return $this->buildSuccessResponse(__('message.auth.permissions_success'), new RoleAndPermissionsResource($rolePermissions));
        } catch (NotFoundHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_NOT_FOUND);
        } catch (UnauthorizedHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_UNAUTHORIZED);
        }
    }

    /**
     * Change User Online Temporary Password
     *
     * @authenticated
     *
     * @bodyParam new_password string required Nova Senha do usuário. Example: newpassword
     * @bodyParam confirm_new_password string required Confirmação da nova Senha do usuário. Example: newpassword
     *
     * @response 200 {
     *      "message": "Senha alterada!",
     *      "data": []
     * }
     *
     * @response 401 Scenario="Usuário online não tem senha temporária." { "message": "Usuário não possui senha temporária para alterar!" }
     *
     */

    public function changeOnlineUserPassword(ChangeOnlineUserPasswordRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();
            $data        = $request->validated();
            $newPassword = $data['new_password'];

            $userSession    = getRedisSession();
            $userOnlineUuid = $userSession['uuid'];

            $this->userService->changeUserPassword($userOnlineUuid, $newPassword, true);
            DB::commit();
        } catch (UnauthorizedHttpException $exception) {
            DB::rollBack();
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_UNAUTHORIZED);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->buildErrorResponse($exception->getMessage());
        }

        return $this->buildSuccessResponse(__('message.user.password_changed'));
    }

    /**
     * Request email Forgotten Password
     *
     * @bodyParam email string required Email do usuário que esqueceu a senha. Example: test@example.com
     *
     * @response 200 {
     *      "message": "Email enviado!",
     *      "data": []
     * }
     *
     * @response 404 Scenario="Usuário não encontrado" { "message": "Usuário não encontrado!" }
     */

    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            $userData = $this->userService->findOneBy('email', $data['email']);

            $this->userService->sendEmailResetPassword($userData);
            return $this->buildSuccessResponse(__('message.mail.sent'));
        } catch (NotFoundHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Change user password where has requested forgotten password email
     *
     * @bodyParam email string required Email do usuário que deseja resetar a senha. Example: test@example.com
     * @bodyParam token string required Token que o usuário recebeu via e-mail. Example: d1df5
     * @bodyParam new_password string required Nova senha do usuário. Example: newpassword
     * @bodyParam confirm_new_password string required Confirmação da nova senha do usuário. Example: newpassword
     *
     * @response 200 {
     *      "message": "Senha alterada!",
     *      "data": []
     * }
     *
     * @response 401 { "message": "O token ou o email informado são inválidos." }
     */
    public function changeUserPassword(ChangeUserPasswordRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();
            $data = $request->validated();

            $this->passwordTokenService->validateToken($data['token'], $data['email']);
            $user = $this->userService->findOneBy('email', $request['email']);

            $this->userService->changeUserPassword($user->uuid, $request['new_password']);
            DB::commit();
            return $this->buildSuccessResponse(__('message.user.password_changed'), []);
        } catch (UnauthorizedHttpException $exception) {
            DB::rollBack();
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_UNAUTHORIZED);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Sign-up as a new user
     *
     * @bodyParam name string required Nome do usuário que está se cadastrando. Example: Avaliador Teste
     * @bodyParam email string required Email do usuário que está se cadastrando. Example: test@example.com
     * @bodyParam contact string required Telefone do usuário que está se cadastrando. Example: 67999999999
     * @bodyParam document string required Documento do usuário que está se cadastrando. Example: 12345678910
     * @bodyParam password string required Senha do usuário que está se cadastrando. Example: password_test@123
     * @bodyParam confirm_password string required Confirmação da senha do usuário que está se cadastrando. Example: password_test@123
     * @bodyParam confirm_password string required Confirmação da senha do usuário que está se cadastrando. Example: password_test@123
     * @bodyParam knowledge_areas int[] required Áreas de Conhecimento do usuário que deseja alterar. Example: [
     *   1, 2, 3, 4, 5
     *  ]*
     *
     *
     * @response 200 {
     *     "message": "Usuário criado!",
     *     "data": {
     *         "uuid": "9d67af69-9053-4522-a127-6038dc3ac66c",
     *         "name": "Avaliador Teste",
     *         "email": "test@example.com",
     *         "contact": "67999999999",
     *         "document": "12345678910",
     *         "temporary_password": null,
     *         "role": "Avaliador",
     *         "is_approved": false,
     *         "knowledge_areas": [
     *             "Ciências Biológicas e da Saúde",
     *             "Ciências Exatas e da Terra",
     *             "Ciências Humanas, Sociais Aplicadas e Linguística e Artes",
     *             "Ciências Agrárias e Engenharias",
     *             "Multidisciplinar"
     *         ]
     *     }
     * }
     *
     * @response 401 { "message": "O token ou o email informado são inválidos." }
     */
    public function signUp(SignUpRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();
            $data = $request->validated();

            $user = $this->userService
                ->createUser($data, false);

            DB::commit();
            return $this->buildSuccessResponse(__('message.user.created'), new SignUpResource($user));
        } catch (UnauthorizedHttpException $exception) {
            DB::rollBack();
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_UNAUTHORIZED);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
