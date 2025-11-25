<?php include "../Connection/login_check.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include "../structure/header.php"; ?>
    <title>Login Or Registration  Page</title>
</head>
<body>

    <div class="main">
        <div class="container col-6 py-5">
            <div class="card shadow">
                <div class="card-body">
                <?php if(isset($msg)){
                    echo $msg;
                } ?>
                    <form action="" id="login_form" method="POST">
                        <div class="form-group my-2">
                            <label for="">Enter Your Username or Email</label>
                            <input type="text" class="form-control" id="uname_email" name="uname_email">
                        </div>
                        <div class="form-group my-2">
                            <label for="">Enter Your Password</label>
                            <input type="password" class="form-control" id="upass" name="upass">
                            <small><a href="forget.php">Forgget Password</a></small>
                        </div>
                        <div class="form-group text-center my-2">
                            
                            <input type="submit" class="form-control btn btn-info" name="loginButton" value="Login">
                            <small>You Have No' t Account <a href="../index.php">Sign Up</a></small>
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
