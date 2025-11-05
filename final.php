<?php
session_start();
include"admin/config/config.php";
//$state_id =$_POST['state_id'];
 $my_id=$_SESSION['My_id'];


 $sql2="select * from data1 where my_id='$my_id'";
 $res2 =$db->query($sql2);
 $data2 =$res2->fetch_assoc();
 //print_r($data2);
 $id=$data2['id'];
     $veri_id =$data2['verient_id'];
     $location_id =$data2['location_id'];
     $km_id =$data2['km_id'];
     $fuel_id =$data2['fuel_id'];
     $owner_id =$data2['owner_id']; 




$sqvv="select * from varient where id='$veri_id'";
$reavvvr=$db->query($sqvv);
$yeardvv = $reavvvr->fetch_assoc();
$varient_name = $yeardvv['varient'];
$brand_id = $yeardvv['brand_id'];
$model= $yeardvv['model'];
$model_id= $yeardvv['model_id'];
$sqlbrand="select * from brand where id='$brand_id'";
$resbrand=$db->query($sqlbrand);
$branddata = $resbrand->fetch_assoc();
$brand_name = $branddata['name'];
$sqlyear="select * from model where id='$model_id'";
$resyear=$db->query($sqlyear);
$yeardata = $resyear->fetch_assoc();
$year_name = $yeardata['model'];
$sqlydd="select * from year where id='$model'";
$rexxsxyear=$db->query($sqlydd);
$yeardssata = $rexxsxyear->fetch_assoc();
$modfdd_name = $yeardssata['year'];

$sqlyssdd="select * from owner where id='$owner_id'";
$reaownerr=$db->query($sqlyssdd);
$yeardssatass = $reaownerr->fetch_assoc();
$owner_name = $yeardssatass['owner'];

$sqlysdsdd="select * from Fuletype where id='$fuel_id'";
$reaownerr1=$db->query($sqlysdsdd);
$yeardssatassw = $reaownerr1->fetch_assoc();
$fuel_name = $yeardssatassw['fueltype'];

$sq="select * from kmDriven where id='$km_id'";
$r=$db->query($sq);
$yer = $r->fetch_assoc();
$km_name = $yer['kmDriven'];

 $sqlocation="select * from location where id='$location_id'";
$ddr=$db->query($sqlocation);
$yecccr = $ddr->fetch_assoc();
$location_name = $yecccr['location'];


?>
<?php include 'header.php'; ?>


<main>
    
    <style>
        .vh{line-height:35px;}
        .appointmentinspection .btn{background:linear-gradient(90deg, rgba(0,0,0,1) 0%, rgba(53,51,205,1) 100%)!important;}
        @media only screen and (max-width: 768px) {
          .appointmentinspection .btn {
            background: linear-gradient(90deg, rgba(0, 0, 0, 1) 0%, rgba(53, 51, 205, 1) 100%) !important;
            width: 40%!important;
            padding: 14px 4px!important;
            font-size:11px!important;
        }
        }
    </style>
    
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
            gap: 15px;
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

        .expectedright h3 {
            font-family: sans-serif;
            
        }

        .expectedright h2 {
            font-family: sans-serif;
            
        }

        .expectedleft h3 {
            font-family: sans-serif;
            
        }

        .expectedleft {
            margin-top: 2rem;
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
            max-width: 75%;
        }

        .form-grp {
            height: 3rem;
        }
    </style>

