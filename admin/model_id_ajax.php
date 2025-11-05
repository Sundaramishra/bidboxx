
 <?php         
include('config/config.php');

   $model_id=$_POST['model_id'];
    $sql ="select * from varient where model='$model_id'";
          $res=$db->query($sql);
          while($f2 = mysqli_fetch_assoc($res)){   
?>         
        <option value="<?php echo $f2['id'];?>"><?php echo $f2['varient'];?></option>        
 
                
                       
   <?php } ?>              