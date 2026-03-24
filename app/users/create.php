<?php
include_once"../../shared/head.php";
include_once"../../shared/aside.php";
include_once"../../core/config.php";
include_once"../../core/functions.php";

$profile_id = $_SESSION['admin']['id']; 


if(isset($_POST['submit'])){

  $name =filtervalidation($_POST['name']);
  $email =filtervalidation($_POST['email']);
  $password = $_POST['password'];
  $hash_password = password_hash($password, PASSWORD_DEFAULT);

  $errors= [];

        if(string_validation($name,25)){
            $errors[]="invalid name";
        }
                if(email_validation($email)){
            $errors[]="invalid email";
        }
  
  $select = "SELECT * FROM users WHERE email='$email'";
  $data = mysqli_query($connect, $select);
  $numrows = mysqli_num_rows($data);
  
  if($numrows > 0){
    $message = "email already exist";
  } else {
    if(!empty($_FILES['image']['name'])){
      $image_name = rand(0, 1000) . $_FILES['image']['name'];
      $image_tmp = $_FILES['image']['tmp_name'];
      $location = "../app/upload/$image_name";
      move_uploaded_file($image_tmp, $location);
    } else {
      $image_name = "def.jpg";
    }
    
    $insert = "INSERT INTO users VALUES(NULL, '$name', '$email', '$hash_password', $profile_id, '$image_name')";
    $i = mysqli_query($connect, $insert);
    $message = "true insert";
  }
}

?>

<style>
    .main-content {
        padding: 20px;
        min-height: 100vh;
    }

    .form-container {
        background: white;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 500px;
        margin: 0 auto;
    }

    .form-title {
        text-align: center;
        color: #333;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 30px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-weight: 600;
        font-size: 14px;
        letter-spacing: 0.5px;
    }

    .input-wrapper {
        position: relative;
    }

    .input-wrapper svg {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        width: 20px;
        height: 20px;
        fill: #999;
        pointer-events: none;
    }

    .form-control {
        width: 100%;
        padding: 14px 18px 14px 45px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #f8f9fa;
        color: #333;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .form-control::placeholder {
        color: #999;
    }

    .submit-btn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        margin-top: 10px;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
    }

    .submit-btn:active {
        transform: translateY(0);
    }

    .form-footer {
        text-align: center;
        margin-top: 20px;
        color: #666;
        font-size: 14px;
    }
</style>

<div class="main-content">
    <div class="form-container">
        <h2 class="form-title">Contact Form</h2>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Name</label>
                <div class="input-wrapper">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <input 
                        type="text" 
                        class="form-control"
                        id="name" 
                        name="name" 
                        placeholder="Enter your full name"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-wrapper">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <input 
                        type="text" 
                        class="form-control"
                        id="email" 
                        name="email" 
                        placeholder="Enter your email address"
                        required
                    >
                </div>
            </div>
                        <div class="form-group">
                <label >password</label>
                <div class="input-wrapper">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <input 
                        type="password" 
                        class="form-control"
                        id="password" 
                        name="password" 
                        placeholder="Enter your password"
                        required
                    >
                </div>
            </div>
                                                    <div class="mb-4">
                      <input type="file" name="image" class="placeholder:text-gray-500 text-sm focus:shadow-primary-outline leading-5.6 ease block w-full appearance-none rounded-lg border border-solid border-gray-300 bg-white bg-clip-padding py-2 px-3 font-normal text-gray-700 transition-all focus:border-blue-500 focus:bg-white focus:text-gray-700 focus:outline-none focus:transition-shadow" placeholder="image" aria-label="image" aria-describedby="image-addon" />
                    </div>

            <button name="submit" type="submit" class="submit-btn">Submit</button>
        </form>

        <div class="form-footer">
            All fields are required
        </div>
    </div>
</div>

<?php
include_once"../../shared/footer.php";
include_once"../../shared/script.php";
?>