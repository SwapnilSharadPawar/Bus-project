<?php require_once('conn.php');
	if($_SESSION['roleid']=='2'){
		include_once('registrationbm.php');
	}
	if($_SESSION['roleid']=='3'){
		include_once('registration.php');
	}
 ?>