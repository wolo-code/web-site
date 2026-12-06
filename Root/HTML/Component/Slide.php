<?php
$renderSlideImage = static function ($img_title, $external = true) {
	$id = 'about';
	$ext = 'svg';
	$alt = '';
	$center = true;
	if ($external) {
		$extern = true;
	}
	require 'Fragment/Component_image.php';
};
?>
<div id='message'>
	<div class='h_faded_bar about-slide'>

		<div id='location_title'>
			<?php includeSVG('about', 'location_title'); ?>
		</div>

		<div id='location_solution_description' class='pagebreak'>
			<h2><span class='bullet'>•</span><span>Intro</span></h2>
			<p class='indent-b'>
				<strong>Wolo Code</strong> is a location app by <em>Wolo</em> that converts map locations into short, word-based address codes and converts those codes back into map locations.<br>
				The app helps users search for a place, select a point on a map, generate a <em>Wolo Code</em> for that point, decode an existing <em>Wolo Code</em>, and share or save useful addresses
			</p>
			<?php require __DIR__ . '/../Fragment/About_app_links.php'; ?>
			<?php require __DIR__ . '/../Fragment/About_demo.php'; ?>
			<?php $renderSlideImage('location_solution_description'); ?>
		</div>

		<div id='location_problem_statement' class='pagebreak'>
			<h2><span class='bullet'>•</span>The address <span class='key'>Problem</span></h2>
			<?php $renderSlideImage('location_problem_statement'); ?>
		</div>

		<div id='location_problem_description' class='pagebreak'>
			<?php $renderSlideImage('location_problem_description'); ?>
		</div>

		<div id='location_solution_statement' class='pagebreak'>
			<h2><span class='bullet'>•</span>The words <span class='key'>Solution</span></h2>
			<?php $renderSlideImage('location_solution_statement'); ?>
		</div>

		<div id='location_door' class='pagebreak'>
			<?php $renderSlideImage('location_door'); ?>
		</div>

		<div id='location_simplification' class='pagebreak'>
			<?php $renderSlideImage('location_simplification'); ?>
		</div>

		<div id='location_qr' class='pagebreak'>
			<h2><span class='bullet'></span>Wolo Code <span class='key'>Labels</span></h2>
			<?php $renderSlideImage('location_label'); ?>
		</div>

		<div id='location_app_intro' class='pagebreak'>
			<h2><span class='bullet'></span><span class='key'>App</span></h2>

			<div id='location_app_demo_map'>
				<?php $renderSlideImage('location_demo_map', false); ?>
			</div>

			<div class='pagebreak'>
				<?php $renderSlideImage('location_app_intro'); ?>
			</div>
		</div>

		<div id='app_homepage_summary' class='pagebreak'>
			<h2><span class='bullet'>•</span><span>Data use</span></h2>
			<?php require __DIR__ . '/../Fragment/About_data_use.php'; ?>
		</div>

		<div id='locaiton_appendix' class='pagebreak'>
			<h2><span class='bullet'></span><span class='key'>Appendix</span></h2>
			<ol id='locaiton_appendix_list'>
				<li>Each city can have over a billion unique addresses. <span>( 1bn 73mn &amp; 741,824 precisely )</span></li>
				<li>Ground address - within a city, with 2m resolution</li>
				<li>Words from a limited <a class='link' href='https://wcodes.org/wordlist'>list</a> of only 1024 words</li>
				<li>Read the full mathematical derivation and algorithm in the <a class='content-link XURL' href='/paper' data-target='paper' data-title='Paper'>Technical Paper</a></li>
			</ol>
		</div>

		<section class='about-downloads'>
			<h2>Get Wolo Code</h2>
			<?php require __DIR__ . '/../Fragment/About_app_links.php'; ?>
		</section>

	</div>
</div>
<?php require('../HTML/Fragment/Component_bottom_nav.php') ?>
