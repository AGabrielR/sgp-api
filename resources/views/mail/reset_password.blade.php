<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset de Senha</title>
    <style>
        body {
            font-family: Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            text-align: center;
        }
        .container {
            margin: 20px auto;
            padding: 20px;
            width: 100%;
            max-width: 600px;
            background-color: #ffffff;
            border: 1px solid #d3d3d3;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            box-sizing: border-box; /* Inclui padding e border no cálculo da largura */
        }
        .content {
            margin: 0;
            padding: 0;
            font-size: 16px;
        }
        .token {
            display: inline-block; /* Ajusta o token para evitar quebra de layout */
            margin: 20px auto;
            padding: 10px;
            font-size: 18px;
            font-weight: bold;
            border: 1px solid #d3d3d3;
            border-radius: 5px;
            background-color: #f9f9f9;
            word-break: break-word; /* Garante que o token não quebre o layout em telas pequenas */
            max-width: 90%; /* Garante que o token não exceda a largura do container */
        }

        /* Estilos para modo escuro */
        @media (prefers-color-scheme: dark) {
            body {
                background-color: #333333;
            }
            .container {
                background-color: #444444;
                border-color: #555555;
            }
            .content {
                color: #f4f4f4;
            }
            .token {
                background-color: #555555;
                color: #ffffff;
                border-color: #666666;
            }
        }

        @media (max-width: 600px) {
            .content {
                font-size: 14px; /* Reduz o tamanho da fonte em telas menores */
            }
            .token {
                font-size: 16px; /* Ajusta o tamanho da fonte do token */
                padding: 8px; /* Reduz o padding para caber melhor em telas menores */
            }
        }
    </style>
</head>
<body>
<div class="container">
    <p class="content">Olá, {{$user->name}}!</p>
    <p class="content">Recebemos sua solicitação para redefinir a senha.</p>
    <p class="content">Para concluir o processo, por favor, insira o código de verificação abaixo na página de redefinição de senha:</p>
    <div class="token">{{$token->token}}</div>
    <p class="content">Se você não solicitou essa alteração, pode ignorar este e-mail.</p>
    <p class="content">Atenciosamente,</p>
    <p class="content">Equipe de Suporte</p>
</div>
</body>
</html>
