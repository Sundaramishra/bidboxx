<?php include 'header.php'; ?>


<script src="../code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script>
    $(window).on('load', function() {
        sessionStorage.setItem('sellid', '');
        sessionStorage.setItem('sellbrand', '');
    });
</script>
<style>
    .carcardinfosss {
        padding: 4px 10px !important;
        border-radius: 8px !important;
        background-color: #fafafa !important;
        /* box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px !important; */
        color: #003d79;
    }

    .carcardinfo {
        padding: 4px 10px !important;
        border-radius: 8px !important;
        background-color: #fafafa !important;
        /* box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px !important; */
        color: #003d79;
    }
</style>
<main>
<meta name="csrf-token" content="9KFyWWOEATs1FIOAIAKzZmoRJ5jMlFFepFFTbA5F" />
<div class="pagetitle pt-60">
<div class="section-title text-center mb-40">

<span class="sub-title text-light">You won't just love our cars, you'll love the way you buy them.</span>
<h2 class="title text-light">Buy Your Car Now !</h2>
<p class="text-dark">Home/Buy Used Car</p>
<div class="line"><img src="front/img/images/title_line.png" alt=""></div>
</div>
</div>

<section class="inventory-list-area  pt-60 pb-60">
<div class="container">
<div class="row mb-3">
<div class="col-md-12">
<div class="car_details">
<div class="branddata-cont">
<div class="branddata">
<p class="selectedBrandName buybrandhead" data-toggle="modal" data-target="#brandstaticBackdrop">Brand</p>
<span class="close brandhead " onclick="removefilter('brand')" id="brandclose">x</span>
</div>
<div id="activeModel" class="branddata " style="pointer-events:none;">
<p class="selectedModel buybrandhead" data-toggle="modal" data-target="#modelstaticBackdrop" onclick="showmodel()">Model</p>
<span class="close" onclick="removefilter('model')" id="modelclose">x</span>
</div>
<div id="activeYear" class="branddata" style="pointer-events:none;">
<p class="selectedYear buybrandhead" data-toggle="modal" data-target="#yearstaticBackdrop">Year</p>
<span class="close" onclick="removefilter('year')" id="yearclose">x</span>
</div>
</div>
</div>
</div>
</div>
<div class="row justify-content-center" id="selectionfilters">
<div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
<div class=" latest-car-item mb-60">
<div class="latest-car-thumb mb-15">
<a href="buy-used-cars/maruti-wagon-r/2021/unc-13666.html">
<img src="../crm.unificars.com/uploads/website/202305161606Group%2013.jpg" alt="Maruti Wagon-R 2021">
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
<img src="../crm.unificars.com/uploads/website/202305101704Group%2014.jpg" alt="JAGUAR XF 2013">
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
<img src="../crm.unificars.com/uploads/website/202305051641Group%2012.jpg" alt="HONDA CITY 2012">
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
 <img src="../crm.unificars.com/uploads/website/202305081722Group%2017.jpg" alt="Maruti Baleno 2018">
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
<img src="../crm.unificars.com/uploads/website/202305041700Group%2023.jpg" alt="Jaguar XE 2017">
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
<img src="../crm.unificars.com/uploads/website/202305031659Group%207.jpg" alt="Skoda Rapid 2015">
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
<div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
<div class=" latest-car-item mb-60">
<div class="latest-car-thumb mb-15">
<a href="buy-used-cars/maruti-alto-800/2014/unc-11283.html">
<img src="../crm.unificars.com/uploads/website/202305091745Group%2017.jpg" alt="MARUTI ALTO 800 2014">
</a>
</div>
<div class="latest-car-content">
<div class="latest-car-content-top">
<h5><a href="buy-used-cars/maruti-alto-800/2014/unc-11283.html">MARUTI ALTO 800 - 2014 <br>
<p>LXI Manual </p>
</a></h5>
<span class="price">₹ 2,25,000</span>
</div>
<div class="row justify-content-around my-2">
<div class="carcardinfo carkm">
<p> 71000 km</p>
</div>
<div class="carcardinfo carowner">
<p>
1st Owner
</p>
</div>
<div class="carcardinfo carowner">
<p>
CNG
</p>
</div>
<div class="carcardinfo carother">
<p>UP14</p>
</div>
</div>


