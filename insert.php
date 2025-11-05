
<?php include 'config.php';?>

<?php

 if(isset($_POST['submit'] ))
 {
    $id=htmlspecialchars($_POST['id']);
    $name=mysqli_real_escape_string($db, htmlspecialchars($_POST['name']));  
    $details=mysqli_real_escape_string($db, htmlspecialchars($_POST['details']));  
    $photo=htmlspecialchars($_POST['file']);
    $prise=htmlspecialchars($_POST['prise']);
    //$prise=clear($_POST['prise']);

    if(empty($id)||empty($name)||empty($photo)||empty($prise))
    {
        $errors['result']="tkaya prebkawa";
    }

    else
    {
        $qry=mysqli_query($db , "INSERT INTO `flowr` (`id`, `name` , `details`, `photo`, `price`) VALUES ('$id', ' $name', ' $details', '$photo', '$prise') ");
        header("Location:home.php");
    }

 }

?>


<?php  if(isset($admin))
    {
      ?>
<div class="col-5 bg-white p-3 m-auto radius-10 shadow">
   
<?php  if(isset($_POST['submit'] )){ ?>
<p class=" text-center text-danger"><?php echo  $errors['result'];?></p><?php } ?>
<form acton="home.php" method="POST">


    <input type="text" name="id" class="form-control mt-2" placeholder="id">
    <input type="text" name="name" class="form-control mt-2" placeholder="name">
    <input type="file" name="file" class="form-control mt-2" placeholder="photo">
    <input type="text" name="prise" class="form-control mt-2" placeholder="prise">
    <input type="text" name="details" class="form-control mt-2" placeholder="details">
    <button name="submit" class="btn btn-danger mt-2 w-100">Add</button>
<?php }   ?>
</form>
</div>