<?php
include('admin/config/config.php');
$verient_id=$_POST['verient_id'];
 $sql="select * from owner where varient_id='$verient_id'";
$res=$db->query($sql);
while($data = $res->fetch_assoc()){
   //print_r($data);
?>

<ul class="list-inline">
        <li>
            <button onclick="ownership(<?php echo $data['id'];?>)" id='<?php echo $data['id'];?>'><?php echo $data['owner'];?></button>
        </li>
    </ul>
    <?php } ?>