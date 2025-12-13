// API Configuration
const API_BASE_URL = 'http://127.0.0.1:8000/api';

// Check authentication on page load
window.addEventListener('DOMContentLoaded', async () => {
    const token = localStorage.getItem('auth_token');
    const user = JSON.parse(localStorage.getItem('user') || '{}');
    const tenant = localStorage.getItem('tenant');

    if (!token || !user || !tenant) {
        window.location.href = 'login.html';
        return;
    }

    // Display user info
    displayUserInfo(user, tenant);

    // Load projects
    await loadProjects(tenant, token);
});

// Display user information
function displayUserInfo(user, tenant) {
    const userName = document.getElementById('userName');
    const tenantName = document.getElementById('tenantName');
    const userBadge = document.getElementById('userBadge');

    userName.textContent = user.name || 'User';
    tenantName.textContent = `${tenant.charAt(0).toUpperCase() + tenant.slice(1)} Corporation`;

    // Display user role
    if (user.roles && user.roles.length > 0) {
        const roleHtml = user.roles.map(role =>
            `<span class="badge-role">${role.name}</span>`
        ).join('');
        userBadge.innerHTML = roleHtml;
    }
}

// Load projects from API
async function loadProjects(tenant, token) {
    const loadingIndicator = document.getElementById('loadingIndicator');
    const projectsBody = document.getElementById('projectsBody');
    const emptyState = document.getElementById('emptyState');

    loadingIndicator.style.display = 'block';

    try {
        const response = await fetch(`${API_BASE_URL}/projects?tenant=${tenant}`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Failed to load projects');
        }

        const data = await response.json();

        if (data.success && data.data && data.data.length > 0) {
            // Display projects
            displayProjects(data.data);
            updateStats(data.data);
            emptyState.style.display = 'none';
        } else {
            projectsBody.innerHTML = '';
            emptyState.style.display = 'block';
            updateStats([]);
        }

    } catch (error) {
        console.error('Error loading projects:', error);
        projectsBody.innerHTML = `
            <tr>
                <td colspan="4" style="text-align: center; color: #f56565;">
                    Failed to load projects. Please try again.
                </td>
            </tr>
        `;
    } finally {
        loadingIndicator.style.display = 'none';
    }
}

// Display projects in table
function displayProjects(projects) {
    const projectsBody = document.getElementById('projectsBody');

    projectsBody.innerHTML = projects.map(project => `
        <tr>
            <td><strong>${project.name}</strong></td>
            <td>${project.description || '-'}</td>
            <td>
                <span class="status-badge ${project.status}">
                    ${project.status}
                </span>
            </td>
            <td>${formatDate(project.created_at)}</td>
        </tr>
    `).join('');
}

// Update statistics
function updateStats(projects) {
    const projectCount = document.getElementById('projectCount');
    const activeCount = document.getElementById('activeCount');
    const completedCount = document.getElementById('completedCount');

    projectCount.textContent = projects.length;
    activeCount.textContent = projects.filter(p => p.status === 'active').length;
    completedCount.textContent = projects.filter(p => p.status === 'completed').length;
}

// Format date
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

// Logout functionality
document.getElementById('logoutBtn').addEventListener('click', () => {
    localStorage.removeItem('auth_token');
    localStorage.removeItem('user');
    localStorage.removeItem('tenant');
    window.location.href = 'login.html';
});
