<div id='model'>
        <!-- Modal Header -->
        <div class="modal-header">
         <ul class="nav nav-tabs modal-sec" role="tablist">
             <div class="back-image"><img decoding="async" width="16px" height="16px" alt="menu" src="img/backD.svg" loading="eager" fetchpriority="high"></div>
            <li class="nav-item">
                <a class="nav-link  service-menu active" data-toggle="tab" href="#hyundai">Brand</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu yresa active" data-toggle="tab"  href="#years">Year</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#modals">Modal</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu disabled" data-toggle="tab" href="#varient">Varient</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu disabled" data-toggle="tab" href="#ownership">Ownership</a>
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
                <h5 class="bhaveshtitle title">Select Your Model</h5>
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
                    include('admin/config/config.php');
                      $sql="select * from year limit 12";
                      $res=$db->query($sql);
                      while($row=$res->fetch_assoc()){
                      $year=$row['year'];
                      $id=$row['id'];
                ?>
                <div class="col-lg-2 col-sm-3 ic-sec">
                <div class="popular-selling-items" id="brandlogoicon">
               
                <div title="<?php //echo $model;?>" class=" listBorderBottom horizontal_list"><div class="text "><span><?php echo $year;?></span><span></span></div></div>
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
        </div>
        
        
         <div id='verient'>
        <!-- Modal Header -->
        <div class="modal-header">
         <ul class="nav nav-tabs modal-sec" role="tablist">
             <div class="back-image"><img decoding="async" width="16px" height="16px" alt="menu" src="img/backD.svg" loading="eager" fetchpriority="high"></div>
            <li class="nav-item">
                <a class="nav-link  service-menu active" data-toggle="tab" href="#hyundai">Brand</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu yresa active" data-toggle="tab"  href="#years">Year</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#modals">Modal</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#varient">Variant</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu disabled" data-toggle="tab" href="#ownership">Ownership</a>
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
                <h5 class="bhaveshtitle title">Select Your Variant</h5>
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
                    include('admin/config/config.php');
                      $sql="select * from varient limit 12";
                      $res=$db->query($sql);
                      while($row=$res->fetch_assoc()){
                      $varient=$row['varient'];
                      $id=$row['id'];
                ?>
                <div class="col-lg-2 col-sm-3 ic-sec">
                <div class="popular-selling-items" id="brandlogoicon">
               
                <div title="<?php //echo $model;?>" class=" listBorderBottom horizontal_list"><div class="text "><span><?php echo $varient;?></span><span></span></div></div>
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
        </div>
        
        
         <div id='ownership'>
        <!-- Modal Header -->
        <div class="modal-header">
         <ul class="nav nav-tabs modal-sec" role="tablist">
             <div class="back-image"><img decoding="async" width="16px" height="16px" alt="menu" src="img/backD.svg" loading="eager" fetchpriority="high"></div>
            <li class="nav-item">
                <a class="nav-link  service-menu active" data-toggle="tab" href="#hyundai">Brand</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu yresa active" data-toggle="tab"  href="#years">Year</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#modals">Modal</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#varient">Varient</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#ownership">Ownership</a>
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
                <h5 class="bhaveshtitle title">Select Your Ownership</h5>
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
                    include('admin/config/config.php');
                      $sql="select * from owner limit 12";
                      $res=$db->query($sql);
                      while($row=$res->fetch_assoc()){
                      $owner=$row['owner'];
                      $id=$row['id'];
                ?>
                <div class="col-lg-2 col-sm-3 ic-sec">
                <div class="popular-selling-items" id="brandlogoicon">
               
                <div title="<?php //echo $model;?>" class=" listBorderBottom horizontal_list"><div class="text "><span><?php echo $owner;?></span><span></span></div></div>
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
        </div>
        
        <div id='Odometer'>
        <!-- Modal Header -->
        <div class="modal-header">
         <ul class="nav nav-tabs modal-sec" role="tablist">
             <div class="back-image"><img decoding="async" width="16px" height="16px" alt="menu" src="img/backD.svg" loading="eager" fetchpriority="high"></div>
            <li class="nav-item">
                <a class="nav-link  service-menu active" data-toggle="tab" href="#hyundai">Brand</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu yresa active" data-toggle="tab"  href="#years">Year</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#modals">Modal</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#varient">Varient</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#ownership">Ownership</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#odometer">Odometer</a>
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
                <h5 class="bhaveshtitle title">Select Your Odometer</h5>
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
                    include('admin/config/config.php');
                      $sql="select * from kmDriven limit 12";
                      $res=$db->query($sql);
                      while($row=$res->fetch_assoc()){
                      $kmDriven=$row['kmDriven'];
                      $id=$row['id'];
                ?>
                <div class="col-lg-2 col-sm-3 ic-sec">
                <div class="popular-selling-items" id="brandlogoicon">
               
                <div title="<?php //echo $model;?>" class=" listBorderBottom horizontal_list"><div class="text "><span><?php echo $kmDriven;?></span><span></span></div></div>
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
        </div>
        
        
         <div id='FuelType'>
        <!-- Modal Header -->
        <div class="modal-header">
         <ul class="nav nav-tabs modal-sec" role="tablist">
             <div class="back-image"><img decoding="async" width="16px" height="16px" alt="menu" src="img/backD.svg" loading="eager" fetchpriority="high"></div>
            <li class="nav-item">
                <a class="nav-link  service-menu active" data-toggle="tab" href="#hyundai">Brand</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu yresa active" data-toggle="tab"  href="#years">Year</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#modals">Modal</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#varient">Varient</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#ownership">Ownership</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#odometer">Odometer</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#fluetype">FuelType</a>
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
                <h5 class="bhaveshtitle title">Select Your FuelType</h5>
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
                    include('admin/config/config.php');
                      $sql="select * from Fuletype limit 12";
                      $res=$db->query($sql);
                      while($row=$res->fetch_assoc()){
                      $fueltype=$row['fueltype'];
                      $id=$row['id'];
                ?>
                <div class="col-lg-2 col-sm-3 ic-sec">
                <div class="popular-selling-items" id="brandlogoicon">
               
                <div title="<?php //echo $model;?>" class=" listBorderBottom horizontal_list"><div class="text "><span><?php echo $fueltype;?></span><span></span></div></div>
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
        </div>
        
        
        
         <div id='location'>
        <!-- Modal Header -->
        <div class="modal-header">
         <ul class="nav nav-tabs modal-sec" role="tablist">
             <div class="back-image"><img decoding="async" width="16px" height="16px" alt="menu" src="img/backD.svg" loading="eager" fetchpriority="high"></div>
            <li class="nav-item">
                <a class="nav-link  service-menu active" data-toggle="tab" href="#hyundai">Brand</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu yresa active" data-toggle="tab"  href="#years">Year</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#modals">Modal</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#varient">Varient</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#ownership">Ownership</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#odometer">Odometer</a>
            </li>
            <li class="nav-item">
                <a class="nav-link service-menu active" data-toggle="tab" href="#fluetype">FuelType</a>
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
                    include('admin/config/config.php');
                      $sql="select * from location limit 12";
                      $res=$db->query($sql);
                      while($row=$res->fetch_assoc()){
                      $location=$row['location'];
                      $id=$row['id'];
                ?>
                <div class="col-lg-2 col-sm-3 ic-sec">
                <div class="popular-selling-items" id="brandlogoicon">
               
                <div title="<?php //echo $model;?>" class=" listBorderBottom horizontal_list"><div class="text "><span><?php echo $location;?></span><span></span></div></div>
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
        </div>