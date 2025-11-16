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
   <table border=1>
        <tr>
            <td>Sl no</td>
            <td>Photo</td>
            <td>Name</td>
            <td>Contact</td>
            <td>Address</td>
            <td>Action</td>
        </tr>
        <?php
            $qry=$mysqli->prepare("select id, name, mob, address, img_url from student order by id");
            $qry->execute();
            $qry->bind_result($id, $name, $mob, $address, $img_url);
            while ($qry->fetch()) 
            { $i++;
              ?>
                <tr>
                    <td><?php echo $i;?></td>
                    <td><img width="100px" src="<?php echo $img_url;?>"></td>
                    <td><?php echo $name;?></td>
                    <td><?php echo $mob;?></td>
                    <td><?php echo $address;?></td>
                    <td><a href="edit.php?id=<?php echo $id; ?>">Edit</a><br><a href="display.php?action=delete&id=<?php echo $id; ?>">Delete</a></td>
                </tr>
              <?php
            }
        ?>
   </table>
   <a href="index.php">Insert</a><br><br>
   <a href="logout.php">Logout</a>
</body>
</html>
<?php
if($action=="delete")
{ $id=$_GET['id'];

  $qry=$mysqli->prepare("delete from student where id=?");
  $qry->bind_param('s',$id);
  $qry->execute();
  
  header("location:display.php");
}
?>