</div>
</div>
</div>
<div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
<div class="ribbon red"><span>SOLD OUT</span></div>
<div class="sold-car-item latest-car-item mb-60">
<div class="latest-car-thumb mb-15">
<a href="buy-used-cars/maruti-suzuki-brezza/2021/unc-11136.html">
<img src="../crm.unificars.com/uploads/website/202305061435Group%2018.jpg" alt="Maruti Suzuki Brezza 2021">
</a>
</div>
<div class="latest-car-content">
<div class="latest-car-content-top">
<h5><a href="buy-used-cars/maruti-suzuki-brezza/2021/unc-11136.html">Maruti Suzuki Brezza - 2021 <br>
<p>LXI Manual </p>
</a></h5>
<span class="price">₹ 7,75,000</span>
</div>
<div class="row justify-content-around my-2">
<div class="carcardinfo carkm">
<p> 10630</p>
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
<p>DL9C</p>
</div>
</div>


</div>
</div>
</div>
<div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
<div class=" latest-car-item mb-60">
<div class="latest-car-thumb mb-15">
<a href="buy-used-cars/audi-a4/2017/unc-10762.html">
<img src="../crm.unificars.com/uploads/website/202304031825WhatsApp%20Image%202023-04-03%20at%206.24.40%20PM.jpg" alt="Audi A4 2017">
</a>
</div>
<div class="latest-car-content">
<div class="latest-car-content-top">
<h5><a href="buy-used-cars/audi-a4/2017/unc-10762.html">Audi A4 - 2017 <br>
<p>35 TDI Automatic </p>
</a></h5>
<span class="price">₹ 23,50,000</span>
</div>
<div class="row justify-content-around my-2">
<div class="carcardinfo carkm">
<p> 132000 Km</p>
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
<div class=" latest-car-item mb-60">
<div class="latest-car-thumb mb-15">
 <a href="buy-used-cars/toyota-innova/2014/unc-10695.html">
<img src="../crm.unificars.com/uploads/website/202304011545Group%205.jpg" alt="TOYOTA INNOVA 2014">
</a>
</div>
<div class="latest-car-content">
<div class="latest-car-content-top">
<h5><a href="buy-used-cars/toyota-innova/2014/unc-10695.html">TOYOTA INNOVA - 2014 <br>
<p>VX Manual </p>
</a></h5>
<span class="price">₹ 7,00,000</span>
</div>
<div class="row justify-content-around my-2">
<div class="carcardinfo carkm">
<p> 87000 km</p>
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
<p>DL3C</p>
</div>
</div>


</div>
</div>
</div>
<div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
<div class=" latest-car-item mb-60">
<div class="latest-car-thumb mb-15">
<a href="buy-used-cars/audi-a6/2014/unc-10671.html">
<img src="../crm.unificars.com/uploads/website/202303301630Group%205.jpg" alt="Audi A6 2014">
</a>
</div>
<div class="latest-car-content">
<div class="latest-car-content-top">
<h5><a href="buy-used-cars/audi-a6/2014/unc-10671.html">Audi A6 - 2014 <br>
<p>2.0 TDI Automatic </p>
</a></h5>
<span class="price">₹ 10,25,000</span>
</div>
<div class="row justify-content-around my-2">
<div class="carcardinfo carkm">
<p> 90448 Km</p>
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
<p>DL1C</p>
</div>
</div>


