// frontend/js/usuarios.js
const Usuarios = {
    async cargarLista() {
        if (!Auth.requireAuth()) return;
        
        try {
            const response = await API.get('usuarios');
            this.renderLista(response.data);
        } catch (error) {
            this.showError(error.message);
        }
    },
    
    renderLista(usuarios) {
        const container = document.getElementById('tabla-usuarios');
        if (!container) return;
        
        if (usuarios.length === 0) {
            container.innerHTML = '<div class="mensaje-error">No hay usuarios registrados</div>';
            return;
        }
        
        let html = `
            <div class="tabla-container">
                <table class="tabla-usuarios">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
        `;
        
        usuarios.forEach(u => {
            const fecha = u.fecha_registro ? new Date(u.fecha_registro).toLocaleDateString() : '-';
            html += `
                <tr>
                    <td>${u.id}</td>
                    <td>${this.escapeHtml(u.usuario)}</td>
                    <td>${this.escapeHtml(u.email)}</td>
                    <td>${fecha}</td>
                    <td>
                        <div class="acciones-container">
                            <a href="perfil.html?id=${u.id}" class="btn-accion">Ver</a>
                            <a href="editar.html?id=${u.id}" class="btn-accion editar">Editar</a>
                            <button onclick="Usuarios.eliminar(${u.id})" class="btn-accion eliminar">Eliminar</button>
                        </div>
                    </td>
                </tr>
            `;
        });
        
        container.innerHTML = html + '</tbody></table></div>';
    },
    
    async cargarPerfil(id) {
        if (!Auth.requireAuth()) return;
        
        try {
            const response = await API.get(`usuarios/${id}`);
            this.renderPerfil(response.data);
        } catch (error) {
            this.showError(error.message);
        }
    },
    
    renderPerfil(usuario) {
        const container = document.getElementById('perfil-container');
        if (!container) return;
        
        const fecha = usuario.fecha_registro ? new Date(usuario.fecha_registro).toLocaleDateString() : '-';
        
        container.innerHTML = `
            <div class="perfil-header">
                <div class="perfil-avatar">
                    <span class="avatar-inicial">${usuario.usuario.charAt(0).toUpperCase()}</span>
                </div>
                <div class="perfil-info">
                    <h2 class="perfil-nombre">${this.escapeHtml(usuario.usuario)}</h2>
                    <p><strong>Email:</strong> ${this.escapeHtml(usuario.email)}</p>
                    <p><strong>Miembro desde:</strong> ${fecha}</p>
                </div>
            </div>
        `;
    },
    
    async eliminar(id) {
        if (!confirm('¿Estás seguro de eliminar este usuario?')) return;
        
        try {
            await API.delete(`usuarios/${id}`);
            alert('Usuario eliminado correctamente');
            this.cargarLista();
        } catch (error) {
            alert('Error: ' + error.message);
        }
    },
    
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    },
    
    showError(message) {
        const container = document.getElementById('error-container');
        if (container) {
            container.innerHTML = `<div class="mensaje-error">${message}</div>`;
            setTimeout(() => {
                container.innerHTML = '';
            }, 5000);
        } else {
            alert(message);
        }
    }
};