<div class="crmprogress">
<div class="mainWrapper">
<div class="statusBar">
<span class="pBar" style="width:75%;"></span>
<div class="node n0 done nConfirm0">
<div class=" done m0 done nConfirm0"></div>
<span class="text t0 done nConfirm0">Basic details</span>
</div>
<div class="node n1 nConfirm1 done">
<div class="m1 nConfirm1 done"></div>
<span class="text t1 nConfirm1 done">Car Information</span>
</div>
<div class="node n2 nConfirm2 done">
<div class=" m2 nConfirm2 done"></div>
<span class="text t2 nConfirm2 done">Car Condition</span>
</div>
<div class="node n3 nConfirm3 done">
<div class="main m3 nConfirm3 done"></div>
<span class="text t3 nConfirm3 done">Expected Offer</span>
</div>
<div class="node n4 nConfirm4 ">
<div class="m4 nConfirm4"></div>
<span class="text t4 nConfirm4 done">Book appointment</span>
</div>
</div>
</div>
</div>
<section class="container-fluid inventory-list-area pt-30" style="background-image: url(https://www.unificars.com/front/img/images/hero_4.jpg);">
<div class="row" style="justify-content: center;">
<div class="col-lg-10 col-sm-12 col-xs-12">
<div class="section-title text-center mb-40">
<!--<h2 class="overlay-title">Car Valuation</h2>-->
<!--<span class="sub-title">Sell Your Car With No Fuss</span>-->
<h2 class="title">Sell your car at best price instantly from home</h2>

</div>
</div>
</div>
<div class="row">
<div class="col-md-1"></div>
<div class="col-md-5">
<aside class="inventory-sidebar">
<div class="widget inventory-widget">
<div class="inv-widget-title mb-25">
<h5 class="title">Your Car Details</h5>



</div>
<h3><span id="selectedyear"><?php echo $year_name?></span> <span id="selectedbrand"><?php echo $brand_name;?></span> 
<span id="selectedmodel"><?php echo $modfdd_name;?></span></h3>
<h5 class="vh">
    <span style="font-weight: normal;"> Varient</span> - <span id="selectedmodelvarient"><?php echo $varient_name;?></span>
</br>
<span style="font-weight: normal;">Ownership</span> - <span id="selectedowner"><?php echo $owner_name;?></span> <br>
<span style="font-weight: normal;">Km Driven</span> - <span id="selectedkmdriven"><?php echo $km_name;?></span> <br>
<span style="font-weight: normal;">Fuel</span> - <span id="selectedvarient"><?php echo $fuel_name?></span> <br>
<span style="font-weight: normal;">Location</span> - <span id="selectedvarient"><?php echo $location_name?></span> <br>
</h5>
</div>
</aside>
</div>
<div class="col-md-5 " id="verifiedmodule">
<aside class="inventory-sidebar verifymobile">
<div class="widget inventory-widget">
<div class="inv-widget-title mb-25">
<h5 class="title">Enter Details</h5>
</div>
<form method="post" class="sidebar-find-car" id="sidebar-verify-mobile">
<div class="form-grp search-box">
<input type="text" placeholder="Your Name" id="name" required name="name" style="font-family: sans-serif;">
</div>

<div class="form-grp search-box">
<input type="number" placeholder="Enter Mobile Number" required id="number" maxlength = "10" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" name="number" style="font-family: sans-serif;">
</div>
<div class="form-grp search-box">
<input type="text" placeholder="Enter Address" id="address" name="address" style="font-family: sans-serif;">
</div>

<div class="form-grp search-box">
<input type="hidden"  name="brand_name" value='<?php echo $brand_name?>'>
<input type="hidden"  name="modfdd_name" value='<?php echo $modfdd_name?>'>
<input type="hidden"  name="varient_name" value='<?php echo $varient_name?>'>
<input type="hidden"  name="km_name" value='<?php echo $km_name?>'>
<input type="hidden"  name="fuel_name" value='<?php echo $fuel_name?>'>
<input type="hidden"  name="ocation_name" value='<?php echo $location_name?>'>
</div>
<!--<div class="form-grp  verifyotp" style="display: none;">
<input type="number" id="otp" placeholder="Enter OTP to verify your mobile number" id="mobile_number" name="otpnumber">
</div>-->
<div id="passresult2"></div>
<div id="otperror" class="text-danger"></div>
<!--<button class="btn" id="sendotp">SUBMIT NOW</button>
<button type="button" class="btn" id="verifyotpbtn" onclick="verifyOtp()" style="display: none;">Verify OTP</button>-->

