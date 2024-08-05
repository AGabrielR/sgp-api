<?php

namespace App\Http\Controllers;

use App\Domain\Services\UserService;
use App\Http\Requests\User\CreateEvaluatorRequest;
use App\Http\Requests\User\EditUserRequest;
use App\Http\Resources\User\FindUserByEmailResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * @group User
 */
class UserController extends Controller
{
    public function __construct(
        private UserService $userService,
    ) {}

    public function createEvaluator(CreateEvaluatorRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = $this->userService->import($data);

        return $this->buildSuccessResponse(__('message.user.evaluator_created'), $user);
    }

    /**
     * Verify By Email
     *
     * @urlParam email string required O email que você está buscando um usuário. Example: email@example.com
     *
     * @response 200 scenario = "Usuário encontrado"
     * {
     *     "message": "Usuário encontrado!",
     *     "data": {
     *         "uuid": "9a491f95-f194-44e3-92d0-cd7d51047a80",
     *         "name": "Antonio Gabriel",
     *         "email": "gabrielreis130@gmail.com",
     *         "contact": "62983041411",
     *         "document": "04117332066",
     *         "created_at": "2023-10-04 03:02:12",
     *         "updated_at": "2023-10-04 03:02:12",
     *         "events": {
     *             "uuid": "6e54a1a8-99ec-45a1-9c9e-61c01f89117b",
     *             "description": "Fecitecx 2023",
     *             "initial_date": "2023-10-02 00:00:00",
     *             "final_date": "2023-10-03 23:59:59",
     *             "role": {
     *                 "uuid": "4ace9486-e99e-4768-beaf-c4372ad1d3df",
     *                 "name": "Administrador",
     *                 "searchable": "administrator"
     *             }
     *         },
     *         "knowledgeArea": [
     *             {
     *                 "id": 1,
     *                 "description": "Ciências Biológicas e da Saúde",
     *                 "prefix": "CBS"
     *             },
     *             {
     *                 "id": 2,
     *                 "description": "Ciências Exatas e da Terra",
     *                 "prefix": "CET"
     *             },
     *             {
     *                 "id": 3,
     *                 "description": "Ciências Humanas, Sociais Aplicadas e Linguística e Artes",
     *                 "prefix": "CHSAL"
     *             },
     *             {
     *                 "id": 4,
     *                 "description": "Ciências Agrárias e Engenharias",
     *                 "prefix": "CAE"
     *             },
     *             {
     *                 "id": 5,
     *                 "description": "Multidisciplinar",
     *                 "prefix": "MDIS"
     *             }
     *         ]
     *     }
     * }
     *
     * @response 404 scenario="Usuário não encontrado!"
     * {
     *     "message": "Usuário não encontrado!"
     * }
     *
     * @response 422 scenario="Email inválido."
     * {
     *     "message": "Falha ao validar os campos",
     *     "validation_error": "email deve ser um endereço de e-mail válido."
     * }
     *
     */
    public function verifyUserByEmail(string $email): JsonResponse
    {
        try {
            $validator = Validator::make(
                [
                    'email' => $email,
                ],
                [
                    'email' => 'email',
                ],
            );

            if ($validator->fails()) {
                $message = __(
                    $validator->errors()->all()[0],
                    [
                        'attribute' => $validator->errors()->keys()[0],
                    ],
                );

                throw new UnprocessableEntityHttpException(__($message));
            }

            $user = $this->userService->verifyUserByEmail($email);

            $user = FindUserByEmailResource::make($user);

        } catch (NotFoundHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), HttpResponse::HTTP_NOT_FOUND);
        }

        return $this->buildSuccessResponse(__('message.user.found'), $user);
    }

    public function editUserInfo(EditUserRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            $user = $this->userService->editUserInfo($data);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }

        return $this->buildSuccessResponse(__('message.user.updated'), $user);
    }
}