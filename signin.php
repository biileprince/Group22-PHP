<?php
session_start();
include('db_connect.php');

$errors = array('email' => '', 'password' => '');
$userData = array('email' => '', 'password' => '');

if (isset($_POST['submit'])) {
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);

    $userData['email'] = $email;
    $userData['password'] = $password;

    // Validation
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email is not valid';
    }

    if (empty($password)) {
        $errors['password'] = 'Password is required';
    }

    if (!array_filter($errors)) {
        $email = mysqli_real_escape_string($conn, $email);
        $password = mysqli_real_escape_string($conn, md5($password));

        $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            $_SESSION['user'] = $user;
            header('Location: dashboard.php');
        } else {
            $errors['password'] = 'Invalid email or password';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            background-image: url("./images/gradient_1.jpg");
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            background-color: rgba(255, 255, 255, 1);
            background-blend-mode: hard-light;
        }
    </style>
</head>

<body>
    <main class="auth-container">
        <form action="signin.php" method="POST">
            <h1>Sign In</h1>
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($userData['email']); ?>">
                <p class="error"><?php echo htmlspecialchars($errors['email']); ?></p>
            </div>
            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($userData['password']); ?>">
                <p class="error"><?php echo htmlspecialchars($errors['password']); ?></p>
            </div>
            <button type="submit" name="submit">Sign In</button>
            <div class="auth-link">
                Don't have an account? <a href="signup.php">Sign Up</a>
            </div>
        </form>
    </main>
</body>

</html>