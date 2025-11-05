
 <?php         
include('config/config.php');

   $owner_id=$_POST['owner_id'];
    $sql ="select * from Fuletype where owner_id='$owner_id'";
          $res=$db->query($sql);
          while($f2 = mysqli_fetch_assoc($res)){   
?>       
        <option value="<?php echo $f2['id'];?>"><?php echo $f2['fueltype'];?></option>        
 
   <?php } ?>              