const API_BASE = '../api';

async function apiRequest(endpoint, method = 'GET', payload = null) {
    const options = { method, headers: { 'Accept': 'application/json' }, credentials: 'same-origin' };
    if (payload) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(payload);
    }
    const response = await fetch(`${API_BASE}${endpoint}`, options);
    return response.json();
}

function showAlert(id, type, message) {
    const alertBox = document.getElementById(id);
    if (!alertBox) return;
    alertBox.className = `alert alert-${type}`;
    alertBox.textContent = message;
}

async function logout() {
    await apiRequest('/logout', 'POST');
    window.location.href = 'index.html';
}

document.addEventListener('DOMContentLoaded', () => {
    const registerForm = document.getElementById('registerForm');
    const loginForm = document.getElementById('loginForm');

    if (registerForm) {
        registerForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const result = await apiRequest('/register', 'POST', Object.fromEntries(new FormData(registerForm).entries()));
            showAlert('registerAlert', result.success ? 'success' : 'danger', result.message || 'Unable to register.');
            if (result.success) registerForm.reset();
        });
    }

    if (loginForm) {
        loginForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const formData = new FormData(loginForm);
            const role = formData.get('role');
            const payload = { role, password: formData.get('password') };
            if (role === 'admin') payload.username = formData.get('identifier'); else payload.email = formData.get('identifier');
            const result = await apiRequest('/login', 'POST', payload);
            showAlert('loginAlert', result.success ? 'success' : 'danger', result.message || 'Unable to login.');
            if (!result.success) return;
            if (role === 'student') window.location.href = 'student-dashboard.html';
            else if (role === 'teacher') window.location.href = 'teacher-dashboard.html';
            else window.location.href = 'admin-dashboard.html';
        });
    }
});
