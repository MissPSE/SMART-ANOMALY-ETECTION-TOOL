// script.js - Main JavaScript file

// API Base URL
const API_BASE = '';

// ==================== Authentication Functions ====================

async function loginUser(username, password) {
    try {
        const response = await fetch('login_handler.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ username, password })
        });

        const result = await response.json();
        
        if (result.success) {
            localStorage.setItem('user', JSON.stringify(result.user));
            localStorage.setItem('isAdmin', result.is_admin);
            
            showNotification(`Welcome back, ${result.user.username}!`, 'success');
            
            setTimeout(() => {
                if (result.is_admin) {
                    window.location.href = 'admin.php';
                } else {
                    window.location.href = 'index.php';
                }
            }, 1500);
        } else {
            showNotification(result.error || 'Login failed', 'error');
        }
        
        return result;
    } catch (error) {
        console.error('Login error:', error);
        showNotification('Login failed. Please try again.', 'error');
        return { success: false, error: 'Network error' };
    }
}

async function logoutUser() {
    try {
        const response = await fetch('logout.php', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            localStorage.removeItem('user');
            localStorage.removeItem('isAdmin');
            showNotification('Logged out successfully', 'success');
            
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 1500);
        }
        
        return result;
    } catch (error) {
        console.error('Logout error:', error);
        return { success: false };
    }
}

async function checkAuth() {
    try {
        const response = await fetch('check_auth.php', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        const data = await response.json();
        
        if (data.authenticated) {
            localStorage.setItem('user', JSON.stringify(data.user));
            localStorage.setItem('isAdmin', data.is_admin);
        }
        
        return data;
    } catch (error) {
        console.error('Auth check failed:', error);
        return { authenticated: false };
    }
}

// ==================== UI Functions ====================

function showNotification(message, type = 'info', duration = 3000) {
    const existing = document.querySelector('.notification');
    if (existing) {
        existing.remove();
    }
    
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    
    const icons = {
        success: 'fa-check-circle',
        error: 'fa-exclamation-circle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
    };
    
    notification.innerHTML = `
        <i class="fas ${icons[type] || icons.info}"></i>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => notification.classList.add('show'), 10);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, duration);
}

function escapeHtml(unsafe) {
    if (!unsafe) return '';
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function formatFileSize(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
    if (bytes < 1073741824) return (bytes / 1048576).toFixed(1) + ' MB';
    return (bytes / 1073741824).toFixed(1) + ' GB';
}

// ==================== Export Functions ====================

window.loginUser = loginUser;
window.logoutUser = logoutUser;
window.checkAuth = checkAuth;
window.showNotification = showNotification;
window.escapeHtml = escapeHtml;
window.formatDate = formatDate;
window.formatFileSize = formatFileSize;