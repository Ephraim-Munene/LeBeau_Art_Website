<?php
// MySQL-based user storage for InfinityFree
$servername = "sql100.infinityfree.com";
$username = "if0_41608305";
$password = "qkXQO71pNAY";
$dbname = "if0_41608305_assignment_project_db";

$dsn = "mysql:host=$servername;dbname=$dbname;charset=utf8mb4";

if (!class_exists('PDO')) {
    die("Connection failed: PDO is not available. Please enable PDO in your PHP configuration.");
}

try {
    $conn = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

function getUserByEmail($email) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch();
}

function createUser($name, $email, $password) {
    global $conn;

    if (getUserByEmail($email)) {
        return ['success' => false, 'error' => 'Email already exists'];
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");

    if ($stmt->execute([$name, $email, $hashed_password])) {
        return ['success' => true];
    }

    return ['success' => false, 'error' => implode(' ', $stmt->errorInfo())];
}
?>