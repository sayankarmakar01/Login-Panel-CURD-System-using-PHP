<?php
include('../include/session.php');
include('../include/config.php');
include('../include/system_connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert</title>
</head>
<body>
    <form action="index.php" method="post"  enctype="multipart/form-data">
        <fieldset>
            <legend>Insertion</legend>
            <label>Name</label><br>
            <input type="text" name="name"><br>
            <label>Contact</label><br>
            <input type="tel" name="mob"><br><br>
            <label>Address</label><br>
            <textarea name="add" id=""></textarea><br><br>
            <label>Select Image</label><br>
            <input type="file" name="pic"><br><br>
            <button name="action" value="process">Submit</button>
        </fieldset>
    </form>
    <br>
    <a href="display.php">Display</a>
</body>
</html>
<?php
if ($action=="process") 
{ $name=$_POST['name'];
  $mob=$_POST['mob'];
  $add=$_POST['add'];

  $file_name=$_FILES['pic']['name'];
  if ($file_name!="") 
  { $temp_name=date("dmY_His_").mt_rand(000,99999).$file_name;
    $target_path="pic/";
    $target_path=$target_path.$temp_name;
    $img_db_path="pic/".$temp_name;

    move_uploaded_file($_FILES['pic']['tmp_name'],$target_path);
  }
  else 
  { $img_db_path="N"; 
  }

  $qry=$mysqli->prepare("select * from student where mob=?");
  $qry->bind_param('s',$mob);
  $qry->execute();
  $qry->store_result();
  $row=$qry->num_rows;

  if($row==0)
  { $qry=$mysqli->prepare("insert into student(name,mob,address,img_url) values(?, ?, ?, ?)");
    $qry->bind_param('ssss',$name,$mob,$add,$img_db_path);
    $qry->execute();
  }
  else 
  { header('location:index.php');
  }

  header('location:display.php');
}
?>