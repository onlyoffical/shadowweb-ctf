<?php
session_start();
require_once 'config.php';
require_once 'db.php';

$results = [];
$query_executed = false;

if (isset($_GET['q'])) {
    $q = $_GET['q'];
    $query_executed = true;

    // Basic WAF (bypassable)
    $blocked_keywords = ['union', 'from', '--', '#', ';'];
    $blocked = false;

    foreach ($blocked_keywords as $keyword) {
        if (stripos($q, $keyword) !== false) {
            $blocked = true;
            break;
        }
    }

    $decoded = urldecode($q);
    foreach ($blocked_keywords as $keyword) {
        if (stripos($decoded, $keyword) !== false) {
            $blocked = true;
            break;
        }
    }

    if ($blocked) {
        $results[] = [
            'name' => '🚫 WAF Blocked',
            'email' => 'SQL injection attempt detected! Try being more creative...'
        ];
    } else {
        // Vulnerable SQL query
        $query = "SELECT name,email FROM employees WHERE name LIKE '%$q%'";
        $result = mysqli_query($conn, $query);

        // MEDIUM: Show count but NOT actual data
        if ($result && mysqli_num_rows($result) > 0) {
            $count = mysqli_num_rows($result);
            $results[] = [
                'name' => '✓ Search Complete',
                'email' => "$count result(s) found. Use SQL injection to extract data!"
            ];
        } else {
            $results[] = [
                'name' => '✗ No Results',
                'email' => 'No employees found matching your search.'
            ];
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Search - ShadowCorp</title>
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

        .search-section {
            background: rgba(10, 14, 39, 0.9);
            border: 2px solid var(--primary);
            border-radius: 15px;
            padding: 3rem;
            box-shadow: 0 0 50px rgba(0, 255, 65, 0.2);
            margin-bottom: 2rem;
        }

        h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 4px;
        }

        .subtitle {
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }

        .search-form {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .search-input {
            flex: 1;
            padding: 1rem 1.5rem;
            background: rgba(0, 0, 0, 0.5);
            border: 2px solid rgba(0, 255, 65, 0.3);
            border-radius: 10px;
            color: var(--primary);
            font-size: 1.1rem;
            font-family: 'Rajdhani', sans-serif;
            transition: all 0.3s;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 20px rgba(0, 255, 65, 0.3);
            background: rgba(0, 0, 0, 0.7);
        }

        .search-btn {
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
        }

        .search-btn::before {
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

        .search-btn:hover::before {
            left: 0;
        }

        .search-btn:hover {
            color: var(--darker);
        }

        .hint-box {
            background: rgba(10, 255, 239, 0.1);
            border: 1px dashed var(--secondary);
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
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

        .results-section {
            background: rgba(10, 14, 39, 0.9);
            border: 2px solid var(--secondary);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 0 30px rgba(10, 255, 239, 0.2);
        }

        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(10, 255, 239, 0.3);
        }

        .results-header h2 {
            font-family: 'Orbitron', sans-serif;
            color: var(--secondary);
            font-size: 1.8rem;
        }

        .results-count {
            background: rgba(10, 255, 239, 0.2);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            color: var(--secondary);
            font-weight: 600;
        }

        .results-grid {
            display: grid;
            gap: 1rem;
        }

        .result-card {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(0, 255, 65, 0.2);
            border-radius: 10px;
            padding: 1.5rem;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .result-card:hover {
            border-color: var(--primary);
            box-shadow: 0 5px 20px rgba(0, 255, 65, 0.2);
            transform: translateX(10px);
        }

        .result-icon {
            font-size: 2.5rem;
        }

        .result-info {
            flex: 1;
        }

        .result-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .result-email {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1rem;
        }

        .no-results {
            text-align: center;
            padding: 3rem;
            color: rgba(255, 255, 255, 0.5);
        }

        .no-results-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .flag-found {
            background: rgba(255, 215, 0, 0.1) !important;
            border: 2px solid #ffd700 !important;
            animation: flagPulse 2s ease-in-out infinite;
        }

        @keyframes flagPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }

        .flag-badge {
            background: #ffd700;
            color: var(--darker);
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        @media (max-width: 768px) {
            .search-form {
                flex-direction: column;
            }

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
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🔍 SEARCH</div>
            <div class="nav-links">
                <a href="index.php" class="nav-btn">Home</a>
                <?php if (isset($_SESSION['user'])): ?>
                    <a href="dashboard.php" class="nav-btn">Dashboard</a>
                <?php else: ?>
                    <a href="login.php" class="nav-btn">Login</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="search-section">
            <h1>Employee Directory</h1>
            <p class="subtitle">Search for employees by name</p>

            <form method="GET" class="search-form">
                <input 
                    type="text" 
                    name="q" 
                    class="search-input" 
                    placeholder="Enter employee name..." 
                    value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
                    required
                >
                <button type="submit" class="search-btn">🔍 Search</button>
            </form>

            <div class="hint-box">
                <h3>💡 Pro Tip</h3>
                <p>Try searching for "Ali" or "Sara". Advanced users might want to explore SQL query patterns like <code>%' UNION SELECT ...</code></p>
            </div>
        </div>

        <?php if ($query_executed): ?>
            <div class="results-section">
                <div class="results-header">
                    <h2>Search Results</h2>
                    <span class="results-count"><?php echo count($results); ?> found</span>
                </div>

                <?php if (count($results) > 0): ?>
                    <div class="results-grid">
                        <?php foreach ($results as $row): ?>
                            <?php 
                            $isFlag = stripos($row['name'], 'flag') !== false || stripos($row['email'], 'flag') !== false;
                            ?>
                            <div class="result-card <?php echo $isFlag ? 'flag-found' : ''; ?>">
                                <div class="result-icon">
                                    <?php echo $isFlag ? '🏁' : '👤'; ?>
                                </div>
                                <div class="result-info">
                                    <div class="result-name">
                                        <?php echo htmlspecialchars($row['name']); ?>
                                        <?php if ($isFlag): ?>
                                            <span class="flag-badge">FLAG CAPTURED!</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="result-email">
                                        📧 <?php echo htmlspecialchars($row['email']); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-results">
                        <div class="no-results-icon">🔍</div>
                        <p>No employees found matching your search.</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
