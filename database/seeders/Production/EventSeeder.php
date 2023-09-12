<?php

namespace Database\Seeders\Production;

use App\Domain\Enum\RoleEnum;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventSeeder extends Seeder
{
    public function run()
    {
        $initialDate = Carbon::createFromFormat('Y-m-d', '2023-10-02')->startOfDay()->toDateTimeString();
        $finalDate   = Carbon::createFromFormat('Y-m-d', '2023-10-03')->endOfDay()->toDateTimeString();

        $insertQtd = Event::insertOrIgnore([
            'uuid'         => '6e54a1a8-99ec-45a1-9c9e-61c01f89117b',
            'description'  => 'Fecitecx 2023',
            'initial_date' => $initialDate,
            'final_date'   => $finalDate,
        ]);

        if ($insertQtd > 0) {
            $event = Event::where('uuid', '6e54a1a8-99ec-45a1-9c9e-61c01f89117b')->first();

            DB::table('user_role_event')
                ->insert([
                    [
                        'user_uuid'  => 'da4d0039-6b0f-4d98-90e6-12f2bbb31765',
                        'role_uuid'  => RoleEnum::ADMINISTRATOR->uuid(),
                        'event_uuid' => $event->uuid,
                    ],
                    [
                        'user_uuid'  => '3632fa6d-605c-4a74-b472-b9a28395d16d',
                        'role_uuid'  => RoleEnum::SUPPORT->uuid(),
                        'event_uuid' => $event->uuid,
                    ],
                ]);
        }
    }
}