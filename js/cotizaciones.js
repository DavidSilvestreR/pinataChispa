document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form[action="cotizaciones.php?tipo=personalizada"]');
    if (form) {
        form.addEventListener('submit', function (event) {
            let isValid = true;
            // Limpiar mensajes de error anteriores
            const errorMessages = form.querySelectorAll('.invalid-feedback');
            errorMessages.forEach(msg => {
                msg.remove();
            });

            const requiredFields = ['nombre', 'telefono', 'email', 'tematica', 'fecha', 'detalles'];

            requiredFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (field && !field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                    const error = document.createElement('div');
                    error.className = 'invalid-feedback d-block';
                    error.innerText = 'Este campo es obligatorio.';
                    // Insertar el error justo después del input/textarea dentro del form-floating
                    field.parentNode.appendChild(error);
                } else if (field) {
                    field.classList.remove('is-invalid');
                }
            });

            if (!isValid) {
                event.preventDefault();
                // Opcional: Desplazarse al primer campo con error
                const firstInvalidField = form.querySelector('.is-invalid');
                if (firstInvalidField) {
                    firstInvalidField.focus();
                }
            }
        });
    }
});
