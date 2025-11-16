<?php
if ($_SESSION['msg']!="") 
{ echo "<h3>".$_SESSION['msg']."</h3>";
  unset($_SESSION['msg']);
}
?>