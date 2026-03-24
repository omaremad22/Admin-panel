<?php
include_once '../core/config.php';
include_once '../core/functions.php';

$old_image = $_SESSION["admin"]["image"];
$profile_id = $_SESSION["admin"]["id"];

if (isset($_POST["update"])) {
    $name =  $_POST['name'];
    $email = $_POST['email'];




    if (empty($_FILES['image']['name'])) {
        $image_name = $old_image;
    } else {
        if ($old_image && file_exists("../app/upload/$old_image")) {
            unlink("../app/upload/$old_image");
        }
        $image_name = rand(0, 1000) . $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $location = "../app/upload/$image_name";
        move_uploaded_file($image_tmp, $location);
        $_SESSION['admin']['image'] = $image_name;
        $_SESSION['admin']['name'] = $name;
        $_SESSION['admin']['email'] = $email;

    }

    $update = "UPDATE users SET name='$name', email='$email', image='$image_name' WHERE id=$profile_id";
    $u = mysqli_query($connect, $update);

    if ($u) {
        // Update session values
        $_SESSION['admin']['name'] = $name;
        $_SESSION['admin']['email'] = $email;
        $_SESSION['admin']['image'] = $image_name;

        $_SESSION['message'] = "Data updated successfully";
        redirect("pages/profile.php");
    } else {
        $_SESSION['message'] = "Failed to update data: " . mysqli_error($connect);
    }

}

    if(isset($_POST['change'])){

        $last_pass=$_POST['last_password'];


        $select="SELECT password from users where id= '$profile_id' ";
        $x = mysqli_query($connect, $select);
        $row=mysqli_fetch_assoc($x);
        $old_pass=$row['password'];

        $true_old_pass= password_verify($last_pass,$old_pass);

        if(!$true_old_pass){

         echo "old password invalid";

        }else{
                    $new_password=$_POST['new_password'];
        $confirm_password=$_POST['confirm_password'];


            if($new_password==$confirm_password){

                  $hash_password= password_hash($confirm_password,PASSWORD_DEFAULT);
                
            $pass = "UPDATE users SET password= '$hash_password' WHERE id= '$profile_id'";

                    $y = mysqli_query($connect, $pass);

            echo "password updated successfully";

            
                    redirect("pages/profile.php");


            }else{

                            echo "password doesn't match";
                                    redirect("pages/profile.php");


            }
        }

    }
?>
