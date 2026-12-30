<?php
session_start();

// Kept one folder ABOVE the website, so visitors can't download it
$file = __DIR__ . '/../users.json';
$error = '';

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
        exit('Your session expired. Go back and refresh the page.');
    }
    $action = $_POST['action'] ?? '';
    $name = strtolower(trim($_POST['username'] ?? ''));
    $pass = $_POST['password'] ?? '';

    if ($action === 'logout') {
        unset($_SESSION['user']);
        session_regenerate_id(true);
        header('Location: profile.php');
        exit;
    }

    $handle = fopen($file, 'c+');
    if (!$handle) {
        exit('Could not open the user file. Check folder permissions.');
    }
    flock($handle, LOCK_EX);
    $users = json_decode(stream_get_contents($handle), true) ?: [];
    $ok = false;

    if ($action === 'register') {
        if (!preg_match('/^[a-z0-9_]{3,20}$/', $name)) {
            $error = 'Username must be 3 to 20 letters, numbers or underscores.';
        } elseif (strlen($pass) < 8) {
            $error = 'Password must be at least 8 characters.';
        } elseif (isset($users[$name])) {
            $error = 'That username is taken.';
        } else {
            $users[$name] = password_hash($pass, PASSWORD_DEFAULT);
            rewind($handle);
            ftruncate($handle, 0);
            fwrite($handle, json_encode($users));
            $ok = true;
        }
    } elseif ($action === 'login') {
        if (isset($users[$name]) && password_verify($pass, $users[$name])) {
            $ok = true;
        } else {
            $error = 'Wrong username or password.';
        }
    }
    fclose($handle);

    if ($ok) {
        session_regenerate_id(true);
        $_SESSION['user'] = $name;
        header('Location: profile.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="style.css?v=4">
</head>
<body>
    <div class="main1">
        <?php include "sidebar.php"; ?>
        <div class="container3">
            <div class="setting"><a class="btn" href="settings.php">Settings</a></div>
            <h1>Profile</h1>

            <?php if ($error): ?>
                <p class="error" role="alert"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <?php if (isset($_SESSION['user'])): ?>
                <form class="water" method="post">
                    <p>Logged in as <?php echo htmlspecialchars($_SESSION['user']); ?></p>
                    <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                    <button name="action" value="logout">Log out</button>
                </form>
            <?php else: ?>
                <?php foreach (['login' => 'Log in', 'register' => 'Register'] as $action => $label): ?>
                    <form class="water" method="post">
                        <h2><?php echo $label; ?></h2>
                        <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                        <label>Username <input name="username" required autocomplete="username"></label>
                        <label>Password <input type="password" name="password" required
                            autocomplete="<?php echo $action === 'login' ? 'current-password' : 'new-password'; ?>"></label>
                        <button name="action" value="<?php echo $action; ?>"><?php echo $label; ?></button>
                    </form>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <script src="data.js"></script>
</body>
</html>
