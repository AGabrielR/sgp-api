<?php

namespace App\Domain\Services;

use App\Domain\Repositories\EventRepository;
use App\Http\Resources\Auth\PermissionsByEventResource;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Redis;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class EventService
{
    public function __construct(
        private EventRepository   $eventRepository,
        private RoleService       $roleService,
        private PermissionService $permissionService,
    ) {}

    public function create(array $attributes): Model
    {
        $attributes['initial_date'] = Carbon::createFromFormat('Y-m-d', $attributes['initial_date'])->startOfDay()->toDateTimeString();
        $attributes['final_date']   = Carbon::createFromFormat('Y-m-d', $attributes['final_date'])->endOfDay()->toDateTimeString();

        $event = $this->eventRepository->create($attributes);

        $this->eventRepository->saveKnowledgeAreasToEvent($event->uuid);
        $this->eventRepository->saveCriterionToEvent($event->uuid);

        return $event;
    }

    public function update(array $attributes): Model
    {
        $event = $this->eventRepository->findOneBy('uuid', $attributes['uuid']);

        if (! $event) {
            throw new NotFoundHttpException(__('exception.event.not_found'));
        }

        $event->fill($attributes);

        $event->save();

        return $event;
    }

    public function listUserEvents(): ?Collection
    {
        return $this->eventRepository->listUserEvents();
    }

    public function saveEventToSession(string $eventUuid): void
    {
        $user = auth()->user();

        $eventsPossible = $this->listUserEvents();

        $event = $eventsPossible->where('event_uuid', $eventUuid)->first();

        if (!$event) {
            throw new UnauthorizedHttpException(__('exception.event.not_found'));
        }

        addToRedisSession('event', $event->toArray());
    }

    public function saveEventPermission(string $eventUuid): array
    {
        $this->saveEventToSession($eventUuid);

        $session = getRedisSession();

        $role      = $this->roleService->findRoleByUserUuid($session['uuid']);

        $permissions = $this->permissionService->findPermissionsByRole($session['role']['uuid']);

        $permissions = PermissionsByEventResource::collection($permissions);

        $permissionsFormatted = '{' . str_replace([
                '{',
                '}',
            ], '', substr(json_encode($permissions->jsonSerialize()), 1, -1)) . '}';

        $permissionsArrayFormatted = json_decode($permissionsFormatted, true);

        return [
            'role'        => $role,
            'permissions' => $permissionsArrayFormatted,
        ];
    }

    public function getLastEventUuidSendMail(): ?string
    {
        return $this->eventRepository
            ->getLastEventUuidSendMail();
    }

    public function changeSentMail(string $eventUuid)
    {
        return $this->eventRepository
            ->changeSentMail($eventUuid);
    }
}
