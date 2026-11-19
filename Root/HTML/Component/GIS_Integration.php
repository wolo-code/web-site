<?php $gisMeetingUrl = 'https://calendar.google.com/calendar/u/0/appointments/schedules/AcZssZ01yviNN-9I3NNE00O3oJkJGs1S9PEZ1Qd7aixpSyJLZIo5ZTlAxeESBicaaxaFXhZ5oQ5NWM94'; ?>
<div id='message' class='gis-guide'>
	<header class='gis-guide-intro'>
		<p class='gis-guide-eyebrow'>For GIS and location platform teams</p>
		<h2>Evaluate Wolo alongside your existing GIS</h2>
		<p class='gis-guide-lead'>Give locations in your GIS a shareable Wolo Code: a city or regional reference and three everyday words. Try a coordinate lookup in the Wolo web app, or contact us to discuss an SDK integration for your platform. Your GIS remains the system of record for geometry, attributes, and spatial analysis.</p>
		<div class='gis-guide-actions'>
			<a class='gis-guide-button gis-guide-button-primary' href='<?= $gisMeetingUrl ?>' target='_blank' rel='noopener'>Schedule a meeting</a>
			<a class='gis-guide-button' href='/gis-integration-guide.pdf' download='wolo-gis-and-location-platform-integration-guide.pdf' rel='noopener'>Download the PDF</a>
			<a class='gis-guide-button' href='https://wolo.codes/?q=12.9731,77.5964' target='_blank' rel='noopener'>Open a sample point</a>
		</div>
	</header>

	<section class='gis-guide-section'>
		<h2>What Wolo contributes</h2>
		<p>A Wolo Code identifies a point using a Wolo city or named regional reference, followed by three words from a fixed, ordered 1,024-word list. Regional codes also carry an anchor index.</p>
		<div class='gis-guide-cards'>
			<div class='gis-guide-card'><strong>Your input</strong><span>A point with latitude and longitude, plus its Wolo city or regional reference.</span></div>
			<div class='gis-guide-card'><strong>Wolo output</strong><span>A Wolo reference and three dictionary words for the point. The grid targets roughly two-metre spacing.</span></div>
			<div class='gis-guide-card'><strong>Your GIS keeps</strong><span>The original geometry, feature ID, attributes, coordinate reference system, and business rules.</span></div>
		</div>
		<p class='gis-guide-note'>The grid spacing is about 2 m. Rounding to the nearest grid point can shift a decoded location by up to about 1 m north/south and 1 m east/west, or about 1.4 m horizontally in the worst case (half the cell diagonal). This rounding error is additional to any error in the source geometry, GNSS, or survey measurements. Keep the original GIS coordinates when finer precision is required.</p>
		<p class='gis-guide-note'><strong>Coordinate precision (decimal degrees):</strong> a 2 m grid step corresponds to about 0.000018&deg; of latitude (0.065 arcseconds), with up to about &plusmn;0.000009&deg; (0.032 arcseconds) of latitude rounding error. At latitude &phi;, the longitude step is approximately 0.000018&deg; / cos(&phi;), with half that step as the rounding bound. This is metre-level spatial resolution, broadly comparable to five decimal places in decimal degrees near the equator. Decimal places describe coordinate precision, not positional accuracy; additional displayed digits do not recover detail lost to the grid. Retain the original coordinates at their supplied precision.</p>
	</section>

	<section class='gis-guide-section'>
		<h2>Ways to evaluate an integration</h2>
		<div class='gis-guide-option'>
			<div class='gis-guide-option-number'>01</div>
			<div><h3>Add a Wolo link to a GIS feature</h3>
				<p>For a quick proof of concept, add a link in a feature popup or table. The coordinate lookup URL opens the point in the Wolo web app:</p>
				<pre><code>https://wolo.codes/?q=12.9731,77.5964</code></pre>
				<p>After a code is generated, the app can share a direct Wolo Code URL, such as <a href='https://wolo.codes/austin.jackal.quick.mask' target='_blank' rel='noopener'>wolo.codes/austin.jackal.quick.mask</a>.</p>
			</div>
		</div>
		<div class='gis-guide-option'>
			<div class='gis-guide-option-number'>02</div>
			<div><h3>Integrate with an SDK</h3>
				<p>An SDK integration runs the codec in your application or data pipeline. With the ordered word list and Wolo reference data available locally, you can encode and decode points offline.</p>
				<p>Encode a point using its geographic coordinates and Wolo reference. Use the same reference to decode the words back to coordinates. The example shows the workflow in pseudocode.</p>
				<pre><code>reference = wolo.reference("Bengaluru")
