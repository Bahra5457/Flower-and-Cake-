
<?php include 'config.php';?>


<?php if(isset($_GET['deleteee']) && isset($admin) )
{
$id=htmlspecialchars($_GET['deleteee']);
$qry=mysqli_query($db , "DELETE FROM `flowr` WHERE `id` = '$id'");
if($qry)
{
    header("Location:home.php");
}
}
?>