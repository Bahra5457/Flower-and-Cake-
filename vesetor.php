<?php include 'index.php';?>
<?php include 'nav.php';?>
<?php include 'config.php';?>


<br><br>
<div class=' text-center'  >
<h3>vesetor</h3>
<?php

$ip=$_SERVER['REMOTE_ADDR'];
echo $ip;
$qry=mysqli_query($db , "SELECT * FROM `visitors` WHERE `ip`='$ip' ");

if(mysqli_num_rows($qry)==0)
{
    $qry=mysqli_query($db , "INSERT INTO `visitors` (`ip`) VALUES ('$ip') ");
}

?>
</div>

