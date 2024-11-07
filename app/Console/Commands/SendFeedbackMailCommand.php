<?php

namespace App\Console\Commands;

use App\Domain\Services\EventService;
use App\Domain\Services\UserService;
use App\Mail\FeedbackMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendFeedbackMailCommand extends Command
{
    protected $signature = 'sgp:send-feedback-mail-command';

    protected $description = 'Envia e-mail para todos que realizaram uma avaliação naquela feira logo após o término do evento.';

    public function handle()
    {
        $this->info('Iniciando command');

        /** @var UserService $userService */
        $userService = app(UserService::class);

        /** @var EventService $eventService */
        $eventService = app(EventService::class);

        $eventUuid = $eventService->getLastEventUuidSendMail();

        if (!$eventUuid) {
            $this->info('Todos os eventos já receberam e-mail');
            return 0;
        }

        $users = $userService->getUsersEvaluatedByEvent($eventUuid);

        $this->info(now()->timestamp . ' - Iniciando envio dos emails');
        foreach ($users as $user) {
            $this->info(now()->timestamp . ' - ' . $user->email);
            Mail::to($user->email)
                ->queue(new FeedbackMail($user));
        }

        $eventService->changeSentMail($eventUuid);

        $this->info(now()->timestamp . ' - Finalizando envio dos emails');
        return 0;
    }
}
