<!DOCTYPE html>
<html>
<head>
    <title>MySQL Password Tester</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input[type="password"] { padding: 10px; width: 100%; margin: 10px 0; font-size: 14px; }
        button { background: #2a6b44; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; }
        .success { color: #28a745; padding: 10px; background: #d4edda; border-radius: 5px; }
        .error { color: #dc3545; padding: 10px; background: #f8d7da; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>MySQL Password Tester</h1>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'];
            
            try {
                $conn = new PDO(
                    "mysql:host=localhost;dbname=webtech_2025A_ousmane_bako;charset=utf8mb4",
                    "ousmane.bako",
                    $password
                );
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                echo '<div class="success">✓ Connection successful! Your MySQL password is: <strong>' . htmlspecialchars($password) . '</strong></div>';
                echo '<p><a href="setup_database.php">→ Continue to Database Setup</a></p>';
                
            } catch (PDOException $e) {
                echo '<div class="error">✗ Connection failed. Please try another password.</div>';
            }
        }
        ?>
        
        <form method="POST">
            <label><strong>Enter your MySQL password:</strong></label>
            <input type="password" name="password" required placeholder="Try: 30132027, Ousmane07, or your custom password">
            <button type="submit">Test Connection</button>
        </form>
        
        <p style="margin-top: 20px; color: #666; font-size: 14px;">
            <strong>Note:</strong> According to your email, your initial MySQL password was <code>30132027</code>.
            If you've already changed it, enter your new password above.
        </p>
    </div>
</body>
</html>
