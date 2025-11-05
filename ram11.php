<?php 
include('admin/config/config.php');
$id = $_POST['fuelId'];
session_start();
$m_id =$_SESSION['My_id'];
$sql="UPDATE `scrap` SET `fuel_id`='$id' where `my_id`='$m_id'";
mysqli_query($db,$sql);
  $slectmodal = "SELECT * FROM `location`";
 $querymadel = mysqli_query($db,$slectmodal);
while($showmodel = mysqli_fetch_assoc($querymadel))
{

    $id = $showmodel['id'];
    $location= $showmodel['location'];

?>

 <div class="col-lg-12 col-sm-12 p-0 ic-sec">
                                                <div class="hght" onclick="locationdata12(<?php echo $id; ?>,'<?php echo $location; ?>')">
                                                     <h6><?php echo $location; ?></h6>
                                                </div>
                                            </div>
                                            
                                            <?php } ?>
                                            