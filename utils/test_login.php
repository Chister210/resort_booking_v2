<?php
// Test login form
session_start();
require_once 'config.php';

$errors = [];
$debug_info = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $debug_info[] = "Attempting login with email: $email";

    // Check user credentials
    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        $debug_info[] = "User found: " . $user['name'] . " (ID: " . $user['id'] . ")";
        $debug_info[] = "Stored password hash: " . $user['password'];

        if (password_verify($password, $user['password'])) {
            $debug_info[] = "Password verification: SUCCESS";

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            $debug_info[] = "Session variables set";
            $debug_info[] = "Redirecting to index.php";

            header("Location: index.php");
            exit();
        } else {
            $debug_info[] = "Password verification: FAILED";
            $errors[] = 'Invalid email or password.';
        }
    } else {
        $debug_info[] = "User not found with email: $email";
        $errors[] = 'Invalid email or password.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Login</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .error { color: red; background: #fee; padding: 10px; border: 1px solid red; margin: 10px 0; }
        .debug { background: #f0f0f0; padding: 10px; border: 1px solid #ccc; margin: 10px 0; }
        .success { color: green; }
        form { max-width: 400px; margin: 20px 0; }
        input { display: block; width: 100%; padding: 8px; margin: 5px 0; }
        button { background: blue; color: white; padding: 10px; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Test Login Form</h1>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (!empty($debug_info)): ?>
        <div class="debug">
            <h3>Debug Information:</h3>
            <ul>
                <?php foreach ($debug_info as $info): ?>
                    <li><?php echo $info; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : 'admin@resort.com'; ?>" required>

        <label>Password:</label>
        <input type="password" name="password" value="<?php echo isset($_POST['password']) ? $_POST['password'] : 'admin123'; ?>" required>

        <button type="submit">Test Login</button>
    </form>

    <p><a href="simple_test.php">Run Database Tests</a></p>
    <p><a href="comprehensive_debug.php">Run Comprehensive Debug</a></p>
    <p><a href="login.php">Back to Regular Login</a></p>
</body>
</html>