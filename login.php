<?php include 'nav.php';?>
<?php include 'index.php';?>
<?php include 'config.php';?>



<?php 
if(isset($_POST['userlogin'] ))
{
  
   $username=htmlspecialchars($_POST['username']);
   $password=htmlspecialchars($_POST['password']);
   
   

   if(empty($username)||empty($password) )
   {
    echo "batala";    
   }

   else
   {
    //$password=hash('gost',$password);
    $qry=mysqli_query($db , "SELECT * FROM `user` WHERE `username`='$username' AND `password`='$password'");
   // echo mysqli_num_rows($qry);
   if(mysqli_num_rows($qry)==1)
   {
    while($row=mysqli_fetch_assoc($qry))
    {
     $_SESSION['user']=htmlspecialchars($row['id']);;
     $_SESSION['username']=htmlspecialchars($row['username']);
    }
    header("Location:home.php");
    
   }
   else
   {
    header("Location:login.php");
   }

   }
}









if(isset($_POST['adminlogin'] ))
{
  
   $username=htmlspecialchars($_POST['username']);
   $password=htmlspecialchars($_POST['password']);
   
   

   if(empty($username)||empty($password) )
   {
    echo "batala";    
   }

   else
   {
    $password=hash('gost',$password);
    $qry=mysqli_query($db , "SELECT * FROM `admin` WHERE `username`='$username' AND `password`='$password'");
   // echo mysqli_num_rows($qry);
   if(mysqli_num_rows($qry)==1)
   {
    while($row=mysqli_fetch_assoc($qry))
    {
     $_SESSION['admin']=htmlspecialchars($row['id']);;
     $_SESSION['username']=htmlspecialchars($row['username']);
    }
    header("Location:home.php");
    
   }
   else
   {
    header("Location:login.php");
   }

   }
}



?>




<div class="container text-center mt-4 bg-light p-4" >
<h3 style="margin-right:200px">&nbsp  &nbsp  &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp Sign up &nbsp &nbsp &nbsp   Sign in</h3>
<img src="user.png" id="user" class="userbtn m-3" width="100" alt="">
<img src="admen.png" id="company" class="companybtn m-3" width="130" alt="">
<div class="row justify-content-center">

<?php
$i=0;

while($i<=1)
{
?>
<form action="login.php" method="POST" class="d-none 
<?php if($i==0)
{
    echo 'user';
} 
else{
    echo'company';
    } ?>

m-2 col-lg-5 col-sm bg-white p-4 radius-10 shadow -sm ">
<input type="text" name="username" placeholder="Username" class="form-control form-control-lg radius-10 mt-2"> 
<input type="text" name="password" placeholder="Password" class="form-control form-control-lg radius-10 mt-2"> 
<button  <?php 
if($i==0){
    echo 'name="userlogin"';
 } 

else{
    echo 'name="adminlogin"';
}

?>
class="btn 
<?php if($i==0) 
{
    echo'btn-primary';
}   
else
{
         echo 'btn-warning'; 
}?>
 btn-primary w-100 mt-3" radius-10>Login</button>
</form>


<?php 
$i++;
}
?>

<script>

$(document).ready(function(){ 

    $(".userbtn").on("click",function(){
        $(".user").removeClass('d-none');
        $(".company").addClass('d-none');
    })

    $(".companybtn").on("click",function(){
        $(".company").removeClass('d-none');
        $(".user").addClass('d-none');
    })

    console.log('hiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiii');

})

</script>


</div>
</div>
