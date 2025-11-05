<?php 
include('admin/config/config.php');
$id = $_POST['odometerId'];
session_start();
$m_id =$_SESSION['My_id'];
$sql="UPDATE `scrap` SET `km_id`='$id' where `my_id`='$m_id'";
mysqli_query($db,$sql);

 $slectmodal = "SELECT * FROM `Fuletype`";
$querymadel = mysqli_query($db,$slectmodal);
while($showmodel = mysqli_fetch_assoc($querymadel))
{

    $id = $showmodel['id'];
    $fueltype = $showmodel['fueltype'];

?>

 <div class="col-lg-12 col-sm-12 p-0 ic-sec">
                                                <div class="hght" onclick="fuelfunction12(<?php echo $id; ?>,'<?php echo $fueltype; ?>')">
                                                     <h6><?php echo $fueltype; ?></h6>
                                                </div>
                                            </div>
                                            
                                            <?php } ?>
                                            