<?php include 'index.php'?>
<?php include 'nav.php'?>
<?php include 'config.php' ?>

<form action="help.php" method="get">
    <input name="n" >
    
</form>

<?php 

$a=3;
$a=$_GET['n']; 


echo $a+4;

?>
