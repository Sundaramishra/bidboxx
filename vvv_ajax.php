<?php
/*verient find*/
include('admin/config/config.php');
$modee_id =$_POST['modee_id'];
  $sql="select * from varient where model='$modee_id'";
$res=$db->query($sql);
while($data = $res->fetch_assoc()){
   //print_r($data);
   session_start();
   $_SESSION[verient_id]=$data['id'];
?>

<ul class="list-inline">
    <li>
       <a data-toggle="tab" href="#ownership"> <button onclick="vv_id(<?php echo $data['id'];?>)" id='verient'><?php echo $data['varient'];?></button>
    </a></li>
</ul>
<?php } ?>


<script>
    function vv_id(id){
    // alert(id);
    $.ajax({
url: "insert_ajax.php",
type: "POST",
data    : {ver_id:id},
cache: false,
success: function(data){
/*    //alert(data);
$('#vvv').html(data);*/
}
});
}

    
</script>


