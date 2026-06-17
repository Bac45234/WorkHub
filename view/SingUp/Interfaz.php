<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="img/Logo.webp" type="image/x-icon">
    <title>Sing Up</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <link rel="stylesheet" href="view/SingUp/style.css">
    <link rel="stylesheet" href="view/includes/style.css">
</head>

<body>

    <?php include("view/includes/Header.php") ?>

    <div id="Scroll_header"></div>

    <div class="container">
        <form id="frm" method="POST">

            <h1 class="text-center fw-bold mb-5">Crear una cuenta</h1>

            <div class="row">
                <div class="col-12">
                    <label for="nombre" class="form-label">NOMBRE COMPLETO</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>
                <div class="col-6">
                    <label for="usuario" class="form-label">USUARIO</label>
                    <input type="text" id="usuario" name="usuario" required>
                </div>
                <div class="col-6">
                    <label for="email" class="form-label">CORREO ELECTRÓNICO</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="col-12">
                    <label for="direccion" class="form-label">DIRECCIÓN</label>
                    <input type="text" id="direccion" name="direccion" required>
                </div>
                <div class="col-6">
                    <label for="telefono" class="form-label">TELÉFONO</label>
                    <input type="tel" id="telefono" name="telefono" maxlength="9" pattern="[0-9]{4} [0-9]{4}" placeholder="Formato: xxxx xxxx" required>
                </div>
                <div class="col-6">
                    <label for="dpi" class="form-label">DPI</label>
                    <input type="number" id="dpi" name="dpi" min="1000000000000" max="9999999999999" required>
                </div>
                <div class="col-6">
                    <label for="contra" class="form-label">CONTRASEÑA</label>
                    <i class="fa-solid fa-square-check fa-xl"></i>
                    <i class="fa-solid fa-square-xmark fa-fade fa-xl"></i>
                    <input type="password" id="contra" name="contra" required>
                </div>
                <div class="col-6">
                    <label for="verify_contra" class="form-label">CONFIRMAR CONTRASEÑA</label>
                    <i class="fa-solid fa-square-check fa-xl"></i>
                    <i class="fa-solid fa-square-xmark fa-fade fa-xl"></i>
                    <input type="password" id="verify_contra" name="verify_contra" required>
                </div>
                <div class="col-12">
                    <label for="nacimiento" class="form-label">FECHA DE NACIMIENTO</label>
                    <input type="date" id="nacimiento" name="nacimiento" required>
                </div>

            </div>

            <button type="submit" class="btn btn-dark btn-submit w-100 rounded-0 mb-5 fw-bolder" disabled>Registrarse</button>

        </form>

        <p class="text-center"><a href="SingIn">Volver</a></p>


    </div>

    <?php include("view/includes/Footer.html") ?>

</body>
<script src="view/SingUp/main.js"></script>
<script src="view/includes/main.js"></script>
</html>