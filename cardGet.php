<?php include 'config.php';?>
<?php include 'delete.php';?>

<?php include 'insert.php';?>




<div class="row m-5 p-2 "  >
<?php

foreach($flowrs as $flowr)
{

?>

<?php include 'update.php';?>



<div class="card m-2" style="width: 18rem;">
  <img src="<?php echo $flowr['photo'];  ?>" class="card-img-top" alt="..." width="200" height="300">
  <div class="card-body">
    
    <h5 class="card-title text-center"><?php  echo $flowr['name']; ?></h5>
    <p class="card-text"><?php echo $flowr['price'];?></p>

    <div class="d-flex justfy-content-center">

    <?php
    if(isset($admin))
    {
      ?>
    <a href="home.php?deleteee=<?php echo $flowr['id'];?>" class="btn btn-danger m-2">Delete</a>
    <?php }   ?>


    

    <a href="view.php?postId=<?php echo $flowr['id'];?>" class=" btn btn-dark  m-2">view</a>

    

</div>
<?php
    if(isset($admin))
    {
      ?>
<span data-bs-toggle="modal" data-bs-target="#post<?php echo $flowr['id'];  ?>"> <img src="edit.png" width="20"> </span>
<?php }   ?>
</div>
  </div>


  <?php } ?>

</div>