<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';

    if ($username !== '' && isset($_POST['remember'])) {
        setcookie('username', $username, time() + 3600, '/');
    } else {
        setcookie('username', '', time() - 3600, '/');
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$title = 'Task 2 - Cookie';
require_once('./inc/header.php');
?>

<form method="post">
    <label>Username</label><br>
    <input name="username" value="<?php echo $_COOKIE['username'] ?? ''; ?>"><br><br>

    <label>
        <input type="checkbox" name="remember" <?php echo isset($_COOKIE['username']) ? 'checked' : ''; ?>>
        Remember me
    </label><br><br>

    <button type="submit">Send</button>
</form>

<?php
require_once('./inc/footer.php');
?>