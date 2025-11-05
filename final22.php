<?php
session_start();
include"admin/config/config.php";
  $my_id=$_SESSION['My_id'];
  $sql2="select * from scrap where my_id='$my_id'";
 $res2 =$db->query($sql2);
 $data2 =$res2->fetch_assoc();
 $id=$data2['id'];
     $location_id =$data2['location_id'];
     $km_id =$data2['km_id'];
     $fuel_id =$data2['fuel_id'];
     $brand_id =$data2['brand_id'];
     $model_id =$data2['model_id'];
     $year_id =$data2['year_id'];
    




$sqlbrand="select * from brand where id='$brand_id'";
$resbrand=$db->query($sqlbrand);
$branddata = $resbrand->fetch_assoc();
$brand_name = $branddata['name'];
$sqlyear="select * from model where id='$year_id'";
$resyear=$db->query($sqlyear);
$yeardata = $resyear->fetch_assoc();
$year_name = $yeardata['model'];
$sqlydd="select * from year where id='$model_id'";
$rexxsxyear=$db->query($sqlydd);
$yeardssata = $rexxsxyear->fetch_assoc();
$modfdd_name = $yeardssata['year'];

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
<h3><span id="selectedyear"><?php echo $year_name?></span> <span id="selectedbrand"><?php echo $brand_name;?></span> <span id="selectedmodel"><?php echo $modfdd_name;?></span></h3>
<h5 class="vh">
 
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
<form method="post" enctype='multipart/form-data' class="sidebar-find-car">
<div class="form-grp search-box">
<input type="text" placeholder="Your Name" id="name" required name="name" style="font-family: sans-serif;">
<input type="hidden" name="year" value="<?php echo $year_name?>" >
<input type="hidden" name="brand" value="<?php echo $brand_name;?>" >
<input type="hidden" name="model" value="<?php echo $modfdd_name;?>" >
<input type="hidden" name="km" value="<?php echo $km_name;?>" >
<input type="hidden" name="fuel" value="<?php echo $fuel_name?>" >
<input type="hidden" name="location" value="<?php echo $location_name?>" >
</div>
<div class="form-grp search-box">
<input type="number" placeholder="Enter Mobile Number" required id="number" name="number"oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength = "10"
	 type = "number" style="font-family: sans-serif;">
</div>
<div class="form-grp search-box">
<input type="text" placeholder="Enter Address" id="address" required name="address" style="font-family: sans-serif;">
</div>

<div id="passresult2"></div>
<div id="otperror" class="text-danger"></div>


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
    <div class="container">
          
        <div class='row'>
            <div class="col-lg-10 offset-lg-1">
                <div class="row">
                    <div class="col-lg-8 text-center offset-lg-2">
                        
                     
   

                    <ul class="ysnoss">
                        <li class="alrtsysno">Do you want to attach vehicle images and videos?</li>
                        <li class=" show"><input type="radio" name="btn" value="Yes"><span>Yes</span></li>
                        <li class=" hide"><input type="radio" name="btn" value="No" checked>No</li>
                    </ul>
                    </div>
                    
                </div>
               <div class="vichlessd">
             <div class="row " >
                 
                 
                  <div class="form-group col-lg-6">
                <label for="staticEmail" class=" col-form-label">RC Image</label>
                <div class="col-sm-12">
                  <input type="file"  name="image1" class="form-control" id="" value="" >
                </div>
              </div>
               <div class="form-group col-lg-6">
                <label for="staticEmail" class=" col-form-label">Front Right</label>
                <div class="col-sm-12">
                  <input type="file" name="image2" class="form-control" id="" value=""  >
                </div>
              </div>
               <div class="form-group col-lg-6">
                <label for="staticEmail" class=" col-form-label">Rear Left</label>
                <div class="col-sm-12">
                  <input type="file" name="image3" class="form-control" id="" value=""  >
                </div>
              </div> <div class="form-group col-lg-6">
                <label for="staticEmail" class=" col-form-label">Front Right Tyres</label>
                <div class="col-sm-12">
                  <input type="file" name="image4" class="form-control" id="" value=""  >
                </div>
              </div> <div class="form-group col-lg-6">
                <label for="staticEmail" class=" col-form-label">Front Left Tyres</label>
                <div class="col-sm-12">
                  <input type="file" name="image5" class="form-control" id="" value="" >
                </div>
              </div> 
              <div class="form-group col-lg-6">
                <label for="staticEmail" class=" col-form-label">Rear Right Tyres</label>
                <div class="col-sm-12">
                  <input type="file" name="image6" class="form-control" id="" value=""  >
                </div>
              </div>
              <div class="form-group col-lg-6">
                <label for="staticEmail" class=" col-form-label">Rear Left Tyres</label>
                <div class="col-sm-12">
                  <input type="file" name="image7" class="form-control" id="" value=""  >
                </div>
              </div>
              
              
           <div class="form-group col-lg-6">
                <label for="inputPassword" class=" col-form-label">Video</label>
                <div class="col-sm-12">
                
                   <input type="file" class="form-control" name="video" id="video" accept="video/*"  >
                </div>
              </div>
             
             </div>
             </div>
              <input type='hidden' name='my_id' value="<?php echo $my_id?>">
               <div class="form-group col-lg-12 text-center">
              
                <div class="col-sm-12">
                  <input type="submit" class="btn btn-info" name='submit33' value="Submit">
                </div>
              </div>
              </div>
            </form>
            
      
          
           
       
      
    </div>
    </div>
   