</div>
</aside>
</div>
<div class="col-md-5 " id="verifiedmodule1" style="display: none;">
<aside class="inventory-sidebar verifymobile">
<div class="widget inventory-widget">
<div class="expectedright  wow fadeInUp sm-margin-bottom-ten animated" data-wow-duration="300ms" style="visibility: visible; animation-duration: 300ms; animation-name: fadeInUp;">
<div class="d-flex align-items-center flex-column">
<img src="https://www.unificars.com/front/img/logo/b_logo.png" width="150">
<h3>Expected Price</h3>
<div class="carprice d-flex flex-row align-items-center">
<h3>₹</h3>
<h3 class="alt-font appear timer counter" id="showexpectedprice"> </h3>
<h2>&nbsp-&nbsp</h2>
<h3>₹</h3>
<h3 class=" alt-font appear timer counter" id="showexpectedprice1"> </h3>
</div>
<h6 class=" alert alert-success">Price May Vary On Inspection</h6>
<button class="btn btn-primary" onclick="appointmentsection()">Book Appointment </button>
<br><b> <span class="text-success " id="appointmentbooked"></span></b>
</div>
</div>
</div>
</aside>
</div>
</div>
</section>

<section class="d-flex justify-content-center align-items-center" id="appointmentsections"
style="">

<div class="appointmentsec text-center">

<div class="appointmentdate text-center" id="datesdata" style="">
<hr>

<h5>Inspection Date</h5>
<div class="appointmentinspection">
<div class=" btn-group-toggle col" data-toggle="buttons">
<?php 
date_default_timezone_set('Asia/Kolkata');
$currentDate = new DateTime();  // Get the current date and time

// Loop through the next 7 days (including today)
for ($i = 0; $i < 7; $i++) {  // Loop will run for 7 days
    // Format the date as 'Day Mon dd' (e.g., 'Mon Oct 14')
    $formattedDate = $currentDate->format('D M d');

    // Create the radio button HTML
    echo '<label class="btn btn-info m-2">';
    echo '<input type="radio" name="days"  autocomplete="off" value="' . $formattedDate . '" onclick="showslotes()"> ';
    echo $currentDate->format('D') . '<br>' . $currentDate->format('M d');
    echo '</label>';

    // Move to the next day
    $currentDate->modify('+1 day');
}
?>
</div>
</div>
<input type="hidden" name="mobile" id="hiddenvalueotp">
<div class="appointmenttime text-center mt-4" id="slotesdata" style="">
<hr>
<h5>Inspection Slot</h5>
<div class="appointmentinspection">
<div class="timeline1">
<div class=" btn-group-toggle col" data-toggle="buttons">
<label class=" btn btn-info m-2">
<input type="radio" name="timeslot" id="mintchocolate" autocomplete="off" value="10:00 am - 11:00 am" onclick="showpersonalinfo()"> 10:00 am - 11:00 am
</label>
<label class=" btn btn-info m-2">
<input type="radio" name="timeslot" id="mintchocolate" autocomplete="off" value="11:00 am - 12:00 pm" onclick="showpersonalinfo()"> 11:00 am - 12:00 pm
</label>
<label class=" btn btn-info m-2">
<input type="radio" name="timeslot" id="mintchocolate" autocomplete="off" value="12:00 pm - 01:00 pm" onclick="showpersonalinfo()"> 12:00 pm - 01:00 pm
</label>
<label class=" btn btn-info m-2">
<input type="radio" name="timeslot" id="vanilla" autocomplete="off" value="01:00 pm - 02:00 pm" onclick="showpersonalinfo()"> 01:00 pm - 02:00 pm
</label><br>
<label class=" btn btn-info m-2">
<input type="radio" name="timeslot" id="mintchocolate" autocomplete="off" value="02:00 pm - 03:00 pm" onclick="showpersonalinfo()"> 02:00 pm - 03:00 pm
</label>

<label class=" btn btn-info m-2">
<input type="radio" name="timeslot" id="vanilla" autocomplete="off" value="03:00 pm - 04:00 pm" onclick="showpersonalinfo()"> 03:00 pm - 04:00 pm
</label>
<label class=" btn btn-info m-2">
<input type="radio" name="timeslot" id="mintchocolate" autocomplete="off" onclick="showpersonalinfo()" value="05:00 pm - 06:00 pm"> 05:00 pm - 06:00 pm
</label>
<label class=" btn btn-info m-2">
<input type="radio" name="timeslot" id="vanilla" autocomplete="off" onclick="showpersonalinfo()" value="06:00 pm - 07:00 pm"> 06:00 pm - 07:00 pm
</label>
</div>
</div>
</div>
<div class="container" style="" id="detailes">


