<?php
    session_start();

    if (!isset($_SESSION['username'])){ 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
 <!--    <link href="images/logo.jpg" rel="shortcut icon"> -->
    <title>Petshop Online Website</title>
	
	<!-- core CSS -->
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/animate.min.css" rel="stylesheet">
    <link href="css/prettyPhoto.css" rel="stylesheet">  
    <link href="css/main.css" rel="stylesheet">
    <link href="css/responsive.css" rel="stylesheet">

</head><!--/head-->
        
<!--*********************************************START OF NAVIGATION BAR****************************************--> 
<body>
          
      <nav class="navbar navbar-inverse" role="banner">
            <div class="container">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse"></button>
                    <a href="index.php"><h1 class="wow fadeInDown" style="margin: top 10px; color:Green;">
                        <!--      <img src="C:\Users\Asus\Desktop\pet123.jpg"  width="15% "/> --> Pet Adoption</h1></a>
                </div>
    
                <div class="collapse navbar-collapse navbar-right wow fadeInDown">
                    <ul class="nav navbar-nav">
                         <li><a href="index.php"><i class="fa fa-home"></i>Home</a></li>
                        <li ><a href="about-us.php">About Us</a></li>
                        <li class="active"><a href="available1.php">Available Animals</a></li>
                        <li><a href="contacts.php">Contacts</a></li> 
                        <?php
                        include('includes/dbconn.php');
                        $id = $_SESSION['proprietor_id'];
                        $sql = ("SELECT * FROM userinfo WHERE id='$id'");
                        $result=mysqli_query($con, $sql);
                        while ($row = mysqli_fetch_array($result))
                        {
                            $username = $row['username'];
                       	
                        }
                        ?>
                       <li class="dropdown"><a class="dropdown-toggle wow fadeInDown" data-toggle="dropdown" href="#"><?php echo $username ?><span class="caret"></span></a>    
                       <ul class="dropdown-menu">
                              <li name="logout1" class="wow fadeInDown"><a id="logoutbtn" href='<?php echo "logout_process.php?logout=1"?>'><span class="glyphicon glyphicon-share"></span> Logout</a></li>
                        </ul>
                                      
                    </ul>
                        
                        
                </div>
                
            </div><!--/.container-->
        </nav><!--/nav-->
  
		
    
<!--*********************************************START OF Availables************************************************-->

<section id="tour-packages" class="center wow fadeInDown">
    <div style="font-size:50px; font-family:verdana; font-weight:bold; color: Black; text-align:center;">
    
</div>
        <p style="text-align:center; font-family:verdana;"><br></p>
        
        <div class="container" style="height:400px;">
			<iframe src="availableframe.php" width="100%;" height="400px;" style="border-style:none;"></iframe>
            

            </div>
        </div>       
    </section>

<!--*************************************************** FOOTERS **********************************************-->
<footer id="footer" class="midnight-blue wow fadeInDown">
        <div class="container">
            <div class="row">
                <div class="col-sm-6 wow fadeInDown">
               &copy; 2022 <a target="_blank" href="#" title="#">Petshop Online Website</a>. All Rights Reserved.
                </div>
                <div class="col-sm-6">
                    <ul class="pull-right wow fadeInDown">
                        <li class="wow fadeInDown"><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
                        
                        <li class="wow fadeInDown"><a href="contacts.php"><i class="fa fa-phone"></i> Contacts</a></li>
                        <li class="wow fadeInDown"><a href="#loginModal" data-toggle="modal" data-target="#loginModal"><i class="fa fa-lock"></i> Admin</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer><!--/#footer-->
 <!----loginModal----->
<?php include('loginModal.php');?>  
<?php include('userlogin.php');?>
<?php include('logout_process.php');?>



>
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.prettyPhoto.js"></script>
    <script src="js/jquery.isotope.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/wow.min.js"></script>
</body>
</html>

<?php 

} else if(isset($_SESSION['username'])) { 

    include('includes/admin.php');

} ?>