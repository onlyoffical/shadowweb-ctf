<?php
session_start();


if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}


$userRole = isset($_COOKIE['role']) ? $_COOKIE['role'] : 'user';

if ($userRole !== 'admin') {
    die('<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Access Denied</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #050813 0%, #0a0e27 100%);
            color: #ff006e;
            font-family: "Orbitron", monospace;
            padding: 50px;
            text-align: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        h1 { font-size: 3rem; margin-bottom: 1rem; }
        p { font-size: 1.2rem; margin: 1rem 0; }
        .hint { opacity: 0.5; font-size: 0.9rem; margin-top: 2rem; }
        a { color: #00ff41; text-decoration: none; }
    </style>
</head>
<body>
    <h1>⚠️ ACCESS DENIED</h1>
    <p>Administrator privileges required.</p>
    <p class="hint">Hint: Check your cookies... role parameter might help</p>
    <p><a href="dashboard.php">← Back to Dashboard</a></p>
</body>
</html>');
}

$username = htmlspecialchars($_SESSION['user']);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - ShadowCorp</title>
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
            --gold: #ffd700;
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
                linear-gradient(rgba(255, 215, 0, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 215, 0, 0.03) 1px, transparent 1px);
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

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            background: rgba(10, 14, 39, 0.8);
            border: 2px solid var(--gold);
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.2);
        }

        .logo {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.8rem;
            font-weight: 900;
            background: linear-gradient(45deg, var(--gold), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .back-btn {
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

        .back-btn:hover {
            background: var(--primary);
            color: var(--darker);
        }

        .admin-panel {
            background: rgba(10, 14, 39, 0.9);
            border: 2px solid var(--gold);
            border-radius: 15px;
            padding: 3rem;
            box-shadow: 0 0 50px rgba(255, 215, 0, 0.3);
            text-align: center;
        }

        .admin-icon {
            font-size: 5rem;
            margin-bottom: 1rem;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 5px;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
        }

        .subtitle {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 3rem;
            font-size: 1.2rem;
        }

        .flag-container {
            background: rgba(255, 215, 0, 0.1);
            border: 2px solid var(--gold);
            border-radius: 10px;
            padding: 2rem;
            margin: 2rem 0;
            position: relative;
            overflow: hidden;
        }

        .flag-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent,
                rgba(255, 215, 0, 0.1),
                transparent
            );
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        .flag-label {
            color: var(--gold);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .flag-value {
            font-family: 'Orbitron', monospace;
            font-size: 2rem;
            color: var(--primary);
            background: rgba(0, 0, 0, 0.5);
            padding: 1rem;
            border-radius: 5px;
            letter-spacing: 2px;
            word-break: break-all;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .warning-box {
            background: rgba(255, 0, 110, 0.1);
            border: 1px solid var(--accent);
            border-radius: 10px;
            padding: 1.5rem;
            margin-top: 2rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .warning-box h3 {
            color: var(--accent);
            margin-bottom: 0.5rem;
        }

        .admin-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 3rem;
        }

        .feature-card {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 10px;
            padding: 1.5rem;
            text-align: left;
            transition: all 0.3s;
        }

        .feature-card:hover {
            border-color: var(--gold);
            box-shadow: 0 5px 20px rgba(255, 215, 0, 0.2);
        }

        .feature-card h3 {
            color: var(--gold);
            margin-bottom: 0.5rem;
            font-family: 'Orbitron', sans-serif;
        }

        .feature-card p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.95rem;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }

            .flag-value {
                font-size: 1.2rem;
            }

            .admin-panel {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">⚠️ ADMIN PANEL</div>
            <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
        </div>

        <div class="admin-panel">
            <div class="admin-icon">👑</div>
            <h1>Administrator Access</h1>
            <p class="subtitle">Welcome, <?php echo $username; ?>. You have full system access.</p>

            <div class="flag-container">
                <div class="flag-label">🏁 Access Flag</div>
                <div class="flag-value">flag{layer3_admin_access}</div>
            </div>

            <div class="warning-box">
                <h3>⚠️ Security Notice</h3>
                <p>This panel is accessible without proper role validation. In production systems, implement role-based access control (RBAC) to prevent unauthorized access to administrative features.</p>
            </div>

            <div class="admin-features">
                <div class="feature-card">
                    <h3>🔐 User Management</h3>
                    <p>Create, modify, and delete user accounts</p>
                </div>
                <div class="feature-card">
                    <h3>📊 System Analytics</h3>
                    <p>View detailed system metrics and logs</p>
                </div>
                <div class="feature-card">
                    <h3>⚙️ Configuration</h3>
                    <p>Modify system settings and parameters</p>
                </div>
                <div class="feature-card">
                    <h3>🗄️ Database Access</h3>
                    <p>Direct database query and management</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
