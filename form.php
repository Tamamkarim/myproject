<?php
include "db.php";

$message = "";

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

    if (mysqli_query($conn, $sql)) {
        $message = "تم حفظ البيانات بنجاح";
    } else {
        $message = "خطأ: " . mysqli_error($conn);
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Save User</title>
</head>
<body>

<h2>Create User</h2>

<?php
if ($message != "") {
    echo $message . "<br><br>";
}
?>

<form method="post">
    <input type="text" name="username" placeholder="Enter username"><br><br>
    <input type="password" name="password" placeholder="Enter password"><br><br>
    <input type="submit" value="Save">
</form>

</body>
</html>