</div>
</div>
</div>
<div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
<div class=" latest-car-item mb-60">
<div class="latest-car-thumb mb-15">
<a href="buy-used-cars/skoda-octavia/2014/unc-10670.html">
<img src="../crm.unificars.com/uploads/website/2023033015147.jpg" alt="Skoda Octavia 2014">
</a>
</div>
<div class="latest-car-content">
<div class="latest-car-content-top">
<h5><a href="buy-used-cars/skoda-octavia/2014/unc-10670.html">Skoda Octavia - 2014 <br>
<p>ELEGANCE 2.0 TDI Automatic </p>
</a></h5>
<span class="price">₹ 5,99,000</span>
</div>
<div class="row justify-content-around my-2">
<div class="carcardinfo carkm">
<p> 65000 Km</p>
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
<div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
<div class="ribbon red"><span>SOLD OUT</span></div>
<div class="sold-car-item latest-car-item mb-60">
<div class="latest-car-thumb mb-15">
 <a href="buy-used-cars/mercedes-c250/2013/unc-10668.html">
<img src="../crm.unificars.com/uploads/website/2023033014207.jpg" alt="Mercedes C250 2013">
</a>
</div>
<div class="latest-car-content">
<div class="latest-car-content-top">
<h5><a href="buy-used-cars/mercedes-c250/2013/unc-10668.html">Mercedes C250 - 2013 <br>
<p>C220 CDI Automatic </p>
</a></h5>
<span class="price">₹ 4,25,000</span>
</div>
<div class="row justify-content-around my-2">
<div class="carcardinfo carkm">
<p> 52200 Km</p>
</div>
<div class="carcardinfo carowner">
<p>
2nd Owner
</p>
</div>
<div class="carcardinfo carowner">
<p>
Petrol
</p>
</div>
<div class="carcardinfo carother">
<p>UP16</p>
</div>
</div>


</div>
</div>
</div>
<div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
<div class=" latest-car-item mb-60">
<div class="latest-car-thumb mb-15">
<a href="buy-used-cars/maruti-suzuki-brezza/2019/unc-10667.html">
<img src="../crm.unificars.com/uploads/website/202303301318Group%202.jpg" alt="Maruti Suzuki Brezza 2019">
</a>
</div>
<div class="latest-car-content">
<div class="latest-car-content-top">
<h5><a href="buy-used-cars/maruti-suzuki-brezza/2019/unc-10667.html">Maruti Suzuki Brezza - 2019 <br>
<p>VDI Manual </p>
</a></h5>
<span class="price">₹ 8,99,000</span>
</div>
<div class="row justify-content-around my-2">
<div class="carcardinfo carkm">
<p> 52166 Km</p>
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
<p>DL12</p>
</div>
</div>


</div>
</div>
</div>
<div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
<div class=" latest-car-item mb-60">
<div class="latest-car-thumb mb-15">
<a href="buy-used-cars/hyundai-verna/2013/unc-10664.html">
<img src="../crm.unificars.com/uploads/website/2023033012327.jpg" alt="Hyundai Verna 2013">
</a>
</div>
<div class="latest-car-content">
<div class="latest-car-content-top">
<h5><a href="buy-used-cars/hyundai-verna/2013/unc-10664.html">Hyundai Verna - 2013 <br>
<p>SX 1.6 Manual </p>
</a></h5>
<span class="price">₹ 4,49,000</span>
</div>
<div class="row justify-content-around my-2">
<div class="carcardinfo carkm">
<p> 82707 km</p>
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
<p>DL8C</p>
</div>
</div>


</div>
</div>
</div>
<div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
<div class="ribbon red"><span>SOLD OUT</span></div>
<div class="sold-car-item latest-car-item mb-60">
<div class="latest-car-thumb mb-15">
 <a href="buy-used-cars/tata-nexon/2019/unc-10441.html">
