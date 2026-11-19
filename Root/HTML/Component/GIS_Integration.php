<div id='message' class='gis-guide'>
	<header class='gis-guide-intro'>
		<p class='gis-guide-eyebrow'>For GIS and location platform teams</p>
		<h2>Evaluate Wolo alongside your existing GIS</h2>
		<p class='gis-guide-lead'>Wolo's planned client integration is SDK-first: encode and decode locations inside your GIS application or data pipeline. Your GIS remains the system of record for geometry, attributes, and spatial analysis.</p>
		<div class='gis-guide-actions'>
			<a class='gis-guide-button gis-guide-button-primary' href='/gis-integration-guide.pdf' target='_blank' rel='noopener'>Download the PDF</a>
			<a class='gis-guide-button' href='https://wolo.codes/?q=12.9731,77.5964' target='_blank' rel='noopener'>Open a sample point</a>
		</div>
	</header>

	<section class='gis-guide-section'>
		<h2>What Wolo contributes</h2>
		<p>A Wolo Code identifies a point using a Wolo city or named regional reference, followed by three words from a fixed, ordered 1,024-word list. Regional codes also carry an anchor index. The planned SDK is designed to encode and decode locally, without a hosted API request for each point.</p>
		<div class='gis-guide-cards'>
			<div class='gis-guide-card'><strong>Your input</strong><span>A point with latitude and longitude, plus its Wolo city or regional reference.</span></div>
			<div class='gis-guide-card'><strong>Wolo output</strong><span>A Wolo reference and three dictionary words for the point. The grid targets roughly two-metre spacing.</span></div>
			<div class='gis-guide-card'><strong>Your GIS keeps</strong><span>The original geometry, feature ID, attributes, coordinate reference system, and business rules.</span></div>
		</div>
		<p class='gis-guide-note'>A Wolo Code is a convenient location reference. It does not improve the accuracy of the source geometry or replace your GIS coordinates.</p>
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
			<div><h3>Use an SDK in the GIS workflow</h3>
				<p>The planned SDK approach keeps the codec and ordered word list in the client application or pipeline. A pilot can evaluate encoding selected features, processing a local dataset in a batch, or decoding shared Wolo Codes without making one web request per location.</p>
				<p>The integration flow is simple: provide the feature's geographic coordinates and a Wolo city or regional reference; receive the three-word code; decode that code with the same reference when coordinates are needed again.</p>
				<pre><code># Conceptual pseudocode; method names are illustrative
reference = wolo.reference("Bengaluru")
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
		<h2>SDK scope and pilot planning</h2>
		<p>SDKs are the intended integration path. Package targets, method signatures, reference coverage, versioning, updates, and distribution terms will be agreed during a pilot. No hosted API is required. To scope a pilot, share your GIS, runtime, workflow, data volume, and offline needs with <a href='mailto:support@wolo.codes'>support@wolo.codes</a>.</p>
	</section>

	<footer class='gis-guide-footer'>
		<p>More background: <a href='/paper' data-target='paper' class='content-link XURL'>Wolo's technical paper</a> and the <a href='https://wcodes.org/wordlist' target='_blank' rel='noopener'>Wolo word list</a>.</p>
	</footer>
</div>
