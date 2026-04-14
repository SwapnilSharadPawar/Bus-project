<?php include_once('header.php');
	$page=basename($_SERVER['PHP_SELF']);
	if(isset($_POST['Save'])){
		$full_name = $_POST['full_name'];
		$mobileno = $_POST['mobileno'];
		$email = $_POST['email'];
		$parentsemail = $_POST['parentsemail'];
		$rollno = $_POST['rollno'];
		$facedata = $_POST['facedata']; 
		$deptname = $_POST['deptname'];
		$classname = $_POST['classname'];
		$username = enrcryptdatafun(trim($_POST['username']));
		
		$profilephoto_old = trim($_POST['profilephoto_old']);
	    if(!file_exists("admin/assets/studprofile")){ mkdir("admin/assets/studprofile", 0777, true); }
		$checkimage = $_FILES["profilephoto"]["name"];
		$target_file = basename($checkimage);
		$post_tmp_img = $_FILES["profilephoto"]["tmp_name"];
		$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
		if($checkimage !=''){
			unlink ($profilephoto_old);
			$profilephoto="assets/studprofile/".rand(1,1000).rand(1,1000).date("Y-m-d-H-i-s").".".$imageFileType;
			move_uploaded_file($post_tmp_img,"admin/".$profilephoto);
		}else{
			$profilephoto=$profilephoto_old;
		}
		
		if($facedata!=''){
			$que=" or facedata = '".$facedata."'";
		}else{
		    $que = "";
		}
		if(basename($_SERVER['PHP_SELF'])=='editprofile.php'){
			$iduseraa=trim($_GET['userid']);
			$iduseraa1=decryptdatafun($iduseraa);
			$sql = "SELECT iduser FROM tbluser  WHERE (email='".$email."' OR username='".$username."' $que) and (idaccount != '".$iduseraa1."') and roleid='3'";
		}else{
			$sql = "SELECT iduser FROM tbluser  WHERE (email='".$email."' OR username='".$username."' $que)";
		}
    	$res = mysqli_query($con, $sql);
    	$count = mysqli_num_rows($res);
    	if ($count > 0) {
			echo "<script>alert('User Data Already register');</script>";
    	}else{
    	    $insertdatetime = date('Y-m-d:H:i:s');
    		$OTP = rand(100000,999999);	
      		if(basename($_SERVER['PHP_SELF'])=='editprofile.php'){
    			$iduser=trim($_GET['userid']);
    			$iduser1=decryptdatafun($iduser);
    			$query="UPDATE tblstudent SET full_name='".$full_name."', mobileno='".$mobileno."', email='".$email."', parentsemail='".$parentsemail."', deptname='".$deptname."', classname='".$classname."', rollno='".$rollno."', profilephoto='".$profilephoto."', updatedatetime='".$insertdatetime."' WHERE idstudent='".$iduser1."'";
    			$result =mysqli_query($con, $query);
				
    			mysqli_query($con, "UPDATE tbluser SET email='".$email."', updatedatetime='".$insertdatetime."' WHERE idaccount='".$iduser1."'");
    		}else{
    		    $password = enrcryptdatafun(trim($_POST['password']));
    			$query="INSERT INTO tblstudent(full_name, mobileno, email, parentsemail, deptname,classname, rollno, profilephoto, insertdatetime, updatedatetime) VALUES ('".$full_name."', '".$mobileno."', '".$email."', '".$parentsemail."', '".$deptname."', '".$classname."', '".$rollno."', '".$profilephoto."','".$insertdatetime."','".$insertdatetime."')";
    			$result =mysqli_query($con, $query);
    			$iduser=mysqli_insert_id($con);
    			
				mysqli_query($con, "INSERT INTO tbluser(roleid, idaccount, username, password, OTP, facedata, email, verified, insertdatetime, updatedatetime) VALUES ('3', '".$iduser."', '".$username."', '".$password."', '".$OTP."', '".$facedata."', '".$email."', '', '".$insertdatetime."', '".$insertdatetime."')");
				
				$rowsss=mysqli_fetch_assoc(mysqli_query($con,"select email from tbluser where roleid='1'"));
				$personEmail= $rowsss['email'];
    			$mailsubject="Verify Student Account";
    			$mailbody=" Here Verification for Bus Pass Face Recognition System Account, Student Name - ".$full_name." from Department ".$deptname.". Please kindly check details and responce it. ";
    			sendmail($personEmail,$mailsubject,$mailbody); 
    		}
    	
		if ($result) {
		     if($page=="editprofile.php"){ $ver="Update"; }else{ $ver="Signup";  } 
			echo "<script>alert('$ver successfully.')</script>";
			echo "<script>window.location.href='index.php'</script>";
		}else {
			echo "<script>alert('Something went wrong. Please try again.');</script>";  
			echo "<script>window.location.href='registration.php'</script>";
		} 
		}
		
  	}
	
	if($page=='editprofile.php'){
		$userid=trim($_GET['userid']);
		$userid1=decryptdatafun(trim($_GET['userid']));
		$sqlprof="select s.*,u.username,u.password,u.facedata from tblstudent s join tbluser u on u.idaccount=s.idstudent where s.idstudent='".$userid1."' and u.roleid='3'";
		$respp=mysqli_query($con,$sqlprof);
		$row=mysqli_fetch_assoc($respp);
	}
	if(!$_SESSION['studentiduser'] && $page=="editprofile.php"){
     echo "<script> window.location='index.php'; </script>";
    }
	?>
  <main id="main" data-aos="fade-up">
