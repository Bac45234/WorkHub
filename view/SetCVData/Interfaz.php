<?php
include 'controller/session_config.php';

if (isset($_SESSION['email']) == "") {
    header("location: ./");
}

if (isset($_SESSION['contrasena']) == "") {
    header("location: ./");
}

if (isset($_SESSION['id_usuario']) == "") {
    header("location: ./");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="img/Logo.webp" type="image/x-icon">
    <title>Crea tu currículum</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <link rel="stylesheet" href="view/includes/style.css">
    <link rel="stylesheet" href="view/SetCVData/style.css">

</head>

<body>

    <?php include('view/includes/Header.php') ?>

    <div id="Scroll_header"></div>

    <h1 class="text-center mt-5 fw-bolder">CREAR CURRÍCULUM</h1>

    <div class="container mt-4 mb-5">

        <form id="frm" method="POST" enctype="multipart/form-data">

            <div class="mb-4 seccion m-auto">
                <input type="file" name="urlFoto" id="urlFoto" class="form-control" accept="image/*">
                <img src="img/self.webp" alt="Foto" id="ImgFoto" height="150" width="150" class="rounded-pill m-auto d-block">
            </div>

            <div class="mb-4">
                <label for="aboutme" class="d-block">Acerca de mí</label>
                <textarea name="aboutme" id="aboutme" maxlength="255"></textarea>
            </div>

            <div class="mb-4 seccion">
                <label for="contactos[]">Contacto</label>
                <input type="tel" name="contactos[]" id="contact-tel" placeholder="Tel: xxxx xxxx"  maxlength="9" pattern="[0-9]{4} [0-9]{4}">
                <input type="email" name="contactos[]" id="contact-email" placeholder="Correo Electronico" maxlength="255">
            </div>

            <div class="mb-4 seccion">
                <label for="idiomas[]" class="d-block">Idiomas</label>
                <div class="row position-relative">
                    <div class="col-md-11" id="lenguages">
                        <div class="d-flex">
                            <input type="text" name="idiomas[]" id="first-lenguaje" class="m-1" placeholder="Idiomas">
                            <select name="idiomas[]" id="first-level" class="m-1">
                                <option value="Basico">Basico</option>
                                <option value="Intermedio">Intermedio</option>
                                <option value="Avanzado">Avanzado</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn-add-seccion" id="add-lenguage"><i class="fa-solid fa-circle-plus"></i></button>
                    </div>
                </div>
            </div>

            <div class="mb-4 seccion">
                <label for="educacion[]">Educación</label>
                <input type="text" name="educacion[]" id="educacion-nivel" placeholder="Nivel educativo">
                <input type="text" name="educacion[]" id="educacion-location" placeholder="Establecimiento">
                <input type="number" name="educacion[]" id="educacion-year" placeholder="Año" min="1000" max="9999">
            </div>

            <div class="mb-4 seccion">
                <label for="experience[]">Experiencia laboral</label>
                <input type="text" name="experience[]" id="experiens-puesto" placeholder="Puesto de trabajo">
                <input type="text" name="experience[]" id="experiens-empresa" placeholder="Empresa">
                <input type="number" name="experience[]" id="experiens-year" placeholder="Año" min="1000" max="9999">
            </div>

            <div class="mb-4 seccion">
                <label for="referencias">Referencias</label>
                <div class="row position-relative">
                    <div class="col-md-11" id="references">
                        <div class="d-flex">
                            <input type="text" name="referencias[]" class="m-1" id="first-name" placeholder="Nombre persona">
                            <input type="tel" name="referencias[]" class="m-1" id="first-phone" placeholder="Tel: xxxx xxxx"  maxlength="9" pattern="[0-9]{4} [0-9]{4}">
                        </div>
                    </div>
                    <div class="col-md-1 p-0 d-flex">
                        <button type="button" class="btn-add-seccion" id="add-reference"><i class="fa-solid fa-circle-plus"></i></button>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-dark d-block m-auto rounded-pill mb-5">Actualizar CV</button>

        </form>

    </div>

    <?php include('view/includes/Footer.html') ?>

</body>
<script src="view/SetCVData/main.js"></script>
<script src="view/includes/main.js"></script>
</html>