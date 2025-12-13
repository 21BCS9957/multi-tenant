// API Configuration
const API_BASE_URL = 'http://127.0.0.1:8000/api';

// DOM Elements
const loginForm = document.getElementById('loginForm');
const errorMessage = document.getElementById('errorMessage');
const loginBtn = document.getElementById('loginBtn');
const btnText = document.querySelector('.btn-text');
const btnLoader = document.querySelector('.btn-loader');

// Handle form submission
loginForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    // Get form data
    const tenant = document.getElementById('tenant').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    // Validate
    if (!tenant) {
        showError('Please select an organization');
        return;
    }

    // Show loading state
    setLoading(true);
    hideError();

    try {
        // Call login API
        const response = await fetch(`${API_BASE_URL}/login?tenant=${tenant}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ email, password })
        });

        const data = await response.json();

        if (!response.ok) {
            // Handle error response
            const errorMsg = data.message || data.error || 'Login failed. Please check your credentials.';
            throw new Error(errorMsg);
        }

        // Success!
        if (data.success && data.data.token) {
            // Store auth data
            localStorage.setItem('auth_token', data.data.token);
            localStorage.setItem('user', JSON.stringify(data.data.user));
            localStorage.setItem('tenant', tenant);

            // Show success and redirect
            showSuccess('Login successful! Redirecting...');

            setTimeout(() => {
                window.location.href = 'dashboard.html';
            }, 1000);
        } else {
            throw new Error('Invalid response from server');
        }

    } catch (error) {
        console.error('Login error:', error);
        showError(error.message);
        setLoading(false);
    }
});

// Show error message
function showError(message) {
    errorMessage.textContent = message;
    errorMessage.style.display = 'block';
    errorMessage.style.background = 'rgba(245, 101, 101, 0.1)';
    errorMessage.style.borderColor = '#f56565';
    errorMessage.style.color = '#f56565';
}

// Show success message
function showSuccess(message) {
    errorMessage.textContent = message;
    errorMessage.style.display = 'block';
    errorMessage.style.background = 'rgba(72, 187, 120, 0.1)';
    errorMessage.style.borderColor = '#48bb78';
    errorMessage.style.color = '#48bb78';
}

// Hide error message
function hideError() {
    errorMessage.style.display = 'none';
}

// Set loading state
function setLoading(loading) {
    if (loading) {
        loginBtn.disabled = true;
        btnText.style.opacity = '0';
        btnLoader.style.display = 'flex';
    } else {
        loginBtn.disabled = false;
        btnText.style.opacity = '1';
        btnLoader.style.display = 'none';
    }
}

// Check if already logged in
window.addEventListener('DOMContentLoaded', () => {
    const token = localStorage.getItem('auth_token');
    if (token) {
        // Redirect to dashboard if already logged in
        window.location.href = 'dashboard.html';
    }
});

// Auto-fill email based on tenant selection
document.getElementById('tenant').addEventListener('change', (e) => {
    const tenant = e.target.value;
    const emailInput = document.getElementById('email');

    if (tenant && !emailInput.value) {
        // Suggest admin email for selected tenant
        emailInput.value = `admin@${tenant}.com`;
        emailInput.focus();
    }
});
