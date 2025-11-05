<?php include 'index.php';?>
<?php include 'nav.php';?>
<?php include 'config.php';?>





<html>
<head>



 
</head>
<body>



<!--<div class="btn btn-secondary radius-10 shadow"> 
<img src="like.svg" width="40">   Accept
<img src="smiley.svg" width="40">   Ignore
<img src="sad.svg" width="40">   Waiting
</div>
-->


    <?php
//echo hash('gost','321');
?>

<?php
//echo $_SESSION['admin'];
//echo $_SESSION['username'];
?>

<?php /*    
if(isset($_SESSION['success']))
{
    echo $_SESSION['success'];
    session_unset();
}
*/
?>


<!-- start search -->
<?php 
if(isset($_GET['search']))
{
    $data=($_GET['search']);
    $qry=mysqli_query($db , "SELECT * FROM `flowr` WHERE `name` LIKE '%$data%' ");
    if(mysqli_num_rows($qry)>0)
    {?>
    <!--<div class="container bg-light radius-10 shadow-sm p-3">-->
    <div class="row m-2 justify-content-center">
    
        <?php
        while($row = mysqli_fetch_assoc($qry))
        {
           
            ?>

<div class="card m-2" style="width: 23rem;">
  <img src=<?php echo $row['photo'] ?> class="card-img-top" alt="..." width="200" height="300">
  <div class="card-body">
    
    <h5 class="card-title text-center"><?php echo $row['name']?></h5>
    <p class="card-text"><?php echo $row['details']?></p>
    <p class="card-text ">Price: <?php echo $row['price']?></p>

    <div class="d-flex justfy-content-center">
    <a href="home.php" class="btn btn-danger m-2  w-100">back</a>
   
</div>
</div>
  </div>

            <?php
        }
        ?>
    </div>
   <!-- </div>-->
    <?php
        
    }

    else
    {
        echo "<p class='p-4 text-center text-danger container m-auto'>hech datayak nya </p>" ;
    }

    exit();
}

?>
<!--  final search  -->













<div class="container-fluid mt-5">
<div class="container">
<img src="flowerBkk.jpg" alt="Flowers in Chania" width="1300" height="500">
</div>
</div>

<?php include 'cardGet.php';?>









</body>
    </html>

    