<?php

include "../db.php";
session_start();
                ;
if(!isset($_SESSION['login_user_id']) || $_SESSION['loggedin'] != true){
    header("Location:  ../app/login.php");
}
else{
    $id = $_SESSION['login_user_id'];
    $select = $connection->query("SELECT * FROM sign_login WHERE Id='$id'");
    $user = $select->fetch_object();
}

if(isset($_GET['logout']) && $_GET['logout'] == 'log_out'){
    session_destroy();
    header("Location: ../app/login.php");
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include "../structure/header.php"; ?>
    <title>User Profile</title>
</head>

<body>

    <div class="container col-5 py-5">
        <div class="card shadow">
            <div class="card-body">

                <?php  if(isset($_SESSION['msg'])){ echo $_SESSION['msg']; } ?>

                <div class="text-center py-3">
                    <img src="../assete/up/<?php echo $user->Image; ?>" style="max-width:250px;border-radius:50%; border: 2px solid blue;" alt="">
                </div>
                <table class="table hover">
                    <tr>
                        <th>Name:</th>
                        <td><?php echo $user->Name; ?></td>
                    </tr>
                    <tr>
                        <th>Username:</th>
                        <td><?php echo $user->Username; ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?php echo $user->Email; ?></td>
                    </tr>
                    <tr>
                        <th>Number:</th>
                        <td><?php echo $user->Phone; ?></td>
                    </tr>
                    <tr>
                        <th>Age:</th>
                        <td><?php echo $user->Age; ?></td>
                    </tr>
                    <tr>
                        <th>Location:</th>
                        <td><?php echo $user->Location; ?></td>
                    </tr>
                </table>
                <a href="?logout=log_out" class="btn btn-danger">Log Out</a>
            </div>
        </div>
    </div>

    <?php include "../structure/footer.php"; ?>
</body>

</html>