<?php

// print_r($_POST);
include('db_connect.php');


$errors = array('username' => '', 'email' => '', 'password' => '');
$userData = array('username' => '', 'email' => '', 'password' => '');


if (isset($_POST['submit'])) {
    //echo 'user was submitted info';
    $username =  htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);

    $userData['username'] = $username;
    $userData['email'] = $email;
    $userData['password'] = $password;


    // validation
    if (empty($username)) {
        $errors['username'] = 'Username is required';
    } else {
        if (!preg_match('/^[a-zA-Z\s]+$/', $username)) {
            $errors['username'] = 'Username is not valid';
        }
    }

    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } else {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] =  'Email is not valid';
        }
    }

    if (empty($password)) {
        $errors['password'] =  'Password is required';
    } else {
        if (strlen(trim($password)) < 6) {
            $errors['password'] =  'Password must be atleast six characters';
        }
    }

    if (!array_filter($errors)) {

        $username = mysqli_real_escape_string($conn, $username);
        $email = mysqli_real_escape_string($conn, $email);
        $password = mysqli_real_escape_string($conn, md5($password));
        //sql statement

        $sql = "INSERT INTO users(username, email, password) VALUES ('$username' , '$email' , '$password')";

        //run query
        $result = mysqli_query($conn, $sql);
        // check if query is successful
        if ($result) {
            header('Location: signin.php');
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>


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

        <!--Sign up form--->
        <form action='' method='POST'>
            <div>
                <h1>Sign Up</h1>
            </div>
            <div>
                <label for="username">Username</label>
                <input type="text" id='username' name='username' value='<?php echo htmlspecialchars($userData['username']) ?>'>
                <p class="error"><?php echo htmlspecialchars($errors['username']) ?></p>
            </div>
            <div>
                <label for="email">Eamil</label>
                <input type="text" id='email' name='email' value='<?php echo htmlspecialchars($userData['email']) ?>'>
                <p class="error"><?php echo htmlspecialchars($errors['email']) ?></p>
            </div>
            <div>
                <label for="password">Password</label>
                <input type='password' id='password' name='password' value='<?php echo htmlspecialchars($userData['password']) ?>'>
                <p class="error"><?php echo htmlspecialchars($errors['password']) ?></p>
            </div>
            <div>
                <button type='submit' name='submit'>Sign up</button>
            </div>
            <div class="auth-link">
                Already have an account? <a href="signin.php">Sign In</a>
            </div>
        </form>
    </main>

</body>

</html>