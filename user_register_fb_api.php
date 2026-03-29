<?php include("includes/connection.php");
 
	include('includes/function.php');

	 
	 	  
		$qry = "SELECT * FROM tbl_users WHERE email = '".$_GET['email']."' or fb_id = '".$_GET['fb_id']."'"; 
		$result = mysqli_query($mysqli,$qry);
		$row = mysqli_fetch_assoc($result);
		
		if (!filter_var($_GET['email'], FILTER_VALIDATE_EMAIL)) 
		{
			$set['JOBS_APP'][]=array('msg' => "Invalid email format!",'success'=>'0');
		}
		else if($row['email']!="")
		{
 
			$set['JOBS_APP'][]=array('user_id' => $row['id'],'name'=>$row['name'],'success'=>'1');
		}
		else if($row['fb_id']!="")
		{
 
			$set['JOBS_APP'][]=array('user_id' => $row['id'],'name'=>$row['name'],'success'=>'1');
		}
		else
		{ 
 			
 			 
 				$data = array(
 					'user_type'=>'Facebook',											 
				    'name'  => $_GET['name'],				    
					'email'  =>  $_GET['email'],
					'fb_id'  =>  $_GET['fb_id'],
 					'status'  =>  '1'
					);		
 			 

			$qry = Insert('tbl_users',$data);									 
					 
			
			$qry1 = "SELECT * FROM tbl_users WHERE email = '".$_GET['email']."'"; 
		    $result1 = mysqli_query($mysqli,$qry1);
		    $row1 = mysqli_fetch_assoc($result1);
 
			$set['JOBS_APP'][]=array('user_id' => $row1['id'],'name'=>$row1['name'],'msg' => "Register successflly...!",'success'=>'1');
					
		}

	  
 	 header( 'Content-Type: application/json; charset=utf-8');
     $json = json_encode($set);				
	 echo $json;
	 exit;
	 
?>