<img src="../crm.unificars.com/uploads/website/2023032415297.jpg" alt="Tata Nexon 2019">
</a>
</div>
<div class="latest-car-content">
<div class="latest-car-content-top">
<h5><a href="buy-used-cars/tata-nexon/2019/unc-10441.html">Tata Nexon - 2019 <br>
<p>KRAZ+ AMT 1.2 Automatic </p>
</a></h5>
<span class="price">₹ 7,75,000</span>
</div>
<div class="row justify-content-around my-2">
<div class="carcardinfo carkm">
<p> 46000 Km</p>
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
<p>DL12</p>
</div>
</div>


</div>
</div>
</div>
<div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
<div class=" latest-car-item mb-60">
<div class="latest-car-thumb mb-15">
<a href="buy-used-cars/renault-kwid/2018/unc-10373.html">
<img src="../crm.unificars.com/uploads/website/202305081747Group%2025.jpg" alt="RENAULT KWID 2018">
</a>
</div>
<div class="latest-car-content">
<div class="latest-car-content-top">
<h5><a href="buy-used-cars/renault-kwid/2018/unc-10373.html">RENAULT KWID - 2018 <br>
<p>RXT1.0 Manual </p>
</a></h5>
<span class="price">₹ 2,50,000</span>
</div>
<div class="row justify-content-around my-2">
<div class="carcardinfo carkm">
<p> 19000</p>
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
<p>UP85</p>
</div>
</div>


</div>
</div>
</div>
<div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
<div class=" latest-car-item mb-60">
<div class="latest-car-thumb mb-15">
<a href="buy-used-cars/audi-tt/201213/unc-10311.html">
<img src="../crm.unificars.com/uploads/website/2023032317267.jpg" alt="Audi TT 2012/13">
</a>
</div>
<div class="latest-car-content">
<div class="latest-car-content-top">
<h5><a href="buy-used-cars/audi-tt/201213/unc-10311.html">Audi TT - 2012/13 <br>
<p>2.0TFSI QUATTRO Automatic </p>
</a></h5>
<span class="price">₹ 19,00,000</span>
</div>
<div class="row justify-content-around my-2">
<div class="carcardinfo carkm">
<p> 83613 km</p>
</div>
<div class="carcardinfo carowner">
<p>
2nd Owner
</p>
</div>
<div class="carcardinfo carowner">
<p>
Petrol
</p>
</div>
<div class="carcardinfo carother">
<p>DL8C</p>
</div>
</div>


</div>
</div>
</div>
<div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
<div class="ribbon red"><span>SOLD OUT</span></div>
<div class="sold-car-item latest-car-item mb-60">
<div class="latest-car-thumb mb-15">
<a href="buy-used-cars/maruti-ertiga-zxi-at-smart/2019/unc-8160.html">
<img src="../crm.unificars.com/uploads/website/20230317153327%201.jpg" alt="Maruti Ertiga Zxi AT Smart 2019">
</a>
</div>
<div class="latest-car-content">
<div class="latest-car-content-top">
<h5><a href="buy-used-cars/maruti-ertiga-zxi-at-smart/2019/unc-8160.html">Maruti Ertiga Zxi AT Smart - 2019 <br>
<p>SMART HYBRID AT ZXI Manual </p>
</a></h5>
<span class="price">₹ 9,99,999</span>
</div>
<div class="row justify-content-around my-2">
<div class="carcardinfo carkm">
<p> 55486 Km</p>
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
<p>DL8C</p>
</div>
</div>


