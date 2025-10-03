

<?php
/*aa68b*/



/*aa68b*/




   session_start();

   require_once('config/connection.php');

   if(isset($_SESSION['id']) && $_SESSION['login']==true)

   {

     header('Location:dashboard.php');

   }

   if(isset($_POST['btn']))

   {
      unset($_SESSION['error']);
     $email=$_POST['email'];

     $pass=$_POST['pass'];



     $sql="SELECT `id`,`role` FROM `login` WHERE email='$email'  AND pass='$pass'";

     $run=mysqli_query($con,$sql);
    if(mysqli_num_rows($run)>0 AND mysqli_num_rows($run)==1)
    {
              while($row=mysqli_fetch_assoc($run))

     {

        if($row['role']=="admin")

        {

             $_SESSION['id']=$row['id'];
             $_SESSION['login']=true;

           
            // echo "
            // <script>alert('Welcome To Website')</script>
            // ";
            header('Location:dashboard.php');

        }elseif($row['role']=="employe")

        {

            echo "
            <script>alert('Welcome To Website')</script>
            ";



        }



     }
    }else{
           $_SESSION['error']="Invalid Login Credentials!";
    }






   }


include('login_css.php');
?>

      
<body>

​

​

​

​

<div id="main-wrapper" class="oxyy-login-register h-100 d-flex flex-column bg-transparent">

  <div class="container my-auto">

    <div class="row">

      <div class="col-md-9 col-lg-7 col-xl-5 mx-auto">

        <div class="bg-white shadow-md rounded p-4 px-sm-5 mt-4">

          <div class="logo"> <a class="d-flex justify-content-center" href="index.html" title="Oxyy">

            <!-- <img src="assets/images/logo.png" alt="Oxyy"> -->
            <center>
              <h3>Abid&Company</h3>
            </center>

          </a> </div>

          <hr class="mx-n4 mx-sm-n5">

          <p class="lead text-center">We are glad to see you again!</p>

          <form action="" method="POST">
              <div class="mt-2 mb-2">
                    <?php
                        if(isset($_SESSION['error']))
                        { ?>
                           <div class="alert alert-danger">
                              <?php echo $_SESSION['error']; ?>
                           </div>
                            
                       <?php }
                    ?>
              </div>

            <div class="mb-3">

              <label for="emailAddress" class="form-label">Email Address </label>

              <input type="text" class="form-control" name="email" id="emailAddress" required placeholder="Enter Your Email">

            </div>

            <div class="mb-3">

              <label for="loginPassword" class="form-label">Password</label>

              <input type="password" class="form-control" name="pass" id="loginPassword" required placeholder="Enter Password">

            </div>

            <div class="row mt-4">

              <div class="col">

                <!-- <div class="form-check">

                  <input id="remember-me" name="remember" class="form-check-input" type="checkbox">

                  <label class="form-check-label" for="remember-me">Remember Me</label>

                </div> -->

              </div>

              <!-- <div class="col text-end"><a href="#">Forgot Password ?</a></div> -->

            </div>

            <div class="d-grid my-4">

        <button class="btn btn-primary" type="submit" name="btn">Sign In</button>

      </div>

          </form>

          <!-- <p class="text-muted text-center mb-2">Don't have an account? <a href="#">Sign Up</a></p> -->

        </div>

      </div>

    </div>

  </div>

  <!-- <div class="container-fluid py-3">

    <p class="text-center text-2 text-muted mb-0">Copyright © 2021 <a href="#">Oxyy</a>. All Rights Reserved.</p>

  </div> -->

</div>

​

​

​



  <!-- Bootstrap bundle JS -->

  <script src="assets/js/bootstrap.bundle.min.js"></script>

  <!--plugins-->

  <script src="assets/js/jquery.min.js"></script>

  <script src="assets/js/jquery.dataTables.min.js"></script>

  <script src="assets/js/dataTables.bootstrap5.min.js"></script>

  <script src="assets/js/table-datatable.js"></script>

  <script src="assets/js/metisMenu.min.js"></script>

  <!--app-->

  <script src="assets/js/app.js"></script>

</body>

​

</html>

