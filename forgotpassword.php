<?php include_once('header.php');
if(isset($_POST['Save'])){
	$UserName=enrcryptdatafun(trim($_POST['username']));
	$otp=trim($_POST['otp']);
	$sql = "select idaccount from tbluser where username = '".$UserName."' and OTP = '".$otp."'";
	$res = mysqli_query($con,$sql);
	$count = mysqli_num_rows($res);
	if($count > 0){
		$row = mysqli_fetch_assoc($res); 
		$iduser=enrcryptdatafun($row['idaccount']);
		echo "<script>window.location.href='changepassword.php?userid=$iduser'</script>";
	}else{
		echo "<script> alert('Please Enter Valid Username & OTP.'); </script>";
		echo "<script> window.location='forgotpassword.php'; </script>";
	}	
}
$page=basename($_SERVER['PHP_SELF']);
 
if(!$_SESSION['studentiduser'] && $page=="verifyacc.php"){
 echo "<script> window.location='index.php'; </script>";
}
?>
  <main id="main" data-aos="fade-up">

<section id="about" class="mb-5">
    <div class="container">
        <div class="section-content mx-auto col-md-6">
            <h2 class="text-uppercase mt-0 text-center"> 
				<?php if($page=="verifyacc.php"){ ?>
				Verify <span class="text-danger"> Account</span>
				<?php }else{ ?>
				Forgot <span class="text-danger"> Password</span>
				<?php } ?>
			</h2>
            <div class="row">
                <div class="col-md-12 col-sm-12  bg-white shadow p-5">
                 <form id="formid" method="post" action="" class="themefrm">
                    <div class="row">
						<div class=" col-md-12 col-lg-12 col-xs-12 col-sm-12 mb-3">
							<input type="text" class="form-control" id="username" name="username"  placeholder="Enter User Name..."  value="" required onchange="funverify('forgotpassword');" autofocus>
							<small class="usernameerr" ></small>
						</div>
                        <div class="col-md-12 col-lg-12 col-xs-12 col-sm-12 mb-3">
							<input type="text" class="form-control textfields required" id="otp" name="otp" placeholder="Enter OTP" readonly>
                        </div>
                        <div class="col-md-12 col-lg-12 col-xs-12 col-sm-12 text-center mb-2" style="margin-top:10px;">
							<button type="submit" id="Save" name="Save" class="btn btn-danger" >Verify</button>
                        </div>
                     </div>
                </form>
			</div>
		</div>
	</div>
</section>
</main>
<?php include_once('footer.php'); ?>
<script>
function funverify(checktype) {
	var username = $("#username").val();
    var req = $.ajax({
        url: 'chkverification.php',
        type: 'post',
        cache: false,
        data: { username: username,checktype : checktype}
    });
    req.done(function(text) {
        var return_data = text.trim(); //console.log(return_data);
		$(".usernameerr").html('');
        if (return_data == 0) {
			$(".usernameerr").addClass("text-danger");
			$(".usernameerr").html("Please Enter Correct User Name");
			$("#username").css("border","1px solid #f00");
			$("#username").val('');
			$("#username").focus();
        }else if (return_data == 1) { 
			$("#username").css("border","");
			$(".usernameerr").addClass("text-success");
			$(".usernameerr").html("Send Mail With OTP, Please Check Your Mail");
			$("#otp").prop("readonly",false);
        } 		
    });
}
</script>