<?php

session_start();

require_once('config/connection.php');

$pname=$_POST['p_name'];
$sql="SELECT qty FROM products WHERE pname='$pname'";
$run=mysqli_query($con,$sql);
while($row=mysqli_fetch_assoc($run))
{?>
 <input type="hidden" id="quty" value="<?php echo $row['qty'];?>">

<?php }


?>