<?php
	require_once("conn.php");
	$username = trim($_POST['username']);	
	$userid = decryptdatafun(trim($_POST['userid']));	
	$check = trim($_POST['check']);	
	if($check=='username'){
		$roleid = trim($_POST['roleid']);	
		$username = enrcryptdatafun($username);
		if (!preg_match('/[^A-Za-z0-9]/', $username)){
			$username = preg_replace("/[^A-Za-z0-9]/","",$username);
			$query="SELECT idaccount FROM tbluser where username='".$username."' and roleid='".$roleid."'";
			$result = mysqli_query($con, $query);
			$cnt = mysqli_num_rows($result);
			if($cnt>0){
				$row=mysqli_fetch_assoc($result);
				if($row['idaccount']==$userid){
					echo "thisuser";
				}else{
					echo "1";
				}
			}else{
				echo "0";
			} 
		}else{
			echo "nonlettrnumber";
		}
	}elseif($check=='rollno'){
		$query="SELECT idstudent FROM tblstudent where rollno='".$username."'";
		$result = mysqli_query($con, $query);
		$cnt = mysqli_num_rows($result);
		if($cnt>0){
			$row=mysqli_fetch_assoc($result);
			if($row['idstudent']==$userid){
				echo "thisuser";
			}else{
				echo "1";
			}
		}else{
			echo "0";
		} 
	}
		
?>	