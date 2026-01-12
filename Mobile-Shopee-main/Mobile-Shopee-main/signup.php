<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f2f2f2; padding: 40px;">

    <div style="max-width: 400px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; color: #333;">Create an Account</h2>

        <?php
        if (isset($_SESSION['signup_error'])) {
            echo '<p style="color: red; text-align: center;">'.$_SESSION['signup_error'].'</p>';
            unset($_SESSION['signup_error']);
        }

        if (isset($_SESSION['signup_success'])) {
            echo '<p style="color: green; text-align: center;">'.$_SESSION['signup_success'].'</p>';
            unset($_SESSION['signup_success']);
        }
        ?>

        <form method="POST" action="signup_process.php">
            <label style="display: block; margin-bottom: 5px; color: #555;">Username:</label>
            <input type="text" name="username" required style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px;">

            <label style="display: block; margin-bottom: 5px; color: #555;">Email:</label>
            <input type="email" name="email" required style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px;">

            <label style="display: block; margin-bottom: 5px; color: #555;">Password:</label>
            <input type="password" name="password" required style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 5px;">

            <button type="submit" style="width: 100%; padding: 10px; background-color: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer;">Sign
