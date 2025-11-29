<?php
session_start();
include('config.php');
if(isset($_POST['login']))
{
  $uemail = $_POST['email'];
  $upass = $_POST['pass'];

  $fetchuser = "SELECT * FROM register where email = '".$uemail."' AND password ='".$upass."'";
  $runbutton = mysqli_query($connect,$fetchuser);
  if($runbutton && mysqli_num_rows($runbutton) > 0)
  {
    $row = mysqli_fetch_array($runbutton);
    $_SESSION['sname'] = $row['name'];  
    $_SESSION['semail'] = $row['email'];  
      $_SESSION['scontact'] = $row['contact']; 
    $_SESSION['pswd'] = $row['password']; 
    
  if($row['role'] == "admin")
  {
    header("Location: ../admin/dashboard.php");
  }
  else
  {
    header("Location: ../user/index.php");

  }
}
}
?>

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>LOGIN FORM</title>
<style>
  body {
    background-color: #121212;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #eee;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
  }

  .form-container {
    background-color: #1e1e1e;
    padding: 40px 50px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(255, 102, 0, 0.6);
    width: 450px;
  }

  h2 {
    text-align: center;
    margin-bottom: 35px;
    font-weight: 700;
    color: #ff6600;
    letter-spacing: 1.2px;
  }

  form {
    display: flex;
    flex-direction: column;
    gap: 25px;
  }

  .form-group {
    display: grid;
    grid-template-columns: 130px 1fr; /* fixed label width, input takes rest */
    align-items: center;
    gap: 15px;
  }

  label {
    font-weight: 600;
    color: #ff8c33;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    justify-self: end; /* right align labels */
  }

  input[type="text"],
  input[type="email"],
  input[type="password"] {
    padding: 12px 16px;
    border: 2px solid #ff6600;
    border-radius: 12px;
    background-color: #2a2a2a;
    color: #fff;
    font-size: 15px;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
    width: 100%;
  }

  input[type="text"]:focus,
  input[type="email"]:focus,
  input[type="password"]:focus {
    border-color: #ff9933;
    box-shadow: 0 0 10px #ff9933;
    outline: none;
  }

  input[type="submit"] {
    margin-top: 10px;
    background-color: #ff6600;
    border: none;
    padding: 16px 0;
    font-size: 18px;
    font-weight: 700;
    color: white;
    border-radius: 14px;
    cursor: pointer;
    letter-spacing: 1.1px;
    transition: background-color 0.3s ease;
    width: 100%;
  }

  input[type="submit"]:hover {
    background-color: #e65c00;
  }

  /* Responsive for small screens */
  @media (max-width: 500px) {
    .form-container {
      width: 90%;
      padding: 25px 30px;
    }
    .form-group {
      grid-template-columns: 1fr; /* stack label & input */
      gap: 8px;
    }
    label {
      justify-self: start;
    }
  }
</style>
</head>
<body>

<div class="form-container">
  <h2>LOGIN FORM</h2>
  <form action="/submit" method="post">
    <div class="form-group">
      <label for="name">Name</label>
      <input type="text"  name="name" placeholder="Your full name" required />
    </div>
    <div class="form-group">
      <label for="email">Email</label>
      <input type="email"  name="email" placeholder="you@example.com" required />
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <input type="password"  name="p" placeholder="Create a password" required />
    </div>
    <input type="submit" class="btn btn-primary py-3 w-100 mb-4" value="SIGN IN" name="login">
                      
  </form>
</div>

</body>
</html>
