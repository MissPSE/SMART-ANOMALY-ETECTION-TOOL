<?php
// index.php - Main dashboard
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Anomaly Detection Tool</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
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
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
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
            text-decoration: none;
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.1);
        }

        .header h1 {
            font-size: 24px;
            font-weight: 600;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .profile-btn {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.2);
            border: 2px solid white;
            border-radius: 50%;
            color: white;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-btn:hover {
            background: white;
            color: #667eea;
        }

        .logout-btn {
            padding: 8px 20px;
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

        .username-badge {
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            border: 1px solid white;
        }

        .main-content {
            padding: 40px;
            display: flex;
            flex-direction: column;
            gap: 40px;
            background: #f8f9fa;
        }

        .charts-section {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .chart-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
            text-align: center;
        }

        .chart-title i {
            color: #667eea;
            margin-right: 8px;
        }

        canvas {
            max-height: 200px;
            width: 100% !important;
        }

        .upload-section {
            display: flex;
            flex-direction: column;
        }

        .upload-area {
            border: 2px dashed #667eea;
            border-radius: 10px;
            padding: 30px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .upload-area:hover {
            background: #e8f0fe;
            border-color: #764ba2;
            transform: translateY(-2px);
        }

        .upload-area i {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 10px;
        }

        .upload-area p {
            font-size: 16px;
            color: #333;
            font-weight: 500;
        }

        .upload-hint {
            font-size: 12px;
            color: #666;
        }

        .upload-status {
            margin-top: 15px;
            padding: 12px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .upload-status.uploading {
            background: #e3f2fd;
            color: #1976d2;
        }

        .upload-status.success {
            background: #e8f5e8;
            color: #2e7d32;
        }

        .upload-status.error {
            background: #ffebee;
            color: #c62828;
        }

        .upload-progress {
            margin-top: 15px;
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transition: width 0.1s linear;
        }

        .analysis-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .section-title {
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
            position: relative;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }

        .section-title i {
            color: #667eea;
            margin-right: 10px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        th {
            padding: 15px;
            font-weight: 600;
        }

        td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #e9ecef;
        }

        tbody tr:hover {
            background: #f8f9fa;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-safe {
            background: #d4edda;
            color: #155724;
        }

        .status-warning {
            background: #fff3cd;
            color: #856404;
        }

        .status-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .risk-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .risk-low {
            background: #d4edda;
            color: #155724;
        }

        .risk-medium {
            background: #fff3cd;
            color: #856404;
        }

        .risk-high {
            background: #f8d7da;
            color: #721c24;
        }

        .risk-critical {
            background: #dc3545;
            color: white;
        }

        .action-btn {
            padding: 5px 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            background: #764ba2;
        }

        .contact-section, .login-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .contact-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 20px;
        }

        .contact-btn {
            padding: 12px 40px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .contact-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102,126,234,0.4);
        }

        .login-box {
            max-width: 400px;
            margin: 0 auto;
        }

        .login-input {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 15px;
            border: 2px solid #e1e1e1;
            border-radius: 10px;
            font-size: 16px;
        }

        .login-input:focus {
            outline: none;
            border-color: #667eea;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 15px;
        }

        .login-footer {
            text-align: center;
            color: #666;
        }

        .login-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 10px;
            transform: translateX(120%);
            transition: transform 0.3s ease;
            z-index: 9999;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.success { border-left: 4px solid #4caf50; }
        .notification.error { border-left: 4px solid #f44336; }
        .notification.warning { border-left: 4px solid #ff9800; }

        .new-row {
            animation: highlight 1.5s ease-out;
        }

        @keyframes highlight {
            0% { background-color: #e3f2fd; }
            100% { background-color: transparent; }
        }

        @media (max-width: 1200px) {
            .charts-section {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .charts-section {
                grid-template-columns: 1fr;
            }
            .header h1 {
                font-size: 18px;
            }
            .contact-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <a class="logo" href="index.php">SD</a>
                <h1>SMART ANOMALY DETECTION TOOL</h1>
            </div>
            <div class="user-info">
                <?php if ($currentUser): ?>
                    <span class="username-badge">
                        <i class="fas fa-user"></i> <?php echo htmlspecialchars($currentUser['username']); ?>
                    </span>
                    <button class="profile-btn" onclick="window.location.href='profile.php'">
                        <i class="fas fa-user-circle"></i>
                    </button>
                    <button class="logout-btn" onclick="logoutUser()">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Charts Section -->
            <div class="charts-section">
                <!-- Per Days Chart -->
                <div class="chart-container">
                    <div class="chart-title">
                        <i class="fas fa-calendar-day"></i> Per Days
                    </div>
                    <canvas id="daysChart"></canvas>
                </div>

                <!-- Per Week Chart -->
                <div class="chart-container">
                    <div class="chart-title">
                        <i class="fas fa-calendar-week"></i> Per Week
                    </div>
                    <canvas id="weekChart"></canvas>
                </div>

                <!-- Upload Section -->
                <div class="chart-container upload-section">
                    <div class="chart-title">
                        <i class="fas fa-cloud-upload-alt"></i> Upload File
                    </div>
                    <div class="upload-area" id="uploadArea" onclick="triggerFileUpload()">
                        <i class="fas fa-file-upload"></i>
                        <p>Click to upload or drag & drop</p>
                        <span class="upload-hint">Any file type supported</span>
                    </div>
                    <input type="file" id="fileInput" accept="*/*" onchange="handleFileUpload(event)" style="display: none;">
                    <div id="uploadStatus" class="upload-status"></div>
                    <div id="uploadProgress" class="upload-progress" style="display: none;">
                        <div class="progress-bar" id="progressBar"></div>
                    </div>
                </div>
            </div>

            <!-- Analysis Table -->
            <div class="analysis-section">
                <h2 class="section-title">
                    <i class="fas fa-history"></i> Analysis History
                </h2>
                <div class="table-container">
                    <table id="analysisTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Filename</th>
                                <th>Result</th>
                                <th>Risk</th>
                                <th>Date</th>
                                <th>Threats</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="analysisTableBody">
                            <?php
                            // Load analysis history from database
                            $stmt = $conn->prepare("SELECT * FROM analysis_history ORDER BY uploaded_at DESC LIMIT 10");
                            $stmt->execute();
                            $result = $stmt->get_result();
                            
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $statusClass = strtolower($row['result']) === 'clean' ? 'safe' : 
                                                  (strtolower($row['result']) === 'suspicious' ? 'warning' : 'danger');
                                    $riskClass = strtolower($row['risk']);
                                    ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars(substr($row['filename'], 0, 30)) . (strlen($row['filename']) > 30 ? '...' : ''); ?></td>
                                        <td><span class="status-badge status-<?php echo $statusClass; ?>"><?php echo $row['result']; ?></span></td>
                                        <td><span class="risk-badge risk-<?php echo $riskClass; ?>"><?php echo $row['risk']; ?></span></td>
                                        <td><?php echo date('Y-m-d', strtotime($row['uploaded_at'])); ?></td>
                                        <td><?php echo $row['threats_found']; ?></td>
                                        <td><button class="action-btn" onclick="viewFileDetails(<?php echo $row['id']; ?>)"><i class="fas fa-eye"></i> View</button></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="7" class="loading-row">No analysis history found</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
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

            <?php if (!$currentUser): ?>
            <!-- Login Section (only show when not logged in) -->
            <div class="login-section">
                <div class="login-box">
                    <h2 class="section-title">Login</h2>
                    <input type="text" class="login-input" placeholder="Username or Email" id="loginUsername">
                    <input type="password" class="login-input" placeholder="Password" id="loginPassword">
                    <button class="login-btn" onclick="handleLoginClick()">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                    <div class="login-footer">
                        <a href="#" onclick="window.location.href='register.php'">Create account</a> | 
                        <a href="register.php">Register</a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // Initialize Charts
        document.addEventListener('DOMContentLoaded', function() {
            loadChartData();
            
            // Drag and drop setup
            const uploadArea = document.getElementById('uploadArea');
            
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                uploadArea.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                uploadArea.addEventListener(eventName, () => {
                    uploadArea.style.background = '#e8f0fe';
                    uploadArea.style.borderColor = '#28a745';
                });
            });

            ['dragleave', 'drop'].forEach(eventName => {
                uploadArea.addEventListener(eventName, () => {
                    uploadArea.style.background = '#f8f9fa';
                    uploadArea.style.borderColor = '#667eea';
                });
            });

            uploadArea.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                const files = dt.files;
                if (files.length > 0) {
                    handleFileUpload({ target: { files: files } });
                }
            });
        });

        // Load chart data from database
        async function loadChartData() {
            try {
                // Per Days Chart
                const daysCtx = document.getElementById('daysChart').getContext('2d');
                new Chart(daysCtx, {
                    type: 'bar',
                    data: {
                        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                        datasets: [{
                            label: 'Detections',
                            data: [12, 35, 28, 15, 8, 45, 22],
                            backgroundColor: ['#dc3545', '#28a745', '#ffc107', '#17a2b8', '#6f42c1', '#fd7e14', '#e83e8c'],
                            borderWidth: 0,
                            borderRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, grid: { color: '#e9ecef' } },
                            x: { grid: { display: false } }
                        }
                    }
                });

                // Per Week Chart
                const weekCtx = document.getElementById('weekChart').getContext('2d');
                new Chart(weekCtx, {
                    type: 'line',
                    data: {
                        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                        datasets: [{
                            label: 'Threats',
                            data: [45, 72, 38, 95],
                            borderColor: '#667eea',
                            backgroundColor: 'rgba(102,126,234,0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 5,
                            pointBackgroundColor: '#667eea'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, grid: { color: '#e9ecef' } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            } catch (error) {
                console.error('Error loading charts:', error);
            }
        }

        // File Upload Handler
        async function handleFileUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            const fileSize = file.size;
            const fileSizeDisplay = formatFileSize(fileSize);

            if (fileSize > 500 * 1024 * 1024) {
                if (!confirm(`Uploading large file (${fileSizeDisplay}). Continue?`)) {
                    return;
                }
            }

            const uploadStatus = document.getElementById('uploadStatus');
            const uploadProgress = document.getElementById('uploadProgress');
            const progressBar = document.getElementById('progressBar');

            uploadStatus.innerHTML = `
                <div class="upload-info">
                    <i class="fas fa-spinner fa-spin"></i>
                    <span><strong>Uploading:</strong> ${file.name} (${fileSizeDisplay})</span>
                </div>
            `;
            uploadStatus.className = 'upload-status uploading';
            uploadProgress.style.display = 'block';

            let progress = 0;
            const interval = setInterval(() => {
                progress += Math.random() * 10;
                if (progress > 90) progress = 90;
                progressBar.style.width = progress + '%';
            }, 200);

            const formData = new FormData();
            formData.append('file', file);

            try {
                const response = await fetch('upload_handler.php', {
                    method: 'POST',
                    body: formData
                });

                clearInterval(interval);
                
                if (!response.ok) {
                    throw new Error('Upload failed');
                }

                const result = await response.json();
                
                if (result.success) {
                    progressBar.style.width = '100%';

                    uploadStatus.innerHTML = `
                        <div class="upload-success">
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>✓ Upload Complete!</strong><br>
                                <small>${file.name} (${fileSizeDisplay})</small>
                            </div>
                        </div>
                    `;
                    uploadStatus.className = 'upload-status success';

                    // Add to table
                    addToAnalysisTable(result);

                    showNotification(`File uploaded successfully!`, 'success');

                    setTimeout(() => {
                        uploadProgress.style.display = 'none';
                        uploadStatus.innerHTML = '';
                    }, 2000);
                } else {
                    throw new Error(result.error || 'Upload failed');
                }
            } catch (error) {
                clearInterval(interval);
                
                uploadStatus.innerHTML = `
                    <div class="upload-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><strong>Upload Failed:</strong> ${error.message}</span>
                    </div>
                `;
                uploadStatus.className = 'upload-status error';
                
                showNotification('Upload failed', 'error');
            }
        }

        // Add to analysis table
        function addToAnalysisTable(fileData) {
            const tableBody = document.querySelector('#analysisTable tbody');
            
            const row = tableBody.insertRow(0);
            row.className = 'new-row';
            
            const statusClass = fileData.result.toLowerCase() === 'clean' ? 'safe' : 
                               fileData.result.toLowerCase() === 'suspicious' ? 'warning' : 'danger';
            
            const riskClass = fileData.risk.toLowerCase();
            
            row.innerHTML = `
                <td>${fileData.id || 'New'}</td>
                <td>${fileData.filename.substring(0, 30)}${fileData.filename.length > 30 ? '...' : ''}</td>
                <td><span class="status-badge status-${statusClass}">${fileData.result}</span></td>
                <td><span class="risk-badge risk-${riskClass}">${fileData.risk}</span></td>
                <td>${new Date().toLocaleDateString('en-CA')}</td>
                <td>${fileData.threats}</td>
                <td><button class="action-btn" onclick="viewFileDetails(${fileData.id})"><i class="fas fa-eye"></i> View</button></td>
            `;
            
            setTimeout(() => {
                row.classList.remove('new-row');
            }, 1500);
        }

        // Format file size
        function formatFileSize(bytes) {
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
            if (bytes < 1073741824) return (bytes / 1048576).toFixed(1) + ' MB';
            return (bytes / 1073741824).toFixed(1) + ' GB';
        }

        // View file details
        async function viewFileDetails(id) {
            try {
                const response = await fetch(`get_analysis.php?id=${id}`);
                const data = await response.json();
                
                if (data.success) {
                    alert(`
📁 File: ${data.filename}
📊 Result: ${data.result}
⚠️ Risk: ${data.risk}
📅 Date: ${data.uploaded_at}
🔍 Threats Found: ${data.threats_found}
📝 Details: ${data.scan_details || 'No additional details'}
                    `);
                }
            } catch (error) {
                showNotification('Error loading file details', 'error');
            }
        }

        // Show notification
        function showNotification(message, type) {
            const oldNote = document.querySelector('.notification');
            if (oldNote) oldNote.remove();
            
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-exclamation-triangle'}"></i>
                <span>${message}</span>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => notification.classList.add('show'), 10);
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => notification.remove(), 300);
            }, 2000);
        }

        // Trigger file upload
        function triggerFileUpload() {
            document.getElementById('fileInput').click();
        }

        // Contact functions
        function contactEmail() {
            window.location.href = 'mailto:support@smartdetection.com';
        }

        function contactTelegram() {
            window.open('https://t.me/smartdetection', '_blank');
        }

        // Handle login click
        async function handleLoginClick() {
            const username = document.getElementById('loginUsername').value;
            const password = document.getElementById('loginPassword').value;
            
            if (!username || !password) {
                showNotification('Please enter username and password', 'warning');
                return;
            }
            
            await loginUser(username, password);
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