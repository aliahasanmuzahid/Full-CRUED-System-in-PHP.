
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include "structure/header.php"; ?>
    <title>Login Or Registration  Page</title>
</head>
<body>

    <div class="main">
        <div class="container col-6 py-5">
            <div class="card shadow">
                <div class="card-body">
                    <div class="msg"></div>
                    <form action="" id="submit_sign_form" enctype="multipart/form-data">
                        <div class="form-group my-2">
                            <label for="">Enter Your Name</label>
                            <input type="text" class="form-control" id="name" name="name">
                            <small id="name_check"></small>
                        </div>

                        <div class="form-group my-2">
                            <label for="">Create an Username</label>
                            <input type="text" class="form-control" id="username" name="username">
                            <small id="user_value"></small>
                        </div>

                        <div class="form-group my-2">
                            <label for="">Enter Your Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                            <small id="email_check"></small>
                        </div>

                        <div class="form-group my-2">
                            <label for="">Enter Your Phone Number</label>
                            <input type="number" class="form-control" id="phone" name="phone">
                        </div>

                        <div class="form-group my-2">
                            <label for="">Enter Your Age</label>
                            <input type="number" class="form-control" id="age" name="age">
                        </div>

                        <div class="form-group my-2">
                            <label for="">Enter Your Location</label>
                            <input type="text" class="form-control" id="location" name="location">
                        </div>

                        <div class="form-group my-2">
                            <label for="">Create a Password</label>
                            <input type="password" class="form-control" id="create_pass" name="create_pass">
                            <small id="pass_check"></small>
                        </div>

                        <div class="form-group my-2">
                            <label for="">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_pass" name="confirm_pass">
                            <input type="checkbox" id="check" class="ms-2">
                            <!-- <input type="checkbox" onclick="confirm_pass.type = this.checked ? 'text' : 'password'"; class="ms-2"> -->
                            <small>Show Password</small>
                        </div>

                        <div class="form-group my-2">
                            <label for="">Choose Any Picture</label>
                            <img src="" id="show_image" style="max-width: 150px; display:block;" alt="">
                            <label for="image"><img src="assete/image/click.png" style="max-width: 100px;" alt=""></label>
                            <input type="file" class="form-control d-none" id="image" name="image">
                        </div>

                        <div class="form-group text-center my-2">
                            
                            <input type="submit" class="form-control btn btn-info" name="loginButton" value="Login">
                            <small>Have an Account? <a href="app/login.php">Login</a></small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    

<?php include "structure/footer.php"; ?>
<script src="assete/Js/custom.js"></script>
</body>
</html>
