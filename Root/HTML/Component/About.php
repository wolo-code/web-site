<?php
$woloExamples = [
	[
		'title' => 'Giga Texas — Door',
		'place' => 'Austin, USA',
		'ref' => 'Austin',
		'words' => 'jackal quick mask',
		'slug' => 'austin.jackal.quick.mask',
	],
	[
		'title' => 'Boudhanath Stupa — SE 2nd Level corner',
		'place' => 'Kathmandu, Nepal',
		'ref' => 'Kathmandu',
		'words' => 'mask net soil',
		'slug' => 'kathmandu.mask.net.soil',
	],
	[
		'title' => 'Everest Base Camp',
		'place' => 'Khumjung, Nepal',
		'ref' => 'Nepal 35',
		'words' => 'turnip pocket earth',
		'slug' => 'nepal-35.turnip.pocket.earth',
	]
];
?>
<div id='message'>
	<div class='about-page'>
		<h1 class='about-headline'>
			Share any spot in your city with <span>three everyday words</span>
		</h1>
		<figure class='about-comparison'>
			<figcaption>One spot, two ways to share it</figcaption>
			<div class='about-address'>
				<strong>Street address</strong>
				Near the Glass House,<br>
				Lalbagh Botanical Garden,<br>
				Mavalli, Bengaluru,<br>
				Karnataka 560004, India
			</div>
			<svg class='about-arrow' viewBox='0 0 80 40' fill='none' stroke='currentColor' stroke-width='3' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true'>
				<path d='M5 29Q33 2 74 21m-14-15 14 15-20 5'/>
			</svg>
			<div class='about-share'>
				<strong>Wolo Code</strong>
				<div translate='no'>
					<span class='about-city'>Bengaluru</span>
					<div class='about-words'>
						<span>
							<svg viewBox='0 0 80 80' aria-hidden='true'>
								<g fill='#f5ad43' stroke='#492f29' stroke-width='2.5'>
									<circle cx='17' cy='20' r='12'/><circle cx='63' cy='20' r='12'/>
									<path d='M40 11C19 11 9 27 9 46S26 71 40 71 71 65 71 46 61 11 40 11Z'/>
								</g>
								<path fill='#fff3d8' d='M40 44C20 38 16 61 40 65 64 61 60 38 40 44'/>
								<g fill='#492f29'>
									<circle cx='28' cy='39' r='3'/><circle cx='52' cy='39' r='3'/>
									<circle cx='40' cy='26' r='3'/><circle cx='31' cy='21' r='3.5'/><circle cx='49' cy='21' r='3.5'/>
									<path d='M34 47Q40 44 46 47L40 53Z'/>
								</g>
								<g fill='none' stroke='#492f29' stroke-linecap='round'>
									<path stroke-width='4' d='M17 40q6-1 2-7m-3 16 2 3m45-12q-6-1-2-7m3 16-2 3'/>
									<path stroke-width='2' d='M40 52v3q-4 6-9 1m9-1q4 6 9 1'/>
								</g>
							</svg>
							leopard
						</span>
						<span>
							<svg viewBox='0 0 80 80' aria-hidden='true'>
								<ellipse cx='40' cy='62' rx='34' ry='7' fill='#469c87'/>
								<g stroke='#9f365f' stroke-width='2' stroke-linejoin='round'>
									<path fill='#f580a3' d='M40 60Q9 57 16 18Q40 27 40 60Q71 57 64 18Q40 27 40 60Z'/>
									<path fill='#ffcee0' d='M40 8Q14 36 40 60Q66 36 40 8Z'/>
									<path fill='#ff9abe' d='M40 60Q12 64 4 34Q30 34 40 60Q68 64 76 34Q50 34 40 60Z'/>
								</g>
							</svg>
							lotus
						</span>
						<span>
							<svg viewBox='0 0 80 80' aria-hidden='true'>
								<g transform='rotate(38 40 40)' stroke='#573127' stroke-width='2'>
									<path fill='#9c5531' d='M37 43V15L35 3H45L43 15V43Z'/>
									<path fill='#efa044' d='M40 31Q25 31 27 44C29 50 21 50 21 61C21 81 59 81 59 61C59 50 51 50 53 44Q55 31 40 31Z'/>
									<circle cx='40' cy='48' r='7' fill='#573127' stroke='#ffe0a2'/>
									<path stroke-width='4' d='M32 63H48'/>
									<path d='M33 6H47M34 11H46'/>
									<path stroke='#fff1cf' stroke-width='1' d='M39 15V62M41 15V62'/>
								</g>
							</svg>
							guitar
						</span>
					</div>
				</div>
			</div>
		</figure>
		<section id='location_solution_description' class='about-intro pagebreak' aria-labelledby='about-intro-heading'>
			<div class='about-intro-copy'>
				<h2 id='about-intro-heading' class='about-lede'>&ldquo;Meet me at pillar <em>#11</em>&rdquo;</h2>
				<p>At a busy station, a pillar number tells you exactly where to meet. What if every spot in your city had a number like that?</p>
				<p>Imagine invisible pillars about two metres apart. Each has a long number. Wolo turns it into <strong>three everyday words</strong>.</p>
				<p>Share the city and those words. Your friend can open the same spot on the map.</p>
			</div>

			<figure class='about-explorer'>
				<div class='about-scene' role='group' aria-label='Virtual pillars at Lalbagh Glass House'>
					<img src='/about/lalbagh-garden.jpg' alt='Illustration of the plaza outside Lalbagh Glass House in Bengaluru' width='1280' height='853' fetchpriority='high'>
					<span class='about-distance' aria-hidden='true'>1 m</span>
					<?php
					// Read the three 10-bit dictionary indices as one number for the analogy.
					// These adjacent east-west points share leopard (474) and lotus (499).
					foreach ([386 => 'guide', 387 => 'guitar', 388 => 'hair'] as $index => $word):
						$number = number_format((474 * 1024 + 499) * 1024 + $index);
					?>
					<button type='button' class='about-post' translate='no' aria-pressed='<?= $index === 387 ? "true" : "false" ?>'
						aria-label='Pillar <?= $number ?>, leopard lotus <?= $word ?>' disabled>
						<span class='about-coverage' aria-hidden='true'></span>
						<span class='about-beam' aria-hidden='true'></span>
						<span class='about-post-number' aria-hidden='true'><span>474</span>,<span>499</span>,<span><?= $index ?></span></span>
						<span class='about-plaque' aria-hidden='true' translate='no'>\ <span>leopard</span> <span>lotus</span> <span><?= $word ?></span> <span>/</span></span>
					</button>
					<?php endforeach; ?>
				</div>
				<figcaption>
					<span>Lalbagh Glass House, Bengaluru</span>
					<span class='about-prompt' hidden>Tap another pillar</span>
				</figcaption>
			</figure>
		</section>

		<section id='how_wolo_works' class='about-section about-how' aria-labelledby='about-how-heading'>
			<div class='about-section-head'>
				<h2 id='about-how-heading'>Where should we meet?</h2>
				<p>&ldquo;I&rsquo;m at Lalbagh&rdquo; could leave your guest at the park gate while you wait by the Glass House. Here&rsquo;s how to meet at the same spot.</p>
			</div>
			<?php require __DIR__ . '/../Fragment/About_demo.php'; ?>
			<ol class='about-steps'>
				<li class='about-step'>
					<h3>Pick any spot</h3>
					<p>Tap the map where you want to meet. Wolo shows the code for the nearest virtual pillar.</p>
				</li>
				<li class='about-step'>
					<h3>Share the code or link</h3>
					<p>Say &ldquo;Bengaluru, leopard lotus guitar&rdquo; or send the link. Away from a city, use the region and its number with the three words.</p>
				</li>
				<li class='about-step'>
					<h3>Open and walk right there</h3>
					<p>Your guest enters the code or opens the link. Wolo works backwards from the words to drop a pin at the same spot. Tap <strong>Navigate</strong> for directions.</p>
				</li>
			</ol>
		</section>

		<?php
		$appLinksLabel = 'Ways to use Wolo Code';
		require __DIR__ . '/../Fragment/About_app_links.php';
		unset($appLinksLabel);
		?>

		<section id='why_wolo' class='about-pillars' aria-label='Key highlights'>
			<div class='about-pillar'>
				<strong>Meter-level accuracy</strong>
				<span>Two nearby doors can have different codes. Phone GPS accuracy varies.</span>
			</div>
			<div class='about-pillar'>
				<strong>Works offline</strong>
				<span>After a first visit, you can use saved city data offline. New map areas need a connection.</span>
			</div>
			<div class='about-pillar'>
				<strong>No street address needed</strong>
				<span>Use a regional code to share a lakeside picnic spot or the start of a hiking trail.</span>
			</div>
		</section>

		<section id='real_world_examples' class='about-section about-examples' aria-labelledby='about-examples-heading'>
			<div class='about-section-head'>
				<h2 id='about-examples-heading'>Real Wolo Code examples</h2>
			</div>
			<div class='about-examples-grid'>
				<?php foreach ($woloExamples as $example): ?>
				<?php $copyValue = '\\ ' . $example['ref'] . ' ' . $example['words'] . ' /'; ?>
				<article class='about-example-card'>
					<div class='about-example-place'>
						<h3><?= htmlspecialchars($example['title'], ENT_QUOTES, 'UTF-8') ?></h3>
						<span><?= htmlspecialchars($example['place'], ENT_QUOTES, 'UTF-8') ?></span>
					</div>
					<div class='about-example-actions'>
						<button type='button' class='about-copy-btn' data-copy='<?= htmlspecialchars($copyValue, ENT_QUOTES, 'UTF-8') ?>' aria-label='Copy Wolo Code for <?= htmlspecialchars(strip_tags($example['title']), ENT_QUOTES, 'UTF-8') ?>'>
							<svg viewBox='0 0 24 24' width='14' height='14' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true' focusable='false'>
								<rect x='9' y='9' width='13' height='13' rx='2'/>
								<path d='M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1'/>
							</svg>
							<svg class='about-copied' viewBox='0 0 24 24' width='18' height='18' fill='none' stroke='currentColor' stroke-width='2' aria-hidden='true'><path d='M4 12l5 5L20 6'/></svg>
						</button>
						<a class='about-example-open' href='/<?= htmlspecialchars($example['slug'], ENT_QUOTES, 'UTF-8') ?>.' aria-label='Open <?= htmlspecialchars($example['title'], ENT_QUOTES, 'UTF-8') ?> on map'>
							<svg viewBox='0 0 24 24' width='18' height='18' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true'>
								<path d='M14 3h7v7m0-7L10 14M10 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5'/>
							</svg>
						</a>
					</div>
					<code class='about-wcode-lockup about-wcode-lockup-compact' translate='no'>
						<span class='about-wcode-slash-open' aria-hidden='true'>\</span>
						<span class='about-wcode-ref'><?= htmlspecialchars($example['ref'], ENT_QUOTES, 'UTF-8') ?></span>
						<span class='about-wcode-words'><?= htmlspecialchars($example['words'], ENT_QUOTES, 'UTF-8') ?> <span class='about-wcode-slash-close' aria-hidden='true'>/</span></span>
					</code>
				</article>
				<?php endforeach; ?>
			</div>
		</section>

		<div class='about-grid about-showcase-grid'>
			<section id='location_qr' class='about-section about-card pagebreak'>
				<h2>Wolo Code Labels</h2>
				<div class='about-media-frame'>
					<?php $img_title='location_label'; $ext='svg'; $extern='true'; $alt='An example Wolo Code label next to the front door it identifies'; $center='true'; require('Fragment/Component_image.php') ?>
				</div>
				<p>Print a label for your door or gate. Visitors can scan it with the app or type the code at wolo.codes.</p>
				<div class='about-card-links'>
					<a class='content-link XURL' href='/labels' data-target='labels' data-title='Labels'>Browse sample labels &rarr;</a>
					<a class='content-link' href='/label'>Create a label &rarr;</a>
				</div>
			</section>
			<section id='location_app_intro' class='about-section about-card pagebreak'>
				<h2>App</h2>
				<div class='about-media-frame'>
					<?php $img_title='location_demo_map'; $ext='svg'; $extern='true'; $alt='An example map showing a location and its Wolo Code'; $center='true'; require('Fragment/Component_image.php') ?>
				</div>
				<p>Tap the map or enter a Wolo Code, DIGIPIN or Plus Code to find a spot and get directions.</p>
				<div class='about-card-links'>
					<a class='content-link' href='/'>Open web app &rarr;</a>
					<a class='content-link XURL' href='/features' data-target='features' data-title='Features'>Explore all features &rarr;</a>
				</div>
			</section>
		</div>

		<nav class='about-resources' aria-label='Learn more'>
			Learn more:
			<a class='content-link XURL' href='/faq' data-target='faq' data-title='FAQ'>FAQ</a> &middot;
			<a class='content-link XURL' href='/gis_integration' data-target='gis_integration' data-title='GIS integration guide'>GIS integration guide</a> &middot;
			<a class='content-link XURL' href='/paper' data-target='paper' data-title='Paper'>Technical Paper</a>
		</nav>

		<section class='about-section about-downloads'>
			<h2>Get Wolo Code</h2>
			<div id='location_title' class='about-title-illustration' role='img' aria-label='Wolo Code, digital words address'>
				<img src='/logo_full.svg' width='228' height='50' alt=''>
				<span>digital words address</span>
			</div>
			<?php require __DIR__ . '/../Fragment/About_app_links.php'; ?>
		</section>

		<section id='app_homepage_summary' class='about-section about-data-use pagebreak'>
			<h2>Data use</h2>
			<?php require __DIR__ . '/../Fragment/About_data_use.php'; ?>
		</section>
	</div>
</div>
<?php if (empty($bPublish)): ?>
<script src='/JS/Base/About_demo.js?v=<?= (int)@filemtime(__DIR__ . '/../../JS/Base/About_demo.js') ?>' defer></script>
<?php endif; ?>
<?php require('../HTML/Fragment/Component_bottom_nav.php') ?>
