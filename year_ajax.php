<?php
include('admin/config/config.php');
$year_id =$_POST['year_id'];
 $sql="select * from year where model_id='$year_id'";
$res=$db->query($sql);
while($data = $res->fetch_assoc()){
   //print_r($data);
?>

<ul class="list-inline">
                                    <li>
                                        <button onclick="mm_id(<?php echo $data['id'];?>)" id='<?php echo $data['id'];?>'><?php echo $data['year'];?></button>
                                    </li>
                                </ul>
                                <?php } ?>