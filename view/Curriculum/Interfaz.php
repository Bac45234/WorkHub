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
    <title>Curriculum</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>

    <link rel="stylesheet" href="view/includes/style.css">
    <link rel="stylesheet" href="view/Curriculum/style.css">
</head>

<body>

    <?php include('view/includes/Header.php') ?>
    <div id="Scroll_header"></div>

    <div class="row justify-content-center mt-5 mb-3 mx-0">
        <div class="col-md-auto mb-2">
            <a class="btn btn-dark d-block m-auto" download="Curriculum.pdf" id="downloadcv">
                Descargar CV
                <i class="fa-solid fa-file-pdf"></i>
            </a>
        </div>
        <div class="col-md-auto">
            <a class="btn btn-dark d-block m-auto" id="updatecv" href="SetCVData">
                Actualizar datos de curriculum
                <i class="fa-solid fa-pen-to-square"></i>
            </a>
        </div>
    </div>

    <div class="container mt-3 mb-5" id="cvcontainer"></div>

    <?php include('view/includes/Footer.html') ?>

</body>
<script src="view/Curriculum/main.js"></script>

</html>