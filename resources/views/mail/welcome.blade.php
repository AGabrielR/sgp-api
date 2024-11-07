<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boas-vindas ao Sistema de Avaliação de Feiras - IFMS Coxim</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background-color: #4CAF50; /* Verde suave */
            color: #fff;
            padding: 20px;
            text-align: center;
        }
        .email-header h2 {
            margin: 0;
        }
        .email-body {
            padding: 20px;
        }
        .email-body p {
            line-height: 1.6;
        }
        .email-body a {
            color: #4CAF50;
            text-decoration: none;
            font-weight: bold;
        }
        .credentials {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .credentials li {
            list-style: none;
            margin: 8px 0;
        }
        .email-footer {
            font-size: 0.9em;
            color: #777;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>
<div class="email-container">
    <div class="email-header">
        <h2>Bem-vindo(a) ao Sistema de Avaliação de Feiras do IFMS Coxim!</h2>
    </div>
    <div class="email-body">
        <p>Olá, {{ $user->name }}!</p>

        <p>Estamos felizes em tê-lo(a) conosco para este evento. Na data da feira, pedimos que acesse o nosso site:</p>
        <p><a href="https://ifmscx.pro.br" target="_blank">https://ifmscx.pro.br</a></p>

        <p>Utilize as seguintes credenciais para acessar o sistema:</p>
        <div class="credentials">
            <ul>
                <li><strong>Email:</strong> {{ $user->email }}</li>
                <li><strong>Senha:</strong> {{ substr($user->document, 0, 4) }}</li>
            </ul>
        </div>

        <p>No final do evento, você receberá um certificado de participação, que será registrado no SUAP. Em breve, entraremos em contato para mais informações.</p>

        <p>Se precisar de ajuda, estamos à disposição.</p>

        <p>Atenciosamente,</p>
        <p>Organização Fecitecx - IFMS Campus Coxim</p>
    </div>
    <div class="email-footer">
        <p>Este é um e-mail automático. Por favor, não responda diretamente a este e-mail.</p>
    </div>
</div>
</body>
</html>
