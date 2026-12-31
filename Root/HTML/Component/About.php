<?php
$aboutInternalIcon = <<<'SVG'
<svg class="about-link-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
	<path d="M5 19 19 5M6 5h13v13"/>
</svg>
SVG;
$aboutLinkIcon = <<<'SVG'
<svg class="about-link-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
	<path d="M14 4h6v6m0-6L10 14M10 5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-4"/>
</svg>
SVG;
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
		<figure class='about-gates'>
			<div class='about-garden'>
				<img src='/about/lalbagh-gates.jpg' width='1774' height='887' fetchpriority='high'
					alt='Lalbagh Botanical Garden in Bengaluru has four gates. Glass House path: leopard lotus guitar. West Gate: leg liquid profit.'>
				<input type='checkbox' class='about-garden-pause' aria-label='Pause Lalbagh animation'>
				<span class="about-garden-location" aria-hidden="true">Lalbagh Botanical Garden, Bengaluru</span>
				<?php foreach (['glass' => ['leopard', 'lotus', 'guitar'], 'west' => ['leg', 'liquid', 'profit']] as $spot => $words) { ?>
					<div class='about-spot about-spot-<?=$spot?>' aria-hidden='true' translate='no'>
						<span class='about-spot-code'>
							<span><span class="about-spot-slash">\</span> Bengaluru</span>
							<span><?=$words[0]?></span> <span><?=$words[1]?></span> <span><?=$words[2]?> /</span>
						</span>
						<?php require __DIR__ . '/../Fragment/Location_marker.php'; ?>
					</div>
				<?php } ?>
			</div>
			<figcaption>
				<strong>&ldquo;Meet me at the park&rdquo; &mdash; but <span class="about-question">where exactly</span>?</strong>
				One address covers the whole garden. Share your city and three words to show exactly where you&rsquo;re waiting
			</figcaption>
		</figure>
		<figure class='about-comparison'>
			<strong class='about-address-heading'>Street address</strong>
			<div class='about-address'>
				Near the Glass House,<br>
				Lalbagh Botanical Garden,<br>
				Mavalli, Bengaluru,<br>
				Karnataka 560004, India
			</div>
			<svg class='about-arrow' viewBox='0 0 80 40' fill='none' stroke='currentColor' stroke-width='3' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true'>
				<path d='M5 29Q33 2 74 21m-14-15 14 15-20 5'/>
			</svg>
			<strong class='about-share-heading'>Wolo Code</strong>
			<div class='about-share'>
				<code class='about-wcode-lockup about-wcode-lockup-compact' translate='no'>
					<span class='about-wcode-slash-open' aria-hidden='true'>\</span>
					<span class='about-wcode-ref'>Bengaluru</span>
					<span class='about-wcode-words'>leopard lotus guitar <span class='about-wcode-slash-close' aria-hidden='true'>/</span></span>
				</code>
			</div>
		</figure>

		<blockquote class='about-philosophy-quote'>
			<img class='about-philosophy-icon about-philosophy-clock' src='/about/philosophy-clock.svg' width='96' height='96' loading='lazy' alt=''>
			<div class='about-philosophy-text'>
				<p>&ldquo;Meet me at the park at five&rdquo; – the time is <strong>clear</strong>.</p>
				<p>Wolo Code makes saying <strong>where</strong> as easy as saying <strong>when</strong></p>
			</div>
			<img class='about-philosophy-icon about-philosophy-pin' src='/about/philosophy-pin.svg' width='96' height='96' loading='lazy' alt=''>
		</blockquote>

		<section id='location_solution_description' class='about-intro pagebreak' aria-labelledby='about-intro-heading'>
			<h2 id='about-intro-heading' class='about-lede'><span>&ldquo;</span><span>Meet&nbsp;me&nbsp;at <span class='about-pillar-phrase'>pillar <em>#11</em>&rdquo;</span></span></h2>
			<div class='about-intro-copy'>
				<img class='about-airport' src='/about/airport.jpg' width='1080' height='810' loading='lazy'
					alt='Travellers with luggage beside pillar 11 at the airport taxi drop-off'>
				<p>At a busy airport pick-up, a pillar number tells you exactly where to meet. What if every spot in your city had a number like that?</p>
			</div>

			<figure class='about-explorer'>
				<p>Imagine invisible pillars each covering a radius of one metre and each having a serial number. Wolo Code turns that serial number into <strong>three everyday words</strong></p>
				<div class='about-scene' role='group' aria-label='Virtual pillars at Lalbagh Glass House'>
					<img src='/about/lalbagh-garden.jpg' alt='Illustration of the plaza outside Lalbagh Glass House in Bengaluru' width='1280' height='853'>
					<span class='about-distance' aria-hidden='true'>1m</span>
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
					<div class='about-explorer-meta'>
						<span>Lalbagh Glass House, Bengaluru</span>
						<span class='about-prompt' hidden>Tap another pillar</span>
					</div>
				</figcaption>
			</figure>
			<p class='about-sharing'><strong>Share your city and three words.</strong> Your guest sees a pin on the very path where you&rsquo;re waiting</p>
		</section>

		<section id='how_wolo_works' class='about-section about-how' aria-labelledby='about-how-heading'>
			<div class='about-section-head'>
				<h2 id='about-how-heading'>Where should we meet?</h2>
			</div>
			<ol class='about-steps'>
				<li class='about-step'>
					<h3>Pick any spot</h3>
					<p>Tap the spot on the map where you want to meet, or let the app pick up your location. Wolo Code shows the code for the nearest virtual pillar, always within a meter</p>
				</li>
				<li class='about-step'>
					<h3>Share the code, link or label</h3>
					<p>Say the code e.g. &ldquo; Bengaluru leopard lotus guitar &rdquo;, send the map link or share a Wolo Code label with the full address. Outside a city, use the region and its index with the three words</p>
				</li>
				<li class='about-step'>
					<h3>Open and walk right there</h3>
					<p>Your guest can enter the code by typing or speaking, scan a Wolo Code label in the app or open the link. Once the pin appears, tap <strong>Navigate</strong> for directions</p>
				</li>
			</ol>
			<?php require __DIR__ . '/../Fragment/About_demo.php'; ?>
		</section>

		<section id='why_wolo' class='about-pillars' aria-label='Key highlights'>
            <div class='about-pillar'>
                <strong>Easy to share by voice</strong>
                <span>Three familiar words are easy to say and hear, so you’re less likely to be misheard or have to repeat yourself</span>
            </div>
			<div class='about-pillar'>
				<strong>Meter-level accuracy</strong>
				<span>Two nearby spots, like two parked cars, can have different codes. Phone GPS accuracy varies</span>
			</div>
			<div class='about-pillar'>
				<strong>Works offline</strong>
				<span>An algorithm connects words to spots. After a first visit, saved city data works offline. New map areas need a connection</span>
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
                    <a class='about-example-open' href='/<?= htmlspecialchars($example['slug'], ENT_QUOTES, 'UTF-8') ?>.' aria-label='Open <?= htmlspecialchars($example['title'], ENT_QUOTES, 'UTF-8') ?> on map'>
                        <?= $aboutInternalIcon ?>
                    </a>
                    <div class='about-example-code'>
                        <code class='about-wcode-lockup about-wcode-lockup-compact' translate='no'>
                            <span class='about-wcode-slash-open' aria-hidden='true'>\</span>
                            <span class='about-wcode-ref'><?= htmlspecialchars($example['ref'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class='about-wcode-words'><?= htmlspecialchars($example['words'], ENT_QUOTES, 'UTF-8') ?> <span class='about-wcode-slash-close' aria-hidden='true'>/</span></span>
                        </code>
                        <button type='button' class='about-copy-btn' data-copy='<?= htmlspecialchars($copyValue, ENT_QUOTES, 'UTF-8') ?>' aria-label='Copy Wolo Code for <?= htmlspecialchars(strip_tags($example['title']), ENT_QUOTES, 'UTF-8') ?>'>
                            <svg viewBox='0 0 24 24' width='16' height='16' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true' focusable='false'>
                                <rect x='9' y='9' width='13' height='13' rx='2'/>
                                <path d='M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1'/>
                            </svg>
                            <svg class='about-copied' viewBox='0 0 24 24' width='18' height='18' fill='none' stroke='currentColor' stroke-width='2' aria-hidden='true'><path d='M4 12l5 5L20 6'/></svg>
                        </button>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </section>

        <aside class='about-address-note' aria-label='Using Wolo Code with an address'>
            Wolo Code complements your address. It pinpoints the exact spot.
            Wherever possible, use a <a class='content-link XURL' href='/labels' data-target='labels' data-title='Labels'>Wolo Code label</a> that includes both the Wolo Code and the complete, properly formatted address
        </aside>

		<div class='about-grid about-showcase-grid'>
			<section id='location_qr' class='about-section about-card pagebreak'>
				<h2>Wolo Code Labels</h2>
				<div class='about-media-frame'>
					<a class='about-media-link' href='/label' aria-label='Open Wolo Code label maker'>
						<img src='/labels/lalbagh.svg' width='1200' height='626' loading='lazy' alt='Lalbagh Glass House label with the Bengaluru code leopard lotus guitar inside four corner marks'>
					</a>
				</div>
				<p>Print a label for your door or gate. Visitors can scan it with the app or type the code at wolo.codes.</p>
				<div class='about-card-links'>
					<a class='content-link' href='/label?title=Lalbagh+Glass+House&amp;city=Bengaluru&amp;address1=Lalbagh+Botanical+Garden&amp;address2=Mavalli%2C+Bengaluru%2C+Karnataka+560004%2C+India&amp;code=bengaluru.leopard.lotus.guitar&amp;variant=minimalist'>See label</a>
				</div>
			</section>
			<section id='location_app_intro' class='about-section about-card pagebreak'>
				<h2><a class='content-link' href='https://wolo.codes/'>App</a></h2>
				<div class='about-media-frame'>
					<a class='about-media-link' href='/' aria-label='Open Wolo Code app'>
						<img src='/about/app-sample.svg' width='1200' height='626' loading='lazy' alt='Wolo Code app showing a route to Lalbagh Glass House and its three words'>
					</a>
				</div>
				<p>Tap the map or enter a Wolo Code, DIGIPIN or Plus Code to find a spot and get directions.</p>
				<div class='about-card-links'>
					<a class='content-link XURL' href='/features' data-target='features' data-title='Features'>Explore features</a>
				</div>
			</section>
		</div>

		<nav class='about-resources' aria-label='Learn more'>
			Learn more:
			<a class='content-link XURL' href='/philosophy' data-target='philosophy' data-title='Philosophy'>Philosophy</a> &middot;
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

		<section class='about-meeting' aria-labelledby='about-meeting-title'>
			<div class='about-meeting-icon' aria-hidden='true'>
				<svg width='80' height='60' viewBox='0 0 80 60' fill='currentColor'>
					<circle cx='21' cy='16' r='12'/>
					<circle cx='59' cy='16' r='12'/>
					<path d='M3 51a18 18 0 0 1 36 0q0 5-5 5H8q-5 0-5-5Zm38 0a18 18 0 0 1 36 0q0 5-5 5H46q-5 0-5-5Z'/>
				</svg>
				<svg class='about-calendar' width='34' height='34' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.7' stroke-linecap='round' stroke-linejoin='round'>
					<rect x='3' y='5' width='18' height='16' rx='3'/>
					<path d='M7 3v4m10-4v4M3 10h18m-12 5 2 2 4-4'/>
				</svg>
			</div>
			<h2 id='about-meeting-title'>Want to discuss Wolo&nbsp;Code for your team?</h2>
			<a class='content-link about-meeting-link' href='/meet'>Book a meeting&nbsp;<?= $aboutLinkIcon ?></a>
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
