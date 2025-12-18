<!DOCTYPE html>
<html>
<head>
    <title>SafariLearn Database Setup</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 { color: #2a6b44; }
        .success { color: #28a745; padding: 10px; background: #d4edda; border-radius: 5px; margin: 10px 0; }
        .error { color: #dc3545; padding: 10px; background: #f8d7da; border-radius: 5px; margin: 10px 0; }
        .info { color: #0c5460; padding: 10px; background: #d1ecf1; border-radius: 5px; margin: 10px 0; }
        button {
            background: #2a6b44;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover { background: #1e4d31; }
        .step { margin: 20px 0; padding: 15px; background: #f8f9fa; border-left: 4px solid #2a6b44; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🦁 SafariLearn Database Setup</h1>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setup'])) {
            $host = 'localhost';
            $dbname = 'webtech_2025A_ousmane_bako';
            $username = 'ousmane.bako';
            $password = $_POST['mysql_password'];
            
            try {
                // Connect to database
                $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                echo '<div class="success">✓ Connected to database successfully!</div>';
                
                // Read and execute the SQL file
                $sqlFile = '../sql/database.sql';
                if (file_exists($sqlFile)) {
                    $sql = file_get_contents($sqlFile);
                    
                    // Remove CREATE DATABASE and USE statements as we're already connected
                    $sql = preg_replace('/CREATE DATABASE.*?;/i', '', $sql);
                    $sql = preg_replace('/USE .*?;/i', '', $sql);
                    
                    // Split into individual statements
                    $statements = array_filter(array_map('trim', explode(';', $sql)));
                    
                    $successCount = 0;
                    foreach ($statements as $statement) {
                        if (!empty($statement)) {
                            try {
                                $conn->exec($statement);
                                $successCount++;
                            } catch (PDOException $e) {
                                // Ignore table already exists errors
                                if (strpos($e->getMessage(), 'already exists') === false) {
                                    echo '<div class="error">Error in statement: ' . substr($statement, 0, 50) . '... - ' . $e->getMessage() . '</div>';
                                }
                            }
                        }
                    }
                    
                    echo '<div class="success">✓ Executed ' . $successCount . ' SQL statements successfully!</div>';
                    
                    // Update db.php with the correct password
                    $dbPhpContent = "<?php\n";
                    $dbPhpContent .= "// Database configuration for school server\n";
                    $dbPhpContent .= "\$host = 'localhost';\n";
                    $dbPhpContent .= "\$dbname = '{$dbname}';\n";
                    $dbPhpContent .= "\$username = '{$username}';\n";
                    $dbPhpContent .= "\$password = '{$password}';\n\n";
                    $dbPhpContent .= "try {\n";
                    $dbPhpContent .= "    \$conn = new PDO(\"mysql:host=\$host;dbname=\$dbname;charset=utf8mb4\", \$username, \$password);\n";
                    $dbPhpContent .= "    \$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);\n";
                    $dbPhpContent .= "    \$conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);\n";
                    $dbPhpContent .= "} catch(PDOException \$e) {\n";
                    $dbPhpContent .= "    die(json_encode([\n";
                    $dbPhpContent .= "        'success' => false,\n";
                    $dbPhpContent .= "        'message' => 'Database connection failed: ' . \$e->getMessage()\n";
                    $dbPhpContent .= "    ]));\n";
                    $dbPhpContent .= "}\n";
                    $dbPhpContent .= "?>";
                    
                    file_put_contents('db.php', $dbPhpContent);
                    
                    echo '<div class="success">✓ Database configuration file updated!</div>';
                    echo '<div class="info"><strong>Setup Complete!</strong><br>Your SafariLearn application is now ready to use.<br><br>';
                    echo '<a href="../html/Index.html" style="color: #2a6b44; font-weight: bold;">→ Go to SafariLearn Application</a></div>';
                    
                } else {
                    echo '<div class="error">✗ SQL file not found!</div>';
                }
                
            } catch (PDOException $e) {
                echo '<div class="error">✗ Connection failed: ' . $e->getMessage() . '</div>';
                echo '<div class="info">Please check your MySQL password and try again.</div>';
            }
        } else {
        ?>
        
        <div class="info">
            <strong>Important:</strong> Before running this setup, make sure you have changed your MySQL password as instructed in the email.
        </div>
        
        <div class="step">
            <strong>Step 1:</strong> Read your MySQL instructions<br>
            <code>cat ~/mysql_instructions.txt</code>
        </div>
        
        <div class="step">
            <strong>Step 2:</strong> Change your MySQL password if you haven't already<br>
            <code>mysql -u ousmane.bako -p</code><br>
            Then run: <code>ALTER USER 'ousmane.bako'@'localhost' IDENTIFIED BY 'your_new_password';</code>
        </div>
        
        <div class="step">
            <strong>Step 3:</strong> Enter your MySQL password below to set up the database
        </div>
        
        <form method="POST">
            <label>
                <strong>MySQL Password:</strong><br>
                <input type="password" name="mysql_password" required style="padding: 10px; width: 100%; margin: 10px 0; font-size: 14px;">
            </label>
            <br>
            <button type="submit" name="setup">Setup Database</button>
        </form>
        
        <?php } ?>
    </div>
</body>
</html>
