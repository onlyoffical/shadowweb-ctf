<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$username = htmlspecialchars($_SESSION['user']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ShadowCorp</title>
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Header */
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

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-badge {
            padding: 0.5rem 1rem;
            background: rgba(0, 255, 65, 0.1);
            border: 1px solid var(--primary);
            border-radius: 20px;
            font-weight: 600;
        }

        .logout-btn {
            padding: 0.5rem 1.5rem;
            background: transparent;
            border: 1px solid var(--accent);
            color: var(--accent);
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .logout-btn:hover {
            background: var(--accent);
            color: white;
        }

        /* Main Dashboard */
        .dashboard-title {
            font-family: 'Orbitron', sans-serif;
            font-size: 2.5rem;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 4px;
        }

        .subtitle {
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 3rem;
            font-size: 1.1rem;
        }

        /* Quick Actions Grid */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .action-card {
            background: rgba(10, 14, 39, 0.8);
            border: 2px solid var(--primary);
            border-radius: 15px;
            padding: 2rem;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 255, 65, 0.1), transparent);
            transition: left 0.5s;
        }

        .action-card:hover::before {
            left: 100%;
        }

        .action-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 40px rgba(0, 255, 65, 0.3);
        }

        .action-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .action-card h3 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--primary);
        }

        .action-card p {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .action-btn {
            display: inline-block;
            padding: 0.7rem 1.5rem;
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
            transition: all 0.3s;
            font-size: 0.9rem;
            position: relative;
            overflow: hidden;
        }

        .action-btn::before {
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

        .action-btn:hover::before {
            left: 0;
        }

        .action-btn:hover {
            color: var(--darker);
        }

        /* System Status */
        .system-status {
            background: rgba(10, 14, 39, 0.8);
            border: 1px solid var(--secondary);
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .system-status h3 {
            font-family: 'Orbitron', sans-serif;
            color: var(--secondary);
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }

        .status-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .status-item {
            display: flex;
            justify-content: space-between;
            padding: 1rem;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 5px;
        }

        .status-label {
            color: rgba(255, 255, 255, 0.7);
        }

        .status-value {
            color: var(--primary);
            font-weight: 600;
        }

        .status-online {
            color: var(--primary);
        }

        .hint-box {
            background: rgba(10, 255, 239, 0.1);
            border: 1px dashed var(--secondary);
            border-radius: 10px;
            padding: 1.5rem;
            margin-top: 2rem;
            text-align: center;
        }

        .hint-box p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 1rem;
            }

            .dashboard-title {
                font-size: 2rem;
            }

            .quick-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- admin panel might exist at /admin.php -->
    <div class="container">
        <div class="header">
            <div class="logo">SHADOWCORP</div>
            <div class="user-info">
                <span class="user-badge">👤 <?php echo $username; ?></span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>

        <h1 class="dashboard-title">User Dashboard</h1>
        <p class="subtitle">Welcome back, <?php echo $username; ?>. Access your tools below.</p>

        <div class="quick-actions">
            <div class="action-card">
                <div class="action-icon">🔍</div>
                <h3>Employee Search</h3>
                <p>Search for colleagues and view contact information across the organization.</p>
                <a href="search.php" class="action-btn">Search Now</a>
            </div>

            <div class="action-card">
                <div class="action-icon">📤</div>
                <h3>File Upload</h3>
                <p>Upload documents, reports, and resources to the company server.</p>
                <a href="upload.php" class="action-btn">Upload Files</a>
            </div>

            <div class="action-card">
                <div class="action-icon">📊</div>
                <h3>Reports</h3>
                <p>View and generate company reports and analytics dashboards.</p>
                <a href="#" class="action-btn" onclick="alert('Coming Soon!'); return false;">View Reports</a>
            </div>
        </div>

        <div class="system-status">
            <h3>📡 System Status</h3>
            <div class="status-grid">
                <div class="status-item">
                    <span class="status-label">Database</span>
                    <span class="status-value status-online">● ONLINE</span>
                </div>
                <div class="status-item">
                    <span class="status-label">API Services</span>
                    <span class="status-value status-online">● ONLINE</span>
                </div>
                <div class="status-item">
                    <span class="status-label">File System</span>
                    <span class="status-value status-online">● ONLINE</span>
                </div>
                <div class="status-item">
                    <span class="status-label">Security Level</span>
                    <span class="status-value">HIGH</span>
                </div>
            </div>
        </div>

        <div class="hint-box">
            <p>💡 <strong>Hint:</strong> Some administrative features may be accessible through direct navigation...</p>
        </div>
    </div>
</body>
</html>
