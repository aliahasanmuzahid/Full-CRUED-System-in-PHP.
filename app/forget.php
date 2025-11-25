<?php 

include "../db.php";
include "../vendor/autoload.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if($_SERVER['REQUEST_METHOD']== "POST"){
    $reset_email = $_POST['reset_email'];
    $select = $connection->query("SELECT * FROM sign_login WHERE Email='$reset_email'");
    $row = $select->num_rows;
    if($row > 0){
        $found_user = $select->fetch_object();

        $code = random_int(1000, 9999);
        $expird = date("Y-m-d H:i:s", strtotime("+15 minutes"));

        $connection->query("DELETE FROM reset_table WHERE email='$reset_email'");

        $connection->query("INSERT INTO reset_table(email, code, expird) VALUES('$reset_email', '$code', '$expird')");

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username = "muzahidali589@gmail.com";
        $mail->Password = "ndzrlvwzjjnbccpe";
        $mail->SMTPSecure = "tls";
        $mail->Port = 587;

        $mail->setFrom("muzahidali589@gmail.com", "Form");
        $mail->addAddress($reset_email);
        $mail->isHTML(true);
        $mail->Subject = "Your Code";
        $mail->Body = "Your Gmail $reset_email and Your Code $code";

        if(!$mail->send()){
            echo "Code Send Unsuccessfully!" . $mail->ErrorInfo;

        }
        else{
            header("Location: verify.php");
        }

        
    }
    else{
        $msg = "<div class='text-center text-danger'>User Not Found</div>";
    }

}



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include "../structure/header.php"; ?>
    <title>Password Recovary</title>
</head>
<body>

    <div class="main">
        <div class="container col-6 py-5">
            <div class="card shadow">
                <div class="card-body">
                    <?php if(isset($msg)){echo $msg;} ?>
                    <form action="" method="POST">
                        <div class="form-group my-2">
                            <label for="">Enter Your Email</label>
                            <input type="text" class="form-control" name="reset_email">
                        </div>
                       
                        <div class="form-group text-center my-2">
                            
                            <input type="submit" class="form-control btn btn-info" name="resetButton" value="Reset">
                            
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    

<?php include "../structure/footer.php"; ?>
<script src="../assete/Js/custom.js"></script>
</body>
</html>
