<?php

    include "../db.php";

    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $verify_code = $_POST['verify_code'];
        $verrify_pass = $_POST['verrify_pass'];

        $select = $connection->query("SELECT * FROM reset_table WHERE code='$verify_code'");
        $row = $select->num_rows;

        if($row>0){
            $veri_fy = $select->fetch_object();
            $email = $veri_fy->email;

            $pass_hass = password_hash($verrify_pass, PASSWORD_DEFAULT);

            $connection->query("UPDATE sign_login SET Password='$pass_hass' WHERE Email='$email'");

            if($connection){
                header("Location: login.php");
            }
           

            $connection->query("DELETE FROM reset_table WHERE email='$email'");
        }
        else{
             $msg = "Code Not Metch";
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include "../structure/header.php"; ?>
    <title>New Password Set</title>
</head>
<body>

    <div class="main">
        <div class="container col-6 py-5">
            <div class="card shadow">
                <div class="card-body">
                    <?php if(isset($msg)){echo $msg;} ?>
        
                    <form action="" method="POST">
                        <div class="form-group my-2">
                            <label for="">Enter The Code</label>
                            <input type="number" class="form-control" name="verify_code">
                        </div>
                        <div class="form-group my-2">
                            <label for="">Enter a New Password</label>
                            <input type="password" id="vp"  class="form-control" name="verrify_pass">

                            <input type="checkbox" onclick="vp.type=this.checked ? 'text' : 'password'"; class="mx-1"> <small> Show password</small>
                        </div>
                       
                        <div class="form-group text-center my-2">
                            
                            <input type="submit" class="form-control btn btn-info" value="Update">
                            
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