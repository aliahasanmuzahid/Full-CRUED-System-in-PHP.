<?php

include "../db.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $uname_email = $_POST['uname_email'];
    $upass = $_POST['upass'];

    $select = $connection->query("SELECT * FROM sign_login WHERE Name='$uname_email' || Username='$uname_email'");
    $row = $select->num_rows > 0;

    if (empty($uname_email) || empty($upass)) {
        $msg = "<div class='text-center alert alert-danger'>Username or Password No Metch! <button class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        if ($row) {

            $user = $select->fetch_object();

            if (password_verify($upass, $user->Password)) {
                $_SESSION['login_user_id'] = $user->Id;
                $_SESSION['loggedin'] = true;
                $_SESSION['msg'] = "<p class='text-center alert alert-success'>Login Succesfully! <button class='btn-close' data-bs-dismiss='alert'></button></p>";
                header("Location: ../app/user_profile.php");
            } else {
                $msg = "<div class='text-center alert alert-danger'>User Not Found! <button class='btn-close' data-bs-dismiss='alert'></button></div>";
            }
        } else {
            $msg = "<div class='text-center alert alert-danger'>User Not Found! <button class='btn-close' data-bs-dismiss='alert'></button></div>";
        }
    }
}
