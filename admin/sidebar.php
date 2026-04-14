<nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
	<div class="sb-sidenav-menu">
		<div class="nav">
			<div class="sb-sidenav-menu-heading">Core</div>
			<a class="nav-link" href="dashboard.php">
				<div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
				Dashboard
			</a>
			<div class="sb-sidenav-menu-heading">Website</div>
			<a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#websitepages" aria-expanded="false" aria-controls="websitepages">
				<div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
				Website Pages
				<div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
			</a>
			<div class="collapse" id="websitepages" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
				<nav class="sb-sidenav-menu-nested nav">
					<a class="nav-link" href="slider.php">Slider</a>
					<a class="nav-link" href="aboutus.php">About Us</a>
					<!--<a class="nav-link" href="gallery.php">Gallery</a>-->
					<a class="nav-link" href="showcontactlist.php">Contact Us Report</a>
				</nav>
			</div>
			<div class="sb-sidenav-menu-heading">Bus Pass</div>
			<a class="nav-link" href="route.php">
                <div class="sb-nav-link-icon"><i class="fas fa-route"></i></div>
                Route
            </a>
			<a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#verificationpages" aria-expanded="false" aria-controls="verificationpages">
				<div class="sb-nav-link-icon"><i class="fas fa-check-circle"></i></div>
				Verification
				<div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
			</a>
			<div class="collapse" id="verificationpages" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
				<nav class="sb-sidenav-menu-nested nav">
					<a class="nav-link" href="studentverification.php">Student Verification</a>
					<a class="nav-link" href="busmanagerverification.php">Bus Manager Verification</a>
					<a class="nav-link" href="passverfication.php">Pass Verification</a>
				</nav>
			</div>
			<a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#reportpages" aria-expanded="false" aria-controls="reportpages">
				<div class="sb-nav-link-icon"><i class="fas fa-list"></i></div>
				Report
				<div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
			</a>
			<div class="collapse" id="reportpages" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
				<nav class="sb-sidenav-menu-nested nav">
					<a class="nav-link" href="buspassreport.php">Bus Pass Report</a>
					<a class="nav-link" href="attendancereport.php">Presenty Report</a>
				</nav>
			</div>
			<div class="sb-sidenav-menu-heading">Setting</div>
			<a class="nav-link" href="logout.php">
                <div class="sb-nav-link-icon"><i class="fas fa-cog"></i></div>
                Logout
            </a>
			
		</div>
	</div>
</nav>