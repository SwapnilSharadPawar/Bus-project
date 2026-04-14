<?php include_once('header.php');
	if($_GET['userid']!=''){
		if($_SESSION['roleid']=='2'){
			$rolqr=" and roleid='2' ";
		}
		if($_SESSION['roleid']=='3'){
			$rolqr=" and roleid='3' ";
		}
		$userid=trim($_GET['userid']);
		$userid=decryptdatafun($userid);
		$sql12 = "select username from tbluser where idaccount = '".$userid."' $rolqr";
		$row12 = mysqli_fetch_assoc(mysqli_query($con,$sql12));		
	}else{	
		echo "<script> window.location='index.php'; </script>";
	}
	if(isset($_POST['Save'])){
		$UserName=enrcryptdatafun(trim($_POST['username']));
		$Password=enrcryptdatafun(trim($_POST['pass']));
		$sql = "select idaccount from tbluser where username = '".$UserName."' and idaccount='".$userid."' $rolqr";
		$res = mysqli_query($con,$sql);
		$count = mysqli_num_rows($res);
		if($count > 0){
			$resupd11=mysqli_query($con,"update tbluser set password='".$Password."' where idaccount='".$userid."' $rolqr");
			echo "<script> alert('Change Password Successfully...!'); </script>";
			if(!$_SESSION['studentiduser']){ 
				echo "<script> window.location='login.php'; </script>";
			}else{
				$useriden=trim($_GET['userid']);
				echo "<script> window.location='editprofile.php?userid=$useriden'; </script>";
			}
		}else{
			//session_destroy();
			echo "<script> alert('Please Enter Valid Username & Password.'); </script>";
			echo "<script> window.location='login.php'; </script>";
		}
		
  	}
	
	?>
  <main id="main" data-aos="fade-up">
	
<section id="about" class="mb-5">
    <div class="container ">
        <div class="section-content mx-auto col-md-6">
            <h2 class="text-uppercase mt-0 text-center"> Change <span class="text-danger"> Password</span></h2>
            <div class="row">
                <div class="col-md-12 col-sm-12  bg-white shadow p-5">
                 <form id="formid" method="post" action="" class="themefrm">
                    <div class="row">
                        <div class="col-md-12 col-lg-12 col-xs-12 col-sm-12 mb-3">
                                <input type="text" class="form-control textfields required" id="username"
                                    placeholder="Enter Your User Id" name="username" value="<?php echo decryptdatafun($row12['username']); ?>" readOnly>
                        </div>
                        <div class="col-md-12 col-lg-12 col-xs-12 col-sm-12 mb-3">
                                <input type="password" class="form-control textfields required" id="pass"
                                    placeholder="Enter password" name="pass">
                            </div>
                        </div>
                        <div class="col-md-12 col-lg-12 col-xs-12 col-sm-12 text-center mb-2" style="margin-top:10px;">
                            <button type="submit" id="Save" name="Save" class="btn btn-primary">Change Password</button>
                        </div>
                     </div>
                </form>
			</div>
		</div>
	</div>
</section>
</main>
<?php include_once('footer.php'); ?>