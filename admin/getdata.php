<?php
	require_once("connection.php");
    require_once('function.php'); 
 	$primaryid = trim($_POST['primaryid']);
 	$pagename = trim($_POST['pagename']);
 	if($pagename =='slider'){ 
			$SQLI = "select * from tblslider where idslider = '".decryptdatafun(trim($primaryid))."'";
 			$RESI= mysqli_query($con,$SQLI);
			$Cnt = mysqli_num_rows($RESI);
			if($Cnt !=0){
				while($row = mysqli_fetch_assoc($RESI)){
					echo $idslider=enrcryptdatafun(trim($row['idslider']));
					echo $Sep='|';
					echo $sliderdata=trim($row['sliderdata']);
					echo $Sep='|';
					echo $sliderimg=trim($row['sliderimg']);
				}
			}else{
				echo $Cnt=0;
			}
	}elseif($pagename =='gallery'){ 
			$SQLI = "select * from tblgallery where idgallery = '".decryptdatafun(trim($primaryid))."'";
 			$RESI= mysqli_query($con,$SQLI);
			$Cnt = mysqli_num_rows($RESI);
			if($Cnt !=0){
				while($row = mysqli_fetch_assoc($RESI)){
					echo $idgallery=enrcryptdatafun(trim($row['idgallery']));
					echo $Sep='|';
					echo $gallerytype=trim($row['gallerytype']);
					echo $Sep='|';
					echo $galleryfile=trim($row['galleryfile']);
				}
			}else{
				echo $Cnt=0;
			}
	}elseif($pagename =='aboutus'){ 
			$SQLI = "select * from tblaboutus where idaboutus = '".decryptdatafun(trim($primaryid))."'";
 			$RESI= mysqli_query($con,$SQLI);
			$Cnt = mysqli_num_rows($RESI);
			if($Cnt !=0){
				while($row = mysqli_fetch_assoc($RESI)){
					echo $idaboutus=enrcryptdatafun(trim($row['idaboutus']));
					echo $Sep='|';
					echo $datatype=trim($row['datatype']);
					echo $Sep='|';
					echo $datainfo=trim($row['datainfo']);
					echo $Sep='|';
					echo $featureimg=trim($row['featureimg']);
				}
			}else{
				echo $Cnt=0;
			}
	}

?>