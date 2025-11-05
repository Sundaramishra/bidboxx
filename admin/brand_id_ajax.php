
 <?php         
include('config/config.php');

   $brand_id=$_POST['brand_id'];
    $sql ="select * from model where brand_id='$brand_id' order by model desc";
          $res=$db->query($sql);
          while($f2 = mysqli_fetch_assoc($res)){   
?>         
        <option value="<?php echo $f2['id'];?>"><?php echo $f2['model'];?></option>        
 
                
                       
   <?php } ?>              