</div>
</div>
</div>
<div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two">
<div class=" latest-car-item mb-60">
<div class="latest-car-thumb mb-15">
<a href="buy-used-cars/renault-kwid-rxt-opt/2017/unc-8159.html">
<img src="../crm.unificars.com/uploads/website/202303161450Kwid_2017_Petrol(6).jpg" alt="Renault KWID Rxt OPT 2017">
</a>
</div>
<div class="latest-car-content">
<div class="latest-car-content-top">
<h5><a href="buy-used-cars/renault-kwid-rxt-opt/2017/unc-8159.html">Renault KWID Rxt OPT - 2017 <br>
<p>RTX 1.0sce option Manual </p>
</a></h5>
<span class="price">₹ 2,38,000</span>
</div>
<div class="row justify-content-around my-2">
<div class="carcardinfo carkm">
<p> 37000 km</p>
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
<a href="buy-used-cars/hyundai-i10/2013/unc-8158.html">
<img src="../crm.unificars.com/uploads/website/202303151814Hyundai%20i10%20Magna_2013_(5).png" alt="Hyundai i10 2013">
</a>
</div>
<div class="latest-car-content">
<div class="latest-car-content-top">
<h5><a href="buy-used-cars/hyundai-i10/2013/unc-8158.html">Hyundai i10 - 2013 <br>
<p>Magna 1.2 Manual </p>
</a></h5>
<span class="price">₹ 2,40,000</span>
</div>
<div class="row justify-content-around my-2">
<div class="carcardinfo carkm">
<p> 73500 Km</p>
</div>
<div class="carcardinfo carowner">
<p>
1st Owner
</p>
</div>
<div class="carcardinfo carowner">
<p>
CNG/Petrol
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
<a href="buy-used-cars/maruti-suzuki-wagon-r/2019/unc-7478.html">
<img src="../crm.unificars.com/uploads/website/2023031419098.jpg" alt="Maruti Suzuki Wagon-R 2019">
</a>
</div>
<div class="latest-car-content">
<div class="latest-car-content-top">
<h5><a href="buy-used-cars/maruti-suzuki-wagon-r/2019/unc-7478.html">Maruti Suzuki Wagon-R - 2019 <br>
<p>ZXI Manual </p>
</a></h5>
<span class="price">₹ 4,85,000</span>
</div>
<div class="row justify-content-around my-2">
<div class="carcardinfo carkm">
<p> 43000 km</p>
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
<p>DL12</p>
</div>
</div>


</div>
</div>
</div>
</div>
</div>
</section>
<div class="modal fade" id="brandstaticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered modal-lg">
<div class="modal-content">
<div class="modal-body">
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span>
</button>
<div class="">
<div id="m1" class="w3-container city commonclass">
<div class="">
<form action="#" autocomplete="off">
<div class="row">
<div class="col-9  col-md-10 col-lg-10 col-sm-10 col-xm-10">
<h5 class="title">Select Your Brand Name</h5>
</div>
</div>
<br>
<div class="row">
<div class="col-10  col-md-9 col-lg-11 col-sm-9 col-xm-9">
<input type="search" class="form-control" id="searchbrand" id="searchbrand" placeholder="Search Car Brand">
 </div>
<div class="col-2 col-md-2 col-lg-1 col-sm-2 col-xm-2 ">
<div style="padding:7px;"> <a href="#0"><i class="fa fa-search fafa_search_style"></i></a></div>
</div>
</div>
<div class="mt-15">
<div class="row justify-content-center">
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('28', 'Hyundai')">
<img src="front/img/carbrands/hyundai.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('26', 'Honda')">
<img src="front/img/carbrands/honda.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('76', 'Maruti Suzuki')">
<img src="front/img/carbrands/maruti%20suzuki.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('75', 'Skoda')">
<img src="front/img/carbrands/skoda.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('73', 'MAHINDRA')">
<img src="front/img/carbrands/mahindra.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('74', 'Tata')">
 <img src="front/img/carbrands/tata.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('22', 'Ford')">
<img src="front/img/carbrands/ford.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('15', 'Datsun')">
<img src="front/img/carbrands/datsun.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('33', 'Kia')">
<img src="front/img/carbrands/kia.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('49', 'Nissan')">
<img src="front/img/carbrands/nissan.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('56', 'Renault')">
<img src="front/img/carbrands/renault.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('67', 'Toyota')">
<img src="front/img/carbrands/toyota.png" alt="">
</a>
</div>
</div>
 <div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('69', 'Volkswagen')">
