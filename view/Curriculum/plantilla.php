<?php

function GetPlantilla($Nombre, $DPI, $Foto, $AboutMe, $Contacto, $Idiomas, $Educacion, $ExpetienciaLaboral, $Referencias)
{
$plantilla = '
        <body>
                <div class="container clearfix">
                        <div class="sidebar">
                                <div class="profile-pic">
                                        <img src="data:image/*;base64,' . $Foto . '" alt="Photo">
                                </div>
                                <div class="contact">
                                        <h2>Contacto</h2>
                                        <p><strong>Tel:</strong> (+502) ' . $Contacto[0] . '</p>
                                        <p><strong>Email:</strong> ' . $Contacto[1] . '</p>
                                </div>
                                <hr>
                                <div class="languages">
                                        <h2>Idiomas</h2>
                                        <ul>';
                                        for ($i = 0; $i < count($Idiomas); $i++) {
$plantilla .=                                   '<li>' . $Idiomas[$i]['idioma'] . ' - ' . $Idiomas[$i]['nivel'] . '</li>';
                                        };
$plantilla .= '                         </ul>
                                </div>
                                <hr>
                                <div class="education">
                                        <h2>Educación</h2>
                                        <p><strong>' . $Educacion[1] . '</strong><br>Nivel ' . $Educacion[0] . '<br>' . $Educacion[2] . '</p>
                                </div>
                        </div>
                        <div class="main-content">
                                <h1>'.$Nombre.'</h1>
                                <h4>DPI: '.$DPI.'</h4>
                                <div class="about-me">
                                        <h2>Acerca de Mí</h2>
                                        <p>' . $AboutMe . '</p>
                                </div>
                                <hr>
                                <div class="experience">
                                        <h2>Experiencia Laboral</h2>
                                        <div class="job">
                                        <h3>' . $ExpetienciaLaboral[0] . '</h3>
                                        <p><strong>' . $ExpetienciaLaboral[1] . '</strong> <span>' . $ExpetienciaLaboral[2] . '</span></p>
                                        </div>
                                </div>
                                <hr>
                                <div class="experience">
                                        <h2>Referencias</h2>';
                                        for ($r = 0; $r < count($Referencias); $r++) {
$plantilla .= '                         <div class="job">
                                                <h3>' . $Referencias[$r]['nombre'] . '</h3>
                                                <p><strong>Tel: </strong> <span>' . $Referencias[$r]['tel'] . '</span></p>
                                        </div>';
                                        }
$plantilla .= '                 </div>
                        </div>
                </div>
        </body>';

        return $plantilla;
}
