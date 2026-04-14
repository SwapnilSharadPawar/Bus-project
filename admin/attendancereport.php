<?php  include_once('header.php');  ?>
<div class="container-fluid px-4">
	<div class="text-center pt-3 pb-2 mb-3 ">
		<h1 class="h2"> ATTENDANCE REPORT</h1>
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
								<input type="input" name="rollno" id="rollno" class="form-control" value="<?php if(isset($_POST['rollno'])){ echo $_POST['rollno']; } ?>" placeholder="Enter Roll No" required>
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
						<div class="row col-12 mb-2">
							<div class="col-12 text-center">
								<input type="submit" id="search" name="search" value="SEARCH" class="btn btn-primary">
								<a href="attendancereport.php" class="btn btn-info">Refresh</a>
								<a href="javascript:void(0)" id="attendancemail" class="btn btn-warning">Mail</a>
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
						    <th>SR.NO.</th>
						    <th>DEPT. NAME</th>
							<th>CLASS NAME</th>
							<th>ROLL NO</th>
							<th>STUDENT NAME</th>
							<th>IN-TIME</th>
							<th>IN-LOCATION</th>
							<th>OUT-TIME</th>
							<th>OUT-LOCATION</th>
						</tr>
					</thead>
					<tbody>
						<?php 
						if(isset($_POST['search'])){    
							$rollno=trim($_POST['rollno']);
							$studentname=trim($_POST['studentname']);
							$deptname=trim($_POST['deptname']);
							$classname=trim($_POST['classname']);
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
							if($where != "") {
								$query="SELECT a.*,s.full_name,s.rollno,s.email,s.parentsemail,d.deptname, c.classname FROM tblattendance a 
								left join tblbuspass b on b.idbuspass=a.idbuspass 
								LEFT JOIN tblstudent s on s.idstudent=b.studentid
								left join tbldepartment d on d.iddepartment=s.deptname 
								left join tblclass c on c.idclass=s.classname
								WHERE ".$where ." ORDER BY a.idattendance DESC";
							}else{
							    $query="SELECT a.*,s.full_name,s.rollno,s.email,s.parentsemail,d.deptname, c.classname FROM tblattendance a 
							    left join tblbuspass b on b.idbuspass=a.idbuspass 
							    LEFT JOIN tblstudent s on a.idstudent=b.studentid
							    left join tbldepartment d on d.iddepartment=s.deptname 
								left join tblclass c on c.idclass=s.classname";
							}
						}
						   // echo $query;
							$result=mysqli_query($con,$query);
							$rcnt=mysqli_num_rows($result);
							$s=1;
							if($rcnt>0){
    							while($row=mysqli_fetch_assoc($result)){
    							?>
    								<tr>
    									<td><?php echo $s++; ?></td>
    									<td><?php echo $row['deptname']; ?></td>
    									<td><?php echo $row['classname']; ?></td>
    									<td><?php echo $row['rollno']; ?></td>
    									<td><?php echo $row['full_name']; ?></td>
    									<td><?php echo $row['in_time']; ?></td>
     									<td><a href="https://maps.google.com/?q=<?php echo $row['in_location']; ?>"><i class="fa fa-map-marker-alt"></i>&nbsp;<?php echo $row['in_location']; ?></a></td>
    									<td><?php echo $row['out_time']; ?></td>
    									<td><a href="https://maps.google.com/?q=<?php echo $row['out_location']; ?>"><i class="fa fa-map-marker-alt"></i>&nbsp;<?php echo $row['out_location']; ?></a></td>
    								</tr>
    						   <?php } ?>
						   <?php }else{ ?>
						        <tr>
        							<td colspan="7">Search Data..</td>
        						</tr>
						   <?php } ?>
					</tbody>
				</table>
			</div>
		</div>

	</div>
</div>
<?php  include_once('footer.php');  ?>
<script>
    $(document).ready(function(){
		$('form').on('click','#attendancemail', function(e){ 
			var rollno = $("#rollno").val();
			var studentname = $("#studentname").val(); 
			var deptname = $("#deptname").val();
			var classname = $("#classname").val();
			e.preventDefault();
			if (window.confirm("Are you sure?")) { 
				var req = $.ajax({
						url : 'attendancemail.php',
						type : 'post',
						cache : false,
						data : { rollno : rollno, studentname : studentname, deptname : deptname, classname : classname}
					});
				req.done(function(text) {
					var return_data=text.trim(); console.log(return_data);
					
				});
			}
		});
	});
		
    
</script>
