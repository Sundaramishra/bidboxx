<?php 
include('admin/config/config.php');
$id = $_POST['modelId'];
session_start();
$m_id =$_SESSION['My_id'];
$sql="UPDATE `scrap` SET `model_id`='$id' where `my_id`='$m_id'";
mysqli_query($db,$sql);
  $slectmodal = "SELECT * FROM `kmDriven`";
$querymadel = mysqli_query($db,$slectmodal);
while($showmodel = mysqli_fetch_assoc($querymadel))
{

    $idddddd = $showmodel['id'];
    $kmDriven = $showmodel['kmDriven'];

?>

 <div class="col-lg-12 col-sm-12 p-0 ic-sec">
                                                <div class="hght" onclick="odometer34(<?php echo $idddddd; ?>,'<?php echo $kmDriven; ?>')">
                                                     <h6><?php echo $kmDriven; ?></h6>
                                                </div>
                                            </div>
                                            
                                            <?php } ?>
                                            