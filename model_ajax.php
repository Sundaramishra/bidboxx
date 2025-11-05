<?php
/*Model find*/
include('admin/config/config.php');
$year_id =$_POST['year_id'];
 $sql="select * from year where model_id='$year_id'";
$res=$db->query($sql);
while($data = $res->fetch_assoc()){
    //print_r($data);
?>

<ul class="list-inline">
    <li>
       <a data-toggle="tab" href="#varient"> <button onclick="moondb_id(<?php echo $data['id'];?>)" id='<?php echo $data['id'];?>'><?php echo $data['year'];?></button>
    </a></li>
</ul>
<?php } ?>