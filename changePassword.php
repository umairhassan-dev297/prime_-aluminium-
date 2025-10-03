<?php

    session_start();

    require_once('config/connection.php');

    if(!isset($_SESSION['id']))

    {

      header('Location:index.php');

    }

     $login=mysqli_query($con,"SELECT * FROM `login` WHERE `role`='admin' LIMIT 1 ");

   
?>





<!doctype html>

<html lang="en" class="light-theme">



<?php require_once('header.php');?>


<body>

  <!--start wrapper-->

  <div class="wrapper">

    <!--start top header-->

    <?php 

         include('sidebar/sidebar.php');



     ?>

      <div class="site-main-design full-show">

        <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>

          <!-- <input type="text" class="form-control rounded-0 border-0" placeholder="Search For Client">  -->
          <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>

        <div class="row">

          <div class="col-lg-12">

            <!-- Row-1 -->

            <div class="row d-flex justify-content-between">

              <div class="formWrapper p-2">
                 <?php
                  while($row=mysqli_fetch_assoc($login))
                   { ?>
                    
                  

                <div class="formdetails">

                  <h3 class="heading text-center">Change Password</h3>
                 
              
                <div class="width-50">
                     <div class="container-fluid">
                         <p id="error" class="text-light rounded " style="background-color: #c72938; width:fit-content"></p>
                     </div>
                  <form method="POST">

                    <div class="row d-flex">

                      
                    <div class="mt-1 col-6">

                        <label for="companyId" class="form-label text-light ps-1">Your UserName</label>

                        <input type="text" class="form-control" value="<?php echo $row['username'];?>" id="username" name="username" />
                        </div>
                      <div class="mt-1 col-6">

                        <label for="companyId" class="form-label text-light ps-1">Your Email</label>

                        <input type="text" class="form-control" value="<?php echo $row['email']; ?>" id="email" name="email" />
                        </div>

                      <div class="mt-1 col-6">

                        <label for="companyName" class="form-label text-light mt-3 ps-1">Your Password</label>

                        <input type="text" class="form-control" value="<?php echo $row['pass']; ?>" id="pass" name="pass" /> 
                        </div>
                       
                    <div class="text-center mt-3">

                         <button type="submit" class="btn btn form-btn" id="btn" name="btn"> Update Password </button>

                      </div>

                  </form>
                  </div>

                </div>
                <?php } ?>

              </div>

            </div>

          </div>

        </div>

      </div>

    </main>




  <?php include('footer.php');?>

  <script>
    $(document).ready(function(){
      $('#btn').click(function(){
        var username=$('#username').val();
        var email=$('#email').val();
        var password=$('#pasword').val();
        if(username=='' || email=='' || password=='')
        {
            $('#error').html('Please Enter Username,Email & Password');
            return false;
        }

      });


    });
  </script>

</body>



</html>

<?php
  if(isset($_POST['btn']))
   {
    $username=$_POST['username'];
    $email=$_POST['email'];
    $pass=$_POST['pass'];
       if(mysqli_query($con,"UPDATE `login` SET username='$username',email='$email',pass='$pass'"))
       {
         echo "<script>alert('Your login details Updated Successfully')</script>";
         echo "<script>window.location.href='changePassword.php'</script>";
       }
   }

?>