<?php 
require_once('connection.php');
require_once('function.php');
	if(isset($_POST['login'])){
	$username = enrcryptdatafun(trim($_POST['username']));
	$inputpwd = enrcryptdatafun(trim($_POST['inputpwd']));
    $query = "select iduser from tbluser where username='".$username."' and password='".$inputpwd."' and roleid='1'";
    $res = mysqli_query($con,$query);
    $cnt = mysqli_num_rows($res);
    if($cnt>0){
		$rows = mysqli_fetch_assoc($res);
		$_SESSION['iduser']=$rows['iduser'];
		header('location:dashboard.php');
    }else{
		echo "<script>alert('Invalid Details.');</script>";          
    }
  }
  // $aaa='admin';
  // echo enrcryptdatafun(trim($aaa));
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Bus Pass Face Recognition System</title>
        <link href="css/styles.css" rel="stylesheet" />
        <script src="js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header text-center py-4">
                                        <h6 class="text-primary">Login</h6>
                                        <h4 class="font-weight-light">Bus Pass Face Recognition System </h4>
                                    </div>
                                    <div class="card-body">
										<form name="login" method="post">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="username" name="username" type="text" placeholder="User Name"  autofocus/>
                                                <label for="username">User Name</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputpwd" name="inputpwd" type="password" placeholder="Password" />
                                                <label for="inputpwd">Password</label>
                                            </div>
                                            <div class="text-center mt-4 mb-0">
                                                <input type="submit" class="btn btn-primary" name="login" value="Login">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <script src="js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
    </body>
</html>