<img src="front/img/carbrands/volkswagen.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('72', 'MG HECTOR')">
<img src="front/img/carbrands/MG.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('11', 'Chevrolet')">
<img src="front/img/carbrands/chevrolte.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('20', 'FIAT')">
<img src="front/img/carbrands/fiat.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('70', 'Volvo')">
<img src="front/img/carbrands/volvo.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('32', 'Jeep')">
<img src="front/img/carbrands/jeep.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('5', 'Audi')">
 <img src="front/img/carbrands/audi.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('8', 'BMW')">
<img src="front/img/carbrands/bmw.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('31', 'Jaguar')">
<img src="front/img/carbrands/Jaguar.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('36', 'Land Rover')">
<img src="front/img/carbrands/land%20rover.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('44', 'Mercedes-Benz')">
<img src="front/img/carbrands/mercedes.png" alt="">
</a>
</div>
</div>
<div class="col-md-2" style='padding: 0px 5px'>
<div class="popular-selling-items">
<a href="#" onclick="addbrandtochip('54', 'Porsche')">
<img src="front/img/carbrands/porshe.png" alt="">
</a>
</div>
</div>
</div>
</div>
<div id="">
<div class="mt-4 overflow_100p " id="style-1">
<div class="row_padding_l_r_20 " id="showBrandSearch"></div>
</div>
</div>
</form>
</div>
</div>
</div> 
</div>
</div>
</div>
</div>
<div class="modal fade" id="modelstaticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered modal-lg">
<div class="modal-content">
<div class="modal-body">
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span>
</button>
<div class="">
<div id="m1" class="w3-container city commonclass">
<div class="">
<form action="#" autocomplete="off">
<div class="row">
<div class="col-9  col-md-10 col-lg-10 col-sm-10 col-xm-10">
<h5 class="title">Select <span class="selectedBrandName"></span> Model</h5>
</div>
</div>
<br>
<div class="row">
<div class="col-2 col-md-2 col-lg-1 col-sm-2 col-xm-2">
<div style="padding:7px;"><a href="#0"><i class="fa fa-search fafa_search_style"></i></a></div>
</div>
<div class="col-10 col-md-9 col-lg-11 col-sm-9 col-xm-9">
<input type="search" class="form-control" id="searchmodel" id="searchmodel" placeholder="Search Car Model">
</div>
</div>
<div class="mt-15">
<div class="row" id="carmodels">
</div>
</div>
<div id="">
<div class="mt-4 overflow_100p " id="style-1">
<div class="row_padding_l_r_20 " id="showBrandSearch"></div>
</div>
</div>
</form>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="modal fade" id="yearstaticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered modal-lg">
<div class="modal-content">
<div class="modal-body">
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span>
</button>
<div class="">
<div id="m1" class="w3-container city commonclass">
<div class="">
<form action="#" autocomplete="off">
<div class="row">
<div class="col-9  col-md-10 col-lg-10 col-sm-10 col-xm-10">
<h5 class="title">Select Year</h5>
</div>
</div>
<div class="mt-15">
<div class="row">
<ul class="list-inline" style="display: contents;">
<li onclick="selectyear('2023')">
<p>2023</p>
</li>
<li onclick="selectyear('2022')">
<p>2022</p>
</li>
<li onclick="selectyear('2021')">
<p>2021</p>
</li>
<li onclick="selectyear('2020')">
<p>2020</p>
</li>
<li onclick="selectyear('2019')">
<p>2019</p>
</li>
<li onclick="selectyear('2018')">
<p>2018</p>
</li>
<li onclick="selectyear('2017')">
<p>2017</p>
</li>
<li onclick="selectyear('2016')">
<p>2016</p>
</li>
<li onclick="selectyear('2015')">
<p>2015</p>
</li>
<li onclick="selectyear('2014')">
<p>2014</p>
</li>
<li onclick="selectyear('2013')">
<p>2013</p>
</li>
<li onclick="selectyear('2012')">
<p>2012</p>
</li>
<li onclick="selectyear('2011')">
<p>2011</p>
</li>
<li onclick="selectyear('2010')">
<p>2010</p>
</li>
<li onclick="selectyear('2009')">
<p>2009</p>
</li>
<li onclick="selectyear('2008')">
<p>2008</p>
</li>
</ul>
</div>
</div>
<div id="">
<div class="mt-4 overflow_100p " id="style-1">
<div class="row_padding_l_r_20 " id="showBrandSearch"></div>
</div>
</div>
</form>
</div>
</div>
</div>
</div>
</div>
</div>
</div>

