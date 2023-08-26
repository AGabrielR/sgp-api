<?php

namespace App\Http\Controllers;

use App\Domain\Services\EventService;
use App\Http\Requests\Event\CreateEventRequest;
use App\Http\Resources\Event\CreateEventResource;
use App\Http\Resources\Event\ListUserEventsResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

/**
 * @group Event
 *
 * APIs for Events
 */

class EventController extends Controller
{
    public function __construct(
        private EventService $eventService,
    ){
    }

    /**
     * Create
     *
     * @bodyParam description string required Descrição ou nome do Evento. Example: FECITECX 2023
     * @bodyParam initial_date string required Data de início do Evento em formato yyyy-mm-dd. Example: 2023-10-01
     * @bodyParam final_date string required Data de término do Evento em formato yyyy-mm-dd. Example: 2023-10-03
     *
     * @response 200 {
     *      "message": "Evento criado!",
     *      "data": {
     *          "event": {
     *              "uuid": "99fba612-e6bf-4c2d-896f-3908f6b53f86",
     *              "description": "FECITECX 2023",
     *              "period": {
     *                  "initial_date": "01/10/2023 00:00:00",
     *                  "final_date": "03/10/2023 23:59:59"
     *              }
     *          }
     *      }
     * }
     *
     * @response status=422 scenario="Erro de validação"
     * {
     *      "message": "Falha ao validar os campos",
     *      "validation_error": "Data do início do evento não confere com o formato Y-m-d."
     * }
     */
    public function create(CreateEventRequest $request): JsonResponse
    {
        $data = $request->validated();

        try {
            $event = $this->eventService->create($data);

            $event = new CreateEventResource($event);

            return $this->buildSuccessResponse(__('message.event.created'), [
                'event' => $event
            ]);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage(), HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * List
     *
     * @queryParam userUuid string O uuid do usuário que deseja listar os eventos (caso não passe, será utilizado o do usuário logado). Example: cd7a6c99-a317-3af5-9c09-40f3dbad5bde
     *
     * @response 200 {
     *      "message": "Eventos listados!",
     *      "data": [
     *          {
     *              "text": "FECITECX 2023 - ADMIN",
     *              "value": "99fba26a-229b-466c-a2f5-8847784c3e5f"
     *          }
     *      ]
     * }
     */
    public function listUserEvents(Request $request): JsonResponse
    {
        $userUuid = $request->get('userUuid');

        if (!$userUuid) {
            $userUuid = auth()->user()->uuid;
        }

        try {
            $events = $this->eventService->listUserEvents($userUuid);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage(), HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
        }

        return $this->buildSuccessResponse(__('message.event.listed'), ListUserEventsResource::collection($events));
    }
}
