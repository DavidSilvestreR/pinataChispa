document.addEventListener('DOMContentLoaded', function () {
  const form = document.querySelector('#modalProducto form');
  if (form) {
    form.addEventListener('submit', function (event) {
      let isValid = true;
      // Clear previous error messages
      const errorMessages = form.querySelectorAll('.invalid-feedback');
      errorMessages.forEach(msg => {
        msg.remove();
      });

      const requiredFields = ['inputNombre', 'inputCategoria', 'inputPrecio', 'inputStock'];

      requiredFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (field && !field.value.trim()) {
          isValid = false;
          const error = document.createElement('div');
          error.className = 'invalid-feedback d-block';
          error.innerText = 'Este campo es obligatorio.';
          field.parentNode.appendChild(error);
        }
      });

      if (!isValid) {
        event.preventDefault();
      }
    });
  }
});
