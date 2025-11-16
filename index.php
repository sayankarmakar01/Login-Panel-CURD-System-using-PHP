<?php
include('include/config.php');
include('include/system_connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form action="index.php" method="post">
        <?php
            include('include/msg.php');
        ?>
        <fieldset>
            <legend>Please enter valid credential</legend>
            <label>Username</label><br>
            <input type="text" name="username"><br>
            <label>Password</label><br>
            <input type="password" name="pass"><br><br>
            <button name="action" value="process">Login</button>
        </fieldset>
    </form>
</body>
</html>
<?php
if ($action=="process") 
{ $username=$_POST['username'];
  $password=base64_encode($_POST['pass']);

  $i=0;
  $qry=$mysqli->prepare("select id from user where username=? and password=?");
  $qry->bind_param('ss',$username,$password);
  $qry->execute();
  $qry->bind_result($id);
  while ($qry->fetch()) 
  { $i++;
    $id=$id;
  }

  if ($i>0) 
  { $_SESSION['user_id']=$id;
    header('location:crud');
  }
  else 
  { $_SESSION['msg']="Invalid Username or Password";
    header('location:index.php');
  }
}