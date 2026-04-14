<?php 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require_once('connection.php'); ?>

<?php
	$rollno=$_POST['rollno'];
	$studentname=$_POST['studentname'];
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
	$s=1;
    
	$query1="SELECT s.full_name,s.rollno,s.email,s.parentsemail, d.deptname, c.classname FROM tblstudent s 
            left join tbldepartment d on d.iddepartment=s.deptname 
			left join tblclass c on c.idclass=s.classname 
			WHERE $where ORDER BY s.idstudent DESC";
	$result1=mysqli_query($con,$query1);
	$rowss = mysqli_fetch_assoc($result1);
	$rollno = $rowss['rollno'];
	$parentsemail = $rowss['parentsemail'];
	$full_name = $rowss['full_name'];
	$deptname = $rowss['deptname'];
	$classname = $rowss['classname'];
	
    $querya="SELECT emailid FROM tblteacher WHERE iddepartment='$deptname' and idclass='$classname' ";
	$resulta=mysqli_query($con,$querya);
	$rowssa = mysqli_fetch_assoc($resulta);
	$teacheremailid = $rowssa['emailid'];
	
	$query="SELECT a.* FROM tblattendance a 
				left join tblbuspass b on b.idbuspass=a.idbuspass 
				LEFT JOIN tblstudent s on s.idstudent=b.studentid 
				WHERE $where ORDER BY a.idattendance DESC";
	$result=mysqli_query($con,$query);
	
	
	$mailbody = 'Attendance Report of Student - <b>'.$full_name.'</b> Class <b>'.$classname.'</b> Department <b>'.$deptname.'</b>, <br>';
	$mailbody .='<table style="border: 1px solid black; border-collapse: collapse;">';
	$mailbody .='<tr><th style="border: 1px solid; padding: 10px;background-color: #006dcb; color: white;">SRNO</th>
	                <th style="border: 1px solid; padding: 10px;background-color: #006dcb; color: white;">ROLL NO</th>
	                <th style="border: 1px solid; padding: 10px;background-color: #006dcb; color: white;">STUDENT NAME</th>
	                <th style="border: 1px solid; padding: 10px;background-color: #006dcb; color: white;">IN-TIME</th>
	                <th style="border: 1px solid; padding: 10px;background-color: #006dcb; color: white;">IN-LOCATION</th>
	                <th style="border: 1px solid; padding: 10px;background-color: #006dcb; color: white;">OUT-TIME</th>
	                <th style="border: 1px solid; padding: 10px;background-color: #006dcb; color: white;">OUT-LOCATION</th></tr>';
            	while($row = mysqli_fetch_assoc($result)){
            	    $in_time = date('d-m-Y H:i:s', strtotime($row['in_time']));
            	    $in_location = $row['in_location'];
            	    $out_location = $row['out_location'];
            	    $out_time = date('d-m-Y H:i:s', strtotime($row['out_time']));
                    $mailbody .=' <tr><td style="border: 1px solid; padding: 10px;">'.$s++.'</td>
                    <td style="border: 1px solid; padding: 10px;">'.$rollno.'</td>
                    <td style="border: 1px solid; padding: 10px;">'.$full_name.'</td>
                    <td style="border: 1px solid; padding: 10px;">'.$in_time.'</td>
                    <td style="border: 1px solid; padding: 10px;"><a href="https://maps.google.com/?q='.$in_location.'"><i class="fa fa-map-marker-alt"></i>&nbsp;'.$in_location.'</a></td>
                    <td style="border: 1px solid; padding: 10px;">'.$out_time.'</td>
                    <td style="border: 1px solid; padding: 10px;"><a href="https://maps.google.com/?q='.$out_location.'"><i class="fa fa-map-marker-alt"></i>&nbsp;'.$out_location.'</a></td>
                    </tr>';
            	}
	
	$mailbody .='</table>';
	//echo $mailbody;
		//$personEmail = $parentsemail;
		$personarrEmailarray = array($parentsemail,$teacheremailid);
		$mailsubject = "Attendance Report";
		//$mailbody = str_ireplace("\r","<br>", "$mailbody ");
        $mailbody = 'Respected Parents, '.$mailbody;
    	$mailbodyt = 'Respected Teacher, '.$mailbody;
	    
		//$messageheader = "<br><br>";
		$hostname = explode('-',gethostname());
		$messagefooter = "<br><br><b>Regards,<br> SGOI COLLEGE OF ENGINEERING, <br> BELHE</b>";
		$status1='';
		try {
		    foreach($personarrEmailarray as $personEmail){
    			$mail = new PHPMailer();
    			$mail->IsSMTP();  // telling the class to use SMTP
    			// $mail->SMTPDebug=2; //value=0; set check error zero
    			//$mail->Mailer = 'smtp';
    			$mail->SMTPAuth = true;
    			$mail->SMTPSecure = 'tls'; // online value="tls" offline value="ssl"
    			$mail->Host = 'mail.smarttechsoft.in'; // SMTP server'ssl://smtp.gmail.com'
    			$mail->Port = 587;// onlinevalue=587, offlinevalue=465
    			$mail->isHTML(true);
    			$mail->Username = "admin@project.smarttechsoft.in";
    			$mail->Password = "F882*[yfu_9T";
    			$mail->setFrom("admin@project.smarttechsoft.in","Bus Pass Face Recognition System");
    			$mail->addAddress("$personEmail","$personEmail");
    			$mail->Subject = "SGOI BUS PASS SYSTEM - ".$mailsubject;
            	if($personEmail==$teacheremailid){
        		    $mail->Body = "$mailbodyt $messagefooter";
        		}else{
        		    $mail->Body = "$mailbody $messagefooter";
        		}
    			//$mail->addAttachment("$filepath","$newname");	//Set saved file path before sending
    
    			$mail->WordWrap = 50;
    			$status = $mail->Send();
    			if(!$status){
    				$status1= 'Failed';
    				//echo "\n".$mail->ErrorInfo;
    			}else{
    				$status1= 'Success';
    			}
		    }
		    echo $status1;
		}catch(Exception $e){
			echo $ErrStr = "Error Sending Mail: " . $e->getMessage() ;
		}
	

?>