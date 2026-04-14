<?php 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require_once('connection.php'); 
include_once('tcpdf/tcpdf.php');

	$idbuspass = $_POST['idbuspass'];
	$query = "select b.idbuspass, b.passfare, b.paymenttype, b.passfromdate, b.passtodate, b.passtype, 
			b.approvedat, s.rollno, s.full_name, s.profilephoto, s.email, r.routefrom, r.routeto 
			from tblbuspass b 
			left join tblstudent s on b.studentid=s.idstudent 
			left join tblroute r on r.idroute=b.routeid 
			WHERE b.idbuspass='".$idbuspass ."'";
	$result = mysqli_query($con,$query);
	$rcnt = mysqli_num_rows($result);
	$row = mysqli_fetch_assoc($result);
	$email = $row['email'];
	$profilephoto = $row['profilephoto'];
	if($profilephoto!=''){
	    $profilephoto = $profilephoto;
	}else{
	    $profilephoto="assets/noimg.jpg";
	}
	$approvedat = date('d-m-Y',strtotime($row['approvedat']));
	$full_name = ucwords($row['full_name']);
	$passtype = ucwords($row['passtype']);
	$passfromdate = date('d-m-Y',strtotime($row['passfromdate']));
	$passtodate = date('d-m-Y',strtotime($row['passtodate']));
	$routefrom = ucwords($row['routefrom']);
	$routeto = ucwords($row['routeto']);

    $protocol = 'http'.(!empty($_SERVER['HTTPS']) ? 's' : '');
    $currURL = $protocol.'://'.$_SERVER['SERVER_NAME'].":8080".substr($_SERVER['PHP_SELF'], 0, strrpos($_SERVER['PHP_SELF'], '/'));
    
    //----- Code for generate pdf
	$pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
	$pdf->SetCreator(PDF_CREATOR);  
	//$pdf->SetTitle("Export HTML Table data to PDF using TCPDF in PHP");  
	$pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
	$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
	$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));  
	$pdf->SetDefaultMonospacedFont('helvetica');  
	$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);  
	$pdf->SetMargins(PDF_MARGIN_LEFT, '5', PDF_MARGIN_RIGHT);  
	$pdf->setPrintHeader(false);  
	$pdf->setPrintFooter(false);  
	$pdf->SetAutoPageBreak(TRUE, 10); 
	$pdf->SetFont('helvetica', '', 12);  
	$pdf->AddPage(); //default A4
	//$pdf->AddPage('P','A5'); //when you require custome page size 
	
	$imgdata = '<!DOCTYPE html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
	$imgdata .= '<style>
				    body{
						font-size:12px;line-height:24px;font-family:"Helvetica Neue", "Helvetica", Helvetica, Arial, sans-serif;color:#000;
                	}
				</style>';
	$imgdata .='<table id="table" style="border: 1px solid black;">
				<tr><td> 
						<table style="width:100%;border-collapse: collapse; table-layout: fixed;">
							<tr>
								<td style="padding-left:10px;"> STUDENT BUS PASS<br> 
								    <img src="'.$currURL.'/assets/img/bus.png" height="50px" style="margin-top:10px;"> 
								</td>
								<td style="padding:10px;text-align:center;" ><img src="'.$currURL.'/assets/img/logo_srei.png" height="60px"></td>
								<td style="padding-right:10px;text-align:right;" rowspan="2">
								    <img  style="height:80px;width:60px;border: 1px solid #ebebeb;" src="'.$currURL.'/'.$profilephoto.'">
								</td>
							</tr>
							<tr>
								<td style="padding:10px;"> Date - '.$approvedat.' </td>
								<td style="padding:10px;text-align:center;">SGOI COLLEGE OF ENGINEERING, BELHE</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr><td> 
						<table>
							<tr> 
								<td style="padding:20px"><b>Student'."'".'s Name:</b> '.$full_name.' </td> 
							</tr>
							<tr> 
								<td style="padding:20px">The above student has permission to ride bus pass for <b>'.$passtype.' day(s)</b></td>
							</tr>
							<tr> 
								<td style="padding:20px"><b>Starting Date:</b> '.$passfromdate.' <b>Ending Date : </b> '.$passtodate.'</td>
							</tr>
							<tr> 
								<td style="padding:20px"><b>Destination</b> '.$routefrom.' - '.$routeto.'</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>';
	//echo $imgdata;			
	
	$datetime=date('dmY');
	$filename = "StudentPass-".$idbuspass.$datetime;
	if(!file_exists("pdf")){ mkdir("pdf", 0777, true); }
	
	$file_location = dirname(__FILE__); 
	$file_location = "$file_location/pdf/"; //add your full path of your server
	$file_name = $filename.".pdf";
    
    
	if(!file_exists($file_location.$file_name)){
	    $pdf->writeHTML($imgdata);
	    ob_end_clean();
	    $pdf->Output($file_location.$file_name, 'F');
	}
	    
		$personEmail = $email;
		$personName = "SGOI COLLEGE OF ENGINEERING, BELHE";
		$mailsubject = "$filename";
		$mailbody = str_ireplace("\r","<br>", "$filename ".date('d-m-Y').'_'.date('h_A'));
		//$newname = $filename."_(".date('d-m-Y').'_'.date('h-A').").html";
		$messageheader = "<br><br>";
		$hostname = explode('-',gethostname());
		$messagefooter = "<br><br><b>Regards,<br> SGOI COLLEGE OF ENGINEERING, <br> BELHE</b>";
		$filepath = $backup_name;
		try {
			$mail = new PHPMailer();
			$mail->IsSMTP();  // telling the class to use SMTP
			// $mail->SMTPDebug=2; //value=0; set check error zero
			//$mail->Mailer = 'smtp';
			$mail->SMTPAuth = true;
			$mail->SMTPSecure = 'ssl'; // online value="tls" offline value="ssl"
			$mail->Host = 'mail.smarttechsoft.in'; // SMTP server'ssl://smtp.gmail.com'
			$mail->Port = 465;// onlinevalue=587, offlinevalue=465
			$mail->isHTML(true);
			$mail->Username = "admin@project.smarttechsoft.in";
			$mail->Password = "F882*[yfu_9T";
			$mail->setFrom("admin@project.smarttechsoft.in","Bus Pass Face Recognition System");
			$mail->addAddress("$personEmail","$personEmail");
			$mail->Subject = "$mailsubject";
			$mail->Body = "$messageheader $mailbody $messagefooter";
			//$mail->addAttachment("$filepath","$newname");	//Set saved file path before sending
			$mail->addAttachment($file_location.$file_name);	
			
			$mail->WordWrap = 50;
			$status = $mail->Send();
			if(!$status){
				echo 'Failed';
				echo "\n".$mail->ErrorInfo;
			}else{
				mysqli_query($con,"update tblbuspass set printcount=printcount+1,passfile='".$file_name."' where idbuspass='".$idbuspass."'");
				echo 'Success';
			}
		}catch(Exception $e){
			echo $ErrStr = "Error Sending Mail: " . $e->getMessage() ;
		}
	

?>