<?php include("includes/header.php");

	require("includes/function.php");
	require("language/language.php");

	require_once("thumbnail_images.class.php");

	 $cat_qry="SELECT * FROM tbl_bustype ORDER BY deal_name";
  $cat_results=mysqli_query($mysqli,$cat_qry); 
	
	if(isset($_POST['submit']) and isset($_GET['add']))
	{

          
       $data = array( 
			    'bus_name'  =>  $_POST['bus_name'],
				'bus_cap'  =>  $_POST['bus_cap'],
				'bus_deal'  =>  $_POST['bus_deal']

			    );		

 		$qry = Insert('tbl_busdeal',$data);	

 	    $cat_id=mysqli_insert_id($mysqli);	

 	   if(!is_dir('service/'.$cat_id))
	   {
	
	   		mkdir('service/'.$cat_id, 0777);

	   		mkdir('service/'.$cat_id.'/thumbs', 0777);
	   }			

		$_SESSION['msg']="10";
 
		header( "Location:manage_busdeal.php");
		exit;	

		 
		
	}
	
	if(isset($_GET['cat_id']))
	{
			 
			$qry="SELECT * FROM tbl_busdeal where cid='".$_GET['cat_id']."'";
			$result=mysqli_query($mysqli,$qry);
			$row=mysqli_fetch_assoc($result);

	}
	if(isset($_POST['submit']) and isset($_POST['cat_id']))
	{
		 
		 if($_FILES['service_image']['name']!="")
		 {		


				$img_res=mysqli_query($mysqli,'SELECT * FROM tbl_busdeal WHERE cid='.$_GET['cat_id'].'');
			    $img_res_row=mysqli_fetch_assoc($img_res);
			

			    if($img_res_row['service_image']!="")
		        {
					unlink('images/thumbs/'.$img_res_row['service_image']);
					unlink('images/'.$img_res_row['service_image']);
			     }

 				   $service_image=rand(0,99999)."_".$_FILES['service_image']['name'];
		 	 
			       //Main Image
				   $tpath1='images/'.$service_image; 			 
			       $pic1=compress_image($_FILES["service_image"]["tmp_name"], $tpath1, 80);
				 
					//Thumb Image 
				   $thumbpath='images/thumbs/'.$service_image;		
			       $thumb_pic1=create_thumb_image($tpath1,$thumbpath,'200','200');

                    $data = array(
					    'bus_name'  =>  $_POST['bus_name'],
						'bus_cap'  =>  $_POST['bus_cap'],
						'bus_deal'  =>  $_POST['bus_deal']
						);

					$busdeal_edit=Update('tbl_busdeal', $data, "WHERE cid = '".$_POST['cat_id']."'");

		 }
		 else
		 {

					 $data = array(
			          'bus_name'  =>  $_POST['bus_name'],
					  'bus_cap'  =>  $_POST['bus_cap'],
					  'bus_deal'  =>  $_POST['bus_deal']
						);	
 
			         $busdeal_edit=Update('tbl_busdeal', $data, "WHERE cid = '".$_POST['cat_id']."'");

		 }

		     
		$cat_id=$_POST['cat_id'];	

 	   if(!is_dir('categories/'.$cat_id))
	   {
	
	   		mkdir('categories/'.$cat_id, 0777);
	   		mkdir('categories/'.$cat_id.'/thumbs', 0777);
	   }
		
		$_SESSION['msg']="11"; 
		header( "Location:add_busdeal.php?cat_id=".$_POST['cat_id']);
		exit;
 
	}


?>
<div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="page_title_block">
            <div class="col-md-5 col-xs-12">
              <div class="page_title"><?php if(isset($_GET['cat_id'])){?>Edit<?php }else{?>Add<?php }?> Bus Details</div>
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
                    <label class="col-md-3 control-label">Bus Number :-</label>
                    <div class="col-md-6">
                      <input type="text" name="bus_name" id="bus_name" value="<?php if(isset($_GET['cat_id'])){echo $row['bus_name'];}?>" class="form-control" required>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Bus Capacity :-</label>
                    <div class="col-md-6">
                      <input type="text" name="bus_cap" id="bus_cap" value="<?php if(isset($_GET['cat_id'])){echo $row['bus_cap'];}?>" class="form-control" required>
                    </div>
                  </div>
				  <div class="form-group">
                    <label class="col-md-3 control-label">Bus Type :-</label>
                    <div class="col-md-6">
                      <select name="bus_deal" id="bus_deal" class="select2" required>
                        <option value="">--Select Bus Type--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_results))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['deal_name'];?>"><?php echo $cat_row['deal_name'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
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
