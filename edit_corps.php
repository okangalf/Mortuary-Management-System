<?php include("includes/header.php");

	require("includes/function.php");
	require("language/language.php");

	if(isset($_SESSION['id']))
	{
			 
		$qry="select * from tbl_admin where id='".$_SESSION['id']."'";
		 
		$reasult=mysqli_query($mysqli,$qry);
		$roaw=mysqli_fetch_assoc($reasult);

	}
	
 	require_once("thumbnail_images.class.php");
	 
	 $qryxz="select * from tbl_corps where id='".$_SESSION['id']."'";
		 
		$rebsult=mysqli_query($mysqli,$qryxz);
		$robw=mysqli_fetch_assoc($rebsult);
		
	 $cat_qry="SELECT * FROM tbl_deceased ORDER BY deceased_name";
  $cat_qrya="SELECT * FROM tbl_sex ORDER BY sex_name";
  $cat_qryc="SELECT * FROM tbl_station ORDER BY station_name";
  $cat_qrye="SELECT * FROM tbl_state ORDER BY state_name";
  $cat_qryh="SELECT * FROM tbl_police ORDER BY police_name";
  $cat_resulth=mysqli_query($mysqli,$cat_qryh);
  $cat_resultg=mysqli_query($mysqli,$cat_qryg);
  $cat_resultf=mysqli_query($mysqli,$cat_qryf);
  $cat_resulte=mysqli_query($mysqli,$cat_qrye);
  $cat_resultc=mysqli_query($mysqli,$cat_qryc);
  $cat_resultd=mysqli_query($mysqli,$cat_qryc);
  $cat_result=mysqli_query($mysqli,$cat_qry); 
  $cat_results=mysqli_query($mysqli,$cat_qry); 
  $cat_resultab=mysqli_query($mysqli,$cat_qrya); 
  $cat_resultb=mysqli_query($mysqli,$cat_qryb);
  

  if(isset($_GET['corps_id']))
  {
       
      $qryq="SELECT * FROM tbl_corps where id='".$_GET['corps_id']."'";
      $resultq=mysqli_query($mysqli,$qryq);
      $rowq=mysqli_fetch_assoc($resultq);
 
  }
	
	if(isset($_POST['submit']))
	{

    if($_FILES['job_image']['name']!="")
     {

       $job_image=rand(0,99999)."_".$_FILES['job_image']['name'];
       
       //Main Image
       $tpath1='images/'.$job_image;       
       $pic1=compress_image($_FILES["job_image"]["tmp_name"], $tpath1, 80);
     
       //Thumb Image 
       $thumbpath='images/thumbs/'.$job_image;    
       $thumb_pic1=create_thumb_image($tpath1,$thumbpath,'200','200');   
	   
       $data = array( 
           'deceased'  =>  $_POST['deceased'],
			'd_track'  =>  $_POST['d_track'],
			'd_age'  =>  $_POST['d_age'],
			'd_sex'  =>  $_POST['d_sex'],
			'd_death'  =>  $_POST['d_death'],
			'd_date'  =>  $_POST['d_date'],
			'd_officer'  =>  $_POST['d_officer'],
			'username'   =>  $_POST['username'],
			'd_station'  =>  $_POST['d_station'],
			'd_state'  =>  $_POST['d_state'],
			'd_place'  =>  $_POST['d_place']
            ); 

      }
      else
      {
          $data = array( 
           'deceased'  =>  $_POST['deceased'],
			'd_track'  =>  $_POST['d_track'],
			'd_age'  =>  $_POST['d_age'],
			'd_sex'  =>  $_POST['d_sex'],
			'd_death'  =>  $_POST['d_death'],
			'd_date'  =>  $_POST['d_date'],
			'd_officer'  =>  $_POST['d_officer'],
			'username'   =>  $_POST['username'],
			'd_station'  =>  $_POST['d_station'],
			'd_state'  =>  $_POST['d_state'],
			'd_place'  =>  $_POST['d_place']
            ); 
      }

 
    $news_edit=Update('tbl_corps', $data, "WHERE id = '".$_POST['corps_id']."'");
 
 	    
		$_SESSION['msg']="11";
 
		header( "Location:edit_corps.php?corps_id=".$_POST['corps_id']);
		exit;	

		
	}
	 

