<?php
// profile.php - User profile page
require_once 'config.php';

// Redirect if not logged in
if (!$currentUser) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Smart Anomaly Detection Tool</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1600px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo {
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #667eea;
            font-size: 24px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.1);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .header h1 {
            font-size: 24px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .logout-btn {
            padding: 10px 25px;
            background: rgba(255,255,255,0.2);
            border: 2px solid white;
            border-radius: 25px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 600;
        }

        .logout-btn:hover {
            background: white;
            color: #667eea;
        }

        .main-content {
            padding: 40px;
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 40px;
            background: #f8f9fa;
        }

        .profile-title {
            grid-column: 1 / -1;
            font-size: 32px;
            color: #333;
            margin-bottom: 20px;
            font-weight: 600;
            text-align: center;
            position: relative;
        }

        .profile-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }

        .left-column {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .profile-info {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .profile-header {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .avatar-upload-container {
            position: relative;
            width: 120px;
            height: 120px;
            flex-shrink: 0;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            overflow: hidden;
            position: relative;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .profile-avatar:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }

        .avatar-upload-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 8px 0;
            border-radius: 0 0 60px 60px;
            font-size: 12px;
            text-align: center;
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .avatar-upload-container:hover .avatar-upload-overlay {
            opacity: 1;
            pointer-events: auto;
        }

        .avatar-actions {
            position: absolute;
            top: 0;
            right: 0;
            display: flex;
            gap: 5px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .avatar-upload-container:hover .avatar-actions {
            opacity: 1;
        }

        .avatar-action-btn {
            width: 35px;
            height: 35px;
            border: none;
            border-radius: 50%;
            background: white;
            color: #667eea;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .avatar-action-btn:hover {
            transform: scale(1.1);
            background: #667eea;
            color: white;
        }

        .profile-fields {
            flex: 1;
        }

        .field-group {
            margin-bottom: 15px;
        }

        .field-group label {
            display: block;
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .field-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e1e1;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .field-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .field-group input[readonly] {
            background: #f0f0f0;
            cursor: default;
        }

        .account-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .section-title {
            font-size: 22px;
            color: #333;
            margin-bottom: 25px;
            font-weight: 600;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e1e1;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .update-btn-container {
            text-align: right;
        }

        .update-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 14px 40px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .update-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
        }

        .update-btn i {
            margin-right: 8px;
        }

        .right-column {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .contact-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .contact-section .section-title {
            text-align: center;
        }

        .contact-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .contact-btn {
            flex: 1;
            padding: 14px 20px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .contact-btn:first-child {
            background: #667eea;
            color: white;
        }

        .contact-btn:first-child:hover {
            background: #5a67d8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .contact-btn:last-child {
            background: #0088cc;
            color: white;
        }

        .contact-btn:last-child:hover {
            background: #0077b3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 136, 204, 0.4);
        }

        .stats-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 20px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .stat-card i {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .stat-card .stat-value {
            font-size: 24px;
            font-weight: bold;
        }

        .stat-card .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            min-width: 300px;
            padding: 15px 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            gap: 15px;
            transform: translateX(120%);
            transition: transform 0.3s ease;
            z-index: 9999;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.success {
            border-left: 4px solid #28a745;
        }

        .notification.success i {
            color: #28a745;
        }

        .notification.error {
            border-left: 4px solid #dc3545;
        }

        .notification.error i {
            color: #dc3545;
        }

        .notification.warning {
            border-left: 4px solid #ffc107;
        }

        .notification.warning i {
            color: #ffc107;
        }

        .notification.info {
            border-left: 4px solid #17a2b8;
        }

        .notification.info i {
            color: #17a2b8;
        }

        .notification i {
            font-size: 24px;
        }

        .notification span {
            flex: 1;
            font-size: 14px;
            color: #333;
        }

        @media (max-width: 1200px) {
            .main-content {
                grid-template-columns: 1fr;
            }
            
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
            
            .contact-buttons {
                flex-direction: column;
            }
        }

        @media (max-width: 768px) {
            .header {
                padding: 15px 20px;
            }

            .header h1 {
                font-size: 18px;
            }

            .logo {
                width: 40px;
                height: 40px;
                font-size: 20px;
            }

            .main-content {
                padding: 20px;
            }

            .profile-title {
                font-size: 24px;
            }

            .avatar-upload-container {
                width: 100px;
                height: 100px;
                margin: 0 auto;
            }

            .profile-avatar {
                width: 100px;
                height: 100px;
                font-size: 40px;
            }

            .notification {
                min-width: 250px;
                left: 20px;
                right: 20px;
                transform: translateY(-120%);
            }
            
            .notification.show {
                transform: translateY(0);
            }

            .update-btn-container {
                text-align: center;
            }

            .update-btn {
                width: 100%;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <button class="logo" onclick="window.location.href='index.php'">SD</button>
                <h1>SMART ANOMALY DETECTION TOOL</h1>
            </div>
            <button class="logout-btn" onclick="logoutUser()">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Profile Title -->
            <h2 class="profile-title">MY PROFILE</h2>

            <!-- Left Column -->
            <div class="left-column">
                <!-- Profile Info with Avatar Upload -->
                <div class="profile-info">
                    <div class="profile-header">
                        <div class="avatar-upload-container">
                            <div class="profile-avatar" id="profileAvatar" onclick="triggerFileUpload()">
                                <img id="avatarImage" src="" alt="Profile Avatar" style="display: none;">
                                <span id="avatarPlaceholder">
                                    <?php if ($currentUser['avatar']): ?>
                                        <img src="<?php echo htmlspecialchars($currentUser['avatar']); ?>" style="display: block; width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        👤
                                    <?php endif; ?>
                                </span>
                            </div>
                            <input type="file" id="avatarUpload" accept="image/*" onchange="handleAvatarUpload(event)" style="display: none;">
                            <div class="avatar-upload-overlay" onclick="triggerFileUpload()">
                                <i class="fas fa-camera"></i>
                                <span>Change Photo</span>
                            </div>
                            <div class="avatar-actions" id="avatarActions" style="display: <?php echo $currentUser['avatar'] ? 'flex' : 'none'; ?>;">
                                <button class="avatar-action-btn" onclick="removeAvatar()" title="Remove photo">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <button class="avatar-action-btn" onclick="triggerFileUpload()" title="Change photo">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        </div>
                        <div class="profile-fields">
                            <div class="field-group">
                                <label for="profileUsername">Username :</label>
                                <input type="text" id="profileUsername" value="<?php echo htmlspecialchars($currentUser['username']); ?>" readonly>
                            </div>
                            <div class="field-group">
                                <label for="profilePosition">Position :</label>
                                <input type="text" id="profilePosition" value="<?php echo htmlspecialchars($currentUser['position'] ?? 'Not set'); ?>" readonly>
                            </div>
                            <div class="field-group">
                                <label for="profileEmail">Email :</label>
                                <input type="email" id="profileEmail" value="<?php echo htmlspecialchars($currentUser['email']); ?>" readonly>
                            </div>
                            <div class="field-group">
                                <label for="profileRole">Role :</label>
                                <input type="text" id="profileRole" value="<?php echo htmlspecialchars($currentUser['role']); ?>" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Account & Password Section -->
                <div class="account-section">
                    <h3 class="section-title">Update Account Information</h3>
                    
                    <form id="profileForm" onsubmit="updateProfile(event)">
                        <div class="form-group">
                            <label for="username">Username :</label>
                            <input type="text" id="username" value="<?php echo htmlspecialchars($currentUser['username']); ?>" placeholder="Enter username">
                        </div>

                        <div class="form-group">
                            <label for="email">Email :</label>
                            <input type="email" id="email" value="<?php echo htmlspecialchars($currentUser['email']); ?>" placeholder="Enter email">
                        </div>

                        <div class="form-group">
                            <label for="position">Position :</label>
                            <input type="text" id="position" value="<?php echo htmlspecialchars($currentUser['position'] ?? ''); ?>" placeholder="Enter position">
                        </div>

                        <div class="form-group">
                            <label for="password">Current Password :</label>
                            <input type="password" id="password" placeholder="Enter current password">
                        </div>

                        <div class="form-group">
                            <label for="newPassword">New Password :</label>
                            <input type="password" id="newPassword" placeholder="Enter new password">
                        </div>

                        <div class="form-group">
                            <label for="confirmPassword">Confirm Password :</label>
                            <input type="password" id="confirmPassword" placeholder="Confirm new password">
                        </div>

                        <div class="update-btn-container">
                            <button type="submit" class="update-btn">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Column -->
            <div class="right-column">
                <!-- Stats Section -->
                <div class="stats-section">
                    <h3 class="section-title">Your Statistics</h3>
                    <div class="stats-grid" id="userStats">
                        <div class="stat-card">
                            <i class="fas fa-file-upload"></i>
                            <div class="stat-value" id="totalUploads">0</div>
                            <div class="stat-label">Total Uploads</div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-exclamation-triangle"></i>
                            <div class="stat-value" id="threatsFound">0</div>
                            <div class="stat-label">Threats Found</div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-check-circle"></i>
                            <div class="stat-value" id="cleanFiles">0</div>
                            <div class="stat-label">Clean Files</div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-calendar-alt"></i>
                            <div class="stat-value" id="memberSince">-</div>
                            <div class="stat-label">Member Since</div>
                        </div>
                    </div>
                </div>

                <!-- Contact Section -->
                <div class="contact-section">
                    <h2 class="section-title">Contact Us</h2>
                    <div class="contact-buttons">
                        <button class="contact-btn" onclick="contactEmail()">
                            <i class="fas fa-envelope"></i> Email
                        </button>
                        <button class="contact-btn" onclick="contactTelegram()">
                            <i class="fab fa-telegram"></i> Telegram
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // Global variables for avatar handling
        let currentAvatarFile = null;
        let avatarChanged = false;

        // Load profile data on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadUserStats();
            loadSavedAvatar();
        });

        // Load user statistics
        async function loadUserStats() {
            try {
                const response = await fetch(`get_user_stats.php?user_id=<?php echo $currentUser['id']; ?>`);
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('totalUploads').textContent = data.total_uploads || 0;
                    document.getElementById('threatsFound').textContent = data.threats_found || 0;
                    document.getElementById('cleanFiles').textContent = data.clean_files || 0;
                    document.getElementById('memberSince').textContent = data.member_since || '-';
                }
            } catch (error) {
                console.error('Error loading stats:', error);
            }
        }

        // Load saved avatar
        function loadSavedAvatar() {
            <?php if ($currentUser['avatar']): ?>
            displayAvatar('<?php echo $currentUser['avatar']; ?>');
            <?php endif; ?>
        }

        // Trigger file upload
        function triggerFileUpload() {
            document.getElementById('avatarUpload').click();
        }

        // Handle avatar upload
        function handleAvatarUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            if (!file.type.match('image.*')) {
                showNotification('Please select an image file (JPEG, PNG, GIF)', 'error');
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                showNotification('Image size should be less than 2MB', 'error');
                return;
            }

            currentAvatarFile = file;
            
            const reader = new FileReader();
            reader.onload = function(e) {
                displayAvatar(e.target.result);
                avatarChanged = true;
                showAvatarActions();
                showNotification('Image uploaded successfully! Click Update to save changes.', 'success');
            };
            reader.readAsDataURL(file);
        }

        // Display avatar image
        function displayAvatar(imageData) {
            const avatarImage = document.getElementById('avatarImage');
            const avatarPlaceholder = document.getElementById('avatarPlaceholder');
            
            avatarImage.src = imageData;
            avatarImage.style.display = 'block';
            avatarPlaceholder.style.display = 'none';
            
            showAvatarActions();
        }

        // Show avatar action buttons
        function showAvatarActions() {
            document.getElementById('avatarActions').style.display = 'flex';
        }

        // Remove avatar
        function removeAvatar() {
            if (confirm('Are you sure you want to remove your profile photo?')) {
                const avatarImage = document.getElementById('avatarImage');
                const avatarPlaceholder = document.getElementById('avatarPlaceholder');
                
                avatarImage.src = '';
                avatarImage.style.display = 'none';
                avatarPlaceholder.style.display = 'block';
                avatarPlaceholder.innerHTML = '👤';
                
                document.getElementById('avatarActions').style.display = 'none';
                avatarChanged = true;
                currentAvatarFile = null;
                
                showNotification('Profile photo removed. Click Update to save changes.', 'info');
            }
        }

        // Update Profile
        async function updateProfile(event) {
            event.preventDefault();
            
            const formData = {
                username: document.getElementById('username').value,
                email: document.getElementById('email').value,
                position: document.getElementById('position').value,
                currentPassword: document.getElementById('password').value,
                newPassword: document.getElementById('newPassword').value,
                confirmPassword: document.getElementById('confirmPassword').value
            };

            // Validate inputs
            if (!formData.username && !formData.email && !formData.position && !formData.newPassword && !avatarChanged) {
                showNotification('Please fill in at least one field to update', 'warning');
                return;
            }

            if (formData.newPassword || formData.confirmPassword) {
                if (!formData.currentPassword) {
                    showNotification('Please enter current password', 'error');
                    return;
                }
                
                if (formData.newPassword !== formData.confirmPassword) {
                    showNotification('New passwords do not match!', 'error');
                    return;
                }
                
                if (formData.newPassword.length < 6) {
                    showNotification('Password must be at least 6 characters long', 'error');
                    return;
                }
            }

            if (formData.email && !isValidEmail(formData.email)) {
                showNotification('Please enter a valid email address', 'error');
                return;
            }

            // Add avatar data if changed
            if (avatarChanged) {
                const avatarImage = document.getElementById('avatarImage');
                if (avatarImage.src && avatarImage.style.display !== 'none') {
                    formData.avatar = avatarImage.src;
                } else {
                    formData.avatar = null;
                }
            }

            showNotification('Updating profile...', 'info');

            try {
                const response = await fetch('update_profile.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formData)
                });

                const result = await response.json();

                if (result.success) {
                    // Update displayed profile info
                    document.getElementById('profileUsername').value = formData.username || document.getElementById('profileUsername').value;
                    document.getElementById('profilePosition').value = formData.position || document.getElementById('profilePosition').value;
                    document.getElementById('profileEmail').value = formData.email || document.getElementById('profileEmail').value;
                    
                    // Clear password fields
                    document.getElementById('password').value = '';
                    document.getElementById('newPassword').value = '';
                    document.getElementById('confirmPassword').value = '';
                    
                    avatarChanged = false;
                    
                    showNotification('Profile updated successfully!', 'success');
                } else {
                    showNotification(result.error || 'Update failed', 'error');
                }
            } catch (error) {
                showNotification('Network error. Please try again.', 'error');
            }
        }

        // Email validation
        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        // Show notification
        function showNotification(message, type) {
            const existingNotification = document.querySelector('.notification');
            if (existingNotification) {
                existingNotification.remove();
            }
            
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <i class="fas ${getNotificationIcon(type)}"></i>
                <span>${message}</span>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.add('show');
            }, 10);
            
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 3000);
        }

        function getNotificationIcon(type) {
            switch(type) {
                case 'success': return 'fa-check-circle';
                case 'error': return 'fa-exclamation-circle';
                case 'warning': return 'fa-exclamation-triangle';
                default: return 'fa-info-circle';
            }
        }

        // Contact Functions
        function contactEmail() {
            window.location.href = 'mailto:support@smartdetection.com';
        }

        function contactTelegram() {
            window.open('https://t.me/smartdetection', '_blank');
        }

        // Logout
        async function logoutUser() {
            if (confirm('Are you sure you want to logout?')) {
                await window.logoutUser();
            }
        }
    </script>
</body>
</html>