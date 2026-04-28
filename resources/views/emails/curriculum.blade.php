<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Solicitud de empleo - Grupocrio.com</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        p { margin: 10px 0; padding: 0; }
        table { border-collapse: collapse; width: 100%; }
        .block { background: #f9f9f9; padding: 20px; margin-bottom: 20px; border-radius: 4px; }
        .title { font-size: 18px; font-weight: bold; color: #c8a84b; margin-bottom: 10px; }
        .subtitle { font-size: 12px; color: #999; margin-bottom: 2px; }
        .contact-table td { padding: 10px; vertical-align: top; }
    </style>
</head>
<body>
    <div style="max-width:600px; margin:0 auto;">

        <div style="text-align:center; margin-bottom:20px;">
            <img style="width:67px;" src="http://grupocrio.engranestudio.com/assets/mail/logo.svg" alt="Grupo Crío">
        </div>

        <div class="block">
            <p class="title">Solicitud de empleo</p>
            <table class="contact-table">
                <tr>
                    <td>
                        <p class="subtitle">Nombre</p>
                        <p>{{ $data['name'] }}</p>
                    </td>
                    <td>
                        <p class="subtitle">Correo electrónico</p>
                        <p>{{ $data['mail'] }}</p>
                    </td>
                </tr>
                <tr>
                    <td>
                        <p class="subtitle">Teléfono</p>
                        <p>{{ $data['tel'] }}</p>
                    </td>
                    <td>
                        <p class="subtitle">Ubicación</p>
                        <p>{{ ucfirst($data['location']) }}</p>
                    </td>
                </tr>
                <tr>
                    <td>
                        <p class="subtitle">Puesto solicitado</p>
                        <p>{{ $data['puesto'] }}</p>
                    </td>
                    <td>
                        <p class="subtitle">CV</p>
                        <p>Adjunto en este correo</p>
                    </td>
                </tr>
            </table>
        </div>

    </div>
</body>
</html>