?>
 
<div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="page_title_block">
            <div class="col-md-5 col-xs-12">
              <div class="page_title">Edit Deceased</div>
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
              <input  type="hidden" name="corps_id" value="<?php echo $_GET['corps_id'];?>" />
              <div class="section">
                <div class="section-body">
                 
                  <div class="form-group">
                    <label class="col-md-3 control-label">Name Of Deceased :-</label>
                    <div class="col-md-6">
                      <select name="rroute" id="rroute" class="select2" required>
                        <option value="">--Select Deceased--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_result))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['deceased_name'];?>" <?php if($cat_row['deceased_name']==$rowq['rroute']){?>selected<?php }?>><?php echo $cat_row['deceased_name'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Age Of Deceased :-</label>
                    <div class="col-md-6">
                      <input type="text" name="d_age" id="d_age" value="<?php if(isset($_GET['corps_id'])){echo $rowq['d_age'];}?>" class="form-control">
                    </div>
                  </div>
				  
                  <div class="form-group">
                    <label class="col-md-3 control-label">Sex :-</label>
                    <div class="col-md-6">
                      <select name="d_sex" id="d_sex" class="select2" required>
                        <option value="">--Select sex--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_resultab))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['sex_name'];?>" <?php if($cat_row['sex_name']==$rowq['d_sex']){?>selected<?php }?>><?php echo $cat_row['sex_name'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Date Of Death :-</label>
                    <div class="col-md-6">
                      <input type="text" name="d_death" id="d_death" value="<?php echo date('m/d/Y',$rowq['d_death']);?>" class="form-control datepicker" required>
                    </div>
                  </div>
				  
				  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Police Officer In Charge :-</label>
                    <div class="col-md-6">
                      <select name="d_officer" id="d_officer" class="select2" required>
                        <option value="">--Select Officer--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_resulth))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['police_name'];?>" <?php if($cat_row['police_name']==$rowq['d_officer']){?>selected<?php }?>><?php echo $cat_row['police_name'];?></option>                                                     
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
				  
				  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Officer's Station :-</label>
                    <div class="col-md-6">
                      <select name="d_station" id="d_station" class="select2" required>
                        <option value="">--Select Station--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_resultd))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['station_name'];?>" <?php if($cat_row['station_name']==$rowq['d_station']){?>selected<?php }?>><?php echo $cat_row['station_name'];?></option>                                                     
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
				  
				 
                  <div class="form-group">
                    <label class="col-md-3 control-label">State Of Body :-</label>
                    <div class="col-md-6">
                      <select name="d_state" id="d_state" class="select2" required>
                        <option value="">--Select State--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_resulte))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['state_name'];?>" <?php if($cat_row['state_name']==$rowq['d_state']){?>selected<?php }?>><?php echo $cat_row['state_name'];?></option>                                                     
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
				  
                  <div class="form-group">
                    <label class="col-md-3 control-label">Place Of Death :-</label>
                    <div class="col-md-6">
                      <input type="text" name="d_place" id="d_place" value="<?php if(isset($_GET['corps_id'])){echo $rowq['d_place'];}?>" class="form-control">
                    </div>
                  </div>
				  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Tracking Number :-</label>
                    <div class="col-md-6">
                      <input type="text" name="d_track" id="d_track" value="<?php if(isset($_GET['corps_id'])){echo $rowq['d_track'];}?>" class="form-control">
                    </div>
                  </div>
				  
				  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Username :-</label>
                    <div class="col-md-6">
                      <input type="text" name="username" id="username" value="<?php echo $roaw['username'];?>" class="form-control" required autocomplete="off" readonly>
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
