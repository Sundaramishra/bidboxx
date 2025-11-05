<?php
/*Year Find*/
session_start();
 $resd_id= $_SESSION['my_id'];
include('admin/config/config.php');
 $fuel_id=$_POST['fuel_id'];

 /*variant*/
  $sqlmv ="select * from scrap where my_id='$resd_id'";
 $resmv=$db->query($sqlmv);
 $m_datav = $resmv->fetch_assoc();
 $year_id = $m_datav['year_id'];
 $model_id= $m_datav['model_id'];
 $brand_id= $m_datav['brand_id'];
 $km_id= $m_datav['km_id'];
 
 /*modal*/
 $sqlm ="select * from year where id='$model_id'";
 $resm=$db->query($sqlm);
 $m_data = $resm->fetch_assoc();
 $m_name = $m_data['year'];
 $brand_id= $m_data['brand_id'];
 $year_id = $m_data['model_id'];
 
 /*Year*/
 $sqlbrand ="select * from model where id='$year_id'";
 $resbrand=$db->query($sqlbrand);
 $brand_data = $resbrand->fetch_assoc();
 $model = $brand_data['model'];
 $brand_id = $brand_data['brand_id'];
 
  /*brand*/
  $sqlbrand ="select * from brand where id='$brand_id'";
 $resbrand=$db->query($sqlbrand);
 $brand_data = $resbrand->fetch_assoc();
 $brand_name = $brand_data['name'];
 

 $iser="update `scrap` set `fuel_id`='$fuel_id' where `my_id`='$resd_id'";
 $resinrest=$db->query($iser);
 

  /*Fuel Data*/
  $sqlfuuel="select * from Fuletype where id='$fuel_id'";
  $resfuel = $db->query($sqlfuuel);
  $datafuel=$resfuel->fetch_assoc();
  $fueltype = $datafuel['fueltype'];
 
/*km*/
 $sqlownerdataKM ="select * from kmDriven where id='$km_id'";
 $resownerKM =$db->query($sqlownerdataKM);
 $ownerdataKM = $resownerKM->fetch_assoc();
 $kmDriven = $ownerdataKM['kmDriven'];
 
   $sql="select * from location order by id asc";
    $res=$db->query($sql);

?>

                                
         <div class="modal-header">
         <ul class="nav nav-tabs modal-sec" role="tablist">
             <div class="back-image" ><button onclick="datashow()"> < </button></div>
            <li class="nav-item">
                <a class="nav-link  service-menu active" data-toggle="tab" onclick="datashow()" href="#hyundai"><?php echo $brand_name;?></a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu yresa active" data-toggle="tab"onclick="datashow()"  href="#years"><?php echo $model?></a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#modals" onclick="datashow()"><?php echo $m_name?></a>
            </li>
           
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab"onclick="datashow()" href="#odometer"><?php echo $kmDriven?></a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" onclick="datashow()" href="#fluetype"><?php echo $fueltype?></a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#location">Location</a>
            </li>
        </ul>
         <!-- <button type="button" class="close" data-dismiss="modal">&times;</button>-->
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">
            <!-- Tab panes -->
              <div class="tab-content">
                <div id="hyundai" class="container tab-pane active"><br>
               
                 <form action="#">
                <div class="row">
                <div class="col-9  col-md-10 col-lg-10 col-sm-10 col-xm-10">
                <h5 class="bhaveshtitle title">Select Your Location</h5>
                </div>
                <div class="col-3 col-md-2 col-lg-2 col-sm-2 col-xm-2">
                
                </div>
                </div>
                <br>
                <div class="row">
                
                <div class="col-10  col-md-9 col-lg-11 col-sm-9 col-xm-9">
                    <div style="padding:7px;position:absolute;"> <a href="#0"><i class="fa fa-search fafa_search_style" style="font-size: 17px;color: #000;padding-top: 9px;"></i></a></div>
                <input type="search" class="form-control" id="searchbrand" id="searchbrand" placeholder="Search" style="padding-left:40px;">
                </div>
                </div>
               <div class="mt-15">
                <div class="ml-10">
                   
                <div class="row justify-content-center" style="display:flex;">
                    <?php
                     while($data = $res->fetch_assoc()){
                         $location=$data['location'];
                         $_locationid=$data['id'];
                ?>
                <div class="col-lg-12 col-sm-12 ic-sec">
                <div class="popular-selling-items" id="brandlogoicon">
              
                <div class=" listBorderBottom horizontal_list" ><div class="text" onclick='get_final2(<?php echo $_locationid;?>)'>
                    <span><?php echo $location;?></span><span></span></div></div>
                 <!--<h6>Honda</h6>-->
                </div>
                </div>
                <?php } ?>
               
                </div>
                </div>
                </div>
               
               </form>
                </div>
              
              </div>
        </div>                        
                                
                                
                                
                                
                                
                                
                                
                                
                                
