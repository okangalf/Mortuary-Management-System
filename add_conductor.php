<?php include("includes/header.php");

	require("includes/function.php");
	require("language/language.php");

	require_once("thumbnail_images.class.php");

	 
	
	if(isset($_POST['submit']) and isset($_GET['add']))
	{

          
       $data = array( 
			    'conductor_name'  =>  $_POST['conductor_name'],
				'conductor_tel'  =>  $_POST['conductor_tel']
			    );		

 		$qry = Insert('tbl_conductor',$data);	

 	    $cat_id=mysqli_insert_id($mysqli);	

 	   if(!is_dir('conductor/'.$cat_id))
	   {
	
	   		mkdir('conductor/'.$cat_id, 0777);

	   		mkdir('conductor/'.$cat_id.'/thumbs', 0777);
	   }			

		$_SESSION['msg']="10";
 
		header( "Location:manage_conductor.php");
		exit;	

		 
		
	}
	
	if(isset($_GET['cat_id']))
	{
			 
			$qry="SELECT * FROM tbl_conductor where cid='".$_GET['cat_id']."'";
			$result=mysqli_query($mysqli,$qry);
			$row=mysqli_fetch_assoc($result);

	}
	if(isset($_POST['submit']) and isset($_POST['cat_id']))
	{
		 
		 if($_FILES['conductor_image']['name']!="")
		 {		


				$img_res=mysqli_query($mysqli,'SELECT * FROM tbl_conductor WHERE cid='.$_GET['cat_id'].'');
			    $img_res_row=mysqli_fetch_assoc($img_res);
			

			    if($img_res_row['conductor_image']!="")
		        {
					unlink('images/thumbs/'.$img_res_row['conductor_image']);
					unlink('images/'.$img_res_row['conductor_image']);
			     }

 				   $conductor_image=rand(0,99999)."_".$_FILES['conductor_image']['name'];
		 	 
			       //Main Image
				   $tpath1='images/'.$conductor_image; 			 
			       $pic1=compress_image($_FILES["conductor_image"]["tmp_name"], $tpath1, 80);
				 
					//Thumb Image 
				   $thumbpath='images/thumbs/'.$conductor_image;		
			       $thumb_pic1=create_thumb_image($tpath1,$thumbpath,'200','200');

                    $data = array(
					    'conductor_name'  =>  $_POST['conductor_name'],
					    'conductor_image'  =>  $conductor_image
						);

					$conductor_edit=Update('tbl_conductor', $data, "WHERE cid = '".$_POST['cat_id']."'");

		 }
		 else
		 {

					 $data = array(
			          'conductor_name'  =>  $_POST['conductor_name'],
					  'conductor_tel'  =>  $_POST['conductor_tel']
						);	
 
			         $conductor_edit=Update('tbl_conductor', $data, "WHERE cid = '".$_POST['cat_id']."'");

		 }

		     
		$cat_id=$_POST['cat_id'];	

 	   if(!is_dir('categories/'.$cat_id))
	   {
	
	   		mkdir('categories/'.$cat_id, 0777);
	   		mkdir('categories/'.$cat_id.'/thumbs', 0777);
	   }
		
		$_SESSION['msg']="11"; 
		header( "Location:add_conductor.php?cat_id=".$_POST['cat_id']);
		exit;
 
	}


?>
<div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="page_title_block">
            <div class="col-md-5 col-xs-12">
              <div class="page_title"><?php if(isset($_GET['cat_id'])){?>Edit<?php }else{?>Add<?php }?> Conductor</div>
            </div>
          </div>
          <div class="clearfix"></div>
          <div class="row mrg-top">
            <div class="col-md-12">
               
              <div class="col-md-12 col-sm-12">
                <?php if(isset($_SESSION['msg'])){?> 
               	 <div class="alert alert-success alert-dismissible" role="alert"> <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                	<?php echo $client_lang[$_SESSION['msg']] ; ?></a> </div>
                <?php unset($_SESSION['msg']);}?>	
              </div>
            </div>
          </div>
          <div class="card-body mrg_bottom"> 
            <form action="" name="addeditcategory" method="post" class="form form-horizontal" enctype="multipart/form-data">
            	<input  type="hidden" name="cat_id" value="<?php echo $_GET['cat_id'];?>" />

              <div class="section">
                <div class="section-body">
                  <div class="form-group">
                    <label class="col-md-3 control-label">Conductor Name :-</label>
                    <div class="col-md-6">
                      <input type="text" name="conductor_name" id="conductor_name" value="<?php if(isset($_GET['cat_id'])){echo $row['conductor_name'];}?>" class="form-control" required>
                    </div>
                  </div>
                  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Conductor Contact :-</label>
                    <div class="col-md-6">
                      <input type="text" name="conductor_tel" id="conductor_tel" value="<?php if(isset($_GET['cat_id'])){echo $row['conductor_tel'];}?>" class="form-control" required>
                    </div>
                  </div>
				  
                  <div class="form-group">
                    <div class="col-md-9 col-md-offset-3">
                      <button type="submit" name="submit" class="btn btn-primary">Save</button>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
        
<?php include("includes/footer.php");?>       
