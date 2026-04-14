<?php 
    include_once('header.php');  
    if(isset($_POST['save'])){
        $idslider=decryptdatafun($_POST['idslider']); 
		$status = trim($_POST['status']);
        $sliderdata=trim($_POST['sliderdata']);
        $sliderimgold=trim($_POST['sliderimgold']);
        $currentdatetime=date('Y-m-d h:i:s');
		
        if(!file_exists("assets/slider")){ mkdir("assets/slider", 0777, true); }
        $target_dir = "assets/slider/";
        $post_tmp_img = $_FILES["sliderimg"]["tmp_name"];
        $post_imag = $_FILES["sliderimg"]["name"];
        if($post_imag!=""){
            $ext=strtolower(pathinfo($post_imag,PATHINFO_EXTENSION));
            $sliderimg='s'.$_SESSION['iduser'].date('Y-m-d-H-i-s').".".$ext;
        	$sliderimg1=$target_dir.$sliderimg;
        }else{
            $sliderimg=$sliderimg1='';
        }
		
		if($status=='update'){
			if($sliderimg==''){
                $sliderimg1=$sliderimgold;
            }else{
                move_uploaded_file($post_tmp_img,"$target_dir"."$sliderimg");
                unlink("$sliderimgold");
            }
            $sql_query="update tblslider set sliderdata='$sliderdata',sliderimg='$sliderimg1',insertdatetime='$currentdatetime' where idslider='$idslider'";
            $res=mysqli_query($con,$sql_query);
            $msgg="Slider Data Update Successfully...!";
		}elseif($status=='delete'){
			$sql_query="delete from tblslider where idslider='$idslider'";
            $res=mysqli_query($con,$sql_query);
            unlink("$sliderimgold");
            $msgg="Slider Data Delete Successfully...!";
		}else{
    	    move_uploaded_file($post_tmp_img,"$target_dir"."$sliderimg");
			$sql_query="insert into tblslider(sliderdata,sliderimg,insertdatetime) values('$sliderdata','$sliderimg1','$currentdatetime')";
            $res=mysqli_query($con,$sql_query);
            $msgg="Slider Data Save Successfully...!";
		}
		if($res){
		    echo "<script> alert('$msgg'); </script>";
            echo "<script> window.location='slider.php' </script>";
		}
	}
?>
<div class="container-fluid px-4">
	<div class="text-center pt-3 pb-2 mb-3 ">
		<h1 class="h2">
		    SLIDER
		 </h1>
	</div>
	<div class="modal slidermodal fade" id="slidermodal" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Slider</h4>
                    <button type="button" class="btn-close Saveclosedata" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form autocomplete="off" method="post" action='' id="frmreset" enctype="multipart/form-data">
        					<div class="row">
        						<div class="row col-12 col-md-12 mb-2">
        							<div class="col-md-4 d-none d-md-block">
        								<label for="sliderdata">Slider Data <span class="text-danger">*</span></label>
        							</div>
        							<div class="col-12 col-md-8">
        								<input type="input" name="sliderdata" id="sliderdata" class="form-control" value="" placeholder="Slider Data">
        							</div>
        						</div>
        						<div class="row col-12 col-md-12 mb-2">
        							<div class="col-md-4 d-none d-md-block">
        								<label for="sliderimg">Slider Images <span class="text-danger">*</span></label> 
        							</div>
        							<div class="col-12 col-md-8">
        								<input type="file" name="sliderimg" id="sliderimg" class="form-control">
                                        <input type="hidden" id="sliderimgold" name="sliderimgold" class="form-control">
        							</div>
        						</div>
        					</div>
                            <div class="col-md-12 col-12">
                                <div class="form-group text-center">
                                    <input type="text" class="form-control d-none" id='status' name='status' value=''>
                                    <input type="text" class="form-control d-none" id='idslider' name='idslider' value=''>
                                    <input type="submit" class="btn btn-primary mastersave" id='save' name='save' value='Save'>
                                </div>
                            </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger pull-right Saveclosedata" data-bs-dismiss="modal">Close</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
	
	<div class="table-responsive studdtls">
		<table class="table table-bordered">
			<thead class="bg-primary text-white">
				<tr>
					<th>Update</th>
                    <?php /* ?><th>Delete</th><?php */ ?>
                    <th>Sr.No.</th>
                    <th>Slider Data</th>
                    <th>Image</th>
                    <th>Date Time</th>
				</tr>
			</thead>
			<tbody>
				<?php
                $query="select * from tblslider";
                $res = mysqli_query($con,$query);
                $i=1;
                while($row = mysqli_fetch_assoc($res)){ ?>
                <tr>
                    <td class="text-center">
                        <button type="button" class="btn btn-primary btn-sm" onclick="showmodal('<?php echo enrcryptdatafun($row['idslider']); ?>','update');">
                            <i class="fa fa-edit"></i>
                        </button>
                    </td>
                    <?php /* ?><td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm" onclick="showmodal('<?php echo enrcryptdatafun($row['idslider']); ?>','delete');">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td><?php */ ?>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $row['sliderdata']; ?></td>
                    <td><img src="<?php echo $row['sliderimg']; ?>" height=50 width=100></td>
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
    var sliderdata = $('#sliderdata').val().trim();
    if (sliderdata == '') {
        alertmessage("Please Enter sliderdata");
        $('#sliderdata').focus();
        return false;
    }else{
        return true;
    }
    
});

function showmodal(primaryid, status) {
    $("#frmreset")[0].reset();
    if (status == "delete") {
        if (window.confirm("Are you sure?")) { }else{
            return false;
        }
    }
    var pagename = 'slider';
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
            $("#idslider").val(str[0]);
            $("#sliderdata").val(str[1]);
            //$("#sliderimg").val(str[2]);
            $("#sliderimgold").val(str[2]);
            $("#sliderimgold").after("<img src='"+str[2]+"' height=50 width=50>");
            if (status == "delete") {
                $("#save").click();
            } else {
                $('#slidermodal').modal('show');
            }
        } else {
            $('#slidermodal').modal('hide');
        }
    });
}
</script>
