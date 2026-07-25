// Validaciones de frontend - HU02: Validación de datos de registro
// No reemplazan la validación de backend, solo dan feedback rápido al usuario.

document.addEventListener("DOMContentLoaded", function () {
    const formRegistro = document.getElementById("form-registro");
    if (formRegistro) {
        formRegistro.addEventListener("submit", function (e) {
            let valido = true;

            const email = document.getElementById("email");
            const password = document.getElementById("password");

            limpiarError("error-email");
            limpiarError("error-password");

            // Validar formato de email
            const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!regexEmail.test(email.value.trim())) {
                mostrarError("error-email", "El email ingresado no es válido.");
                valido = false;
            }

            // Validar contraseña: mínimo 8 caracteres, 1 mayúscula y 1 número
            const regexPassword = /^(?=.*[A-Z])(?=.*\d).{8,}$/;
            if (!regexPassword.test(password.value)) {
                mostrarError("error-password", "La contraseña debe tener al menos 8 caracteres, una mayúscula y un número.");
                valido = false;
            }

            if (!valido) {
                e.preventDefault();
            }
        });
    }
});

function mostrarError(idSpan, mensaje) {
    const span = document.getElementById(idSpan);
    if (span) span.textContent = mensaje;
}

function limpiarError(idSpan) {
    const span = document.getElementById(idSpan);
    if (span) span.textContent = "";
}
