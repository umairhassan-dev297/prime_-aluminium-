<?php
  // session_start();
  //  echo $pcode=$_GET['pcode']; die();
  // foreach( $_SESSION['carts'] as $k => $items)
  // {
  //   if($items['pcode'] == $pcode)
  //   {
  //       unset($_SESSION['carts'][$k]);

  //   }
  //   header('location:purchaseEntry.php');
  //   exit();
  // }
?>

<?php

session_start();

 $code=$_GET['pcode'];

if(isset($_SESSION['carts']))

{

    foreach($_SESSION['carts']  as $k => $item)

    {

        if($code==$item['productid'])

        {

            unset($_SESSION['carts'][$k]);

        }

    }

    header('location:purchaseEntry.php');

}





?>