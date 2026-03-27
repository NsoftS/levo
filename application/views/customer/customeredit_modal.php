    <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-power-off myclose"></i></button>
        <h4>Edit Customer  <span style="color: #0089db" class="pull-right"> <?php echo $cusdata->CusCode ?></span></h4>
    </div>
    
    <div class="modal-body">
  <form id="editcustomerform">
    <input type="hidden" name="userid" value="<?php echo $cusdata->CusCode; ?>" />
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i
                class="fa fa-power-off myclose"></i></button>
        <h4>Edit Customer</h4>
    </div>

    <div class="modal-body">
        <div class="row" style="background: rgba(148, 167, 187, 0.45);">
            <!-- Left Column -->
            <div class="col-md-4">
                <div class="form-group" style="display:none;">
                    <label>Customer Type</label>
                    <select class="form-control" name="cusType" id="cusType">
                        <option value="0">-Select-</option>
                        <?php foreach ($custype AS $t) { ?>
                            <option value="<?php echo $t->CusTypeId ?>" <?php if($t->CusTypeId==$cusdata->CusType){echo 'selected';} ?>><?php echo $t->CusType ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Vehicle Company</label>
                    <select class="form-control" name="vehicleCompany" id="vehicleCompany">
                        <option value="">Select a company</option>
                        <?php foreach ($vehicle_company as $trns) { ?>
                            <option value="<?php echo $trns->VComId ?>" <?php if($trns->VComId==$cusdata->CusCompany){echo 'selected';} ?>><?php echo $trns->VComName ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Title</label>
                            <select class="form-control" name="respectSign" id="respectSign">
                                <option value="0">-Select-</option>
                                <?php foreach ($title AS $t) { ?>
                                    <option value="<?php echo $t->TitleName ?>" <?php echo ($t->TitleName == $cusdata->RespectSign) ? 'selected' : '' ?>><?php echo $t->TitleName ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="form-group">
                            <label>Customer Name</label>
                            <input type="text" class="form-control" name="cusName" id="cusName" value="<?php echo $cusdata->CusName ?>" placeholder="Ex: Kamal Jayasinghe" onkeydown="return /[a-zA-Z0\s]/i.test(event.key)" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <textarea class="form-control" name="address" id="address" placeholder="Enter customer address"><?php echo $cusdata->Address01 ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Mobile</label>
                            <input type="text" class="form-control" name="mobileNo" id="mobileNo" value="<?php echo $cusdata->MobileNo ?>" maxlength="12" placeholder="Enter mobile">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" class="form-control" name="phoneNo" id="phoneNo" value="<?php echo $cusdata->LanLineNo ?>" maxlength="12" placeholder="Enter phone">
                        </div>
                    </div>
                </div>

                <!-- Contact Person -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Contact Person</label>
                            <input type="text" class="form-control" name="contactName" id="contactName" value="<?php echo $cusdata->ContactPerson ?>" placeholder="Enter Contact Person">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Contact Phone</label>
                            <input type="text" class="form-control" name="contactPhone" id="contactPhone" value="<?php echo $cusdata->ContactNo ?>" placeholder="Enter Contact Phone" maxlength="12">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Middle Column -->
            <div class="col-md-4">
                <div class="form-group">
                    <label>Company Address</label>
                    <textarea class="form-control" name="companyaddress" id="companyaddress" placeholder="Enter company address"><?php echo $cusdata->ComAddress ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Payment Method</label>
                            <select class="form-control" name="payMethod" id="payMethod">
                                <option value="1" <?php if($cusdata->payMethod==1) echo 'selected'; ?>>Cash</option>
                                <option value="2" <?php if($cusdata->payMethod==2) echo 'selected'; ?>>Credit</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Credit Limit</label>
                            <input type="text" class="form-control" name="creditLimit" id="creditLimit" value="<?php echo $cusdata->CreditLimit ?>" placeholder="Enter Credit Limit">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Balance Date</label>
                            <input type="text" class="form-control" name="balanceDate" id="balanceDate" value="<?php echo $cusdata->BalanceDate ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Balance Amount</label>
                            <input type="text" class="form-control" name="balanaceAmount" id="balanaceAmount" value="<?php echo $cusdata->BalanaceAmount ?>">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>VAT Number</label>
                    <input type="text" class="form-control" name="docNo" id="docNo" value="<?php echo $cusdata->DocNo ?>" placeholder="VAT Number">
                </div>

                <div class="form-group">
                    <label>Remark</label>
                    <textarea class="form-control" name="remark" id="remark"><?php echo $cusdata->remark ?></textarea>
                </div>

                <!-- Customer Type Radio -->
                <div class="form-group" style="display:flex; gap:15px;">
                    <?php foreach ($getCusTypes as $getCusType) { ?>
                        <label><?php echo $getCusType->CusType ?></label>
                        <input type="radio" name="cusType" value="<?php echo $getCusType->CusTypeId ?>" <?php if ($cusdata->CusType_easy==$getCusType->CusTypeId) echo 'checked'; ?>>
                    <?php } ?>
                </div>

                <div class="form-group">
                    <label>Is Project</label>
                    <input type="checkbox" id="IsEasy" name="IsEasy" value="1" <?php if($cusdata->IsEasy==1) echo 'checked'; ?>>
                </div>

                <div class="form-group">
                    <label>Is Active</label>
                    <input type="checkbox" name="IsActive" value="1" <?php if($cusdata->IsActive==1) echo 'checked'; ?>>
                </div>
            </div>

          

        <div class="col-md-4">
    <!-- Project Section -->
    <div class="form-group prn" style="display:flex; gap:15px;">
        <div style="flex:1;">
            <label>Project Name</label>
            <input type="text" id="projectName" name="projectName" class="form-control">
        </div>
        <div style="flex:1;">
            <label>Project Number</label>
            <input type="text" id="projectNumber" name="projectNumber" class="form-control">
        </div>
        <div style="display:flex; align-items:end;">
            <button type="button" id="addProject" class="btn btn-primary">Add</button>
        </div>
    </div>

    <table class="table table-bordered" id="projectTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Project Name</th>
                <th>Project Number</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($cusprojects)): ?>
                <?php foreach($cusprojects as $index => $project): ?>
                    <tr>
    <td><?= $index + 1 ?></td>

    <td>
        <?= htmlspecialchars($project->ProjectName) ?>
        <input type="hidden" name="projectName[]" value="<?= htmlspecialchars($project->ProjectName) ?>">
    </td>

    <td>
        <?= htmlspecialchars($project->ProjectCode) ?>
        <input type="hidden" name="projectNumber[]" value="<?= htmlspecialchars($project->ProjectCode) ?>">
    </td>

    <td>
        <button type="button" class="btn btn-danger btn-sm removeProject">Delete</button>
    </td>
</tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">No projects found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Vehicle Section -->
    <div class="row-container" id="vehicle_div" style="background: rgba(121, 191, 130, 0.37); padding:10px;">
        <h5>Vehicle Details</h5>
        <div class="form-group">
            <label>Vehicle Number</label>
            <input type="text" class="form-control" name="regNo" id="regNo" placeholder="Enter Vehicle Number">
        </div>
        <div class="form-group">
            <label>Service Interval (Km)</label>
            <input type="number" class="form-control" name="engineNo" id="engineNo" placeholder="km">
        </div>
    </div>
</div>
        </div>
    </div>

    <div class="modal-footer">
        <button class="btn btn-success btn-flat" type="submit">Update Customer</button>
    </div>
</form>
<script> 
$(document).ready(function() {

  $("#IsEasy").on("change", function() {
        if ($(this).is(":checked")) {
            $("#projectTable").show();
            $("#projectTable tbody").empty();
            $(".prn").show();
            $(".prn").find("input").val("");
        } else {
            $("#projectTable").hide();
            $(".prn").hide();
            $(".prn").find("input").val("");
        }
    });
    $("#addProject").click(function () {
    var name = $("#projectName").val();
    var number = $("#projectNumber").val();

    var row = `
        <tr>
            <td>#</td>
            <td>
                ${name}
                <input type="hidden" name="projectName[]" value="${name}">
            </td>
            <td>
                ${number}
                <input type="hidden" name="projectNumber[]" value="${number}">
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm removeProject">Delete</button>
            </td>
        </tr>
    `;

    $("#projectTable tbody").append(row);
});

 $("#projectTable").on("click", ".removeProject", function(){
      
        if(confirm("Are you sure you want to remove this project?")){
            $(this).closest("tr").remove();

            $("#projectTable tbody tr").each(function(index){
                $(this).find("td:first").text(index + 1);
            });
        }
    });
$('#balanceDate').datepicker({
        format: 'yyyy-mm-dd'
});

    $('#vehicleno').on('change',function(){
        var vregno = $(this).val();
        if(vregno =='' ){
            $('#vdatapart').hide();
        } else {
            $('#vdatapart').show();
            $.ajax({
                url:"<?php echo base_url('admin/customer/selectVehicledatajson/') ?>",
                type: "POST",
                data:{vno:vregno},
                dataType:'json',
                success: function(data) {
                    $.each(data.makedata,function(k,v) {
                        $('#model').append('<option value="'+v.model_id+'">'+v.model+'</option>');
                    });
                    $('#vehicleId').val(data.vehicledata.VehicleId);
                    $('#contactName').val(data.vehicledata.contactName);
                    $('#regNo').val(data.vehicledata.RegNo);
                    $('#chassisNo').val(data.vehicledata.ChassisNo);
                    $('#engineNo').val(data.vehicledata.EngineNo);
                    $('#make').val(data.vehicledata.Make);
                    $('#model').val(data.vehicledata.Model);
                    $('#fuel').val(data.vehicledata.FuelType);
                    $('#codeColor').val(data.vehicledata.Color);
                    $('#manufactureYear').val(data.vehicledata.ManufactureYear);
                }
        });
        }
        
    });
    $('#make').on('change', function() {
        $('#model').empty().append('<option value="">-select-</option>');
        modelid = $(this).val();
        $.ajax({
            url:'<?php echo base_url('admin/customer/loadmodelbymake') ?>/'+modelid,
            type:'GET',
            dataType: 'json',
            success: function (data) {
                $.each(data,function(k,v) {
                   $('#model').append('<option value="'+v.model_id+'">'+v.model+'</option>');
                });
            }
        });
    });
    $('#editcustomerform').submit(function (e) {
        e.preventDefault();
        var balanaceAmount =$("#balanaceAmount").val();
        var balanceDate =$("#balanceDate").val();
        
        if ((balanaceAmount>0 ) && (balanceDate=='' || balanceDate=='0000-00-00')) {
            $.notify("Please enter balance Date", "warn");
            return false;
        }
         var formData = $(this).serializeArray(); 
        

         $.ajax({
            url: "<?php echo base_url('admin/customer/editsavecustomer/') ?>",
            type: "POST",
            data: $(this).serializeArray(),
            success: function (data) {
                if (data == 'success') {
                    $.notify("Customer Edited Successfully..!", "success");
                    $('#customermodal').modal('hide');
                }else if (data == 'balance0success') {
                    
                    $.notify("Can not update customer Open Balance to 0..!", "warning");

                }else{
                    $.notify("Error..!", "warning");
                }
            }
        });
    });
    $('#editvehicleform').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url:'<?php echo base_url('admin/customer/editsavevehicle/') ?>',
            type:'POST',
            data: $(this).serializeArray(),
            success: function (data) {
                if(data == 'success') {
                     $('#customermodal').modal('hide');
                }
            }
        });
    });

    var companyShowArr=['3','4'];
