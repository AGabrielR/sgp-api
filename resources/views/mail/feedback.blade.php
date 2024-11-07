<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avaliação de Satisfação - IFMS Coxim</title>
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
        .button-container {
            text-align: center;
            margin: 20px 0;
        }
        .button {
            background-color: #4CAF50;
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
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
        <h2>Avaliação de Satisfação - IFMS Coxim</h2>
    </div>
    <div class="email-body">
        <p>Olá, {{ $user->name }}!</p>

        <p>Esperamos que sua experiência no evento tenha sido satisfatória! Para continuarmos aprimorando a qualidade das nossas atividades, gostaríamos de contar com sua opinião.</p>

        <p>Por favor, clique no botão abaixo para acessar o formulário de avaliação de satisfação:</p>

        <div class="button-container">
            <a href="https://forms.gle/p1FRuuBMQxUrBxydA" class="button" target="_blank">Avaliar Evento</a>
        </div>

        <p>Sua participação é muito importante para nós. Agradecemos pela contribuição!</p>

        <p>Atenciosamente,</p>
        <p>Organização Fecitecx - IFMS Campus Coxim</p>
    </div>
    <div class="email-footer">
        <p>Este é um e-mail automático. Por favor, não responda diretamente a este e-mail.</p>
    </div>
</div>
</body>
</html>
