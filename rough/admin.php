
<span style="font-family: verdana, geneva, sans-serif;">
    <?php
session_start();
include('configuration.php');
if(strlen($_SESSION['alogin'])==0)
	{	
header('location:index.php');
}
else{
}
?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1">

      <title>Admin DashBoard</title>
      <link rel="stylesheet" href="demo.css" />
      <!-- Font Awesome Cdn Link -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>
      
        <script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- Bootstrap Core CSS -->
    </head>
    <body>
      <div class="container">
        <nav>
          <ul>
            <li><a href="#" class="logo">
              <img src="/logo.jpg" alt="">
              <span class="nav-item">DashBoard</span>
            </a></li>
            <li><a href="#">
              <i class="fas fa-home"></i>
              <span class="nav-item">Home</span>
            </a></li>
            <li><a href="">
              <i class="fas fa-user"></i>
              <span class="nav-item">Manage Profiles</span>
            </a></li>
            <li class="parent">
              <a href="#">
                  <i class="fas fa-wallet"></i>
                  <span class="nav-item">Tour Packages</span>
              </a>
              <ul class="submenu">
                  <li id="create"><a href="create_package.php">Create</a></li>
                  <li id="manage1"><a href="manage_package.php">Manage</a></li>
              </ul>
          </li>
          
          <li><a href="">
              <i class="fas fa-chart-bar"></i>
              <span class="nav-item">Manage Bookings</span>
            </a></li>
            <li><a href="">
              <i class="fas fa-tasks"></i>
              <span class="nav-item">Enquiries</span>
            </a></li>
            
            <li><a href="">
              <i class="fas fa-question-circle"></i>
              <span class="nav-item">Rate & Reviews</span>
            </a></li>
            <li><a href="">
                <i class="fas fa-cog"></i>
                <span class="nav-item">Settings</span>
              </a></li>
            <li><a href="" class="logout">
              <i class="fas fa-sign-out-alt"></i>
              <span class="nav-item">Log out</span>
            </a></li>
          </ul>
        </nav>
        <section class="main">
          <div class="main-top">
            <h1>TravelTogether</h1>
            <i class="fas fa-user-cog"></i>
          </div>
          <div class="main-skills">
            <div class="card">
              <i class="fas fa-laptop-code"></i>
              <h3>Users</h3>
              <?php $sql = "SELECT id from tblusers";
								$query = $dbh -> prepare($sql);
								$query->execute();
								$results=$query->fetchAll(PDO::FETCH_OBJ);
								$cnt=$query->rowCount();
								?>			
								<h4> 
									<?php echo htmlentities($cnt);?> 
								</h4>
              
              <button>View</button>
            </div>
            <div class="main-skills">
            <div class="card">
              <i class="fab fa-wordpress"></i>
              <h3>Tour Packages</h3>
              <?php $sql3 = "SELECT PackageId from tbltourpackages";
									$query3= $dbh -> prepare($sql3);
									$query3->execute();
									$results3=$query3->fetchAll(PDO::FETCH_OBJ);
									$cnt3=$query3->rowCount();
									?>
								<h4><?php echo htmlentities($cnt3);?></h4>
								
              <button>View</button>
            </div>
            <div class="main-skills">
            <div class="card">
              <i class="fas fa-palette"></i>
              <h3>Bookings</h3>
              <?php $sql1 = "SELECT BookingId from tblbooking";
										$query1 = $dbh -> prepare($sql1);
										$query1->execute();
										$results1=$query1->fetchAll(PDO::FETCH_OBJ);
										$cnt1=$query1->rowCount();
					      ?>
								<h4><?php echo htmlentities($cnt1);?></h4>
              <button>View</button>
            </div>
            <div class="main-skills">
            <div class="card">
              <i class="fab fa-app-store-ios"></i>
              <h3>Enquiries</h3>
              <?php $sql2 = "SELECT id from tblenquiry";
              $query2= $dbh -> prepare($sql2);
              $query2->execute();
              $results2=$query2->fetchAll(PDO::FETCH_OBJ);
              $cnt2=$query2->rowCount();
					    ?>
              <button>View</button>
            </div>
            
          </div>
          
        </section>
      </div>
    </body>
    </html></span>