<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShadowCorp - Secure Systems</title>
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
            overflow-x: hidden;
            position: relative;
        }

        /* Animated Background Grid */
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

        /* Glitch Effect */
        .glitch {
            position: relative;
            animation: glitch 3s infinite;
        }

        @keyframes glitch {
            0%, 90%, 100% { transform: translate(0); }
            92% { transform: translate(-2px, 2px); }
            94% { transform: translate(2px, -2px); }
            96% { transform: translate(-2px, -2px); }
            98% { transform: translate(2px, 2px); }
        }

        .container {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Header */
        header {
            text-align: center;
            padding: 3rem 0;
            position: relative;
        }

        .logo {
            font-family: 'Orbitron', sans-serif;
            font-size: 4rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 8px;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 30px rgba(0, 255, 65, 0.5);
            margin-bottom: 1rem;
            animation: glow 2s ease-in-out infinite;
        }

        @keyframes glow {
            0%, 100% { filter: drop-shadow(0 0 10px var(--primary)); }
            50% { filter: drop-shadow(0 0 25px var(--primary)); }
        }

        .tagline {
            font-size: 1.2rem;
            color: var(--secondary);
            letter-spacing: 3px;
            opacity: 0.8;
        }

        /* Main Content */
        .main-content {
            background: rgba(10, 14, 39, 0.8);
            border: 2px solid var(--primary);
            border-radius: 15px;
            padding: 3rem;
            margin: 3rem 0;
            box-shadow: 0 0 50px rgba(0, 255, 65, 0.2);
            position: relative;
            overflow: hidden;
        }

        .main-content::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent));
            border-radius: 15px;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .main-content:hover::before {
            opacity: 0.2;
        }

        h2 {
            font-family: 'Orbitron', sans-serif;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            color: var(--secondary);
            text-transform: uppercase;
            letter-spacing: 4px;
        }

        .warning-box {
            background: rgba(255, 0, 110, 0.1);
            border-left: 4px solid var(--accent);
            padding: 1.5rem;
            margin: 2rem 0;
            border-radius: 5px;
        }

        .warning-box p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #ffffff;
        }

        /* Access Panel */
        .access-panel {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .access-card {
            background: rgba(0, 255, 65, 0.05);
            border: 1px solid var(--primary);
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .access-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 255, 65, 0.2), transparent);
            transition: left 0.5s;
        }

        .access-card:hover::before {
            left: 100%;
        }

        .access-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 40px rgba(0, 255, 65, 0.3);
            border-color: var(--secondary);
        }

        .access-card h3 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--primary);
        }

        .access-card p {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 1.5rem;
            font-size: 1rem;
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 2rem;
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            font-family: 'Orbitron', sans-serif;
        }

        .btn::before {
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

        .btn:hover::before {
            left: 0;
        }

        .btn:hover {
            color: var(--darker);
            box-shadow: 0 0 20px var(--primary);
        }

        /* Terminal Effect */
        .terminal {
            background: #000;
            border: 1px solid var(--primary);
            border-radius: 5px;
            padding: 1.5rem;
            margin: 2rem 0;
            font-family: 'Courier New', monospace;
            color: var(--primary);
        }

        .terminal-line {
            margin: 0.5rem 0;
        }

        .terminal-line::before {
            content: '> ';
            color: var(--secondary);
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 2rem;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .logo {
                font-size: 2.5rem;
                letter-spacing: 4px;
            }

            .main-content {
                padding: 2rem;
            }

            .access-panel {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
      <div class="container">
        <header>
            <h1 class="logo glitch">ShadowCorp</h1>
            <p class="tagline">// Secure Systems Division //</p>
        </header>

        <div class="main-content">
            <h2>⚠️ Restricted Access Zone</h2>
            
            <div class="warning-box">
                <p>🔒 <strong>AUTHORIZED PERSONNEL ONLY</strong></p>
                <p>This system contains confidential corporate data. Unauthorized access attempts are logged and will be prosecuted.</p>
            </div>

            <div class="terminal">
                <div class="terminal-line">System Status: ACTIVE</div>
                <div class="terminal-line">Security Level: MAXIMUM</div>
                <div class="terminal-line">Firewall: ENABLED</div>
                <div class="terminal-line">Intrusion Detection: ONLINE</div>
            </div>

            <div class="access-panel">
                <div class="access-card">
                    <h3>🔐 Employee Login</h3>
                    <p>Access your dashboard and company resources</p>
                    <a href="login.php" class="btn">Enter System</a>
                </div>

                <div class="access-card">
                    <h3>🔍 Employee Search</h3>
                    <p>Find colleagues and contact information</p>
                    <a href="search.php" class="btn">Search Database</a>
                </div>

                <div class="access-card">
                    <h3>📤 File Upload</h3>
                    <p>Upload documents and resources</p>
                    <a href="upload.php" class="btn">Upload Files</a>
                </div>
            </div>
        </div>

        <footer>
            <p>© 2026 ShadowCorp Industries | All Rights Reserved</p>
            <p style="margin-top: 0.5rem; opacity: 0.3;">System ID: SC-7EA5E9BB-2026</p>
        </footer>
    </div>
<script>
        // System Configuration - Internal Use Only
        var systemConfig = {
            version: "2.5.1",
            apiEndpoint: "/api/v1/auth",
            debugToken: "ZmxhZ3tsYXllcjFfc291cmNlX2xlYWt9",
            timestamp: 1704844800
        };
    </script>
</body>
</html>
