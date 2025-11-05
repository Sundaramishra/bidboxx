<?php
include('admin/config/config.php');
session_start();

$id = $_POST['yearId'];
$m_id = $_SESSION['My_id'];
 $searchTerm = isset($_POST['yearId']) ? $_POST['yearId'] : '';

$sql = "UPDATE `data1` SET `year_id`='$id' WHERE `my_id`='$m_id'";
mysqli_query($db, $sql);

$sqlbtd = "SELECT * FROM data1 WHERE `my_id`='$m_id'";
$resdata = $db->query($sqlbtd);
$datasssa = $resdata->fetch_assoc();
$b_id = $datasssa['brand_id'];

 $slectmodal = "SELECT * FROM `year` WHERE `model_id`=$id";
$querymadel = mysqli_query($db, $slectmodal);

while ($showmodel = mysqli_fetch_assoc($querymadel)) {
    $id = $showmodel['id'];
    $modelname = $showmodel['year'];
?>
    <div class="col-lg-12 col-sm-12 ic-sec mmodelss p-0">
        <div class="hght" onclick="model(<?php echo $id; ?>,'<?php echo $modelname; ?>')">
            <h6><?php echo $modelname; ?></h6>
        </div>
    </div>
<?php } ?>