<?php
require_once "includes/db.php";

$errores = [];
$exito = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre   = trim($_POST["nombre"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // --- HU01: campos obligatorios ---
    if ($nombre === "") {
        $errores["nombre"] = "El nombre es obligatorio.";
    }

    // --- HU02: validación de formato de email ---
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores["email"] = "El email ingresado no es válido.";
    }

    // --- HU02: validación de política de contraseña ---
    // Mínimo 8 caracteres, al menos 1 mayúscula y 1 número
    if (!preg_match('/^(?=.*[A-Z])(?=.*\d).{8,}$/', $password)) {
        $errores["password"] = "La contraseña debe tener al menos 8 caracteres, una mayúscula y un número.";
    }

    // --- Verificar que el email no esté ya registrado ---
    if (empty($errores["email"])) {
        $stmt = $conexion->prepare("SELECT id_usuario FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errores["email"] = "Ese email ya está registrado.";
        }
        $stmt->close();
    }

    // --- Si no hay errores, se guarda el usuario ---
    if (empty($errores)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nombre, $email, $hash);

        if ($stmt->execute()) {
            $exito = true;
        } else {
            $errores["general"] = "Ocurrió un error al registrar el usuario. Intentá nuevamente.";
        }
        $stmt->close();
    }
}

require "includes/header.php";
?>

<div class="contenedor-central">
    <div class="tarjeta">
        <h1>Crear cuenta</h1>

        <?php if ($exito): ?>
            <div class="alerta alerta-exito">
                ¡Registro exitoso! Ya podés <a href="login.php">iniciar sesión</a>.
            </div>
        <?php else: ?>

            <?php if (!empty($errores["general"])): ?>
                <div class="alerta alerta-error"><?php echo htmlspecialchars($errores["general"]); ?></div>
            <?php endif; ?>

            <form id="form-registro" method="POST" action="register.php" novalidate>
                <div class="campo">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($_POST["nombre"] ?? ""); ?>">
                    <?php if (!empty($errores["nombre"])): ?>
                        <span class="error-campo"><?php echo htmlspecialchars($errores["nombre"]); ?></span>
                    <?php endif; ?>
                </div>

                <div class="campo">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>">
                    <span class="error-campo" id="error-email"><?php echo htmlspecialchars($errores["email"] ?? ""); ?></span>
                </div>

                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password">
                    <span class="error-campo" id="error-password"><?php echo htmlspecialchars($errores["password"] ?? ""); ?></span>
                </div>

                <button type="submit" class="btn btn-exito">Registrarse</button>
                <a href="login.php" class="enlace-secundario">¿Ya tenés cuenta? Iniciá sesión</a>
            </form>

        <?php endif; ?>
    </div>
</div>

<?php require "includes/footer.php"; ?>
<script src="js/validaciones.js"></script>