<section class='faq-sec'>
<div class='text-center'>
<h2>Frequently Asked Questions</h2>
<div class="line"><img src="front/img/images/title_line.png" alt="Unifi Cars"></div>
<div class="accordion my-5 accordion-flush" id="accordionExample">
<div class=" faq-card card">
<div class="card-header" id="headingOne">
<h2 class="mb-0">
<button class="faqbtn btn btn-link btn-block text-left d-block position-relative collapsed collapsible-link " type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne" collapsible-link>
Q. What happens when the contract is sealed?
</button>
</h2>
</div>
<div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
<div class="card-body">
<p>You have one day to finish all the necessary paperwork and deliver the car to us after the token has been paid to you and the channel partner has requested it. If you don't do this, you'll have to pay us back double the token amount. If the stock in is delayed for more than three days (except in instances when it is delayed due to NOC, LFC, Challan, etc.), a processing fee of INR 500 per day would be charged.</p>
</div>
</div>
</div>
<div class="faq-card card">
<div class="card-header" id="headingTwo">
<h2 class="mb-0">
<button class="faqbtn btn btn-link btn-block text-left collapsed  d-block position-relative collapsed collapsible-link " type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
Q. What payment methods do you accept?
</button>
</h2>
</div>
<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
<div class="card-body">
<p>We currently provide IMPS, NEFT, UPI and RTGS (Real Time Gross Settlement) as our Four payment options.</p>
</div>
</div>
</div>
<div class="faq-card card">
<div class="card-header" id="headingThree">
<h2 class="mb-0">
<button class="faqbtn btn btn-link btn-block text-left collapsed  d-block position-relative collapsed collapsible-link " type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
Q. How long does it take to transmit the RC of the car?
</button>
</h2>
</div>
<div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
<div class="card-body">
<p>The transfer of ownership to the new buyer takes roughly 180 days. Depending on the finalization of the ultimate buyer and the RTO regulations, this may change. Even after you sell the car, you are still protected by the indemnity clause in the T&Cs.
Please take note that this situation is not rare at this time; after purchasing the vehicle, we transfer it to one of our channel partners, who then repair it and sell it to a different customer. This is a drawn-out procedure, and additional time is required to wait at the RTO for the transfer procedure to be finished.
</p>
</div>
</div>
</div>
<div class="faq-card card">
<div class="card-header" id="headingFive">
<h2 class="mb-0">
<button class="faqbtn btn btn-link btn-block text-left collapsed  d-block position-relative collapsed collapsible-link " type="button" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
Q. Does the RC transfer process at the RTO necessitate my actual presence there?
</button>
</h2>
</div>
<div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordionExample">
<div class="card-body">
<p>Yes, the Customer must assist with all necessary formalities whenever necessary to ensure a seamless transfer of ownership of the Vehicle. These formalities may include, but are not limited to, personal appearances before officials from the government, such as the RTO (Party Peshi).</p>
</div>
</div>
</div>
</div>
<div>
<button class="btn"><a class=" text-light" href="contact.html"> Connect with Us</a></button>
</div>
</div>
</section>
</main>
<script src="front/js/vendor/jquery-3.5.0.min.js"></script>
<script src="front/js/lookingforacar.js"></script>
<script src="../cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.2/bootstrap3-typeahead.min.js"></script>


<?php include 'footer.php'; ?>