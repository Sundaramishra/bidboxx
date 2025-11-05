
 <?php         
include('config/config.php');

           $Varient_id=$_POST['Varient_id'];
          $sql ="select * from owner where varient_id='$Varient_id'";
          $res=$db->query($sql);
          while($f2 = mysqli_fetch_assoc($res)){ 
              print_r($f2);
?>         
        <option value="<?php echo $f2['id'];?>"><?php echo $f2['owner'];?></option>        
 
                
                       
   <?php } ?>              