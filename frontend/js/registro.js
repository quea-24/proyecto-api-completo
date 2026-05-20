document.addEventListener('DOMContentLoaded', () =>{
    const form = document.getElementById('form-registro');
    if(!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const usuario = document.getElementById('usuario').value;
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        //limpiar errores anteriores
        const errorDiv = document.getElementById('errores');
        errorDiv.innerHTML = '';
        try {
            await API.post('registro', { usuario, email, password });
            alert ('Registro exitoso, ahora puedes iniciar sesión');
            window.location.href = 'login.html';
        }catch (error) {
            errorDiv.innerHTML = `<div class="mensaje-error">${error.message}</div>`;   
            setTimeout(() => {errorDiv.innerHTML = ''}, 5000);


        }
        

    });


});