<?php include 'header.php'; ?>
<?php include 'admin/config/config.php';


?>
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
<div class="pagetitle2 pt-60">
<div class="section-title text-center mb-40">

<span class="sub-title text-light">You won't just love our cars, you'll love the way you buy them.</span>
<h2 class="title text-light">Sell Your Car !</h2>
<p class="text-dark">Home/Sell Used Car</p>
<div class="line"><img src="front/img/images/title_line.png" alt=""></div>
</div>
</div>
<section class="container-fluid inventory-list-area pt-70 pb-70" id="viewmore" style="background-image: url(front/img/images/hero_4.html);">
<div class="row" style="justify-content: center;">
<div class="col-lg-10 col-sm-12 col-xs-12">
<div class="row">
<div class="col-lg-12">
<div class="section-title text-center mb-40">
<h2 class="overlay-title">Our Services</h2>
<span class="sub-title">Sell Your Car With No Fuss</span>
<h2 class="title">Sell your car at best price instantly from home</h2>
<div class="line mb-5"><img src="front/img/images/title_line.png" alt=""></div>

</div>
</div>







<div class="col-lg-12 mt-15">
<div class=" popular-selling-brand">
<h3 class="text-center">Let's select your car brand</h3>
<div class="row justify-content-center">
    <?php
    $sql="select * from brand";
    $res =$db->query($sql);
    while($row=$res->fetch_assoc()){
        $name = $row['name'];
        $id = $row['id'];
    ?>
    
    <div class="col-md-2">
     <div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand(<?php echo $id;?>,<?php echo $name;?>,'click')">
      <img src="admin/brand/<?php echo $row['brand_image'];?>" alt=""></a>
     </div>
    </div>
    <?php } ?>
    
    
    
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('28', 'Hyundai','click')">
<img src="front/img/carbrands/hyundai.png" alt=""></a>
</div>
</div>
<!--
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('26', 'Honda','click')">
<img src="front/img/carbrands/honda.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('76', 'Maruti Suzuki','click')">
<img src="front/img/carbrands/maruti%20suzuki.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('75', 'Skoda','click')">
<img src="front/img/carbrands/skoda.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('73', 'MAHINDRA','click')">
<img src="front/img/carbrands/mahindra.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('74', 'Tata','click')">
<img src="front/img/carbrands/tata.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('22', 'Ford','click')">
<img src="front/img/carbrands/ford.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('15', 'Datsun','click')">
<img src="front/img/carbrands/datsun.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('33', 'Kia','click')">
<img src="front/img/carbrands/kia.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('49', 'Nissan','click')">
<img src="front/img/carbrands/nissan.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('56', 'Renault','click')">
 <img src="front/img/carbrands/renault.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('67', 'Toyota','click')">
<img src="front/img/carbrands/toyota.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('69', 'Volkswagen','click')">
<img src="front/img/carbrands/volkswagen.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('72', 'MG HECTOR','click')">
<img src="front/img/carbrands/MG.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('11', 'Chevrolet','click')">
<img src="front/img/carbrands/chevrolte.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('20', 'FIAT','click')">
<img src="front/img/carbrands/fiat.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('70', 'Volvo','click')">
<img src="front/img/carbrands/volvo.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('32', 'Jeep','click')">
<img src="front/img/carbrands/jeep.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('5', 'Audi','click')">
<img src="front/img/carbrands/audi.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('8', 'BMW','click')">
<img src="front/img/carbrands/bmw.png" alt=""></a>
 </div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('31', 'Jaguar','click')">
<img src="front/img/carbrands/Jaguar.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('36', 'Land Rover','click')">
<img src="front/img/carbrands/land%20rover.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('44', 'Mercedes-Benz','click')">
<img src="front/img/carbrands/mercedes.png" alt=""></a>
</div>
</div>
<div class="col-md-2">
<div class="popular-selling-items" data-toggle="modal" data-target="#staticBackdrop" onclick="selectBrand('54', 'Porsche','click')">
<img src="front/img/carbrands/porshe.png" alt=""></a>
</div>
</div>-->





</div>
</div>
</div>
</div>
</div>
</aside>
</div>
</section>

<section class="fact-area features-area hiwbg">
<div class="container pt-40 pb-10" style="position: relative;">
<div class="pt-50 pb-50 text-center" style="position: relative;">
<div class="section-title text-center mb-30">
<span class="sub-title">Let Your Car Find Its New Ways: Buy Used Cars at your Tips.</span>
<h2 class="title">How We Works !</h2>
</div>
<div class="row howworksec d-flex justify-content-around">
<div class="col-lg-4 howworkcard text-center">
<img src="img/h1.png" class="img-fluid" alt="howitworks" width="100px">
<div class="hiwtxtarea px-4">
<h4 class="hiwheading">No Cost Inspection </h4>
<!-- <p class="mx-5 hiwpara">Wide range of cars with more than 150 + points inspection.</p> -->
</div>
</div>
<div class="col-lg-4 howworkcard text-center">
<img src="img/h2.png" class="img-fluid" alt="howitworks" width="100px">
<div class="hiwtxtarea px-4">
<h4 class="hiwheading">150 Checkpoints</h4>
<!--  <p class="mx-5 hiwpara">We Provide clean and sanitized cars for each test drive. </p> -->
</div>
</div>
<div class="col-lg-4 howworkcard text-center">
<img src="img/h3.png" class="img-fluid" alt="howitworks" width="100px">
<div class="hiwtxtarea px-4">
<h4 class="hiwheading">Instant Transection</h4>
<!-- p class="mx-5 hiwpara"> We Provide online payment Option with doorstep delivery. </p> -->
</div>
</div>
</div>
<button class="cta mt-5">
<span><a href="#"> Buy a Car</a></span>
<svg viewBox="0 0 13 10" height="10px" width="15px">
<path d="M1,5 L11,5"></path>
<polyline points="8 1 12 5 8 9"></polyline>
</svg>
</button>
</div>
</div>
</section>


<section class='faq-sec' id="frequentques">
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
</section>


<?php include 'footer.php'; ?>

</div>

</main>
<script data-cfasync="false" src="https://cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script>
    // $(document).ready(() => {
    //     $('.owl-carousel').owlCarousel({
    //         loop: true,
    //         margin: 10,
    //         nav: false,
    //         dots: false,
    //         items: 1,
    //         autoplay: true
    //     })
    // });
    $(window).on('load', function() {

        showmodel(sessionStorage.getItem('buyid'));



    });
</script>


<script data-cfasync="false" src="cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script src="front/js/vendor/jquery-3.5.0.min.js"></script>
<script src="front/js/popper.min.js"></script>
<script src="front/js/bootstrap.min.js"></script>
<script src="front/js/isotope.pkgd.min.js"></script>
<script src="front/js/imagesloaded.pkgd.min.js"></script>
<script src="front/js/jquery.magnific-popup.min.js"></script>
<script src="front/js/jquery.nice-select.min.js"></script>
<script src="front/js/owl.carousel.min.js"></script>
<script src="front/js/jquery.odometer.min.js"></script>
<script src="front/js/jquery.accrue.min.js"></script>
<script src="front/js/jquery.appear.js"></script>
<script src="front/js/jarallax.min.js"></script>
<script src="front/js/slick.min.js"></script>
<script src="front/js/ajax-form.js"></script>
<script src="front/js/wow.min.js"></script>
<script src="front/js/aos.js"></script>
<script src="front/js/plugins.js"></script>
<script src="front/js/main.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.2/bootstrap3-typeahead.min.js"></script>
<script src="front/js/sellyourcar.js"></script>
</body>


</html>