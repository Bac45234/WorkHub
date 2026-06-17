<?php

class Access_Functions
{

    private $DB;
    private $Controller;

    public function __construct()
    {
        $this->DB = new DB();
        $this->Controller = new Controller_Functions();
    }

    function SingInFn()
    {
        $email = $_POST['email'];
        $contrasena  = $_POST['contra'];

        $result = $this->DB->SingInDB($email, $contrasena);

        if ($result->num_rows == 1) {
            $data = $result->fetch_array();
            $id_usuario = $data['id_usuario'];

            include 'controller/session_config.php';
            session_regenerate_id(true);

            $_SESSION["email"] = $email;
            $_SESSION["contrasena"] = $contrasena;
            $_SESSION["id_usuario"] = $id_usuario;

            $this->Controller->RecoverClientData($id_usuario);
            $this->Controller->BuildCV();

            echo true;
        }
    }
    function SingUpFn()
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $id_usuario = "";
        for ($i = 0; $i < 10; $i++) {
            $id_usuario .= $characters[rand(0, $charactersLength - 1)];
        }

        $nombre = $_POST['nombre'];
        $usuario = $_POST['usuario'];
        $email = $_POST['email'];
        $direccion = $_POST['direccion'];
        $telefono = $_POST['telefono'];
        $dpi = $_POST['dpi'];
        $contrasena = $_POST['contra'];
        $fecha_nacimiento = $_POST['nacimiento'];

        $result = $this->DB->SingUpDB($id_usuario, $nombre, $usuario, $email, $direccion, $telefono, $dpi, $contrasena, $fecha_nacimiento);

        if (!$result) {
            $status = true;
            $return = "";

            include 'controller/session_config.php';
            session_regenerate_id(true);

            $_SESSION["email"] = $email;
            $_SESSION["contrasena"] = $contrasena;
            $_SESSION["id_usuario"] = $id_usuario;

            $this->Controller->UploadCV("Create", false);
            $this->Controller->BuildCV();
        } else {
            $status = false;
            switch ($result) {
                case 1062:
                    $return = "El usuario, correo electronico o el DPI ya han sido registrados anteriormente";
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

        echo json_encode($response);
    }

    function ResetPasswordFn($Action)
    {
        include 'controller/session_config.php';

        switch ($Action) {
            case 'Send':

                $email = $_POST['email'];
                $VerifyCod = "";

                $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                $charactersLength = strlen($characters);
                for ($i = 0; $i < 8; $i++) {
                    $VerifyCod .= $characters[rand(0, $charactersLength - 1)];
                }

                require_once('view/ResetPassword/EmailTemplate.php');
                $Plantilla = GetEmailTemplate($VerifyCod);

                $status = $this->Controller->SendEmail($email, "Restablecer contrasena", $Plantilla);

                if ($status) {
                    $_SESSION['RealCode'] = $VerifyCod;
                    $_SESSION["email"] = $email;

                    echo $status;
                }else{ echo $status; }

                break;

            case 'Verify':

                $codigo = $_POST['code'];
                $NewContrasena = $_POST['NewContra'];

                $RealCode = $_SESSION['RealCode'];
                $email = $_SESSION['email'];
                if ($codigo == $RealCode) {

                    unset($_SESSION['RealCode']);
                    unset($_SESSION["email"]);

                    echo $this->DB->ResetPasswordDB($email, $NewContrasena);
                } else {
                    echo "InvalidCode";
                }

                break;

            case 'SetInvalid':

                unset($_SESSION['RealCode']);
                unset($_SESSION["email"]);
                break;
        }
    }
}
