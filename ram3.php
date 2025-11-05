<?php 
include('admin/config/config.php');
$id = $_POST['varientId'];
session_start();
$m_id =$_SESSION['My_id'];
 $sql="UPDATE `data1` SET `verient_id`='$id' where `my_id`='$m_id'";
mysqli_query($db,$sql);
   $slectmodal = "SELECT * FROM `owner`";
$querymadel = mysqli_query($db,$slectmodal);
while($showmodel = mysqli_fetch_assoc($querymadel))
{

    $id = $showmodel['id'];
    $owner = $showmodel['owner'];

?>

 <div class="col-lg-12 col-sm-12 ic-sec p-0">
                                                <div class="hght" onclick="owner(<?php echo $id; ?>,'<?php echo $owner; ?>')">
                                                     <h6><?php echo $owner; ?></h6>
                                                </div>
                                            </div>
                                            
                                            <?php } ?>
                                            