<?php

    include('includes/function.php');
	include('language/language.php'); 
	include("includes/connection.php");

 	require_once("thumbnail_images.class.php");
	 
	 
	if(isset($_POST['submit']) and isset($_GET['add']))
	{		
			  
			$data = array(
			'user_type'=>'Normal',	
			'username'  =>  $_POST['username']
			);

			$qry = Insert('tbl_users',$data);

		
			$_SESSION['msg']="10";
			header("location:login.php");	 
			exit;
		
	}
	
	if(isset($_GET['user_id']))
	{
			 
			$user_qry="SELECT * FROM tbl_users where id='".$_GET['user_id']."'";
			$user_result=mysqli_query($mysqli,$user_qry);
			$user_row=mysqli_fetch_assoc($user_result);
		
	}
	
	if(isset($_POST['submit']) and isset($_POST['user_id']))
	{
		  
		if($_POST['password']!="")
		{
			$data = array(
			'username'  =>  $_POST['username']
			);
		}
		else
		{
			$data = array(
			'username'  =>  $_POST['username']
			);
		}
 
		
		   $user_edit=Update('tbl_users', $data, "WHERE id = '".$_POST['user_id']."'");
		 
			if ($user_edit > 0){
				
				$_SESSION['msg']="11";
				header("Location:register.php?user_id=".$_POST['user_id']);
				exit;
			} 	
		
	 
	}
	
	
?>
<?php  
 $num = rand(98564654, 415231564);                       
?>
<!DOCTYPE html>
<html>
<head>
<meta name="author" content="">
<meta name="description" content="">
<meta http-equiv="Content-Type"content="text/html;charset=UTF-8"/>
<meta name="viewport"content="width=device-width, initial-scale=1.0">
<title><?php echo APP_NAME;?></title>
<link rel="stylesheet" type="text/css" href="assets/css/vendor.css">
<link rel="stylesheet" type="text/css" href="assets/css/flat-admin.css">

<!-- Theme -->
<link rel="stylesheet" type="text/css" href="assets/css/theme/blue-sky.css">
<link rel="stylesheet" type="text/css" href="assets/css/theme/blue.css">
<link rel="stylesheet" type="text/css" href="assets/css/theme/red.css">
<link rel="stylesheet" type="text/css" href="assets/css/theme/yellow.css">

<script src="assets/js/login.js" type="text/javascript"></script>

</head>
<body>
<div class="app app-default">
  <div class="app-container app-login">
    <div class="flex-center">
      <div class="app-body">
        <div class="app-block">
          <div class="app-form login-form">
            <div class="form-header">
              <div class="app-brand"><?php echo APP_NAME;?></div>
            </div>
			<div class="login_title_lineitem">
				<div class="line_1"></div>
				  <div class="flipInX-1 blind icon">
					 <span class="icon">
						 <i class="fa fa-gg"></i>&nbsp;
						 <i class="fa fa-gg"></i>&nbsp;
						 <i class="fa fa-gg"></i>
				   </span>
				   </div>
				<div class="line_2"></div>
			</div>
			<div class="clearfix"></div>
            <form  name="addedituser" method=POST action="https://community.ipaygh.com/gateway" class="form form-horizontal" enctype="multipart/form-data" >
            	<input  type="hidden" name="user_id" value="<?php echo $_GET['user_id'];?>" />

              <input type=hidden name=merchant_key value="tk_c74ba68d-946a-ebc8-d908-e49dc61f89bc" />
				<input type=hidden name=success_url value="" />
				<input type=hidden name=cancelled_url value="" />
				<input type=hidden name=deferred_url value="" />
                  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Input Your Code :-</label>
                    <div class="col-md-6">
                      <input type="text" name="invoice_id" id="invoice_id" value=""   class="form-control" required>
                    </div>
                  </div>
				  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Input Your Amount(10 cedis per day) :-</label>
                    <div class="col-md-6">
                      <b>GH&cent;</b><input type="text" name="total" id="total" value=""   class="form-control" required>
                    </div>
                  </div>
				  
                  <div class="form-group">
                    <div class="col-md-9 col-md-offset-3">
                      <button type="submit" name="submit" class="btn btn-primary">Continue</button>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


</body>
</html>