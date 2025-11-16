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
    <title>Edit</title>
</head>
<body>
    <?php
        $id=$_GET['id'];
        $qry=$mysqli->prepare("select name, mob, address, img_url from student where id=?");
        $qry->bind_param('s',$id);
        $qry->execute();
        $qry->bind_result($name, $mob, $address, $img_url);
        $qry->fetch();
        $qry->close();
    ?>
    <form action="edit.php?id=<?php echo $id; ?>" method="post"  enctype="multipart/form-data">
        <fieldset>
            <img width="200px" src="<?php echo $img_url;?>"><br><br>
            <legend>Edit</legend>
            <label>Name</label><br>
            <input type="text" name="name" value="<?php echo $name;?>"><br>
            <label>Contact</label><br>
            <input type="tel" name="mob" value="<?php echo $mob;?>"><br><br>
            <label>Address</label><br>
            <textarea name="add" id=""><?php echo $address;?></textarea><br><br>
            <label>Select Image</label><br>
            <input type="file" name="pic"><br><br>
            <button name="action" value="process">Update</button>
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
  $id=$_GET['id'];

  $file_name=$_FILES['pic']['name'];
  if ($file_name!="") 
  { $temp_name=date("dmY_His_").mt_rand(000,99999).$file_name;
    $target_path="pic/";
    $target_path=$target_path.$temp_name;
    $img_db_path="pic/".$temp_name;

    move_uploaded_file($_FILES['pic']['tmp_name'],$target_path);
  }
  else 
  { $qry=$mysqli->prepare("select img_url from student where id=?");
    $qry->bind_param('s',$id);
    $qry->execute();
    $qry->bind_result($img_url);
    $qry->fetch();
    $qry->close();
    $img_db_path=$img_url; 
  }

  $qry=$mysqli->prepare("select * from student where mob=? and id!=?");
  $qry->bind_param('ss',$mob,$id);
  $qry->execute();
  $qry->store_result();
  $row=$qry->num_rows;

  if($row==0)
  { $qry=$mysqli->prepare("update student set name=?,mob=?,address=?,img_url=? where id=?");
    $qry->bind_param('sssss',$name,$mob,$add,$img_db_path,$id);
    $qry->execute();
  }
  else 
  { header('location:edit.php');
  }

  header('location:display.php');
}
?>