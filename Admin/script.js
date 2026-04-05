// script.js - Main JavaScript file for Smart Anomaly Detection Tool

// ==================== Authentication Functions ====================

/**
 * Login user with username/email and password
 */
async function loginUser(username, password) {
    try {
        const response = await fetch('login_handler.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ username, password }),
            credentials: 'same-origin'
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();
        
        if (result.success) {
            // Store user data in localStorage
            localStorage.setItem('user', JSON.stringify(result.user));
            localStorage.setItem('isAdmin', result.is_admin);
            
            showNotification(`Welcome back, ${result.user.username}!`, 'success');
            
            // Redirect based on role
            setTimeout(() => {
                if (result.is_admin) {
                    window.location.href = 'admin.html';
                } else {
                    window.location.href = 'index.html';
                }
            }, 1500);
        } else {
            showNotification(result.error || 'Login failed', 'error');
        }
        
        return result;
    } catch (error) {
        console.error('Login error:', error);
        showNotification('Login failed. Please check your connection.', 'error');
        return { success: false, error: 'Network error' };
    }
}

/**
 * Logout current user
 */
async function logoutUser() {
    try {
        const response = await fetch('logout.php', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
            // Clear localStorage
            localStorage.removeItem('user');
            localStorage.removeItem('isAdmin');
            
            showNotification('Logged out successfully', 'success');
            
            setTimeout(() => {
                window.location.href = 'index.html';
            }, 1500);
        }
        
        return result;
    } catch (error) {
        console.error('Logout error:', error);
        showNotification('Logout failed', 'error');
        return { success: false };
    }
}

/**
 * Check if user is authenticated
 */
async function checkAuth() {
    try {
        const response = await fetch('check_auth.php', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.authenticated) {
            localStorage.setItem('user', JSON.stringify(data.user));
            localStorage.setItem('isAdmin', data.is_admin);
        } else {
            localStorage.removeItem('user');
            localStorage.removeItem('isAdmin');
        }
        
        return data;
    } catch (error) {
        console.error('Auth check failed:', error);
        return { authenticated: false, error: error.message };
    }
}

/**
 * Register a new user
 */
async function registerUser(userData) {
    try {
        const response = await fetch('register_handler.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(userData),
            credentials: 'same-origin'
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message || 'Registration successful!', 'success');
            
            // Auto login after registration
            if (result.user) {
                localStorage.setItem('user', JSON.stringify(result.user));
                localStorage.setItem('isAdmin', false);
                
                setTimeout(() => {
                    window.location.href = 'index.html';
                }, 2000);
            }
        } else {
            const errors = result.errors || [result.error || 'Registration failed'];
            errors.forEach(error => showNotification(error, 'error'));
        }
        
        return result;
    } catch (error) {
        console.error('Registration error:', error);
        showNotification('Registration failed. Please try again.', 'error');
        return { success: false, errors: ['Network error'] };
    }
}

// ==================== UI Functions ====================

/**
 * Show notification toast
 */
function showNotification(message, type = 'info', duration = 3000) {
    // Remove existing notification
    const existing = document.querySelector('.notification');
    if (existing) {
        existing.remove();
    }
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    
    // Icons for different notification types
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
    
    // Show notification with animation
    setTimeout(() => notification.classList.add('show'), 10);
    
    // Auto hide after duration
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, duration);
}

/**
 * Escape HTML to prevent XSS attacks
 */
function escapeHtml(unsafe) {
    if (!unsafe) return '';
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

/**
 * Format file size
 */
function formatFileSize(bytes) {
    if (!bytes || bytes === 0) return '0 B';
    const k = 1024;
    const sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

/**
 * Get current user from localStorage
 */
function getCurrentUser() {
    const userStr = localStorage.getItem('user');
    if (!userStr) return null;
    try {
        return JSON.parse(userStr);
    } catch {
        return null;
    }
}

/**
 * Check if current user is admin
 */
function isAdmin() {
    return localStorage.getItem('isAdmin') === 'true';
}

// ==================== API Functions ====================

/**
 * Generic fetch wrapper with error handling
 */
async function apiCall(url, options = {}) {
    try {
        const defaultOptions = {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        };
        
        const fetchOptions = { ...defaultOptions, ...options };
        
        if (options.body && typeof options.body === 'object') {
            fetchOptions.body = JSON.stringify(options.body);
            fetchOptions.headers['Content-Type'] = 'application/json';
        }
        
        const response = await fetch(url, fetchOptions);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        return await response.json();
    } catch (error) {
        console.error(`API call to ${url} failed:`, error);
        throw error;
    }
}

// ==================== Initialize ====================

// Check authentication status on page load
document.addEventListener('DOMContentLoaded', async () => {
    // Add notification styles if not present
    if (!document.querySelector('#notification-styles')) {
        const style = document.createElement('style');
        style.id = 'notification-styles';
        style.textContent = `
            .notification {
                position: fixed;
                top: 20px;
                right: 20px;
                min-width: 300px;
                padding: 15px 20px;
                background: white;
                border-radius: 10px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                display: flex;
                align-items: center;
                gap: 15px;
                transform: translateX(120%);
                transition: transform 0.3s ease;
                z-index: 9999;
                border-left: 4px solid #2196f3;
            }
            
            .notification.show {
                transform: translateX(0);
            }
            
            .notification.success {
                border-left-color: #4caf50;
            }
            
            .notification.success i {
                color: #4caf50;
            }
            
            .notification.error {
                border-left-color: #f44336;
            }
            
            .notification.error i {
                color: #f44336;
            }
            
            .notification.warning {
                border-left-color: #ff9800;
            }
            
            .notification.warning i {
                color: #ff9800;
            }
            
            .notification.info {
                border-left-color: #2196f3;
            }
            
            .notification i {
                font-size: 24px;
            }
            
            .notification span {
                flex: 1;
                font-size: 14px;
                color: #333;
            }
        `;
        document.head.appendChild(style);
    }
    
    // Check auth status
    const auth = await checkAuth();
    
    // Update UI based on auth status
    updateAuthUI(auth);
});

/**
 * Update UI based on authentication status
 */
function updateAuthUI(auth) {
    const loginSection = document.querySelector('.login-section');
    const profileBtn = document.querySelector('.profile-btn');
    const adminLink = document.querySelector('.admin-link');
    const userName = document.getElementById('userName');
    
    if (auth.authenticated) {
        // User is logged in
        if (loginSection) loginSection.style.display = 'none';
        if (profileBtn) profileBtn.style.display = 'flex';
        if (adminLink) adminLink.style.display = auth.is_admin ? 'block' : 'none';
        if (userName) userName.textContent = auth.user?.username || 'User';
    } else {
        // User is not logged in
        if (loginSection) loginSection.style.display = 'block';
        if (profileBtn) profileBtn.style.display = 'none';
        if (adminLink) adminLink.style.display = 'none';
        if (userName) userName.textContent = 'Guest';
    }
}

// ==================== Export Functions ====================

// Make functions available globally
window.loginUser = loginUser;
window.logoutUser = logoutUser;
window.checkAuth = checkAuth;
window.registerUser = registerUser;
window.showNotification = showNotification;
window.escapeHtml = escapeHtml;
window.formatFileSize = formatFileSize;
window.getCurrentUser = getCurrentUser;
window.isAdmin = isAdmin;
window.apiCall = apiCall;

// For debugging
console.log('✅ script.js loaded successfully');