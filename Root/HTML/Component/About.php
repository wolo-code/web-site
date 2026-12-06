<?php
$woloExamples = [
	[
		'tag' => 'Park landmark',
		'title' => 'Lalbagh Glass House',
		'place' => 'Bengaluru, India',
		'ref' => 'Bengaluru',
		'words' => 'leopard lotus guitar',
		'slug' => 'bengaluru.leopard.lotus.guitar',
		'note' => 'Pinpoints the Glass House entrance inside the botanical garden.'
	],
	[
		'tag' => 'Building door',
		'title' => 'Giga Texas — Door',
		'place' => 'Austin, USA',
		'ref' => 'Austin',
		'words' => 'jackal quick mask',
		'slug' => 'austin.jackal.quick.mask',
		'note' => 'Identifies one specific door on a large campus.'
	],
	[
		'tag' => 'Specific corner',
		'title' => 'Boudhanath Stupa — SE 2nd Level corner',
		'place' => 'Kathmandu, Nepal',
		'ref' => 'Kathmandu',
		'words' => 'mask net soil',
		'slug' => 'kathmandu.mask.net.soil',
		'note' => 'Marks an exact meeting spot on a multi-level landmark.'
	],
	[
		'tag' => 'Region code (no street)',
		'title' => 'Everest Base Camp',
		'place' => 'Khumjung, Nepal',
		'ref' => 'Nepal 35',
		'words' => 'turnip pocket earth',
		'slug' => 'nepal-35.turnip.pocket.earth',
		'note' => 'Uses a named regional anchor where no city or street address exists.'
	]
];
?>
<div id='message'>
	<div class='about-page'>
		<section id='location_solution_description' class='about-intro pagebreak' aria-labelledby='about-intro-heading'>
			<div class='about-intro-copy'>
				<p class='about-eyebrow'>Wolo Code &middot; Digital words address</p>
				<h2 id='about-intro-heading' class='about-lede'>Share a precise spot with a few everyday words</h2>
				<p class='about-lead'>Turn any entrance, gate, or meetup pin into a short code &mdash; a city or region reference plus three words &mdash; that anyone can open on a map.</p>

				<div class='about-sample-card'>
					<div class='about-sample-head'>
						<span class='about-sample-label'>Live example &middot; Lalbagh Glass House, Bengaluru</span>
						<button type='button' class='about-copy-btn' data-copy='\ Bengaluru leopard lotus guitar /' aria-label='Copy sample Wolo Code'>
							<svg viewBox='0 0 24 24' width='15' height='15' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true' focusable='false'>
								<rect x='9' y='9' width='13' height='13' rx='2'/>
								<path d='M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1'/>
							</svg>
							<span>Copy</span>
						</button>
					</div>
					<div class='about-sample-code-wrap'>
						<code id='about-sample-code' class='about-wcode-lockup'>
							<span class='about-wcode-slash-open' aria-hidden='true'>\</span>
							<span class='about-wcode-ref'>Bengaluru</span>
							<span class='about-wcode-words'>leopard lotus guitar <span class='about-wcode-slash-close' aria-hidden='true'>/</span></span>
						</code>
						<div class='about-sample-anatomy' aria-label='Format breakdown'>
							<span><strong>Bengaluru</strong> &mdash; city or region area</span>
							<span><strong>leopard lotus guitar</strong> &mdash; exact ~2 m spot</span>
						</div>
					</div>
					<div class='about-sample-actions'>
						<a class='about-try-btn' href='/bengaluru.leopard.lotus.guitar.' aria-describedby='about-sample-code'>
							<span>Try Lalbagh Glass House</span>
							<span aria-hidden='true'>&rarr;</span>
						</a>
						<span class='about-sample-url'>wolo.codes/bengaluru.leopard.lotus.guitar</span>
					</div>
				</div>

				<?php
				$appLinksLabel = 'Ways to use Wolo Code';
				require __DIR__ . '/../Fragment/About_app_links.php';
				unset($appLinksLabel);
				?>
			</div>
			<?php require __DIR__ . '/../Fragment/About_demo.php'; ?>
		</section>

		<section id='why_wolo' class='about-pillars' aria-label='Key highlights'>
			<div class='about-pillar'>
				<strong>~2 m precision</strong>
				<span>Marks an exact gate, door, stall, or bench &mdash; not just a whole building.</span>
			</div>
			<div class='about-pillar'>
				<strong>Works offline</strong>
				<span>Codes are calculated by math on your device, with no central point database.</span>
			</div>
			<div class='about-pillar'>
				<strong>No sign-in required</strong>
				<span>Create, decode, copy, and share locations right away for free.</span>
			</div>
			<div class='about-pillar'>
				<strong>Cities &amp; global regions</strong>
				<span>Works in listed cities and anywhere else via regional anchor codes.</span>
			</div>
		</section>

		<section id='how_wolo_works' class='about-section about-how' aria-labelledby='about-how-heading'>
			<div class='about-section-head'>
				<h2 id='about-how-heading'>How Wolo Code works</h2>
				<p>Go from a spot on the map to three shareable words in seconds, or open a code someone sends you.</p>
			</div>
			<ol class='about-steps'>
				<li class='about-step'>
					<span class='about-step-num'>01</span>
					<h3>Pick any spot</h3>
					<p>Search for a place or tap the exact gate, entrance, or meeting bench on the map.</p>
				</li>
				<li class='about-step'>
					<span class='about-step-num'>02</span>
					<h3>Share the code or link</h3>
					<p>Send the city or region plus three words (<code>\ Bengaluru leopard lotus guitar /</code>) or a direct <code>wolo.codes</code> link.</p>
				</li>
				<li class='about-step'>
					<span class='about-step-num'>03</span>
					<h3>Open and walk right there</h3>
					<p>Recipients enter the code, open the link, or scan a printed label to see the pin and launch directions.</p>
				</li>
			</ol>
		</section>

		<div class='about-grid about-problem-solution'>
			<section id='location_problem_statement' class='about-section about-card pagebreak'>
				<h2>The address Problem</h2>
				<p>A street address can get someone to the right building and still leave them looking for the entrance. Parks, trailheads, markets, and meeting spots may have no street address of their own.</p>
			</section>
			<section id='location_solution_statement' class='about-section about-card pagebreak'>
				<h2>The words Solution</h2>
				<p>Choose the exact spot on the map and share its Wolo Code. The recipient can open the link, enter the full code, or scan a label to see that same two-metre point.</p>
			</section>
		</div>

		<section id='address_comparison' class='about-section about-compare' aria-labelledby='about-compare-heading'>
			<h2 id='about-compare-heading'>Why words beat coordinates and street names</h2>
			<div class='about-compare-grid'>
				<div class='about-compare-card'>
					<span class='about-compare-type'>Street address</span>
					<p class='about-compare-sample'>&ldquo;Lalbagh Botanical Garden, Bengaluru&rdquo;</p>
					<p class='about-compare-note'>Stops at the outer gate or road. Often missing in parks, beaches, and rural areas.</p>
				</div>
				<div class='about-compare-card'>
					<span class='about-compare-type'>GPS coordinates</span>
					<p class='about-compare-sample'><code>12.94984, 77.58661</code></p>
					<p class='about-compare-note'>Exact, but hard to say aloud, remember, or spot a single-digit typo in.</p>
				</div>
				<div class='about-compare-card about-compare-card-wolo'>
					<span class='about-compare-type'>Wolo Code</span>
					<p class='about-compare-sample'><code>\ Bengaluru leopard lotus guitar /</code></p>
					<p class='about-compare-note'>~2 m precision, easy to read or speak, and calculated offline without a database.</p>
				</div>
			</div>
		</section>

		<section id='real_world_examples' class='about-section about-examples' aria-labelledby='about-examples-heading'>
			<div class='about-section-head'>
				<h2 id='about-examples-heading'>Real Wolo Code examples</h2>
				<p>City codes cover metropolitan areas. Outside listed cities, a region name and anchor index (like <code>Nepal 35</code>) provide the same ~2 m grid anywhere.</p>
			</div>
			<div class='about-examples-grid'>
				<?php foreach ($woloExamples as $example): ?>
				<?php $copyValue = '\\ ' . $example['ref'] . ' ' . $example['words'] . ' /'; ?>
				<article class='about-example-card'>
					<div class='about-example-meta'>
						<span class='about-example-tag'><?= $example['tag'] ?></span>
						<button type='button' class='about-copy-btn' data-copy='<?= htmlspecialchars($copyValue, ENT_QUOTES, 'UTF-8') ?>' aria-label='Copy Wolo Code for <?= htmlspecialchars(strip_tags($example['title']), ENT_QUOTES, 'UTF-8') ?>'>
							<svg viewBox='0 0 24 24' width='14' height='14' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true' focusable='false'>
								<rect x='9' y='9' width='13' height='13' rx='2'/>
								<path d='M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1'/>
							</svg>
							<span>Copy</span>
						</button>
					</div>
					<h3><?= htmlspecialchars($example['title'], ENT_QUOTES, 'UTF-8') ?></h3>
					<p class='about-example-place'><?= htmlspecialchars($example['place'], ENT_QUOTES, 'UTF-8') ?></p>
					<code class='about-wcode-lockup about-wcode-lockup-compact'>
						<span class='about-wcode-slash-open' aria-hidden='true'>\</span>
						<span class='about-wcode-ref'><?= htmlspecialchars($example['ref'], ENT_QUOTES, 'UTF-8') ?></span>
						<span class='about-wcode-words'><?= htmlspecialchars($example['words'], ENT_QUOTES, 'UTF-8') ?> <span class='about-wcode-slash-close' aria-hidden='true'>/</span></span>
					</code>
					<p class='about-example-note'><?= htmlspecialchars($example['note'], ENT_QUOTES, 'UTF-8') ?></p>
					<a class='about-example-open' href='/<?= htmlspecialchars($example['slug'], ENT_QUOTES, 'UTF-8') ?>.'>Open on map <span aria-hidden='true'>&rarr;</span></a>
				</article>
				<?php endforeach; ?>
			</div>
		</section>

		<div class='about-grid about-showcase-grid'>
			<section id='location_qr' class='about-section about-card pagebreak'>
				<h2>Wolo Code Labels</h2>
				<p>Print a Wolo Code label for a gate, shop, or entrance. Visitors can read the code, scan the label in the app camera, or enter it at wolo.codes to find the exact door.</p>
				<div class='about-media-frame'>
					<?php $img_title='location_label'; $ext='svg'; $extern='true'; $alt='An example Wolo Code label next to the front door it identifies'; $center='true'; require('Fragment/Component_image.php') ?>
				</div>
				<div class='about-card-links'>
					<a class='content-link XURL' href='/labels' data-target='labels' data-title='Labels'>Browse sample labels &rarr;</a>
					<a class='content-link' href='/label'>Create a label &rarr;</a>
				</div>
			</section>
			<section id='location_app_intro' class='about-section about-card pagebreak'>
				<h2>App</h2>
				<p>Search for a place, tap any point on the map, or paste a Wolo Code, DIGIPIN, or Plus Code. Switch map layers and open turn-by-turn directions in one tap.</p>
				<div class='about-media-frame'>
					<?php $img_title='location_demo_map'; $ext='svg'; $extern='true'; $alt='An example map showing a location and its Wolo Code'; $center='true'; require('Fragment/Component_image.php') ?>
				</div>
				<div class='about-card-links'>
					<a class='content-link' href='/'>Open web app &rarr;</a>
					<a class='content-link XURL' href='/features' data-target='features' data-title='Features'>Explore all features &rarr;</a>
				</div>
			</section>
		</div>

		<div class='about-slide-callout'>
			<span>Prefer the classic slide-by-slide visual walkthrough?</span>
			<a class='content-link XURL' href='/slide' data-target='slide' data-title='Slide'>View the illustrated version &rarr;</a>
		</div>

		<section id='locaiton_appendix' class='about-section about-appendix pagebreak'>
			<h2>How the grid adds up</h2>
			<div id='locaiton_appendix_list' class='about-stats'>
				<div class='about-stat'>
					<strong>1,073,741,824</strong>
					<span>possible three-word spots per city or region reference</span>
				</div>
				<div class='about-stat'>
					<strong>~2 m</strong>
					<span>between neighboring points on the address grid</span>
				</div>
				<div class='about-stat'>
					<strong>1,024</strong>
					<span>everyday words in the <a class='link' href='https://wcodes.org/wordlist'>public wordlist</a></span>
				</div>
			</div>
			<p class='about-appendix-links'>
				Learn more:
				<a class='content-link XURL' href='/faq' data-target='faq' data-title='FAQ'>FAQ</a> &middot;
				<a class='content-link XURL' href='/gis_integration' data-target='gis_integration' data-title='GIS integration guide'>GIS integration guide</a> &middot;
				<a class='content-link XURL' href='/paper' data-target='paper' data-title='Paper'>Technical Paper</a>
			</p>
		</section>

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
