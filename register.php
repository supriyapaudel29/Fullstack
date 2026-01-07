<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $name = $_POST['full_name'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO students (student_id, full_name, password_hash)
            VALUES (:sid, :name, :pass)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':sid' => $student_id,
        ':name' => $name,
        ':pass' => $password
    ]);

    header("Location: login.php");
    exit;
}
?>

<form method="POST">
    <h2>Register</h2>
    Student ID: <input type="text" name="student_id" required><br><br>
    Full Name: <input type="text" name="full_name" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Register</button>
</form>
