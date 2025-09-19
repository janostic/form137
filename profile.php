<?php
session_start();
$user = $_SESSION['user'] ?? null;
$view = $_GET['view'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>User Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f0f8ff; /* Light blue background */
        }
        .btn-skyblue {
            background-color: #87CEEB; /* Sky blue */
            border-color: #87CEEB;
            color: #000;
        }
        .btn-skyblue:hover,
        .btn-skyblue:focus {
            background-color: #00BFFF; /* Deep sky blue */
            border-color: #00BFFF;
            color: #fff;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(0, 191, 255, 0.5);
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow p-4 mx-auto" style="max-width: 500px;">
            <?php if ($user && $view === 'details'): ?>
                <h2 class="text-center mb-4">User Profile</h2>
                <ul class="list-group">
                    <li class="list-group-item"><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></li>
                    <li class="list-group-item"><strong>Age:</strong> <?= htmlspecialchars($user['age']) ?></li>
                    <li class="list-group-item"><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></li>
                </ul>
                <div class="mt-4">
                    <a href="update_profile.php" class="btn btn-skyblue w-100">Update Profile</a>
                    <a href="logout.php" class="btn btn-skyblue mt-2 w-100">Logout</a>
                </div>
            <?php else: ?>
                <p class="text-center">No user data found. Please register first.</p>
                <a href="index.php" class="btn btn-skyblue w-100">Go to Registration</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
