<?php
session_start();
include './common/db.php';

$action = $_POST['action'] ?? '';

// ============ SIGNUP ============
if ($action === 'signup' &&
    isset($_POST['username'], $_POST['email'], $_POST['password'], $_POST['address'])
) {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $address  = trim($_POST['address']);
    $userid   = uniqid('u_', true); // auto-generate userid

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Check if email already exists
    $check = $conn->prepare("SELECT userid FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        header("Location: ../index.php?signup=true&error=Email+already+registered");
        exit();
    }

    $stmt = $conn->prepare(
        "INSERT INTO users (userid, username, email, password, address) VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssss", $userid, $username, $email, $hashedPassword, $address);
    $result = $stmt->execute();

    if ($result) {
        $_SESSION['user'] = [
            "userid"   => $userid,
            "username" => $username,
            "email"    => $email,
            "address"  => $address
        ];
        header("Location: ../index.php");
        exit();
    } else {
        header("Location: ../index.php?signup=true&error=" . urlencode($stmt->error));
        exit();
    }

// ============ LOGIN ============
} elseif ($action === 'login' &&
    isset($_POST['email'], $_POST['password'])
) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $userData = $result->fetch_assoc();

        if (password_verify($password, $userData['password'])) {
            $_SESSION['user'] = [
                "userid"   => $userData['userid'],
                "username" => $userData['username'],
                "email"    => $userData['email'],
                "address"  => $userData['address']
            ];
            header("Location: ../index.php");
            exit();
        } else {
            header("Location: ../index.php?login=true&error=Invalid+email+or+password");
            exit();
        }
    } else {
        header("Location: ../index.php?login=true&error=Invalid+email+or+password");
        exit();
    }

} else {
    header("Location: ../index.php");
    exit();
}