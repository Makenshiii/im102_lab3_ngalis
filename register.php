<?php
require_once "config.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // Empty Fields
    if (
        empty($username) ||
        empty($email) ||
        empty($password) ||
        empty($confirm)
    ) {

        $error = "All fields are required.";

    }

    // Username Length
    elseif(strlen($username) < 4){

        $error = "Username must be at least 4 characters.";

    }

    // Email Validation
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){

        $error = "Invalid email address.";

    }

    // Password Length
    elseif(strlen($password) < 6){

        $error = "Password must be at least 6 characters.";

    }

    // Password Match
    elseif($password != $confirm){

        $error = "Passwords do not match.";

    }

    else{

        // Check Existing Username or Email
        $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
        $stmt->bind_param("ss",$username,$email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows>0){

            $error = "Username or Email already exists.";

        }else{

            $hash = password_hash($password,PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users(username,email,password_hash) VALUES(?,?,?)");
            $stmt->bind_param("sss",$username,$email,$hash);
            $stmt->execute();

            $success = "Registration Successful.";

        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Register</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<h2>User Registration</h2>

<?php

if($error!="")
echo "<p style='color:red;'>$error</p>";

if($success!="")
echo "<p style='color:green;'>$success</p>";

?>

<form method="POST">

<label>Username</label><br>
<input type="text" name="username"><br><br>

<label>Email</label><br>
<input type="email" name="email"><br><br>

<label>Password</label><br>
<input type="password" name="password"><br><br>

<label>Confirm Password</label><br>
<input type="password" name="confirm_password"><br><br>

<button type="submit">Register</button>

<a href="index.php">Back</a>

</form>

</body>
</html>