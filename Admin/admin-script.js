// admin-script.js - Admin panel JavaScript

document.addEventListener('DOMContentLoaded', async function() {
    const auth = await checkAuth();
    
    if (!auth.authenticated) {
        window.location.href = 'indextest.html';
        return;
    }
    
    if (!auth.is_admin) {
        showNotification('Access denied. Admin privileges required.', 'error');
        setTimeout(() => {
            window.location.href = 'indextest.html';
        }, 2000);
        return;
    }
    
    document.getElementById('adminName').textContent = auth.user.username;
    
    loadStats();
    loadAllUsers();
    
    setupSearchListeners();
});

async function loadStats() {
    try {
        const response = await fetch('admin/get_stats.php', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await response.json();
        
        if (data.success) {
            document.getElementById('totalUsers').textContent = data.stats.total_users || 0;
            document.getElementById('totalAnalyses').textContent = data.stats.total_analyses || 0;
            document.getElementById('totalThreats').textContent = data.stats.threats_detected || 0;
            document.getElementById('totalClean').textContent = data.stats.clean_scans || 0;
        }
    } catch (error) {
        console.error('Error loading stats:', error);
    }
}

async function loadAllUsers() {
    try {
        const response = await fetch('admin/get_users.php', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await response.json();
        
        if (!data.success) {
            showNotification('Failed to load users: ' + data.error, 'error');
            return;
        }
        
        const tbody = document.querySelector('#usersTable tbody');
        tbody.innerHTML = '';
        
        data.users.forEach(user => {
            const row = tbody.insertRow();
            const roleClass = user.role === 'admin' ? 'role-admin' : 'role-user';
            
            row.innerHTML = `
                <td>${user.id}</td>
                <td>${escapeHtml(user.username)}</td>
                <td>${escapeHtml(user.email)}</td>
                <td>${escapeHtml(user.position || 'N/A')}</td>
                <td><span class="role-badge ${roleClass}">${user.role || 'user'}</span></td>
                <td>${user.created_at}</td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn edit" onclick="editUser(${user.id})">Edit</button>
                        <button class="action-btn delete" onclick="deleteUser(${user.id}, '${escapeHtml(user.username)}')">Delete</button>
                    </div>
                </td>
            `;
        });
    } catch (error) {
        console.error('Error loading users:', error);
        showNotification('Error loading users', 'error');
    }
}

async function deleteUser(userId, username) {
    if (!confirm(`Are you sure you want to delete user "${username}"?`)) {
        return;
    }
    
    try {
        const response = await fetch('admin/delete_user.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ id: userId })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('User deleted successfully!', 'success');
            loadAllUsers();
            loadStats();
        } else {
            showNotification('Error: ' + data.error, 'error');
        }
    } catch (error) {
        console.error('Error deleting user:', error);
        showNotification('Error deleting user', 'error');
    }
}

function switchTab(tabName) {
    document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
    
    event.target.classList.add('active');
    document.getElementById(tabName + 'Tab').classList.add('active');
    
    if (tabName === 'users') {
        loadAllUsers();
    } else if (tabName === 'analyses') {
        if (typeof loadAllAnalyses === 'function') {
            loadAllAnalyses();
        }
    }
}

function openAddUserModal() {
    document.getElementById('modalTitle').textContent = 'Add User';
    document.getElementById('userForm').reset();
    document.getElementById('userId').value = '';
    document.getElementById('modalPassword').required = true;
    document.getElementById('userModal').classList.add('active');
}

function closeUserModal() {
    document.getElementById('userModal').classList.remove('active');
}

function setupSearchListeners() {
    const userSearch = document.getElementById('userSearch');
    if (userSearch) {
        userSearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#usersTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
}

function goToHome() {
    window.location.href = 'index.html';
}

async function handleLogout() {
    if (!confirm('Are you sure you want to logout?')) {
        return;
    }
    
    const result = await logoutUser();
    if (result.success) {
        window.location.href = 'index.html';
    }
}

// Export functions
window.switchTab = switchTab;
window.openAddUserModal = openAddUserModal;
window.closeUserModal = closeUserModal;
window.deleteUser = deleteUser;
window.editUser = editUser;
window.goToHome = goToHome;
window.handleLogout = handleLogout;