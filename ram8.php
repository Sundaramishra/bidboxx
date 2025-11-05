<?php 
include('admin/config/config.php');
$id = $_POST['yearId'];
session_start();
$m_id = $_SESSION['My_id'];

 $sql="UPDATE `scrap` SET `year_id`='$id' where `my_id`='$m_id'";
mysqli_query($db,$sql);

$slectmodal = "SELECT * FROM `year` WHERE `model_id`=$id";
$querymadel = mysqli_query($db,$slectmodal);
while($showmodel = mysqli_fetch_assoc($querymadel))
{

    $idsds = $showmodel['id'];
    $modelname = $showmodel['year'];

?>

 <div class="col-lg-12 col-sm-12 p-0 ic-sec mmodelss12">
                                                <div class="hght" onclick="model12(<?php echo $idsds; ?>,'<?php echo $modelname; ?>')" >
                                                     <h6><?php echo $modelname; ?></h6>
                                                </div>
                                            </div>
                                            
                                            <?php } ?>
                                            