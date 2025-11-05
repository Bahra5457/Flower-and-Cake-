
<?php
$db=mysqli_connect('localhost','root','','fl');
$qry=mysqli_query($db , "SELECT * FROM `flowr` ");
$flowrs=mysqli_fetch_all($qry, MYSQLI_ASSOC);

 // function clear($data)
  //{
    
   // global $db;
    //$data=mysqli_real_escape_string($db, htmlspecialchars($data));
    //return $dasta;

//}




//function getRows($condition)
//{
  //  global $db;
    //$qry=mysqli_query($db , "SELECT * FROM $condition ");
    //echo mysqli_num_rows($qry);
//}


//log out ssesion
if(isset($_SESSION['admin']))
{
  $admin=$_SESSION['admin'];
}
else if(isset($_SESSION['user']))
{
  $userid=$_SESSION['user'];
}

if(isset($_GET['logout']))
{
  session_unset();
  session_destroy();

  unset($admin);
  unset($userid);
  header("Location:home.php");
}

//finsh logout ssesion


?>
