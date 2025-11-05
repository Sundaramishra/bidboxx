<!doctype html>
<html class="no-js" lang="en">

<head>
    
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-PPPS3M57');</script>
<!-- End Google Tag Manager -->
    
    <title>BIDBOXX</title>

   <?php
   include('admin/config/config.php');
   $sql="select * from admin";
   $res = $db->query($sql);
   $data = $res->fetch_assoc();
   $date1 = $data['date'];
   date_default_timezone_set('Asia/Kolkata');
   $date = date('Y-m-d');
   if($date > $date1 ){?>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <?php }else{
   ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="shortcut icon" type="image/x-icon" href="img/favi.png">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js" integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <link rel="stylesheet" href="front/css/bootstrap.min.css">
    
    <link rel="stylesheet" href="front/css/animate.min.css">
    <link rel="stylesheet" href="front/css/magnific-popup.css">
    <link rel="stylesheet" href="front/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="front/css/owl.carousel.min.css">
    <link rel="stylesheet" href="front/css/jquery-ui.min.css">
    <link rel="stylesheet" href="front/css/flaticon.css">
    <link rel="stylesheet" href="front/css/jarallax.css">
    <link rel="stylesheet" href="front/css/nice-select.css">
    <link rel="stylesheet" href="front/css/odometer.css">
    <link rel="stylesheet" href="front/css/aos.css">
    <link rel="stylesheet" href="front/css/slick.css">
    <link rel="stylesheet" href="front/css/default.css">
    <link rel="stylesheet" href="front/css/style.css">
    <link rel="stylesheet" href="front/css/custom.css">
    <link rel="stylesheet" href="front/css/responsive.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    
    <style>
    .back-image{
        margin-right: 20px;
        width: 28px;
        height: 28px;
        background: #fff;
        box-shadow: 0px 4px 12px rgba(0, 0, 0, .1);
        border-radius: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0px;
        cursor: pointer;
    }
    .nav-tabs .nav-link.active {
    width: auto !important;
    height: 25px;
    white-space:nowrap!important;
    margin-right:8px;
    border-radius: 8px;
    font-family:Poppins,sans-serif!important;
    font-size:10px;
    color:#000!important;
    padding:8px;
    line-height: 9px;
    background: #fff !important;
    border: 1px solid #eee !important;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
    transition: all 0.3s cubic-bezier(.25,.8,.25,1);
   
}
.nav-tabs .nav-link{
    width: auto !important;
    height: 25px;
    border-radius: 8px;
    margin-right:8px;
    font-size:10px;
    font-family:Poppins,sans-serif!important;
    padding:8px;
    line-height: 9px;
    background: #f4f4f4 !important;
    color:rgba(36,39,44,.4)!important;
    border: 1px solid #f4f4f4 !important;
    font-weight:500!important;
    
    transition: all 0.3s cubic-bezier(.25,.8,.25,1);
}
.modal-body{
    box-shadow: 0px 4px 16px rgba(51, 56, 70, .1);
    border-radius: 20px;
    padding:36px 30px;
    max-width: 720px !important;
    /*overflow:scroll!important;*/
    /*height:530px;*/
}
    .modal {
    position: fixed;
    top: 0;
    left: 0;
    background: #fff;
    }
    .modal button {
    background: none;
    border: none;
    color:#000;
    text-transform:lowercase!important;
}
.nav-tabs {
    display: contents;
}
.bhaveshtitle {
    color: #000 !important;
    font-size: 1.5rem !important;
    font-family:Poppins,sans-serif!important;
    text-transform: capitalize!important;
}
.modal-header{border-bottom:none;}
.tab-pane .row{
    display:block;
}
    .modal-content{
        border:none;
    }
    .list-inline li {
    margin: 8px 10px;
    font-size: 18px;
    padding: 9px 13px;
    border-radius: 5px;
    border:none;
    border-bottom: 1px solid #eee;
}
.list-inline li a {
    color:#000!important;
}
.list-inline li:hover {
    background-color: unset;
    color: #fff;
    cursor: pointer;
    box-shadow: none;
}

.modal-header {
   
    margin-bottom: 10px;
    
    justify-content: normal;
}
    </style>
    
    <style>
    .footer-top-area {
    background-image: url(img/fbg.png);
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    /* padding: 100px; */
}
    .underline {
    position: absolute;
    top: 13%;
    left: 58%;
    width: 225px;
    }
        .hiwtxtarea {
        display: flex;
        justify-content: center;
        align-items: center;
        }
        
        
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

        .popupimg {
            margin: -1rem;
        }

        .popupimg2 {
            display: none !important;
        }

        @media screen and (max-width: 880px) {
            .popupimg {
                display: none !important;
            }
            .popupimg2 {
                display: block !important;
            }
        }
    </style>
    
    <link rel="canonical" href="index.html" />

    <style>
        @media screen and (max-width: 999px) {
            .car-search-wrap img {
                display: none;
            }
            .looktext h5 {
                text-align: center;
                width: 100% !important;
            }
            .searchinput3 {
                width: 100%;
            }
            .small-title h4 {
                font-size: 24px !important;
                text-align: center;
                justify-content: center;
            }
        }
    </style>
    <style>
        .faq-sec .card-body {
            text-align: left;
            color: #000;
        }
        @media only screen and (max-width: 768px) {
          .faqbtn {
            font-size: 8px!important;
            padding:20px 0px;
          }
          
          
          .underline{display:none;}
          .modal-body {
            box-shadow: 0px 4px 16px rgba(51, 56, 70, .1);
            border-radius: 20px;
             padding: 0px 0px!important; 
            max-width: 720px !important;
            min-height: auto!important;
        }

                  
          
        }
    </style>
    
    <style>
    .b {
    position: absolute;
    right: 49%;
    top: 47%;
}
    .bb {
    margin-left: 100px;
    margin-top: 221px;
    }
       .bbb {
    margin-top: -405px;
    margin-left: 65px;
    width: 635px;
    }
    .mm {
    width: 100px;
    margin-left: 280px;
    margin-top: 300px;
}
    .nn{
        width: 470px;
    margin-top: -471px;
    margin-left: 205px;
    }
    
    .sell-container img{
        width: 50px;
        margin: 0px auto;
        display: block;
        margin-bottom: 20px;
        margin-top:20px;
    }
    .sell-container p {
    font-size: 17px;
    font-weight: 500;
    text-align: center;
    line-height: 24px;
    color: #000;
    margin-bottom: 15px;
}

       
    </style>
    
    <style>
        .tracking-detail {
  padding: 3rem 0;
}
#tracking {
  margin-bottom: 1rem;
}
[class*="tracking-status-"] p {
  margin: 0;
  font-size: 1.1rem;
  color: #fff;
  text-transform: uppercase;
  text-align: center;
}
[class*="tracking-status-"] {
  padding: 1.6rem 0;
}
/*.tracking-list {
  border: 1px solid #e5e5e5;
}*/
.tracking-item {
  
  position: relative;
  padding: 2rem 1.5rem 0.5rem 2.5rem;
  font-size: 0.9rem;
  margin-left: 3rem;
  min-height: 15rem;
}
.tracking-item:last-child {
  padding-bottom: 4rem;
}
.tracking-item .tracking-date {
  margin-bottom: 0.5rem;
}
.tracking-item .tracking-date span {
  color: #888;
  font-size: 85%;
  padding-left: 0.4rem;
}
.tracking-item .tracking-content {
  padding: 0.5rem 0.8rem;
  background-color: #f4f4f4;
  border-radius: 0.5rem;
}
.tracking-item .tracking-content span {
  display: block;
  color: #767676;
  font-size: 13px;
}
.tracking-item .tracking-icon {
  position: absolute;
  left: -0.7rem;
  width: 1.1rem;
  height: 1.1rem;
  text-align: center;
  border-radius: 50%;
  font-size: 1.1rem;
  background-color: #fff;
  color: #fff;
}

