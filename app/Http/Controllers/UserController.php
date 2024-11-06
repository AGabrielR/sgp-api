<?php

namespace App\Http\Controllers;

use App\Domain\Services\UserService;
use App\Http\Requests\User\CreateEvaluatorRequest;
use App\Http\Requests\User\EditUserRequest;
use App\Http\Resources\User\CreateUserResource;
use App\Http\Resources\User\FindUserByUuidResource;
use App\Http\Resources\User\ListUsersResourceCollection;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * @group User
 */
class UserController extends Controller
{
    public function __construct(
        private UserService $userService,
    ) {}

    /**
     * Create a new evaluator
     *
     * @bodyParam name string required Nome do usuário que está sendo cadastrado. Example: Avaliador Teste
     * @bodyParam email string required Email do usuário que está sendo cadastrado. Example: test@example.com
     * @bodyParam contact string required Telefone do usuário que está sendo cadastrado. Example: 67999999999
     * @bodyParam document string required Documento do usuário que está sendo cadastrado. Example: 12345678910
     * @bodyParam password string required Senha do usuário que está sendo cadastrado. Example: password_test@123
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
     *         "temporary_password": true,
     *         "role": "Avaliador",
     *         "is_approved": true,
     *         "knowledge_areas": [
     *              {
     *                  "prefix": "CBS",
     *                  "description": "Ciências Biológicas e da Saúde"
     *              },
     *              {
     *                  "prefix": "CET",
     *                  "description": "Ciências Exatas e da Terra"
     *              },
     *              {
     *                  "prefix": "CHSAL",
     *                  "description": "Ciências Humanas, Sociais Aplicadas e Linguística e Artes"
     *              },
     *              {
     *                  "prefix": "CAE",
     *                  "description": "Ciências Agrárias e Engenharias"
     *              },
     *              {
     *                  "prefix": "MDIS",
     *                  "description": "Multidisciplinar"
     *              }
     *          ]
     *     }
     * }
     *
     */
    public function createEvaluator(CreateEvaluatorRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();
            $data = $request->validated();
            $data['temporary_password'] = true;
            $user = $this->userService->createUser($data);
            DB::commit();
            return $this->buildSuccessResponse(__('message.user.created'), CreateUserResource::make($user));
        } catch (UnauthorizedHttpException $exception) {
            DB::rollback();
            return $this->buildErrorResponse($exception, HttpResponse::HTTP_UNAUTHORIZED);
        }
    }

    /**
     * Verify By Uuid
     *
     * @urlParam uuid string required O uuid que você está buscando um usuário. Example: 9a491f95-f194-44e3-92d0-cd7d51047a80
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
    public function verifyUserByUuid(string $uuid): JsonResponse
    {
        try {
            $validator = Validator::make(
                [
                    'uuid' => $uuid,
                ],
                [
                    'uuid' => 'uuid',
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

            $user = $this->userService->verifyUserByUuid($uuid);

            $user = FindUserByUuidResource::make($user);

        } catch (NotFoundHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), HttpResponse::HTTP_NOT_FOUND);
        }

        return $this->buildSuccessResponse(__('message.user.found'), $user);
    }

    /**
     * Update user info
     *
     * @bodyParam uuid string required Uuid do usuário que deseja alterar. Example: 6e54a1a8-99ec-45a1-9c9e-61c01f89117b
     * @bodyParam name string required Novo nome do usuário que deseja alterar. Example: João
     * @bodyParam email string required Novo email do usuário que deseja alterar. Example: example@test.com
     * @bodyParam contact string required Novo telefone do usuário que deseja alterar. Example: +55 67 99363-3213
     * @bodyParam document string required Novo CPF do usuário que deseja alterar. Example: 889.962.370-86
     * @bodyParam knowledge_areas int[] required Áreas de Conhecimento do usuário que deseja alterar. Example: [
     *  1, 2, 3
     * ]
     * @bodyParam change_password bool required Define se o usuário vai possuir uma nova senha temporária. Example: 1
     *
     * @response 200 {
     *      "message": "Usuário alterado!",
     *      "data": {
     *          "uuid": "9a491f95-f194-44e3-92d0-cd7d51047a80",
     *          "name": "Antonio Gabriel",
     *          "email": "gabrielreis130@gmail.com",
     *          "contact": "67996605633",
     *          "document": "88807231115",
     *          "email_verified_at": null,
     *          "temporary_password": 0,
     *          "created_at": "2023-10-04T03:02:12.000000Z",
     *          "updated_at": "2024-08-10T21:30:47.000000Z",
     *          "deleted_at": null,
     *          "knowledge_area": [
     *              {
     *                  "id": 1,
     *                  "prefix": "CBS",
     *                  "description": "Ciências Biológicas e da Saúde",
     *                  "pivot": {
     *                      "user_uuid": "9a491f95-f194-44e3-92d0-cd7d51047a80",
     *                      "knowledge_area_id": 1
     *                  }
     *              },
     *              {
     *                  "id": 2,
     *                  "prefix": "CET",
     *                  "description": "Ciências Exatas e da Terra",
     *                  "pivot": {
     *                      "user_uuid": "9a491f95-f194-44e3-92d0-cd7d51047a80",
     *                      "knowledge_area_id": 2
     *                  }
     *              },
     *              {
     *                  "id": 3,
     *                  "prefix": "CHSAL",
     *                  "description": "Ciências Humanas, Sociais Aplicadas e Linguística e Artes",
     *                  "pivot": {
     *                      "user_uuid": "9a491f95-f194-44e3-92d0-cd7d51047a80",
     *                      "knowledge_area_id": 3
     *                  }
     *              },
     *              {
     *                  "id": 4,
     *                  "prefix": "CAE",
     *                  "description": "Ciências Agrárias e Engenharias",
     *                  "pivot": {
     *                      "user_uuid": "9a491f95-f194-44e3-92d0-cd7d51047a80",
     *                      "knowledge_area_id": 4
     *                  }
     *              },
     *              {
     *                  "id": 5,
     *                  "prefix": "MDIS",
     *                  "description": "Multidisciplinar",
     *                  "pivot": {
     *                      "user_uuid": "9a491f95-f194-44e3-92d0-cd7d51047a80",
     *                      "knowledge_area_id": 5
     *                  }
     *              }
     *          ]
     *      }
     * }
     */
    public function editUserInfo(EditUserRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();
            $data = $request->validated();

            $user = $this->userService->editUserInfo($data);
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->buildErrorResponse($exception->getMessage());
        }

        return $this->buildSuccessResponse(__('message.user.updated'), $user);
    }

    /**
     * List
     * @queryParam is_approved bool Filtrar somente por usuários aprovados ou não. Example: 1
     * @queryParam knowledge_areas int[] Filtrar áreas de conhecimentos dos usuários. Example: [1, 2, 3]
     * @queryParam name string Trecho do nome do usuário. Example: Teste
     * @queryParam email string Trecho do email do usuário. Example: test
     * @queryParam order_desc bool Se deve ordenar em ordem decrescente. Example: 1
     * @queryParam order_by string Nome do campo que se deve ser ordenado. Example: created_at
     * @queryParam per_page int Quantidade de itens por página. Example: 15
     * @queryParam page int Número da página. Example: 1
     *
     * @response 200 {
     *      "message": "Usuários listados!",
     *      "data": [
     *          {
     *              "uuid": "3632fa6d-605c-4a74-b472-b9a28395d16d",
     *              "name": "SERTI",
     *              "email": "serti@example.com",
     *              "is_approved": true,
     *              "contact": null,
     *              "document": null,
     *              "temporary_password": false,
     *              "knowledge_areas": [],
     *              "role": {
     *                  "uuid": "4ace9486-e99e-4768-beaf-c4372ad1d3df",
     *                  "name": "Administrador",
     *                  "is_evaluator": 0,
     *                  "is_admin": 1
     *              }
     *          },
     *          {
     *              "uuid": "9d634ed2-7aa3-4029-be19-73481320160c",
     *              "name": "Orientador não informado",
     *              "email": "orientador@mail.com",
     *              "is_approved": true,
     *              "contact": null,
     *              "document": null,
     *              "temporary_password": false,
     *              "knowledge_areas": [
     *                  "Ciências Biológicas e da Saúde",
     *                  "Ciências Exatas e da Terra",
     *                  "Ciências Humanas, Sociais Aplicadas e Linguística e Artes",
     *                  "Ciências Agrárias e Engenharias",
     *                  "Multidisciplinar"
     *              ],
     *              "role": {
     *                  "uuid": "ab60cffa-6f99-4f2c-a791-3b58f255e661",
     *                  "name": "Avaliador",
     *                  "is_evaluator": 1,
     *                  "is_admin": 0
     *              }
     *          }
     *      ],
     *      "meta": {
     *          "pages": 13,
     *          "count": 2,
     *          "per_page": 2,
     *          "current_page": 1,
     *          "first": 1,
     *          "last": 2,
     *          "total": 26
     *      },
     *      "links": {
     *          "first_page": "http://localhost:8080/api/user?page=1",
     *          "last_page": "http://localhost:8080/api/user?page=13",
     *          "previous": null,
     *          "next": "http://localhost:8080/api/user?page=2"
     *      }
     * }
     */
    public function listUsers(Request $request): JsonResponse
    {
        try {
            $data = $request->toArray();

            $users = $this->userService
                ->listUsers($data);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }

        return $this->buildSuccessResponse(__('message.user.listed'), new ListUsersResourceCollection($users));
    }
}