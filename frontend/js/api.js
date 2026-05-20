const API = {
    // Ajustar la URL a tu entorno de desarrollo
    baseURl: 'http://localhost/proyecto-api2/backend/index.php',
    token: localStorage.getItem('api_token'),

    async request(endpoint, options = {}) {
        const headers = {
            'Content-Type': 'application/json',
            ...options.headers
        };

        if (this.token) {
            headers['Authorization'] = `Bearer ${this.token}`;
        }

        const response = await fetch(`${this.baseURl}/${endpoint}`, {
            ...options,
            headers
        });

        const data = await response.json();
        if (!response.ok) {
            // FIX: la API devuelve { error: "..." }, no { message: "..." }
            throw new Error(data.error || data.message || 'Error en la solicitud');
        }
        return data;
    },

    get(endpoint) {
        return this.request(endpoint, { method: 'GET' });
    },

    post(endpoint, body) {
        return this.request(endpoint, {
            method: 'POST',
            body: JSON.stringify(body)
        });
    },

    put(endpoint, body) {
        return this.request(endpoint, {
            method: 'PUT',
            body: JSON.stringify(body)
        });
    },

    delete(endpoint) {
        return this.request(endpoint, { method: 'DELETE' });
    },

    setToken(token) {
        this.token = token;
        localStorage.setItem('api_token', token);
    },

    clearToken() {
        this.token = null;
        localStorage.removeItem('api_token');
    }
};
