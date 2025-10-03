<?php
 session_start();
 require_once('config/connection.php');
 if(!isset($_SESSION['id']))
 {
   header('Location:index.php');
 }
$id=$_POST['pid'];
$sql="SELECT `color` FROM `products` WHERE `id`='$id'";
$run=mysqli_query($con,$sql);
while($row=mysqli_fetch_assoc($run))
{?>
  <option value="<?php echo $row['color']; ?>"><?php echo $row['color']; ?></option>

<?php }

?>