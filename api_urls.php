<?php include("includes/header.php");

$file_path = 'http://'.$_SERVER['SERVER_NAME'] . dirname($_SERVER['REQUEST_URI']).'/';
?>
<div class="row">
      <div class="col-sm-12 col-xs-12">
     	 	<div class="card">
		        <div class="card-header">
		          Example API urls
		        </div>
       			    <div class="card-body no-padding">
         		
         			 <pre><code class="html"><b>Latest Job</b><br><?php echo $file_path."api.php?latest"?><br><br><b>Category List</b><br><?php echo $file_path."api.php?cat_list"?><br><br><b>Jobs by Cat ID</b><br><?php echo $file_path."api.php?cat_id=1"?><br><br><b>Jobs Search</b><br><?php echo $file_path."api.php?job_search=Information"?><br><br><b>Single Job</b><br><?php echo $file_path."api.php?job_id=2"?><br><br><b>App Details</b><br><?php echo $file_path."api.php"?><br><br><b>User Register</b><br><?php echo $file_path."user_register_api.php?name=john&email=john@gmail.com&password=123456&phone=1234567891"?><br><br><b>User FB Register</b><br><?php echo $file_path."user_register_fb_api.php?name=kuldip&email=kuldip@viaviweb.com&fb_id=12345678"?><br><br><b>User Login</b><br><?php echo $file_path."user_login_api.php?email=john@gmail.com&password=123456"?><br><br><b>User Profile</b><br><?php echo $file_path."user_profile_api.php?id=2"?><br><br><b>User Profile Update</b><br><?php echo $file_path."user_profile_update_api.php?user_id=2&name=john&email=john@gmail.com&password=123456&phone=1234567891&city=rajkot&address=test"?><br><br><b>Forgot Password</b><br><?php echo $file_path."user_forgot_pass_api.php?email=john@gmail.com"?><br><br><b>Apply Job</b><br><?php echo $file_path."apply_job_api.php?user_id=1&job_id=2"?></code></pre>
       		
       				</div>
          	</div>
        </div>
</div>
    <br/>
    <div class="clearfix"></div>
        
<?php include("includes/footer.php");?>       
