<?php

class Client_Functions
{
    private $DB;
    private $Controller;
    private $id_usuario;

    public function __construct()
    {
        $this->DB = new DB();
        $this->Controller = new Controller_Functions();

        if (session_status() == PHP_SESSION_NONE) {
            include 'controller/session_config.php';
        }
        $this->id_usuario = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : null;
    }

    function RequestWork()
    {
        if ($this->id_usuario == "" | $this->id_usuario == null) {
            echo "tolog";
            return;
        }

        $Company = $_POST['company'];
        $Index = $_POST['index'];

        $companysjson = file_get_contents('ClientData/CompanysData.json');
        $companys = json_decode($companysjson, true);

        if (!isset($companys[$Company]) | !isset($companys[$Company]['Empleos'][$Index])) {
            echo "El empleo para el que intento aplicar no existe";
            return;
        }

        $consulta = $this->DB->Search("usuarios", "id_usuario", $this->id_usuario);
        $response = $consulta['result'];
        $data = $response->fetch_array();

        if ($data['WorkRequests'] != null) {

            $WorksRequests = json_decode($data['WorkRequests'], true);

            foreach ($WorksRequests as $request) {
                if ($request['company'] == $Company & $request['index'] == $Index) {
                    echo "Aplicación realizada anteriormente";
                    return;
                }
            }

            $WorksRequests[] = [
                "company" => $Company,
                "index" => $Index
            ];
        } else {
            $WorksRequests = [
                [
                    "company" => $Company,
                    "index" => $Index
                ]
            ];
        }

        echo $this->DB->RequestWorkDB($this->id_usuario, json_encode($WorksRequests));

        if (session_status() == PHP_SESSION_NONE) {
            include 'controller/session_config.php';
        }
        
        date_default_timezone_set('America/Guatemala');
        $Nombre = $_SESSION['Nombre'];
        $Job = $companys[$Company]['Empleos'][$Index]['Titulo'];
        $Titulo = $Company . ": Nueva solicitud de trabajo";
        
        $Body = $Nombre . " ha mandado una solicitud para el empleo '" . $Job."'<br><br>
                Este correo fue enviado a las ".date('H:i:s')." el dia ".date('d/m/Y');
        
        $CV = $_SESSION['UserCV'];
        $CV_Attachment = tempnam(sys_get_temp_dir(), 'temp_pdf_') . '.pdf';
        file_put_contents($CV_Attachment, base64_decode($CV));

        $this->Controller->SendEmail("ejemploempresaexpo@gmail.com", $Titulo, $Body, $CV_Attachment);
    }

    function RecoverWorksRequests()
    {
        $consulta = $this->DB->Search("usuarios", "id_usuario", $this->id_usuario);
        $response = $consulta['result'];
        $data = $response->fetch_array();
        $WorksRequests = json_decode($data['WorkRequests'], true);

        $Companysjson = file_get_contents('ClientData/CompanysData.json');
        $CompanysData = json_decode($Companysjson, true);

        $Requests = "";

        $i = 0;
        foreach ($WorksRequests as $request) {
            $Empleo = $CompanysData[$request['company']]['Empleos'][$request['index']];
            $Requests .=
                '<div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#Empleo-' . $i . '">' . $Empleo['Titulo'] . '</button>
                </h2>
                <div id="Empleo-' . $i . '" class="accordion-collapse collapse" data-bs-parent="#Empleos">
                    <div class="accordion-body">
                        <div class="mb-3"><h2 class="text-center">' . $request['company'] . '</h2></div>
                        <div class="mb-3"><i class="fa-solid fa-location-dot"></i> ' . $Empleo['Ubicacion'] . '</div>
                        <div class="mb-3"><i class="fa-solid fa-business-time"></i> ' . $Empleo['Jornada'] . '</div>
                        <div class="mb-4"><i class="fa-solid fa-dumbbell"></i> ' . $Empleo['Aptitudes'] . '</div>
                        <div class="mb-4">
                            <h5>Requisitos</h5>';
            $Requisitos = $Empleo['Requisitos'];
            for ($r = 0; $r < count($Requisitos); $r++) {
                $Requests .= '- ' . $Requisitos[$r] . '<br>';
            }
            $Requests .=
                '</div>
                        <div class="mb-2">
                            <h5>Ofrecemos</h5>';
            $Ofrecemos = $Empleo['Ofrecemos'];
            for ($o = 0; $o < count($Ofrecemos); $o++) {
                $Requests .= '- ' . $Ofrecemos[$o] . '<br>';
            }
            $Requests .=
                '</div>
                    </div>
                </div>
            </div>';
            $i++;
        }

        echo $Requests;
    }

    function GetUserCV()
    {
        if (session_status() == PHP_SESSION_NONE) {
            include 'controller/session_config.php';
        }

        echo $_SESSION['UserCV'];
    }

