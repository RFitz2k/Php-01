<!DOCTYPE html>
<html lang="en"> 
<head>
	<?php
	$fitz = "Riley Fitzgerald";
	$mail = "Fitzgeralw1@mymail.nku.edu";
	$phone = "513-111-7175";
	$MS = "MS Office";
	$py = "Python";
	$ja = "Java";
	$sql = "SQL";
	$ht = "HTML/CSS/SASS/LESS";
	$ang = "Angular";
	?>
    <title><?php echo "Riley Fitzgerald's Resume" ?></title>
    
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Riley Fitzgerald's resume">
    <meta name="author" content="Your name">    
    <link rel="shortcut icon" href="favicon.ico"> 
    
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900" rel="stylesheet">
    
    <!-- FontAwesome JS-->
	<script defer src="assets/fontawesome/js/all.min.js"></script>
       
    <!-- Theme CSS -->  
    <link id="theme-style" rel="stylesheet" href="assets/css/pillar-1.css">


</head> 

<body>
    <article class="resume-wrapper text-center position-relative">
	    <div class="resume-wrapper-inner mx-auto text-start bg-white shadow-lg">
		    <header class="resume-header pt-4 pt-md-0">
			    <div class="row">
				    <div class="col-block col-md-auto resume-picture-holder text-center text-md-start">
				        <img class="picture" src="assets/images/profile.jpg" alt="" width="480" height="220">
				    </div><!--//col-->
				    <div class="col">
					    <div class="row p-4 justify-content-center justify-content-md-between">
						    <div class="primary-info col-auto">
							    <h1 class="name mt-0 mb-1 text-white text-uppercase text-uppercase"><?php echo $fitz?></h1>
							    <div class="title mb-3"><?php echo "Cybersecurity Engineer"?></div>
							    <ul class="list-unstyled">
								    <li class="mb-2"><a class="text-link" href="#"><i class="far fa-envelope fa-fw me-2" data-fa-transform="grow-3"></i><?php echo $mail?></a></li>
								    <li><a class="text-link" href="#"><i class="fas fa-mobile-alt fa-fw me-2" data-fa-transform="grow-6"></i><?php echo $phone?></a></li>
							    </ul>
						    </div><!--//primary-info-->
						    <div class="secondary-info col-auto mt-2">
							    <ul class="resume-social list-unstyled">
					                <li class="mb-3"><a class="text-link" href="#"><span class="fa-container text-center me-2"><i class="fab fa-linkedin-in fa-fw"></i></span><?php echo "linkedin.com/in/rileyfitzgerald"?></a></li>
					                <li class="mb-3"><a class="text-link" href="#"><span class="fa-container text-center me-2"><i class="fab fa-github-alt fa-fw"></i></span><?php echo "github.com/"?></a></li>
					                <li><a class="text-link" href="#"><span class="fa-container text-center me-2"><i class="fas fa-globe"></i></span><?php echo "nku.edu"?></a></li>
							    </ul>
						    </div><!--//secondary-info-->
					    </div><!--//row-->
					    
				    </div><!--//col-->
			    </div><!--//row-->
		    </header>
		    <div class="resume-body p-5">
			    <section class="resume-section summary-section mb-5">
				    <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3"><?php echo"Summary"?></h2>
				    <div class="resume-section-content">
					    <p class="mb-0"><?php echo "I am a NKU transfer from UC in my third year of college schooling, I apparently 
						struggle to understand programming and expectations sometimes but it seems like thats coming around now, so not 
						too much to worry about. Im looking forward to working on personal projects upon completion of this class. 
						Fun facts relating to me are that I have 2 pitbulls, Gizmo and Kira, I play pool frequently in the rec room here
						in addition to working out with some regularity, and ive met tons of amazing people on campus already.	"?></p>
				    </div>
			    </section><!--//summary-section-->
			    <div class="row">
				    <div class="col-lg-9">
					    <section class="resume-section experience-section mb-5">
						    <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3"><?php echo"Work Experience"?></h2>
						    <div class="resume-section-content">
							    <div class="resume-timeline position-relative">
								    <article class="resume-timeline-item position-relative pb-5">
									    
									    <div class="resume-timeline-item-header mb-2">
										    <div class="d-flex flex-column flex-md-row">
										        <h3 class="resume-position-title font-weight-bold mb-1"><?php echo"Opener"?></h3>
										        <div class="resume-company-name ms-auto"><?php echo"Overstock Guys"?></div>
										    </div><!--//row-->
										    <div class="resume-position-time"><?php echo"2024 - Present"?></div>
									    </div><!--//resume-timeline-item-header-->
									    <div class="resume-timeline-item-desc">
										    <p><?php echo"Open Boxes and deal with people"?></p>
										    <h4 class="resume-timeline-item-desc-heading font-weight-bold"><?php echo"Achievements:"?></h4>
										    <p><?php echo"Praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident."?></p>
										    <ul>
											    <li><?php echo"Lorem ipsum dolor sit amet, 80% consectetuer adipiscing elit."?></li>
											    <li><?php echo"At vero eos et accusamus et iusto odio dignissimos."?></li>
											    <li><?php echo"Blanditiis praesentium voluptatum deleniti atque corrupti."?></li>
											    <li><?php echo"Maecenas tempus tellus eget."?></li>
										    </ul>
										    <h4 class="resume-timeline-item-desc-heading font-weight-bold"><?php echo"Technologies used:"?></h4>
										    <ul class="list-inline">
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $ang?></span></li>
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $py?></span></li>
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $ja?></span></li>
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $sql?></span></li>
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $ht?></span></li>
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $MS?></span></li>
										    </ul>
									    </div><!--//resume-timeline-item-desc-->

								    </article><!--//resume-timeline-item-->
								    
								    <article class="resume-timeline-item position-relative pb-5">
									    
									    <div class="resume-timeline-item-header mb-2">
										    <div class="d-flex flex-column flex-md-row">
										        <h3 class="resume-position-title font-weight-bold mb-1"><?php echo "IT Intern"?></h3>
										        <div class="resume-company-name ms-auto"><?php echo "Medpace"?></div>
										    </div><!--//row-->
										    <div class="resume-position-time"><?php echo "2023"?></div>
									    </div><!--//resume-timeline-item-header-->
									    <div class="resume-timeline-item-desc">
										    <p><?php echo "Poorly Update internal documents and websites"?></p>
										    <h4 class="resume-timeline-item-desc-heading font-weight-bold"><?php echo "Achievements"?></h4>
										    <p><?php echo "Learned about office culture and etiquitte"?></p>
										    <h4 class="resume-timeline-item-desc-heading font-weight-bold"><?php echo "Technologies used:"?></h4>
										    <ul class="list-inline">
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $ang?></span></li>
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $py?></span></li>
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $ja?></span></li>
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $sql?></span></li>
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $ht?></span></li>
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $MS?></span></li>
										    </ul>
									    </div><!--//resume-timeline-item-desc-->

								    </article><!--//resume-timeline-item-->
								    
								    <article class="resume-timeline-item position-relative pb-5">
									    
									    <div class="resume-timeline-item-header mb-2">
										    <div class="d-flex flex-column flex-md-row">
										        <h3 class="resume-position-title font-weight-bold mb-1"><?php echo "Co-Founder & Lead Developer"?></h3>
										        <div class="resume-company-name ms-auto"><?php echo "To-do Lists"?></div>
										    </div><!--//row-->
										    <div class="resume-position-time"><?php echo "2015 - 2019"?></div>
									    </div><!--//resume-timeline-item-header-->
									    <div class="resume-timeline-item-desc">
										    <p><?php echo "Role description filler I enjoy editing things for things I havent done this will be a good project to learn from however so I really hope I do well on it"?></p>
										    <p><?php echo "Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes."?></p>
										    <h4 class="resume-timeline-item-desc-heading font-weight-bold"><?php echo "Technologies used:"?></h4>
										    <ul class="list-inline">
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $ang?></span></li>
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $py?></span></li>
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $ja?></span></li>
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $sql?></span></li>
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $ht?></span></li>
											    <li class="list-inline-item"><span class="badge bg-secondary badge-pill"><?php echo $MS?></span></li>
										    </ul>
									    </div><!--//resume-timeline-item-desc-->

								    </article><!--//resume-timeline-item-->			    
								    
							    </div><!--//resume-timeline-->
					    
						    </div>
					    </section><!--//projects-section-->
				    </div>
				    <div class="col-lg-3">
					    <section class="resume-section skills-section mb-5">
						    <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3"><?php echo"Skills & Tools"?></h2>
						    <div class="resume-section-content">
						        <div class="resume-skill-item">
							        <ul class="list-unstyled mb-4">
								        <li class="mb-2">
								            <div class="resume-skill-name"><?php echo $MS?></div>
									        <div class="progress resume-progress">
											    <div class="progress-bar theme-progress-bar-dark" role="progressbar" style="width: 98%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
											</div>
								        </li>
								        <li class="mb-2">
								            <div class="resume-skill-name"><?php echo $py?></div>
									        <div class="progress resume-progress">
											    <div class="progress-bar theme-progress-bar-dark" role="progressbar" style="width: 94%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
											</div>
								        </li>
								        <li class="mb-2">
								            <div class="resume-skill-name"><?php echo $ja?></div>
									        <div class="progress resume-progress">
											    <div class="progress-bar theme-progress-bar-dark" role="progressbar" style="width: 96%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
											</div>
								        </li>
								        
								        <li class="mb-2">
								            <div class="resume-skill-name"><?php echo $sql?></div>
									        <div class="progress resume-progress">
											    <div class="progress-bar theme-progress-bar-dark" role="progressbar" style="width: 92%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
											</div>
								        </li>
								        <li class="mb-2">
								            <div class="resume-skill-name"><?php echo $ht?></div>
									        <div class="progress resume-progress">
											    <div class="progress-bar theme-progress-bar-dark" role="progressbar" style="width: 96%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
											</div>
								        </li>
							        </ul>
						        </div><!--//resume-skill-item-->
						        <div class="resume-skill-item">
						            <h4 class="resume-skills-cat font-weight-bold"><?php echo "Others"?></h4>
						            <ul class="list-inline">
							            <li class="list-inline-item"><span class="badge badge-light"><?php echo $MS?></span></li>
							            <li class="list-inline-item"><span class="badge badge-light"><?php echo $ja?></span></li>
							            <li class="list-inline-item"><span class="badge badge-light"><?php echo "Git"?></span></li>
							            <li class="list-inline-item"><span class="badge badge-light"><?php echo "Visual Studio"?></span></li>
						            </ul>
						        </div><!--//resume-skill-item-->
						    </div><!--resume-section-content-->
					    </section><!--//skills-section-->
					    <section class="resume-section education-section mb-5">
						    <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3"><?php echo "Education"?></h2>
						    <div class="resume-section-content">
							    <ul class="list-unstyled">
								    <li class="mb-2">
								        <div class="resume-degree font-weight-bold"><?php echo "Bachelors cyber security"?></div>
								        <div class="resume-degree-org"><?php echo "Northern Kentucky University"?></div>
								        <div class="resume-degree-time"><?php echo "2025-present"?></div>
								    </li>
								    <li>
								        <div class="resume-degree font-weight-bold"><?php echo "Bachelors IT"?></div>
								        <div class="resume-degree-org"><?php echo "University of Cincinnati"?></div>
								        <div class="resume-degree-time"><?php echo "2022-2025"?></div>
								    </li>
							    </ul>
						    </div>
					    </section><!--//education-section-->
					    <section class="resume-section reference-section mb-5">
						    <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3"><?php echo "Awards"?></h2>
						    <div class="resume-section-content">
							    <ul class="list-unstyled resume-awards-list">
								    <li class="mb-2 ps-4 position-relative">
								        <i class="resume-award-icon fas fa-trophy position-absolute" data-fa-transform="shrink-2"></i>
								        <div class="resume-award-name"><?php echo "Rochester Innovation"?></div>
								        <div class="resume-award-desc"><?php echo "Given by the university of rochester for excelling students in high school"?></div>
								    </li>
							    </ul>
						    </div>
					    </section><!--//interests-section-->
					    <section class="resume-section language-section mb-5">
						    <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3"><?php echo"Languages"?></h2>
						    <div class="resume-section-content">
							    <ul class="list-unstyled resume-lang-list">
								    <li class="mb-2"><span class="resume-lang-name font-weight-bold"><?php echo"English"?></span> <small class="text-muted font-weight-normal"><?php echo "(Native)"?></small></li>
							    </ul>
						    </div>
					    </section><!--//language-section-->
					    <section class="resume-section interests-section mb-5">
						    <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3"><?php echo "Interests"?></h2>
						    <div class="resume-section-content">
							    <ul class="list-unstyled">
								    <li class="mb-1"><?php echo "Climbing"?></li>
								    <li class="mb-1"><?php echo "Skiing"?></li>
								    <li class="mb-1"><?php echo "Pool"?></li>
							    </ul>
						    </div>
					    </section><!--//interests-section-->
					    
				    </div>
			    </div><!--//row-->
				<section class="resume-section experience-section mb-5">
					<h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3"><?php echo "Projects"?></h2>
					<div class="row mt-4">
						<div class="col-md-4">
							<div class="card">
								<img src="path-to-project-image1.jpg" alt="Project 1" class="card-img-top">
								<div class="card-body">
									<h5 class="card-title"><?php echo "Programming"?></h5>
									<p class="card-text"><?php echo "Made a bad dice game in java"?></p>
									<a href="btn btn-outline-primary" href="#"><?php echo "doesnt exist.com"?></a>
								</div>
							</div>
						</div>
						<div class="col-md-4">
							<div class="card">
								<img src="path-to-project-image2.jpg" alt="Project 2" class="card-img-top">
								<div class="card-body">
									<h5 class="card-title"><?php echo "Security Cert"?></h5>
									<p class="card-text"><?php echo "Google Security Cert"?></p>
									<a href="btn btn-outline-primary" href="#"><?php echo "doesnt exist.com"?></a>
								</div>
							</div>
						</div>
						<div class="col-md-4">
							<div class="card">
								<img src="path-to-project-image3.jpg" alt="Project 3" class="card-img-top">
								<div class="card-body">
									<h5 class="card-title"><?php echo "MC Mod"?></h5>
									<p class="card-text"><?php echo "Tried to make a minecraft mod to track arrow trajectory"?></p>
									<a href="btn btn-outline-primary" href="#"><?php echo "doesnt exist.com"?></a>
								</div>
							</div>
						</div>
					</div>
				</section><!--//projects-section-->
		    </div><!--//resume-body-->
		    
		    
	    </div>
    </article> 

    
    <footer class="footer text-center pt-2 pb-5">
	    <!--/* This template is free as long as you keep the footer attribution link. If you'd like to use the template without the attribution link, you can buy the commercial license via our website: themes.3rdwavemedia.com Thank you for your support. :) */-->
        <small class="copyright"><?php echo"Designed with "?> <span class="sr-only">love</span><i class="fas fa-heart"></i> <?php echo"by ", $fitz?></small>
    </footer>

    

</body>
</html> 

