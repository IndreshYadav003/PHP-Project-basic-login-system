<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Questions Discus</title>
  <?php include './client/common.php'; ?>
</head>
<body style="background-color: aqua;">
  <?php include './client/header.php'; ?>
  <?php
    if (isset($_GET['logout'])) {
        session_destroy();
        header("Location: index.php");
        exit();
    }

    if (isset($_GET['signup'])) {
        include './client/signup.php';
    } elseif (isset($_GET['login'])) {
        include './client/login.php';
    } else {
        include './client/home.php';
    }
  ?>
</body>
</html>