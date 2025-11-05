<?php
include('admin/config/config.php');
$ownership_id =$_POST['ownership_id'];
 $sql="select * from Fuletype where owner_id='$ownership_id'";
$res=$db->query($sql);
while($data = $res->fetch_assoc()){
    //print_r($data);
?>

<ul class="list-inline">
                                    <li>
                                        <button onclick="fuel(<?php echo $data['id'];?>)" id='<?php echo $data['id'];?>'><?php echo $data['fueltype'];?></button>
                                    </li>
                                </ul>
                                <?php } ?>