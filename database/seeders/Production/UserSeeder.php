<?php

namespace Database\Seeders\Production;

use App\Domain\Enum\RoleEnum;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'uuid'      => 'da4d0039-6b0f-4d98-90e6-12f2bbb31765',
                'name'      => 'Coordenação de Pesquisa e Inovação',
                'email'     => 'copei@example.com',
                'password'  => Hash::make('copei2023coxim'),
                'role_uuid' => RoleEnum::ADMINISTRATOR->uuid(),
            ],
            [
                'uuid'      => '3632fa6d-605c-4a74-b472-b9a28395d16d',
                'name'      => 'SERTI',
                'email'     => 'serti@example.com',
                'password'  => Hash::make('serti2023coxim'),
                'role_uuid' => RoleEnum::ADMINISTRATOR->uuid(),
            ],
        ];

        User::upsert($users, ['email'], array_keys($users[0]));
    }
}