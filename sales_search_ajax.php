<?php

 require_once('config/connection.php');



 if(isset($_POST['val']))

 {

  $search=$_POST['val'];
  $query ="SELECT * FROM sales
  WHERE id  LIKE '%".$search."%'
  OR invoice LIKE '%".$search."%' 
  OR cus_id LIKE '%".$search."%' 
  OR pcode LIKE '%".$search."%'";
  
    $result=mysqli_query($con,$query);

    if(mysqli_num_rows($result)>0)

    {

        while($row=mysqli_fetch_assoc($result))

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



    }else{

        echo"<center><h3>No Record Found</h3></center>";

    }

 }



?>