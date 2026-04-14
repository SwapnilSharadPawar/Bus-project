<?php
	require_once("conn.php");
	$userid = decryptdatafun(trim($_POST['userid']));	
	$username = trim($_POST['username']);	
	$checktype = trim($_POST['checktype']);	
	
	if($checktype=='forgotpassword'){
		$username = enrcryptdatafun($username);
		$query="SELECT idaccount,email FROM tbluser where username='".$username."' and verified='verified'";
		$result = mysqli_query($con, $query);
		$cnt = mysqli_num_rows($result);
		if($cnt>0){
			$row = mysqli_fetch_assoc($result); 
			$OTP = rand(100000,999999);	
			$resupd11=mysqli_query($con,"update tbluser set OTP='".$OTP."' where username='$username'");
			$personEmail= $row['email'];
			$OTP= $OTP;
			$mailsubject="Password Reset";
			$mailbody=$OTP." Is Your Verification Code For Reset Password";
			//sendmail($personEmail,$mailsubject,$mailbody); 
			echo "1";
		}else{
			echo "0";
		} 
	}
?>	