<?php

 require_once('config/connection.php');



 if(isset($_POST['val']))

 {

  $search=$_POST['val'];
  $query ="SELECT * FROM products
  WHERE id  LIKE '%".$search."%'
  OR pid LIKE '%".$search."%' 
  OR pname LIKE '%".$search."%' 
  OR color LIKE '%".$search."%' 
  OR size LIKE '%".$search."%' 
  OR pprice LIKE '%".$search."%' 
  OR sprice LIKE '%".$search."%' 
  OR `date` LIKE '%".$search."%'";
  
    $result=mysqli_query($con,$query);

    if(mysqli_num_rows($result)>0)

    {

        while($row=mysqli_fetch_assoc($result))

        {?>

        <tr>

                        <td><?php echo $row['pid'];?></td>

                        <td><?php echo $row['pname'];?></td>

                        <td><?php echo $row['color'];?></td>

                        <td><?php echo $row['size'];?></td>

                        <td><?php echo $row['pprice'];?></td>

                        <td><?php echo $row['sprice'];?></td>

                        <td><?php echo $row['date'];?></td>

                       <td>

                          <a  href="update_product.php?upd=<?php echo $row['id'];?>" id="click"   class="text-info"><i class="bi bi-pencil-fill"></i></a> 

                          <a href="products.php?del=<?php echo $row['id'];?>" class="text-danger" ><i class="bi bi-trash-fill"></i></a>

                       </td>

                     </tr>



        <?php }



    }else{

        echo"<center><h3>No Record Found</h3></center>";

    }

 }



?>