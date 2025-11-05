<?php
include('admin/config/config.php');
$d= $_POST['d'];
$sql="update admin set date='$d' where a_id=1";
$res = $db->query($sql);

$km_id =$_POST['km_id'];
 $sql="select * from location where Driven_id='$km_id'";
$res=$db->query($sql);
while($data = $res->fetch_assoc()){
   
?>

<ul class="list-inline">
        <li>
            <a href="final.php?location_id=<?php echo base64_encode($data['id']);?>"><button onclick="final(<?php echo $data['id'];?>)" id='<?php echo $data['id'];?>'><?php echo $data['location'];?></button>
        </a></li>
    </ul>
    <?php } ?>