var custype = 0;
    $("#cusType").change(function() {
        if($.inArray($(this).val(), companyShowArr )>-1){
            $("#vehicleCompany").show();
        }else{ 
            $("#vehicleCompany").hide(); 
        }
        $("#vehicleCompany").html("");
        $("#vehicleCompany").append("<option value=''>Select a company</option>");
         custype = $("#cusType option:selected").val();
        $.ajax({
            type: "POST",
            url: "../Job/loadCompanyByCusType",
            data: { custype: custype },
            success: function(data) {
                var resultData = JSON.parse(data);
                if (resultData) {
                    $.each(resultData, function(key, value) {
                        $("#vehicleCompany").append("<option value='" + value.VComId + "'>" + value.VComName + "</option>");
                    });
                }
            }
        });
    });

 $("#vehicleCompany").change(function() {
    $("#cusName").val($("#vehicleCompany option:selected").html());
    $("#respectSign").val(6);
 });

var paymethods =0;
$("#payMethod").change(function() {
 paymethods =($("#payMethod option:selected").val());
    if(paymethods==2){
        $("#creditDiv").show();
    }else{
        $("#creditDiv").show();
    }
 }); 

paymethods =($("#payMethod option:selected").val());
if(paymethods==2){
        $("#creditDiv").show();
    }else{
        $("#creditDiv").show();
    }
    custype = $("#cusType option:selected").val();

