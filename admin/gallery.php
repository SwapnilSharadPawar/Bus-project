<?php 
    include_once('header.php');  
    if(isset($_POST['save'])){
        $idgallery=decryptdatafun($_POST['idgallery']); 
		$status = trim($_POST['status']);
        $gallerytype=trim($_POST['gallerytype']);
        $galleryfileold=trim($_POST['galleryfileold']);
        $currentdatetime=date('Y-m-d h:i:s');
		
        if(!file_exists("assets/gallery")){ mkdir("assets/gallery", 0777, true); }
        $target_dir = "assets/gallery/";
        $post_tmp_img = $_FILES["galleryfile"]["tmp_name"];
        $post_imag = $_FILES["galleryfile"]["name"];
        if($post_imag!=""){
            $ext=strtolower(pathinfo($post_imag,PATHINFO_EXTENSION));
            $galleryfile='g'.$_SESSION['iduser'].date('Y-m-d-H-i-s').".".$ext;
        	$galleryfile1=$target_dir.$galleryfile;
        }else{
            $galleryfile=$galleryfile1='';
        }
		
		if($status=='update'){
			if($galleryfile==''){
                $galleryfile1=$galleryfileold;
            }else{
                move_uploaded_file($post_tmp_img,"$target_dir"."$galleryfile");
                unlink("$galleryfileold");
            }
            $sql_query="update tblgallery set gallerytype='$gallerytype',galleryfile='$galleryfile1',insertdatetime='$currentdatetime' where idgallery='$idgallery'";
            $res=mysqli_query($con,$sql_query);
            $msgg="Gallery Data Update Successfully...!";
		}elseif($status=='delete'){
			$sql_query="delete from tblgallery where idgallery='$idgallery'";
            $res=mysqli_query($con,$sql_query);
            unlink("$galleryfileold");
            $msgg="Gallery Data Delete Successfully...!";
		}else{
    	    move_uploaded_file($post_tmp_img,"$target_dir"."$galleryfile");
			$sql_query="insert into tblgallery(gallerytype,galleryfile,insertdatetime) values('$gallerytype','$galleryfile1','$currentdatetime')";
            $res=mysqli_query($con,$sql_query);
            $msgg="Gallery Data Save Successfully...!";
		}
		if($res){
		    echo "<script> alert('$msgg'); </script>";
            echo "<script> window.location='gallery.php' </script>";
		}
	}
?>
<div class="container-fluid px-4">
	<div class="text-center pt-3 pb-2 mb-3 ">
		<h1 class="h2">
            <button type="button" class="btn btn-success float-start" data-bs-toggle="modal" data-bs-target="#gallerymodal" onclick='$("#frmreset")[0].reset();$("#save").val("Save")'><i class="fa fa-plus"></i> </button>
		    GALLERY
		 </h1>
	</div>
	<div class="modal gallerymodal fade" id="gallerymodal" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Gallery</h4>
                    <button type="button" class="btn-close Saveclosedata" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form autocomplete="off" method="post" action='' id="frmreset" enctype="multipart/form-data">
        					<div class="row">
        						<div class="row col-12 col-md-12 mb-2">
        							<div class="col-md-4 d-none d-md-block">
        								<label for="gallerytype">Gallery Data <span class="text-danger">*</span></label>
        							</div>
        							<div class="col-12 col-md-8">
        								<input type="input" name="gallerytype" id="gallerytype" class="form-control" value="" placeholder="Slider Data">
        							</div>
        						</div>
        						<div class="row col-12 col-md-12 mb-2">
        							<div class="col-md-4 d-none d-md-block">
        								<label for="galleryfile">Gallery Images <span class="text-danger">*</span></label> 
        							</div>
        							<div class="col-12 col-md-8">
        								<input type="file" name="galleryfile" id="galleryfile" class="form-control">
                                        <input type="hidden" id="galleryfileold" name="galleryfileold" class="form-control">
        							</div>
        						</div>
        					</div>
                            <div class="col-md-12 col-12">
                                <div class="form-group text-center">
                                    <input type="text" class="form-control d-none" id='status' name='status' value=''>
                                    <input type="text" class="form-control d-none" id='idgallery' name='idgallery' value=''>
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
			<thead class="bg-primary text-white text-center">
				<tr>
					<th>Action</th>
                    <th>Sr.No.</th>
                    <th>Type</th>
                    <th>Image</th>
                    <th>Date Time</th>
				</tr>
			</thead>
			<tbody>
				<?php
                $query="select * from tblgallery";
                $res = mysqli_query($con,$query);
                $i=1;
                while($row = mysqli_fetch_assoc($res)){ ?>
                <tr>
                    <td class="text-center">
                        <button type="button" class="btn btn-primary btn-sm" onclick="showmodal('<?php echo enrcryptdatafun($row['idgallery']); ?>','update');">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" onclick="showmodal('<?php echo enrcryptdatafun($row['idgallery']); ?>','delete');">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $row['gallerytype']; ?></td>
                    <td><img src="<?php echo $row['galleryfile']; ?>" height=50 width=100></td>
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
    var gallerytype = $('#gallerytype').val().trim();
    if (gallerytype == '') {
        alertmessage("Please Enter gallerytype");
        $('#gallerytype').focus();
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
    var pagename = 'gallery';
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
            $("#idgallery").val(str[0]);
            $("#gallerytype").val(str[1]);
            //$("#galleryfile").val(str[2]);
            $("#galleryfileold").val(str[2]);
            $("#galleryfileold").after("<img src='"+str[2]+"' height=50 width=50>");
            if (status == "delete") {
                $("#save").click();
            } else {
                $('#gallerymodal').modal('show');
            }
        } else {
            $('#gallerymodal').modal('hide');
        }
    });
}
</script>
