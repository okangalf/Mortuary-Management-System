<?php include("includes/header.php");

$qry_cat="SELECT COUNT(*) as num FROM tbl_users";
$total_category= mysqli_fetch_array(mysqli_query($mysqli,$qry_cat));
$total_category = $total_category['num'];

$qry_jobs="SELECT COUNT(*) as num FROM tbl_corps";
$total_jobs = mysqli_fetch_array(mysqli_query($mysqli,$qry_jobs));
$total_jobs = $total_jobs['num'];

 

?>       


       
    <div class="row">
      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12"> <a href="manage_users.php" class="card card-banner card-green-light">
        <div class="card-body"> <i class="icon fa fa-sitemap fa-4x"></i>
          <div class="content">
            <div class="title">Available Beds</div>
            <div class="value"><span class="sign"></span><?php echo $total_category;?></div>
          </div>
        </div>
        </a> 
        </div>
         
     
    </div>

        
<?php include("includes/footer.php");?>       
