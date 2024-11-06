<?php

return [
    'resource'       => [
        'not_found'             => 'A página que você está procurando não existe',
        'method_not_allowed'    => 'Método não permitido',
        'internal_server_error' => 'Erro Interno do Servidor',
    ],
    'auth'           => [
        'invalid_credentials' => 'As credenciais informadas estão incorretas',
        'no_auth'             => 'Usuário não autenticado',
        'no_permission'       => 'Usuário sem permissão para isso!',
    ],
    'token_password' => [
        'already_requested' => 'Já existe uma requisição de reset de senha para este usuário!',
        'not_exist'         => 'O token ou o email informado são inválidos.',
    ],
    'validation'     => [
        'failed' => 'Falha ao validar os campos',
    ],
    'event'          => [
        'not_found'   => 'Evento não encontrado!',
        'hasnt_start' => 'Evento ainda não iniciou!',
        'finished'    => 'Evento já finalizado!',
    ],
    'project'        => [
        'already_exists_code'     => 'Neste evento já existe um projeto com o código :code',
        'not_found'               => 'Projeto não encontrado!',
        'cannot_evaluate_area'    => 'Você não possui permissão para avaliar projetos nessa área :knowledgeArea!',
        'validation_code_invalid' => 'O código de validação informado é inválido!',
    ],
    'evaluation'     => [
        'duplicated_sub_criterion'                   => 'Você está tentando avaliar o sub critério :sub_criterion mais de uma vez!',
        'required_sub_criterion'                     => 'Para a categoria :category, são obrigatórios os sub critérios :sub_criterion_required',
        'project_already_evaluated'                  => 'Você já avaliou esse projeto!',
        'project_not_found_or_not_evaluated_by_user' => 'O projeto que você está procurando não existe ou não foi avaliado por esse usuário!',
    ],
    'user'           => [
        'not_found'                   => 'Usuário não encontrado!',
        'dont_has_temporary_password' => 'Usuário não possui senha temporária para alterar!',
        'duplicated_mail'             => 'Já existe um usuário cadastrado com esse e-mail!',
    ],
];
