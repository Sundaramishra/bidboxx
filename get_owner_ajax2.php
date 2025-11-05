<?php
/*Year Find*/
include('admin/config/config.php');
 $variant_id =$_POST['variant_id'];
 /*variant*/
  $sqlmv ="select * from varient where id='$variant_id'";
 $resmv=$db->query($sqlmv);
 $m_datav = $resmv->fetch_assoc();
 $brand_id = $m_datav['brand_id'];
 $model_id= $m_datav['model'];
 $varient= $m_datav['varient'];
 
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
 
 session_start();
 $resd_id= $_SESSION['my_id'];
 $iser="update `scrap` set `verient_id`='$variant_id' where `my_id`='$resd_id'";
 $resinrest=$db->query($iser);
   $sql="select * from owner order by id asc";
    $res=$db->query($sql);

?>

                                
         <div class="modal-header">
         <ul class="nav nav-tabs modal-sec" role="tablist">
             <div class="back-image" ><button onclick="datashow()"> < </button></div>
            <li class="nav-item">
                <a class="nav-link  service-menu active" data-toggle="tab" onclick="datashow()" href="#hyundai"><?php echo $brand_name;?></a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu yresa active" data-toggle="tab"onclick="rev_year_show(<?php echo $year_id;?>)"  href="#years"><?php echo $model?></a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#modals" onclick="datashow()"><?php echo $m_name?></a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab"onclick="datashow()" href="#varient"><?php echo $varient;?></a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab"onclick="datashow()" href="#ownership">Ownership</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu disabled" data-toggle="tab"onclick="datashow()" href="#odometer">Odometer</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu disabled" data-toggle="tab"onclick="datashow()" href="#fluetype">FuelType</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu disabled" data-toggle="tab"onclick="datashow()" href="#location">Location</a>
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
                <h5 class="bhaveshtitle title">Select Your Owner</h5>
                </div>
                <div class="col-3 col-md-2 col-lg-2 col-sm-2 col-xm-2">
                
                </div>
                </div>
                <br>
                <div class="row">
                <input type='hidden' name="v_id" id="v_id" value="<?php echo $variant_id?>">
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
                         $owner=$data['owner'];
                         $_ownerid=$data['id'];
                ?>
                <div class="col-lg-12 col-sm-12 ic-sec">
                <div class="popular-selling-items" id="brandlogoicon">
              
                <div class=" listBorderBottom horizontal_list" ><div class="text" onclick='getodometer2(<?php echo $_ownerid;?>)'><span><?php echo $owner;?></span><span></span></div></div>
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
                                
                                
                                
                                
                                
                                
                                
                                
                                
