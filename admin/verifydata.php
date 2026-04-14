<?php 
    include_once('connection.php');
    include_once('function.php');
	$type=$_POST['type'];
	$currentdatetime=date('Y-m-d H:i:s');
	if($type=='studentverify'){
	    $iduser=$_POST['iduser'];
    	$resupd11=mysqli_query($con,"update tbluser set verified='verified' where idaccount='".$iduser."' and roleid='3'");
    	if($resupd11){
    		echo 'verified';
			$query="select full_name,email from tblstudent where idstudent='".$iduser."'";
			$row=mysqli_fetch_assoc(mysqli_query($con,$query));
    		$personEmail=$row['email'];
    		$full_name=$row['full_name'];
    		$mailsubject="Verified Bus Pass Account";
    		$mailbody="Dear Student ".$full_name.",<br> Your Account is Verified of for Bus Pass Face Recognition System Account, You Can Manage it Yourself";
    		sendmail($personEmail,$mailsubject,$mailbody); 
    	}
	}elseif($type=='passverify'){
	    $idbuspass=$_POST['idbuspass'];
    	$resupd11=mysqli_query($con,"update tblbuspass set passverify='verified',approvedat='".$currentdatetime."' where idbuspass='".$idbuspass."'");
    	if($resupd11){
    		echo 'Verified';
			$query="select s.full_name,s.email from tblbuspass b left join tblstudent s on s.idstudent=b.studentid  where b.idbuspass='".$idbuspass."'";
			$row=mysqli_fetch_assoc(mysqli_query($con,$query));
    		$personEmail=$row['email'];
    		$full_name=$row['full_name'];
    		$mailsubject="Verified Bus Pass";
    		$mailbody="Dear Student ".$full_name.",<br> Your Bus Pass is Verified of for Bus Pass Face Recognition System Account"; 
			// pdf file of pass print
    		sendmail($personEmail,$mailsubject,$mailbody); 
    	}
	}elseif($type=='paymentverify'){
	    $idbuspass=$_POST['idbuspass'];
    	$resupd11=mysqli_query($con,"update tblbuspass set paymentverify='verified' where idbuspass='".$idbuspass."'");
    	if($resupd11){
    		echo 'Verified';
    		$query="select s.full_name,s.email from tblbuspass b left join tblstudent s on s.idstudent=b.studentid  where b.idbuspass='".$idbuspass."'";
			$row=mysqli_fetch_assoc(mysqli_query($con,$query));
    		$personEmail=$row['email'];
    		$full_name=$row['full_name'];
    		$mailsubject="Verified Bus Pass Payment";
    		$mailbody="Dear Student ".$full_name.",<br> Your Bus Pass Payment is Verified of for Bus Pass Face Recognition System Account";
    		sendmail($personEmail,$mailsubject,$mailbody); 
    	}
	}elseif($type=='busmanagerverify'){
	    $iduser=$_POST['iduser'];
    	$resupd11=mysqli_query($con,"update tbluser set verified='verified' where idaccount='".$iduser."' and roleid='2'");
    	if($resupd11){
    		echo 'verified';
			$query="select full_name,email from tblbusmanager where idbusmanager='".$iduser."'";
			$row=mysqli_fetch_assoc(mysqli_query($con,$query));
    		$personEmail=$row['email'];
    		$full_name=$row['full_name'];
    		$mailsubject="Verified Bus Pass Account";
    		$mailbody="Dear Student ".$full_name.",<br> Your Account is Verified of for Bus Pass Face Recognition System Account, You Can Manage it Yourself";
    		sendmail($personEmail,$mailsubject,$mailbody); 
    	}
	}
    
?>