<?php  include_once('header.php');  ?>
<div class="container-fluid px-4">
	<div class="text-center pt-3 pb-2 mb-3 ">
		<h1 class="h2">BUS MANAGER VERIFICATION</h1>
	</div>
	<div class="card mb-4">
		<div class="card-header">
			<div class="col-12 mb-3 p-2 ">
			   <form method="post" action="" enctype="multipart/form-data">
					<div class="row">
						<div class="row col-12 col-md-6 mb-2">
							<div class="col-md-4 d-none d-md-block">
								<label for="busnumber">Bus Number</label>
							</div>
							<div class="col-12 col-md-8">
								<input type="input" name="busnumber" id="busnumber" class="form-control" value="<?php if(isset($_POST['busnumber'])){ echo $_POST['busnumber']; } ?>" placeholder="Enter Bus Number">
							</div>
						</div>
						<div class="row col-12 col-md-6 mb-2">
							<div class="col-md-4 d-none d-md-block">
								<label for="busmanagername">Bus Manager Name</label> 
							</div>
							<div class="col-12 col-md-8">
								<input type="input" name="busmanagername" id="busmanagername" class="form-control" value="<?php if(isset($_POST['busmanagername'])){ echo $_POST['busmanagername']; } ?>"  placeholder="Enter Bus Manager Name">
							</div>
						</div>
						
						<div class="row col-12 col-md-6 mb-2">
							<div class="col-md-4 d-none d-md-block">
								<label for="status">Status</label>
							</div>
							<div class="col-12 col-md-8">
								<select class="form-control" name="status" id="status">
									<option value="">Select</option>
									<option value="verified" <?php if(isset($_POST['status']) && $_POST['status']=='verified'){ echo 'selected'; } ?>>Verified</option>
									<option value="unverified" <?php if(isset($_POST['status']) && $_POST['status']=='unverified'){ echo 'selected'; } ?>>Unverified</option>
								</select>
							</div>
						</div>
						
						<div class="row col-12 mb-2">
							<div class="col-12 text-center">
								<input type="submit" id="search" name="search" value="SEARCH" class="btn btn-primary">
								<a href="studentverification.php" class="btn btn-info">Refresh</a>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
		<div class="card-body">		
			<div class="table-responsive studdtls">
				<table class="table table-bordered">
					<thead class="bg-primary text-white">
						<tr>
							<th>ACTION</th>
							<th>SR.NO.</th>
							<th>Bus No</th>
							<th>STUDENT NAME</th>
							<th>MOBILE NO</th>
							<th>EMAIL</th>
						</tr>
					</thead>
					<tbody>
						<?php 
						if(isset($_POST['search'])){    
							$busnumber=trim($_POST['busnumber']);
							$busmanagername=trim($_POST['busmanagername']);
							$status=trim($_POST['status']);
							$where=" u.roleid='2' ";
							if($busnumber != '') {
								if ($where != "") {
									$where = $where." AND s.busnumber = '".$busnumber."'";
								} else{
									$where = " s.busnumber ='".$busnumber."'";
								}
							}
							if($busmanagername != '') {
								if ($where != "") {
									$where = $where." AND s.full_name = '".$busmanagername."'";
								} else{
									$where = " s.full_name ='".$busmanagername."'";
								}
							}
							if($status != '' && $status=='verified') {
								if ($where != "") {
									$where = $where." AND u.verified = '".$status."'";
								} else{
									$where = " u.verified ='".$status."'";
								}
							}
							if($where != "") {
								$query="select s.idbusmanager, s.full_name, s.mobileno, s.email, s.busnumber, u.verified from tblbusmanager s 
								left join tbluser u on u.idaccount=s.idbusmanager 
								WHERE ".$where ." ORDER BY s.idbusmanager DESC";
							}else{
								$query="select s.idbusmanager, s.full_name, s.mobileno, s.email, s.busnumber, u.verified from tblbusmanager s 
								left join tbluser u on u.idaccount=s.idbusmanager  ORDER BY s.idbusmanager DESC";
							}
							//echo $query;
							$result=mysqli_query($con,$query);
							$rcnt=mysqli_num_rows($query);
							$s=1;
							
							while($row=mysqli_fetch_assoc($result)){
							?>
								<tr>
									<td>
									<?php if($row['verified']!='verified'){ ?>
										<a href="javascript:void(0)" class="btn btn-success btn-sm verify" data-field="@ver<?php echo $row['idbusmanager']; ?>"><i class="fa fa-check"></i></a>
									<?php }else{ echo strtoupper($row['verified']); } ?>
									</td>
									<td><?php echo $s++; ?></td>
									<td><?php echo $row['busnumber']; ?></td>
									<td><?php echo $row['full_name']; ?></td>
									<td><?php echo $row['mobileno']; ?></td>
									<td><?php echo $row['email']; ?></td>
								</tr>
						   <?php } ?>
					   <?php }elseif($rcnt<=0){ ?>
							<tr>
								<td colspan="8">Search Data..</td>
							</tr>
					   <?php } ?>
					</tbody>
				 </table>
			</div>  
		</div>
	</div>
</div>
<?php  include_once('footer.php');  ?>

<script type="text/javascript">
	$(document).ready(function(){
		$('.studdtls').on('click','.verify', function(e){ 
			var iduserdata = $(this).attr('data-field');
			var iduserdata1=iduserdata.split("@ver");
			var iduser=iduserdata1[1];
			e.preventDefault();
			$thisv=$(this);
			if (window.confirm("Are you sure?")) { 
				var req = $.ajax({
						url : 'verifydata.php',
						type : 'post',
						cache : false,
						data : { iduser : iduser,type : 'busmanagerverify'}
					});
				req.done(function(text) {
					var return_data=text.trim(); //console.log(return_data);
					if(return_data=='verified'){
						$thisv.parent('td').html(return_data.toUpperCase());
					}else{
						alert('Not Verified');
					}
				});
			}
		});
	});
</script>


