<?php
if (isset($_POST['name']) && isset($_POST['age'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];

    echo "Name: " . $name . ", Age: " . $age;
} else {
    echo "No data received.";
}
?>