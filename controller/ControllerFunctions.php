<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Controller_Functions
{

    private $DB;

    public function __construct()
    {
        $this->DB = new DB();
    }

    function RecoverClientData($id_usuario)
    {
        $reponse = $this->DB->RecoverClientDataDB($id_usuario);
        $Data = $reponse->fetch_array();

        if (session_status() == PHP_SESSION_NONE) {
            include 'controller/session_config.php';
        }

        $_SESSION["Foto"] = base64_encode($Data['Foto']);
        $_SESSION["Nombre"] = $Data['Nombre'];
        $_SESSION["Usuario"] = $Data['Usuario'];
        $_SESSION["DPI"] = $Data['DPI'];
    }

    function SingOut()
    {
        include 'controller/session_config.php';
        session_regenerate_id(true);
        session_unset();
        session_destroy();

        header("location: ./");
    }

    function SendEmail($Receptor, $Titulo, $Body, $Attachment=null)
    {
        $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->SMTPDebug = 0;                                //Enable verbose debug output
            $mail->isSMTP();                                     //Send using SMTP
            $mail->Host       = 'smtp.gmail.com';                //Set the SMTP server to send through
            $mail->SMTPAuth   = true;                            //Enable SMTP authentication
            $mail->Username   = 'pepsijavier2005@gmail.com';     //SMTP username
            $mail->Password   = 'xzdykxtgamsjjzlz';              //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;  //Enable implicit TLS encryption
            $mail->Port       = 587;                             //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

            //Recipients
            $mail->setFrom('WorkHub@gmail.com', 'WorkHub Team');
            $mail->addAddress($Receptor);                        //Add a recipient

            //Content
            $mail->isHTML(true);                                 //Set email format to HTML
            $mail->Subject = $Titulo;
            $mail->Body    = $Body;

            //Attachments
            if ($Attachment != null) {
                $mail->addAttachment($Attachment, "Curriculum.pdf");
            }

            $mail->send();

            return true;
        } catch (Exception $e) {
            return "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        } finally {
            // Eliminar el archivo temporal
            if (file_exists($Attachment)) {
                unlink($Attachment);
            }
        }
    }

    function UploadCV($Action, $output = true)
    {
        $foto = "";
        if ($Action == "Update") {
            if ($_FILES['urlFoto']['tmp_name'] != null) {
                $foto = addslashes(file_get_contents($_FILES['urlFoto']['tmp_name']));
            }
        }else{
            $foto = addslashes(file_get_contents("img/self.webp"));
        }

        if (session_status() == PHP_SESSION_NONE) {
            include 'controller/session_config.php';
        }

        $id_usuario = $_SESSION["id_usuario"];
        $AboutMe = $_POST['aboutme'] ?? "";
        $AyContactos = $_POST['contactos'] ?? ["", ""];
        $DisIdiomas = $_POST['idiomas'] ?? [""];
        $AyEducacion = $_POST['educacion'] ?? ["", "", ""];
        $AyExperienciaLaboral = $_POST['experience'] ?? ["", "", ""];
        $DisReferencias = $_POST['referencias'] ?? ["", ""];

        if ($AyContactos[0] == "" && $AyContactos[1] == "") {
            $AyContactos = ["Sin metodo de contacto", "", ""];
        }

        $OrdIdiomas = array();
        for ($i = 0; $i < count($DisIdiomas); $i += 2) {

            if ($DisIdiomas[$i] != "") {
                $OrdIdiomas[] = [
                    'idioma' => $DisIdiomas[$i] ?? null,
                    'nivel' => $DisIdiomas[$i + 1]
                ];
            }
        }

        if ($AyEducacion[0] == "" || $AyEducacion[1] == "" || $AyEducacion[2] == "") {
            $AyEducacion = ["Sin educación previa", "", ""];
        }

        if ($AyExperienciaLaboral[0] == "" || $AyExperienciaLaboral[1] == "" || $AyExperienciaLaboral[2] == "") {
            $AyExperienciaLaboral = ["Sin experiencia laboral previa", "", ""];
        }

        $OrdReferencias = array();
        for ($i = 0; $i < count($DisReferencias); $i += 2) {
            if ($DisReferencias[$i] != "" & $DisReferencias[$i + 1] != "") {
                $OrdReferencias[] = [
                    'nombre' => $DisReferencias[$i] ?? null,
                    'tel' => $DisReferencias[$i + 1]
                ];
            }
        }

        $Contactos = json_encode($AyContactos);
        $Idiomas = json_encode($OrdIdiomas);
        $Educacion = json_encode($AyEducacion);
        $ExperienciaLaboral = json_encode($AyExperienciaLaboral);
        $Referencias = json_encode($OrdReferencias);

        $result = $this->DB->CreateCurriculumDB($Action, $id_usuario, $foto, $AboutMe, $Contactos, $Idiomas, $Educacion, $ExperienciaLaboral, $Referencias);

        if (!$result) {
            $status = true;
            $return = '';
            
            $this->BuildCV();

            $this->RecoverClientData($id_usuario);
        } else {
            $status = false;
            switch ($result) {
                case "":
                    break;

                default:
                    $return = "No pudimos conectarnos con la base de datos, por favor vuelva a intentar";
                    break;
            }
        }

        $response = array(
            "status" => $status,
            "returned" => $return
        );

        if ($output) {
            echo json_encode($response);
        }
    }

    function BuildCV()
    {
        if (session_status() == PHP_SESSION_NONE) {
            include 'controller/session_config.php';
        }

        $id_usuario = $_SESSION["id_usuario"];
        $consulta = $this->DB->Search("curriculumns", "id_usuario", $id_usuario);

        if ($consulta['status'] != null) {
            // echo $consulta['error'];
            echo "error";
            return;
        }

        $result = $consulta['result'];
        if ($result->num_rows != 1) {
            echo "UnExist";
            return;
        }

        $data = $result->fetch_array();

        $Nombre = $_SESSION['Nombre'];
        $DPI = $_SESSION['DPI'];
        $Foto = base64_encode($data['foto']);
        $AboutMe = $data['aboutme'];
        $Contacto = json_decode($data['contacto']);
        $Idiomas = json_decode($data['idiomas'], true);
        $Educacion = json_decode($data['educacion']);
        $ExpetienciaLaboral = json_decode($data['experiencia_laboral']);
        $Referencias = json_decode($data['referencias'], true);

        require_once('view/Curriculum/plantilla.php');

        $css = file_get_contents('view/Curriculum/plantilla_style.css');

        $mpdf = new \Mpdf\Mpdf();
        $plantilla = GetPlantilla($Nombre, $DPI, $Foto, $AboutMe, $Contacto, $Idiomas, $Educacion, $ExpetienciaLaboral, $Referencias);
        $mpdf->WriteHTML($css, \Mpdf\HTMLParserMode::HEADER_CSS);
        $mpdf->WriteHTML($plantilla, \Mpdf\HTMLParserMode::HTML_BODY);

        ob_start();
        $mpdf->Output();
        $pdfData = ob_get_clean();

        $_SESSION['UserCV'] = base64_encode($pdfData);
    }
}
