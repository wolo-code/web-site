<div id='message'>
	<div class='about-page'>
		<section id='location_solution_description' class='about-intro pagebreak' aria-labelledby='about-intro-heading'>
			<div class='about-intro-copy'>
				<h2 id='about-intro-heading' class='about-lede'>Share a precise spot with a few everyday words</h2>
				<p>Three everyday words and a city or region reference make up a Wolo Code. Share one to help someone find a gate, entrance, or meeting spot. Open a code someone sends you to see the spot on the map.</p>
				<div class='about-example'>
					<code id='about-sample-code'><span>\ Bengaluru</span><span class='about-sample-words'>leopard lotus guitar /</span></code>
					<a href='/bengaluru.leopard.lotus.guitar.' aria-describedby='about-sample-code'>Try Lalbagh Glass House</a>
				</div>
				<p>You can create and open codes without signing in</p>
				<?php
				$appLinksLabel = 'Ways to use Wolo Code';
				require __DIR__ . '/../Fragment/About_app_links.php';
				unset($appLinksLabel);
				?>
			</div>
			<?php require __DIR__ . '/../Fragment/About_demo.php'; ?>
		</section>

		<div class='about-grid'>
			<section id='location_problem_statement' class='about-section pagebreak'>
				<h2>The address Problem</h2>
				<p>A street address can get someone to the right building and still leave them looking for the entrance. Parks, trailheads, and meeting spots may have no street address of their own</p>
			</section>
			<section id='location_solution_statement' class='about-section pagebreak'>
				<h2>The words Solution</h2>
				<p>Choose the exact spot on the map and share its Wolo Code. The recipient can open the link or enter the full code to see that same point</p>
			</section>
			<section id='location_qr' class='about-section pagebreak'>
				<h2>Wolo Code Labels</h2>
				<p>Print a Wolo Code label for a gate, shop, or entrance. Visitors can read the code or scan the label in the app to find the spot</p>
				<?php $img_title='location_label'; $ext='svg'; $extern='true'; $alt='An example Wolo Code label next to the front door it identifies'; $center='true'; require('Fragment/Component_image.php') ?>
			</section>
			<section id='location_app_intro' class='about-section pagebreak'>
				<h2>App</h2>
				<p>Search for a place or select a point on the map to get its Wolo Code. Open a code someone sends you to view the spot and get directions</p>
				<?php $img_title='location_demo_map'; $ext='svg'; $extern='true'; $alt='An example map showing a location and its Wolo Code'; $center='true'; require('Fragment/Component_image.php') ?>
			</section>
		</div>
		<p class='about-slide-link'><a class='content-link XURL' href='/slide' data-target='slide' data-title='Slide'>View the illustrated version</a></p>

		<section id='locaiton_appendix' class='about-section about-appendix pagebreak'>
			<h2>Appendix</h2>
			<ul id='locaiton_appendix_list'>
				<li>1,073,741,824 possible three-word combinations per city or region reference</li>
				<li>Approximately 2 m between points on the address grid</li>
				<li>1,024 words in the <a class='link' href='https://wcodes.org/wordlist'>public wordlist</a></li>
			</ul>
			<p>Read the algorithm and derivation in the <a class='content-link XURL' href='/paper' data-target='paper' data-title='Paper'>Technical Paper</a></p>
		</section>

		<section class='about-section about-downloads'>
			<h2>Get Wolo Code</h2>
			<div id='location_title' class='about-title-illustration' role='img' aria-label='Wolo Code, digital words address'>
				<?php includeSVG($id, 'location_title'); ?>
			</div>
			<?php require __DIR__ . '/../Fragment/About_app_links.php'; ?>
		</section>

		<section id='app_homepage_summary' class='about-section about-data-use pagebreak'>
			<h2>Data use</h2>
			<?php require __DIR__ . '/../Fragment/About_data_use.php'; ?>
		</section>
	</div>
</div>
<?php require('../HTML/Fragment/Component_bottom_nav.php') ?>
