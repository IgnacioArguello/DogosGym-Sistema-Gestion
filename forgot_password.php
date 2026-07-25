<?php
require_once "includes/db.php";

$mensaje = "";
$link_debug = ""; // Solo para pruebas locales, ver nota abajo

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");

    $stmt = $conexion->prepare("SELECT id_usuario FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();
    $stmt->close();

    // Mensaje siempre igual, exista o no el email (no revelamos info)
    $mensaje = "Si el email está registrado, te enviamos un enlace de recuperación.";

    if ($usuario) {
        $token = bin2hex(random_bytes(32));
        $expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

        $stmt = $conexion->prepare("INSERT INTO password_resets (id_usuario, token, fecha_expira) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $usuario["id_usuario"], $token, $expira);
        $stmt->execute();
        $stmt->close();

        $enlace = "http://localhost/dogos_gym/reset_password.php?token=" . $token;

        // Intento de envío real por email (requiere configurar un servidor SMTP,
        // algo que XAMPP no trae configurado por defecto).
        @mail($email, "Recuperación de contraseña - Dogos Gym",
            "Hacé clic en el siguiente enlace para restablecer tu contraseña:\n" . $enlace);

        // NOTA PARA DESARROLLO/DEMO:
        // Como XAMPP no manda emails reales sin configurar un SMTP,
        // mostramos el link en pantalla para poder probar el flujo completo.
        // Sacar esta línea cuando el envío de email esté configurado de verdad.
        $link_debug = $enlace;
    }
}

require "includes/header.php";
?>

<div class="contenedor-central">
    <div class="tarjeta">
        <h1>Recuperar contraseña</h1>

        <?php if ($mensaje): ?>
            <div class="alerta alerta-exito"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>

        <?php if ($link_debug): ?>
            <div class="alerta alerta-error">
                <strong>Modo desarrollo:</strong> como no hay SMTP configurado, usá este enlace para probar:<br>
                <a href="<?php echo htmlspecialchars($link_debug); ?>"><?php echo htmlspecialchars($link_debug); ?></a>
            </div>
        <?php endif; ?>

        <form method="POST" action="forgot_password.php">
            <div class="campo">
                <label for="email">Email</label>
                <input type="text" id="email" name="email">
            </div>
            <button type="submit" class="btn btn-primario">Enviar enlace</button>
            <a href="login.php" class="enlace-secundario">Volver al inicio de sesión</a>
        </form>
    </div>
</div>

<?php require "includes/footer.php"; ?>
