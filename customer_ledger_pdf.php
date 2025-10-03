<?php

session_start();

 require_once('config/connection.php');
 $totaloldbalance=$totalpayments=$totalnewbalance=0;
 if(!isset($_SESSION['id']))

 {


  
   header('Location:index.php');

 }
 $customerid=$_GET['id'];
 $customer=mysqli_query($con,"SELECT `name` FROM customer_payments WHERE cid='$customerid'");
 $fetch=mysqli_fetch_assoc($customer);




 $run=mysqli_query($con,"SELECT * FROM customer_payments WHERE cid='$customerid'");
?>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.4/jspdf.min.js"></script>
<style>  
  table {  
    font-family: arial, sans-serif;  
    border-collapse: collapse;  
    width: 70%;
    margin: 0px auto;
  }
  #htmlContent{
    text-align: center;
  }  
  td, th, button {  
    border: 1px solid #dddddd;  
    text-align: left;  
    padding: 8px;  
  }  
  button {  
    border: 1px solid black;   
  } 
  tr:nth-child(even) {  
    background-color: #dddddd;  
  }  
</style>  
<div id="htmlContent">
  <h3>Customer Name:<?php echo $fetch['name'] ?></h3>  
  <table>  
    <tbody>  
    <thead>
    <tr>  
        <th>Old</th>  
        <th>New</th>  
        <th>Current</th>  
        <th>Description</th> 
         


      </tr> 
    </thead> 
      <?php
       while($row=mysqli_fetch_assoc($run))
       {?>
        <tr>
          <td><?php echo $row['oldbalance'] ?></td>
          <td><?php echo $row['payments'] ?></td>
           <td><?php echo $row['newbalance'] ?></td>
           <td><?php echo $row['description'] ?></td>



        </tr>

       <?php }

      ?>
    
     
    </tbody>  
  </table>    
</div>
<div id="editor"></div>
<center>
  <p>
    <button id="generatePDF">generate PDF</button>
  </p>
</center>
<script>
  var doc = new jsPDF();
var specialElementHandlers = {
    '#editor': function (element, renderer) {
        return true;
    }
};

//margins.left, // x coord   margins.top, { // y coord
$('#generatePDF').click(function () {
    doc.fromHTML($('#htmlContent').html(), 15, 15, {
        'width': 700,
        'elementHandlers': specialElementHandlers
    });
    doc.save('sample_file.pdf');
});
</script>
