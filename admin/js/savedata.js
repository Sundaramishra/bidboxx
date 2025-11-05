function savedata(){
   // alert("hellllo");
   var name = $('#name').val();
   var start_date = $('#start_date').val();
   var end_date = $('#end_date').val();
   var price = $('#price').val();
   var image = $('#image').val();
   var text = $('#text ').val();
   if(name==''){
       alert('Please Enter name');
       $('name').focus();
       return false;
   }
   if(start_date==''){
        alert('Please Enter Start Date');
       $('#start_date').focus();
       return false;
   }
   if(end_date==''){
        alert('Please Enter End Date');
       $('#end_date').focus();
       return false;
   }
   if(price==''){
        alert('Please Enter Price');
       $('#peice').focus();
       return false;
   }
   if(image==''){
        alert('select image ');
       $('#image').focus();
       return false;
   }
   
   if(text==''){
        alert('Please Enter some text');
       $('#text').focus();
       return false;
   }
   
   
    
}