<?php require_once('header.php');
	if(!$_SESSION['studentiduser']){
		echo "<script>alert('Please Login first here.')</script>";
        echo "<script> window.location='login.php'; </script>";
    }else{
        $query="select b.idbuspass, b.passfare, b.paymenttype, b.upino, b.passverify, b.paymentverify, b.printcount, b.passfile, s.idstudent, s.rollno, s.full_name, s.mobileno, s.email, d.deptname, c.classname, r.routefrom, r.routeto 
		        from tblbuspass b
		        left join tblstudent s on b.studentid=s.idstudent
				left join tbldepartment d on d.iddepartment=s.deptname 
				left join tblclass c on c.idclass=s.classname 
				left join tblroute r on r.idroute=b.routeid 
				WHERE  b.studentid ='".$_SESSION['studentiduser']."' ORDER BY b.idbuspass DESC";
	    $result=mysqli_query($con,$query);
		$rcnt=mysqli_num_rows($result);
    }
    
?>
<style>
table th,table td{
    font-size:11px !important;
}
table th{
    white-space:nowrap !important;
}
</style>
  <main id="main" data-aos="fade-up">
    <section class="breadcrumbs">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center">
          <h2>Bus Pass History</h2>
          <ol>
            <li><a href="index.html">Home</a></li>
            <li>Bus Pass History</li>
          </ol>
        </div>
      </div>
    </section><!-- End Breadcrumbs -->
    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
      <div class="container-fluid" data-aos="fade-up">
        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="100">
			<div class="col-lg-12">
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
				$s=1;
        		if($rcnt>0){
        			while($row=mysqli_fetch_assoc($result)){ ?>
        			    <tr>
							<td>
								<?php  if($row['passverify']=='verified' && $row['paymentverify']=='verified'){ ?>
							    	<a href="admin/pdf/<?php echo $row['passfile'];  ?>" target="_blank" class="btn btn-primary btn-sm passprintview" data-field="@ver<?php echo $row['idbuspass']; ?>"><i class="bi bi-eye"></i></a>
							    <?php }else{ echo ucwords($row['paymentverify']); } ?>
							</td>
							<td><?php  echo ucwords($row['paymentverify']);  ?></td>
							<td><?php  echo ucwords($row['passverify']);   ?></td>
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
        		<?php 	}
        		}else{ ?>
			        <tr>
						<td colspan="12">No data..</td>
					</tr>
			   <?php } ?>
			   </tbody>
				 </table>
			</div>  
			</div>
        </div>
      </div>
    </section><!-- End Contact Section -->
  </main><!-- End #main -->
 <?php require_once('footer.php'); ?>
