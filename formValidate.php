<?php
// Step 1: Initialize variables
$name = $email = "";
$password = "";
$errors = [];

// Step 2: Check form submission
if (isset($_POST['submit'])) {

    // Get & clean input
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Step 3: Required field validation
    if (empty($name)) {
        $errors['name'] = "Name is required";
    } elseif (strlen($name) < 3) {
        $errors['name'] = "Name must be at least 3 characters";
    }

    if (empty($email)) {
        $errors['email'] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters";
    }

    // Step 4: Final validation check
    if (empty($errors)) {
        // Hash password (next lesson ready)
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Normally insert into DB here
        // mysqli_query(...) or PDO

        echo "<p style='color:green;'>Registration successful!</p>";

        // Reset form
        $name = $email = "";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP Form Validation</title>
    <style>
        body { font-family: Arial; }
        .error { color: red; font-size: 14px; }
        input { display: block; margin-bottom: 5px; padding: 6px; width: 250px; }
        button { padding: 8px 15px; }
    </style>
</head>
<body>

<h2>Register</h2>

<form method="POST" action="">
    <input type="text" name="name" placeholder="Name"
           value="<?= htmlspecialchars($name) ?>">
    <span class="error"><?= $errors['name'] ?? '' ?></span>

    <input type="email" name="email" placeholder="Email"
           value="<?= htmlspecialchars($email) ?>">
    <span class="error"><?= $errors['email'] ?? '' ?></span>

    <input type="password" name="password" placeholder="Password">
    <span class="error"><?= $errors['password'] ?? '' ?></span>

    <button type="submit" name="submit">Register</button>
</form>

</body>
</html>
