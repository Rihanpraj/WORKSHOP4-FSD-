<?php
// Path to JSON file
$file = "users.json";

// Initialize variables
$name = $email = $password = $confirm_password = "";
$nameErr = $emailErr = $passwordErr = $confirmPasswordErr = "";
$successMsg = $fileErr = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valid = true;

    // Name validation
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
        $valid = false;
    } else {
        $name = htmlspecialchars($_POST["name"]);
    }

    // Email validation
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
        $valid = false;
    } else {
        $email = htmlspecialchars($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
            $valid = false;
        }
    }

    // Password validation
    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
        $valid = false;
    } else {
        $password = $_POST["password"];
        if (strlen($password) < 8) {
            $passwordErr = "Password must be at least 8 characters long";
            $valid = false;
        } elseif (!preg_match("/[!@#$%^&*(),.?\":{}|<>]/", $password)) {
            $passwordErr = "Password must contain at least one special character";
            $valid = false;
        }
    }

    // Confirm password validation
    if (empty($_POST["confirm-password"])) {
        $confirmPasswordErr = "Please confirm your password";
        $valid = false;
    } else {
        $confirm_password = $_POST["confirm-password"];
        if ($password !== $confirm_password) {
            $confirmPasswordErr = "Passwords do not match";
            $valid = false;
        }
    }

    // ✅ If all validations pass → save user
    if ($valid) {
        try {
            // Read existing users.json
            if (!file_exists($file)) {
                // Create file if it doesn't exist
                file_put_contents($file, json_encode([], JSON_PRETTY_PRINT));
            }

            $data = file_get_contents($file);
            if ($data === false) {
                throw new Exception("Error reading users.json file.");
            }

            $users = json_decode($data, true);
            if (!is_array($users)) {
                $users = [];
            }

            // Create new user entry with hashed password
            $newUser = [
                "name" => $name,
                "email" => $email,
                "password" => password_hash($password, PASSWORD_DEFAULT)
            ];

            // Append new user
            $users[] = $newUser;

            // Save back to users.json
            if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT)) === false) {
                throw new Exception("Error writing to users.json file.");
            }

            $successMsg = "✔ Registration successful! User saved.";
        } catch (Exception $e) {
            $fileErr = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Registration</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f7f8;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      background: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      width: 350px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    label {
      font-weight: bold;
      display: block;
      margin-bottom: 5px;
      color: #444;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 14px;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
      border-color: #007BFF;
      outline: none;
      box-shadow: 0 0 5px rgba(0,123,255,0.5);
    }

    button {
      width: 100%;
      padding: 12px;
      background: #007BFF;
      color: #fff;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background: #0056b3;
    }

    .error {
      color: red;
      font-size: 13px;
      margin-top: -10px;
      margin-bottom: 10px;
      display: block;
    }

    .success {
      color: green;
      font-size: 15px;
      margin-bottom: 15px;
      text-align: center;
    }

    .file-error {
      color: darkred;
      font-size: 15px;
      margin-bottom: 15px;
      text-align: center;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>User Registration Form</h2>

  <?php if (!empty($successMsg)): ?>
    <div class="success"><?php echo $successMsg; ?></div>
  <?php endif; ?>

  <?php if (!empty($fileErr)): ?>
    <div class="file-error"><?php echo $fileErr; ?></div>
  <?php endif; ?>

  <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
      <label>Name:</label>
      <input type="text" name="name" value="<?php echo $name; ?>">
      <span class="error"><?php echo $nameErr; ?></span>

      <label>Email Address:</label>
      <input type="text" name="email" value="<?php echo $email; ?>">
      <span class="error"><?php echo $emailErr; ?></span>

      <label>Password:</label>
      <input type="password" name="password">
      <span class="error"><?php echo $passwordErr; ?></span>

      <label>Confirm Password:</label>
      <input type="password" name="confirm-password">
      <span class="error"><?php echo $confirmPasswordErr; ?></span>

      <button type="submit">Register</button>
  </form>
</div>

</body>
</html>
