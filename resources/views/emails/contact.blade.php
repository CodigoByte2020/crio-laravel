<!doctype html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Grupocrio.com</title>
    <style>
        body, #bodyTable { background-color: #FAFAFA; margin: 0; padding: 0; width: 100%; font-family: sans-serif, arial, helvetica; }
        #bodyCell { padding: 10px; }
        .templateContainer { max-width: 600px !important; }
        .block { border: 1px solid #C9C9C9; padding: 20px; margin-bottom: 15px; border-radius: 10px; }
        .block p { font-size: 14px; color: #707070; margin: 0; line-height: 1.5; }
        .block .title { font-size: 16px; color: #4B4B4B; margin: 0 0 10px; }
        .block .subtitle { font-size: 15px; color: #4B4B4B; }
        .contact-table p { margin-bottom: 10px; }
        #templatePreheader { background-color: #FAFAFA; padding: 9px; font-size: 12px; color: #656565; font-family: Helvetica; }
        #templateFooter { background-color: #FAFAFA; padding: 9px; text-align: center; font-size: 12px; color: #656565; font-family: Helvetica; }
    </style>
</head>
<body>
    <center>
        <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" id="bodyTable">
            <tr>
                <td align="center" valign="top" id="bodyCell">
                    <table border="0" cellpadding="0" cellspacing="0" width="100%" class="templateContainer">

                        {{-- Preheader --}}
                        <tr>
                            <td id="templatePreheader">
                                Mensaje de contacto grupo-crio.com
                            </td>
                        </tr>

                        {{-- Header con logo --}}
                        <tr>
                            <td align="center" style="background-color:#FFFFFF; padding: 20px;">
                                <img style="width:67px; display:block; margin: 0 auto;"
                                     src="http://grupocrio.engranestudio.com/assets/mail/logo.svg"
                                     alt="Mensaje de contacto grupo-crio.com">
                            </td>
                        </tr>

                        {{-- Cuerpo --}}
                        <tr>
                            <td style="background-color:#FFFFFF; padding: 20px;">
                                <div class="block">
                                    <p class="title">Datos de contacto</p>
                                    <table width="100%" class="contact-table">
                                        <tbody>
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
                                                    <p>{{ $data['location'] }}</p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">
                                                    <p class="subtitle">Mensaje</p>
                                                    <p>{{ $data['message'] }}</p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="block" style="text-align:center;">
                                    <a href="tel:529999421340">
                                        <img src="http://grupocrio.engranestudio.com/assets/mail/linea-crio.png"
                                             alt="Llama a Línea Crío: 999 421 340">
                                    </a>
                                </div>
                            </td>
                        </tr>

                        {{-- Footer --}}
                        <tr>
                            <td id="templateFooter">
                                <em>Grupo Crío © 2019 Todos los derechos reservados</em><br>
                                <a href="http://grupocrio.com/">http://grupocrio.com/</a>
                            </td>
                        </tr>

                    </table>
                </td>
            </tr>
        </table>
    </center>
</body>
</html>