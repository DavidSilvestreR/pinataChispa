   const form = document.getElementById('formUsuario');
        
        function abrirModal(modo, usuario = null) {
            form.classList.remove('was-validated');
            const passHelp = document.getElementById('passHelp');
            const inputPass = document.getElementById('inputPass');

            if (modo === 'editar' && usuario) {
                document.getElementById('modalTitulo').innerHTML = '<i class="fa-solid fa-user-pen me-2"></i>Editar Usuario';
                document.getElementById('formAccion').value = 'editar';
                document.getElementById('formId').value = usuario.id_usuario;
                document.getElementById('inputNombre').value = usuario.nombre_usuario;
                document.getElementById('inputRol').value = usuario.rol;
                
                inputPass.required = false; 
                passHelp.style.display = 'block'; 
            } else {
                document.getElementById('modalTitulo').innerHTML = '<i class="fa-solid fa-user-shield me-2"></i>Nuevo Usuario';
                document.getElementById('formAccion').value = 'crear';
                document.getElementById('formId').value = '';
                form.reset();
                document.getElementById('inputRol').value = "";
                
                inputPass.required = true; 
                passHelp.style.display = 'none'; 
            }
        }
        
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);