<input type="hidden" name="my_id" value='<?php echo $my_id;?>'>

<input type="submit" class="btn btn-primary" name="submit" value="Submit Now">
</div>
</form>
<?php
if(isset($_POST['submit'])){
    $timeslot =$_POST['timeslot'];
    $days =$_POST['days'];
    $address =$_POST['address'];
    $number =$_POST['number'];
    $name =$_POST['name'];
    $my_id =$_POST['my_id'];
    
    
    
     $brand_name=$_POST['brand_name'];
     $modfdd_name=$_POST['modfdd_name'];
     $varient_name=$_POST['varient_name'];
     $km_name=$_POST['km_name'];
     $fuel_name=$_POST['fuel_name'];
     $ocation_name=$_POST['ocation_name'];
    
    
    $sqlinsert="INSERT INTO `finaldata`(`name`, `number`, `address`, `my_id`, `time`, `date`) 
    VALUES ('$name','$number','$address','$my_id','$timeslot','$days')";
  $ress =$db->query($sqlinsert);
  
    if($ress){
        session_destroy();
         require_once("PHPMailer/class.phpmailer.php");
         $mail = new PHPMailer();
                        $mail->IsSMTP(); // we are going to use SM
                        $mail->SMTPAuth   = true; // enabled SMTP authentication
                        $mail->SMTPSecure = "ssl";  // prefix for secure protocol to connect to the server
                        $mail->Host       = "smtp.gmail.com";      // setting GMail as our SMTP server
                        $mail->Port       = 465;                   // SMTP port to connect to GMail
                        $mail->Username   = "techeortechnology.ankit@gmail.com";  // user email address
                        $mail->Password   = "cgiommlqttjzfylj";            // password in GMail
                        $mail->SetFrom('maneshpresent@gmail.com','BIDBOXX');  //Who is sending the email
                        $mail->AddReplyTo($email,"Enquiry For BIDBOXX (Scrap Car)");  //email address that receives the response
                        $mail->Subject    = "Enquiry For BIDBOXX";
                       
                        $html = '<p> Name is :'.$_POST["name"].' </p>';
                        $html .= '<p> Number is :'.$_POST["number"].' </p>';
                        $html .= '<p> Address is :'.$_POST["address"].' </p>';
                        $html .= '<p> Brand Name is :'.$_POST["brand_name"].' </p>';
                        $html .= '<p> Model Name is :'.$_POST["modfdd_name"].' </p>';
                        $html .= '<p> Varient Name is :'.$_POST["varient_name"].' </p>';
                        $html .= '<p> Km Driven is :'.$_POST["km_name"].' </p>';
                        $html .= '<p> Fuel :'.$_POST["fuel_name"].' </p>';
                        $html .= '<p> Your Location :'.$_POST["ocation_name"].' </p>';
                        $html .= '<p> Your Date :'.$_POST["days"].' </p>';
                        $html .= '<p> Your Timeslot :'.$_POST["timeslot"].' </p>';
                        //$html .= '<p> Type :'.$type.' </p>';
                        $mail->Body      = $html;
                        $mail->AltBody    = "User Enquiry";
                         $from = 'maneshpresent@gmail.com';
                         //$from = $email;
                        $mail->AddAddress($from, "User Enquiry");
                        //$mail->AddCC("info@gmail.com");
                        if(!$mail->Send()) {
                           echo  $msg = "Error: " . $mail->ErrorInfo;
                        } else {
                            echo $success='<p style="color:green">Your enquiry has been submitted successfully. Our team will get back to you shortly.</p>';
                            
                        }
        
        
        echo"<script>alert('Data Submited!!!');window.location.href='index.php'</script>";
    }else{
        echo"<script>alert('Try Again!!!');window.location.href='index.php'</script>";
    }
   
}

?>
</div>
</section>


</main>


<?php include 'footer.php'; ?>