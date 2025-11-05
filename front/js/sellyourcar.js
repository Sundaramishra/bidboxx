var base_url=window.location.origin+'/';if(sessionStorage.getItem('buyid')!=''&&sessionStorage.getItem('buyid')!=null){$("#staticBackdrop").modal('show');selectBrand(sessionStorage.getItem('buyid'),sessionStorage.getItem('buyname'),'default');}
function selectBrand(brandid,brand_name,action){$('#insertBrandId').val(brandid);$('#selectedBrandName').html(brand_name);if(action=='default'){portion('m3','activeModel');showmodel();if(sessionStorage.getItem('buymodel_id')!=''&&sessionStorage.getItem('buymodel_id')!=null){selectmodel(sessionStorage.getItem('buymodel_id'),sessionStorage.getItem('buymodel_name'),'default');}}else{portion('m3','activeModel');showmodel(brandid);sessionStorage.setItem('buymodel_id','');sessionStorage.setItem('buymodel_name','');}}
function showmodel(brandid){$.ajax({url:base_url+"getbrandsmodel",type:"post",headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')},data:{brand_id:brandid},success:function(result){$("#carmodels").html(result);}})}
function portion(value,id){$('.commonclass').hide();$('#'+value).removeClass('active');$('#'+value).show();}
var route=base_url+"getallbrands";$('#searchbrand').typeahead({source:function(query,process){return $.get(route,{query:query},function(data){return process(data);});},afterSelect:function(item){$.ajax({url:base_url+"getdetailsofbrand",type:'post',headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')},data:{brand_name:item},success:function(result){sessionStorage.setItem('buyid',result.id);sessionStorage.setItem('buyname',result.name);selectBrand(result.id,result.name)}})}});var route2=base_url+"getbrandmodel";$('#searchmodel').typeahead({source:function(query,process){return $.get(route2,{query:query,brand_id:sessionStorage.getItem('buyid')},function(data){return process(data);});},afterSelect:function(item){$.ajax({url:base_url+"getdetailsofmodel",type:'post',headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')},data:{model_name:item},success:function(result){sessionStorage.setItem('buymodel_id',result.id);sessionStorage.setItem('buymodel_name',result.name);portion('m2','activeYear');}})}});function selectmodel(model_id,modal_name,action){sessionStorage.setItem('buymodel_id',model_id);sessionStorage.setItem('buymodel_name',modal_name);portion('m8','activeVarient1');$("#activeModel").addClass('active');$("#selectedModel").html(modal_name)
$("#activeVarient1").addClass('active');if(model_id!=''){$.ajax({url:base_url+"getvarientofmodel",type:'post',headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')},data:{modal_id:model_id},success:function(result){$("#carmodelsvarient").html(result);}})}}
function selectmodelvarient(id,varient){portion('m2','activeYear');sessionStorage.setItem('buymodelvarient',id);sessionStorage.setItem('buymodelvarientname',varient);$("#selectedVarient1").html(varient);}
function selectVarient1(modal_id){$("#activeVarient1").addClass('active');if(modal_id!=''){$.ajax({url:base_url+"getvarientofmodel",type:'post',headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')},data:{modal_id:modal_id},success:function(result){portion('m8','activeVarient1');$("#carmodelsvarient").html(result);}})}}
function selectyear(year){sessionStorage.setItem('buyyear',year);$("#activeYear").addClass('active')
if(year!=''){$("#selectedYear").html(sessionStorage.getItem('buyyear'))
portion('m4','selectedOwnership');}}
function selectowner(owner){sessionStorage.setItem('buyowner',owner);$("#activeOwnership").addClass('active')
if(owner!=''){$("#selectedOwnership").html(sessionStorage.getItem('buyowner'))
portion('m5','selectedVarient');}}
function selectvarient(varient){sessionStorage.setItem('buyvarient',varient);$("#activeVarient").addClass('active')
if(varient!=''){$("#selectedVarient").html(sessionStorage.getItem('buyvarient'))
portion('m6','selectedKmDriven');}}
function selectkmdriven(kmdriven){sessionStorage.setItem('buykmdriven',kmdriven);$("#activeKmDriven").addClass('active')
if(kmdriven!=''){$("#selectedKmDriven").html(sessionStorage.getItem('buykmdriven'))
portion('m7','selectedLocation');}}
function selectlocation(location){sessionStorage.setItem('buylocation',location);$("#activeLocation").addClass('active')
if(location!=''){$("#selectedLocation").html(sessionStorage.getItem('buylocation'))
window.location.href=base_url+'verifymobile';}}