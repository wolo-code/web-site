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
				<p class='about-eyebrow'>How Wolo Code works</p>
				<h2 id='about-intro-heading' class='about-lede'>&ldquo;Meet me at pillar <em>eleven.</em>&rdquo;</h2>
				<p>You hear <em>eleven</em>. You look for <strong>11</strong>.</p>
				<p>Now imagine invisible pillars all over Bengaluru, about two metres apart. Each marks a spot and has its own long number. <strong>Wolo lets you say it in three words.</strong></p>
			</div>

			<figure class='about-explorer'>
				<div class='about-scene' role='group' aria-label='Virtual pillars at Lalbagh Glass House'>
					<img src='/about/lalbagh-garden.jpg' alt='Illustration of the plaza outside Lalbagh Glass House in Bengaluru' width='1280' height='853' fetchpriority='high'>
					<?php
					// Read the three 10-bit dictionary indices as one number for the analogy.
					// These adjacent east-west points share leopard (474) and lotus (499).
					foreach ([386 => 'guide', 387 => 'guitar', 388 => 'hair'] as $index => $word):
						$number = number_format((474 * 1024 + 499) * 1024 + $index);
					?>
					<button type='button' class='about-post' translate='no' aria-pressed='<?= $index === 387 ? "true" : "false" ?>'
						aria-label='Pillar <?= $number ?>, leopard lotus <?= $word ?>' data-word='<?= $word ?>' disabled>
						<span class='about-beam' aria-hidden='true'></span>
						<span class='about-plaque' aria-hidden='true' translate='no'>
							<span><?= $number ?></span>
							leopard lotus <?= $word ?>
						</span>
					</button>
					<?php endforeach; ?>
					<span class='about-distance' aria-hidden='true'>2 m</span>
				</div>
				<figcaption>
					<span>Lalbagh Glass House, Bengaluru</span>
					<span class='about-prompt' hidden>Tap another pillar</span>
				</figcaption>
			</figure>

			<div class='about-sample-card'>
				<div class='about-sample-head'>
					<code id='about-sample-code' class='about-wcode-lockup' aria-live='polite' aria-atomic='true' translate='no'>
						<span class='about-wcode-slash-open' aria-hidden='true'>\</span>
						<span class='about-wcode-ref'>Bengaluru</span>
						<span class='about-wcode-words'>leopard lotus <b>guitar</b> <span class='about-wcode-slash-close' aria-hidden='true'>/</span></span>
					</code>
					<button type='button' class='about-copy-btn' data-copy='\ Bengaluru leopard lotus guitar /' aria-label='Copy sample Wolo Code'>
						<svg viewBox='0 0 24 24' width='15' height='15' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true' focusable='false'>
							<rect x='9' y='9' width='13' height='13' rx='2'/>
							<path d='M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1'/>
						</svg>
						<span>Copy</span>
					</button>
				</div>
				<p class='about-sample-anatomy'>Share the city and the three words. Together they tell Wolo where to drop the pin.</p>
				<a class='about-try-btn' href='/bengaluru.leopard.lotus.guitar.' aria-describedby='about-sample-code'>
					<svg viewBox='0 0 24 24' width='19' height='19' fill='none' stroke='currentColor' stroke-width='2' aria-hidden='true'>
						<path d='M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z'/><circle cx='12' cy='10' r='2.6'/>
					</svg>
					Open this spot on the map
				</a>
			</div>
		</section>

		<section id='how_wolo_works' class='about-section about-how' aria-labelledby='about-how-heading'>
			<div class='about-section-head'>
				<p class='about-eyebrow'>From words to a meeting place</p>
				<h2 id='about-how-heading'>One garden. Which entrance?</h2>
				<p>&ldquo;I&rsquo;m at Lalbagh&rdquo; could leave your friend at the park gate while you wait by the Glass House. Here&rsquo;s how to meet at the same spot.</p>
			</div>
			<?php require __DIR__ . '/../Fragment/About_demo.php'; ?>
			<ol class='about-steps'>
				<li class='about-step'>
					<h3>Pick any spot</h3>
					<p>Tap the map where you want to meet. Wolo calculates the code for the nearest virtual pillar, even if nobody has ever marked it.</p>
				</li>
				<li class='about-step'>
					<h3>Share the code or link</h3>
					<p>Say &ldquo;Bengaluru, leopard lotus guitar&rdquo; or send the link. Away from a city, use the region and its number with the three words.</p>
				</li>
				<li class='about-step'>
					<h3>Open and walk right there</h3>
					<p>Your friend enters the code or opens the link. Wolo works backwards from the words to drop a pin at the same spot. Tap <strong>Navigate</strong> for directions.</p>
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
				<strong>About 2 m apart</strong>
				<span>Two nearby doors can have different codes. Phone GPS accuracy varies.</span>
			</div>
			<div class='about-pillar'>
				<strong>Works offline</strong>
				<span>After a first visit, you can use saved city data offline. New map areas need a connection.</span>
			</div>
			<div class='about-pillar'>
				<strong>No sign-in required</strong>
				<span>Look up and share a spot for free without creating an account.</span>
			</div>
			<div class='about-pillar'>
				<strong>Beyond city limits</strong>
				<span>Even a trailhead with no street address has a code.</span>
			</div>
		</section>

		<section id='real_world_examples' class='about-section about-examples' aria-labelledby='about-examples-heading'>
			<div class='about-section-head'>
				<h2 id='about-examples-heading'>Real Wolo Code examples</h2>
				<p>Try a doorway in Austin or a mountain camp in Nepal. Look for <code>Nepal 35</code> where you&rsquo;d usually see a city.</p>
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
			<p>Those imaginary pillars form a grid. Each word stands for a number from 0 to 1,023. Put the three numbers together and you can identify over a billion points around one city or regional reference.</p>
			<p>For the middle pillar, <strong>leopard</strong> is 474, <strong>lotus</strong> is 499 and <strong>guitar</strong> is 387. Counting in groups of 1,024 gives (474 &times; 1,024 + 499) &times; 1,024 + 387 = 497,536,387. You only need to remember the city and the words.</p>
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
