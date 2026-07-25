<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

require "includes/header.php";
?>

<div class="contenedor-central">
    <div class="tarjeta" style="max-width: 500px; text-align: center;">
        <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION["nombre"]); ?> 👋</h1>
        <p style="margin: 16px 0; color: #555;">
            Este es el panel principal del Dogos Gym.<br>
            Acá van a ir las próximas funcionalidades: socios, cuotas, clases y reservas.
        </p>
        <a href="logout.php" class="btn btn-primario" style="display:block; text-decoration:none; text-align:center;">Cerrar sesión</a>
    </div>
</div>

<?php require "includes/footer.php"; ?>
