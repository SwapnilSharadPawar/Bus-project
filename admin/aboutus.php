<?php 
    include_once('header.php');  
    if(isset($_POST['save'])){
        $idaboutus=decryptdatafun($_POST['idaboutus']); 
		$status = trim($_POST['status']);
        $datatype= str_replace(' ', '', strtolower(trim($_POST['datatype'])));
        $datainfo=trim($_POST['datainfo']);
        $featureimgold=trim($_POST['featureimgold']);
        $currentdatetime=date('Y-m-d h:i:s');
		
        if(!file_exists("assets/aboutus")){ mkdir("assets/aboutus", 0777, true); }
        $target_dir = "assets/aboutus/";
        $post_tmp_img = $_FILES["featureimg"]["tmp_name"];
        $post_imag = $_FILES["featureimg"]["name"];
        if($post_imag!=""){
            $ext=strtolower(pathinfo($post_imag,PATHINFO_EXTENSION));
            $featureimg='a'.$_SESSION['iduser'].date('Y-m-d-H-i-s').".".$ext;
        	$featureimg1=$target_dir.$featureimg;
        }else{
            $featureimg=$featureimg1='';
        }
		
		if($status=='update'){
			if($featureimg==''){
                $featureimg1=$featureimgold;
            }else{
                move_uploaded_file($post_tmp_img,"$target_dir"."$featureimg");
                unlink("$featureimgold");
            }
            $sql_query="update tblaboutus set datainfo='$datainfo',featureimg='$featureimg1',insertdatetime='$currentdatetime' where idaboutus='$idaboutus'";
            $res=mysqli_query($con,$sql_query);
            $msgg="About Us Data Update Successfully...!";
		}elseif($status=='hide'){ 
			$sql_query="update tblaboutus set hideshow='N' where idaboutus='$idaboutus'";
            $res=mysqli_query($con,$sql_query);
            $msgg="About Us Data Update Successfully...!";
		}elseif($status=='show'){ 
			$sql_query="update tblaboutus set hideshow='Y' where idaboutus='$idaboutus'";
            $res=mysqli_query($con,$sql_query);
            $msgg="About Us Data Update Successfully...!";
		}
		if($res){
		    echo "<script> alert('$msgg'); </script>";
            echo "<script> window.location='aboutus.php' </script>";
		}
	}
?>
<div class="container-fluid px-4">
	<div class="text-center pt-3 pb-2 mb-3 ">
		<h1 class="h2">
		    ABOUT US</h1>
	</div>
	<div class="modal aboutusmodal fade" id="aboutusmodal" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">About Us</h4>
                    <button type="button" class="btn-close Saveclosedata" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form autocomplete="off" method="post" action='' id="frmreset" enctype="multipart/form-data">
        					<div class="row">
        						<div class="row col-12 col-md-6 mb-2">
        							<div class="col-md-4 d-none d-md-block">
        								<label for="datatype">Type <span class="text-danger">*</span></label>
        							</div>
        							<div class="col-12 col-md-8">
        								<input type="input" name="datatype" id="datatype" class="form-control" value="" placeholder="Type" readOnly>
        							</div>
        						</div>
        						<div class="row col-12 col-md-6 mb-2">
        							<div class="col-md-4 d-none d-md-block">
        								<label for="featureimg">Feature Image</label> 
        							</div>
        							<div class="col-12 col-md-8">
        								<input type="file" name="featureimg" id="featureimg" class="form-control">
                                        <input type="hidden" id="featureimgold" name="featureimgold" class="form-control">
        							</div>
        						</div>
        						<div class="row col-12 col-md-12 mb-2">
        							<div class="col-md-2 d-none d-md-block">
        								<label for="datainfo">About Data <span class="text-danger">*</span></label>
        							</div>
        							<div class="col-12 col-md-10">
        								<textarea name="datainfo" id="datainfo" class="form-control" rows="10" placeholder="About Data"></textarea>
        							</div>
        						</div>
        					</div>
                            <div class="col-md-12 col-12">
                                <div class="form-group text-center">
                                    <input type="text" class="form-control d-none" id='status' name='status' value=''>
                                    <input type="text" class="form-control d-none" id='idaboutus' name='idaboutus' value=''>
                                    <input type="submit" class="btn btn-primary mastersave" id='save' name='save' value='Save'>
                                </div>
                            </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger float-end Saveclosedata" data-bs-dismiss="modal">Close</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
	
	<div class="table-responsive studdtls">
		<table class="table table-bordered">
			<thead class="bg-primary text-white">
				<tr>
					<th>Action</th>
                    <th>Sr.No.</th>
                    <th>Type</th>
                    <th>About Data</th>
                    <th>Image</th>
                    <th>Date Time</th>
				</tr>
			</thead>
			<tbody>
				<?php
                $query="select * from tblaboutus";
                $res = mysqli_query($con,$query);
                $i=1;
                while($row = mysqli_fetch_assoc($res)){ ?>
                <tr>
                    <td class="text-center">
                        <button type="button" class="btn btn-primary btn-sm" onclick="showmodal('<?php echo enrcryptdatafun($row['idaboutus']); ?>','update');">
                            <i class="fa fa-edit"></i>
                        </button>
                        <?php if($row['hideshow']=='N'){ ?>
                        <button type="button" class="btn btn-success btn-sm" onclick="showmodal('<?php echo enrcryptdatafun($row['idaboutus']); ?>','show');">
                            <i class="fa fa-eye"></i>
                        </button>
                         <?php }else{ ?>
                        <button type="button" class="btn btn-danger btn-sm" onclick="showmodal('<?php echo enrcryptdatafun($row['idaboutus']); ?>','hide');">
                            <i class="fa fa-eye-slash"></i>
                        </button>
                        <?php } ?>
                    </td>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $row['datatype']; ?></td>
                    <td><?php echo $row['datainfo']; ?></td>
                    <td><img src="<?php echo $row['featureimg']; ?>" height=50 width=100></td>
                    <td><?php echo date('d-m-Y h:s:i',strtotime($row['insertdatetime'])); ?></td>
                </tr>
                <?php	}  ?>
			</tbody>
		 </table>
	</div>  
</div>
<?php  include_once('footer.php');  ?>
<script type="text/javascript">
$(document).on('click', "#frmreset #save", function() {
    var datatype = $('#datatype').val().trim();
    if (datatype == '') {
        alertmessage("Please Enter datatype");
        $('#datatype').focus();
        return false;
    }else{
        return true;
    }
    
});

function showmodal(primaryid, status) {
    $("#frmreset")[0].reset();
    if (status == "hide") {
        if (window.confirm("Are you sure?")) { }else{
            return false;
        }
    }
    var pagename = 'aboutus';
    $("#save").val(status.charAt(0).toUpperCase() + status.slice(1));
    let req = $.ajax({
        url: 'getdata.php',
        type: 'post',
        cache: false,
        data: {
            primaryid: primaryid,
            pagename: pagename
        }
    });
    req.done(function(text) {
        var return_data = text.trim(); //console.log(return_data);
        var str = return_data.split('|');
        if (return_data != 0) {
            $("#status").val(status);
            $("#idaboutus").val(str[0]);
            $("#datatype").val(str[1]);
            $("#datainfo").val(str[2]);
            //$("#featureimg").val(str[3]);
            $("#featureimgold").val(str[3]);
            $("#featureimgold").after("<img src='"+str[3]+"' height=50 width=50>");
            if (status == "hide" || status == "show") {
                $("#save").click();
            } else {
                $('#aboutusmodal').modal('show');
            }
        } else {
            $('#aboutusmodal').modal('hide');
        }
    });
}
</script>
