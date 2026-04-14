<?php  include_once('header.php');  ?>
<div class="container-fluid px-4">
	<div class="text-center pt-3 pb-2 mb-3 ">
		<h1 class="h2">PASS VERIFICATION</h1>
	</div>
	<div class="card mb-4">
		<div class="card-header">
			<div class="col-12 mb-3 p-2 ">
			   <form method="post" action="" enctype="multipart/form-data">
					<div class="row">
						<div class="row col-12 col-md-6 mb-2">
							<div class="col-md-4 d-none d-md-block">
								<label for="rollno">Roll No.</label>
							</div>
							<div class="col-12 col-md-8">
								<input type="input" name="rollno" id="rollno" class="form-control" value="<?php if(isset($_POST['rollno'])){ echo $_POST['rollno']; } ?>" placeholder="Enter Roll No">
							</div>
						</div>
						<div class="row col-12 col-md-6 mb-2">
							<div class="col-md-4 d-none d-md-block">
								<label for="studentname">Student Name</label> 
							</div>
							<div class="col-12 col-md-8">
								<input type="input" name="studentname" id="studentname" class="form-control" value="<?php if(isset($_POST['studentname'])){ echo $_POST['studentname']; } ?>"  placeholder="Enter Student Name">
							</div>
						</div>
						<div class="row col-12 col-md-6 mb-2">
							<div class="col-md-4 d-none d-md-block">
								<label for="deptname">Dept. Name</label>
							</div>
							<div class="col-12 col-md-8">
							     <?php   $sqldpm="select * from tbldepartment";
                                		 $resdpm=mysqli_query($con,$sqldpm);
							        ?>
								    <select class="form-control" id="deptname" name="deptname">
								        <option value="">Select Department</option>
								        <?php while($rowdp=mysqli_fetch_assoc($resdpm)){ ?>
    								        <option value="<?php echo $rowdp['iddepartment']; ?>" <?php if(isset($_POST['deptname']) && $rowdp['iddepartment']==$_POST['deptname']){ echo "selected"; } ?>><?php echo $rowdp['deptname']; ?></option>
								        <?php } ?>
								    </select>
							</div>
						</div>
						<div class="row col-12 col-md-6 mb-2">
							<div class="col-md-4 d-none d-md-block">
								<label for="classname">Class Name</label>
							</div>
							<div class="col-12 col-md-8">
							    <?php   $sqlcs="select * from tblclass";
                                		$rescs=mysqli_query($con,$sqlcs);
							        ?>
								    <select class="form-control" id="classname" name="classname">
								        <option value="">Select Class</option>
								        <?php while($rowcs=mysqli_fetch_assoc($rescs)){ ?>
    								        <option value="<?php echo $rowcs['idclass']; ?>" <?php if(isset($_POST['classname']) && $rowcs['idclass']==$_POST['classname']){ echo "selected"; } ?>><?php echo $rowcs['classname']; ?></option>
								        <?php } ?>
								    </select>
							</div>
						</div>
						<div class="row col-12 col-md-6 mb-2">
							<div class="col-md-4 d-none d-md-block">
								<label for="classname">Status</label>
							</div>
							<div class="col-12 col-md-8">
								<select class="form-control" name="passverify" id="passverify">
									<option value="">Select</option>
									<option value="verified" <?php if(isset($_POST['passverify']) && $_POST['passverify']=='verified'){ echo 'selected'; } ?>>Verified</option>
									<option value="unverified" <?php if(isset($_POST['passverify']) && $_POST['passverify']=='unverified'){ echo 'selected'; } ?>>Unverified</option>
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
							<th>PASS</th>
							<th>PAYMENT VERIFY</th>
							<th>PASS VERIFY</th>
							<th>SR.NO.</th>
							<th>ROLL NO</th>
							<th>STUDENT NAME</th>
							<th>ROUTE FROM</th>
							<th>ROUTE TO</th>
							<th>FARE</th>
							<th>PAYMENT TYPE</th>
							<th>UPI NO</th>
							<th>MOBILE NO</th>
							<th>DEPT. NAME</th>
							<th>CLASS NAME</th>
						</tr>
					</thead>
					<tbody>
						<?php 
						if(isset($_POST['search'])){    
							$rollno=trim($_POST['rollno']);
							$studentname=trim($_POST['studentname']);
							$deptname=trim($_POST['deptname']);
							$classname=trim($_POST['classname']);
							$passverify=trim($_POST['passverify']);
							$where="";
							if($rollno != '') {
								if ($where != "") {
									$where = $where." AND s.rollno = '".$rollno."'";
								} else{
									$where = " s.rollno ='".$rollno."'";
								}
							}
							if($studentname != '') {
								if ($where != "") {
									$where = $where." AND s.full_name = '".$studentname."'";
								} else{
									$where = " s.full_name ='".$studentname."'";
								}
							}
							if($deptname != '') {
								if ($where != "") {
									$where = $where." AND s.deptname = '".$deptname."'";
								} else{
									$where = " s.deptname ='".$deptname."'";
								}
							}
							if($classname != '') {
								if ($where != "") {
									$where = $where." AND s.classname = '".$classname."'"; 
								} else{
									$where = " s.classname ='".$classname."'";
								}
							}
							if($passverify != '' && $passverify=='verified') {
								if ($where != "") {
									$where = $where." AND b.passverify = '".$passverify."'";
								} else{
									$where = " b.passverify ='".$passverify."'";
								}
							}
							if($where != "") {
								$query="select b.idbuspass, b.passfare, b.paymenttype, b.upino, b.passverify, b.paymentverify, b.printcount, b.passfile, s.idstudent, s.rollno, s.full_name, s.mobileno, s.email, d.deptname, c.classname, r.routefrom, r.routeto 
						        from tblbuspass b
						        left join tblstudent s on b.studentid=s.idstudent
								left join tbldepartment d on d.iddepartment=s.deptname 
								left join tblclass c on c.idclass=s.classname 
								left join tblroute r on r.idroute=b.routeid 
								WHERE ".$where ." ORDER BY b.idbuspass DESC";
							}else{
							    $query="select b.idbuspass, b.passfare, b.paymenttype, b.upino, b.passverify, b.paymentverify, b.printcount, b.passfile, s.idstudent, s.rollno, s.full_name, s.mobileno, d.deptname, c.classname, r.routefrom, r.routeto 
						        from tblbuspass b
						        left join tblstudent s on b.studentid=s.idstudent
								left join tbldepartment d on d.iddepartment=s.deptname 
								left join tblclass c on c.idclass=s.classname 
								left join tblroute r on r.idroute=b.routeid 
								ORDER BY b.idbuspass DESC";
							}
						}
						    //echo $query;
							$result=mysqli_query($con,$query);
							$rcnt=mysqli_num_rows($result);
							$s=1;
							if($rcnt>0){
    							while($row=mysqli_fetch_assoc($result)){
    							?>
    								<tr>
    									<td>
											<?php  if($row['passverify']=='verified' && $row['paymentverify']=='verified'){ ?>
    									    	<a href="javascript:void(0)" class="btn btn-success btn-sm passprint" data-field="@ver<?php echo $row['idbuspass']; ?>"><i class="fa fa-print"></i> <?php echo $row['printcount']; ?></a>
    									    	<a href="pdf/<?php echo $row['passfile'];  ?>" target="_blank" class="btn btn-primary btn-sm passprintview" data-field="@ver<?php echo $row['idbuspass']; ?>"><i class="fa fa-eye"></i></a>
    									    <?php }else{ echo ucwords($row['paymentverify']); } ?>
    									</td>
										<td>
    									    <?php if($row['paymentverify']!='verified'){ ?>
    									    	<a href="javascript:void(0)" class="btn btn-success btn-sm paymentverify" data-field="@ver<?php echo $row['idbuspass']; ?>">VERIFY</a>
    									    <?php }else{ echo ucwords($row['paymentverify']); } ?>
    									</td>
    									<td>
    									<?php  if($row['passverify']!='verified' && $row['paymentverify']=='verified'){ ?>
        										<a href="javascript:void(0)" class="btn btn-success btn-sm passverify" data-field="@ver<?php echo $row['idbuspass']; ?>">VERIFY</a>
    									<?php }else{ echo ucwords($row['passverify']); }  ?>
    									</td>
    									<td><?php echo $s++; ?></td>
    									<td><?php echo $row['rollno']; ?></td>
    									<td><?php echo $row['full_name']; ?></td>
    									<td><?php echo $row['routefrom']; ?></td>
    									<td><?php echo $row['routeto']; ?></td>
    									<td><?php echo $row['passfare']; ?></td>
    									<td><?php echo $row['paymenttype']; ?></td>
    									<td><?php echo $row['upino']; ?></td>
    									<td><?php echo $row['mobileno']; ?></td>
    									<td><?php echo $row['deptname']; ?></td>
    									<td><?php echo $row['classname']; ?></td>
    								</tr>
    						   <?php } ?>
						   <?php }else{ ?>
						        <tr>
        							<td colspan="12">Search Data..</td>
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
		$('.studdtls').on('click','.passverify', function(e){ 
			var idbuspassdata = $(this).attr('data-field');
			var idbuspassdata1=idbuspassdata.split("@ver");
			var idbuspass=idbuspassdata1[1];
			e.preventDefault();
			$thisv=$(this);
			if (window.confirm("Are you sure?")) { 
				var req = $.ajax({
						url : 'verifydata.php',
						type : 'post',
						cache : false,
						data : { idbuspass : idbuspass,type : 'passverify'}
					});
				req.done(function(text) {
					var return_data=text.trim(); //console.log(return_data);
					if(return_data=='Verified'){
						$thisv.parent('td').html(return_data);
					}else{
						alert('Not Verified');
					}
				});
			}
		});
		
		$('.studdtls').on('click','.paymentverify', function(e){ 
			var idbuspassdata = $(this).attr('data-field');
			var idbuspassdata1=idbuspassdata.split("@ver");
			var idbuspass=idbuspassdata1[1];
			e.preventDefault();
			$thisv=$(this);
			if (window.confirm("Are you sure?")) { 
				var req = $.ajax({
						url : 'verifydata.php',
						type : 'post',
						cache : false,
						data : { idbuspass : idbuspass,type : 'paymentverify'}
					});
				req.done(function(text) {
					var return_data=text.trim(); //console.log(return_data);
					if(return_data=='Verified'){
						//$thisv.parent('td').html(return_data);
						//window.location='passverfication.php'; 
						$("#search").click();
					}else{
						alert('Not Verified');
					}
				});
			}
		});
		
		$('.studdtls').on('click','.passprint', function(e){ 
			var idbuspassdata = $(this).attr('data-field');
			var idbuspassdata1=idbuspassdata.split("@ver");
			var idbuspass=idbuspassdata1[1];
			e.preventDefault();
			$thisv=$(this);
			if (window.confirm("Are you sure?")) { 
				var req = $.ajax({
						url : 'passprint.php',
						type : 'post',
						cache : false,
						data : { idbuspass : idbuspass}
					});
				req.done(function(text) {
					var return_data=text.trim(); 
					console.log(return_data);
					if(return_data=='Success'){
						//$thisv.parent('td').html(return_data);
						//window.location='passverfication.php'; 
						$("#search").click();
					}else{
						alert('Something Went Wrong');
					}
				});
			}
		});
	});
</script>
