<?php

return [
    'resource'   => [
        'not_found'             => 'A página que você está procurando não existe',
        'method_not_allowed'    => 'Método não permitido',
        'internal_server_error' => 'Erro Interno do Servidor',
    ],
    'auth'       => [
        'invalid_credentials' => 'As credenciais informadas estão incorretas',
        'no_auth'             => 'Usuário não autenticado',
        'no_permission'       => 'Usuário sem permissão para isso!',
    ],
    'validation' => [
        'failed' => 'Falha ao validar os campos',
    ],
    'event'      => [
        'not_found' => 'Evento não encontrado!',
    ],
    'project'    => [
        'already_exists_code'  => 'Neste evento já existe um projeto com o código :code',
        'not_found'            => 'Projeto não encontrado!',
        'cannot_evaluate_area' => 'Você possui um projeto na área :knowledgeArea, portanto não pode avaliar projetos nessa área!'
    ],
];
