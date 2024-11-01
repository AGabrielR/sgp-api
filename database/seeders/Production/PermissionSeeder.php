<?php

namespace Database\Seeders\Production;

use App\Domain\Enum\ModuleEnum;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            [
                'module_id'   => ModuleEnum::KNOWLEDGE_AREAS->value,
                'description' => 'Cadastrar área de conhecimento',
                'action'      => 'create',
                'uuid'        => '72f81e1c-2358-4453-8381-b2d99b28671f',
            ],
            [
                'module_id'   => ModuleEnum::KNOWLEDGE_AREAS->value,
                'description' => 'Listar áreas de conhecimento',
                'action'      => 'list',
                'uuid'        => 'f444a4b6-4745-4ab1-8844-2b3d52989499',
            ],
            [
                'module_id'   => ModuleEnum::KNOWLEDGE_AREAS->value,
                'description' => 'Atualizar área de conhecimento',
                'action'      => 'update',
                'uuid'        => '9d4e5ecd-78ec-4ff4-a9f4-0e18cfdd30e1',
            ],
            [
                'module_id'   => ModuleEnum::KNOWLEDGE_AREAS->value,
                'description' => 'Inativar área de conhecimento',
                'action'      => 'inactivate',
                'uuid'        => '498b4f22-cb2f-4fda-9d9a-baf681a3646b',
            ],
            [
                'module_id'   => ModuleEnum::PROJECTS->value,
                'description' => 'Cadastrar projetos',
                'action'      => 'create',
                'uuid'        => '76135989-fec9-42b3-a79e-1e04b44b2c58',
            ],
            [
                'module_id'   => ModuleEnum::PROJECTS->value,
                'description' => 'Atualizar projetos',
                'action'      => 'update',
                'uuid'        => '0fb0e412-3571-4455-acaf-86dff413aa7d',
            ],
            [
                'module_id'   => ModuleEnum::PROJECTS->value,
                'description' => 'Inativar projetos',
                'action'      => 'inactivate',
                'uuid'        => '0d8213eb-8407-4e2e-8754-968fc7c7470a',
            ],
            [
                'module_id'   => ModuleEnum::REPORTS->value,
                'description' => 'Gerar relatórios',
                'action'      => 'access',
                'uuid'        => '2f3b59e5-ff54-49a7-bb1a-bc797e78b363',
            ],
            [
                'module_id'   => ModuleEnum::EVENTS->value,
                'description' => 'Cadastrar eventos',
                'action'      => 'create',
                'uuid'        => '90cba69a-7c5b-483f-bae3-883d58aa5cdf',
            ],
            [
                'module_id'   => ModuleEnum::EVENTS->value,
                'description' => 'Atualizar eventos',
                'action'      => 'update',
                'uuid'        => '9820b018-085a-48e3-aab1-4eaecbcb6d8f',
            ],
            [
                'module_id'   => ModuleEnum::EVALUATIONS->value,
                'description' => 'Realizar avaliação',
                'action'      => 'create',
                'uuid'        => 'eb0ebbc5-3ec6-49cf-9d1d-41ba2bb7c5c4',
            ],
            [
                'module_id'   => ModuleEnum::EVALUATIONS->value,
                'description' => 'Visualizar avaliações',
                'action'      => 'show',
                'uuid'        => 'd93f6f68-3b90-4a2d-95fe-ea362f1fc472',
            ],
            [
                'module_id'   => ModuleEnum::EVALUATIONS->value,
                'description' => 'Inativar avaliação',
                'action'      => 'inactivate',
                'uuid'        => '63f6034a-3bf7-43ed-bfee-05069e9dc460',
            ],
            [
                'module_id'   => ModuleEnum::USERS->value,
                'description' => 'Criar usuários',
                'action'      => 'create',
                'uuid'        => '0c6ed4a9-5bd5-41cc-b40b-bb44892a4b47',
            ],
            [
                'module_id'   => ModuleEnum::USERS->value,
                'description' => 'Alterar usuários',
                'action'      => 'update',
                'uuid'        => 'beacb6ba-b02f-4641-8f9c-0e1397c73ade',
            ],
            [
                'module_id'   => ModuleEnum::USERS->value,
                'description' => 'Inativar usuários',
                'action'      => 'inactivate',
                'uuid'        => '9ef1f6c2-5d5d-41bb-b20e-c06d7fa55def',
            ],
            [
                'module_id'   => ModuleEnum::USERS->value,
                'description' => 'Listar usuários',
                'action'      => 'list',
                'uuid'        => '74dcd385-fce7-4bd3-9f41-8beabd80662b',
            ],
        ];

        Permission::upsert($permissions, ['module_uuid', 'action'], ['description', 'action']);
    }
}









