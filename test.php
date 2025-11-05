<?php include 'header.php';
include('admin/config/config.php');
//session_start();?>
<style>
    /* body {
            overflow: hidden;
        } */
    table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        width: 100%;
    }

    td,
    th {
        border: 1px solid #fff;
        text-align: left;
        padding: 8px;
    }

    th {
        color: #282828;
        font-weight: 500px;
    }

    .showactive {
        background: black;
    }

    .sell_steps div img {
        margin-bottom: 8px;
    }

    .sell_steps div img:last-child {
        margin-bottom: 2px;
    }

    .brand_list h3 {
        margin-bottom: 20px;
        color: #ff5400;
    }

    .brand_list_inner {
        display: grid;
        justify-content: center;
        grid-template-columns: auto auto auto auto auto auto auto auto auto;
        gap: 10px;
    }

    .brand_list_inner div p {
        font-size: 11px;
    }

    #showBrandSearch {
        display: grid;
        grid-template-columns: auto auto;
        gap: 10px 20px;
        text-align: center;
    }

    .car_details {
        display: flex;
        justify-content: space-around;
        align-items: center;
        flex-direction: row;
        gap: 15px;
    }

    .car_details div p {
        font-size: 16px;
    }

    .car_details div.active {
        background-color: rgb(244, 244, 244);
        border: 1px solid rgb(36, 39, 44);
        cursor: pointer;
    }

    .car_details div.active p {
        color: rgb(36, 39, 44);
    }

    .car_details div {
        background-color: rgb(244, 244, 244);
        padding: 5px 12px;
        font-size: 11px;
        border-radius: 12px;
    }

    .car_details div p {
        color: rgba(36, 39, 44, 0.3);
    }

    .owners {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        gap: 5px;
    }

    .owners p {
        font-size: 28px;
        font-weight: bold;
        color: #ff5400;
    }

    .filterTypes {
        padding: 6px 3px;
    }

    @media (max-width: 430px) {
        .brand_list_inner {
            display: grid;
            justify-content: center;
            grid-template-columns: auto auto auto;
            gap: 10px;
    }

    .popular-selling-brand .row .col-md-2 {
        padding: 0px 8px;
    }

    .owl-carousel .owl-item img {
        width: 80%;
        float: right;
    }

    .modal-lg,
    .modal-xl {
        /*max-width: 75%;*/
    }
</style>

<style>
    .main-carousel-sec img{
        width:100%;
        height:450px;
    }
    #mob-sec{display:none;}
    .ssc{
        margin-top: -44px;
        margin-left: 660px;
    }
    @media only screen and (max-width: 768px) {
  .main-carousel-sec{display:none;}
  #mob-sec{display:block;}
  .main-carousel-sec img{
        width:100%;
        height:auto;
    }
    .btn-main {
        padding: 11px 10px !important;
        margin-top: 1.5rem!important;
        margin-left: 22px!important;
        font-size:14px!important;
    }
    .main-carousel-caption{top:20%!important;}
    .ww .mb-50 {
    margin-bottom: 0px!important;
}

}
</style>



    <main>

        <section class="main-carousel-sec">
            <div id="carouselExampleIndicators" class="main-carousel carousel slide" data-ride="carousel" data-interval="3500">
               
                <div class="carousel-inner">
                     <div class="carousel-item active">
                        <img src="img/b3.png" class="d-block w-100" alt="Couple driving car30">
                        <div class="main-carousel-caption carousel-caption">
                            <button class="btn-main btn btn-carousel" style="background:linear-gradient(90deg, rgba(0,0,0,1) 0%, rgba(53,51,205,1) 100%)!important;border:2px solid #fff;padding:12px 23px;font-size:18px;"><a href="#" style="color:#fff;" data-toggle="modal" data-target="#myModal">SELL CAR</a> </button>
                            <button class="btn-main btn btn-carousel ssc" style="background:linear-gradient(90deg, rgba(0,0,0,1) 0%, rgba(53,51,205,1) 100%)!important;border:2px solid #fff;padding:12px 23px;font-size:18px;"><a href="scrap-car.php" style="color:#fff;">SCRAP CAR</a> </button>
                        </div>
                    </div>
                    
                   
                </div>
                
            </div>
        </section>
        
        
        <section class="main-carousel-sec" id="mob-sec">
            <div id="carouselExampleIndicators" class="main-carousel carousel slide" data-ride="carousel" data-interval="3500">
                <ol class="carousel-indicators main-indicators">
                    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                </ol>
                <div class="carousel-inner">
                     <div class="carousel-item active">
                        <img src="img/mob3.png" class="d-block w-100" alt="Couple driving car30">
                        <div class="main-carousel-caption carousel-caption">
                            <button class="btn-main btn btn-carousel" style="background:linear-gradient(90deg, rgba(0,0,0,1) 0%, rgba(53,51,205,1) 100%)!important;border:2px solid #fff;padding:12px 23px;font-size:18px;"><a href="#" style="color:#fff;" data-toggle="modal" data-target="#myModal">SELL CAR</a> </button>
                            
                        </div>
                    </div>
                   <div class="carousel-item">
                        <img src="img/mob4.png" class="d-block w-100" alt="Cardriving car30">
                        <div class="main-carousel-caption carousel-caption">
                            
                            <button class="btn-main btn btn-carousel ssc" style="background:linear-gradient(90deg, rgba(0,0,0,1) 0%, rgba(53,51,205,1) 100%)!important;border:2px solid #fff;padding:12px 23px;font-size:18px;"><a href="scrap-car.php" style="color:#fff;">SCRAP CAR</a> </button>
                        </div>
                    </div>
                   
                   
                </div>
                
            </div>
        </section>
        
        
        <!--<section class="slider-section">
            <div class="container-fluid">
                <div class="row">
           
                <div class="col-lg-6 col-12 m-0 pt-0 pr-0 pl-0 mb-2">
                <div class="slider-bx">

                <div class="main-carousel-caption carousel-caption ">
                <div class="slidetitle">
                <h2>Unlock the Best Offer for Your Car–Sell Now !</h2>
                </div>
                
                <div class="banner_btn">
                <a href="#" data-toggle="modal" data-target="#myModal" onclick="datashow()" type="button" class="bidboxbtn_banner btn btn btn-carousel btn-infos"> Sell Car </a>
                </div>
               
                </div>
                <div>
               
               
                <img src="img/car.png" alt="car" class="img-fluid bb" style="width:420px;">
                
                </div>
               
                <img src="img/just.png" alt="just" class="img-fluid b" style="width:60px;">
                <img src="img/sale-car.png" alt="sale-car" class="img-fluid bbb">
               
                
                
                
                </div>
                
                </div>
                 


                <div class="col-lg-6 col-12 m-0 pt-0 pr-1 pl-0 mb-2 ">
                <div class="slider-bx">

                <div class="main-carousel-caption carousel-caption main-carousel-caption2 ">
                <div class="slidetitle">
                <h2>Turn Your Scrap Car into Cash  Get the Best Deal Now !</h2>
                </div>

                <div class="banner_btn">
                <a href="scrap-car.php" type="button" class="bidboxbtn_banner btn btn btn-carousel btn-infos"> Scrap Car </a>
                </div>
               
                </div>
                <div>
               
               
                <img src="img/money.png" alt="money" class="img-fluid mm">
                
                </div>
               
               
                <img src="img/scrap.png" alt="scrap" class="img-fluid nn">
                </div>
                </div>
                  </div>
                  </div>
                  </section>-->




       <!-- <section class="fact-area features-area hiwbg">
            <div class="container pt-20 pb-10" style="position: relative;">
                <div class="text-center" style="position: relative;">
                    <div class="section-title text-center mb-30">
                      
                        <h2 class="title" style="color:#000;">How We Work</h2>
                    </div>
                    <div class="col-lg-7 mx-auto">
                    <div class="row howworksec d-flex justify-content-around">
                        <div class="col-lg-4 howworkcard text-center">
                           
                            <div class="hiwtxtarea px-4">
                                 <img src="images/h1.png" class="img-fluid" alt="howitworks" style="width:40px;">
                                <h4 class="hiwheading ml-2" style="font-weight:500;font-size:14px;">No Cost Inspection </h4>
                               
                            </div>
                        </div>
                        <div class="col-lg-4 howworkcard text-center">
                           
                            <div class="hiwtxtarea px-4">
                                 <img src="images/h2.png" class="img-fluid" alt="howitworks" style="width:40px;">
                                <h4 class="hiwheading" style="font-weight:500;font-size:14px;">150 Checkpoints</h4>
                              
                            </div>
                        </div>
                        <div class="col-lg-4 howworkcard text-center">
                            
                            <div class="hiwtxtarea px-4">
                                <img src="images/h3.png" class="img-fluid" alt="howitworks" style="width:40px;">
                                <h4 class="hiwheading" style="font-weight:500;font-size:14px;">Instant Transaction</h4>
                              
                            </div>
                        </div>
                    </div>
                    </div>
                    <button class="cta mt-2">
                    <span><a href="#sellyourcardiv"> Discover Your Car's Right Price with These Easy Steps!"</a></span>
                    <svg viewBox="0 0 13 10" height="10px" width="15px">
                    <path d="M1,5 L11,5"></path>
                    <polyline points="8 1 12 5 8 9"></polyline>
                    </svg>
                    </button>
                </div>
            </div>
        </section>
        
        
        <section class="fact-area features-area hiwbg">
            <div class="container pb-10" style="position: relative;">
                <div class="pb-20 text-center" style="position: relative;">
                   
                    <div class="col-lg-10 mx-auto">
                    <div class="row howworksec d-flex justify-content-around">
                        <div class="col-lg-3 howworkcard text-center tell-sec">
                            <img src="images/4.png" class="img-fluid" alt="howitworks" style="width:50px;">
                            <img src="images/underline.png" class="img-fluid underline">
                            <div class="">
                                <h4 class="hiwheading" style="font-size:13px;margin-top:10px;margin-bottom:12px;">TELL US ABOUT YOUR CAR </h4>
                                 <p class="hiwpara" style="color:#000;">Book an appointment with all and correct information given in RC and get a free inspection done</p> 
                            </div>
                        </div>
                        <div class="col-lg-3 howworkcard text-center tell-sec">
                            <img src="images/5.png" class="img-fluid" alt="howitworks" style="width:50px;">
                            <img src="images/underline.png" class="img-fluid underline">
                            <div class="">
                                <h4 class="hiwheading" style="font-size:13px;margin-top:10px;margin-bottom:12px;">DISCOVER THE RIGHT PRICE</h4>
                                 <p class="hiwpara" style="color:#000;">"Maximize your car's worth with our game- changing online auction technology."</p> 
                            </div>
                        </div>
                        <div class="col-lg-3 howworkcard text-center tell-sec">
                            <img src="images/6.png" class="img-fluid" alt="howitworks" style="width:50px;">
                            <img src="images/underline.png" class="img-fluid underline">
                            <div class="">
                                <h4 class="hiwheading" style="font-size:13px;margin-top:10px;margin-bottom:12px;">GET LINKED WITH OUR PARTNERS!"</h4>
                                 <p class="hiwpara" style="color:#000;"> Having a network of Massive Channel partners across the country </p> 
                            </div>
                        </div>
                         <div class="col-lg-3 howworkcard text-center tell-sec">
                            <img src="images/7.png" class="img-fluid" alt="howitworks" style="width:50px;">
                            
                            <div class="">
                                <h4 class="hiwheading" style="font-size:13px;margin-top:10px;margin-bottom:12px;">INSTANT TRANSFER</h4>
                                <p class="hiwpara" style="color:#000;"> "Faster payments, direct to your bank account!" </p> 
                            </div>
                        </div>
                    </div>
                    </div>
                   
                </div>
            </div>
        </section>-->


       <!--  <section class="latest-cars-area pt-60 pb-60">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-5 col-lg-6">
                        <div class="section-title text-center mb-35">
                            <h2 class="overlay-title">All Seller</h2>
                            <span class="sub-title">our Featured Cars</span>
                            <h2 class="title">Recently Listed Cars</h2>
                        </div>
                    </div>
                </div>
                <div class="latest-cars-wrapper">
                    <div class="row latest-car-items-active">
                    </div>
                    <div class="row latest-car-items-active">
                        <div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
                            <div class=" latest-car-item mb-60">
                                <div class="latest-car-thumb mb-15">
                                    <a href="buy-used-cars/maruti-wagon-r/2021/unc-13666.html">
<img src="../crm.car30.com/uploads/website/202305161606Group%2013.jpg" alt="Maruti Wagon-R 2021">
</a>
                                </div>
                                <div class="latest-car-content">
                                    <div class="latest-car-content-top">
                                        <h5><a href="buy-used-cars/maruti-wagon-r/2021/unc-13666.html">Maruti Wagon-R - 2021 <br>
<p>VXI 1.2 Manual </p>
</a></h5>
                                        <span class="price">₹ 4,80,000</span>
                                    </div>
                                    <div class="row justify-content-around my-2">
                                        <div class="carcardinfo carkm">
                                            <p> 17281 km</p>
                                        </div>
                                        <div class="carcardinfo carowner">
                                            <p>
                                                2
                                            </p>
                                        </div>
                                        <div class="carcardinfo carowner">
                                            <p>
                                                Petrol
                                            </p>
                                        </div>
                                        <div class="carcardinfo carother">
                                            <p>DL5C</p>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
                            <div class=" latest-car-item mb-60">
                                <div class="latest-car-thumb mb-15">
                                    <a href="buy-used-cars/jaguar-xf/2013/unc-13349.html">
<img src="../crm.car30.com/uploads/website/202305101704Group%2014.jpg" alt="JAGUAR XF 2013">
</a>
                                </div>
                                <div class="latest-car-content">
                                    <div class="latest-car-content-top">
                                        <h5><a href="buy-used-cars/jaguar-xf/2013/unc-13349.html">JAGUAR XF - 2013 <br>
<p>2.2 Manual </p>
</a></h5>
                                        <span class="price">₹ 10,99,000</span>
                                    </div>
                                    <div class="row justify-content-around my-2">
                                        <div class="carcardinfo carkm">
                                            <p> 78712 km</p>
                                        </div>
                                        <div class="carcardinfo carowner">
                                            <p>
                                                2nd Owner
                                            </p>
                                        </div>
                                        <div class="carcardinfo carowner">
                                            <p>
                                                Diesel
                                            </p>
                                        </div>
                                        <div class="carcardinfo carother">
                                            <p>HR51</p>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
                            <div class="ribbon red"><span>SOLD OUT</span></div>
                            <div class="sold-car-item latest-car-item mb-60">
                                <div class="latest-car-thumb mb-15">
                                    <a href="buy-used-cars/honda-city/2012/unc-13186.html">
<img src="../crm.car30.com/uploads/website/202305051641Group%2012.jpg" alt="HONDA CITY 2012">
</a>
                                </div>
                                <div class="latest-car-content">
                                    <div class="latest-car-content-top">
                                        <h5><a href="buy-used-cars/honda-city/2012/unc-13186.html">HONDA CITY - 2012 <br>
<p>V MT Manual </p>
</a></h5>
                                        <span class="price">₹ 3,50,000</span>
                                    </div>
                                    <div class="row justify-content-around my-2">
                                        <div class="carcardinfo carkm">
                                            <p> 78474 km</p>
                                        </div>
                                        <div class="carcardinfo carowner">
                                            <p>
                                                1st Owner
                                            </p>
                                        </div>
                                        <div class="carcardinfo carowner">
                                            <p>
                                                Petrol
                                            </p>
                                        </div>
                                        <div class="carcardinfo carother">
                                            <p>DL4C</p>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
                            <div class="ribbon red"><span>SOLD OUT</span></div>
                            <div class="sold-car-item latest-car-item mb-60">
                                <div class="latest-car-thumb mb-15">
                                    <a href="buy-used-cars/maruti-baleno/2018/unc-11856.html">
<img src="../crm.car30.com/uploads/website/202305081722Group%2017.jpg" alt="Maruti Baleno 2018">
</a>
                                </div>
                                <div class="latest-car-content">
                                    <div class="latest-car-content-top">
                                        <h5><a href="buy-used-cars/maruti-baleno/2018/unc-11856.html">Maruti Baleno - 2018 <br>
<p>Alpha Manual </p>
</a></h5>
                                        <span class="price">₹ 6,00,000</span>
                                    </div>
                                    <div class="row justify-content-around my-2">
                                        <div class="carcardinfo carkm">
                                            <p> 69170 km</p>
                                        </div>
                                        <div class="carcardinfo carowner">
                                            <p>
                                                1st Owner
                                            </p>
                                        </div>
                                        <div class="carcardinfo carowner">
                                            <p>
                                                Diesel
                                            </p>
                                        </div>
                                        <div class="carcardinfo carother">
                                            <p>HR26</p>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
                            <div class="ribbon red"><span>SOLD OUT</span></div>
                            <div class="sold-car-item latest-car-item mb-60">
                                <div class="latest-car-thumb mb-15">
                                    <a href="buy-used-cars/jaguar-xe/2017/unc-11855.html">
<img src="../crm.car30.com/uploads/website/202305041700Group%2023.jpg" alt="Jaguar XE 2017">
</a>
                                </div>
                                <div class="latest-car-content">
                                    <div class="latest-car-content-top">
                                        <h5><a href="buy-used-cars/jaguar-xe/2017/unc-11855.html">Jaguar XE - 2017 <br>
<p>PR Automatic </p>
</a></h5>
                                        <span class="price">₹ 20,00,000</span>
                                    </div>
                                    <div class="row justify-content-around my-2">
                                        <div class="carcardinfo carkm">
                                            <p> 58330 km</p>
                                        </div>
                                        <div class="carcardinfo carowner">
                                            <p>
                                                2nd Owner
                                            </p>
                                        </div>
                                        <div class="carcardinfo carowner">
                                            <p>
                                                Diesel
                                            </p>
                                        </div>
                                        <div class="carcardinfo carother">
                                            <p>MP09</p>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
                            <div class="ribbon red"><span>SOLD OUT</span></div>
                            <div class="sold-car-item latest-car-item mb-60">
                                <div class="latest-car-thumb mb-15">
                                    <a href="buy-used-cars/skoda-rapid/2015/unc-11557.html">
<img src="../crm.car30.com/uploads/website/202305031659Group%207.jpg" alt="Skoda Rapid 2015">
</a>
                                </div>
                                <div class="latest-car-content">
                                    <div class="latest-car-content-top">
                                        <h5><a href="buy-used-cars/skoda-rapid/2015/unc-11557.html">Skoda Rapid - 2015 <br>
<p>Ambition Manual </p>
</a></h5>
                                        <span class="price">₹ 3,99,000</span>
                                    </div>
                                    <div class="row justify-content-around my-2">
                                        <div class="carcardinfo carkm">
                                            <p> 78402</p>
                                        </div>
                                        <div class="carcardinfo carowner">
                                            <p>
                                                1st Owner
                                            </p>
                                        </div>
                                        <div class="carcardinfo carowner">
                                            <p>
                                                Diesel
                                            </p>
                                        </div>
                                        <div class="carcardinfo carother">
                                            <p>DL1C</p>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="latest-car-btn text-center mt-10">
                                <a href="#" class="btn">SHOW ALL CARS</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->


      <!--   <section class="whychoosesec">
            <div class="whychoose">
                <div class="whychooseimg">


                    <img src="front/img/product/unifiwhychoose3.png" alt="car30" width="400px">
                </div>
                <div class="whychoosetxt">
                    <h6>Why Choose Us</h6>
                    <h2>We are Qualified & Professional Giving Best Services</h2>
                    <p>Selling a car through car30s is a hassle-free and flawless experience. Excellent customer service from inquiry till the final settlement of the amount, everything is super easygoing.</p>
                    <div class="sellbuy my-3">
                        <div class="chooseinventory mx-3">
                            <h5><i class="fa fa-shopping-bag"></i> <a href="#"> View Our Inventory</a></h5>
                            <hr>
                            <p>Before each car is even listed, it goes through a rigorous evaluation process - so you can be sure you're buying a second-hand car in as good a condition as it can be in. Every car undergoes a thorough inspection - 150+ checkpoint
                                quality tests need to be passed.</p>
                        </div>
                        <div class="choosesell mx-3">
                            <h5><i class="fa fa-car"></i> <a href="sell-used-car.html"> Sell your Car Now !</a></h5>
                            <hr>
                            <p>Selling a car through car30s is a hassle-free and flawless experience. Excellent customer service from inquiry till the final settlement of the amount, everything is super easygoing.. Here we make the selling process seamless
                                and easygoing.</p>
                        </div>
                    </div>
                    <h6 class="mt-3 mx-3"><i class="fas fa-angle-double-right"></i> <a href="about.html"> View More</a></h6>
                </div>
            </div>
        </section> -->
        
        
        <section class="sell-container ww pb-50" style="padding-top:100px;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-7 col-lg-7">
                        <div class="section-title text-center white-title mb-50">
                            <!--<span class="sub-title">WHY CHOOSE US?</span>-->
                            <h2 style="color:#000;font-size: 28px;margin-bottom:20px;" class="title">WHY SELL TO BID<span style="color:red;">BOXX</span>?</h2>
                           
                           <!-- <div class="line"><img src="img/title_line.png" alt="car30"></div>-->
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-4">
                        <img src="img/pp1.png" alt="pp1" class="img-fluid" style="width:60px;">
                        <div class="card" style="border: 1px solid #ff5400;">
                            <div class="card-body">
                                <h3 style="text-align: center;margin: 0px auto;margin-bottom: 20px;font-size: 22px;">Sell Your Car in a Single Visit</h3>
                                <div style="border-bottom: 1px solid #ff5400;width: 220px;margin-bottom:20px!important;margin:0px auto;"></div>
                                <p>Just book an appointment, select a
                                date and time that suits you best. Our
                                experts will come to your place to
                                inspect your vehicle, assess its value,
                                and provide you with a final offer.
                                This offer is valid for 24 Hours, giving
                                you ample time to decide and
                                proceed at your convenience.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <img src="img/pp2.png" alt="pp1" class="img-fluid">
                        <div class="card" style="border: 1px solid #d2c8c8;">
                            <div class="card-body">
                                <h3 style="text-align: center;margin: 0px auto;margin-bottom: 20px;font-size: 22px;">Instant Payment Guaranteed</h3>
                                <div style="border-bottom: 1px solid #d2c8c8;width: 220px;margin-bottom:20px!important;margin:0px auto;"></div>
                                <p>Once you accept our final offer, you’ll
                                    receive payment for your car on the
                                    same day. We’ll immediately begin
                                    handling all the necessary paperwork,
                                    ensuring everything is processed
                                    efficiently. Our team is dedicated to
                                    managing every detail.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <img src="img/pp3.png" alt="pp1" class="img-fluid">
                        <div class="card" style="border: 1px solid #27c04a;">
                            <div class="card-body">
                                <h3 style="text-align: center;;margin: 0px auto;margin-bottom: 20px;font-size: 22px;">Smooth Ownership Transfer</h3>
                                <div style="border-bottom: 1px solid #27c04a;width: 220px;margin-bottom:20px!important;margin:0px auto;"></div>
                                <p>Your car will be securely held in our
                                custody throughout the process. Rest
                                assured, you’ll receive immediate
                                updates as soon as the ownership
                                papers are transferred to the new
                                owner. Our priority is to ensure a
                                smooth and transparent experience
                                for you.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        
        
         <section class="sell-container pt-0 pb-0 bid zz">
            <div class="container">
                <div class="row justify-content-center" style="margin-bottom:-40px;">
                    <div class="col-xl-7 col-lg-7">
                        <div class="section-title text-center white-title">
                            <!--<span class="sub-title">WHY CHOOSE US?</span>-->
                            <h2 style="color:#000;font-size: 28px;margin-bottom:20px;" class="title">How BID<span style="color:red;">BOXX</span> Works?</h2>
                           
                           <!-- <div class="line"><img src="img/title_line.png" alt="car30"></div>-->
                        </div>
                    </div>
                </div>
                <div class="row">
                    
                        <div class="col-md-5">
                          <div id="tracking-pre"></div>
                          <div id="tracking">
                            <div class="tracking-list">
                              <div class="tracking-item">
                                <div class="tracking-icon status-intransit">
                                  
                                </div>
                                <div class="tracking-date">
                                    <img src="img/gg1.png" class="img-responsive" alt="order-placed" style="margin-top:-30px;">
                                </div>
                                <div class="tracking-content">Share your car details</div>
                                <p class="ll">Provide the most accurate details about your car and upload clear, recent
                                photos. This helps buyers make a confident evaluation and can lead to a more
                                favorable offer. The better the information and images, the better we can
                                assess and appreciate the true value of your vehicle</p>
                              </div>
                              <div class="tracking-item" style="margin-top:-75px;">
                                <div class="tracking-icon status-intransit">
                                 
                                </div>
                                <div class="tracking-date"><img src="img/gg2.png" class="img-responsive" alt="order-placed" style="margin-top:-5px;"></div>
                                <div class="tracking-content">Details carefully reviewed</div>
                                <p class="ll">Our team will verify your vehicle details, and once confirmed, your car will
                                be presented to verified buyers through our auction platform. This process
                                ensures that only serious buyers have access to your vehicle</p>
                              </div>
                              <div class="tracking-item" style="margin-top:-80px;">
                                <div class="tracking-icon status-intransit">
                                  
                                </div>
                                <div class="tracking-date"><img src="img/gg3.png" class="img-responsive gg3" alt="order-placed" style="margin-left: 25px;margin-top: -10px;"></div>
                                <div class="tracking-content aa" style="margin-top:-40px;">Link Up with Top Bidders</div>
                                <p class="ll">Our team directly contacts the bidders who offer us the highest price and
                                sells your car directly to them at the agreed price.</p>
                              </div>
                              <div class="tracking-item tt" style="margin-top:-70px;">
                                <div class="tracking-icon status-intransit">
                                  
                                </div>
                                <div class="tracking-date"><img src="img/gg4.png" class="img-responsive gg4" alt="order-placed" style="margin-top: 35px;margin-left: 25px;"></div>
                                <div class="tracking-content" style="margin-top:0px;">Money Transfer</div>
                                <p class="ll">Finalize the deal of your car at the agreed price with confidence. Bidboxx
                                ensures you receive the full amount offered by the highest bidder, as we do
                                not charge any commission fees. This means you get exactly what was
                                promised, with no hidden costs.</p>
                              </div>
                             
                            </div>
                          </div>
                        </div>
                     
                     <div class="col-md-7 kk">
                      <p>Provide the most accurate details about your car and upload clear, recent
                        photos. This helps buyers make a confident evaluation and can lead to a more
                        favorable offer. The better the information and images, the better we can
                        assess and appreciate the true value of your vehicle</p>
                        <p>Our team will verify your vehicle details, and once confirmed, your car will
                        be presented to verified buyers through our auction platform. This process
                        ensures that only serious buyers have access to your vehicle</p>
                        <p style="margin-top:120px;">Our team directly contacts the bidders who offer us the highest price and
                        sells your car directly to them at the agreed price.</p>
                        <p style="margin-top:105px;">Finalize the deal of your car at the agreed price with confidence. Bidboxx
                        ensures you receive the full amount offered by the highest bidder, as we do
                        not charge any commission fees. This means you get exactly what was
                        promised, with no hidden costs.</p>
                    </div>
                </div>
            </div>
        </section>

       

<!-- testimonial section -->
<section class="testimonial-section" id="testimonials" style="margin-top:-60px;">
  <div class="container">
    <h2 class="section-title text-center mb-5" style="font-size:28px;">Customers Genuine Feedback and Experiences</h2>
    <div class="swiper testimonial-wrapper grid-col-3">
      <div class="swiper-wrapper">
        <div class="swiper-slide testimonial-items">
          <div class="testimonial-img tm-img-1">
            <!-- <img src="assets/images/testimonial-profile-1.png" alt=""> -->
          </div>
          <p class="testimonial-text">I had a great hassle free experience in selling my car at bidboxx. Fast valuation and great price offering is the key to their success. Kudos to bidboxx team!</p>
          <h3 class="testimonial-title">Aman Yadav</h3>
          <div class="review-stars">
            <svg width="200" height="32" viewBox="0 0 200 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.6056 2.77777C17.3111 2.16666 16.6889 1.77777 16.0056 1.77777C15.3222 1.77777 14.7056 2.16666 14.4056 2.77777L10.8333 10.1278L2.85556 11.3055C2.18889 11.4055 1.63333 11.8722 1.42778 12.5111C1.22222 13.15 1.38889 13.8555 1.86667 14.3278L7.65556 20.0555L6.28889 28.15C6.17778 28.8167 6.45556 29.4944 7.00556 29.8889C7.55556 30.2833 8.28333 30.3333 8.88333 30.0167L16.0111 26.2111L23.1389 30.0167C23.7389 30.3333 24.4667 30.2889 25.0167 29.8889C25.5667 29.4889 25.8444 28.8167 25.7333 28.15L24.3611 20.0555L30.15 14.3278C30.6278 13.8555 30.8 13.15 30.5889 12.5111C30.3778 11.8722 29.8278 11.4055 29.1611 11.3055L21.1778 10.1278L17.6056 2.77777Z" fill="#D4B754" />
              <path d="M59.6056 2.77777C59.3111 2.16666 58.6889 1.77777 58.0056 1.77777C57.3222 1.77777 56.7056 2.16666 56.4056 2.77777L52.8333 10.1278L44.8556 11.3055C44.1889 11.4055 43.6333 11.8722 43.4278 12.5111C43.2222 13.15 43.3889 13.8555 43.8667 14.3278L49.6556 20.0555L48.2889 28.15C48.1778 28.8167 48.4556 29.4944 49.0056 29.8889C49.5556 30.2833 50.2833 30.3333 50.8833 30.0167L58.0111 26.2111L65.1389 30.0167C65.7389 30.3333 66.4667 30.2889 67.0167 29.8889C67.5667 29.4889 67.8444 28.8167 67.7333 28.15L66.3611 20.0555L72.15 14.3278C72.6278 13.8555 72.8 13.15 72.5889 12.5111C72.3778 11.8722 71.8278 11.4055 71.1611 11.3055L63.1778 10.1278L59.6056 2.77777Z" fill="#D4B754" />
              <path d="M101.606 2.77777C101.311 2.16666 100.689 1.77777 100.006 1.77777C99.3222 1.77777 98.7056 2.16666 98.4056 2.77777L94.8333 10.1278L86.8556 11.3055C86.1889 11.4055 85.6333 11.8722 85.4278 12.5111C85.2222 13.15 85.3889 13.8555 85.8667 14.3278L91.6556 20.0555L90.2889 28.15C90.1778 28.8167 90.4556 29.4944 91.0056 29.8889C91.5556 30.2833 92.2833 30.3333 92.8833 30.0167L100.011 26.2111L107.139 30.0167C107.739 30.3333 108.467 30.2889 109.017 29.8889C109.567 29.4889 109.844 28.8167 109.733 28.15L108.361 20.0555L114.15 14.3278C114.628 13.8555 114.8 13.15 114.589 12.5111C114.378 11.8722 113.828 11.4055 113.161 11.3055L105.178 10.1278L101.606 2.77777Z" fill="#D4B754" />
              <path d="M143.606 2.77777C143.311 2.16666 142.689 1.77777 142.006 1.77777C141.322 1.77777 140.706 2.16666 140.406 2.77777L136.833 10.1278L128.856 11.3055C128.189 11.4055 127.633 11.8722 127.428 12.5111C127.222 13.15 127.389 13.8555 127.867 14.3278L133.656 20.0555L132.289 28.15C132.178 28.8167 132.456 29.4944 133.006 29.8889C133.556 30.2833 134.283 30.3333 134.883 30.0167L142.011 26.2111L149.139 30.0167C149.739 30.3333 150.467 30.2889 151.017 29.8889C151.567 29.4889 151.844 28.8167 151.733 28.15L150.361 20.0555L156.15 14.3278C156.628 13.8555 156.8 13.15 156.589 12.5111C156.378 11.8722 155.828 11.4055 155.161 11.3055L147.178 10.1278L143.606 2.77777Z" fill="#D4B754" />
              <path d="M185.606 2.77777C185.311 2.16666 184.689 1.77777 184.006 1.77777C183.322 1.77777 182.706 2.16666 182.406 2.77777L178.833 10.1278L170.856 11.3055C170.189 11.4055 169.633 11.8722 169.428 12.5111C169.222 13.15 169.389 13.8555 169.867 14.3278L175.656 20.0555L174.289 28.15C174.178 28.8167 174.456 29.4944 175.006 29.8889C175.556 30.2833 176.283 30.3333 176.883 30.0167L184.011 26.2111L191.139 30.0167C191.739 30.3333 192.467 30.2889 193.017 29.8889C193.567 29.4889 193.844 28.8167 193.733 28.15L192.361 20.0555L198.15 14.3278C198.628 13.8555 198.8 13.15 198.589 12.5111C198.378 11.8722 197.828 11.4055 197.161 11.3055L189.178 10.1278L185.606 2.77777Z" fill="#D4B754" />
            </svg>

          </div>
        </div>
        <div class="swiper-slide testimonial-items">
          <div class="testimonial-img tm-img-2">
            <!-- <img src="assets/images/testimonial-profile-2.png" alt=""> -->
          </div>
          <p class="testimonial-text">I am Prathamesh Ambekar from Delhi. I have got an excellent deal from Bidboxx. I have sold my Tata Tiago car 2016 model I am so happy and I am thankful to Bidboxx for giving me such an excellent deal. Supereb and keep up the good work.</p>
          <h3 class="testimonial-title">Prathamesh Ambekar</h3>
          <div class="review-stars">
            <svg width="200" height="32" viewBox="0 0 200 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.6056 2.77777C17.3111 2.16666 16.6889 1.77777 16.0056 1.77777C15.3222 1.77777 14.7056 2.16666 14.4056 2.77777L10.8333 10.1278L2.85556 11.3055C2.18889 11.4055 1.63333 11.8722 1.42778 12.5111C1.22222 13.15 1.38889 13.8555 1.86667 14.3278L7.65556 20.0555L6.28889 28.15C6.17778 28.8167 6.45556 29.4944 7.00556 29.8889C7.55556 30.2833 8.28333 30.3333 8.88333 30.0167L16.0111 26.2111L23.1389 30.0167C23.7389 30.3333 24.4667 30.2889 25.0167 29.8889C25.5667 29.4889 25.8444 28.8167 25.7333 28.15L24.3611 20.0555L30.15 14.3278C30.6278 13.8555 30.8 13.15 30.5889 12.5111C30.3778 11.8722 29.8278 11.4055 29.1611 11.3055L21.1778 10.1278L17.6056 2.77777Z" fill="#D4B754" />
              <path d="M59.6056 2.77777C59.3111 2.16666 58.6889 1.77777 58.0056 1.77777C57.3222 1.77777 56.7056 2.16666 56.4056 2.77777L52.8333 10.1278L44.8556 11.3055C44.1889 11.4055 43.6333 11.8722 43.4278 12.5111C43.2222 13.15 43.3889 13.8555 43.8667 14.3278L49.6556 20.0555L48.2889 28.15C48.1778 28.8167 48.4556 29.4944 49.0056 29.8889C49.5556 30.2833 50.2833 30.3333 50.8833 30.0167L58.0111 26.2111L65.1389 30.0167C65.7389 30.3333 66.4667 30.2889 67.0167 29.8889C67.5667 29.4889 67.8444 28.8167 67.7333 28.15L66.3611 20.0555L72.15 14.3278C72.6278 13.8555 72.8 13.15 72.5889 12.5111C72.3778 11.8722 71.8278 11.4055 71.1611 11.3055L63.1778 10.1278L59.6056 2.77777Z" fill="#D4B754" />
              <path d="M101.606 2.77777C101.311 2.16666 100.689 1.77777 100.006 1.77777C99.3222 1.77777 98.7056 2.16666 98.4056 2.77777L94.8333 10.1278L86.8556 11.3055C86.1889 11.4055 85.6333 11.8722 85.4278 12.5111C85.2222 13.15 85.3889 13.8555 85.8667 14.3278L91.6556 20.0555L90.2889 28.15C90.1778 28.8167 90.4556 29.4944 91.0056 29.8889C91.5556 30.2833 92.2833 30.3333 92.8833 30.0167L100.011 26.2111L107.139 30.0167C107.739 30.3333 108.467 30.2889 109.017 29.8889C109.567 29.4889 109.844 28.8167 109.733 28.15L108.361 20.0555L114.15 14.3278C114.628 13.8555 114.8 13.15 114.589 12.5111C114.378 11.8722 113.828 11.4055 113.161 11.3055L105.178 10.1278L101.606 2.77777Z" fill="#D4B754" />
              <path d="M143.606 2.77777C143.311 2.16666 142.689 1.77777 142.006 1.77777C141.322 1.77777 140.706 2.16666 140.406 2.77777L136.833 10.1278L128.856 11.3055C128.189 11.4055 127.633 11.8722 127.428 12.5111C127.222 13.15 127.389 13.8555 127.867 14.3278L133.656 20.0555L132.289 28.15C132.178 28.8167 132.456 29.4944 133.006 29.8889C133.556 30.2833 134.283 30.3333 134.883 30.0167L142.011 26.2111L149.139 30.0167C149.739 30.3333 150.467 30.2889 151.017 29.8889C151.567 29.4889 151.844 28.8167 151.733 28.15L150.361 20.0555L156.15 14.3278C156.628 13.8555 156.8 13.15 156.589 12.5111C156.378 11.8722 155.828 11.4055 155.161 11.3055L147.178 10.1278L143.606 2.77777Z" fill="#D4B754" />
              <path d="M185.606 2.77777C185.311 2.16666 184.689 1.77777 184.006 1.77777C183.322 1.77777 182.706 2.16666 182.406 2.77777L178.833 10.1278L170.856 11.3055C170.189 11.4055 169.633 11.8722 169.428 12.5111C169.222 13.15 169.389 13.8555 169.867 14.3278L175.656 20.0555L174.289 28.15C174.178 28.8167 174.456 29.4944 175.006 29.8889C175.556 30.2833 176.283 30.3333 176.883 30.0167L184.011 26.2111L191.139 30.0167C191.739 30.3333 192.467 30.2889 193.017 29.8889C193.567 29.4889 193.844 28.8167 193.733 28.15L192.361 20.0555L198.15 14.3278C198.628 13.8555 198.8 13.15 198.589 12.5111C198.378 11.8722 197.828 11.4055 197.161 11.3055L189.178 10.1278L185.606 2.77777Z" fill="#D4B754" />
            </svg>

          </div>
        </div>
        <div class="swiper-slide testimonial-items">
          <div class="testimonial-img tm-img-3">
            <!-- <img src="assets/images/testimonial-profile-3.png" alt=""> -->
          </div>
          <p class="testimonial-text">It's very easy to sell your car in a single visit at a high price, which will leave you happy and satisfied. Same-day bank account transfers make it very reliable.</p>
          <h3 class="testimonial-title">Karan Sharma</h3>
          <div class="review-stars">
            <svg width="200" height="32" viewBox="0 0 200 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.6056 2.77777C17.3111 2.16666 16.6889 1.77777 16.0056 1.77777C15.3222 1.77777 14.7056 2.16666 14.4056 2.77777L10.8333 10.1278L2.85556 11.3055C2.18889 11.4055 1.63333 11.8722 1.42778 12.5111C1.22222 13.15 1.38889 13.8555 1.86667 14.3278L7.65556 20.0555L6.28889 28.15C6.17778 28.8167 6.45556 29.4944 7.00556 29.8889C7.55556 30.2833 8.28333 30.3333 8.88333 30.0167L16.0111 26.2111L23.1389 30.0167C23.7389 30.3333 24.4667 30.2889 25.0167 29.8889C25.5667 29.4889 25.8444 28.8167 25.7333 28.15L24.3611 20.0555L30.15 14.3278C30.6278 13.8555 30.8 13.15 30.5889 12.5111C30.3778 11.8722 29.8278 11.4055 29.1611 11.3055L21.1778 10.1278L17.6056 2.77777Z" fill="#D4B754" />
              <path d="M59.6056 2.77777C59.3111 2.16666 58.6889 1.77777 58.0056 1.77777C57.3222 1.77777 56.7056 2.16666 56.4056 2.77777L52.8333 10.1278L44.8556 11.3055C44.1889 11.4055 43.6333 11.8722 43.4278 12.5111C43.2222 13.15 43.3889 13.8555 43.8667 14.3278L49.6556 20.0555L48.2889 28.15C48.1778 28.8167 48.4556 29.4944 49.0056 29.8889C49.5556 30.2833 50.2833 30.3333 50.8833 30.0167L58.0111 26.2111L65.1389 30.0167C65.7389 30.3333 66.4667 30.2889 67.0167 29.8889C67.5667 29.4889 67.8444 28.8167 67.7333 28.15L66.3611 20.0555L72.15 14.3278C72.6278 13.8555 72.8 13.15 72.5889 12.5111C72.3778 11.8722 71.8278 11.4055 71.1611 11.3055L63.1778 10.1278L59.6056 2.77777Z" fill="#D4B754" />
              <path d="M101.606 2.77777C101.311 2.16666 100.689 1.77777 100.006 1.77777C99.3222 1.77777 98.7056 2.16666 98.4056 2.77777L94.8333 10.1278L86.8556 11.3055C86.1889 11.4055 85.6333 11.8722 85.4278 12.5111C85.2222 13.15 85.3889 13.8555 85.8667 14.3278L91.6556 20.0555L90.2889 28.15C90.1778 28.8167 90.4556 29.4944 91.0056 29.8889C91.5556 30.2833 92.2833 30.3333 92.8833 30.0167L100.011 26.2111L107.139 30.0167C107.739 30.3333 108.467 30.2889 109.017 29.8889C109.567 29.4889 109.844 28.8167 109.733 28.15L108.361 20.0555L114.15 14.3278C114.628 13.8555 114.8 13.15 114.589 12.5111C114.378 11.8722 113.828 11.4055 113.161 11.3055L105.178 10.1278L101.606 2.77777Z" fill="#D4B754" />
              <path d="M143.606 2.77777C143.311 2.16666 142.689 1.77777 142.006 1.77777C141.322 1.77777 140.706 2.16666 140.406 2.77777L136.833 10.1278L128.856 11.3055C128.189 11.4055 127.633 11.8722 127.428 12.5111C127.222 13.15 127.389 13.8555 127.867 14.3278L133.656 20.0555L132.289 28.15C132.178 28.8167 132.456 29.4944 133.006 29.8889C133.556 30.2833 134.283 30.3333 134.883 30.0167L142.011 26.2111L149.139 30.0167C149.739 30.3333 150.467 30.2889 151.017 29.8889C151.567 29.4889 151.844 28.8167 151.733 28.15L150.361 20.0555L156.15 14.3278C156.628 13.8555 156.8 13.15 156.589 12.5111C156.378 11.8722 155.828 11.4055 155.161 11.3055L147.178 10.1278L143.606 2.77777Z" fill="#D4B754" />
              <path d="M185.606 2.77777C185.311 2.16666 184.689 1.77777 184.006 1.77777C183.322 1.77777 182.706 2.16666 182.406 2.77777L178.833 10.1278L170.856 11.3055C170.189 11.4055 169.633 11.8722 169.428 12.5111C169.222 13.15 169.389 13.8555 169.867 14.3278L175.656 20.0555L174.289 28.15C174.178 28.8167 174.456 29.4944 175.006 29.8889C175.556 30.2833 176.283 30.3333 176.883 30.0167L184.011 26.2111L191.139 30.0167C191.739 30.3333 192.467 30.2889 193.017 29.8889C193.567 29.4889 193.844 28.8167 193.733 28.15L192.361 20.0555L198.15 14.3278C198.628 13.8555 198.8 13.15 198.589 12.5111C198.378 11.8722 197.828 11.4055 197.161 11.3055L189.178 10.1278L185.606 2.77777Z" fill="#D4B754" />
            </svg>

          </div>
        </div>

        <div class="swiper-slide testimonial-items">
          <div class="testimonial-img tm-img-1">
            <!-- <img src="assets/images/testimonial-profile-1.png" alt=""> -->
          </div>
          <p class="testimonial-text">Simply awesome! From the car inspection to the quick online payment transfer, every step was fast, well-planned, and excellently executed.</p>
          <h3 class="testimonial-title">Rohit Singh</h3>
          <div class="review-stars">
            <svg width="200" height="32" viewBox="0 0 200 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.6056 2.77777C17.3111 2.16666 16.6889 1.77777 16.0056 1.77777C15.3222 1.77777 14.7056 2.16666 14.4056 2.77777L10.8333 10.1278L2.85556 11.3055C2.18889 11.4055 1.63333 11.8722 1.42778 12.5111C1.22222 13.15 1.38889 13.8555 1.86667 14.3278L7.65556 20.0555L6.28889 28.15C6.17778 28.8167 6.45556 29.4944 7.00556 29.8889C7.55556 30.2833 8.28333 30.3333 8.88333 30.0167L16.0111 26.2111L23.1389 30.0167C23.7389 30.3333 24.4667 30.2889 25.0167 29.8889C25.5667 29.4889 25.8444 28.8167 25.7333 28.15L24.3611 20.0555L30.15 14.3278C30.6278 13.8555 30.8 13.15 30.5889 12.5111C30.3778 11.8722 29.8278 11.4055 29.1611 11.3055L21.1778 10.1278L17.6056 2.77777Z" fill="#D4B754" />
              <path d="M59.6056 2.77777C59.3111 2.16666 58.6889 1.77777 58.0056 1.77777C57.3222 1.77777 56.7056 2.16666 56.4056 2.77777L52.8333 10.1278L44.8556 11.3055C44.1889 11.4055 43.6333 11.8722 43.4278 12.5111C43.2222 13.15 43.3889 13.8555 43.8667 14.3278L49.6556 20.0555L48.2889 28.15C48.1778 28.8167 48.4556 29.4944 49.0056 29.8889C49.5556 30.2833 50.2833 30.3333 50.8833 30.0167L58.0111 26.2111L65.1389 30.0167C65.7389 30.3333 66.4667 30.2889 67.0167 29.8889C67.5667 29.4889 67.8444 28.8167 67.7333 28.15L66.3611 20.0555L72.15 14.3278C72.6278 13.8555 72.8 13.15 72.5889 12.5111C72.3778 11.8722 71.8278 11.4055 71.1611 11.3055L63.1778 10.1278L59.6056 2.77777Z" fill="#D4B754" />
              <path d="M101.606 2.77777C101.311 2.16666 100.689 1.77777 100.006 1.77777C99.3222 1.77777 98.7056 2.16666 98.4056 2.77777L94.8333 10.1278L86.8556 11.3055C86.1889 11.4055 85.6333 11.8722 85.4278 12.5111C85.2222 13.15 85.3889 13.8555 85.8667 14.3278L91.6556 20.0555L90.2889 28.15C90.1778 28.8167 90.4556 29.4944 91.0056 29.8889C91.5556 30.2833 92.2833 30.3333 92.8833 30.0167L100.011 26.2111L107.139 30.0167C107.739 30.3333 108.467 30.2889 109.017 29.8889C109.567 29.4889 109.844 28.8167 109.733 28.15L108.361 20.0555L114.15 14.3278C114.628 13.8555 114.8 13.15 114.589 12.5111C114.378 11.8722 113.828 11.4055 113.161 11.3055L105.178 10.1278L101.606 2.77777Z" fill="#D4B754" />
              <path d="M143.606 2.77777C143.311 2.16666 142.689 1.77777 142.006 1.77777C141.322 1.77777 140.706 2.16666 140.406 2.77777L136.833 10.1278L128.856 11.3055C128.189 11.4055 127.633 11.8722 127.428 12.5111C127.222 13.15 127.389 13.8555 127.867 14.3278L133.656 20.0555L132.289 28.15C132.178 28.8167 132.456 29.4944 133.006 29.8889C133.556 30.2833 134.283 30.3333 134.883 30.0167L142.011 26.2111L149.139 30.0167C149.739 30.3333 150.467 30.2889 151.017 29.8889C151.567 29.4889 151.844 28.8167 151.733 28.15L150.361 20.0555L156.15 14.3278C156.628 13.8555 156.8 13.15 156.589 12.5111C156.378 11.8722 155.828 11.4055 155.161 11.3055L147.178 10.1278L143.606 2.77777Z" fill="#D4B754" />
              <path d="M185.606 2.77777C185.311 2.16666 184.689 1.77777 184.006 1.77777C183.322 1.77777 182.706 2.16666 182.406 2.77777L178.833 10.1278L170.856 11.3055C170.189 11.4055 169.633 11.8722 169.428 12.5111C169.222 13.15 169.389 13.8555 169.867 14.3278L175.656 20.0555L174.289 28.15C174.178 28.8167 174.456 29.4944 175.006 29.8889C175.556 30.2833 176.283 30.3333 176.883 30.0167L184.011 26.2111L191.139 30.0167C191.739 30.3333 192.467 30.2889 193.017 29.8889C193.567 29.4889 193.844 28.8167 193.733 28.15L192.361 20.0555L198.15 14.3278C198.628 13.8555 198.8 13.15 198.589 12.5111C198.378 11.8722 197.828 11.4055 197.161 11.3055L189.178 10.1278L185.606 2.77777Z" fill="#D4B754" />
            </svg>

          </div>
        </div>
        <div class="swiper-slide testimonial-items">
          <div class="testimonial-img tm-img-2">
            <!-- <img src="assets/images/testimonial-profile-2.png" alt=""> -->
          </div>
          <p class="testimonial-text">Great experience selling my car to BIDBOXX! Great price, hassle-free process, transparent from start to finish. Special thanks to Mr. Manesh and the amazing staff. Highly recommend!</p>
          <h3 class="testimonial-title">Jyoti Singh</h3>
          <div class="review-stars">
            <svg width="200" height="32" viewBox="0 0 200 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.6056 2.77777C17.3111 2.16666 16.6889 1.77777 16.0056 1.77777C15.3222 1.77777 14.7056 2.16666 14.4056 2.77777L10.8333 10.1278L2.85556 11.3055C2.18889 11.4055 1.63333 11.8722 1.42778 12.5111C1.22222 13.15 1.38889 13.8555 1.86667 14.3278L7.65556 20.0555L6.28889 28.15C6.17778 28.8167 6.45556 29.4944 7.00556 29.8889C7.55556 30.2833 8.28333 30.3333 8.88333 30.0167L16.0111 26.2111L23.1389 30.0167C23.7389 30.3333 24.4667 30.2889 25.0167 29.8889C25.5667 29.4889 25.8444 28.8167 25.7333 28.15L24.3611 20.0555L30.15 14.3278C30.6278 13.8555 30.8 13.15 30.5889 12.5111C30.3778 11.8722 29.8278 11.4055 29.1611 11.3055L21.1778 10.1278L17.6056 2.77777Z" fill="#D4B754" />
              <path d="M59.6056 2.77777C59.3111 2.16666 58.6889 1.77777 58.0056 1.77777C57.3222 1.77777 56.7056 2.16666 56.4056 2.77777L52.8333 10.1278L44.8556 11.3055C44.1889 11.4055 43.6333 11.8722 43.4278 12.5111C43.2222 13.15 43.3889 13.8555 43.8667 14.3278L49.6556 20.0555L48.2889 28.15C48.1778 28.8167 48.4556 29.4944 49.0056 29.8889C49.5556 30.2833 50.2833 30.3333 50.8833 30.0167L58.0111 26.2111L65.1389 30.0167C65.7389 30.3333 66.4667 30.2889 67.0167 29.8889C67.5667 29.4889 67.8444 28.8167 67.7333 28.15L66.3611 20.0555L72.15 14.3278C72.6278 13.8555 72.8 13.15 72.5889 12.5111C72.3778 11.8722 71.8278 11.4055 71.1611 11.3055L63.1778 10.1278L59.6056 2.77777Z" fill="#D4B754" />
              <path d="M101.606 2.77777C101.311 2.16666 100.689 1.77777 100.006 1.77777C99.3222 1.77777 98.7056 2.16666 98.4056 2.77777L94.8333 10.1278L86.8556 11.3055C86.1889 11.4055 85.6333 11.8722 85.4278 12.5111C85.2222 13.15 85.3889 13.8555 85.8667 14.3278L91.6556 20.0555L90.2889 28.15C90.1778 28.8167 90.4556 29.4944 91.0056 29.8889C91.5556 30.2833 92.2833 30.3333 92.8833 30.0167L100.011 26.2111L107.139 30.0167C107.739 30.3333 108.467 30.2889 109.017 29.8889C109.567 29.4889 109.844 28.8167 109.733 28.15L108.361 20.0555L114.15 14.3278C114.628 13.8555 114.8 13.15 114.589 12.5111C114.378 11.8722 113.828 11.4055 113.161 11.3055L105.178 10.1278L101.606 2.77777Z" fill="#D4B754" />
              <path d="M143.606 2.77777C143.311 2.16666 142.689 1.77777 142.006 1.77777C141.322 1.77777 140.706 2.16666 140.406 2.77777L136.833 10.1278L128.856 11.3055C128.189 11.4055 127.633 11.8722 127.428 12.5111C127.222 13.15 127.389 13.8555 127.867 14.3278L133.656 20.0555L132.289 28.15C132.178 28.8167 132.456 29.4944 133.006 29.8889C133.556 30.2833 134.283 30.3333 134.883 30.0167L142.011 26.2111L149.139 30.0167C149.739 30.3333 150.467 30.2889 151.017 29.8889C151.567 29.4889 151.844 28.8167 151.733 28.15L150.361 20.0555L156.15 14.3278C156.628 13.8555 156.8 13.15 156.589 12.5111C156.378 11.8722 155.828 11.4055 155.161 11.3055L147.178 10.1278L143.606 2.77777Z" fill="#D4B754" />
              <path d="M185.606 2.77777C185.311 2.16666 184.689 1.77777 184.006 1.77777C183.322 1.77777 182.706 2.16666 182.406 2.77777L178.833 10.1278L170.856 11.3055C170.189 11.4055 169.633 11.8722 169.428 12.5111C169.222 13.15 169.389 13.8555 169.867 14.3278L175.656 20.0555L174.289 28.15C174.178 28.8167 174.456 29.4944 175.006 29.8889C175.556 30.2833 176.283 30.3333 176.883 30.0167L184.011 26.2111L191.139 30.0167C191.739 30.3333 192.467 30.2889 193.017 29.8889C193.567 29.4889 193.844 28.8167 193.733 28.15L192.361 20.0555L198.15 14.3278C198.628 13.8555 198.8 13.15 198.589 12.5111C198.378 11.8722 197.828 11.4055 197.161 11.3055L189.178 10.1278L185.606 2.77777Z" fill="#D4B754" />
            </svg>

          </div>
        </div>
        <div class="swiper-slide testimonial-items">
          <div class="testimonial-img tm-img-3">
            <!-- <img src="assets/images/testimonial-profile-3.png" alt=""> -->
          </div>
          <p class="testimonial-text">Tweet of appreciation for making the sale of my car a smooth experience, complete with professional staff and robust processes in place. Selling cars doesn't have to be a headache and these guys take care of everything and gave me a good price.</p>
          <h3 class="testimonial-title">Nitesh Jha</h3>
          <div class="review-stars">
            <svg width="200" height="32" viewBox="0 0 200 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.6056 2.77777C17.3111 2.16666 16.6889 1.77777 16.0056 1.77777C15.3222 1.77777 14.7056 2.16666 14.4056 2.77777L10.8333 10.1278L2.85556 11.3055C2.18889 11.4055 1.63333 11.8722 1.42778 12.5111C1.22222 13.15 1.38889 13.8555 1.86667 14.3278L7.65556 20.0555L6.28889 28.15C6.17778 28.8167 6.45556 29.4944 7.00556 29.8889C7.55556 30.2833 8.28333 30.3333 8.88333 30.0167L16.0111 26.2111L23.1389 30.0167C23.7389 30.3333 24.4667 30.2889 25.0167 29.8889C25.5667 29.4889 25.8444 28.8167 25.7333 28.15L24.3611 20.0555L30.15 14.3278C30.6278 13.8555 30.8 13.15 30.5889 12.5111C30.3778 11.8722 29.8278 11.4055 29.1611 11.3055L21.1778 10.1278L17.6056 2.77777Z" fill="#D4B754" />
              <path d="M59.6056 2.77777C59.3111 2.16666 58.6889 1.77777 58.0056 1.77777C57.3222 1.77777 56.7056 2.16666 56.4056 2.77777L52.8333 10.1278L44.8556 11.3055C44.1889 11.4055 43.6333 11.8722 43.4278 12.5111C43.2222 13.15 43.3889 13.8555 43.8667 14.3278L49.6556 20.0555L48.2889 28.15C48.1778 28.8167 48.4556 29.4944 49.0056 29.8889C49.5556 30.2833 50.2833 30.3333 50.8833 30.0167L58.0111 26.2111L65.1389 30.0167C65.7389 30.3333 66.4667 30.2889 67.0167 29.8889C67.5667 29.4889 67.8444 28.8167 67.7333 28.15L66.3611 20.0555L72.15 14.3278C72.6278 13.8555 72.8 13.15 72.5889 12.5111C72.3778 11.8722 71.8278 11.4055 71.1611 11.3055L63.1778 10.1278L59.6056 2.77777Z" fill="#D4B754" />
              <path d="M101.606 2.77777C101.311 2.16666 100.689 1.77777 100.006 1.77777C99.3222 1.77777 98.7056 2.16666 98.4056 2.77777L94.8333 10.1278L86.8556 11.3055C86.1889 11.4055 85.6333 11.8722 85.4278 12.5111C85.2222 13.15 85.3889 13.8555 85.8667 14.3278L91.6556 20.0555L90.2889 28.15C90.1778 28.8167 90.4556 29.4944 91.0056 29.8889C91.5556 30.2833 92.2833 30.3333 92.8833 30.0167L100.011 26.2111L107.139 30.0167C107.739 30.3333 108.467 30.2889 109.017 29.8889C109.567 29.4889 109.844 28.8167 109.733 28.15L108.361 20.0555L114.15 14.3278C114.628 13.8555 114.8 13.15 114.589 12.5111C114.378 11.8722 113.828 11.4055 113.161 11.3055L105.178 10.1278L101.606 2.77777Z" fill="#D4B754" />
              <path d="M143.606 2.77777C143.311 2.16666 142.689 1.77777 142.006 1.77777C141.322 1.77777 140.706 2.16666 140.406 2.77777L136.833 10.1278L128.856 11.3055C128.189 11.4055 127.633 11.8722 127.428 12.5111C127.222 13.15 127.389 13.8555 127.867 14.3278L133.656 20.0555L132.289 28.15C132.178 28.8167 132.456 29.4944 133.006 29.8889C133.556 30.2833 134.283 30.3333 134.883 30.0167L142.011 26.2111L149.139 30.0167C149.739 30.3333 150.467 30.2889 151.017 29.8889C151.567 29.4889 151.844 28.8167 151.733 28.15L150.361 20.0555L156.15 14.3278C156.628 13.8555 156.8 13.15 156.589 12.5111C156.378 11.8722 155.828 11.4055 155.161 11.3055L147.178 10.1278L143.606 2.77777Z" fill="#D4B754" />
              <path d="M185.606 2.77777C185.311 2.16666 184.689 1.77777 184.006 1.77777C183.322 1.77777 182.706 2.16666 182.406 2.77777L178.833 10.1278L170.856 11.3055C170.189 11.4055 169.633 11.8722 169.428 12.5111C169.222 13.15 169.389 13.8555 169.867 14.3278L175.656 20.0555L174.289 28.15C174.178 28.8167 174.456 29.4944 175.006 29.8889C175.556 30.2833 176.283 30.3333 176.883 30.0167L184.011 26.2111L191.139 30.0167C191.739 30.3333 192.467 30.2889 193.017 29.8889C193.567 29.4889 193.844 28.8167 193.733 28.15L192.361 20.0555L198.15 14.3278C198.628 13.8555 198.8 13.15 198.589 12.5111C198.378 11.8722 197.828 11.4055 197.161 11.3055L189.178 10.1278L185.606 2.77777Z" fill="#D4B754" />
            </svg>

          </div>
        </div>

        <div class="swiper-slide testimonial-items">
          <div class="testimonial-img tm-img-1">
            <!-- <img src="assets/images/testimonial-profile-1.png" alt=""> -->
          </div>
          <p class="testimonial-text">Selling my car was so easy with @bidboxx. I sold my car within 24 hours and got the money transferred to my account as well! Thank you to Naveen ji for a smooth process.</p>
          <h3 class="testimonial-title">Naveen</h3>
          <div class="review-stars">
            <svg width="200" height="32" viewBox="0 0 200 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.6056 2.77777C17.3111 2.16666 16.6889 1.77777 16.0056 1.77777C15.3222 1.77777 14.7056 2.16666 14.4056 2.77777L10.8333 10.1278L2.85556 11.3055C2.18889 11.4055 1.63333 11.8722 1.42778 12.5111C1.22222 13.15 1.38889 13.8555 1.86667 14.3278L7.65556 20.0555L6.28889 28.15C6.17778 28.8167 6.45556 29.4944 7.00556 29.8889C7.55556 30.2833 8.28333 30.3333 8.88333 30.0167L16.0111 26.2111L23.1389 30.0167C23.7389 30.3333 24.4667 30.2889 25.0167 29.8889C25.5667 29.4889 25.8444 28.8167 25.7333 28.15L24.3611 20.0555L30.15 14.3278C30.6278 13.8555 30.8 13.15 30.5889 12.5111C30.3778 11.8722 29.8278 11.4055 29.1611 11.3055L21.1778 10.1278L17.6056 2.77777Z" fill="#D4B754" />
              <path d="M59.6056 2.77777C59.3111 2.16666 58.6889 1.77777 58.0056 1.77777C57.3222 1.77777 56.7056 2.16666 56.4056 2.77777L52.8333 10.1278L44.8556 11.3055C44.1889 11.4055 43.6333 11.8722 43.4278 12.5111C43.2222 13.15 43.3889 13.8555 43.8667 14.3278L49.6556 20.0555L48.2889 28.15C48.1778 28.8167 48.4556 29.4944 49.0056 29.8889C49.5556 30.2833 50.2833 30.3333 50.8833 30.0167L58.0111 26.2111L65.1389 30.0167C65.7389 30.3333 66.4667 30.2889 67.0167 29.8889C67.5667 29.4889 67.8444 28.8167 67.7333 28.15L66.3611 20.0555L72.15 14.3278C72.6278 13.8555 72.8 13.15 72.5889 12.5111C72.3778 11.8722 71.8278 11.4055 71.1611 11.3055L63.1778 10.1278L59.6056 2.77777Z" fill="#D4B754" />
              <path d="M101.606 2.77777C101.311 2.16666 100.689 1.77777 100.006 1.77777C99.3222 1.77777 98.7056 2.16666 98.4056 2.77777L94.8333 10.1278L86.8556 11.3055C86.1889 11.4055 85.6333 11.8722 85.4278 12.5111C85.2222 13.15 85.3889 13.8555 85.8667 14.3278L91.6556 20.0555L90.2889 28.15C90.1778 28.8167 90.4556 29.4944 91.0056 29.8889C91.5556 30.2833 92.2833 30.3333 92.8833 30.0167L100.011 26.2111L107.139 30.0167C107.739 30.3333 108.467 30.2889 109.017 29.8889C109.567 29.4889 109.844 28.8167 109.733 28.15L108.361 20.0555L114.15 14.3278C114.628 13.8555 114.8 13.15 114.589 12.5111C114.378 11.8722 113.828 11.4055 113.161 11.3055L105.178 10.1278L101.606 2.77777Z" fill="#D4B754" />
              <path d="M143.606 2.77777C143.311 2.16666 142.689 1.77777 142.006 1.77777C141.322 1.77777 140.706 2.16666 140.406 2.77777L136.833 10.1278L128.856 11.3055C128.189 11.4055 127.633 11.8722 127.428 12.5111C127.222 13.15 127.389 13.8555 127.867 14.3278L133.656 20.0555L132.289 28.15C132.178 28.8167 132.456 29.4944 133.006 29.8889C133.556 30.2833 134.283 30.3333 134.883 30.0167L142.011 26.2111L149.139 30.0167C149.739 30.3333 150.467 30.2889 151.017 29.8889C151.567 29.4889 151.844 28.8167 151.733 28.15L150.361 20.0555L156.15 14.3278C156.628 13.8555 156.8 13.15 156.589 12.5111C156.378 11.8722 155.828 11.4055 155.161 11.3055L147.178 10.1278L143.606 2.77777Z" fill="#D4B754" />
              <path d="M185.606 2.77777C185.311 2.16666 184.689 1.77777 184.006 1.77777C183.322 1.77777 182.706 2.16666 182.406 2.77777L178.833 10.1278L170.856 11.3055C170.189 11.4055 169.633 11.8722 169.428 12.5111C169.222 13.15 169.389 13.8555 169.867 14.3278L175.656 20.0555L174.289 28.15C174.178 28.8167 174.456 29.4944 175.006 29.8889C175.556 30.2833 176.283 30.3333 176.883 30.0167L184.011 26.2111L191.139 30.0167C191.739 30.3333 192.467 30.2889 193.017 29.8889C193.567 29.4889 193.844 28.8167 193.733 28.15L192.361 20.0555L198.15 14.3278C198.628 13.8555 198.8 13.15 198.589 12.5111C198.378 11.8722 197.828 11.4055 197.161 11.3055L189.178 10.1278L185.606 2.77777Z" fill="#D4B754" />
            </svg>

          </div>
        </div>
        <div class="swiper-slide testimonial-items">
          <div class="testimonial-img tm-img-2">
            <!-- <img src="assets/images/testimonial-profile-2.png" alt=""> -->
          </div>
          <p class="testimonial-text">I had a great experience while selling my Ford EcoSport with BIDBOXX. Thanks for the professional service and support, especially by my relationship manager Naveen rana.</p>
          <h3 class="testimonial-title">Naveen Rana</h3>
          <div class="review-stars">
            <svg width="200" height="32" viewBox="0 0 200 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.6056 2.77777C17.3111 2.16666 16.6889 1.77777 16.0056 1.77777C15.3222 1.77777 14.7056 2.16666 14.4056 2.77777L10.8333 10.1278L2.85556 11.3055C2.18889 11.4055 1.63333 11.8722 1.42778 12.5111C1.22222 13.15 1.38889 13.8555 1.86667 14.3278L7.65556 20.0555L6.28889 28.15C6.17778 28.8167 6.45556 29.4944 7.00556 29.8889C7.55556 30.2833 8.28333 30.3333 8.88333 30.0167L16.0111 26.2111L23.1389 30.0167C23.7389 30.3333 24.4667 30.2889 25.0167 29.8889C25.5667 29.4889 25.8444 28.8167 25.7333 28.15L24.3611 20.0555L30.15 14.3278C30.6278 13.8555 30.8 13.15 30.5889 12.5111C30.3778 11.8722 29.8278 11.4055 29.1611 11.3055L21.1778 10.1278L17.6056 2.77777Z" fill="#D4B754" />
              <path d="M59.6056 2.77777C59.3111 2.16666 58.6889 1.77777 58.0056 1.77777C57.3222 1.77777 56.7056 2.16666 56.4056 2.77777L52.8333 10.1278L44.8556 11.3055C44.1889 11.4055 43.6333 11.8722 43.4278 12.5111C43.2222 13.15 43.3889 13.8555 43.8667 14.3278L49.6556 20.0555L48.2889 28.15C48.1778 28.8167 48.4556 29.4944 49.0056 29.8889C49.5556 30.2833 50.2833 30.3333 50.8833 30.0167L58.0111 26.2111L65.1389 30.0167C65.7389 30.3333 66.4667 30.2889 67.0167 29.8889C67.5667 29.4889 67.8444 28.8167 67.7333 28.15L66.3611 20.0555L72.15 14.3278C72.6278 13.8555 72.8 13.15 72.5889 12.5111C72.3778 11.8722 71.8278 11.4055 71.1611 11.3055L63.1778 10.1278L59.6056 2.77777Z" fill="#D4B754" />
              <path d="M101.606 2.77777C101.311 2.16666 100.689 1.77777 100.006 1.77777C99.3222 1.77777 98.7056 2.16666 98.4056 2.77777L94.8333 10.1278L86.8556 11.3055C86.1889 11.4055 85.6333 11.8722 85.4278 12.5111C85.2222 13.15 85.3889 13.8555 85.8667 14.3278L91.6556 20.0555L90.2889 28.15C90.1778 28.8167 90.4556 29.4944 91.0056 29.8889C91.5556 30.2833 92.2833 30.3333 92.8833 30.0167L100.011 26.2111L107.139 30.0167C107.739 30.3333 108.467 30.2889 109.017 29.8889C109.567 29.4889 109.844 28.8167 109.733 28.15L108.361 20.0555L114.15 14.3278C114.628 13.8555 114.8 13.15 114.589 12.5111C114.378 11.8722 113.828 11.4055 113.161 11.3055L105.178 10.1278L101.606 2.77777Z" fill="#D4B754" />
              <path d="M143.606 2.77777C143.311 2.16666 142.689 1.77777 142.006 1.77777C141.322 1.77777 140.706 2.16666 140.406 2.77777L136.833 10.1278L128.856 11.3055C128.189 11.4055 127.633 11.8722 127.428 12.5111C127.222 13.15 127.389 13.8555 127.867 14.3278L133.656 20.0555L132.289 28.15C132.178 28.8167 132.456 29.4944 133.006 29.8889C133.556 30.2833 134.283 30.3333 134.883 30.0167L142.011 26.2111L149.139 30.0167C149.739 30.3333 150.467 30.2889 151.017 29.8889C151.567 29.4889 151.844 28.8167 151.733 28.15L150.361 20.0555L156.15 14.3278C156.628 13.8555 156.8 13.15 156.589 12.5111C156.378 11.8722 155.828 11.4055 155.161 11.3055L147.178 10.1278L143.606 2.77777Z" fill="#D4B754" />
              <path d="M185.606 2.77777C185.311 2.16666 184.689 1.77777 184.006 1.77777C183.322 1.77777 182.706 2.16666 182.406 2.77777L178.833 10.1278L170.856 11.3055C170.189 11.4055 169.633 11.8722 169.428 12.5111C169.222 13.15 169.389 13.8555 169.867 14.3278L175.656 20.0555L174.289 28.15C174.178 28.8167 174.456 29.4944 175.006 29.8889C175.556 30.2833 176.283 30.3333 176.883 30.0167L184.011 26.2111L191.139 30.0167C191.739 30.3333 192.467 30.2889 193.017 29.8889C193.567 29.4889 193.844 28.8167 193.733 28.15L192.361 20.0555L198.15 14.3278C198.628 13.8555 198.8 13.15 198.589 12.5111C198.378 11.8722 197.828 11.4055 197.161 11.3055L189.178 10.1278L185.606 2.77777Z" fill="#D4B754" />
            </svg>

          </div>
        </div>
        <div class="swiper-slide testimonial-items">
          <div class="testimonial-img tm-img-3">
            <!-- <img src="assets/images/testimonial-profile-3.png" alt=""> -->
          </div>
          <p class="testimonial-text">Today I sold my Ritz car to Bidboxx. They gave me the best price and the behavior of Mr. Manesh sharma of bidboxx was very good. I suggest please visit once to sell your old car to bidboxx for the best price. #bidboxx</p>
          <h3 class="testimonial-title">Manesh Sharma</h3>
          <div class="review-stars">
            <svg width="200" height="32" viewBox="0 0 200 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.6056 2.77777C17.3111 2.16666 16.6889 1.77777 16.0056 1.77777C15.3222 1.77777 14.7056 2.16666 14.4056 2.77777L10.8333 10.1278L2.85556 11.3055C2.18889 11.4055 1.63333 11.8722 1.42778 12.5111C1.22222 13.15 1.38889 13.8555 1.86667 14.3278L7.65556 20.0555L6.28889 28.15C6.17778 28.8167 6.45556 29.4944 7.00556 29.8889C7.55556 30.2833 8.28333 30.3333 8.88333 30.0167L16.0111 26.2111L23.1389 30.0167C23.7389 30.3333 24.4667 30.2889 25.0167 29.8889C25.5667 29.4889 25.8444 28.8167 25.7333 28.15L24.3611 20.0555L30.15 14.3278C30.6278 13.8555 30.8 13.15 30.5889 12.5111C30.3778 11.8722 29.8278 11.4055 29.1611 11.3055L21.1778 10.1278L17.6056 2.77777Z" fill="#D4B754" />
              <path d="M59.6056 2.77777C59.3111 2.16666 58.6889 1.77777 58.0056 1.77777C57.3222 1.77777 56.7056 2.16666 56.4056 2.77777L52.8333 10.1278L44.8556 11.3055C44.1889 11.4055 43.6333 11.8722 43.4278 12.5111C43.2222 13.15 43.3889 13.8555 43.8667 14.3278L49.6556 20.0555L48.2889 28.15C48.1778 28.8167 48.4556 29.4944 49.0056 29.8889C49.5556 30.2833 50.2833 30.3333 50.8833 30.0167L58.0111 26.2111L65.1389 30.0167C65.7389 30.3333 66.4667 30.2889 67.0167 29.8889C67.5667 29.4889 67.8444 28.8167 67.7333 28.15L66.3611 20.0555L72.15 14.3278C72.6278 13.8555 72.8 13.15 72.5889 12.5111C72.3778 11.8722 71.8278 11.4055 71.1611 11.3055L63.1778 10.1278L59.6056 2.77777Z" fill="#D4B754" />
              <path d="M101.606 2.77777C101.311 2.16666 100.689 1.77777 100.006 1.77777C99.3222 1.77777 98.7056 2.16666 98.4056 2.77777L94.8333 10.1278L86.8556 11.3055C86.1889 11.4055 85.6333 11.8722 85.4278 12.5111C85.2222 13.15 85.3889 13.8555 85.8667 14.3278L91.6556 20.0555L90.2889 28.15C90.1778 28.8167 90.4556 29.4944 91.0056 29.8889C91.5556 30.2833 92.2833 30.3333 92.8833 30.0167L100.011 26.2111L107.139 30.0167C107.739 30.3333 108.467 30.2889 109.017 29.8889C109.567 29.4889 109.844 28.8167 109.733 28.15L108.361 20.0555L114.15 14.3278C114.628 13.8555 114.8 13.15 114.589 12.5111C114.378 11.8722 113.828 11.4055 113.161 11.3055L105.178 10.1278L101.606 2.77777Z" fill="#D4B754" />
              <path d="M143.606 2.77777C143.311 2.16666 142.689 1.77777 142.006 1.77777C141.322 1.77777 140.706 2.16666 140.406 2.77777L136.833 10.1278L128.856 11.3055C128.189 11.4055 127.633 11.8722 127.428 12.5111C127.222 13.15 127.389 13.8555 127.867 14.3278L133.656 20.0555L132.289 28.15C132.178 28.8167 132.456 29.4944 133.006 29.8889C133.556 30.2833 134.283 30.3333 134.883 30.0167L142.011 26.2111L149.139 30.0167C149.739 30.3333 150.467 30.2889 151.017 29.8889C151.567 29.4889 151.844 28.8167 151.733 28.15L150.361 20.0555L156.15 14.3278C156.628 13.8555 156.8 13.15 156.589 12.5111C156.378 11.8722 155.828 11.4055 155.161 11.3055L147.178 10.1278L143.606 2.77777Z" fill="#D4B754" />
              <path d="M185.606 2.77777C185.311 2.16666 184.689 1.77777 184.006 1.77777C183.322 1.77777 182.706 2.16666 182.406 2.77777L178.833 10.1278L170.856 11.3055C170.189 11.4055 169.633 11.8722 169.428 12.5111C169.222 13.15 169.389 13.8555 169.867 14.3278L175.656 20.0555L174.289 28.15C174.178 28.8167 174.456 29.4944 175.006 29.8889C175.556 30.2833 176.283 30.3333 176.883 30.0167L184.011 26.2111L191.139 30.0167C191.739 30.3333 192.467 30.2889 193.017 29.8889C193.567 29.4889 193.844 28.8167 193.733 28.15L192.361 20.0555L198.15 14.3278C198.628 13.8555 198.8 13.15 198.589 12.5111C198.378 11.8722 197.828 11.4055 197.161 11.3055L189.178 10.1278L185.606 2.77777Z" fill="#D4B754" />
            </svg>

          </div>
        </div>
      </div>
      <!--     <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div> -->
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>

        <!--<section class="exclusive-featured-area pt-60 pb-60">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-7">
                        <div class="section-title text-center mb-40">
                            <h2 class="overlay-title">Our Services</h2>
                            <span class="sub-title">Services We Offer</span>
                            <h2 class="title">What We Offer !</h2>
                            <div class="line"><img src="img/title_line.png" alt="exclusive car30"></div>
                        </div>
                    </div>
                </div>
                <div class="row align-items-center align-items-xl-start">
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="exc-featured-item">
                            <div class="icon">
                                <i class="fa fa-car" aria-hidden="true"></i>
                            </div>
                            <div class="content">
                                <h5>Tell Us About Your Car</h5>
                                <p>Book an appointment with alland correct information givenin RC and get a free inspectiondone</p>
                            </div>
                        </div>
                        <div class="exc-featured-item">
                            <div class="icon">
                                <i class="fa fa-money" aria-hidden="true"></i>
                            </div>
                            <div class="content">
                                <h5>Discover The Right Price</h5>
                                <p>"Maximize your car's worth with our game-changing online auction technology."</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-4 d-lg-block">
                        <div class="exc-featured-img">
                            <img src="img/featured.png" alt="car30">
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="exc-featured-item">
                            <div class="icon">
                                <i class="fa fa-users" aria-hidden="true"></i>
                            </div>
                            <div class="content">
                                <h5>Get Linked With Our Partners!</h5>
                                <p>Having a network of 1k+ Channelpartners across the country</p>
                            </div>
                        </div>
                        <div class="exc-featured-item">
                            <div class="icon">
                                <i class="fa fa-exchange"></i>
                            </div>
                            <div class="content">
                                <h5>Get Right Price & Instant Transfer</h5>
                                <p>"Faster payments, direct toyour bank account!"</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>-->


       <!--  <section class="supportsec">
            <div class="support">
                <div class="supporttxt">

                    <h1>Check Your Car Value Now</h1>
                    <div class="valuetxt d-flex flex-row">
                        <div class="d-flex flex-column justify-content-center m-4">
                            <h4><i class="fa fa-check-square-o" aria-hidden="true"></i> Online Tentative Price</h4>
                            <h4><i class="fa fa-check-square-o" aria-hidden="true"></i> Sell From Your Home</h4>
                        </div>
                        <div class="d-flex flex-column justify-content-center m-4">
                            <h4><i class="fa fa-check-square-o" aria-hidden="true"></i> Instant Payment</h4>
                            <h4><i class="fa fa-check-square-o" aria-hidden="true"></i> Free RC Transfer</h4>
                        </div>
                    </div>
                    <button class="btn"><a style="color:#fff;" href="sell-used-car.html"> Check valuation</a></button>
                </div>
                <div class="supportimg">
                    <img src="front/img/product/compressedsupport1.png" alt="cuouple driving car30" width="550px">

                </div>
            </div>
        </section> -->


       

        <div class="sellcarad col-md-12" style="margin-top:20px;margin-bottom:50px;">
        <div class="sellcaradtxt" style="background-color:#fff !important;padding-top:0px;padding-bottom:0px;">
        <h2 style="color: #000;text-align: left;font-size:28px;margin-bottom:30px;"> Why Choose BID<span style="color: red;">BOXX </span>?</h2>
        <ul style="font-size:16px;color:#000;line-height:30px;font-weight:500;">
            <li>
                * No Commission Fees: We don't charge hidden or hefty fees. You get the full value for your car.</li>
                <li>* Transparent Transactions: All cars listed on Bidboxx go through rigorous checks, ensuring you know exactly what you're buying or
                selling.</li>
                <li>* Scrap Simplified: If your car has reached the end of its life, our scrap services are efficient and hassle-free, adhering to all
                environmental regulations.</li>
                <li>* User-Centric Support: From the initial listing to the final sale, our team is available to assist you, making the entire journey as smooth
                as possible
            </li>
        </ul>
        <p style="color: #000;font-size:16px;font-weight:500;">We believe it's time for a new era in the pre-owned car market in India—one that prioritizes trust, transparency, and customer
satisfaction. Welcome to the Bidboxx revolution, where selling, buying, or scrapping your car is no longer a chore but a breeze.</p>
        </div>
        </div>


        <!--<section class='faq-sec' id="frequentques">
            <div class='text-center'>
                <h2>Frequently Asked Questions</h2>
                <div class="line"><img src="img/title_line.png" alt="car30s"></div>
                <div class="accordion my-5 accordion-flush" id="accordionExample">
                    <div class=" faq-card card">
                        <div class="card-header" id="headingOne">
                            <h2 class="mb-0">
                                <button class="faqbtn btn btn-link btn-block text-left d-block position-relative collapsed collapsible-link " type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne" collapsible-link>
Q. Why should I sell my used car to carin30?
</button>
                            </h2>
                        </div>
                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                            <div class="card-body">
                                <strong>1.Convenience:</strong>Carin30 is known for providing a hassle-free and convenient selling experience. They simplifythe entire process of selling your used car, making it quick and easy. This means you can save time and effortcompared to traditional methods of selling, such as posting ads or dealing with potential buyers.<br>
                                <strong>2.Fast and Efficient:</strong>Carin30 understands that your time is valuable, and they aim to complete the transactionswiftly. Once you provide the necessary details about your car, they can quickly assess its value and provide youwith an offer. This efficiency ensures that you can sell your car without any prolonged delays.<br>
                                <strong>3.Competitive Offers:</strong>Carin30 strives to offer competitive prices for used cars. Their team of experts appraises yourvehicle based on its make, model, condition, and market value, ensuring you get a fair price for your car. This way,you can sell your car for a reasonable amount without the need for extensive negotiations.<br>
                                <strong>4.Safety and Trust:</strong>When selling to Carin30, you can be assured of a safe and trustworthy transaction. They are areputable company with a track record of customer satisfaction, and many people have successfully sold their carsthrough their platform.<br>
                                <strong>5.No Advertising Costs:</strong>Selling a car on your own often involves advertising expenses to reach potential buyers.With Carin30, you can avoid these costs altogether, as they take care of marketing and finding the right buyers foryour car.<br>
                                <strong>6.No Need for Repairs:</strong>Unlike some private buyers who may demand repairs or lower the price based on a car'scondition, Carin30 often buys cars as-is. This means you don't have to invest in expensive repairs or improvementsbefore selling your car.<br>
                            </div>
                        </div>
                    </div>
                    <div class="faq-card card">
                        <div class="card-header" id="headingTwo">
                            <h2 class="mb-0">
                                <button class="faqbtn btn btn-link btn-block text-left collapsed  d-block position-relative collapsed collapsible-link " type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
Q. Do you provide home inspection ?
 </button>
                            </h2>
                        </div>
                        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
                            <div class="card-body">
                                With our home inspection service, you no longer need to worry about driving your car to a physical location forinspection. We bring the inspection right to your doorstep, making the entire process convenient and efficient.Whether you have a busy schedule or simply prefer the comfort of your own home, our expert inspectors willcome to you.<br>Here's how our home inspection service works:<br>
                                <strong>1.Easy Booking:</strong>When you're ready to sell your car, simply visit our website and select your city from the list ofavailable locations. You can book an appointment right there, or if you have any questions, feel free to contactus at [Your Contact Number].<br>
                                <strong>2.Certified Inspectors:</strong>Our team of certified and experienced inspectors are well-versed in evaluating allmakes and models of cars. They have the expertise to assess your vehicle thoroughly, ensuring no detail goesunnoticed.<br>
                                <strong>3.Comprehensive Inspection:</strong>During the inspection, our professionals will meticulously examine variousaspects of your car, including its engine, transmission, brakes, tires, suspension, electronics, and more. Weleave no stone unturned to provide you with a detailed assessment of your car's condition.<br>
                                <strong>4.Transparent Reporting:</strong>After the inspection is complete, you'll receive a comprehensive report outlining thefindings. This report will include a thorough evaluation of your car's overall health, any existing issues, andsuggestions for potential improvements.<br>
                                <strong>5.Fair and Competitive Offers:</strong>Armed with the inspection report, you can confidently proceed with sellingyour car. We believe in transparency and fairness, so you can trust that our offer will be based on a genuineassessment of your car's condition.<br>
                                <strong>6.Hassle-Free Process:</strong>Selling your car to us is a seamless and straightforward process. Once you accept ouroffer, we'll handle all the paperwork and make sure the payment process is smooth and hassle-free.<br>
                            </div>
                        </div>
                    </div>
                    <div class="faq-card card">
                        <div class="card-header" id="headingThree">
                            <h2 class="mb-0">
                                <button class="faqbtn btn btn-link btn-block text-left collapsed  d-block position-relative collapsed collapsible-link " type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
Q. Can I reschedule my appointment?
</button>
                            </h2>
                        </div>
                        <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
                            <div class="card-body">
                               Need to change your appointment? No problem! Reach out to our support team at support@carin30.com, and they'lltake care of rescheduling it for you. If you prefer to handle it yourself, just log in to our website and follow the simplesteps to reschedule.
                            </div>
                        </div>
                    </div>
                    <div class="faq-card card">
                        <div class="card-header" id="headingFour">
                            <h2 class="mb-0">
                                <button class="faqbtn btn btn-link btn-block text-left collapsed  d-block position-relative collapsed collapsible-link " type="button" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
Q. How much time will you take for my car’s inspection?
</button>
                            </h2>
                        </div>
                        <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordionExample">
                            <div class="card-body">
                                Our team of skilled technicians thoroughly inspects your vehicle using over 150 quality checkpoints during awindow of 35-45 minutes. Nevertheless, certain scenarios may arise where the evaluation process could takeup to 60-70 minutes, especially if the car's condition is more complex or requires additional attention toensure a comprehensive assessment.
                            </div>
                        </div>
                    </div>
                    <div class="faq-card card">
                        <div class="card-header" id="headingFive">
                            <h2 class="mb-0">
                                <button class="faqbtn btn btn-link btn-block text-left collapsed  d-block position-relative collapsed collapsible-link " type="button" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
Q. How long will it take for the payment to be transferred?
</button>
                            </h2>
                        </div>
                        <div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordionExample">
                            <div class="card-body">
                                We endeavor to complete the payment process without delay once the deal is sealed, usually on the same day. However,there might be circumstances where it takes 1-2 days to process the payment. Rest assured, we have strict measures toensure the vehicle remains with us until payment is successfully verified.
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <button class="btn"><a class=" text-light" href="#"> Connect with Us</a></button>
                </div>
            </div>
        </section>-->








    </main>

    <!--<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg popupmodal" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" style="color:#fce530;" id="exampleModalLabel">SEND ENQUIRY</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body row">
                    <div class="col-md-6">
                        <img src="front/img/images/popupimage4.png" alt="" class="img-fluid popupimg">
                        <img src="front/img/images/popmain.png" alt="" class="img-fluid popupimg2">
                    </div>
                    <div class="col-md-6">
                        <form method="post" id="blogreportform212">
                            <div class="form-group col-md-12 pl-0">
                                <label for="name" style="color:#000; font-weight:600;">Name</label>
                                <input type="text" class="form-control appointmentinput" name="name" id="username" placeholder="Enter Your Name">
                                <div class="error text-danger" id="nameerror"></div>
                                <input type="hidden" id="lead_idss" value="0">
                            </div>
                            <div class="form-group col-md-12 pl-0">
                                <label for="name" style="color:#000; font-weight:600;">Enquiry For</label>
                                <select class="form-control appointmentinput" name="enquiry" id="enquiry">
                                <option>Buy a Car</option>
                                <option>Sell a Car</option>
                                </select>
                                <div class="error text-danger" id="enquiryerror"></div>
                            </div>
                            <div class="form-group col-md-12 pl-0">
                                <label for="phone" style="color:#000; font-weight:600;">Phone Number</label>
                                <input type="text" class="form-control appointmentinput" name="phone" id="phone_number" placeholder="Enter Phone Number">
                                <small id="emailHelp" class="form-text text-muted">We'll never share your details with anyone else.</small>
                                <div class="error text-danger" id="mobilerror"></div>
                                <div class="text-success errors" id="otpsucess"></div>
                            </div>
                            <div class="form-group " id="otpsection" style="display:none ;">
                                <label for="phone">OTP</label>
                                <input type="number" class="form-control appointmentinput" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="6" id="otp" placeholder="Enter Your OTP">
                                <div class="text-danger errors" id="otperror"></div>
                                <div class="text-success errors" id="sucess"></div>
                            </div>
                            <input type="hidden" id="reportid" name="lead_id" value="">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xm-12" style="padding:0px !important;">
                                <input type="submit" id="sendotpbutton" class="btn btn-success pt-3 pb-3" value="Send OTP">
                                <button type="button" class="btn pt-3 pb-3" id="verifyOtpBtn" onclick="verifyOtp()" style="display: none;">Verify OTP</button>
                                <p class="text-success" id="verifyOtpBtnsuccess"></p>
                            </div>
                            <form>
                    </div>

                </div>
                </form>
            </div>
        </div>
    </div>-->



<?php include 'footer.php'; ?>