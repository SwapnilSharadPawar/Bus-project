<?php 
    include_once('header.php'); 
	$idteacher=decryptdatafun($_GET['idteacher']); 
	$operation=decryptdatafun($_GET['operation']); 
	$currentdatetime=date('Y-m-d h:i:s');
    if($idteacher!=''){
        $sel="Select * from tblteacher where idteacher='".$idteacher."'";
        $res=mysqli_query($con,$sel);
        $rowedit=mysqli_fetch_assoc($res);
    }
    if(isset($_POST['insert'])){
        $iddepartment=trim($_POST['deptname']);
        $idclass=trim($_POST['classname']);
        $teachername=trim($_POST['teachername']);
        $mobileno=trim($_POST['mobileno']);
        $emailid=trim($_POST['emailid']);
        $sql_query="INSERT INTO tblteacher(iddepartment, idclass, teachername, mobileno, emailid, insertdatetime, updatedatetime) values('$iddepartment','$idclass','$teachername','$mobileno','$emailid','$currentdatetime','$currentdatetime')";
        $res=mysqli_query($con,$sql_query);
        if($res){
		    echo "<script> alert('Teacher Data Save Successfully...!'); </script>";
            echo "<script> window.location='teacher.php' </script>";
		}
    }
    if(isset($_POST['update'])){
        $idteacher=decryptdatafun($_POST['idteacher']); 
        $iddepartment=trim($_POST['deptname']);
        $idclass=trim($_POST['classname']);
        $teachername=trim($_POST['teachername']);
        $mobileno=trim($_POST['mobileno']);
        $emailid=trim($_POST['emailid']);
        $sql_query="UPDATE tblteacher SET iddepartment='$iddepartment',idclass='$idclass',teachername='$teachername',mobileno='$mobileno',emailid='$emailid',updatedatetime='$currentdatetime' where idteacher='$idteacher'";
        $res=mysqli_query($con,$sql_query);
        if($res){
		    echo "<script> alert('Teacher Data Update Successfully...!'); </script>";
            echo "<script> window.location='teacher.php' </script>";
		}
    }
    if(isset($_POST['delete'])){
        $idteacher=decryptdatafun($_POST['idteacher']); 
    	$sql_query="delete from tblteacher where idteacher='$idteacher'";
        $res=mysqli_query($con,$sql_query);
        if($res){
    	    echo "<script> alert('Teacher Data Delete Successfully...!'); </script>";
            echo "<script> window.location='teacher.php' </script>";
    	}
    }
?>
<div class="container-fluid px-4">
        <div class="text-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Add Teacher</h1>
        </div>
       <form method="post" action="#" enctype="multipart/form-data">
           <div class="table-responsive row">
                <div class="row col-12 col-md-6 mb-2">
                    <div class="col-4">
                        <label for="deptname">Dept. Name</label>
                    </div>
                    <div class="col-8">
                        <?php   $sqldpm="select * from tbldepartment";
                    		 $resdpm=mysqli_query($con,$sqldpm);
				        ?>
					    <select class="form-control" id="deptname" name="deptname">
					        <option value="">Select Department</option>
					        <?php while($rowdp=mysqli_fetch_assoc($resdpm)){ ?>
						        <option value="<?php echo $rowdp['iddepartment']; ?>" <?php if($rowdp['iddepartment']==$rowedit['iddepartment']){ echo "selected"; } ?>><?php echo $rowdp['deptname']; ?></option>
					        <?php } ?>
					    </select>
                    </div>
                </div> 
                <div class="row col-12 col-md-6 mb-2">
                    <div class="col-4">
                        <label for="classname">Class Name</label>
                    </div>
                    <div class="col-8">
                        <?php   $sqlcs="select * from tblclass";
                        		$rescs=mysqli_query($con,$sqlcs);
					        ?>
						    <select class="form-control" id="classname" name="classname">
						        <option value="">Select Class</option>
						        <?php while($rowcs=mysqli_fetch_assoc($rescs)){ ?>
							        <option value="<?php echo $rowcs['idclass']; ?>" <?php if($rowcs['idclass']==$rowedit['idclass']){ echo "selected"; } ?>><?php echo $rowcs['classname']; ?></option>
						        <?php } ?>
						    </select>
                    </div>
                </div> 
                <div class="row col-12 col-md-6 mb-2">
                    <div class="col-4">
                        <label for="teachername">Teacher Name</label>
                    </div>
                    <div class="col-8">
                        <input type="text" name="teachername" id="teachername" class="form-control" value="<?php echo $rowedit['teachername']; ?>"  placeholder="Enter Teacher Name">
                    </div>
                </div> 
                <div class="row col-12 col-md-6 mb-2">
                    <div class="col-4">
                        <label for="mobileno">Teacher Mobile No</label>
                    </div>
                    <div class="col-8">
                        <input type="text" name="mobileno" id="mobileno" class="form-control" value="<?php echo $rowedit['mobileno']; ?>"  placeholder="Enter Teacher Mobile No">
                    </div>
                </div> 
                <div class="row col-12 col-md-6 mb-2">
                    <div class="col-4">
                        <label for="emailid">Teacher Email ID</label>
                    </div>
                    <div class="col-8">
                        <input type="text" name="emailid" id="emailid" class="form-control" value="<?php echo $rowedit['emailid']; ?>"  placeholder="Enter Teacher Email ID">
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
                        <input type="hidden" name="idteacher" id="idteacher" value="<?php echo $_GET['idteacher']; ?>">
                        <a href="teacher.php" class="btn btn-info">Refresh</a>
                    </div>
                </div>
            </div>
        </form>
        <hr>
       <h3 class="text-center">Teacher List</h3>                    
       <div class="table-responsive">
            <table class="table table-bordered">
                <tr class="bg-dark text-white">
                    <th>Action</th>
                    <th>Sr.No.</th>
                    <th>Department</th>
                    <th>Class</th>
                    <th>Teacher Name</th>
                    <th>Mobile No</th>
                    <th>Email ID</th>
                </tr>
              <?php
                $query="select t.*,d.deptname, c.classname from tblteacher t 
                        left join tbldepartment d on d.iddepartment=t.iddepartment 
						left join tblclass c on c.idclass=t.idclass";
                $result=mysqli_query($con,$query);
                $s=1;
                while($row=mysqli_fetch_assoc($result)){ ?>
                    <tr>
                        <td style="width:10%">
                            <a href="teacher.php?idteacher=<?php echo enrcryptdatafun($row['idteacher']); ?>&operation=<?php echo enrcryptdatafun('update'); ?>" class="btn btn-success btn-sm"><i class="fa fa-pencil"></i></a>
                            <a href="teacher.php?idteacher=<?php echo enrcryptdatafun($row['idteacher']); ?>&operation=<?php echo enrcryptdatafun('delete'); ?>" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
                         </td>
                        <td><?php echo $s++; ?></td>
                        <td><?php echo $row['deptname']; ?></td>
                        <td><?php echo $row['classname']; ?></td>
                        <td><?php echo $row['teachername']; ?></td>
                        <td><?php echo $row['mobileno']; ?></td>
                        <td><?php echo $row['emailid']; ?></td>
                     </tr>
               <?php } ?>
             </table>
      </div>  
</div>
<?php  include_once('footer.php');  ?>
