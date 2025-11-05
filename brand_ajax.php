<div class="modal" id="myModal">
    <div class="modal-dialog service-modal">
        <div class="modal-content">
         
            <!-- Modal Header -->
            <div class="modal-header">
                <ul class="nav nav-tabs modal-sec" role="tablist">
                    <a href='index.php'>
                        <div class="back-image">
                            <img decoding="async" width="16px" height="16px" alt="menu" src="img/backD.svg" loading="eager" fetchpriority="high">
                        </div>
                    </a>
                    <li class="nav-item">
                        <a class="nav-link active service-menu" data-toggle="tab" href="#hyundai">Brand</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link service-menu yresa" data-toggle="tab" href="#years">Year</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link service-menu" data-toggle="tab" href="#modals">Model</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link service-menu" data-toggle="tab" href="#variant">Variant</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link service-menu" data-toggle="tab" href="#ownership">Ownership</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link service-menu disabled" data-toggle="tab" href="#odometer">Odometer</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link service-menu disabled" data-toggle="tab" href="#fueltype">Fuel Type</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link service-menu disabled" data-toggle="tab" href="#location">Location</a>
                    </li>
                </ul>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body">
                <!-- Tab Content -->
                <div class="tab-content">
                    <div id="hyundai" class="container tab-pane active"><br>
                        <form action="#">
                            <div class="row">
                                <div class="col-9 col-md-10 col-lg-10 col-sm-10 col-xm-10">
                                    <h5 class="bhaveshtitle title">Select Your Brand Name</h5>
                                </div>
                                <div class="col-3 col-md-2 col-lg-2 col-sm-2 col-xm-2"></div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-10 col-md-9 col-lg-11 col-sm-9 col-xm-9">
                                    <div style="padding:7px;position:absolute;">
                                        <a href="#0"><i class="fa fa-search fafa_search_style" style="font-size: 17px;color: #000;padding-top: 9px;"></i></a>
                                    </div>
                                    <input type="search" class="form-control" id="searchbrand" placeholder="Search" style="padding-left:40px;">
                                </div>
                            </div>
                            <div class="mt-15">
                                <div class="ml-10">
                                    <div class="row justify-content-center" style="display:flex;">
                                        <?php
                                        include('admin/config/config.php');
                                        $sql = "SELECT * FROM brand";
                                        $res = $db->query($sql);
                                        while($row = $res->fetch_assoc()) {
                                            $image = $row['brand_image'];
                                            $name = $row['name'];
                                            $id = $row['id'];
                                        ?>
                                            <div class="col-lg-2 col-sm-3 ic-sec">
                                                <div class="popular-selling-items" id="brandlogoicon">
                                                    <img src="admin/brand/<?php echo $image;?>" alt="" id="years" onclick="valid3(<?php echo $id;?>)">
                                                    <h6><?php echo $name;?></h6>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Tab Content for other sections -->
                    <div id="years">
                        <p>Year 1</p>    
                    </div>
                    <div id="modals">
                        <p>Modal 1</p>
                    </div>
                    <div id="variant">
                        <p>Variant 1</p>
                    </div>
                    <div id="ownership">
                        <p>Ownership 1</p>
                    </div>
                    <div id="odometer">
                        <p>Odometer 1</p>
                    </div>
                    <div id="fueltype">
                        <p>Fuel Type 1</p>
                    </div>
                    <div id="location">
                        <p>Location 1</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
