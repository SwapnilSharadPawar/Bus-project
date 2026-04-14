<?php 
function enrcryptdatafun($data) {
    $simple_string = $data;
	$ciphering = "AES-128-CBC"; //$ciphering = "AES-128-CTR";
	$iv_length = openssl_cipher_iv_length($ciphering);
	$options = 0;
	$encryption_iv = '1234567891011121';
	$encryption_key = "ZxCvbnAmtLoPTfnK";
	$encryption = bin2hex(openssl_encrypt($simple_string, $ciphering,$encryption_key, $options, $encryption_iv));
	$encryption = rtrim($encryption, '=');
	return $encryption;
}
function decryptdatafun($encryption) {
    $ciphering = "AES-128-CBC";  //$ciphering = "AES-128-CTR";
	$iv_length = openssl_cipher_iv_length($ciphering);
	$options = 0;
	$decryption_iv = '1234567891011121';
	$decryption_key = "ZxCvbnAmtLoPTfnK";
	$decryption=openssl_decrypt(hex2bin($encryption), $ciphering,$decryption_key, $options, $decryption_iv);
	return $decryption;
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
function sendmail($personEmail,$mailsubject,$mailbody){  //echo $personEmail.$mailsubject.$mailbody; echo "222";
	require 'PHPMailer-master/src/Exception.php';
	require 'PHPMailer-master/src/PHPMailer.php';
	require 'PHPMailer-master/src/SMTP.php';
	$mailbody = str_ireplace("\r","<br>", "$mailbody");
	//$hostname = explode('-',gethostname());
	try { //echo "111";
 		$mail = new PHPMailer();
		$mail->IsSMTP();  // telling the class to use SMTP
		// $mail->SMTPDebug=2; //value=0; set check error zero
		//$mail->Mailer = 'smtp';
		$mail->SMTPAuth = true;
		$mail->SMTPSecure = 'tls'; // replace value="tls"
		$mail->Host = 'mail.smarttechsoft.in'; // SMTP server'ssl://smtp.gmail.com'
// 			$mail->Host = 'smtp.gmail.com'; // SMTP server'ssl://smtp.gmail.com'
		$mail->Port = 587;
		$mail->isHTML(true);
		//$mail->SMTPSecure = 'ssl';
		$mail->Username = "sgoiproject@smarttech.in";
		$mail->Password = "MM_fug3lCd4O";
		$mail->setFrom("sgoiproject@smarttech.in","SGOI-Bus Pass");
		$mail->addAddress("$personEmail","SGOI-Bus Pass");
		$mail->Subject = $mailsubject;
		$mail->Body = "$mailbody";
		$mail->WordWrap = 50;
		$status = $mail->Send();
		/*if(!$status){
			echo 'Failed';
			echo "\n".$mail->ErrorInfo;
		}else{
			echo 'Success';
		}*/
	}catch(Exception $e){
		//echo $ErrStr = "Error Sending Mail: " . $e->getMessage() ;
	}
} 
?>