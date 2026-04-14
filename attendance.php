<?php require_once('header.php'); 
    $page=basename($_SERVER['PHP_SELF']);
    if(!$_SESSION['studentiduser'] && $_SESSION['roleid']!='2'){
		echo "<script>alert('Only Bus Manager Can Take Attendance.')</script>";
        echo "<script> window.location='index.php'; </script>";
    }
    
if (isset($_POST['Save'])) {
	if($_SESSION['studentiduser']!=''){
		$facedata = trim($_POST['facedata']);
		$location = trim($_POST['location']);
		if($facedata!=''){
			$sql = "select verified,email,OTP,idaccount from tbluser where facedata = '".$facedata."'";
			$res = mysqli_query($con, $sql);
			$count = mysqli_num_rows($res);
		}else{
			$count=0;
		}
		//echo "<br>__".$count;
		if ($count > 0) {
			$row = mysqli_fetch_assoc($res);
			if ($row['verified'] == 'verified') {
				$todate=date('Y-m-d');
				$todatetime=date('Y-m-d H:i:s');
				$sql1 = "select idbuspass from tblbuspass where studentid='".$row['idaccount']."' and ( passfromdate<='".$todate."'and passtodate>='".$todate."') order by idbuspass desc limit 1";
				$res1 = mysqli_query($con, $sql1);
				$row1 = mysqli_fetch_assoc($res1);
				$idbuspass=$row1['idbuspass'];
				if($idbuspass!=''){
					if($page=='attendanceout.php'){
					    $out_location=$location;
					    $sqla = "select idattendance from tblattendance where DATE(out_time)='".$todate."' and idbuspass='".$idbuspass."'";
    					$resa = mysqli_query($con, $sqla);
    					$countaa = mysqli_num_rows($resa);
    					if($countaa<=0){
    						$out_time=$todatetime;
    						echo $query="UPDATE tblattendance SET out_time='".$out_time."',out_location='".$out_location."' WHERE DATE(in_time)='".$todate."' and idbuspass='".$idbuspass."'";
    							$result =mysqli_query($con, $query);
    						echo "<script> alert('Out Successfully...!'); </script>";
    						echo "<script> window.location='attendance.php'; </script>";
    					}else{
    						echo "<script> alert('Attendance Already Taken...!'); </script>";
    						echo "<script> window.location='attendance.php'; </script>";
    					}
					}else{
					    $in_location=$location;
					    $sqla = "select idattendance from tblattendance where DATE(in_time)='".$todate."' and idbuspass='".$idbuspass."'";
    					$resa = mysqli_query($con, $sqla);
    					$countaa = mysqli_num_rows($resa);
    					if($countaa<=0){
    						$in_time=$todatetime;
    						$query="INSERT INTO tblattendance(idbuspass, in_time,  in_location) VALUES ('".$idbuspass."', '".$in_time."', '".$in_location."')";
    							$result =mysqli_query($con, $query);
    						echo "<script> alert('In Successfully...!'); </script>";
    						echo "<script> window.location='attendance.php'; </script>";
    					}else{
    						echo "<script> alert('Attendance Already Taken...!'); </script>";
    						echo "<script> window.location='attendance.php'; </script>";
    					}
					}

				}else{
					echo "<script> alert('Pass Expired...!'); </script>";
					echo "<script> window.location='attendance.php'; </script>";
				}
			} else { 
				echo "<script> alert('Your Account Is Not Verify, Please Login After Verify. Check Mail for Verification...!'); </script>";
				echo "<script> window.location='login.php'; </script>";
			}
		} else {
			echo "<script> alert('Face Data Not Found.'); </script>";
			echo "<script> window.location='attendance.php'; </script>";
		}
	}else {
		echo "<script> alert('Login First.'); </script>";
		echo "<script> window.location='login.php'; </script>";
	}
}

?>

  <main id="main" data-aos="fade-up">
    
    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact mb-5">
      <div class="container" data-aos="fade-up">
        <div class="section-title">
          <h3>Student<span> Attendance</span></h3>
        </div>
        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="100">
			<div class="col-lg-8">
				<form action="#" method="post" role="form" class="themefrm">
					<div class="row">
						<div class="col-12 col-md form-group">
    						<button onclick="authenticateUser()" type="button" class="btn btn-info form-control" title="Enroll a new user on this application"> Match Your FACE</button>
    					</div>
						
					</div>
					<div class="col-12 col-md form-group">
    						<input type="hidden" readonly class="form-control" id="facedata" name="facedata" required>
    						<input type="hidden" readonly class="form-control" id="location" name="location">
    					</div>
					<div class="text-center d-none"><button type="submit" name="Save" id="Save" >Save</button></div>
					<div class=" form-group">
						<?php /* <a href="otpattendance.php" class="btn btn-link float-start">OTP</a> */?>
						<?php if($page=='attendanceout.php'){ ?>
						    <a href="attendance.php" class="btn btn-link float-end">IN</a>
						<?php }else{ ?>
						    <a href="attendanceout.php" class="btn btn-link float-end">OUT</a>
						<?php } ?>
					</div>
				</form>
			</div>
        </div>

      </div>
    </section><!-- End Contact Section -->
	
  </main><!-- End #main -->
 <?php require_once('footer.php'); ?>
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
			$("#facedata").val(userInfo);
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
			$("#facedata").val(userData.facialId);
			$("#Save").click();

			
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

    
    setInterval(function () {
        getLocation(); 
    }, 3000);
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition);
        } else { 
            $("#location").after("Geolocation is not supported by this browser.");
        }
    }
    function showPosition(position) {
        $("#location").val(position.coords.latitude+", "+position.coords.longitude);
    }
</script>