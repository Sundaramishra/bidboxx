
 <?php         
include('config/config.php');

   $year_id=$_POST['year_id'];
    $sql ="select * from owner where year_id='$year_id'";
          $res=$db->query($sql);
          while($f2 = mysqli_fetch_assoc($res)){   
?>         
        <option value="<?php echo $f2['id'];?>"><?php echo $f2['owner'];?></option>        
 
                
                       
   <?php } ?>              