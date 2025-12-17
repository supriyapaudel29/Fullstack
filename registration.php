<?php
$name = $email = $password = $confirm_password = "";
$nameErr = $emailErr = $passwordErr = $confirmPasswordErr = "";
$successMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = trim($_POST["name"]);
    }

    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = trim($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
    } else {
        $password = $_POST["password"];
        if (strlen($password) < 6) {
            $passwordErr = "Password must be at least 6 characters long";
        }
    }

    if (empty($_POST["confirm_password"])) {
        $confirmPasswordErr = "Please confirm password";
    } else {
        $confirm_password = $_POST["confirm_password"];
        if ($password !== $confirm_password) {
            $confirmPasswordErr = "Passwords do not match";
        }
    }

    if ($nameErr == "" && $emailErr == "" && $passwordErr == "" && $confirmPasswordErr == "") {

        $file = "users.json";

        if (file_exists($file)) {
            $jsonData = file_get_contents($file);
            $users = json_decode($jsonData, true);
        } else {
            $users = [];
        }

        if (!is_array($users)) {
            $users = [];
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => $hashedPassword
        ];

        $users[] = $newUser;

        if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
            $successMsg = "Registration successful!";
        } else {
            $successMsg = "Error saving user data!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
  
</head>
<body>

<h2>User Registration Form</h2>

<?php if ($successMsg) echo "<div class='success'>$successMsg</div>"; ?>

<form method="post" action="">
    
    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo $name; ?>">
    <span class="error"><?php echo $nameErr; ?></span>
    <br>
    <br>
    <br>

    <label>Email:</label><br>
    <input type="text" name="email" value="<?php echo $email; ?>">
    <span class="error"><?php echo $emailErr; ?></span>
    <br>
    <br>
    <br>


    <label>Password:</label><br>
    <input type="password" name="password">
    <span class="error"><?php echo $passwordErr; ?></span>
    <br>
    <br>
    <br>

    <label>Confirm Password:</label><br>
    <input type="password" name="confirm_password">
    <span class="error"><?php echo $confirmPasswordErr; ?></span>

    <br><br>
    <input type="submit" value="Register">

</form>

</body>
</html>
