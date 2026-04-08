<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';

    if ($username !== '' && isset($_POST['remember'])) {
        $_SESSION['username'] = $username;
    } else {
        unset($_SESSION['username']);
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$title = 'Task 3 - Session';
require_once('./inc/header.php');
?>

<form method="post">
    <label>Username</label><br>
    <input name="username" value="<?php echo $_SESSION['username'] ?? ''; ?>"><br><br>

    <label>
        <input type="checkbox" name="remember" <?php echo isset($_SESSION['username']) ? 'checked' : ''; ?>>
        Remember me
    </label><br><br>

    <button type="submit">Send</button>
</form>

<?php
require_once('./inc/footer.php');
?>