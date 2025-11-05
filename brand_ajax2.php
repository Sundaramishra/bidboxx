<?php
/*Year Find*/
include('admin/config/config.php');
 $brand_id =$_POST['brand_id'];
 
 $sqlbrand ="select * from brand where id='$brand_id'";
 $resbrand=$db->query($sqlbrand);
 $brand_data = $resbrand->fetch_assoc();
 $brand_name = $brand_data['name'];
$resd_id=rand(1000,9999);
session_start();
$_SESSION['my_id']=$resd_id;
$iser="INSERT INTO `scrap`(`brand_id`, `my_id`) VALUES ('$brand_id','$resd_id')";
$resinrest=$db->query($iser);
  $sql="select * from model where brand_id='$brand_id' order by model asc";
$res=$db->query($sql);

?>


<style>
span {
    font-family: Poppins, sans-serif !important;
}
    #myModal .row{display:block!important;}
      #myModal .col-lg-2{max-width:100%!important;flex:auto!important;}
      .popular-selling-items{
          height: auto!important;
            width: 100%!important;
            border: none!important;
            border-bottom: 1px solid #eee!important;
            text-align:left!important;
            border-radius: 0px!important;
            margin-right: 14px;
            margin-bottom: 0px;
            padding: 14px 14px !important;
            box-shadow: none !important;
      }
      
      
      
      
      
</style>

                                
         <div class="modal-header">
         <ul class="nav nav-tabs modal-sec" role="tablist">
             <div class="back-image" ><button onclick="datashow()"> < </button></div>
            <li class="nav-item">
                <a class="nav-link  service-menu active" data-toggle="tab" href="#hyundai"><?php echo $brand_name;?></a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu yresa active" data-toggle="tab"  href="#years">Year</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu disabled" data-toggle="tab" href="#modals">Modal</a>
            </li>
           
            <li class="nav-item">
                <a class="nav-link service-menu disabled" data-toggle="tab" href="#odometer">Odometer</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu disabled" data-toggle="tab" href="#fluetype">FuelType</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu disabled" data-toggle="tab" href="#location">Location</a>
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
                <h5 class="bhaveshtitle title">Select Your Year</h5>
                </div>
                <div class="col-3 col-md-2 col-lg-2 col-sm-2 col-xm-2">
                
                </div>
                </div>
                
                <!--<div class="row">
                
                <div class="col-10  col-md-9 col-lg-11 col-sm-9 col-xm-9">
                    <div style="padding:7px;position:absolute;"> <a href="#0"><i class="fa fa-search fafa_search_style" style="font-size: 17px;color: #000;padding-top: 9px;"></i></a></div>
                <input type="search" class="form-control" id="searchbrand" id="searchbrand" placeholder="Search" style="padding-left:40px;">
                </div>
                </div>-->
               <div class="">
                <div class="ml-10">
                    
                <div class="row justify-content-center" style="display:flex;">
                
                
                    <?php
                   
                  
                     while($data = $res->fetch_assoc()){
                        $model=$data['model'];
                        $id=$data['id'];
                ?>
                <div class="col-lg-12 col-sm-12 ic-sec">
                <div class="popular-selling-items" id="brandlogoicon">
               
                <div class=" listBorderBottom horizontal_list" onclick='getmodel2(<?php echo $id;?>)'><div class="text "><span><?php echo $model;?></span><span></span></div></div>
                 <!--<h6>Honda</h6>-->
                </div>
                </div>
                <?php } ?>
               
                </div>
                </div>
                </div>
               
               </form>
                </div>
              
                <div id="years" class="container tab-pane fade"><br>
                 
                <div class="row">
                <div class="col-9  col-md-10 col-lg-10 col-sm-10 col-xm-10">
                <h5 class="bhaveshtitle title">Select Year</h5>
                </div>
                </div>
               
                <div class="mt-15">
                <div class="row" id="carmodelsdd">
               
                </div>
                </div>
                
                </div>
                
               
              </div>
        </div>                        
                                
                                
                                
                                
                                
                                
                                
                                
                                