<section id="about" class="about mb-5">
    <div class="container">
        <div class="section-content" style="margin:auto;">
            <h2 class="text-uppercase mt-0 text-center"> 
			<?php if($page=="editprofile.php"){ ?>
				Edit <span class="text-danger"> Profile</span>
			<?php }else{ ?>
				Student <span class="text-danger"> Register</span>
			<?php } ?>
			</h2>
            <div class="row">
                <div class="col-md-12 col-sm-12 bg-white shadow mx-auto py-5 p-md-4 ">
					 <form id="formid" name="formid" method="post" action="" enctype="multipart/form-data" class="themefrm">
						<div class="row">
							<div class="col-md-4 col-lg-4">
								<div class="form-group">
								    <label class="text-primary small">Full Name</label>
									<input type="text" class="form-control" id="full_name" name="full_name"  placeholder="Enter Full Name..."  value="<?php echo $row['full_name']; ?>" required>
									<input type="hidden" class="form-control" id="userid" name="userid" value="<?php echo trim($_GET['userid']); ?>" >
								</div>
							</div>
							<div class="col-md-4 col-lg-4">
								<div class="form-group"><label class="text-primary small">Mobile Number</label>
									<input type="tel" class="form-control" id="mobileno" name="mobileno" value="<?php echo $row['mobileno']; ?>"  placeholder="Enter Mobile Number..." maxlength="10">
								</div>
							</div>
							<div class="col-md-4 col-lg-4">
								<div class="form-group"><label class="text-primary small">Email Id</label>
									<input type="email" class="form-control" id="email" name="email"  placeholder="Enter Email Id..."  value="<?php echo $row['email']; ?>" >
								</div>
							</div>
							<div class="col-md-4 col-lg-4">
								<div class="form-group"><label class="text-primary small">Parents Email Id</label>
									<input type="email" class="form-control" id="parentsemail" name="parentsemail"  placeholder="Enter Parents Email Id..."  value="<?php echo $row['parentsemail']; ?>" >
								</div>
							</div>
							<div class="col-md-4 col-lg-4 ">
								<div class="form-group"><label class="text-primary small">Department</label>
								    <?php   $sqldpm="select * from tbldepartment";
                                		    $resdpm=mysqli_query($con,$sqldpm);
							        ?>
								    <select class="form-control" id="deptname" name="deptname" required>
								        <option value="">Select Department</option>
								        <?php while($rowdp=mysqli_fetch_assoc($resdpm)){ ?>
    								        <option value="<?php echo $rowdp['iddepartment']; ?>" <?php if($rowdp['iddepartment']==$row['deptname']){ echo "selected"; } ?>><?php echo $rowdp['deptname']; ?></option>
								        <?php } ?>
								    </select>
								</div>
							</div>
							<div class="col-md-4 col-lg-4">
								<div class="form-group"><label class="text-primary small">Class Name</label>
								    <?php   $sqlcs="select * from tblclass";
                                		    $rescs=mysqli_query($con,$sqlcs);
							        ?>
								    <select class="form-control" id="classname" name="classname" required>
								        <option value="">Select Class</option>
								        <?php while($rowcs=mysqli_fetch_assoc($rescs)){ ?>
    								        <option value="<?php echo $rowcs['idclass']; ?>" <?php if($rowcs['idclass']==$row['classname']){ echo "selected"; } ?>><?php echo $rowcs['classname']; ?></option>
								        <?php } ?>
								    </select>
								</div>
							</div>
							<div class="col-md-4 col-lg-4 ">
								<div class="form-group"><label class="text-primary small">Roll ID</label>
									<input type="tel" class="form-control" id="rollno" name="rollno" value="<?php echo $row['rollno']; ?>"  placeholder="Enter Roll ID..." required onchange="checkvoterid();">
									<small class="rollnoerr"></small>
								</div>
							</div>
							
							<div class="col-md-4 col-lg-4 ">
								<?php if($page=='editprofile.php'){ ?>
									<div class="form-group d-flex"><label class="text-primary small">Profile Photo</label>
										<div class="col-10">
											<input type="file" class="form-control" id="profilephoto" name="profilephoto" >
											<input type="hidden" class="form-control" id="profilephoto_old" name="profilephoto_old" value="<?php echo $row['profilephoto']; ?>">
										</div>
										<div class="col-2">
											<img src="<?php echo $row['profilephoto']; ?>" height="50px"> 
										</div>
									</div>
								<?php }else{ ?>
									<div class="form-group"><label class="text-primary small">Profile Photo</label>
										<input type="file" class="form-control" id="profilephoto" name="profilephoto" >
										<input type="hidden" class="form-control" id="profilephoto_old" name="profilephoto_old" value="<?php echo $row['profilephoto']; ?>">
									</div>
								<?php } ?>
							</div>
						</div>
						<div class="row">
							<div class="col-md-4 col-lg-4">
								<div class="form-group"><label class="text-primary small">User Name</label>
									<input type="text" class="form-control" id="username" name="username" placeholder="Enter User Name..."  value="<?php echo decryptdatafun($row['username']); ?>" required onchange="checkusername();" <?php if($page=='editprofile.php'){ echo 'readOnly'; }  ?>>
									<small class="usernameerr" >You Can Use Letters & Numbers</small>
								</div>
							</div>
							<?php if($page=='registration.php'){  ?>
							<div class="col-md-4 col-lg-4">
								<div class="form-group"><label class="text-primary small">Password</label>
									<input type="password" class="form-control" id="password" name="password" placeholder="Enter Password..."  value="<?php echo decryptdatafun($row['password']); ?>" required>
								</div>
							</div>
							<?php }  ?>
							<div class="col-md-4 col-lg-4 ">
								<div class="form-group"><label class="text-primary small">Enroll a new user</label>
									<button onclick="enrollNewUser()" type="button" class="btn btn-info form-control" title="Enroll a new user on this application"> FACE Registration</button>
									<input type="hidden" readonly class="form-control" id="facedata" name="facedata" value="<?php echo $row['facedata']; ?>" required>
								    <div id="faceio-modal"></div>
								</div>
							</div>
							<div class="col-12 text-center d-block">
								<button type="submit" id="Save" name="Save" class="btn btn-success mb-2"  onclick="return checkusername();">
								    <?php if($page=="editprofile.php"){ ?>Update<?php }else{ ?>Signup<?php } ?>
								</button><br>
							    <?php if(!$_SESSION['studentiduser']){  ?>
					            	Already a Account? <a href="login.php">Login</a><br>
									<a href="registrationbm.php" class="btn btn-link">Bus Manager Register</a><br>
    							<?php }elseif($page=="editprofile.php"){ ?>
									<a href="verifyacc.php" class="btn btn-link text-secondary">Change Password</a>
    							<?php } ?>
							</div>
							
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>
</main>
<?php include_once('footer.php'); ?>
<script src="https://cdn.faceio.net/fio.js"></script>
<script type="text/javascript">
	// Initialize the library first with your application Public ID.
	// Grab your public ID from the Application Manager on the FACEIO console at: https://console.faceio.net/
	const faceio = new faceIO("fioab282"); // Replace with your application Public ID
	function enrollNewUser() {
		// Start the facial enrollment process
		faceio.enroll({
			"locale": "auto", // Default user locale
			"userConsent": false, // Set to true if you have already collected user consent
			"payload": {
				/* The payload we want to associate with this particular user
					* which is forwarded back to us on each of his future authentication...
					*/
				"whoami": 567890, // Example of dummy ID linked to this particular user
				"email": "bhekeswa@gmail.com"
			}
		}).then(userInfo => {
			// User Successfully Enrolled!
			alert(
				`User Successfully Enrolled! Details:
		Unique Facial ID: ${userInfo.facialId}
		Enrollment Date: ${userInfo.timestamp}
		Gender: ${userInfo.details.gender}
		Age Approximation: ${userInfo.details.age}`
			);
			$("#facedata").val(userInfo.facialId);
			console.log(userInfo);
			// handle success, save the facial ID, redirect to dashboard...
		}).catch(errCode => {
			// handle enrollment failure. Visit:
			// https://faceio.net/integration-guide#error-codes
			// for the list of all possible error codes
			handleError(errCode);
			// If you want to restart the session again without refreshing the current TAB. Just call:
			faceio.restartSession();
			// restartSession() let you enroll the same user again (in case of failure)
			// without refreshing the entire page.
			// restartSession() is available starting from the PRO plan and up, so think of upgrading your app
			// for user usability.
		});
	}
	function authenticateUser() {
		// Start the facial authentication process (Identify a previously enrolled user)
		faceio.authenticate({
			"locale": "auto" // Default user locale
		}).then(userData => {
			console.log("Success, user recognized")
				// Grab the facial ID linked to this particular user which will be same
				// for each of his successful future authentication. FACEIO recommend
				// that your rely on this ID if you plan to uniquely identify
				// all enrolled users on your backend for example.
			console.log("Linked facial Id: " + userData.facialId)
				// Grab the arbitrary data you have already linked (if any) to this particular user
				// during his enrollment via the payload parameter the enroll() method takes.
			console.log("Associated Payload: " + JSON.stringify(userData.payload))
				// {"whoami": 123456, "email": "john.doe@example.com"} set via enroll()
		}).catch(errCode => {
			// handle authentication failure. Visit:
			// https://faceio.net/integration-guide#error-codes
			// for the list of all possible error codes
			handleError(errCode);
			// If you want to restart the session again without refreshing the current TAB. Just call:
			faceio.restartSession();
			// restartSession() let you authenticate the same user again (in case of failure) 
			// without refreshing the entire page.
			// restartSession() is available starting from the PRO plan and up, so think of upgrading your app
			// for user usability.
		});
	}
	function handleError(errCode) {
		// Log all possible error codes during user interaction..
		// Refer to: https://faceio.net/integration-guide#error-codes
		// for a detailed overview when these errors are triggered.
		switch (errCode) {
			case fioErrCode.PERMISSION_REFUSED:
				console.log("Access to the Camera stream was denied by the end user");
				break;
			case fioErrCode.NO_FACES_DETECTED:
				console.log("No faces were detected during the enroll or authentication process");
				break;
			case fioErrCode.UNRECOGNIZED_FACE:
				console.log("Unrecognized face on this application's Facial Index");
				break;
			case fioErrCode.MANY_FACES:
				console.log("Two or more faces were detected during the scan process");
				break;
			case fioErrCode.FACE_DUPLICATION:
				console.log("User enrolled previously (facial features already recorded). Cannot enroll again!");
				break;
			case fioErrCode.PAD_ATTACK:
				console.log("Presentation (Spoof) Attack (PAD) detected during the scan process");
				break;
			case fioErrCode.FACE_MISMATCH:
				console.log("Calculated Facial Vectors of the user being enrolled do not matches");
				break;
			case fioErrCode.WRONG_PIN_CODE:
				console.log("Wrong PIN code supplied by the user being authenticated");
				break;
			case fioErrCode.PROCESSING_ERR:
				console.log("Server side error");
				break;
			case fioErrCode.UNAUTHORIZED:
				console.log("Your application is not allowed to perform the requested operation (eg. Invalid ID, Blocked, Paused, etc.). Refer to the FACEIO Console for additional information");
				break;
			case fioErrCode.TERMS_NOT_ACCEPTED:
				console.log("Terms & Conditions set out by FACEIO/host application rejected by the end user");
				break;
			case fioErrCode.UI_NOT_READY:
				console.log("The FACEIO Widget could not be (or is being) injected onto the client DOM");
				break;
			case fioErrCode.SESSION_EXPIRED:
				console.log("Client session expired. The first promise was already fulfilled but the host application failed to act accordingly");
				break;
			case fioErrCode.TIMEOUT:
				console.log("Ongoing operation timed out (eg, Camera access permission, ToS accept delay, Face not yet detected, Server Reply, etc.)");
				break;
			case fioErrCode.TOO_MANY_REQUESTS:
				console.log("Widget instantiation requests exceeded for freemium applications. Does not apply for upgraded applications");
				break;
			case fioErrCode.EMPTY_ORIGIN:
				console.log("Origin or Referer HTTP request header is empty or missing");
				break;
			case fioErrCode.FORBIDDDEN_ORIGIN:
				console.log("Domain origin is forbidden from instantiating fio.js");
				break;
			case fioErrCode.FORBIDDDEN_COUNTRY:
				console.log("Country ISO-3166-1 Code is forbidden from instantiating fio.js");
				break;
			case fioErrCode.SESSION_IN_PROGRESS:
				console.log("Another authentication or enrollment session is in progress");
				break;
			case fioErrCode.NETWORK_IO:
			default:
				console.log("Error while establishing network connection with the target FACEIO processing node");
				break;
		}
	}

	function checkusername() {
		var username = $("#username").val();
		var userid = $("#userid").val();
		var req = $.ajax({
			url: 'checkusername.php',
			type: 'post',
			cache: false,
			data: { username: username,userid: userid,check : 'username', roleid : '3'}
		});
		req.done(function(text) {
			var return_data = text.trim(); //console.log(return_data);
			$(".usernameerr").html('');
			if (return_data == 'nonlettrnumber') { 
				$(".usernameerr").addClass("text-danger");
				$(".usernameerr").html("Sorry, only letters,numbers are allowed.");
				$("#username").css("border","1px solid #f00");
				return false;
			}else if (return_data == 1) {
				$(".usernameerr").addClass("text-danger");
				$(".usernameerr").html("That Username Is Already Exist. Try another.");
				$("#username").css("border","1px solid #f00");
				$("#username").val('');
				$("#username").focus();
				return false;
			}else if (return_data == 0 || return_data == 'thisuser') {
				$("#username").css("border","");
				$(".usernameerr").removeClass("text-danger");
				$(".usernameerr").html("You Can Use Letters & Numbers");
				return true;
			} 
		});
	}
	function checkvoterid() {
		var rollno = $("#rollno").val();
		var userid = $("#userid").val();
		var req = $.ajax({
			url: 'checkusername.php',
			type: 'post',
			cache: false,
			data: { username : rollno,userid : userid,check : 'rollno'}
		});
		req.done(function(text) {
			var return_data = text.trim(); console.log(return_data);
			$(".rollnoerr").html('');
			if (return_data == 1) {
				$(".rollnoerr").addClass("text-danger");
				$(".rollnoerr").html("That Roll No Is Already Exist. Try another.");
				$("#rollno").css("border","1px solid #f00");
				$("#rollno").val('');
				$("#rollno").focus();
				return false;
			}else if (return_data == 0 || return_data == 'thisuser') {
				$("#rollno").css("border","");
				$(".rollnoerr").removeClass("text-danger");
				return true;
			} 
		});
	}
</script>        