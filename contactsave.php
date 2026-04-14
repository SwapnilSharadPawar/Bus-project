<?php require_once('conn.php'); 
    if(isset($_POST['save'])) {
        $fname=trim($_POST['fname']);
        $emailid=trim($_POST['emailid']);
        $mobile=trim($_POST['mobile']);
        $subject=trim($_POST['subject']);
        $message=trim($_POST['message']);
        $currentdatetime=date('Y-m-d h:i:s');
        $sql_query="insert into tblcontactus(fname,emailid,mobile,subject,message,insertdatetime) 
        values('$fname','$emailid','$mobile','$subject','$message','$currentdatetime')";
        mysqli_query($con,$sql_query);
        if($_POST['frmcontact']=='frmcontact') {
            echo "<script> alert('Contact Us Data Save Successfully...!'); </script>";
            echo "<script> window.location='contact.php'; </script>";
        }else{
            echo "<script> window.location='index.php'; </script>";
        }
    }
?>