    function GetCVDataFn()
    {
        $consulta = $this->DB->Search("curriculumns", "id_usuario", $this->id_usuario);

        if ($consulta['status'] != null) {
            // echo $consulta['error'];
            echo "error";
            return;
        }

        $result = $consulta['result'];
        if ($result->num_rows != 1) {
            // echo "<pre>";
            // print_r($consulta);
            // echo "</pre>";
            echo "UnExist";
            return;
        }

        $data = $result->fetch_array();

        $Foto = base64_encode($data['foto']);
        $AboutMe = $data['aboutme'];
        $Contacto = json_decode($data['contacto']);
        $Idiomas = json_decode($data['idiomas'], true);
        $Educacion = json_decode($data['educacion']);
        $ExperienciaLaboral = json_decode($data['experiencia_laboral']);
        $Referencias = json_decode($data['referencias'], true);

        $DataCV = array(
            "Foto" => $Foto,
            "AboutMe" => $AboutMe,
            "Contacto" => $Contacto,
            "Idiomas" => $Idiomas,
            "Educacion" => $Educacion,
            "ExperienciaLaboral" => $ExperienciaLaboral,
            "Referencias" => $Referencias
        );

        echo json_encode($DataCV);
    }

    function SendCommentFn()
    {
        if ($this->id_usuario == null || $this->id_usuario == "") {
            echo "tolog";
            return;
        }

        $Company = $_POST['company'];
        $Comment = $_POST['comment'];
        $Stars = $_POST['stars'];

        $result = $this->DB->SendCommentDB($this->id_usuario, $Company, $Stars, $Comment);

        if (!$result) {
            echo true;
        } else {
            echo false;
        }
    }

    function GetCommentsFn()
    {
        $result = $this->DB->GetCommentsDB();

        if (!$result) {
            echo "error";
            return;
        }

        if ($result->num_rows == 0) {
            echo "Sin reseñas por el momento";
            return;
        }

        $coments = "";
        foreach ($result as $data) {
            $coments .= '
                <div class="swiper-slide">
                    <div class="reviw-card">
                        <p class="stars">';
            for ($i = 0; $i < 5; $i++) {
                if ($i < $data['stars']) {
                    $coments .= '       <i class="fa-sharp fa-solid fa-star fa-2xs"></i>';
                } else {
                    $coments .= '       <i class="fa-sharp fa-regular fa-star fa-2xs"></i>';
                }
            }
            $coments .= '
                        </p>
                        <h6 class="m-0">' . $data['to_company'] . '</h6>
                        <p class="comment">' . $data['comentario'] . '</p>
                    </div>
                </div>';
        }

        echo $coments;
    }

    function SearchFn()
    {
        $companysjson = file_get_contents('ClientData/CompanysData.json');
        $companys = json_decode($companysjson, true);
        $keys = array_keys($companys);

        $Filtro = $_POST['filtro'];

        $Conincidencias = '';
        for ($i = 0; $i < count($keys); $i++) {
            $company = $companys[$keys[$i]];

            for ($e = 0; $e < count($company['Empleos']); $e++) {
                $Empleo = $company['Empleos'][$e];

                if (strpos($Empleo['Titulo'], $Filtro) !== false) {
                    $Conincidencias .= '
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#Empleo-' . $i . '-' . $e . '">' . $Empleo['Titulo'] . '</button></h2>
                            <div id="Empleo-' . $i . '-' . $e . '" class="accordion-collapse collapse" data-bs-parent="#Empleos">
                                <div class="accordion-body">
                                    <div class="mb-3">
                                        <h2 class="text-center">' . $keys[$i] . '</h2>
                                    </div>
                                    <div class="mb-3"><i class="fa-solid fa-location-dot"></i>' . $Empleo['Ubicacion'] . '</div>
                                    <div class="mb-3"><i class="fa-solid fa-business-time"></i> ' . $Empleo['Jornada'] . '</div>
                                    <div class="mb-4"><i class="fa-solid fa-dumbbell"></i> ' . $Empleo['Aptitudes'] . '</div>
                                    <div class="mb-4">
                                        <h5>Requisitos</h5>';
                    $Requisitos = $Empleo['Requisitos'];
                    for ($r = 0; $r < count($Requisitos); $r++) {
                        $Conincidencias .= '- ' . $Requisitos[$r] . ' <br>';
                    }
                    $Conincidencias .= '
                                    </div>
                                    <div class="mb-2">
                                        <h5>Ofrecemos</h5>';
                    $Ofrecemos = $Empleo['Ofrecemos'];
                    for ($o = 0; $o < count($Ofrecemos); $o++) {
                        $Conincidencias .=  '- ' . $Ofrecemos[$o] . ' <br>';
                    }
                    $Conincidencias .= '
                                    </div><button type="button" class="btn btn-dark mt-3" onclick="SaveWork(`' . $keys[$i] . '`, ' . $e . ')">Solicitar empleo</button>
                                </div>
                            </div>
                        </div>
                    ';
                }
            }
        }

        echo $Conincidencias;
    }
}
