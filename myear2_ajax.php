<?php
include('admin/config/config.php');
$mm_id =$_POST['mm_id'];
 $sql="select * from owner where year_id='$mm_id'";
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