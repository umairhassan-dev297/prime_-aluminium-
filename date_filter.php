<?php
       session_start();

       require_once('config/connection.php');
       $date1=$_POST['date1'];
       $date2=$_POST['date2'];
       $cid=$_POST['cid'];

       $sql="SELECT * FROM sales WHERE `date` BETWEEN $date1 AND $date2 AND cid='$cid'";
       $run=mysqli_query($con,$sql);
       while($row=mysqli_fetch_assoc($run))
       {?>
          <tr>

<td><?php echo $row['invoice'];?></td>

<td><?php echo $row['com_id'];?></td>

<td><?php echo $row['cus_id'];?></td>

<td><?php echo $row['pcode'];?></td>

<td><?php echo $row['color'];?></td>
<td><?php echo $row['size'];?></td>
<td><?php echo $row['rack'];?></td>
<td><?php echo $row['qty'];?></td>
<td><?php echo $row['feets'];?></td>
<td><?php echo $row['price'];?></td>
<td><?php echo $row['age'];?></td>
<td><?php echo $row['discount'];?></td>
<td><?php echo $row['amount'];?></td>


<td><?php echo $row['date'];?></td>

<td>

  <!-- <a  href="update_product.php?upd=" id="click"   class="text-info"><i class="bi bi-pencil-fill"></i></a>  -->

  <a href="sales.php?del=<?php echo $row['id'];?>" class="text-danger" ><i class="bi bi-trash-fill"></i></a>

</td>

</tr>


       <?php }


?>