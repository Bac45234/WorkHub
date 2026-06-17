<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="img/Logo.webp" type="image/x-icon">
    <title>WorkHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css">
    <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="view/main/style.css">
    <link rel="stylesheet" href="view/includes/style.css">
</head>

<body>

    <?php include("view/includes/Header.php") ?>

    <!-- Banner image -->
     <div id="Banner" class="w-100 d-flex justify-content-center align-items-center">
        <h1 class="text-white">WorkHub</h1>
     </div>

    <div class="row justify-content-center align-items-center m-0 my-5">
        <div class="col-md-auto my-2"><a href="Company?cn=Cemaco"><img src="img/anuncios/cemaco.webp" alt="Anuncio" class="img-thumbnail"></a></div>
        <div class="col-md-auto my-2"><a href="Company?cn=Intelaf"><img src="img/anuncios/Intelaf-1.webp" alt="Anuncio" class="img-thumbnail"></a></div>
        <div class="col-md-auto my-2"><a href="Company?cn=Coca-Cola"><img src="img/anuncios/coca-cola publi 1.webp" alt="Anuncio" class="img-thumbnail"></a></div>
        <div class="col-md-auto my-2"><a href="Company?cn=Coca-Cola"><img src="img/anuncios/coca-cola 24.webp" alt="Anuncio" class="img-thumbnail"></a></div>
    </div>

    <div class="swiper sample-slider icons-slider">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <a href="Company?cn=Banco%20Industrial"><img src="img/logotipos/bancoindustrial-ico.webp" alt="Logo"></a></div>
            <div class="swiper-slide">
                <a href="Company?cn=Cemaco"><img src="img/logotipos/cemaco-ico.webp" alt="Logo"></a></div>
            <div class="swiper-slide">
                <a href="Company?cn=Coca-Cola"><img src="img/logotipos/cocacola-ico.webp" alt="Logo"></a></div>
            <div class="swiper-slide">
                <a href="Company?cn=Intelaf"><img src="img/logotipos/intelaf-ico.webp" alt="Logo"></a></div>
            <div class="swiper-slide">
                <a href="Company?cn=Nasa"><img src="img/logotipos/nasa-ico.webp" alt="Logo"></a></div>
            <div class="swiper-slide">
                <a href="Company?cn=Payless"><img src="img/logotipos/payless-ico.webp" alt="Logo"></a></div>
                <div class="swiper-slide">
                <a href="Company?cn=Tigo"><img src="img/logotipos/Tigo-ico.webp" alt="Logo"></a></div>
                <div class="swiper-slide">
                <a href="Company?cn=Walmart"><img src="img/logotipos/walmart-ico.webp" alt="Logo"></a></div>
        </div>
    </div>

    <div class="reviw-container">
        <h4>Reseñas</h4>
        <div class="swiper sample-slider review-slider">
            <div class="swiper-wrapper"></div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>

    <?php include("view/includes/Footer.html") ?>

</body>
<script src="view/main/main.js"></script>
</html>