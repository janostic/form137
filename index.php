<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Save submitted form data to SESSION
    $_SESSION['user'] = [
        'name'     => htmlspecialchars($_POST['name']),
        'age'      => htmlspecialchars($_POST['age']),
        'email'    => htmlspecialchars($_POST['email']),
        'password' => htmlspecialchars($_POST['password']) 
    ];

    // Redirect to profile.php with GET parameter
    header("Location: profile.php?view=details");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f8ff; /* Light blue background */
        }

        .card {
            background-color: #fff; /* White background for card */
            border: 1px solid #ddd; /* Light border */
        }

        .form-label {
            color: #333; /* Dark gray label color */
        }

        .form-control {
            border-color: #4CAF50; /* Green border for inputs */
        }

        .btn-primary {
            background-color: #87CEEB; /* Sky Blue background */
            border-color: #87CEEB; /* Sky Blue border */
        }

        .btn-primary:hover {
            background-color: #00BFFF; /* Deep Sky Blue on hover */
            border-color: #00BFFF; /* Deep Sky Blue border on hover */
        }

        .btn-primary:focus {
            box-shadow: 0 0 0 0.2rem rgba(0, 191, 255, 0.25); /* Sky Blue focus */
        }

        .container {
            padding-top: 50px;
        }

        h2 {
            color: #333; /* Dark text for the header */
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow p-4 mx-auto" style="max-width: 500px;">
            <h2 class="text-center mb-4">Registration Form</h2>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Name:</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Age:</label>
                    <input type="number" name="age" class="form-control" required min="1">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email:</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password:</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm Password:</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Register</button>
            </form>
        </div>
    </div>
</body>
</html>
