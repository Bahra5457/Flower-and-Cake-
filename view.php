<?php include 'index.php'?>
<?php include 'nav.php'?>
<?php include 'config.php' ?>





<div class="row m-2 justify-content-center">
<?php
$postId=htmlspecialchars($_GET['postId']);
$qry=mysqli_query($db , "SELECT * FROM `flowr` WHERE `id`= '$postId' ");
while($row = mysqli_fetch_assoc($qry))
{ ?>
  
  <div class="card m-2" style="width: 23rem;">
  <img src=<?php echo $row['photo'] ?> class="card-img-top" alt="..." width="200" height="300">
  <div class="card-body">
    
    <h5 class="card-title text-center"><?php echo $row['name']?></h5>
    <p class="card-text"><?php echo $row['details']?></p>
    <p class="card-text ">Price: <?php echo $row['price']?></p>

    <div class=" d-flex justify-content-center  m-3">

    <form acton="home.php" method="POST" class="d-flex">
    
    <?php //include 'quantity.php'; ?>
    
</form>

   
</div>
<form acton="" method="POST" class="center">
<input type="text" size="4" value="1" class=" text-center " name="qty"   >
 
<button  class="btn btn-danger m-2  w-100 " name="bask">add to basket  </button>
</form>
    <div class="d-flex justfy-content-center ">
      
    <a href="home.php" class="btn btn-danger m-2  w-100">back</a>

    <?php


if(isset($_POST['bask']))
{
  $a=$_POST['qty']; 
  $pr= $row['price']; 
  $total=$a*$pr;
  echo $total;

}
?>
</div>

</div>
  </div>
<?php
}

?>

<?php

/*
if(isset($_POST['bask']))
{
  $a=$_POST['qty']; 
  echo $a;
  

}*/
?>


</div>