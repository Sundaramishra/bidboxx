<?php 
include('admin/config/config.php');
$id = $_POST['ownerId'];
session_start();
$m_id =$_SESSION['My_id'];
$sql="UPDATE `data1` SET `owner_id`='$id' where `my_id`='$m_id'";
mysqli_query($db,$sql);
  $slectmodal = "SELECT * FROM `kmDriven`";
$querymadel = mysqli_query($db,$slectmodal);
while($showmodel = mysqli_fetch_assoc($querymadel))
{

    $id = $showmodel['id'];
    $kmDriven = $showmodel['kmDriven'];

?>

 <div class="col-lg-12 col-sm-12 ic-sec p-0">
                                                <div class="hght" onclick="odometer(<?php echo $id; ?>,'<?php echo $kmDriven; ?>')">
                                                     <h6><?php echo $kmDriven; ?></h6>
                                                </div>
                                            </div>
                                            
                                            <?php } ?>
                                            