.tracking-item-pending {
  border-left: 4px solid #d6d6d6;
  position: relative;
  padding: 2rem 1.5rem 0.5rem 2.5rem;
  font-size: 0.9rem;
  margin-left: 3rem;
  min-height: 5rem;
}
.tracking-item-pending:last-child {
  padding-bottom: 4rem;
}
.tracking-item-pending .tracking-date {
  margin-bottom: 0.5rem;
}
.tracking-item-pending .tracking-date span {
  color: #888;
  font-size: 85%;
  padding-left: 0.4rem;
}
.tracking-item-pending .tracking-content {
  padding: 0.5rem 0.8rem;
  background-color: #f4f4f4;
  border-radius: 0.5rem;
}
.tracking-item-pending .tracking-content span {
  display: block;
  color: #767676;
  font-size: 13px;
}
.tracking-item-pending .tracking-icon {
  line-height: 2.6rem;
  position: absolute;
  left: -0.7rem;
  width: 1.1rem;
  height: 1.1rem;
  text-align: center;
  border-radius: 50%;
  font-size: 1.1rem;
  color: #d6d6d6;
}
.tracking-item-pending .tracking-content {
  font-weight: 600;
  font-size: 17px;
}

.tracking-item .tracking-icon.status-current {
  width: 1.9rem;
  height: 1.9rem;
  left: -1.1rem;
}
.tracking-item .tracking-icon.status-intransit {
  color: #00ba0d;
  font-size: 0.6rem;
}
.tracking-item .tracking-icon.status-current {
  color: #00ba0d;
  font-size: 0.6rem;
}
@media (min-width: 992px) {
  .tracking-item {
    margin-left: 10rem;
  }
  .tracking-item .tracking-date {
    position: absolute;
    left: -10rem;
    width: 7.5rem;
    text-align: right;
  }
  .tracking-item .tracking-date span {
    display: block;
  }
  .tracking-item .tracking-content {
    padding: 0;
    background-color: transparent;
  }

  .tracking-item-pending {
    margin-left: 10rem;
  }
  .tracking-item-pending .tracking-date {
    position: absolute;
    left: -10rem;
    width: 7.5rem;
    text-align: right;
  }
  .tracking-item-pending .tracking-date span {
    display: block;
  }
  .tracking-item-pending .tracking-content {
    padding: 0;
    background-color: transparent;
  }
}

