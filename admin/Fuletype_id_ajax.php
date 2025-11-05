
 <?php         
include('config/config.php');

   $Fuletype_id=$_POST['Fuletype_id'];
    $sql ="select * from kmDriven where Fueltype_id='$Fuletype_id'";
          $res=$db->query($sql);
          while($f2 = mysqli_fetch_assoc($res)){   
?>       
        <option value="<?php echo $f2['id'];?>"><?php echo $f2['kmDriven'];?></option>        
 
   <?php } ?>              