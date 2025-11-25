<?php

session_start();
if (!isset($_SESSION['login_user_id']) || $_SESSION['loggedin'] != true) {
    header("Location:  ../app/login.php");
}


include "../db.php";


$name = $_POST['name'];
$username = $_POST['username'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$location = $_POST['location'];
$age = $_POST['age'];
$create_pass = $_POST['create_pass'];
$confirm_pass = $_POST['confirm_pass'];
$image = $_FILES['image']['name'];
$image_tmp = $_FILES['image']['tmp_name'];
$image_exp = explode(".", $image);
$image_end = end($image_exp);
$image_uniqid = uniqid("photo_") . "." . $image_end;

date_default_timezone_set("asia/dhaka");
$time = date("h:i:s A");



$pass_hass = password_hash($create_pass, PASSWORD_DEFAULT);
$connection->query("INSERT INTO sign_login(Name, Username, Email, Phone, Location, Age, Password, Image, Time) VALUES('$name', '$username', '$email', '$phone', '$location', '$age', '$pass_hass', '$image_uniqid', '$time')");
move_uploaded_file($image_tmp, "../assete/up/" . $image_uniqid);

include "../vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

$mail->isSMTP();
$mail->Host = "smtp.gmail.com";
$mail->SMTPAuth = true;
$mail->Username = "muzahidali589@gmail.com";
$mail->Password = "ndzrlvwzjjnbccpe";
// $mail->Username = "its.muzahid10@gmail.com";
// $mail->Password = "cdqgymrdammeyoxn";
$mail->SMTPSecure = "tls";
$mail->Port = 587;

$mail->setFrom("muzahidali589@gmail.com", "My Website");
$mail->addAddress($email, $name);
$mail->isHTML(true);
$mail->Subject = "Wellcome!";
$mail->Body = "Hellow " . $name . " Your Account Create Wass Successfully!";

if(!$mail->send()){
    echo "Mailer Error: " . $mail->ErrorInfo;
} else {
    echo "Message sent successfully!";
}
?>