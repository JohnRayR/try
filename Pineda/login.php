<?php
// simula po\
session_start();

require "db_connect.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Validate user
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION["user"] = $username;
        header("Location: index.php"); // Redirect to dashboard
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #f4f1e1; /* Matching the index page background */
        }

        .custom-btn-primary {
            background-color: #a49363; /* Khaki-ish button color */
            color: white;
        }

        .custom-btn-primary:hover {
            background-color: #8a7d54; /* Darker khaki */
        }
    </style>
</head>

<body class="flex items-center justify-center h-screen">
    <div class="bg-white shadow-md rounded-lg w-full max-w-md p-8">
        <!-- Logo Section -->
        <div class="text-center mb-6">
            <img src="logo.png" alt="Library Logo" class="w-20 h-20 mx-auto rounded-full object-cover">
            <h1 class="text-3xl font-bold text-[#7b6c3a] mt-4">Library Login</h1>
        </div>

        <!-- Error Message -->
        <?php if (!empty($error)): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form action="" method="POST" class="space-y-6">
            <div>
                <label for="username" class="block text-sm font-medium text-gray-600">Username</label>
                <input type="text" id="username" name="username" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#a49363]" required>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-600">Password</label>
                <input type="password" id="password" name="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#a49363]" required>
            </div>

            <button type="submit" class="w-full custom-btn-primary py-2 rounded-lg font-semibold">
                Login
            </button>
        </form>

        <!-- Forgot Password Link -->
        <div class="text-center mt-4">
            <a href="#" class="text-sm text-[#7b6c3a] hover:text-[#8a7d54] hover:underline">Forgot your password?</a>
        </div>
    </div>
</body>

</html>
