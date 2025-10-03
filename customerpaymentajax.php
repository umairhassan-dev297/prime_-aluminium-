<?php
session_start();

require_once('config/connection.php');

$name = $_POST['val'];
$slc = "SELECT * FROM customers WHERE cname='$name' AND `status`=1";
$run = mysqli_query($con, $slc);
while($arr=mysqli_fetch_assoc($run))
{?>
      <!-- <div class="mt-1 col-6">

                        <label for="companyCity" class="form-label text-dark ps-1">City:</label>

                        <input type="text" class="form-control" id="city" name="city" /> </div> -->
                     <div class="mt-1 col-6">

                        <label for="companyId" class="form-label text-dark ps-1">Customer ID:</label>

                        <input type="text" class="form-control"value="<?php echo $arr['cid'];?>" id="cid" name="cid" /> </div> 
                      <div class="mt-1 col-6">

                        <label for="balance" class="form-label text-dark ps-1">Balance:</label>

                        <input  type="text" id="balance" name="balance" value="<?php echo $arr['balance'];?>" class="form-control" id="oldbalance" name="oldbalance" /> </div>
                        <div class="mt-1 col-6">

                        <label for="companyId" class="form-label text-dark ps-1">New Payment:</label>

                        <input required type="text" class="form-control" id="payment" name="payment" /> </div>
                        
                          <!-- <div class="mt-1 col-6">

                        <label for="companyId" class="form-label text-dark ps-1">New Balance:</label>

                        <input required type="text" class="form-control" id="newbalance" name="newbalance" /> </div> -->
                         <div class="mt-1 col-6">

                        <label for="companyId" class="form-label text-dark ps-1">Enter Date:</label>

                        <input required type="date" class="form-control" value="<?php echo date('Y-m-d');?>" id="date" name="date" /> </div>
           <div class="mt-1 col-6">

                        <label for="companyId" class="form-label text-dark ps-1">Description</label>
                        <textarea id=""  class="form-control" name="description" rows="4" cols="50"></textarea>


                      </div>

                       
                       <center>
                       <button type="submit" name="btn" class="btn btn form-btn mt-3"> Submit Record </button>
                       </center>

                   

                        
                   

                     
  
<?php }



?>
<script>
    $(document).ready(function(){
       newbalance=0;
        var balance=$('#balance').val();
        
        // console.log(balance);
        $('#payment').keyup(function(){
            var payment=$('#payment').val();
             newbalance=balance+payment;
           $('#newbalance').val(newbalance);
        });

    
    
    });
    
</script>