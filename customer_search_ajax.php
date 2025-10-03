<?php
 require_once('config/connection.php');

 if(isset($_POST['val']))
 {
   $search=$_POST['val'];
   $query ="SELECT * FROM `customers`
   WHERE id  LIKE '%".$search."%'
   OR cid LIKE '%".$search."%' 
   OR cname LIKE '%".$search."%' 
   OR ccity LIKE '%".$search."%' 
  
 
   OR `date` LIKE '%".$search."%'";
    $result=mysqli_query($con,$query);
    if(mysqli_num_rows($result)>0)
    {
        while($row=mysqli_fetch_assoc($result))
        {?>
        <tr>
        <td><?php echo $row['cid'];?></td>

<td><?php echo $row['cname'];?></td>

<td><?php echo $row['ccity'];?></td>



<td><?php echo $row['date'];?></td>

<td>

  <a  href="update_customer.php?upd=<?php echo $row['id'];?>" id="click"   class="text-info"><i class="bi bi-pencil-fill"></i></a> 

  <a href="customers.php?del=<?php echo $row['id'];?>" class="text-danger" ><i class="bi bi-trash-fill"></i></a>

</td>

                     </tr>

        <?php }

    }else{
        echo"<center><h3>No Record Found</h3></center>";
    }
 }

?>