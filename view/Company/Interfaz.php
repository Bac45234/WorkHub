<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="img/Logo.webp" type="image/x-icon">
    <title>Company</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="view/includes/style.css">
    <link rel="stylesheet" href="view/Company/style.css">
</head>

<body>

    <?php include('view/includes/Header.php') ?>

    <div id="Scroll_header"></div>

    <div class="container mt-5 mb-4">
        <h1 id="NameCompany"></h1>
        <p class="mb-4" id="AboutCompany"></p>
        <hr>
    </div>


    <div class="row justify-content-center align-items-center m-0" id="Anuncios"></div>

    
    <div class="container mt-4 mb-5">
        <hr>
        <div class="row mt-5">
            <div class="col-md-7">
                <h2>EMPLEOS DE LA EMPRESA</h2>
                <div class="accordion pt-2" id="Empleos"></div>
            </div>
            <div class="col-md-4 offset-md-1">
                <div class="think p-3" style="height: 300px;">
                    <h4 class="text-center">Tu opinión</h4>
                    <textarea class="reviw-area" id="comment" maxlength="250" placeholder="Escribe una opinion sobre la empresa..."></textarea>
                    <p class="reviw-stars text-center">
                        <i class="fa-regular fa-star fa-xl" id="star1"></i>
                        <i class="fa-regular fa-star fa-xl" id="star2"></i>
                        <i class="fa-regular fa-star fa-xl" id="star3"></i>
                        <i class="fa-regular fa-star fa-xl" id="star4"></i>
                        <i class="fa-regular fa-star fa-xl" id="star5"></i>
                    </p>
                    <button class="btn btn-dark rounded-pill m-auto d-block w-auto" id="btncomment">ENVIAR OPINION</button>
                </div>
            </div>
        </div>
    </div>

    <?php include('view/includes/Footer.html') ?>

</body>
<script src="view/Company/main.js"></script>
<script src="view/includes/main.js"></script>
</html>