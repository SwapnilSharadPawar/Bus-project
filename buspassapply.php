<?php require_once('header.php');
	if(!$_SESSION['studentiduser']){
		echo "<script>alert('Please Login first here.')</script>";
        echo "<script> window.location='login.php'; </script>";
    }else{
        $userid=trim($_SESSION['studentiduser']);
		$sqlprof="select s.idstudent,s.full_name,s.email,d.deptname,c.classname from tblstudent s left join tbldepartment d on d.iddepartment=s.deptname left join tblclass c on c.idclass=s.classname where s.idstudent='".$userid."' and s.verified='verified'";
		$respp=mysqli_query($con,$sqlprof);
		$row=mysqli_fetch_assoc($respp);
    }
    if(isset($_POST['Save'])){
        $studentid=$_SESSION['studentiduser'];
        $routeid=$_POST['route']; 
        $passtype=$_POST['passtype'];
        $passfromdate=$_POST['passfromdate'];
        $passfromdate=date("Y-m-d", strtotime("$passfromdate"));
        if($passtype=='monthly'){
           $passtodate=date("Y-m-d", strtotime("$passfromdate +30 days"));
        }elseif($passtype=='halfyearly'){
           $passtodate=date("Y-m-d", strtotime("$passfromdate +180 days"));
        }elseif($passtype=='anually'){
           $passtodate=date("Y-m-d", strtotime("$passfromdate +365 days"));
        }
        $passfare=$_POST['passfare'];
        $paymenttype=$_POST['paymenttype'];
        $upino=$_POST['upino'];
        $passverify='unverified';
        $paymentverify='unverified';
        $approvedat='';
        $insertdatetime = date('Y-m-d:H:i:s');
        
    	$sqlprof="SELECT idbuspass FROM tblbuspass WHERE studentid='".$studentid."' and passfromdate<='".$passfromdate."' and passtodate>='".$passfromdate."'";
    	$respp=mysqli_query($con,$sqlprof);
    	$rowcnt=mysqli_num_rows($respp);
	    if($rowcnt<=0){
            $query="INSERT INTO tblbuspass(studentid, routeid, passfromdate,passtodate,passtype,passfare, paymenttype, upino, passverify,paymentverify, approvedat, insertdatetime) VALUES ('".$studentid."', '".$routeid."', '".$passfromdate."', '".$passtodate."','".$passtype."', '".$passfare."', '".$paymenttype."', '".$upino."', '".$passverify."', '".$paymentverify."', '".$approvedat."', '".$insertdatetime."')";
    		$result =mysqli_query($con, $query);
    		if ($result) {
    			echo "<script>alert('Bus Pass Apply Successfully.')</script>";
    			echo "<script>window.location.href='buspassapply.php'</script>";
    		}else {
    			echo "<script>alert('Something went wrong. Please try again.');</script>";  
    			echo "<script>window.location.href='buspassapply.php'</script>";
    		}
	    }else{
	        echo "<script>alert('You Have Already Pass... Apply Pass After Previous One Is Expire')</script>";
			echo "<script>window.location.href='buspassapply.php'</script>";
	    }
    }
 	$userid1=$_SESSION['studentiduser'];
	$sqlprof="select s.*,u.username,u.password,u.facedata,d.deptname as departmentname, c.classname as classnames from tblstudent s join tbluser u on u.idaccount=s.idstudent left join tbldepartment d on d.iddepartment=s.deptname LEFT join tblclass c on c.idclass=s.classname where s.idstudent='".$userid1."' and u.roleid='3'";
	$respp=mysqli_query($con,$sqlprof);
	$row=mysqli_fetch_assoc($respp);
 ?>
  <main id="main" data-aos="fade-up">
    <section class="breadcrumbs">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center">
          <h2>Apply Bus Pass</h2>
          <ol>
            <li><a href="index.html">Home</a></li>
            <li>Apply Bus Pass</li>
          </ol>
        </div>
      </div>
    </section><!-- End Breadcrumbs -->
    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
      <div class="container" data-aos="fade-up">
        <div class="section-title">
          <h3>Apply<span> Bus Pass</span></h3>
        </div>
        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="100">
			<div class="col-lg-10">
				<form action="#" method="post" role="form" class="themefrm">
					<div class="row">
						<div class="col-12 col-md form-group">
						    <label class="text-primary small">Name</label>
							<input type="text" class="form-control" name="name" id="name" placeholder="Your Name" value="<?php echo $row['full_name']; ?>" readOnly>
						</div>
						<div class="col-12 col-md  form-group">
						    <label class="text-primary small">Email</label>
							<input type="email" class="form-control" name="email" id="email" placeholder="Your Email" value="<?php echo $row['email']; ?>" readOnly>
						</div>
					</div>
					<div class="row">
						<div class="col-12 col-md form-group">
						    <label class="text-primary small">Department Name</label>
							<input type="text" class="form-control" name="deptname" id="deptname" placeholder="Your Dept Name" value="<?php echo $row['departmentname']; ?>" readOnly>
						</div>
						<div class="col-12 col-md form-group">
						    <label class="text-primary small">Class Name</label>
							<input type="text" class="form-control" name="classname" id="classname" placeholder="Your Class" value="<?php echo $row['classnames']; ?>" readOnly>
						</div>
					</div>
					<div class="row">
					    <div class="col-12 col-md form-group">
						    <label class="text-primary small">Pass From Date</label>
							<input type="date" class="form-control" name="passfromdate" id="passfromdate" value="<?php echo date('Y-m-d') ?>">
						</div>
						<div class="col-12 col-md form-group">
						    <label class="text-primary small">Route</label>
							<?php   $sqldpm="select * from tblroute";
                        		    $resdpm=mysqli_query($con,$sqldpm);
					        ?>
						    <select class="form-control" id="route" name="route" required>
						        <option value="">Select Route</option>
						        <?php while($rowdp=mysqli_fetch_assoc($resdpm)){ ?>
							        <option value="<?php echo $rowdp['idroute']; ?>"><?php echo $rowdp['routefrom']." - ".$rowdp['routeto']; ?></option>
						        <?php } ?>
						    </select>
						</div>
					</div>
					<div class="row">
					    <div class="col-12 col-md form-group"> 
						    <label class="text-primary small">Pass Type</label>
						    <select class="form-control" id="passtype" name="passtype" required>
						        <option value="">Select Pass Type</option>
						        <option value="anually">Yearly</option> 
						        <option value="halfyearly">6 Months</option>
						    </select>
						</div>
						<div class="col-12 col-md form-group">
						    <label class="text-primary small">Pass Fare</label>
							<input type="text" class="form-control" name="passfare" id="passfare" placeholder="Your Pass Fare" readonly>
						</div>
					</div>
					<div class="row">
					    <div class="col-12 col-md form-group">
						    <label class="text-primary small">Payment Type</label>
						    <select class="form-control" id="paymenttype" name="paymenttype" required>
						        <option value="">Select Payment Type</option>
						        <option value="online">Online</option>
						        <option value="cash">Cash</option>
						    </select>
						</div>
						<div class="col-12 col-md form-group">
						    <label class="text-primary small">UPI NO</label>
							<input type="text" class="form-control" name="upino" id="upino" placeholder="Your UPI">
						</div>
					</div>
					<div class="text-center"><button type="submit" name="Save" id="Save">Apply</button></div>
				</form>
			</div>
        </div>
      </div>
    </section><!-- End Contact Section -->
  </main><!-- End #main -->
 <?php require_once('footer.php'); ?>
 <script>
$("#passtype").change(function(){
    var route = $("#route").val();
    var passtype = $("#passtype").val();
    if(passtype!='' && route!=''){
        var req = $.ajax({
            url: 'getdata.php',
            type: 'post',
            cache: false,
            data: { route: route,passtype: passtype,type : 'getroutefare'}
        });
        req.done(function(text) {
            var return_data = text.trim(); //console.log(return_data);
            if(return_data>'0'){
                $("#passfare").val(return_data);
            }else{
                alert('Something went wrong...!');
            }
        });    
    }else{
        if(passtype==''){ alert('Select Pass type'); $("#passtype").focus(); }
        if(route==''){ alert('Select Route'); $("#route").focus(); }
    }
});
</script>
