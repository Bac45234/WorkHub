<?php

class DB
{
    private $conn;

    public function __construct()
    {
        $host = "localhost";
        $user = "root";
        $password = "";
        $DataBase = "workhub";

        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = new mysqli($host, $user, $password, $DataBase);

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    function SingInDB($email, $contrasena)
    {
        $query = "SELECT * from usuarios where email='$email' and contrasena='$contrasena'";
        return $this->conn->query($query);
    }

    function SingUpDB($id_usuario, $nombre, $usuario, $email, $direccion, $telefono, $dpi, $contrasena, $fecha_nacimiento)
    {
        $query =
            "INSERT into usuarios(id_usuario, nombre, usuario, email, direccion, telefono, dpi, contrasena, fecha_nacimiento, WorkRequests) 
        values ('$id_usuario', '$nombre', '$usuario', '$email', '$direccion', '$telefono', '$dpi', '$contrasena', '$fecha_nacimiento', '[]')";

        $result = $this->conn->query($query);

        if ($result === FALSE) {
            return $this->conn->errno;
        }
        return "";
    }

    function Search($table, $column, $param)
    {
        $query = "SELECT * from $table where $column='$param'";
        $result = $this->conn->query($query);

        $response = array(
            "result" => $result,
            "status" => null,
            "error" => null
        );

        if ($result === FALSE) {
            $response["status"] = $this->conn->errno;
            $response["error"] = $this->conn->error;
        }

        return $response;
    }

    function CreateCurriculumDB($Action, $id_usuario, $foto, $aboutme, $contacto, $idiomas, $educacion, $experiencia, $referencias)
    {
        if ($Action == "Update") {
            $query = "UPDATE curriculumns
                        set aboutme=?, contacto=?, idiomas=?, educacion=?, experiencia_laboral=?, referencias=?
                        where id_usuario=?";
        } else {
            $query = "INSERT INTO curriculumns (id_usuario, aboutme, contacto, idiomas, educacion, experiencia_laboral, referencias)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
        }

        $stmt = $this->conn->prepare($query);

        if ($stmt === FALSE) {
            return $this->conn->errno;
        }

        if ($Action == "Update") {
            $stmt->bind_param("sssssss", $aboutme, $contacto, $idiomas, $educacion, $experiencia, $referencias, $id_usuario);
        } else {
            $stmt->bind_param("sssssss", $id_usuario, $aboutme, $contacto, $idiomas, $educacion, $experiencia, $referencias);
        }

        $result = $stmt->execute();

        if ($result === FALSE) {
            return $stmt->errno;
        }

        if ($foto != "") {
            $query = "UPDATE curriculumns set foto='$foto' where id_usuario='$id_usuario'";
            $result = $this->conn->query($query);

            if (!$result) {
                return $this->conn->errno;
            }
        }

        $stmt->close();
    }

    function RecoverClientDataDB($id_usuario)
    {
        $query =
            "SELECT 
	        cur.foto As Foto,
            usr.nombre As Nombre,
            usr.usuario As Usuario,
            usr.dpi As DPI
        From usuarios As usr 
        INNER JOIN curriculumns As cur on usr.id_usuario = cur.id_usuario
        WHERE usr.id_usuario = '$id_usuario'";

        return $this->conn->query($query);
    }

    function ResetPasswordDB($Email, $NewContrasena)
    {
        $query = "UPDATE usuarios set contrasena='$NewContrasena' where email='$Email'";
        return $this->conn->query($query);
    }

    function RequestWorkDB($id_usuario, $Requests)
    {
        $query = "UPDATE usuarios set WorkRequests='$Requests' where id_usuario='$id_usuario'";
        return $this->conn->query($query);
    }

    function SendCommentDB($id_usuario, $Company, $Stars, $Comment)
    {
        $query = "INSERT into comentarios(id_usuario, to_company, stars, comentario) 
                    values (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssis", $id_usuario, $Company, $Stars, $Comment);

        $result = $stmt->execute();

        if ($result === FALSE) {
            return $stmt->errno;
        }

        $stmt->close();
    }

    function GetCommentsDB()
    {
        $query = "SELECT * FROM comentarios ORDER BY RAND() LIMIT 15;";
        return $this->conn->query($query);
    }
}