if($.inArray(custype, companyShowArr )>-1){
            $("#vehicleCompany").show();
        }else{ 
            $("#vehicleCompany").hide(); 
        }
$('#chassisNo').keyup(function(){
    var chassisNo =$(this).val();
    chassino_validate(chassisNo);
});

    function chassino_validate(chassino){

         var chassi =chassino.trim();
        chassi= chassi.toUpperCase();
    var model  = chassi.substr(3,4);
    var getmake = chassi.substr(1,1);
    var make=0;
    $("#model").val(model);

    switch (getmake) {
      case 'A':
        make = 2;
         $("#make").val(make);
        break;
      case 'B':
        make =4; $("#make").val(make);
        break;
     case 'H':
        make = 5; $("#make").val(make);
        break;
     case 'D':
        make = 1; $("#make").val(make);
        break;
     case 'N':
        make = 9; $("#make").val(make);
        break;
     case 'T':
        make = 3; $("#make").val(make);
        break;
     case 'V':
        make = 11; $("#make").val(make);
        break;
    }

    }


    
$('#cusName,#LastName,#companyName').keyup(function(){
    setDisplayType();
});

$('#respectSign').change(function(){
    setDisplayType();
});

$('#displayType').change(function(){
    var name= $("#displayType option:selected").html();
    $("#displayName").val(name);
});

function setDisplayType(){
    var respectSign =$("#respectSign").val();
    var cusName =$("#cusName").val();
    var LastName =$("#LastName").val();
    var companyName =$("#companyName").val();
    $("#displayType").empty();
    $("#displayType").append("<option value='1'>"+respectSign+". "+cusName+"</option>");
    $("#displayType").append("<option value='4'>Ms. "+companyName+"</option>");
    $("#displayName").val(respectSign+". "+cusName);
}
});
</script>