<div id='message'>
	<div class='about-page'>
		<section id='location_solution_description' class='about-intro pagebreak' aria-labelledby='about-intro-heading'>
			<div class='about-intro-copy'>
				<h2 id='about-intro-heading'>Intro</h2>
				<p class='about-lede'>Share a precise spot with a few words.</p>
				<p>A Wolo Code uses a city or region reference and three words to identify a point on the map. Share it to help someone find a gate, an entrance, or a meeting spot.</p>
				<a class='about-example' href='/bengaluru.leopard.lotus.guitar'>
					<span>Try Lalbagh Glass House</span>
					<code>\ Bengaluru leopard lotus guitar /</code>
				</a>
				<p>You can create and open codes without signing in</p>
				<?php require __DIR__ . '/../Fragment/About_web_app_link.php'; ?>
			</div>
			<?php $demoVideoUrl = ($_GET['mode'] ?? '') === 'prod' ? 'https://wolo-codes.web.app/about/wolo-core.mp4' : '/about/wolo-core.mp4'; ?>
			<div class='about-demo'>
				<video class='about-demo-video' aria-label='Wolo Code demo' width='1080' height='1920' controls playsinline muted preload='none' poster='/about/wolo-core-poster.png'>
					<source src='<?= $demoVideoUrl ?>' type='video/mp4'>
					<track kind='captions' src='/about/wolo-core.vtt' srclang='en' label='English'>
				</video>
				<button class='about-demo-sound' type='button' aria-label='Unmute' title='Unmute' data-muted='true' hidden>
					<svg viewBox='0 0 24 24' width='24' height='24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true' focusable='false'>
						<path d='M11 5 6 9H3v6h3l5 4z'/>
						<path class='about-demo-muted-mark' d='m16 9 6 6m0-6-6 6'/>
						<path class='about-demo-sound-waves' d='M15 9a4 4 0 0 1 0 6m3-9a8 8 0 0 1 0 12'/>
					</svg>
				</button>
			</div>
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

		<section id='app_homepage_summary' class='about-section pagebreak'>
			<h2>Data use</h2>
			<p>
				You can use the public location tools without signing in.
				Signing in with <em>Google</em> or <em>Facebook</em> is optional and is used only when you choose account features, such as viewing your account profile in the app or saving and opening your saved Wolo Code addresses.
			</p>
			<p>
				When you sign in with Google or Facebook, Wolo Code requests basic profile information such as your name and email address so the app can identify your account, show your signed-in profile, and associate saved addresses with you.
				Wolo Code does <strong>not</strong> request account access to read your <em>Gmail</em>, <em>contacts</em>, <em>calendar</em>, <em>Drive</em> files, Facebook posts, friends list, messages, or other unrelated Google or Facebook data.
			</p>
			<p>
				For details on how user information is collected, used, and protected, read the
				<a href='/policy' data-target='policy' class='content-link XURL'>Wolo Code Privacy Policy</a>.<br>
				For details on the terms of use of the app, read the
				<a href='/terms' data-target='terms' class='content-link XURL'>Wolo Code Terms of Use</a>.
			</p>
			<p>
				<small>Google and Facebook are trademarks of their respective owners. Wolo Code is not affiliated with, endorsed by, or sponsored by Google or Facebook and their parent organizations: Alphabet and Meta</small>
			</p>
		</section>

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
			<div id='location_title' class='about-title-illustration' role='img' aria-label='Wolo Code: Word-Based Address'>
				<?php includeSVG($id, 'location_title'); ?>
			</div>
			<?php require __DIR__ . '/../Fragment/About_app_links.php'; ?>
		</section>
	</div>
</div>
<?php require('../HTML/Fragment/Component_bottom_nav.php') ?>
