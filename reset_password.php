<?php
require_once "includes/db.php";

$token = $_GET["token"] ?? ($_POST["token"] ?? "");
$error = "";
$exito = false;
$tokenValido = false;

if ($token) {
    $stmt = $conexion->prepare(
        "SELECT id_reset, id_usuario FROM password_resets
         WHERE token = ? AND usado = 0 AND fecha_expira > NOW()"
    );
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $reset = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($reset) {
        $tokenValido = true;
    } else {
        $error = "El enlace no es válido o ya expiró. Solicitá uno nuevo.";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $tokenValido) {
    $password  = $_POST["password"] ?? "";
    $password2 = $_POST["password2"] ?? "";

    if (!preg_match('/^(?=.*[A-Z])(?=.*\d).{8,}$/', $password)) {
        $error = "La contraseña debe tener al menos 8 caracteres, una mayúscula y un número.";
    } elseif ($password !== $password2) {
        $error = "Las contraseñas no coinciden.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conexion->prepare("UPDATE usuarios SET password_hash = ? WHERE id_usuario = ?");
        $stmt->bind_param("si", $hash, $reset["id_usuario"]);
        $stmt->execute();
        $stmt->close();

        $stmt = $conexion->prepare("UPDATE password_resets SET usado = 1 WHERE id_reset = ?");
        $stmt->bind_param("i", $reset["id_reset"]);
        $stmt->execute();
        $stmt->close();

        $exito = true;
    }
}

require "includes/header.php";
?>

<div class="contenedor-central">
    <div class="tarjeta">
        <h1>Nueva contraseña</h1>

        <?php if ($exito): ?>
            <div class="alerta alerta-exito">
                Tu contraseña fue actualizada correctamente.
            </div>
            <a href="login.php" class="btn btn-primario" style="display:block; text-align:center; text-decoration:none;">Volver al inicio de sesión</a>

        <?php elseif ($tokenValido): ?>
            <?php if ($error): ?>
                <div class="alerta alerta-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="reset_password.php">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                <div class="campo">
                    <label for="password">Nueva contraseña</label>
                    <input type="password" id="password" name="password">
                </div>
                <div class="campo">
                    <label for="password2">Confirmar contraseña</label>
                    <input type="password" id="password2" name="password2">
                </div>
                <button type="submit" class="btn btn-exito">Guardar nueva contraseña</button>
            </form>

        <?php else: ?>
            <div class="alerta alerta-error"><?php echo htmlspecialchars($error ?: "Enlace inválido."); ?></div>
            <a href="forgot_password.php" class="enlace-secundario">Solicitar un nuevo enlace</a>
        <?php endif; ?>
    </div>
</div>

<?php require "includes/footer.php"; ?>
