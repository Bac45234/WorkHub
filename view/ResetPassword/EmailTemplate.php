<?php

function GetEmailTemplate($VerifyCod)
{
    $Plantilla = '
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Restablecer Contraseña</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background-color: #ffffff;
                    color: #000000;
                    margin: 0;
                    padding: 0;
                }
                .navbar {
                    height: 40px;
                    background-color: #000000;
                    color: #ffffff;
                    padding: 10px 20px;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    font-size: xx-large;
                    font-weight: 600;
                }
                .container {
                    width: 100%;
                    max-width: 600px;
                    margin: 0 auto;
                    border: 1px solid #000000;
                }
                .main{
                    padding: 20px;
                }
                .header {
                    text-align: center;
                    padding: 10px 0;
                    border-bottom: 1px solid #000000;
                }
                .content {
                    padding: 20px 0;
                }
                .footer {
                    background-color: #000000;
                    color: #ffffff;
                    text-align: center;
                    padding: 10px 0;
                }
                .verification-code {
                    font-size: 24px;
                    font-weight: bold;
                    background-color: #000000;
                    color: #ffffff;
                    padding: 10px;
                    display: inline-block;
                    margin-top: 10px;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="navbar">WorkHub</div>
                <div class="main">
                    <div class="header">
                        <h1>Restablecer Contraseña</h1>
                    </div>
                    <div class="content">
                        <p>Hola,</p>
                        <p>Para restablecer tu contraseña, utiliza el siguiente código de verificación:</p>
                        <div class="verification-code">'.$VerifyCod.'</div>
                    </div>
                </div>
                <div class="footer">
                    <p>&copy; 2024 WorkHub Team</p>
                </div>
            </div>
        </body>
        </html>
    ';

    return $Plantilla;
}

?>