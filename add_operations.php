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
	 
	 $qryxz="select * from tbl_bus where id='".$_SESSION['id']."'";
		 
		$rebsult=mysqli_query($mysqli,$qryxz);
		$robw=mysqli_fetch_assoc($rebsult);
		
	 $cat_qry="SELECT * FROM tbl_terminal ORDER BY terminal_name";
  $cat_qrya="SELECT * FROM tbl_service ORDER BY service_name";
  $cat_qryb="SELECT * FROM tbl_busdeal ORDER BY bus_name";
  $cat_qryc="SELECT * FROM tbl_driver ORDER BY driver_name";
  $cat_qrye="SELECT * FROM tbl_crew ORDER BY crew_name";
  $cat_qryf="SELECT * FROM tbl_conductor ORDER BY conductor_name";
  $cat_qryg="SELECT * FROM tbl_security ORDER BY security_name";
  $cat_qryh="SELECT * FROM tbl_escort ORDER BY escort_name";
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
  
	if(isset($_POST['submit']))
	{
	    
      
          
       $data = array( 
			   'rroute'  =>  $_POST['rroute'],
			'rfrom'  =>  $_POST['rfrom'],
			'rto'  =>  $_POST['rto'],
			'rservice'  =>  $_POST['rservice'],
			'bluga'  =>  $_POST['bluga'],
			'busno'  =>  $_POST['busno'],
			'tdep'  =>  $_POST['tdep'],
			'username'   =>  $_POST['username'],
			'bform'  =>  $_POST['bform'],
			'bcap'  =>  $_POST['bcap'],
			'drone'  =>  $_POST['drone'],
			'drtwo'  =>  $_POST['drtwo'],
			'cboard'  =>  $_POST['cboard'],
			'lconductor'  =>  $_POST['lconductor']
			    );		

 		$qry = Insert('tbl_bus',$data);	

     
 	    
		$_SESSION['msg']="10";
 
		header( "Location:manage_operation.php");
		exit;	

		
	}
	 

?>
 
 
<div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="page_title_block">
            <div class="col-md-5 col-xs-12">
              <div class="page_title">Add Operation</div>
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
                    <label class="col-md-3 control-label">Terminal :-</label>
                    <div class="col-md-6">
                      <select name="rroute" id="rroute" class="select2" required>
                        <option value="">--Select Terminal--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_result))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['terminal_name'];?>"><?php echo $cat_row['terminal_name'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  
				  <div class="form-group">
                    <label class="col-md-3 control-label">To :-</label>
                    <div class="col-md-6">
                      <select name="rto" id="rto" class="select2" required>
                        <option value="">--Select Terminal--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_results))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['terminal_name'];?>"><?php echo $cat_row['terminal_name'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Service Number :-</label>
                    <div class="col-md-6">
                      <select name="rservice" id="rservice" class="select2" required>
                        <option value="">--Select Service No--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_resultab))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['service_name'];?>"><?php echo $cat_row['service_name'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Bus Details :-</label>
                    <div class="col-md-6">
                      <select name="busno" id="busno" class="select2" required>
                        <option value="">--Select Bus Details--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_resultb))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['bus_name'];?>"><?php echo $cat_row['bus_name']. " , " .$cat_row['bus_cap']. " , " .$cat_row['bus_serv']. ", " .$cat_row['bus_deal'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
				  
				  
				  <div class="form-group">
                    <label class="col-md-3 control-label">PAX Carried :-</label>
                    <div class="col-md-6">
                      <input type="text" name="bform" id="bform" value="" class="form-control" required>
                    </div>
                  </div>
				  
				  
				  <div class="form-group">
                    <label class="col-md-3 control-label">PAX Top Up :-</label>
                    <div class="col-md-6">
                      <input type="text" name="bcap" id="bcap" value="" class="form-control" required>
                    </div>
                  </div>
				  
                  <div class="form-group">
                    <label class="col-md-3 control-label">Driver 1 :-</label>
                    <div class="col-md-6">
                      <select name="drone" id="drone" class="select2" required>
                        <option value="">--Select Driver--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_resultc))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['driver_name'];?>"><?php echo $cat_row['driver_name'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
				  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Driver 2 :-</label>
                    <div class="col-md-6">
                      <select name="drtwo" id="drtwo" class="select2" required>
                        <option value="">--Select Driver--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_resultd))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['driver_name'];?>"><?php echo $cat_row['driver_name'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Crew :-</label>
                    <div class="col-md-6">
                      <select name="cboard" id="cboard" class="select2" required>
                        <option value="">--Select Crew--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_resulte))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['crew_name'];?>"><?php echo $cat_row['crew_name'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
				  
                  <div class="form-group">
                    <label class="col-md-3 control-label">Luggage Conductor :-</label>
                    <div class="col-md-6">
                      <select name="lconductor" id="lconductor" class="select2" required>
                        <option value="">--Select Conductor--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_resultf))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['conductor_name'];?>"><?php echo $cat_row['conductor_name'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
				  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Luggage Amount (GH₵) :-</label>
                    <div class="col-md-6">
                      <input type="text" name="bluga" id="bluga" value="" class="form-control" required>
                    </div>
                  </div>
				  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Security :-</label>
                    <div class="col-md-6">
                      <select name="rfrom" id="rfrom" class="select2" required>
                        <option value="">--Select Security--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_resultg))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['security_name'];?>"><?php echo $cat_row['security_name'];?></option>                           
                        <?php
                          }
                        ?>
                      </select>
                    </div>
                  </div>
				  
				  <div class="form-group">
                    <label class="col-md-3 control-label">Escort :-</label>
                    <div class="col-md-6">
                      <select name="tdep" id="tdep" class="select2" required>
                        <option value="">--Select Escort--</option>
                        <?php
                            while($cat_row=mysqli_fetch_array($cat_resulth))
                            {
                        ?>                       
                        <option value="<?php echo $cat_row['escort_name'];?>"><?php echo $cat_row['escort_name'];?></option>                           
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
