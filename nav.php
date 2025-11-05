<!DOCTYPE html>
<html lang="en">
<head>

</head>
<body>

<nav class="navbar navbar-expand-sm navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand"><img src="logo.png" width="40"></a>
   
    <div class="collapse navbar-collapse" id="mynavbar">
      <ul class="navbar-nav me-auto">

      <li class="nav-item">
          <a class="nav-link" href="home.php">Home</a>
        </li>

        <li class="nav-item">  
          <a class="nav-link" href="aboutUs.php">About Us</a>
        </li>

        <!-- <li class="nav-item">  
          <a class="nav-link" href="help.php">Help</a>
        </li> -->

        <?php
    if(isset($admin))
    {
      ?>
        <li class="nav-item">  
          <a class="nav-link" href="vesetor.php">Vestors</a>
        </li>

        <?php
    }
      ?>
      
        <li class="nav-item">
          <a class="nav-link" href="login.php">login</a>
        </li>
 
        
          <?php  if(isset($_SESSION['admin'])|| isset($_SESSION['user']))  {
          echo ' <li class="nav-item">
          <a class="text-danger nav-link" href="?logout">logout</a>
        </li>';
          }
            ?>
        

      </ul>


      

      <form class="d-flex" action ="<?php echo $_SERVER['PHP_SELF']   ?>" method="GET">
        <input name="search" class="form-control me-2" type="text" placeholder="Search">
        <button  class="btn btn-success" type="button">Search</button>
      </form>
    </div>
  </div>
  <!--<h6>viewer: <?php //getRows(`visitors`);    ?></h6>-->

  
</nav>



</body>
</html>