code = wolo.encode(latitude, longitude, reference)
point = wolo.decode(code, reference)</code></pre>
			</div>
		</div>
		<div class='gis-guide-option'>
			<div class='gis-guide-option-number'>03</div>
			<div><h3>Keep the code beside your existing geometry</h3>
				<p>For an evaluation layer, retain your current point geometry and add fields for the display code and Wolo URL. Keep the source feature ID so a shared code can be traced back to its GIS record. This is a suggested data pattern, not a required Wolo schema.</p>
			</div>
		</div>
	</section>

	<section class='gis-guide-section'>
		<h2>Coordinate and data considerations</h2>
		<ul class='gis-guide-list'>
			<li><strong>Coordinate system:</strong> transform projected or local coordinates to geographic WGS 84 latitude and longitude at the SDK boundary, while preserving the source geometry in your GIS.</li>
			<li><strong>Reference context:</strong> the words need their city context or, for a regional code, the region and anchor index. Store and share that context with the words.</li>
			<li><strong>Word list:</strong> the SDK must use the exact ordered Wolo word list. Do not sort, normalize into a different order, or substitute words.</li>
			<li><strong>Round-trip checks:</strong> encoding quantizes the point to Wolo's grid. Compare the decoded coordinate with the original using a tolerance that reflects both grid spacing and your source-data accuracy.</li>
			<li><strong>City or regional reference:</strong> the reference is part of the code's meaning. Confirm the SDK's supported reference types and coverage for your operating area.</li>
			<li><strong>Local processing:</strong> an SDK-based workflow is intended to avoid a network round trip for each point. Confirm package data, updates, and offline behavior for the selected SDK target.</li>
		</ul>
	</section>

	<section class='gis-guide-section'>
		<h2>Suggested evaluation checklist</h2>
		<ol class='gis-guide-checklist'>
			<li>Choose a small set of representative features, including points near city boundaries and the edges of your operating area.</li>
			<li>Confirm the source coordinate system, transform to latitude/longitude, and record the Wolo city or regional reference used.</li>
			<li>Run encode and decode round trips through the target SDK and compare returned positions with source points.</li>
			<li>Open the coordinate lookup and generated Wolo links from the GIS client, including on the devices your field teams use.</li>
			<li>Review how codes will be stored, refreshed when source geometry changes, and handled when a city reference is unavailable.</li>
		</ol>
	</section>

	<section class='gis-guide-section gis-guide-boundary'>
		<h2>Discuss your integration</h2>
		<p>Contact us with your requirements at <a class='link' href='mailto:support@wolo.codes'>support@wolo.codes</a>. Tell us which GIS and runtime you use, what you want to build, and whether you need offline or batch processing.</p>
		<p><a class='link gis-guide-booking-link' href='<?= $gisMeetingUrl ?>' target='_blank' rel='noopener'>Schedule a meeting</a></p>
	</section>

	<footer class='gis-guide-footer'>
		<p>More background: <a href='/paper' data-target='paper' class='content-link XURL'>Wolo Code's technical paper</a> and the <a href='https://wcodes.org/wordlist' target='_blank' rel='noopener'>Wolo Code word list</a>.</p>
	</footer>
</div>
