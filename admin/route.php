<?php 
    include_once('header.php'); 
	$idroute=decryptdatafun($_GET['idroute']); 
	$operation=decryptdatafun($_GET['operation']); 
	$currentdatetime=date('Y-m-d h:i:s');
    if($idroute!=''){
        $sel="Select * from tblroute where idroute='".$idroute."'";
        $res=mysqli_query($con,$sel);
        $rowedit=mysqli_fetch_assoc($res);
    }
    if(isset($_POST['insert'])){
        $routefrom=trim($_POST['routefrom']);
        $routeto=trim($_POST['routeto']);
        $routefare=trim($_POST['routefare']);
        $routefareanually=trim($_POST['routefareanually']);
        $routefarehalfyearly=trim($_POST['routefarehalfyearly']);
        $sql_query="INSERT INTO tblroute(routefrom, routeto, routefare, routefarehalfyearly, routefareanually, insertdatetime, updatedatetime) values('$routefrom','$routeto','$routefare','$routefarehalfyearly','$routefareanually','$currentdatetime','$currentdatetime')";
        $res=mysqli_query($con,$sql_query);
        if($res){
		    echo "<script> alert('Route Save Successfully...!'); </script>";
            echo "<script> window.location='route.php' </script>";
		}
    }
    if(isset($_POST['update'])){
        $idroute=decryptdatafun($_POST['idroute']); 
        $routefrom=trim($_POST['routefrom']);
        $routeto=trim($_POST['routeto']);
        $routefare=trim($_POST['routefare']);
        $sql_query="UPDATE tblroute SET routefrom='$routefrom',routeto='$routeto',routefare='$routefare',updatedatetime='$currentdatetime' where idroute='$idroute'";
        $res=mysqli_query($con,$sql_query);
        if($res){
		    echo "<script> alert('Route Update Successfully...!'); </script>";
            echo "<script> window.location='route.php' </script>";
		}
    }
    if(isset($_POST['delete'])){
        $idroute=decryptdatafun($_POST['idroute']); 
    	$sql_query="delete from tblroute where idroute='$idroute'";
        $res=mysqli_query($con,$sql_query);
        if($res){
    	    echo "<script> alert('Route Delete Successfully...!'); </script>";
            echo "<script> window.location='route.php' </script>";
    	}
    }
?>
<div class="container-fluid px-4">
        <div class="text-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Add Route</h1>
        </div>
       <form method="post" action="#" enctype="multipart/form-data">
           <div class="table-responsive row">
                <div class="row col-12 col-md-6 mb-2">
                    <div class="col-4">
                        <label for="">Route From</label>
                    </div>
                    <div class="col-8">
                        <input type="text" name="routefrom" id="routefrom" class="form-control" value="<?php echo $rowedit['routefrom']; ?>" placeholder="Enter Route From">
                    </div>
                </div>
                <div class="row col-12 col-md-6 mb-2">
                    <div class="col-4">
                        <label for="">Route To</label>
                    </div>
                    <div class="col-8">
                        <input type="text" name="routeto" id="routeto" class="form-control" value="<?php echo $rowedit['routeto']; ?>"  placeholder="Enter Route To">
                    </div>
                </div>
                <div class="row col-12 col-md-6 mb-2">
                    <div class="col-4">
                        <label for="">Route Fare(Half Yearly)</label>
                    </div>
                    <div class="col-8">
                        <input type="hidden" name="routefare" id="routefare" class="form-control" value="<?php echo $rowedit['routefare']; ?>"  placeholder="Enter Route Fare">
                        <input type="text" name="routefarehalfyearly" id="routefarehalfyearly" class="form-control" value="<?php echo $rowedit['routefarehalfyearly']; ?>"  placeholder="Enter Route Fare Half Yearly">
                    </div>
                </div> 
                <div class="row col-12 col-md-6 mb-2">
                    <div class="col-4">
                        <label for="">Route Fare(Anually)</label>
                    </div>
                    <div class="col-8">
                        <input type="text" name="routefareanually" id="routefareanually" class="form-control" value="<?php echo $rowedit['routefareanually']; ?>"  placeholder="Enter Route Fare Anually">
                    </div>
                </div> 

                <div class="row col-12 mb-2">
                    <div class="col-12 text-center">
						<?php if($operation=='update'){ ?> 
							<input type="submit" id="update" name="update" value="Update" class="btn btn-warning">
						<?php  }elseif($operation=='delete'){ ?>
							<input type="submit" id="delete" name="delete" value="Delete" class="btn btn-danger">
						<?php  }else { ?>
							<input type="submit" id="insert" name="insert" value="Insert" class="btn btn-primary">
						<?php } ?>
                        <input type="hidden" name="idroute" id="idroute" value="<?php echo $_GET['idroute']; ?>">
                        <a href="route.php" class="btn btn-info">Refresh</a>
                    </div>
                </div>
            </div>
        </form>
        <hr>
       <h3 class="text-center">Route List</h3>                    
       <div class="table-responsive">
            <table class="table table-bordered">
                <tr class="bg-dark text-white">
                    <th>Action</th>
                    <th>Sr.No.</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Fare(Half Yearly)</th>
                    <th>Fare(Anually)</th>
                </tr>
              <?php
                $query="select * from tblroute";
                $result=mysqli_query($con,$query);
                $s=1;
                while($row=mysqli_fetch_assoc($result)){ ?>
                    <tr>
                        <td style="width:10%">
                            <a href="route.php?idroute=<?php echo enrcryptdatafun($row['idroute']); ?>&operation=<?php echo enrcryptdatafun('update'); ?>" class="btn btn-success btn-sm"><i class="fa fa-pencil"></i></a>
                            <a href="route.php?idroute=<?php echo enrcryptdatafun($row['idroute']); ?>&operation=<?php echo enrcryptdatafun('delete'); ?>" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
                         </td>
                        <td><?php echo $s++; ?></td>
                        <td><?php echo $row['routefrom']; ?></td>
                        <td><?php echo $row['routeto']; ?></td>
                        <td><?php echo $row['routefarehalfyearly']; ?></td>
                        <td><?php echo $row['routefareanually']; ?></td>
                     </tr>
               <?php } ?>
             </table>
      </div>  
</div>
<?php  include_once('footer.php');  ?>
