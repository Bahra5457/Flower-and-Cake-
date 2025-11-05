<?php include 'config.php';?>

<?php

 if(isset($_POST['Update'] )&& isset($admin))
 {
    $id=htmlspecialchars($_POST['id']);
    $name=mysqli_real_escape_string($db, htmlspecialchars($_POST['name']));  
    $details=mysqli_real_escape_string($db, htmlspecialchars($_POST['details']));  
    $photo=htmlspecialchars($_POST['photo']);
    $prise=htmlspecialchars($_POST['prise']);
    //$prise=clear($_POST['prise']);


    
        $qry=mysqli_query($db , "UPDATE`flowr` SET `name`= ' $name' , `details`=' $details', `photo`='$photo', `price`='$prise'  WHERE `id`='$id'");

        if($qry)
        {
        header("Location:home.php?success");
        }

 }

?>


<!-- Modal -->
<div class="modal fade" id="post<?php echo $flowr['id'];  ?>"  tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-body text-center">
        <form action="home.php" method="POST">
        <input type="text" name="id" class="form-control form-control-lg mt-2" value="<?php  echo $flowr['id']; ?>" placeholder="id" hidden>
      <input type="text" name="name" class="form-control form-control-lg mt-2" value="<?php  echo $flowr['name']; ?>" placeholder="name">
      <input type="text" name="details" class="form-control form-control-lg mt-2" value="<?php  echo $flowr['details']; ?>" placeholder="details">
      <input type="file" name="photo" class="form-control form-control-lg mt-2" value="<?php  echo $flowr['photo']; ?>" placeholder="photo">
      <input type="text" name="prise" class="form-control form-control-lg mt-2" value="<?php  echo $flowr['price']; ?>" placeholder="prise">

      <button name="Update" class="btn btn-warning btn-lg mt-2 w-25">Update</button>
        <button type="button" class="btn btn-primary btn-lg mt-2 w-25" data-bs-dismiss="modal">Close</button>
        
      </form>
      </div>
      
      
    </div>
  </div>
</div>


<!-- finish modal -->



