<?php
	require_once("conn.php");
	$type = trim($_POST['type']);	
	
	if($type=='getroutefare'){
    	$route = trim($_POST['route']);	
    	$passtype = trim($_POST['passtype']);	
        if($passtype=='monthly'){
           $routefarefield='routefare'; 
        }elseif($passtype=='anually'){
           $routefarefield='routefareanually'; 
        }elseif($passtype=='halfyearly'){
           $routefarefield='routefarehalfyearly'; 
        }
        $rspassfar=mysqli_query($con,"select $routefarefield as routefarefield from tblroute where idroute='".$route."'");
         $cntpf=mysqli_num_rows($rspassfar);
        if($cntpf>0){
            $passfarearr=mysqli_fetch_assoc($rspassfar);
            echo $passfare=$passfarearr['routefarefield'];
        }else{
            echo "0";
        }
        
	}
?>