<?php
if(isset($_POST['submit33'])){
 $btn = $_POST['btn'];
    $address =$_POST['address'];
    $number =$_POST['number'];
    $name =$_POST['name'];
    $my_id =$_POST['my_id'];
    if($btn=='Yes'){
    /*image 1*/
        $image1= $_FILES["image1"]["name"];
        $tempname1 = $_FILES["image1"]["tmp_name"];    
        $folder1= "brand/".$image1;
        move_uploaded_file($tempname1, $folder1);
            /*image 2*/
        $image2 = $_FILES["image2"]["name"];
        $tempname2 = $_FILES["image2"]["tmp_name"];    
        $folder2= "brand/".$image2;
        move_uploaded_file($tempname2, $folder2);
            /*image 3*/
        $image3 = $_FILES["image3"]["name"];
        $tempname3= $_FILES["image3"]["tmp_name"];    
        $folder3= "brand/".$image3;
        move_uploaded_file($tempname3, $folder3);
            /*image 4*/
        $image4 = $_FILES["image4"]["name"];
        $tempname4 = $_FILES["image4"]["tmp_name"];    
        $folder4= "brand/".$image4;
        move_uploaded_file($tempname4, $folder4);
            /*image 5*/
        $image5 = $_FILES["image5"]["name"];
        $tempname5 = $_FILES["image5"]["tmp_name"];    
        $folder5= "brand/".$image5;
        move_uploaded_file($tempname5, $folder5);
            /*image 6*/
        $image6= $_FILES["image6"]["name"];
        $tempname6 = $_FILES["image6"]["tmp_name"];    
        $folder6= "brand/".$image6;
        move_uploaded_file($tempname6, $folder6);
          /*image 7*/
        $image7= $_FILES["image7"]["name"];
        $tempname7 = $_FILES["image7"]["tmp_name"];    
        $folder7= "brand/".$image6;
        move_uploaded_file($tempname7, $folder7);
    /*video */
        $video= $_FILES["video"]["name"];
        $tempname8 = $_FILES["video"]["tmp_name"];    
        $folder8= "brand/".$video;
        move_uploaded_file($tempname8, $folder8);
    
      $sqlinsert="INSERT INTO `finaldata2`(`video`,`my_id`,`name`, `number`, `address`, `image1`, `image2`, `image3`, `image4`, `image5`, `image6`,`image7`) 
    VALUES ('$video','$my_id','$name','$number','$address','$image1','$image2','$image3','$image4','$image5','$image6','$image7')";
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
                        $html .= '<p> Brand Name is :'.$_POST["brand"].' </p>';
                        $html .= '<p> Model Name is :'.$_POST["model"].' </p>';
                        $html .= '<p> Year is :'.$_POST["year"].' </p>';
                        $html .= '<p> Km Driven is :'.$_POST["km"].' </p>';
                        $html .= '<p> Fuel :'.$_POST["fuel"].' </p>';
                        $html .= '<p> Your Location :'.$_POST["location"].' </p>';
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
    }else{
        echo"<script>alert('Try Again!!!');window.location.href='index.php'</script>";
    }
   
}else{
   $sqlinsert="INSERT INTO `finaldata2`(`my_id`,`name`, `number`, `address`) 
    VALUES ('$my_id','$name','$number','$address')";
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
                        $html .= '<p> Brand Name is :'.$_POST["brand"].' </p>';
                        $html .= '<p> Model Name is :'.$_POST["model"].' </p>';
                        $html .= '<p> Year is :'.$_POST["year"].' </p>';
                        $html .= '<p> Km Driven is :'.$_POST["km"].' </p>';
                        $html .= '<p> Fuel :'.$_POST["fuel"].' </p>';
                        $html .= '<p> Your Location :'.$_POST["location"].' </p>';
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
    }else{
        echo"<script>alert('Try Again!!!');window.location.href='index.php'</script>";
    } 
}
}
?>

</section>


</main>


<?php include 'footer.php'; ?>

<script>
    $(document).ready(function(){
    $(".hide").click(function(){
        $(".vichlessd").hide();
    });
    $(".show").click(function(){
        $(".vichlessd").css('display', 'block');
    });
});

</script>








