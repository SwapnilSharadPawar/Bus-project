<?php include_once('header.php');  ?>
<div class="container-fluid px-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
        <h1 class="h2">Show Contact Us List</h1>
       </div>
       <form method="post" action="" enctype="multipart/form-data">
       <?php  
		$idcontact=decryptdatafun($_GET['idcontact']); 
		$operation=decryptdatafun($_GET['operation']); 
		if($operation=="delete"){ ?>
          <input type="submit" name="delete" class="btn btn-danger btn-send" value="Delete">
          <input type="hidden" name="idcontact" id="idcontact" value="<?php echo $idcontact; ?>">
          <a href="showcontactlist.php" class="btn btn-info">Refresh</a> 
		<?php  } ?>
       </form>
          <?php if(isset($_POST['delete'])) {
                $idcontact=trim($_POST['idcontact']);
                $sql_query="delete from tblcontactus where idcontact='$idcontact'";
                mysqli_query($con,$sql_query);
                echo "<script> alert('Contact Us Data Delete Successfully...!'); </script>";
                echo "<script> window.location='showcontactlist.php' </script>";
            }
            ?>
       <div class="table-responsive">
            <table class="table table-bordered">
			    <thead class="bg-primary text-white text-center">
                    <tr>
                         <th>Delete</th>
                        <th>SrNo</th>
                        <th>First Name</th>
                        <th>Email Id</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date Time</th>
                    </tr>
                </thead>
                <tbody>
              <?php
                $query="select * from tblcontactus";
                $result=mysqli_query($con,$query);
                while($row=mysqli_fetch_assoc($result)){ ?>
                    <tr>
                       <td class="text-center"><a href="showcontactlist.php?idcontact=<?php echo enrcryptdatafun($row['idcontact']); ?>&operation=<?php echo enrcryptdatafun('delete'); ?>" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a></td>
                        <td><?php echo $row['idcontact']; ?></td>
                        <td><?php echo $row['fname']; ?></td>
                        <td><?php echo $row['emailid']; ?></td>
                        <td><?php echo $row['subject']; ?></td>
                        <td><?php echo $row['message']; ?></td>
                        <td><?php echo date('d-m-Y H:i:s',strtotime($row['insertdatetime'])); ?></td>
                     </tr>
               <?php } ?>
             </tbody>
             </table>
      </div>
    </div>
<?php include_once('footer.php'); ?>
