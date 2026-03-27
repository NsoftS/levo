<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<div class="content-wrapper">
    <section class="content-header">
        <?php echo $pagetitle; ?>
        <?php echo $breadcrumb; ?>
    </section>

    <section class="content">

        <!-- BUTTONS -->
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-body">

                        <?php if (in_array("M6", $blockAdd) || $blockAdd == null) { ?>

                        <div class="clearfix" style="margin-top:10px;">
                            <button onclick="productPrice()" class="btn btn-flat btn-info pull-left active" id="btnProduct">
                                Product Price
                            </button>

                            <button onclick="priceStock()" class="btn btn-flat btn-warning pull-left" id="btnStock">
                                Price Stock Table
                            </button>
                        </div>

                        <div class="clearfix" style="margin-top:10px;">
                            <button onclick="addp()" class="btn btn-flat btn-primary pull-right">
                                Add Product
                            </button>
                        </div>

                        <?php } ?>

                    </div>
                </div>
            </div>
        </div>

        <!-- TABLES -->
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-body table-responsive">

                        <!-- ✅ PRODUCT TABLE (DEFAULT SHOW) -->
                        <div id="productTableDiv">
                            <table class="table table-bordered" id="producttbl">
                                <thead>
                                    <tr>
                                        <td>Pro. Code</td>
                                        <td>Name</td>
                                        <td>Appear Name</td>
                                        <?php if (in_array("SM135", $blockView) || $blockView == null) { ?>
                                        <td>Cost Price</td>
                                        <?php } ?>
                                        <td>Set Price</td>
                                        <td>Retail Price</td>
                                        <td>Wholesale Price</td>
                                        <td>###</td>
                                    </tr>
                                </thead>
                            </table>
                        </div>

                        <!-- ✅ PRICE STOCK TABLE (HIDDEN FIRST) -->
                        <div id="priceStockTableDiv" style="display:none;">
                            <table id="pricestocktbl" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Product Code</th>
                                        <th>Description</th>
                                        <th>Location</th>
                                        <th>Unit Cost</th>
                                        <th>Price</th>
                                        <th>Stock</th>                                       
                                        <th>Wholesale Price</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </section>

    <!-- MODAL -->
    <div id="productmodal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg" style="width: 95%;">
            <div class="modal-content"></div>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {

    $('#producttbl').DataTable({
        
        order: [[0, "desc"]],
        ajax: {
            url: "allProducts",
            type: "POST"
        },
        columns: [
            {data: "ProductCode"},
            {data: "Prd_Description"},
            {data: "Prd_AppearName"},
            <?php if (in_array("SM135", $blockView) || $blockView == null) { ?>
            {data: "Prd_CostPrice"},
            <?php } ?>
            {data: "Prd_SetAPrice"},
            {data: "retail_price"},
            {data: "wholesale_price"},
            {
                data: null,
                orderable: false,
                render: function (data, type, row) {
                    return '<button onclick="editp(\'' + row.ProductCode + '\')" class="btn btn-xs btn-default">Edit</button>';
                }
            }
        ]
    });

    $('#pricestocktbl').DataTable({
       
        order: [[0, "desc"]],
        ajax: {
            url: "getPriceStock",
            type: "POST"
        },
        columns: [
            {data: "PSCode"},
            {data: "Prd_Description"},
            {data: "LocationName"},
            {data: "UnitCost"},
            {data: "Price"},
            {data: "Stock"},
        
            {data: "WholesalesPrice"}
        ]
    });

});


function productPrice() {
    $('#productTableDiv').show();
    $('#priceStockTableDiv').hide();

    $('#btnProduct').addClass('active');
    $('#btnStock').removeClass('active');
}

function priceStock() {
    $('#productTableDiv').hide();
    $('#priceStockTableDiv').show();

    $('#btnStock').addClass('active');
    $('#btnProduct').removeClass('active');

    $('#pricestocktbl').DataTable().columns.adjust().draw();
}


function addp() {
    $('.modal-content').load('<?= base_url() ?>admin/product/loadmodal_addproduct/', function () {
        $('#productmodal').modal({show: true, backdrop: 'static', keyboard: false});
    });
}

function editp(id) {
    $('.modal-content').load('<?= base_url() ?>admin/product/loadmodal_editproduct/', {id: id}, function () {
        $('#productmodal').modal({show: true, backdrop: 'static', keyboard: false});
    });
}
</script>