.tracking-item .tracking-content {
font-weight: 600;
font-size: 22px;
color: #000;
margin-top: -50px;
}

.blinker {
  border: 7px solid #e9f8ea;
  animation: blink 1s;
  animation-iteration-count: infinite;
}
@keyframes blink { 50% { border-color:#fff ; }  }




    </style>
    
    
    <style>
    .form-control {
    display: block;
    /*width: 605px;*/
    height:52px;
    background-color: #ced4da30;
    
    }
    .popular-selling-items {
        height: 90px;
    width: 90px;
    border: 1px solid #e9e9ea;
    border-radius: 6px;
      margin-right: 10px;
    margin-bottom: 15px;
    padding: 15px 5px ;
    box-shadow: none!important;
}
.popular-selling-items:hover{
    box-shadow: none!important;
}
    .footer-newsletter input {
    width: 210px;
    border: none;
   
    padding: 13px;
    color: #bebebe;
    border-radius: 8px;
    font-size: 13px;
     box-shadow: none; 
}
.footer-newsletter button {
    position: absolute;
    right: 65px;
    top: 6px;
}
        .tracking-item::before {
    content: "";
    position: absolute;
    left: -112px;
    top: 123px;
    width: 1px;
    height: 56%;
}
.bid p{
    margin-top:87px;
    text-align:left;
}
    </style>
    
    
    <style>


.swiper {
  width: 100%;
  height: 100%;
  margin-left: auto;
  margin-right: auto;
}

.swiper-slide {
  text-align: center;
  border-radius: 40px;
  padding: 30px 23px;
  background: #fff;
  box-shadow: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
  transition: all 0.3s cubic-bezier(.25,.8,.25,1);
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
}

.swiper-slide img {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.swiper-pagination-bullet {
  width: var(
    --swiper-pagination-bullet-width,
    var(--swiper-pagination-bullet-size, 12px)
  );
  height: var(
    --swiper-pagination-bullet-height,
    var(--swiper-pagination-bullet-size, 12px)
  );
  background: #d9d9d9;
  background: #504b4b;
}

.swiper-horizontal > .swiper-pagination-bullets,
.swiper-pagination-bullets.swiper-pagination-horizontal,
.swiper-pagination-custom,
.swiper-pagination-fraction {
  bottom: var(--swiper-pagination-bottom, -4px);
}

.swiper-pagination-bullet-active {
  background: var(--primary-text);
}

.swiper.testimonial-wrapper {
  padding-top: 59px;
  padding-bottom: 60px;
}

.testimonial-items .testimonial-text {
  color: var(--white-text-white);
  text-align: center;
  font-size: 16px;
  font-family: "Outfit";
  font-weight: normal;
  font-style: normal;
  max-width: 330px;
  margin-bottom: 15px;
  overflow: hidden;
  display: -webkit-box;
  -webkit-box-orient: vertical;
  line-clamp: 4;
  -webkit-line-clamp: 4;
}

.testimonial-items .testimonial-title {
  color: var(--white-text-white);
  text-align: center;
  font-size: 16px;
  font-family: "Outfit";
  font-weight: bold;
  font-style: normal;
  margin-bottom: 12px;
  position: relative;
}

.testimonial-items .testimonial-title::before {
  content: "";
  position: absolute;
  left: -23px;
  top: 9px;
  width: 20px;
  height: 1px;
  background-color: var(--white-text-white);
}

.testimonial-img {
  position: relative;
  width: 100px;
  height: 100px;
  height: 70px;
}

.testimonial-img::before {
  content: "";
  position: absolute;
  left: 50%;
  top: -50%;
  transform: translate(-50%, -50%);
  width: 100px;
  height: 100px;
  border-radius: 50%;
  background-repeat: no-repeat;
  background-position: center;
  background-size: cover;
}

.testimonial-img.tm-img-1::before {
  background-image: url(https://w7.pngwing.com/pngs/646/829/png-transparent-avatar-man-ico-icon-cartoon-little-boy-avatar-cartoon-character-png-material-child-thumbnail.png);
}

.testimonial-img.tm-img-2::before {
  background-image: url(https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS2IYhSn8Y9S9_HF3tVaYOepJBcrYcd809pBA&s);
}

.testimonial-img.tm-img-3::before {
  background-image: url(https://png.pngtree.com/element_our/png/20181206/female-avatar-vector-icon-png_262142.jpg);
}

/* media query  */
@media screen and (min-width: 768px) {
  .swiper-pagination-bullet {
    width: var(
      --swiper-pagination-bullet-width,
      var(--swiper-pagination-bullet-size, 12px)
    );
    height: var(
      --swiper-pagination-bullet-height,
      var(--swiper-pagination-bullet-size, 12px)
    );
  }
  .section-title::before,
  .section-title::after {
    width: 141px;
  }
  
   #year .popular-selling-items{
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
  
  
}

    </style>
    
    <style>
    .fff{display:none;}
    .line {
    position: absolute;
    width: 2px;
    height: 80px;
    margin-top: -307px;
    background: gray;
    margin-left: 270px;
   
}

.lls {
    position: absolute;
    width: 2px;
    height: 240px;
    background: gray;
    margin-top:-40px;
    margin-left: -40px;
}
.line span {
    color: #fff;
    position: absolute;
    top: 37%;
    font-size: 20px;
    margin-left: -7px;
}
        .ll{display:none;}
        .q .w{padding:12px;}
        .w .col-sm-6{
            background-image: linear-gradient(to right, #000000 , #3533cd);
            padding:30px;
        }
        .w .col-sm-12{
            background-image: linear-gradient(to right, #000000 , #3533cd);
            padding:30px;
        }
        .save{font-size:40px;color:#fff;}
        .save span {
    font-size: 19px !important;
    text-align: center;
    margin: 0px auto;
    margin-top: -42px;
    line-height: 20px;
    margin-left: -18px;
    display: block;
}
.w .btn
{
    background: #fff;
    width: 100%;
    color: #000;
    font-size: 28px;
    text-transform: capitalize;
    padding:8px 23px;
    font-weight: 500;
}
.w a
{
    background: #fff;
    width: 100%;
    color: #000;
    font-size: 28px;
    text-transform: capitalize;
    margin-top: 20px;
    font-weight: 500;
}
        .w .col-sm-6 h6 {
        color: #fff;
        font-weight:500;
        margin-top:-10px;
        font-size: 19px;
        text-align: center;
        color: #fff;
    }
    .ww{padding:80px;}
    .ee h4{color:#fff;font-size:30px;}
    .ee span{font-size:43px;}
    .ee img{
        float: right;
    margin-top: -75px;
    }
    </style>
    
    
    <style>
        @media only screen and (max-width: 768px) {
            .ee img {
            float: right;
             margin-top: 0px; 
        }
            .login-form .form-grp {
                margin-bottom: 0px!important;
            }
        .footer-newsletter button{right:5px!important;}
        .footer-social ul{margin-left:50px;}
        .footer-newsletter input{width:100%!important;}
        .sf{display:none;}
        .mo-btn{width:100%!important;}
        .mob-btn{width:100%!important;}
        .ww {
     padding: 17px; 
}
            .qqq{width:100%;height:auto!important;}
            .zz img {
            width: 50px;
             margin:unset;
            display: block!important;
            margin-bottom: 20px;
            margin-top: 40px!important;
        }
        .aa {margin-top:0px!important;}
        .zz .tracking-item{display:block;}
        .zz .tracking-item .tracking-content {
            font-weight: 600;
            font-size: 22px;
            color: #000;
            margin-top: 0px;
            margin-left:0px;
        }
            .ll{display:block;}
            .kk p{display:none;}
          .tracking-item .tracking-content{font-size:17px!important;margin-left:10px;}
          .gg3{margin-left:0px!important;}
          .gg4{margin-left:0px!important;padding-top:35px!important;}
          .tt{margin-top:-110px!important;}
            .tracking-item:last-child {
            padding-bottom: 0rem!important;
        }
        #testimonials{margin-top:50px!important;}
        .slidetitle h2{font-size:18px!important;}
        .nn {
            width: auto!important;
            margin-top: -470px!important;
             margin-left: 0px!important; 
        }
        .mm {
            width: 100px;
            margin-left: 180px!important;
            margin-top: 300px;
        }
        .bb {
            width: 325px!important;
            margin-left: 0px!important;
            margin-top: 250px!important;
        }
        .section-title .title {
        font-size: 22px !important;
    }
    .fff{display:block;}
    .form-grp{padding-left:0px!important;}
        .b {
             position: relative !important;
        right: -35% !important;
        top: -45% !important;
        }
        .bbb {
        margin-top: -330px !important;
        margin-left: 0px !important;
        width: auto !important;
    }
    .slider-section .mb-2 {
     margin-bottom: 0px !important; 

    }
    .slider-section .pr-1 {
    padding-right: .0px !important;
}
    .navcall{display:block!important;}
        .menu-nav .logo img {
        max-width: 150px;
        margin-top: 10px;
    }
    .navcall p{margin-left:12px!important;margin-top:0px!important;}
    .navcall h5{margin-left:12px!important;}
    .tracking-item {
    position: relative;
    padding: 2rem 1.5rem 0.5rem 2.5rem;
    font-size: 0.9rem;
    margin-left: 0rem!important;
    min-height: 10rem!important;
}
.bid p {
    margin-top: 0px!important;
    text-align: left;
}
.banner_btn {
    margin-top: 0px;
}
.ww{padding-top:50px!important;}
.ww .section-title.{margin-bottom:10px!important;}
.sellcaradtxt h2{font-size:24px!important;}
.col-lg-2.col-sm-3.ic-sec{
      width:23%;
      padding-left:0px;
  }
  .form-control{width:120%;}
  .modal-header{overflow:auto;}
  
  #testimonials .section-title{
      font-size:25px!important;
  }
  

        }
    </style>
    
    <style>
        .mob-btn{
            background: red!important;
            
            border-radius: 6px;
            color: #fff;
            padding: 15px;
            font-family: Poppins,sans-serif!important;
            font-size: 14px;
            margin-top: 20px;
            margin-bottom: 20px;
           
            text-align: center;
            text-decoration: none;
            text-transform:capitalize;
            width: 210px;
        }
        .mo-btn{
            background: none!important;
            border: 2px solid #fff;
            border-radius: 6px;
            color: #fff;
           
            padding: 15px;
            font-family: Poppins,sans-serif!important;
            font-size: 14px;
            margin-bottom: 20px;
            
            text-align: center;
            text-decoration: none;
            text-transform:capitalize;
            width: 210px;
        }
    </style>
    
     <style>
        @media only screen and (max-width: 375px) {
            .bbb {
        margin-top: -301px !important;
        margin-left: 0px !important;
        width: auto !important;
    }
        }
    </style>
    <?php }?>
</head>

<body>
    
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PPPS3M57"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->


<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-0374V81M7T"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-0374V81M7T');
</script>

    <header class="transparent-header">

        </div>
        <div id="sticky-header" class="main-header menu-area">
            <div class="container custom-container">
                <div class="row">
                    <div class="col-12">
                        <div class="mobile-nav-toggler"><i class="fas fa-bars"></i></div>
                        <div class="menu-wrap">
                            <nav class="menu-nav show">
                                <div class="logo">
                                    <a href="index.php" class="sticky-logo-none"><img src="img/logo.png" style="width:170px;" alt="Logo"></a>
                                    <a href="index.php" class="sticky-logo-active"><img src="img/logo.png" style="width:170px;" alt="Logo"></a>
                                </div>
                                <div class="navbar-wrap main-menu d-none d-lg-flex">
                                    <ul class="navigation">
                                        <li><a href="#" data-toggle="modal" data-target="#myModal">SELL CAR</a>
                                        </li>
                                        <li class="dropdown"><a href="scrap-car.php">Scrap Car</a>
                                        </li>
                                        
                                        
                                        <div class='navcall'>
                                            <p style="color:#000;margin-top:-24px;margin-left:-37px;">Call Us At</p>
                                            <h5> <a href="tel:+919015532532"> 9015-532-532</a></h5>
                                        </div>
                                    </ul>
                                </div>
                            </nav>
                        </div>

                        <div class="mobile-menu">
                            <div class="menu-backdrop"></div>
                            <div class="close-btn"><i class="fas fa-times"></i></div>
                            <nav class="menu-box">
                                <div class="nav-logo"><a href="index.php"><img src="img/logo.png" alt="Car"></a>
                                </div>
                                <div class="menu-outer">

                                </div>
                                <div class="social-links">
                                    <ul class="clearfix">
                                        <li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                                        <li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
                                    </ul>
                                </div>
                            </nav>
                        </div>

                    </div>
                </div>
            </div>
            <div id="collapse-search-body" class="collapse-search-body collapse">
                <div class="search-body">
                    <div class="container custom-container">
                        <form action="#">
                            <div class="form-item">
                                <input name="search" placeholder="Type here...">
                                <button type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
    <!--<div class="icon-bar">
        <a href="javascript:void(0)" class="facebook"><i class="fa fa-question-circle"></i><span> Help ?</span></a>
    </div>
    <div class="iconbarcontent bg-light" id="quessec" style="display:none;">
        <div class="chat-card">
            <div class="chat-header" style="display:flex; flex-flow:row; justify-content:space-between;">
                <div class="mt-1">
                    <div class="h2">May We Help You ?</div>
                </div>
                <div class="">
                    <button type="button" class="close" id="quesdismiss">
<span aria-hidden="true">&times;</span>
</button>
                </div>
            </div>
            <div class="chat-body">
                <a href="https://api.whatsapp.com/send?phone=919015532532" target="_blank">
                    <div class="message incoming row">
                        <p><i class="fa fa-whatsapp mx-2" aria-hidden="true"></i> Chat With Us On Whatsapp</p>
                    </div>
                </a>
                <a href="faqs.php">
                    <div class="message incoming row">
                        <p><i class="fa fa-question-circle-o mx-2" aria-hidden="true"></i> See Frequent Asked Questions</p>
                    </div>
                </a>
                <a href="#sellyourcardiv">
                    <div class="message incoming row">
                        <p><i class="fa fa-inr mx-2" aria-hidden="true"></i> Check Your Car Evaluation</p>
                    </div>
                </a>
            </div>
            <div class="chat-footer px-3">
                <h4 style="color:#2e4b7b;">Anything Else ? </h4>
                <button style="float:right;"><a href="javascript:void(0)"> Talk To Us</a></button>
            </div>
        </div>
    </div>-->