var base_url = window.location.origin + '/';


function getmodel(value) {
    if (value != '') {
        $.ajax({
            url: base_url + "brandName",
            type: "post",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                brand_id: value,
                model_id: 0
            },
            success: function (result) {
                sessionStorage.setItem('sellid', value);
                sessionStorage.setItem('sellbrand', result.name);
                $('#models').attr('disabled', false);
                $('#models').html(result.name);
            }
        })
    } else {
        $('#models').html('');

    }
}

addbrandtochip(sessionStorage.getItem('sellid'), sessionStorage.getItem('sellbrand'))

function addbrandtochip(value, name) {

    if (value != '') {
        $.ajax({
            url: base_url + "getbrandcar",
            type: "post",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                brand_id: value,
                name: name
            },
            success: function (result) {
                sessionStorage.setItem('sellid', value);
                sessionStorage.setItem('sellbrand', name);
                $("#selectionfilters").html(result);
                $("#brandstaticBackdrop").modal('hide');
                $('#models').attr('disabled', false);
                $('.selectedBrandName').html(name);
                $("#brandclose").css('display', 'block');
                $("#activeModel").css('pointer-events', '');

                if (sessionStorage.getItem('sellmodel_id') != '' && sessionStorage.getItem('sellmodel_id') != null) {
                    selectmodel(sessionStorage.getItem('sellmodel_id'), sessionStorage.getItem('sellmodel_name'))
                }

                if (sessionStorage.getItem('sellyear') != '' && sessionStorage.getItem('sellyear') != null) {
                    selectyear(sessionStorage.getItem('sellyear'))
                }
            }
        })
    }
}


function selectmodel(model_id, modal_name) {
    if (model_id != '') {
        $.ajax({
            url: base_url + "getbrandcar",
            type: "post",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                brand_id: sessionStorage.getItem('sellid'),
                brand_name: sessionStorage.getItem('sellbrand'),
                model: model_id,
                modal_name: modal_name
            },
            success: function (result) {
                sessionStorage.setItem('sellmodel_id', model_id);
                sessionStorage.setItem('sellmodel_name', modal_name);
                $("#selectionfilters").html(result);
                $("#activeYear").css('pointer-events', '');
                $("#modelstaticBackdrop").modal('hide');
                $('.selectedModel').html(modal_name);
                $("#modelclose").css('display', 'block');
            }
        })
    }
}


function selectyear(year) {
    if (year != '') {
        $.ajax({
            url: base_url + "getbrandcar",
            type: "post",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                brand_id: sessionStorage.getItem('sellid'),
                model: sessionStorage.getItem('sellmodel_id'),
                modal_name: sessionStorage.getItem('modal_name'),
                brand_name: sessionStorage.getItem('brand_name'),
                year: year
            },
            success: function (result) {
                sessionStorage.setItem('sellyear', year);
                $("#selectionfilters").html(result);
                $("#yearstaticBackdrop").modal('hide');
                $('.selectedYear').html(year);
                $("#yearclose").css('display', 'block');
            }
        })
    }
}


var route = base_url + "getallbrands";
$('#searchbrand').typeahead({
    source: function (query, process) {
        return $.get(route, {
            query: query
        }, function (data) {
            return process(data);
        });
    },
    afterSelect: function (item) {
        $.ajax({
            url: base_url + "getdetailsofbrand",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                brand_name: item
            },
            success: function (result) {
                sessionStorage.setItem('sellid', result.id);
                sessionStorage.setItem('sellbrand', result.name);
                addbrandtochip(result.id, result.name)
            }

        })
    }
});

var route2 = base_url + "getbrandmodel";
$('#searchmodel').typeahead({
    source: function (query, process) {
        return $.get(route2, {
            query: query,
            brand_id: sessionStorage.getItem('sellid')
        }, function (data) {
            return process(data);
        });
    },
    afterSelect: function (item) {
        $.ajax({
            url: base_url + "getdetailsofmodel",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                model_name: item
            },
            success: function (result) {
                sessionStorage.setItem('sellmodel_id', result.id);
                sessionStorage.setItem('sellmodel_name', result.name);
                selectmodel(sessionStorage.getItem('sellmodal_id'), sessionStorage.getItem('sellmodel_name'));
            }

        })
    }
});

function showmodel() {
    $.ajax({
        url: base_url + "getbrandsmodel",
        type: "post",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            brand_id: sessionStorage.getItem('sellid')
        },
        success: function (result) {
            $("#carmodels").html(result);
        }
    })
}


function removefilter(what) {
    if (what == 'year') {
        sessionStorage.setItem('sellyear', '');
        $('.selectedYear').html("Year");
        $("#yearclose").css('display', 'none');
        selectmodel(sessionStorage.getItem('sellmodel_id'), sessionStorage.getItem('sellmodel_name'));
    } else if (what == 'model') {
        sessionStorage.setItem('sellyear', '');
        $('.selectedModel').html("Model");
        $("#yearclose").css('display', 'none');
        $("#modelclose").css('display', 'none');
        $("#activeYear").css('pointer-events', 'none');
        sessionStorage.setItem('sellmodel_id', '');
        sessionStorage.setItem('sellmodel_name', '');
        addbrandtochip(sessionStorage.getItem('sellid'), sessionStorage.getItem('sellbrand'));
    } else if (what == 'brand') {
        sessionStorage.setItem('sellyear', '');
        sessionStorage.setItem('sellmodel_id', '');
        sessionStorage.setItem('brand_id', '');
        sessionStorage.setItem('sellmodel_name', '');
        sessionStorage.setItem('sellid', '');
        sessionStorage.setItem('sellbrand', '');
        $(".selectedBrandName").html('Brand');
        $('.selectedModel').html("Model");
        $('.selectedYear').html("Year");

        $("#activeYear").css('pointer-events', 'none');
        $("#activeModel").css('pointer-events', 'none');

        $("#modelclose").css('display', 'none');
        $("#yearclose").css('display', 'none');
        $("#brandclose").css('display', 'none');
        getallcars();
    }
}


function getallcars() {
    $.ajax({
        url: base_url +"getbrandcar",
        type: "post",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (result) {
            $("#selectionfilters").html(result);
        }
    })
}
