<?php
session_start();

$uploaded = false;
$filename = '';
$error = '';

if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $name = basename($_FILES['file']['name']);
    $tmpPath = $_FILES['file']['tmp_name'];
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));


    $allowed = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($ext, $allowed)) {
        $error = "Only image files allowed! (jpg, jpeg, png, gif)";
    } else {

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $tmpPath);
        finfo_close($finfo);

        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif'];

        if (!in_array($mimeType, $allowedMimes)) {
            $error = "File content doesn't match image type! Magic bytes validation failed.";
        } else {

            $fileContent = file_get_contents($tmpPath, false, null, 0, 1024);

            if (preg_match('/<\?php|<\?=|<script/i', $fileContent)) {
                $error = "Suspicious content detected in file!";
            } else {
                $uploadPath = "uploads/" . $name;

                if (move_uploaded_file($tmpPath, $uploadPath)) {
                    $uploaded = true;
                    $filename = $name;
                } else {
                    $error = "Failed to upload file.";
                }
            }
        }
    }
}





?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload - ShadowCorp</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #00ff41;
            --secondary: #0affef;
            --dark: #0a0e27;
            --darker: #050813;
            --accent: #ff006e;
        }

        body {
            font-family: 'Rajdhani', sans-serif;
            background: linear-gradient(135deg, var(--darker) 0%, var(--dark) 100%);
            color: var(--primary);
            min-height: 100vh;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(0, 255, 65, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 65, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 20s linear infinite;
            z-index: 0;
        }

        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .container {
            position: relative;
            z-index: 1;
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            background: rgba(10, 14, 39, 0.8);
            border: 1px solid var(--primary);
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .logo {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.8rem;
            font-weight: 900;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            gap: 1rem;
        }

        .nav-btn {
            padding: 0.5rem 1.5rem;
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .nav-btn:hover {
            background: var(--primary);
            color: var(--darker);
        }

        .upload-section {
            background: rgba(10, 14, 39, 0.9);
            border: 2px solid var(--primary);
            border-radius: 15px;
            padding: 3rem;
            box-shadow: 0 0 50px rgba(0, 255, 65, 0.2);
        }

        h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 4px;
            text-align: center;
        }

        .subtitle {
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 3rem;
            font-size: 1.1rem;
            text-align: center;
        }

        .upload-area {
            border: 3px dashed rgba(0, 255, 65, 0.3);
            border-radius: 15px;
            padding: 3rem;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            background: rgba(0, 0, 0, 0.3);
            margin-bottom: 2rem;
        }

        .upload-area:hover {
            border-color: var(--primary);
            background: rgba(0, 255, 65, 0.05);
        }

        .upload-area.dragover {
            border-color: var(--secondary);
            background: rgba(10, 255, 239, 0.1);
            transform: scale(1.02);
        }

        .upload-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .upload-text {
            font-size: 1.3rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .upload-subtext {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.95rem;
        }

        input[type="file"] {
            display: none;
        }

        .btn-upload {
            display: inline-block;
            padding: 1rem 2.5rem;
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            font-size: 1.1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Orbitron', sans-serif;
            border-radius: 10px;
            position: relative;
            overflow: hidden;
            margin-top: 1rem;
        }

        .btn-upload::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--primary);
            transition: left 0.3s;
            z-index: -1;
        }

        .btn-upload:hover::before {
            left: 0;
        }

        .btn-upload:hover {
            color: var(--darker);
        }

        .btn-upload:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .file-selected {
            background: rgba(0, 255, 65, 0.1);
            border: 1px solid var(--primary);
            border-radius: 10px;
            padding: 1rem;
            margin-top: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .file-icon {
            font-size: 2rem;
        }

        .file-info {
            flex: 1;
            text-align: left;
        }

        .file-name {
            color: var(--primary);
            font-weight: 600;
            font-size: 1.1rem;
        }

        .file-size {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.9rem;
        }

        .alert {
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            text-align: center;
            font-weight: 600;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: rgba(0, 255, 65, 0.2);
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .alert-error {
            background: rgba(255, 0, 110, 0.2);
            border: 2px solid var(--accent);
            color: #ff6b9d;
        }

        .alert h3 {
            font-family: 'Orbitron', sans-serif;
            margin-bottom: 0.5rem;
            font-size: 1.5rem;
        }

        .alert p {
            margin-bottom: 0.5rem;
        }

        .alert code {
            background: rgba(0, 0, 0, 0.5);
            padding: 0.3rem 0.6rem;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            display: inline-block;
            margin-top: 0.5rem;
        }

        .warning-box {
            background: rgba(255, 0, 110, 0.1);
            border: 1px solid var(--accent);
            border-radius: 10px;
            padding: 1.5rem;
            margin-top: 2rem;
        }

        .warning-box h3 {
            color: var(--accent);
            margin-bottom: 0.5rem;
            font-family: 'Orbitron', sans-serif;
        }

        .warning-box p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .hint-box {
            background: rgba(10, 255, 239, 0.1);
            border: 1px dashed var(--secondary);
            border-radius: 10px;
            padding: 1.5rem;
            margin-top: 1rem;
        }

        .hint-box h3 {
            color: var(--secondary);
            margin-bottom: 0.5rem;
            font-family: 'Orbitron', sans-serif;
        }

        .hint-box p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .hint-box code {
            background: rgba(0, 0, 0, 0.5);
            padding: 0.2rem 0.5rem;
            border-radius: 3px;
            color: var(--primary);
            font-family: 'Courier New', monospace;
        }

        @media (max-width: 768px) {
            .nav-links {
                flex-direction: column;
            }

            .header {
                flex-direction: column;
                gap: 1rem;
            }

            h1 {
                font-size: 2rem;
            }

            .upload-section {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">📤 UPLOAD</div>
            <div class="nav-links">
                <a href="index.php" class="nav-btn">Home</a>
                <?php if (isset($_SESSION['user'])): ?>
                    <a href="dashboard.php" class="nav-btn">Dashboard</a>
                <?php else: ?>
                    <a href="login.php" class="nav-btn">Login</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="upload-section">
            <h1>File Upload</h1>
            <p class="subtitle">Upload documents and resources to the server</p>

            <?php if ($uploaded): ?>
                <div class="alert alert-success">
                    <h3>✓ Upload Successful!</h3>
                    <p>Your file has been uploaded successfully.</p>
                    <p><strong>Filename:</strong> <?php echo htmlspecialchars($filename); ?></p>
                    <p><strong>Access URL:</strong> <code>/uploads/<?php echo htmlspecialchars($filename); ?></code></p>
                    <?php if (pathinfo($filename, PATHINFO_EXTENSION) === 'php'): ?>
                        <p style="margin-top: 1rem;">🏁 <strong>FLAG:</strong> flag{shadowcorp_fully_compromised}</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <h3>⚠️ Upload Failed</h3>
                    <p><?php echo htmlspecialchars($error); ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" id="uploadForm">
                <div class="upload-area" id="uploadArea">
                    <div class="upload-icon">📁</div>
                    <div class="upload-text">Click to browse or drag and drop</div>
                    <div class="upload-subtext">All file types accepted</div>
                    <input type="file" name="file" id="fileInput" required>
                </div>

                <div id="fileSelected" style="display: none;" class="file-selected">
                    <div class="file-icon">📄</div>
                    <div class="file-info">
                        <div class="file-name" id="fileName"></div>
                        <div class="file-size" id="fileSize"></div>
                    </div>
                </div>

                <div style="text-align: center;">
                    <button type="submit" class="btn-upload" id="submitBtn" disabled>
                        Upload File
                    </button>
                </div>
            </form>

            <div class="hint-box">
                <h3>💡 Security Tip</h3>
                <p>This upload system accepts all file types without validation. In production, always validate file types, scan for malware, and restrict executable files. Try uploading a PHP web shell: <code>&lt;?php system($_GET['cmd']); ?&gt;</code></p>
            </div>

            <div class="warning-box">
                <h3>⚠️ Vulnerability Alert</h3>
                <p>This upload functionality is intentionally vulnerable for training purposes. Real-world systems should implement:</p>
                <ul style="margin-top: 0.5rem; margin-left: 1.5rem; line-height: 1.8;">
                    <li>File type validation (whitelist allowed extensions)</li>
                    <li>File size limits</li>
                    <li>Malware scanning</li>
                    <li>Rename uploaded files</li>
                    <li>Store files outside web root</li>
                    <li>Disable script execution in upload directories</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        const fileInput = document.getElementById('fileInput');
        const uploadArea = document.getElementById('uploadArea');
        const fileSelected = document.getElementById('fileSelected');
        const fileName = document.getElementById('fileName');
        const fileSize = document.getElementById('fileSize');
        const submitBtn = document.getElementById('submitBtn');

        uploadArea.addEventListener('click', () => fileInput.click());

        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                const file = this.files[0];
                fileName.textContent = file.name;
                fileSize.textContent = formatBytes(file.size);
                fileSelected.style.display = 'flex';
                submitBtn.disabled = false;
            }
        });

        // Drag and drop
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            
            if (e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files;
                const file = e.dataTransfer.files[0];
                fileName.textContent = file.name;
                fileSize.textContent = formatBytes(file.size);
                fileSelected.style.display = 'flex';
                submitBtn.disabled = false;
            }
        });

        function formatBytes(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }
    </script>
</body>
</html>
