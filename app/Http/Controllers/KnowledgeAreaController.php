<?php

namespace App\Http\Controllers;

use App\Domain\Services\KnowledgeAreaService;
use App\Http\Requests\KnowledgeArea\CreateKnowledgeAreaRequest;
use App\Http\Requests\KnowledgeArea\SyncForEventRequest;
use App\Http\Requests\KnowledgeArea\SyncForOnlineUserRequest;
use App\Http\Requests\KnowledgeArea\SyncForUserRequest;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * @group KnowledgeArea
 * @authenticated
 *
 * APIs for knowledge areas
 */

class KnowledgeAreaController extends Controller
{
    public function __construct(
        private KnowledgeAreaService $knowledgeAreaService,
    ) {}

    /**
     * Create
     *
     * @bodyParam prefix string required Prefixo definido para àquela área de conhecimento. Example: MDIS
     * @bodyParam description string required Nome dado para àquela área de conhecimento. Example: Multidisciplinar
     *
     * @response 200 {
     *      "message": "Área de conhecimento criada!",
     *      "data": {
     *          "prefix": "TST",
     *          "description": "TESTE",
     *          "id": 6
     *      }
     * }
     *
     * @response status=422 scenario="Erro de validação"
     * {
     *      "message": "Falha ao validar os campos",
     *      "validation_error": "prefix deve ser uma string"
     * }
     */
    public function create(CreateKnowledgeAreaRequest $request): JsonResponse
    {
        try {
            $knowledgeArea = $this->knowledgeAreaService->create($request->toArray());
            return $this->buildSuccessResponse(__('message.knowledge_area.created'), $knowledgeArea);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }
    }

    /**
     * List
     *
     * @response 200 {
     *      "message": "Áreas de conhecimento listadas!",
     *      "data": [
     *          {
     *              "id": 1,
     *              "prefix": "CBS",
     *              "description": "Ciências Biológicas e da Saúde"
     *          },
     *          {
     *              "id": 2,
     *              "prefix": "CET",
     *              "description": "Ciências Exatas e da Terra"
     *          },
     *          {
     *              "id": 3,
     *              "prefix": "CHSAL",
     *              "description": "Ciências Humanas, Sociais Aplicadas e Linguística e Artes"
     *          },
     *          {
     *              "id": 4,
     *              "prefix": "CAE",
     *              "description": "Ciências Agrárias e Engenharias"
     *          },
     *          {
     *              "id": 5,
     *              "prefix": "MDIS",
     *              "description": "Multidisciplinar"
     *          }
     *      ]
     * }
     */
    public function list(): JsonResponse
    {
        try {
            $knowledgeAreas = $this->knowledgeAreaService->list();
            return $this->buildSuccessResponse(__('message.knowledge_area.listed'), $knowledgeAreas);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }
    }

    /**
     * Sync on Event
     *
     * Apenas adiciona ao evento, não remove as que já estão atreladas. Se já está no evento, apenas ignora
     *
     * @bodyParam area_ids int[] required Array com os ids das áreas a serem adicionadas. Example 1
     * @bodyParam event_uuid string optional Uuid do evento. Caso não venha, utiliza o da sessão. Example 9a1442dc-72fd-442d-8e2e-3ad5b685607a
     *
     * @response 200 {
     *      "message": "Áreas de conhecimento adicionadas!",
     *      "data": []
     * }
     *
     */
    public function syncForEvent(SyncForEventRequest $request): JsonResponse
    {
        try {
            $request = $request->validated();
            $areas   = $request['area_ids'];
            $event   = $request['event_uuid'] ?? getRedisSession()['event']['event_uuid'];
            $this->knowledgeAreaService->syncAreasToEvent($areas, $event);
            return $this->buildSuccessResponse(__('message.knowledge_area.synced'), []);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }
    }

    /**
     * Sync on Online User
     *
     * Apenas adiciona ao usuário logado, não remove as que já estão atreladas. Se já está no usuário, apenas ignora
     *
     * @bodyParam area_ids int[] required Array com os ids das áreas a serem adicionadas. Example 1
     *
     * @response 200 {
     *      "message": "Áreas de conhecimento adicionadas!",
     *      "data": []
     * }
     *
     */
    public function syncForOnlineUser(SyncForOnlineUserRequest $request): JsonResponse
    {
        try {
            $request = $request->validated();
            $areas   = $request['area_ids'];
            $user    = getRedisSession();

            $this->knowledgeAreaService->syncForUser($areas, $user['uuid']);

            return $this->buildSuccessResponse(__('message.knowledge_area.synced'), []);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }
    }

    /**
     * Sync on Other User
     *
     * Apenas adiciona ao usuário especificado, não remove as que já estão atreladas. Se já está no usuário, apenas ignora
     *
     * @bodyParam area_ids int[] required Array com os ids das áreas a serem adicionadas. Example 1
     * @reqParam user_uuid string required Uuid do usuário que deseja alterar. Example 1
     *
     * @response 200 {
     *      "message": "Áreas de conhecimento adicionadas!",
     *      "data": []
     * }
     *
     */
    public function syncForUser(SyncForUserRequest $request, string $user_uuid): JsonResponse
    {
        try {
            $request  = $request->validated();
            $areas    = $request['area_ids'];

            $this->knowledgeAreaService->syncForUser($areas, $user_uuid);

            return $this->buildSuccessResponse(__('message.knowledge_area.synced'), []);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }
    }
}