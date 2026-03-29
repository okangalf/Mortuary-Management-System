<?php include("includes/header.php");

	require("includes/function.php");
	require("language/language.php");

	if(isset($_SESSION['id']))
	{
			 
		$qry="select * from tbl_users where id='".$_SESSION['id']."'";
		 
		$reasult=mysqli_query($mysqli,$qry);
		$roaw=mysqli_fetch_assoc($reasult);

	}
	
 	require_once("thumbnail_images.class.php");
	 
	 $qryxz="select * from tbl_corps where id='".$_SESSION['id']."'";
		 
		$rebsult=mysqli_query($mysqli,$qryxz);
		$robw=mysqli_fetch_assoc($rebsult);
		
	 $cat_qry="SELECT * FROM tbl_birth ORDER BY birth_name";
  $cat_qrya="SELECT * FROM tbl_sex ORDER BY sex_name";
  $cat_qryc="SELECT * FROM tbl_station ORDER BY station_name";
  $cat_qrye="SELECT * FROM tbl_state ORDER BY state_name";
  $cat_qryg="SELECT * FROM tbl_fridge ORDER BY fridge_name";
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
  $cat_resultb=mysqli_query($mysqli,$cat_qryg);
  
	if(isset($_POST['submit']))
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
			'd_place'  =>  $_POST['d_place'],
			'd_fridge'  =>  $_POST['d_fridge']
			    );		

 		$qry = Insert('tbl_corps',$data);	

     
 	    
		$_SESSION['msg']="10";
 
		header( "Location:manage_corps.php");
		exit;	

		
	}
	 

?>
 <?php  
 $num = rand(98564654, 415231564);                       
?> 
 
<div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="page_title_block">
            <div class="col-md-5 col-xs-12">
              <div class="page_title">Add Deceased</div>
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
 
              <div class="section">
                <div class="section-body">
                 
                  <div class="form-group">
                    <label class="col-md-3 control-label">Name Of Deceased :-</label>
                    <div class="col-md-6">
                      <select name="deceased" id="deceased" class="select2" required>
                        <option value="">--Select Deceased--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_result))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['birth_name'];?>"><?php echo $cat_row['birth_name'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Age Of Deceased :-</label>
                    <div class="col-md-6">
                      <input type="text" name="d_age" id="d_age" value="" class="form-control" required>
                    </div>
                  </div>
				  
                  <div class="form-group">
                    <label class="col-md-3 control-label">Sex :-</label>
                    <div class="col-md-6">
                      <select name="d_sex" id="d_sex" class="select2" required>
                        <option value="">--Select Sex--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_resultab))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['sex_name'];?>"><?php echo $cat_row['sex_name'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
				  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Date Of Death :-</label>
                    <div class="col-md-6">
                      <input type="text" name="d_death" id="d_death" value="" class="form-control datepicker" required>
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
                        <option value="<?php echo $cat_row['police_name'];?>"><?php echo $cat_row['police_name'];?></option>                           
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
                        <option value="">--Select station--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_resultd))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['station_name'];?>"><?php echo $cat_row['station_name'];?></option>                           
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
                        <option value="">--Select Body State--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_resulte))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['state_name'];?>"><?php echo $cat_row['state_name'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
				  
				  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Place Of Death :-</label>
                    <div class="col-md-6">
                      <input type="text" name="d_place" id="d_place" value="" class="form-control" required>
                    </div>
                  </div>
                  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Tracking Number :-</label>
                    <div class="col-md-6">
                      <input type="text" name="d_track" id="d_track" value="<?php echo $num; ?>"   class="form-control" required>
                    </div>
                  </div>
				  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Fridge Details :-</label>
                    <div class="col-md-6">
                      <select name="d_fridge" id="d_fridge" class="select2" required>
                        <option value="">--Select Fridge--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_resultg))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['fridge_name'];?>"><?php echo $cat_row['fridge_name']. " , " .$cat_row['fridge_tel'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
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
