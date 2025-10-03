<?php
  include "connection.php";
  include "navbar.php";
?>

<!DOCTYPE html>
<html>
<head>

  <title>Admin Registration</title>
  <link rel="stylesheet" type="text/css" href="style.css">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> 

  <style type="text/css">
    section
    {
      margin-top: -20px;
    }
  </style>   
</head>
<body>

<section>
  <div class="reg_img">

    <div class="box2">
        <h1 style="text-align: center; font-size: 35px;font-family: Lucida Console;"> &nbsp &nbsp &nbsp  Library Management System</h1>
        <h1 style="text-align: center; font-size: 25px;">User Registration Form</h1>

      <form name="Registration" action="" method="post">
        
        <div class="login">
          <input class="form-control" type="text" name="first" placeholder="First Name" required=""> <br>
          <input class="form-control" type="text" name="last" placeholder="Last Name" required=""> <br>
          <input class="form-control" type="text" name="username" placeholder="Username" required=""> <br>
          <input class="form-control" type="password" name="password" placeholder="Password" required=""> <br>
          <input class="form-control" type="text" name="email" placeholder="Email" required=""><br>
          <input class="form-control" type="text" name="contact" placeholder="Phone No" required=""><br>

          <input class="btn btn-default" type="submit" name="submit" value="Sign Up" style="color: black; width: 70px; height: 30px"> </div>
      </form>
     
    </div>
  </div>
</section>

    <?php

      if(isset($_POST['submit']))
      {
        // Sanitize inputs
        $first = mysqli_real_escape_string($db, trim($_POST['first']));
        $last = mysqli_real_escape_string($db, trim($_POST['last']));
        $username = mysqli_real_escape_string($db, trim($_POST['username']));
        $password = mysqli_real_escape_string($db, trim($_POST['password']));
        $email = mysqli_real_escape_string($db, trim($_POST['email']));
        $contact = mysqli_real_escape_string($db, trim($_POST['contact']));

        // Check if username already exists
        $check_sql = "SELECT username FROM `admin` WHERE username = '$username'";
        $check_res = mysqli_query($db, $check_sql);
        if(!$check_res) {
          echo "<script>alert('Error checking username: " . mysqli_error($db) . "');</script>";
        } else if(mysqli_num_rows($check_res) > 0) {
          echo "<script>alert('The username already exists. Please choose another.');</script>";
        } else {
          // Insert new admin (explicit column list)
          $insert_sql = "INSERT INTO `admin` (first, last, username, password, email, contact) VALUES ('$first', '$last', '$username', '$password', '$email', '$contact')";
          $insert_res = mysqli_query($db, $insert_sql);
          if($insert_res) {
            echo "<script>alert('Registration successful');</script>";
          } else {
            echo "<script>alert('Registration failed: " . mysqli_error($db) . "');</script>";
          }
        }

      }

    ?>

</body>
</html>