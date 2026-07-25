<?php
require_once "includes/db.php";
if (session_status() === PHP_SESSION_NONE) session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conexion->prepare("SELECT id_usuario, nombre, password_hash, estado FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();
    $stmt->close();

    // --- HU04: verificar credenciales sin revelar si el email existe ---
    if ($usuario && password_verify($password, $usuario["password_hash"])) {

        if ($usuario["estado"] !== "activo") {
            $error = "Credenciales inválidas.";
        } else {
            // --- HU03: crear sesión y redirigir ---
            $_SESSION["id_usuario"] = $usuario["id_usuario"];
            $_SESSION["nombre"]     = $usuario["nombre"];

            header("Location: dashboard.php");
            exit;
        }
    } else {
        $error = "Credenciales inválidas.";
    }
}

require "includes/header.php";
?>

<div class="contenedor-central">
    <div class="tarjeta">
        <h1>Iniciar Sesión</h1>

        <?php if ($error): ?>
            <div class="alerta alerta-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="campo">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>">
            </div>

            <div class="campo">
                <label for="password">Contraseña</label>
                <!-- HU03: ante error, el campo contraseña se limpia (no se repopula el value) -->
                <input type="password" id="password" name="password">
            </div>

            <button type="submit" class="btn btn-primario">Iniciar sesión</button>
            <a href="forgot_password.php" class="enlace-secundario">¿Olvidaste tu contraseña?</a>
            <a href="register.php" class="enlace-secundario">¿No tenés cuenta? Registrate</a>
        </form>
    </div>
</div>

<?php require "includes/footer.php"; ?>
