$("#image").change(function(event){
 let url = URL.createObjectURL(event.target.files[0]);
 $("#show_image").attr("src", url);
});

$("#check").change(function(){
    $("#create_pass").attr("type", $(this).is(":checked") ? "text" : "password");
    $("#confirm_pass").attr("type", $(this).is(":checked") ? "text" : "password");
});
$('#username').on("keyup", function(){
    let username = $(this).val();

    $.ajax({
        url: "Chaking/user_check.php",
        method: "POST",
        data: {
            username: username
        },
        success: function(response){
            $('#user_value').html(response);
        }
    })
});

$('#email').on("keyup", function(){
    let email = $(this).val();

    $.ajax({
        url: "Chaking/email_check.php",
        method: "POST",
        data: {
            email: email
        },
        success: function(response){
            $('#email_check').html(response);
        }
    })
});

$("#create_pass").on("keyup", function(){
    let create_pass = $(this).val().length;

    $.ajax({
        url: "Chaking/pass_check.php",
        method: "POST",
        data: {
            create_pass: create_pass
        },
        success: function(response){
            $("#pass_check").html(response);
        }
    })
});
$("#name").on("blur", function(){
    let name = $(this).val();

  
     $.ajax({
        url: "Chaking/name_check.php",
        method: "POST",
        data: {
            name: name
        },
        success: function(response){
            $('#name_check').html(response);
        }
    })
   
    
})

$(document).on("submit", "#submit_sign_form", function(e){
    e.preventDefault();
    let formData = new FormData(this);

    if(!$("#name").val() || !$("#username").val() || !$("#email").val() || !$("#phone").val() || !$("#age").val() || !$("#location").val() || !$("#create_pass").val() || !$("#confirm_pass").val()){
        swal.fire({
                icon: "error",
                title: "Requird Field",
                text: "Please Field This Form!"
            })
    }
    else{
        if($("#create_pass").val() != $("#confirm_pass").val()){
        $('.msg').html("<div class='text-center alert alert-danger'>Password No Metch! <button class='btn-close' data-bs-dismiss='alert'></button></div>");
    }
    else{
        $('.msg').html("");
    $.ajax({
        url: "Connection/sign_insert.php",
        data: formData,
        method: "POST",
        processData: false,
        contentType: false,
        success: function(data){
            swal.fire({
                icon: "success",
                title: "Success",
                text: "Sign Up Successfully!"
            }).then(()=>{
                $('#submit_sign_form')[0].reset();
                $("#show_image").attr("src", "");

            })
        }
    })
    }
    }
})

// $(document).on("submit", "#login_form", function(e){
//     e.preventDefault();
//     let formData = new FormData(this);

//     if(!$('#uname_email').val() || !$('#upass').val()){
//          swal.fire({
//                 icon: "error",
//                 title: "Requird Field",
//                 text: "Please Field This Form!"
//             })
//     }
    // else{
    //     $.ajax({
    //         url: "../Connection/login_check.php",
    //         method: "POST",
    //         data: formData,
    //         processData: false,
    //         contentType: false,
    //         success: function(response){
    //             swal.fire({
    //             icon: "success",
    //             title: "Success",
    //             text: "Login Success!"
    //         }).then(()=>{
    //             window.location.href = "../index.php";
    //         })
    //         }
    //     })

    // }
    

// })