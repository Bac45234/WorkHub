<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="img/Logo.webp" type="image/x-icon">
    <title>Sing In</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <link rel="stylesheet" href="view/SingIn/style.css">
    <link rel="stylesheet" href="view/includes/style.css">
</head>

<body>

    <?php include("view/includes/Header.php") ?>

    <div id="Scroll_header"></div>

    <div class="container">
        
        <form id="frm" method="POST">

            <h1 class="text-center fw-bold mb-5">Iniciar Sesión</h1>

            <div class="mb-5">
                <label for="email" class="form-label">CORREO ELECTRÓNICO</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="mb-5">
                <div class="row">
                    <div class="col"><label for="contra" class="form-label">CONTRASEÑA</label></div>
                    <div class="col text-end"><a href="ResetPassword?st=SetEmail">¿Olvidaste tu contraseña?</a></div>
                </div>
                <div class="d-flex">
                    <input type="password" id="contra" name="contra" required>
                    <i class="fa-solid fa-eye fa-xl"></i>
                    <i class="fa-solid fa-eye-slash fa-xl"></i>
                </div>
            </div>

            <button type="submit" class="btn btn-dark w-100 rounded-0 mb-5 fw-bolder" id="">Iniciar sesión</button>

        </form>

        <p class="mb-3"><a href="SingUp">Crear cuenta</a></p>

    </div>

    <?php include("view/includes/Footer.html") ?>

</body>
<script src="view/SingIn/main.js"></script>
<script src="view/includes/main.js"></script>
</html>