
 <?php         
include('config/config.php');

   $brand_id=$_POST['brand_id'];
   $model_id=$_POST['model_id'];
    $sql ="select * from year where brand_id='$brand_id' and model_id='$model_id'";
          $res=$db->query($sql);
          while($f2 = mysqli_fetch_assoc($res)){ 
             
?>         
        <option value="<?php echo $f2['id'];?>"><?php echo $f2['year'];?></option>        
 
                
                       
   <?php } ?>              