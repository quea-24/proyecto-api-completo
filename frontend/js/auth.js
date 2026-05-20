const Auth = {
    async login(usuario, password) {
        try {
            const response = await API.post('auth/login', { usuario, password });
            API.setToken(response.data.token);
            localStorage.setItem('usuario', JSON.stringify(response.data.user));
            return { success: true, user: response.data.user };
        } catch (error) {
            return { success: false, error: error.message };
        }
    },

    logout() {
        API.clearToken();
        localStorage.removeItem('usuario');
        window.location.href = 'login.html';
    },

    isAuthenticated() {
        return !!API.token;  // FIX: API.getToken() no existe; usar API.token
    },

    getUser() {
        const user = localStorage.getItem('usuario');
        return user ? JSON.parse(user) : null;
    },

    requireAuth() {  // FIX: renombrado de requireAth → requireAuth
        if (!this.isAuthenticated()) {
            window.location.href = 'login.html';
            return false;
        }
        return true;
    }
};
