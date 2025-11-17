<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vedanti";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success_message = "";
$error_message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (full_name, email, phone_number, password) 
            VALUES ('$full_name', '$email', '$phone_number', '$password')";

    if ($conn->query($sql) === TRUE) {
        $success_message = "Registration successful! Redirecting to login page...";
        header("refresh:3;url=login.php"); // Redirect after 3 seconds
    } else {
        $error_message = "Error: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg,rgb(116, 121, 127),rgb(209, 195, 211));
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-4xl bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="md:flex">
            <div class="hidden md:flex md:w-1/2 bg-blue-800 p-8 text-white items-center justify-center flex-col">
                <i class="fas fa-camera fa-3x mb-4"></i>
                <h2 class="text-3xl font-bold mb-2 text-center">Rohan Shinde Photography</h2>
                <p class="text-center">Join our community and capture unforgettable memories!</p>
            </div>
            <div class="w-full md:w-1/2 p-8">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Registration Form</h1>

                <!-- ✅ Success or Error Message -->
                <?php if (!empty($success_message)): ?>
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                        <?= $success_message ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error_message)): ?>
                    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                        <?= $error_message ?>
                    </div>
                <?php endif; ?>

                <!-- Registration Form -->
                <form method="POST" action="" class="space-y-4">
                    <div>
                        <label class="block text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="full_name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-1">Phone Number</label>
                        <input type="tel" name="phone_number" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-1">Password</label>
                        <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" id="terms" class="h-4 w-4 text-blue-600" required>
                        <label for="terms" class="ml-2 text-gray-700">I agree to the <a href="#" class="text-blue-600 hover:underline">terms and conditions</a></label>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300 flex items-center justify-center">
                        <i class="fas fa-user-plus mr-2"></i> Register Now
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
