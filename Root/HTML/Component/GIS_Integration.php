<?php $gisMeetingUrl = 'https://calendar.google.com/calendar/u/0/appointments/schedules/AcZssZ01yviNN-9I3NNE00O3oJkJGs1S9PEZ1Qd7aixpSyJLZIo5ZTlAxeESBicaaxaFXhZ5oQ5NWM94'; ?>
<div id='message' class='gis-guide'>
	<header class='gis-guide-intro'>
		<p class='gis-guide-eyebrow'>For GIS and location platform teams</p>
		<h2>Evaluate Wolo alongside your existing GIS</h2>
		<p class='gis-guide-lead'>Give locations in your GIS a shareable Wolo Code: a city or regional reference and three everyday words. Try a coordinate lookup in the Wolo web app, or contact us to discuss an SDK integration for your platform. Your GIS remains the system of record for geometry, attributes, and spatial analysis.</p>
		<div class='gis-guide-actions'>
			<a class='gis-guide-button gis-guide-button-primary' href='<?= $gisMeetingUrl ?>' target='_blank' rel='noopener'>Schedule a meeting</a>
			<a class='gis-guide-button' href='/gis-integration-guide.pdf' download='wolo-gis-and-location-platform-integration-guide.pdf' rel='noopener'>Download the PDF</a>
		</div>
	</header>

	<section class='gis-guide-section'>
		<h2>What Wolo contributes</h2>
		<p>A Wolo Code identifies a point using a Wolo city or named regional reference, followed by three words from a fixed, ordered 1,024-word list. Regional codes also carry an anchor index. Coverage is a finite city list, plus region codes on a 0.5-degree grid.</p>
		<div class='gis-guide-cards'>
			<div class='gis-guide-card'><strong>Your input</strong><span>A point with latitude and longitude, plus its Wolo city or regional reference.</span></div>
			<div class='gis-guide-card'><strong>Wolo output</strong><span>A Wolo reference and three dictionary words for the point.</span></div>
			<div class='gis-guide-card'><strong>Your GIS keeps</strong><span>The original geometry, feature ID, attributes, coordinate reference system, and business rules.</span></div>
		</div>
		<p class='gis-guide-note'>The grid spacing is about 2 m. Rounding to the nearest grid point can shift a decoded location by up to about 1 m north/south and 1 m east/west, or about 1.4 m horizontally in the worst case (half the cell diagonal). This rounding error is additional to any error in the source geometry, GNSS, or survey measurements. Keep the original GIS coordinates when finer precision is required.</p>
		<p class='gis-guide-note'><strong>Coordinate precision (decimal degrees):</strong> a 2 m grid step corresponds to about 0.000018&deg; of latitude (0.065 arcseconds), with up to about &plusmn;0.000009&deg; (0.032 arcseconds) of latitude rounding error. At latitude &phi;, the longitude step is approximately 0.000018&deg; / cos(&phi;), with half that step as the rounding bound. This is metre-level spatial resolution, broadly comparable to five decimal places in decimal degrees near the equator. Decimal places describe coordinate precision, not positional accuracy; additional displayed digits do not recover detail lost to the grid. Retain the original coordinates at their supplied precision.</p>
	</section>

	<section class='gis-guide-section'>
		<h2>Using Wolo in a GIS</h2>
		<div class='gis-guide-option'>
			<div class='gis-guide-option-number'>01</div>
			<div><h3>Add a Wolo link to a GIS feature</h3>
				<p>Add a link in a feature popup or table. The coordinate lookup URL opens the point in the Wolo web app:</p>
				<div class='gis-guide-url'>
					<input type='text' spellcheck='false' autocomplete='off' aria-label='Sample coordinate lookup URL' value='https://wolo.codes/?q=12.9731,77.5964' onkeydown='if(event.key==="Enter"){event.preventDefault();this.parentNode.querySelector(".gis-guide-url-open").click();}'>
					<a class='gis-guide-url-open' href='https://wolo.codes/?q=12.9731,77.5964' target='_blank' rel='noopener' aria-label='Open URL in a new tab' onclick='var i=this.parentNode.querySelector("input");var v=(i?i.value:"").trim();if(!v){event.preventDefault();return false;}if(v.indexOf("://")&lt;0)v="https://"+v;try{var u=new window.URL(v);if(u.protocol!=="http:"){if(u.protocol!=="https:"){event.preventDefault();return false;}}this.href=u.href;}catch(e){event.preventDefault();return false;}'>
						<svg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true'><path d='M14 5h5v5'/><path d='M13 11l6-6'/><path d='M19 13v6a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6'/></svg>
					</a>
				</div>
				<p>The same point as a Wolo Code URL is Bengaluru map marble pest: <a class='link' href='https://wolo.codes/bengaluru.map.marble.pest' target='_blank' rel='noopener'>wolo.codes/bengaluru.map.marble.pest</a>.</p>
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
				<p>Keep your current point geometry and add fields for the display code and Wolo URL. Keep the source feature ID so a shared code can be traced back to its GIS record. For example:</p>
				<pre><code>{
  "type": "Feature",
  "properties": {
    "source_id": "POI-041",
    "wolo_code": "Bengaluru map marble pest",
    "wolo_url": "https://wolo.codes/bengaluru.map.marble.pest"
  },
  "geometry": {
    "type": "Point",
    "coordinates": [77.5964, 12.9731]
  }
}</code></pre>
			</div>
		</div>
	</section>

	<section class='gis-guide-section'>
		<h2>Examples</h2>
		<div class='gis-guide-code-grid'>
			<div>
				<p class='gis-guide-code-label'>City</p>
				<p>Lalbagh Park, Bengaluru: Bengaluru leopard lotus guitar &mdash; <a class='link' href='https://wolo.codes/bengaluru.leopard.lotus.guitar' target='_blank' rel='noopener'>wolo.codes/bengaluru.leopard.lotus.guitar</a> (12.94984, 77.58661)</p>
			</div>
			<div>
				<p class='gis-guide-code-label'>Region</p>
				<p>Gurudongmar Lake, Sikkim: \ India 1112 candle kiwi mango / &mdash; <a class='link' href='https://wolo.codes/india-1112.candle.kiwi.mango' target='_blank' rel='noopener'>wolo.codes/india-1112.candle.kiwi.mango</a> (28.02449, 88.71165)</p>
			</div>
		</div>
		<p>In a Wolo Code URL, dots separate the city or region+index from each of the three words. Spaces inside a multi-word city, or between a region name and its index, become hyphens, as in india-1112.candle.kiwi.mango.</p>
	</section>

	<section class='gis-guide-section'>
		<h2>Coordinates and data</h2>
		<ul class='gis-guide-list'>
			<li><strong>Coordinate system:</strong> transform projected or local coordinates to geographic WGS 84 latitude and longitude when you encode or decode, and keep the source geometry in your GIS.</li>
			<li><strong>Reference context:</strong> the words need their city context or, for a regional code, the region and anchor index. Store and share that context with the words.</li>
			<li><strong>Word list:</strong> use the exact ordered Wolo word list at <a class='link' href='https://wcodes.org/wordlist'>wcodes.org/wordlist</a>. Do not sort, normalize into a different order, or substitute words.</li>
			<li><strong>Round-trip checks:</strong> encoding quantizes the point to Wolo's grid. Compare the decoded coordinate with the original, allowing for the 2 m grid and the accuracy of your source data.</li>
			<li><strong>Coverage:</strong> a finite list of Wolo cities, plus region codes on a 0.5-degree grid for places outside those cities.</li>
			<li><strong>Offline use:</strong> encode and decode need the word list plus the city and region list, not a database of every point.</li>
		</ul>
	</section>

	<section class='gis-guide-section'>
		<h2>Checklist</h2>
		<ol class='gis-guide-checklist'>
			<li>Choose a small set of features, including points near city boundaries and the edges of your area.</li>
			<li>Note the source coordinate system, transform to latitude/longitude, and record the Wolo city or regional reference used.</li>
			<li>Encode and decode, then compare the returned positions with the source points.</li>
			<li>Open the coordinate lookup and Wolo links from the GIS client, including on field devices.</li>
			<li>Decide how codes will be stored, refreshed when source geometry changes, and handled when a city is unavailable, including by falling back to a region code.</li>
		</ol>
	</section>

	<section class='gis-guide-section gis-guide-boundary'>
		<h2>Discuss your integration</h2>
		<p>Contact us with your requirements at <a class='link' href='mailto:support@wolo.codes'>support@wolo.codes</a>. Tell us which GIS and runtime you use, what you want to build, and whether you need offline or batch processing.</p>
		<p><a class='link gis-guide-booking-link' href='<?= $gisMeetingUrl ?>' target='_blank' rel='noopener'>Schedule a meeting</a></p>
	</section>

	<footer class='gis-guide-footer'>
		<p>See also: <a href='/paper' data-target='paper' class='content-link XURL'>Wolo Code's technical paper</a>, the <a class='link' href='https://wcodes.org/wordlist'>Wolo Code word list</a>, and the <a href='/license' data-target='license' class='content-link XURL'>license</a>.</p>
	</footer>
</div>
