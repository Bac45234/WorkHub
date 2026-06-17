<?php

if (session_status() == PHP_SESSION_NONE) {
    include 'controller/session_config.php';
}

$Foto = isset($_SESSION['Foto']) ? $_SESSION['Foto'] : null;
$Usuario = isset($_SESSION['Usuario']) ? $_SESSION['Usuario'] : null;

if ($Foto != null & $Usuario != null) {
    $Perfil = " <h1 class='text-center'>" . $Usuario . "</h1>
                <img src='data:image/*;base64,$Foto' alt='ClientPhoto' class='w-50 m-auto d-block rounded-2'>";
    $FirstOption =
        "<div class='dropdown'>
            <button class='btn ClearBtn' type='button' data-bs-toggle='dropdown' aria-expanded='false'>
                <img src='data:image/*;base64,$Foto' alt='ClientPhoto' class='rounded-pill clientphoto'>
            </button>
            <ul class='dropdown-menu'>
                <li>
                    <a class='dropdown-item' href='WorksRequests'>
                        Empleos solicitados
                        <i class='fa-solid fa-user-tie fs-6 text-dark p-1'></i>
                    </a>
                </li>
                <li>
                    <a class='dropdown-item' href='Curriculum'>
                        Ver curriculum
                        <i class='fa-solid fa-id-card fs-6 text-dark p-1'></i>
                    </a>
                </li>
                <li>
                    <a class='dropdown-item' href='SingIn'>
                        Cambiar de Cuenta
                        <i class='fa-solid fa-people-arrows fs-6 text-dark p-1'></i>
                    </a>
                </li>
                <li>
                    <a class='dropdown-item' href='SingOut'>
                        Cerrar Sesión 
                        <i class='fa-solid fa-right-from-bracket fs-6 text-dark p-1'></i>
                    </a>
                </li>
            </ul>
        </div>";
    $Menu_Panel_Icon = "<img src='data:image/png;base64,$Foto' alt='ClientPhoto' class='rounded-pill clientphoto'>";
    $Menu_Panel_seccion = '
            <li><a class="offcanva-link d-block py-0" href="WorksRequests">Empleos solicitados <i class="fa-solid fa-user-tie fa-sm"></i></a></li>   
            <hr>
            <li><a class="offcanva-link d-block py-0" href="Curriculum">Ver curriculum <i class="fa-solid fa-id-card fa-sm"></i></a></li>   
            <hr>
            <li><a class="offcanva-link d-block py-0" href="SingIn">Cambiar de Cuenta <i class="fa-solid fa-people-arrows fa-sm"></i></a></li>        
            <hr>
            <li><a class="offcanva-link d-block py-0" href="SingOut">Cerrar Sesión <i class="fa-solid fa-right-from-bracket fa-sm"></i></a></li>';
} else {
    $Perfil = "";
    $FirstOption = "<a href='SingIn'><i class='fa-solid fa-user-lock'></i></a>";
    $Menu_Panel_Icon = "<i class='fa-solid fa-bars-staggered'></i>";
    $Menu_Panel_seccion = "<li><a class='offcanva-link d-block py-0' href='SingIn'>Iniciar Sesión <i class='fa-solid fa-user-lock fa-sm'></i></a></li>";
}

?>

<!-- Header menu -->
<div class="nav-container" id="Menu_navbar">
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand p-0" href="./">
                <img src="img/Logo.webp" alt="Logo" height="100" class="img-nav">
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 m-auto">
                    <li class="nav-item"><a class="nav-link" href="./">Inicio </a></li>
                    <li class="nav-item"><a class="nav-link" href="Trabajos">Trabajos</a></li>
                    <li class="nav-item"><a class="nav-link" href="Empresas">Empresas</a></li>
                </ul>
                <div class="d-flex">
                    <?php echo $FirstOption ?>
                </div>
            </div>
            <div class="d-flex">
                <button class="navbar-toggler ClearBtn" data-bs-toggle="offcanvas" data-bs-target="#Menu_Panel" aria-controls="Menu_Panel">
                    <?php echo $Menu_Panel_Icon ?>
                </button>
                <button class="btn p-0 d-flex align-items-center" data-bs-toggle="offcanvas" data-bs-target="#Search_Panel" aria-controls="Search_Panel">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
                <a href="Boveda" class="d-flex align-items-center text-dark"><i class="fa-solid fa-briefcase"></i></a>
            </div>
        </div>
    </nav>
</div>

<!-- Menu de opciones desplegable en el navbar principal -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="Menu_Panel">
    <div class="offcanvas-header">
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">

        <?php echo $Perfil ?>

        <hr>
        <ul class="navbar-nav">
            <li><a class="offcanva-link d-block py-0" href="./">Inicio <i class="fa-solid fa-house fa-sm"></i></a></li>
            <hr>
            <li><a class="offcanva-link d-block py-0" href="Trabajos">Trabajos <i class="fa-regular fa-clipboard"></i></a></li>
            <hr>
            <li><a class="offcanva-link d-block py-0" href="Empresas">Empresas <i class="fa-solid fa-building"></i></a></li>
            <hr>
            <?php echo $Menu_Panel_seccion ?>
            <hr>
            <li class="offcanvas-redes">
                <a href="./"><i class="fa-brands fa-discord fa-xl"></i></a>
                <a href="./"><i class="fa-brands fa-facebook fa-xl"></i></a>
                <a href="./"><i class="fa-brands fa-whatsapp fa-xl"></i></a>
                <a href="./"><i class="fa-brands fa-linkedin fa-xl"></i></a>
                <a href="./"><i class="fa-brands fa-instagram fa-xl"></i></a>
            </li>
        </ul>
    </div>
</div>

<!-- Barra de busqueda del navbar principal -->
<div class="offcanvas offcanvas-top" tabindex="-1" id="Search_Panel">
    <div class="offcanvas-body d-flex m-auto">
        <div class="d-flex w-100">
            <i class="fa-solid fa-magnifying-glass fa-2xl m-auto"></i>
            <input type="text" placeholder="¿Qué estás buscando?" id="SearchParam">
            <button type="button" class="btn-close m-auto" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>
</div>