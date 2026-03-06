<?php 
session_start();
require 'db.php';
include 'header.php';

// Only admin can access this page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$error = $success = "";

// Function to generate unique 5-digit ID
function generateUniqueId($pdo) {
    do {
        $randomId = rand(10000, 99999); // 5-digit random number
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE id = ?");
        $stmt->execute([$randomId]);
        $count = $stmt->fetchColumn();
    } while ($count > 0);
    return $randomId;
}

// Handle manual user creation via form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (empty($first_name) || empty($last_name) || empty($username) || empty($password) || empty($role)) {
        $error = "Please fill all fields.";
    } else {
        // Check if username already exists
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = "Username already exists.";
        } else {
            // Generate unique user ID
            $id = generateUniqueId($pdo);

            // Insert new user into the database
            $stmt = $pdo->prepare("INSERT INTO users (id, first_name, last_name, username, password, role) 
                                   VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$id, $first_name, $last_name, $username, $password, $role]);

            $success = "User created successfully.";
        }
    }
}

// Fetch all users for display
$stmt = $pdo->query("SELECT id, first_name, last_name, username, role FROM users ORDER BY id");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Management - Create Users</title>
</head>
<body>
    <h2>Admin Create Users</h2>

    <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>
    <?php if ($success) echo "<p style='color:green;'>$success</p>"; ?>

    <form method="POST" action="users.php">
        <label>First Name:</label><br>
        <input type="text" name="first_name" required><br><br>

        <label>Last Name:</label><br>
        <input type="text" name="last_name" required><br><br>

        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input type="text" name="password" required><br><br>

        <label>Role:</label><br>
        <select name="role" required>
            <option value="">-- Select Role --</option>
            <option value="receptionist">Receptionist</option>
            <option value="dentist">Dentist</option>
            <option value="admin">Admin</option>
        </select><br><br>

        <input type="submit" value="Create User">
    </form>

    <a href="index.php">
        <button type="button">
            🏠 Back Home
        </button>
    </a>

    <h3>Existing Users</h3>
    <table border="1">
        <thead>
            <tr><th>Name</th><th>Username</th><th>Role</th></tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['role']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
