<?php
session_start();
include('config.php'); // Include the database connection

// Handle the sign-up process
if (isset($_POST['signup'])) {
    // Get the form inputs
    $new_username = $_POST['new_username'];
    $new_password = $_POST['new_password'];
    $age = $_POST['age'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];

    // Validate the inputs
    $errors = [];
    if (empty($new_username) || empty($new_password) || empty($age) || empty($telephone) || empty($email)) {
        $errors[] = "All fields are required.";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    
    if (!is_numeric($age) || $age < 10) { // Example: enforce age above 18
        $errors[] = "Age must be a number and at least 18.";
    }

    // If there are errors, display them
    if (count($errors) > 0) {
        foreach ($errors as $error) {
            echo "<div class='error-message'>$error</div>";
        }
    } else {
        // Prevent SQL injection
        $new_username = $conn->real_escape_string($new_username);
        $new_password = $conn->real_escape_string($new_password);
        $age = $conn->real_escape_string($age);
        $telephone = $conn->real_escape_string($telephone);
        $email = $conn->real_escape_string($email);

        // Hash the password for security
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Check if username already exists
        $check_sql = "SELECT * FROM tbl_users WHERE username='$new_username'";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            echo "<div class='error-message'>Username already exists. Please choose a different one.</div>";
        } else {
            // Insert new user into the database
            $stmt = $conn->prepare("INSERT INTO tbl_users (username, password, age, telephone, email) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssiss", $new_username, $hashed_password, $age, $telephone, $email);
            
            if ($stmt->execute()) {
                 header("Location: test.php");
            } else {
                echo "<div class='error-message'>Error: " . $stmt->error . "</div>";
            }
            
        }
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 400px;
        }
        h2 {
            text-align: center;
        }
        input[type="text"], input[type="password"], input[type="email"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .error-message, .success-message {
            color: red;
            font-size: 14px;
            margin-top: 10px;
            text-align: center;
        }
        .success-message {
            color: green;
        }
        .toggle {
            text-align: center;
            margin-top: 10px;
        }
        .toggle a {
            color: #4CAF50;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Sign Up</h2>
    <?php if (isset($signup_error)) echo "<div class='error-message'>$signup_error</div>"; ?>
    <?php if (isset($signup_success)) header("Location: test.php"); ?>

    <form action=" " method="POST">
        <input type="text" name="new_username" placeholder="Username" required>
        <input type="password" name="new_password" placeholder="Password" required>
        <input type="number" name="age" placeholder="Age" required>
        <input type="number" name="telephone" placeholder="Telephone" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="submit" name="signup" value="Sign Up">
    </form>

    <div class="toggle">
        <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
</div>

</body>
</html>
