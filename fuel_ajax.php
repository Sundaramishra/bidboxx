<?php
include('admin/config/config.php');
$fuel_id =$_POST['fuel_id'];
 $sql="select * from kmDriven where Fueltype_id='$fuel_id' order by kmDriven asc";
$res=$db->query($sql);
while($data = $res->fetch_assoc()){
    //print_r($data);
?>

<ul class="list-inline">
                                    <li>
                                        <button onclick="kmd(<?php echo $data['id'];?>)" id='<?php echo $data['id'];?>'><?php echo $data['kmDriven'];?></button>
                                    </li>
                                </ul>
                                <?php } ?>