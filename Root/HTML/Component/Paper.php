<div id='message' class='no-auto-cover'>
	<article class='paper-container'>

		<!-- Paper Header -->
		<header class='paper-header'>
			<h1 class='paper-main-title'>Wolo Codes for Geographic Grid Addresses and Exact Decimal Coordinates</h1>
			<div class='paper-authors'>
				<div class='paper-author-name'>Ujjwal Singh</div>
				<div class='paper-author-affil'>
					<em>wolo.codes</em><br>
					Bangalore, India<br>
					<a class='content-link' href='mailto:ujjwal@wolo.codes'>ujjwal@wolo.codes</a>
				</div>
			</div>
			<div class='paper-actions'>
				<strong class='paper-meta-badge'>IEEE Conference Paper Format</strong>
				<span class='paper-version-group'><span aria-hidden='true'>|</span> <span class='paper-version-tag'>doc v1.3.0</span> <span aria-hidden='true'>|</span></span>
				<a class='paper-btn paper-btn-primary' href='/paper/wolo-technical-paper.pdf?v=figure-and-spacing' target='_blank' rel='noopener' title='Download complete paper in original IEEE PDF format'>
					<span>Download PDF</span>
					<svg viewBox='0 0 24 24' aria-hidden='true'><path d='M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z'/></svg>
				</a>
			</div>
		</header>

		<!-- Abstract & Keywords -->
		<div class='paper-abstract-box'>
			<p>
				<span class='paper-abstract-title'>Abstract&mdash;</span>The short Wolo Code represents a geographic position by a locality reference and three words from a 1024-word dictionary. The locality reference identifies a city or an indexed regional anchor. The three words resolve to a point on a grid with nominal 2&nbsp;m spacing. This paper proposes a Precision Wolo Code whose dot suffix identifies a decimal coordinate pair within the existing grid cell.
			</p>
			<div class='paper-keywords'>
				<strong>Keywords:</strong> Geographic latitude longitude, word encoding
			</div>
		</div>

		<!-- Section I: Introduction -->
		<section>
			<h2 class='paper-sec-heading'><span class='paper-sec-num'>I.</span><span>Introduction</span></h2>
			<p>
				Words can make coordinates easier to communicate, enter, and remember. In the short format, the locality reference specifies the grid and the three words identify the rounded grid point. If the locality is implicit, the three words alone suffice to identify that point. Multiple input positions can share the same short code. The proposed precision suffix uses the grid cell to narrow the set of possible decimal coordinates. Exactness refers to the recovery of the encoded values. Measurement accuracy depends on the source.
			</p>
		</section>

		<!-- Section II: Theory -->
		<section>
			<h2 class='paper-sec-heading'><span class='paper-sec-num'>II.</span><span>Theory</span></h2>
			<p>
				Let <var>G</var> be a square grid with <var>N</var> addressable points on each axis, where <var>L</var> is the number of bits per axis index.
			</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><mi>N</mi><mo>=</mo><msup><mn>2</mn><mi>L</mi></msup></mrow><annotation encoding="application/x-tex">N = 2^{L}</annotation></semantics></math>
				</div>
				<div class='eq-num' id='eq-1'>(1)</div>
			</div>
			<p>
				Each of the three words stores a 10-bit dictionary index. The resulting 30 bits are split evenly between the two axes.
			</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><msup><mn>2</mn><mn>10</mn></msup><mo>=</mo><mn>1024</mn></mrow><annotation encoding="application/x-tex">2^{10} = 1024</annotation></semantics></math>
				</div>
				<div class='eq-num'>(2)</div>
			</div>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><mi>L</mi><mo>=</mo><mfrac><mrow><mn>3</mn><mo>×</mo><mn>10</mn></mrow><mn>2</mn></mfrac><mo>=</mo><mn>15</mn></mrow><annotation encoding="application/x-tex">L = \frac{3 \times 10}{2} = 15</annotation></semantics></math>
				</div>
				<div class='eq-num'>(3)</div>
			</div>
			<p>thus, from <a class='paper-citation' href='#eq-1'>(1)</a>:</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><mi>N</mi><mo>=</mo><msup><mn>2</mn><mn>15</mn></msup><mo>=</mo><mn>32</mn><mo>,</mo><mn>768</mn></mrow><annotation encoding="application/x-tex">N = 2^{15} = 32{,}768</annotation></semantics></math>
				</div>
				<div class='eq-num' id='eq-4'>(4)</div>
			</div>
			<p>
				Let there be a city whose boundary is represented by circle <span class='math-var'>S</span>, within which the point <span class='math-var'>P</span> with global co-ordinates (<span class='math-var'>&phi;</span>, <span class='math-var'>&lambda;</span>) lies. Let the center of grid <span class='math-var'>G</span> coincide with the center <span class='math-var'>C</span> of the circle <span class='math-var'>S</span>, such that the grid encompasses the circle completely.
			</p>

			<!-- Figure 1 -->
			<figure class='paper-figure'>
				<div class='paper-figure-card'>
					<img src='/paper/fig1.svg' width='332' height='316' loading='lazy' alt='Grid G with city boundary circle S, points P and P prime, and latitude and longitude axes'>
				</div>
				<figcaption class='paper-figcaption'><strong>Fig. 1.</strong> Grid <em>G</em></figcaption>
			</figure>

			<!-- Subsection A: Process -->
			<h3 class='paper-subsec-heading'><span class='paper-subsec-num'>A.</span><span>Process</span></h3>
			<p>Following is the procedure flow:</p>

			<!-- Figure 2 -->
			<figure class='paper-figure'>
				<div class='paper-figure-card'>
					<img src='/paper/fig2.svg' width='232' height='320' loading='lazy' alt='Procedure flowchart from position through city, relative position, packing, mapping, and appending the locality'>
				</div>
				<figcaption class='paper-figcaption'><strong>Fig. 2.</strong> Procedure</figcaption>
			</figure>

			<!-- Subsection B: Relative position -->
			<h3 class='paper-subsec-heading'><span class='paper-subsec-num'>B.</span><span>Relative position</span></h3>
			<p>
				First we find the relative position of the given point <span class='math-var'>P</span>(<span class='math-var'>&phi;</span>, <span class='math-var'>&lambda;</span>) on the grid <span class='math-var'>G</span>, as <span class='math-var'>P'</span>(<span class='math-var'>x</span>, <span class='math-var'>y</span>).
			</p>
			<p>
				Let <span class='math-var math-var-upright'>&Delta;</span> be the minimum distance in meters we want to resolve.<br>
				<span class='math-var math-var-upright'>&Delta;</span> is thus the distance between two consecutive integral points of the grid on any given axis.
			</p>
			<p>The nominal grid width is given by (5). The first and last indexed points on each axis are <var>N</var> &minus; 1 steps apart.</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><mi>D</mi><mo>=</mo><mi>N</mi><mo>×</mo><mi mathvariant="normal">Δ</mi></mrow><annotation encoding="application/x-tex">D = N \times \Delta</annotation></semantics></math>
				</div>
				<div class='eq-num'>(5)</div>
			</div>
			<p>
				Let <span class='math-var math-var-upright'>&Theta;</span> (capital theta) be the angle that spans the total distance <span class='math-var'>D</span>.
			</p>
			<p>
				Similarly, <span class='math-var'>&theta;</span> (lowercase theta) spans one grid step <span class='math-var math-var-upright'>&Delta;</span>. Both angles have separate latitude and longitude values, calculated in the Latitude adjustment and Longitude adjustment subsections.
			</p>
			<p>The grid <span class='math-var'>G</span>'s origin <span class='math-var'>C'</span> has global co-ordinates:</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><msub><msup><mi>C</mi><mo>′</mo></msup><mrow><mo stretchy="false" form="prefix">(</mo><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">a</mi><mi mathvariant="normal">t</mi></mrow><mo>,</mo><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">n</mi><mi mathvariant="normal">g</mi></mrow><mo stretchy="false" form="postfix">)</mo></mrow></msub><mo>=</mo><mrow><mo stretchy="true" form="prefix">(</mo><msub><mi>C</mi><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">a</mi><mi mathvariant="normal">t</mi></mrow></msub><mo>−</mo><mfrac><msub><mi mathvariant="normal">Θ</mi><mtext>lat</mtext></msub><mn>2</mn></mfrac><mo>,</mo><mspace width="0.222em"></mspace><msub><mi>C</mi><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">n</mi><mi mathvariant="normal">g</mi></mrow></msub><mo>−</mo><mfrac><msub><mi mathvariant="normal">Θ</mi><mtext>lng</mtext></msub><mn>2</mn></mfrac><mo stretchy="true" form="postfix">)</mo></mrow></mrow><annotation encoding="application/x-tex">C&#39;_{(\mathrm{lat},\mathrm{lng})} = \left(C_{\mathrm{lat}} - \frac{\Theta_{\mathrm{lat}}}{2},\ C_{\mathrm{lng}} - \frac{\Theta_{\mathrm{lng}}}{2}\right)</annotation></semantics></math>
				</div>
				<div class='eq-num'>(6)</div>
			</div>
			<p>
				As we address only the integral points on the grid <span class='math-var'>G</span>, let <span class='math-var'>P'</span> be the integral point closest to the given point <span class='math-var'>P</span> on the Grid.<br>
				All points within the square range <span class='math-var'>R</span> are rounded off to this same intersecting point <span class='math-var'>P'</span>.<br>
				The indices <span class='math-var'>P'<sub>x</sub></span>, <span class='math-var'>P'<sub>y</sub></span> of <span class='math-var'>P'</span> will be based on the city it belongs to; i.e. the city-center <span class='math-var'>C</span> of the closest city within whose range it falls.
			</p>
			<p>Thus,</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><msub><msup><mi>P</mi><mo>′</mo></msup><mi>x</mi></msub><mo>=</mo><mi>round</mi><mo>&#8289;</mo><mrow><mo stretchy="true" form="prefix">(</mo><mfrac><mrow><msub><mi>P</mi><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">a</mi><mi mathvariant="normal">t</mi></mrow></msub><mo>−</mo><msub><msup><mi>C</mi><mo>′</mo></msup><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">a</mi><mi mathvariant="normal">t</mi></mrow></msub></mrow><msub><mi>θ</mi><mtext>lat</mtext></msub></mfrac><mo stretchy="true" form="postfix">)</mo></mrow></mrow><annotation encoding="application/x-tex">P&#39;_x = \operatorname{round}\left(\frac{P_{\mathrm{lat}} - C&#39;_{\mathrm{lat}}}{\theta_{\mathrm{lat}}}\right)</annotation></semantics></math>
				</div>
				<div class='eq-num'>(7)</div>
			</div>
			<p>and</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><msub><msup><mi>P</mi><mo>′</mo></msup><mi>y</mi></msub><mo>=</mo><mi>round</mi><mo>&#8289;</mo><mrow><mo stretchy="true" form="prefix">(</mo><mfrac><mrow><msub><mi>P</mi><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">n</mi><mi mathvariant="normal">g</mi></mrow></msub><mo>−</mo><msub><msup><mi>C</mi><mo>′</mo></msup><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">n</mi><mi mathvariant="normal">g</mi></mrow></msub></mrow><msub><mi>θ</mi><mtext>lng</mtext></msub></mfrac><mo stretchy="true" form="postfix">)</mo></mrow></mrow><annotation encoding="application/x-tex">P&#39;_y = \operatorname{round}\left(\frac{P_{\mathrm{lng}} - C&#39;_{\mathrm{lng}}}{\theta_{\mathrm{lng}}}\right)</annotation></semantics></math>
				</div>
				<div class='eq-num'>(8)</div>
			</div>
			<p>These indices must lie within range [0, <span class='math-var'>N</span>)</p>

			<!-- Subsection C: Packing -->
			<h3 class='paper-subsec-heading'><span class='paper-subsec-num'>C.</span><span>Packing</span></h3>
			<p>
				<span class='math-var'>P'<sub>x</sub></span> and <span class='math-var'>P'<sub>y</sub></span> are 15-bit indices. Pack them into three 10-bit dictionary indices.<br>
				The relative latitude's (<span class='math-var'>P'<sub>x</sub></span>) first 10 bits go into the first number of the output code <span class='math-var'>W</span> as <span class='math-var'>W<sub>1</sub></span>. The relative longitude's (<span class='math-var'>P'<sub>y</sub></span>) first 10 bits go into the second number <span class='math-var'>W<sub>2</sub></span>. The remaining 5 bits of the relative latitude go into the first 5 bits of the third number <span class='math-var'>W<sub>3</sub></span> and finally the longitude's last 5 bits go into its last 5 bits.
			</p>

			<!-- Figure 3 -->
			<figure class='paper-figure'>
				<div class='paper-figure-card'>
					<img src='/paper/fig3.svg' width='273' height='144' loading='lazy' alt='Packing two 15-bit coordinates into three 10-bit word indices'>
				</div>
				<figcaption class='paper-figcaption'><strong>Fig. 3.</strong> Bits of <em>P'</em> and <em>W</em> variables</figcaption>
			</figure>

			<!-- Subsection D: Mapping -->
			<h3 class='paper-subsec-heading'><span class='paper-subsec-num'>D.</span><span>Mapping</span></h3>
			<p>
				Wolo maps each 10-bit value to the word at the corresponding zero-based index in the ordered 1,024-word WCode dictionary <a class='paper-citation' href='#ref-1'>[1]</a>.
			</p>

			<!-- Table 1 -->
			<div class='paper-table-wrap'>
				<div class='paper-table-caption'>Table I: WCode Word Table</div>
				<table class='paper-table'>
					<thead>
						<tr>
							<th style='text-align: right;'>Serial</th>
							<th style='text-align: center;'>Decimal</th>
							<th style='text-align: center;'>Binary</th>
							<th style='text-align: left;'><em>Word</em></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td style='text-align: right;'>1</td>
							<td style='text-align: center;'>0</td>
							<td style='text-align: center; font-family: monospace;'>00000 00000</td>
							<td style='text-align: left;'>act</td>
						</tr>
						<tr>
							<td style='text-align: right;'>2</td>
							<td style='text-align: center;'>1</td>
							<td style='text-align: center; font-family: monospace;'>00000 00001</td>
							<td style='text-align: left;'>actor</td>
						</tr>
						<tr>
							<td style='text-align: right;'>3</td>
							<td style='text-align: center;'>2</td>
							<td style='text-align: center; font-family: monospace;'>00000 00010</td>
							<td style='text-align: left;'>air</td>
						</tr>
						<tr>
							<td style='text-align: right;'>&hellip;</td>
							<td style='text-align: center;'>&hellip;</td>
							<td style='text-align: center;'>&hellip;</td>
							<td style='text-align: left;'>&hellip;</td>
						</tr>
						<tr>
							<td style='text-align: right;'>1024</td>
							<td style='text-align: center;'>1023</td>
							<td style='text-align: center; font-family: monospace;'>11111 11111</td>
							<td style='text-align: left;'>zinc</td>
						</tr>
					</tbody>
				</table>
			</div>

			<p>
				The dictionary order determines the word associated with each index.
			</p>
			<p>
				The three numbers of output code <span class='math-var'>W</span> are mapped to the corresponding words from this table as <span class='math-var'>W<sub>1</sub></span> to <span class='math-var'>W'<sub>1</sub></span> and so on as <span class='math-var'>W'</span>.
			</p>

			<!-- Subsection E: City and Regional Locality Variants -->
			<h3 class='paper-subsec-heading'><span class='paper-subsec-num'>E.</span><span>City and Regional Locality Variants</span></h3>
			<p>
				The output word code <span class='math-var'>W'</span> specifies a point relative to a geographic reference origin. Two locality addressing formats are supported:
			</p>

			<div class='paper-variant-card'>
				<h4 class='paper-variant-title'>1. City Variant</h4>
				<p>
					For locations within a registered city boundary, the name of the city precedes the three words of output code <span class='math-var'>W'</span>:
				</p>
				<div class='paper-code-example'>
					<code>&#92;&nbsp;&lt;city&gt; &lt;word<sub>1</sub>&gt; &lt;word<sub>2</sub>&gt; &lt;word<sub>3</sub>&gt;&nbsp;/</code>
				</div>
				<p class='paper-example-caption'>
					<strong>E.g.</strong> <code>&#92;&nbsp;Bangalore cat apple tomato&nbsp;/</code>
				</p>
			</div>

			<div class='paper-variant-card'>
				<h4 class='paper-variant-title'>2. Region Variant (Global &amp; Rural Coverage)</h4>
				<p>
					For locations outside registered cities &ndash; in rural, wilderness, maritime, or unmapped global areas &ndash; the system provides a named regional anchor reference.
				</p>
				<p>
					The globe is partitioned into a fixed grid of half-degree anchor tiles (360 rows &times; 720 columns, each tile spanning 0.5&deg; &times; 0.5&deg;). Each named geographic region or administrative territory (countries, states, physical features) maintains a deterministic, frozen index of its intersecting global anchor tiles.
				</p>
				<div class='paper-code-example'>
					<code>&#92;&nbsp;&lt;region&gt; &lt;index&gt; &lt;word<sub>1</sub>&gt; &lt;word<sub>2</sub>&gt; &lt;word<sub>3</sub>&gt;&nbsp;/</code>
				</div>
				<p class='paper-example-caption'>
					<strong>E.g.</strong> <code>&#92;&nbsp;Nepal 1112 candle kiwi mango&nbsp;/</code> &ensp;<em>(or <code>&#92;&nbsp;India 1112 candle kiwi mango&nbsp;/</code>)</em>
				</p>
				<p>
					Here, the numeric <code>&lt;index&gt;</code> identifies the 1-based local anchor tile within that region's namespace, establishing the local grid origin <span class='math-var'>C'</span>. The subsequent three words identify the rounded point on the nominal 2&nbsp;m grid using the same 30-bit packing and dictionary.
				</p>
			</div>

			<!-- Subsection F: Reversal -->
			<h3 class='paper-subsec-heading'><span class='paper-subsec-num'>F.</span><span>Reversal</span></h3>
			<p>
				Look up the three words in the dictionary and reverse the bit packing to recover the grid indices. Equations (9) and (10) then give the coordinates of the rounded grid point <var>P'</var>.
			</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><msub><msup><mi>P</mi><mo>′</mo></msup><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">a</mi><mi mathvariant="normal">t</mi></mrow></msub><mo>=</mo><msub><msup><mi>C</mi><mo>′</mo></msup><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">a</mi><mi mathvariant="normal">t</mi></mrow></msub><mo>+</mo><msub><msup><mi>P</mi><mo>′</mo></msup><mi>x</mi></msub><mo>×</mo><msub><mi>θ</mi><mtext>lat</mtext></msub></mrow><annotation encoding="application/x-tex">P&#39;_{\mathrm{lat}} = C&#39;_{\mathrm{lat}} + P&#39;_x \times \theta_{\mathrm{lat}}</annotation></semantics></math>
				</div>
				<div class='eq-num'>(9)</div>
			</div>
			<p>and</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><msub><msup><mi>P</mi><mo>′</mo></msup><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">n</mi><mi mathvariant="normal">g</mi></mrow></msub><mo>=</mo><msub><msup><mi>C</mi><mo>′</mo></msup><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">n</mi><mi mathvariant="normal">g</mi></mrow></msub><mo>+</mo><msub><msup><mi>P</mi><mo>′</mo></msup><mi>y</mi></msub><mo>×</mo><msub><mi>θ</mi><mtext>lng</mtext></msub></mrow><annotation encoding="application/x-tex">P&#39;_{\mathrm{lng}} = C&#39;_{\mathrm{lng}} + P&#39;_y \times \theta_{\mathrm{lng}}</annotation></semantics></math>
				</div>
				<div class='eq-num'>(10)</div>
			</div>

			<!-- Subsection G: Total unique addresses -->
			<h3 class='paper-subsec-heading'><span class='paper-subsec-num'>G.</span><span>Total unique addresses</span></h3>
			<p>
				From eq <a class='paper-citation' href='#eq-4'>(4)</a> the total addressable points <span class='math-var'>T</span> on the grid <span class='math-var'>G</span> become:
			</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><mi>T</mi><mo>=</mo><mi>N</mi><mo>×</mo><mi>N</mi><mo>=</mo><mn>1</mn><mo>,</mo><mn>073</mn><mo>,</mo><mn>741</mn><mo>,</mo><mn>824</mn></mrow><annotation encoding="application/x-tex">T = N \times N = 1{,}073{,}741{,}824</annotation></semantics></math>
				</div>
				<div class='eq-num'>(11)</div>
			</div>

			<!-- Subsection H: Resolution -->
			<h3 class='paper-subsec-heading'><span class='paper-subsec-num'>H.</span><span>Resolution</span></h3>
			<p>
				Targeting a resolution of 2 m, we set:
			</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><mi mathvariant="normal">Δ</mi><mo>=</mo><mn>2</mn><mspace width="0.222em"></mspace><mi mathvariant="normal">m</mi></mrow><annotation encoding="application/x-tex">\Delta = 2\ \mathrm{m}</annotation></semantics></math>
				</div>
				<div class='eq-num'>(12)</div>
			</div>
			<p>
				Rounding to a valid grid point introduces up to half a step of error along each grid axis. The nominal grid span is
			</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><mi>D</mi><mo>=</mo><mn>65.536</mn><mspace width="0.222em"></mspace><mrow><mi mathvariant="normal">k</mi><mi mathvariant="normal">m</mi></mrow></mrow><annotation encoding="application/x-tex">D = 65.536\ \mathrm{km}</annotation></semantics></math>
				</div>
				<div class='eq-num'>(13)</div>
			</div>

			<!-- Subsection I: Approximation -->
			<h3 class='paper-subsec-heading'><span class='paper-subsec-num'>I.</span><span>Approximation</span></h3>

			<!-- Figure 4 -->
			<figure class='paper-figure'>
				<div class='paper-figure-card'>
					<img src='/paper/fig4.svg' width='301' height='201' loading='lazy' alt='Lateral projection of the Earth spheroid with axes a and b and latitude angle phi'>
				</div>
				<figcaption class='paper-figcaption'><strong>Fig. 4.</strong> Lateral projection of spheroid representing Earth</figcaption>
			</figure>

			<p>
				Since the surface of Earth is not a perfect sphere as it is compressed from top and bottom, it is best represented by a spheroid.<br>
				The maths used below assumes this approximation and conforms to World Geodetic System &ndash; WGS84 <a class='paper-citation' href='#ref-2'>[2]</a>.<br>
				The values of the axes of the WGS84 ellipsoid is as given below:
			</p>

			<!-- Table 2 -->
			<div class='paper-table-wrap'>
				<div class='paper-table-caption'>Table II: WGS84 Axes Table</div>
				<table class='paper-table'>
					<thead>
						<tr>
							<th style='text-align: center;'>Semi-major axis : <em>a</em></th>
							<th style='text-align: center;'>Semi-minor axis : <em>b</em></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td style='text-align: center;'>6,378,137.0&nbsp;m</td>
							<td style='text-align: center;'>6,356,752.314140&nbsp;m</td>
						</tr>
					</tbody>
				</table>
			</div>

			<p>
				Let <span class='math-var'>e</span> be the eccentricity of the ellipsoid, related to its major and minor axes by:
			</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><msup><mi>e</mi><mn>2</mn></msup><mo>=</mo><mfrac><mrow><msup><mi>a</mi><mn>2</mn></msup><mo>−</mo><msup><mi>b</mi><mn>2</mn></msup></mrow><msup><mi>a</mi><mn>2</mn></msup></mfrac></mrow><annotation encoding="application/x-tex">e^2 = \frac{a^2-b^2}{a^2}</annotation></semantics></math>
				</div>
				<div class='eq-num'>(14)</div>
			</div>

			<!-- Subsection J: Latitude adjustment -->
			<h3 class='paper-subsec-heading'><span class='paper-subsec-num'>J.</span><span>Latitude adjustment</span></h3>
			<p>
				The length of one degree of latitude varies with latitude. Equation (15) gives the local length on the WGS84 ellipsoid <a class='paper-citation' href='#ref-3'>[3]</a>:
			</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><msubsup><mi mathvariant="normal">Δ</mi><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">a</mi><mi mathvariant="normal">t</mi></mrow><mn>1</mn></msubsup><mo>=</mo><mfrac><mrow><mi>π</mi><mspace width="0.167em"></mspace><mi>a</mi><mspace width="0.167em"></mspace><mo stretchy="false" form="prefix">(</mo><mn>1</mn><mo>−</mo><msup><mi>e</mi><mn>2</mn></msup><mo stretchy="false" form="postfix">)</mo></mrow><mrow><msup><mn>180</mn><mo>∘</mo></msup><mo stretchy="false" form="prefix">(</mo><mn>1</mn><mo>−</mo><msup><mi>e</mi><mn>2</mn></msup><msup><mi mathvariant="normal">sin</mi><mn>2</mn></msup><mo>&#8289;</mo><mi>ϕ</mi><msup><mo stretchy="false" form="postfix">)</mo><mfrac><mn>3</mn><mn>2</mn></mfrac></msup></mrow></mfrac></mrow><annotation encoding="application/x-tex">\Delta_{\mathrm{lat}}^1 = \frac{\pi\,a\,(1-e^2)}{180^\circ (1-e^2 \sin^2\phi)^{\frac{3}{2}}}</annotation></semantics></math>
				</div>
				<div class='eq-num'>(15)</div>
			</div>
			<p>
				Then the latitude angle <span class='math-var'>&theta;</span><sub>lat</sub> spanning distance <span class='math-var math-var-upright'>&Delta;</span> with a resolution of 2 m, is given by:
			</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><msub><mi>θ</mi><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">a</mi><mi mathvariant="normal">t</mi></mrow></msub><mo>=</mo><mn>2</mn><mspace width="0.222em"></mspace><mfrac><mn>1</mn><msubsup><mi mathvariant="normal">Δ</mi><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">a</mi><mi mathvariant="normal">t</mi></mrow><mn>1</mn></msubsup></mfrac></mrow><annotation encoding="application/x-tex">\theta_{\mathrm{lat}} = 2\ \frac{1}{\Delta_{\mathrm{lat}}^1}</annotation></semantics></math>
				</div>
				<div class='eq-num'>(16)</div>
			</div>
			<p>
				and, the total span angle <span class='math-var math-var-upright'>&Theta;</span><sub>lat</sub> becomes:
			</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><msub><mi mathvariant="normal">Θ</mi><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">a</mi><mi mathvariant="normal">t</mi></mrow></msub><mo>=</mo><mn>2</mn><mspace width="0.222em"></mspace><mfrac><mi>N</mi><msubsup><mi mathvariant="normal">Δ</mi><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">a</mi><mi mathvariant="normal">t</mi></mrow><mn>1</mn></msubsup></mfrac></mrow><annotation encoding="application/x-tex">\Theta_{\mathrm{lat}} = 2\ \frac{N}{\Delta_{\mathrm{lat}}^1}</annotation></semantics></math>
				</div>
				<div class='eq-num'>(17)</div>
			</div>

			<!-- Subsection K: Longitude adjustment -->
			<h3 class='paper-subsec-heading'><span class='paper-subsec-num'>K.</span><span>Longitude adjustment</span></h3>
			<p>
				As the lines of longitude converge at the poles, the distance spanned by them changes based on the latitude. It depends only on the radius of a circle of latitude. The length of a degree of longitude is given by the following equation <a class='paper-citation' href='#ref-4'>[4]</a>:
			</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><msubsup><mi mathvariant="normal">Δ</mi><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">n</mi><mi mathvariant="normal">g</mi></mrow><mn>1</mn></msubsup><mo>=</mo><mfrac><mrow><mi>π</mi><mspace width="0.167em"></mspace><mi>a</mi><mspace width="0.167em"></mspace><mi mathvariant="normal">cos</mi><mo>&#8289;</mo><mi>ϕ</mi></mrow><mrow><msup><mn>180</mn><mo>∘</mo></msup><msqrt><mrow><mn>1</mn><mo>−</mo><msup><mi>e</mi><mn>2</mn></msup><msup><mi mathvariant="normal">sin</mi><mn>2</mn></msup><mo>&#8289;</mo><mi>ϕ</mi></mrow></msqrt></mrow></mfrac></mrow><annotation encoding="application/x-tex">\Delta_{\mathrm{lng}}^1 = \frac{\pi\,a\,\cos\phi}{180^\circ \sqrt{1-e^2 \sin^2\phi}}</annotation></semantics></math>
				</div>
				<div class='eq-num'>(18)</div>
			</div>
			<p>
				Then the longitude angle <span class='math-var'>&theta;</span><sub>lng</sub> spanning distance <span class='math-var math-var-upright'>&Delta;</span> with a resolution of 2 m, is given by:
			</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><msub><mi>θ</mi><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">n</mi><mi mathvariant="normal">g</mi></mrow></msub><mo>=</mo><mn>2</mn><mspace width="0.222em"></mspace><mfrac><mn>1</mn><msubsup><mi mathvariant="normal">Δ</mi><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">n</mi><mi mathvariant="normal">g</mi></mrow><mn>1</mn></msubsup></mfrac></mrow><annotation encoding="application/x-tex">\theta_{\mathrm{lng}} = 2\ \frac{1}{\Delta_{\mathrm{lng}}^1}</annotation></semantics></math>
				</div>
				<div class='eq-num'>(19)</div>
			</div>
			<p>
				and, the total span angle <span class='math-var math-var-upright'>&Theta;</span><sub>lng</sub> becomes:
			</p>
			<div class='paper-equation'>
				<div class='eq-math'>
					<math display="block" xmlns="http://www.w3.org/1998/Math/MathML"><semantics><mrow><msub><mi mathvariant="normal">Θ</mi><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">n</mi><mi mathvariant="normal">g</mi></mrow></msub><mo>=</mo><mn>2</mn><mspace width="0.222em"></mspace><mfrac><mi>N</mi><msubsup><mi mathvariant="normal">Δ</mi><mrow><mi mathvariant="normal">l</mi><mi mathvariant="normal">n</mi><mi mathvariant="normal">g</mi></mrow><mn>1</mn></msubsup></mfrac></mrow><annotation encoding="application/x-tex">\Theta_{\mathrm{lng}} = 2\ \frac{N}{\Delta_{\mathrm{lng}}^1}</annotation></semantics></math>
				</div>
				<div class='eq-num'>(20)</div>
			</div>
		</section>

		<section>
			<h2 class='paper-sec-heading'><span class='paper-sec-num'>III.</span><span>Precision Wolo Code</span></h2>
			<p>A Precision Wolo Code appends a space-separated dot and suffix to the three words of a short Wolo Code. The suffix carries the decimal precision and the rank of the input pair within that grid cell. Removing the dot and suffix recovers the short code.</p>
			<p>Let <var>p</var> be the greater of the two supplied decimal-place counts, including trailing zeros, and let <var>S</var> = 10<sup><var>p</var></sup>. The decoder returns both axes to <var>p</var> places. Use exact decimal or integer arithmetic on the supplied digits. The format uses the same ordered dictionary and writes the most significant digit first.</p>

			<h3 class='paper-subsec-heading'><span class='paper-subsec-num'>A.</span><span>Ranking positions within a cell</span></h3>
			<p>The web precision profile rounds the grid origin to 12 decimal places and the angular steps to 15, then uses those values as exact decimals. The reference and grid parameters must stay stable for previously issued codes. Any transformation into the grid frame must be reversible and preserve the decimal lattice, as reflection and translation by whole degrees do.</p>
			<p>For axis <var>j</var>, let <var>o</var><sub>j</sub> be its origin, <var>d</var><sub>j</sub> its angular step, and <var>i</var><sub>j</sub> its short-code index. Halfway ties round toward the larger index. The first eligible scaled integer and the number of eligible integers are</p>
			<div class='paper-equation' id='eq-21'>
				<div class='eq-math'>L<sub>j</sub> = ⌈S(o<sub>j</sub> + (i<sub>j</sub> − ½)d<sub>j</sub>)⌉</div>
				<div class='eq-num'>(21)</div>
			</div>
			<div class='paper-equation' id='eq-22'>
				<div class='eq-math'>n<sub>j</sub> = ⌈S(o<sub>j</sub> + (i<sub>j</sub> + ½)d<sub>j</sub>)⌉ − L<sub>j</sub></div>
				<div class='eq-num'>(22)</div>
			</div>
			<p>For the scaled pair (<var>x</var>, <var>y</var>) in the grid frame, the rank is</p>
			<div class='paper-equation' id='eq-23'>
				<div class='eq-math'>r = (x − L<sub>1</sub>)n<sub>2</sub> + (y − L<sub>2</sub>)</div>
				<div class='eq-num'>(23)</div>
			</div>

			<h3 class='paper-subsec-heading'><span class='paper-subsec-num'>B.</span><span>Encoding the suffix</span></h3>
			<p>Each offset must lie in [0, <var>n</var><sub>j</sub>). Encode the precision in base 512, adding 512 to each digit except the last. Use a leading zero digit only for zero itself. Encode the rank in exactly <var>k</var> base-1024 words, padding with zero digits on the left. Use the least nonnegative <var>k</var> for which 1024<sup><var>k</var></sup> ≥ <var>n</var><sub>1</sub><var>n</var><sub>2</sub>. A cell with one eligible pair needs only the precision field.</p>

			<h3 class='paper-subsec-heading'><span class='paper-subsec-num'>C.</span><span>Decoding and validation</span></h3>
			<p>Read precision digits until the first dictionary index below 512. Subtract 512 from each preceding index to recover its base-512 digit. Compute the cell bounds and divide the rank by <var>n</var><sub>2</sub>. The quotient and remainder give the two offsets. Reject malformed fields, empty cells, and incorrect rank lengths or values. The decoded pair must invert to valid geographic coordinates and reproduce the short prefix under the same locality reference. Use latitude and longitude directly when a stable, reversible grid profile is unavailable or normalization would lose an input value, as can happen at the poles or antimeridian.</p>

			<h3 class='paper-subsec-heading'><span class='paper-subsec-num'>D.</span><span>Worked example</span></h3>
			<p>For (28.2101130, 83.9901909) in decimal degrees, the Nepal 45 grid gives indices (14173, 28202). Packing these indices gives dictionary indices (442, 881, 938), which map to <em>judge task tsunami</em>.</p>
			<p>At seven decimal places, the cell has scaled minima (282101008, 839901851) and axis counts (180, 203). The scaled input (282101130, 839901909) gives offsets (122, 58), so the rank is 122 &times; 203 + 58 = 24824. The precision index 7 maps to <em>angle</em>. The two base-1024 rank digits (24, 248) map to <em>axle dinosaur</em>.</p>
			<div class='paper-code-example'>
				<code>&#92;&nbsp;Nepal 45 judge task tsunami . angle axle dinosaur&nbsp;/</code>
			</div>
		</section>

		<!-- References -->
		<section>
			<h2 class='paper-sec-heading'><span>References</span></h2>
			<ol class='paper-ref-list'>
				<li id='ref-1'>
					<span class='paper-ref-num'>[1]</span>
					<a class='content-link paper-ref-link' href='https://wcodes.org/about'>WCode</a>, <em>WordList</em>.<br>
					<a class='content-link paper-ref-link' href='https://wcodes.org/wordlist'>Public wordlist</a> and
					<a class='content-link paper-ref-link' href='https://github.com/wcodes-org/wordlist/blob/5e5cf4f86f3ad8cd2e95aa1f38f3b22e213d4148/wordlist.json'>JSON snapshot</a>.
				</li>
				<li id='ref-2'>
					<span class='paper-ref-num'>[2]</span>
					World Geodetic System &ndash; 1984 (WGS84) Manual.<br>
					<a class='content-link paper-ref-link' href='https://gis.icao.int/eganp/webpdf/REF08-Doc9674.pdf' target='_blank' rel='noopener'>https://gis.icao.int/eganp/webpdf/REF08-Doc9674.pdf</a>
				</li>
				<li id='ref-3'>
					<span class='paper-ref-num'>[3]</span>
					Osborne, Peter (2013). &ldquo;Chapters 5, 6&rdquo;. <em>The Mercator Projections</em>.<br>
					<a class='content-link paper-ref-link' href='https://doi.org/10.5281/zenodo.35392' target='_blank' rel='noopener'>https://doi.org/10.5281/zenodo.35392</a>
				</li>
				<li id='ref-4'>
					<span class='paper-ref-num'>[4]</span>
					Rapp, Richard H. (1991). &ldquo;Chapter 3&rdquo;. <em>Geometric Geodesy, Part I</em>. Columbus, OH: Dept. of Geodetic Science and Surveying, Ohio State Univ.<br>
					<a class='content-link paper-ref-link' href='http://hdl.handle.net/1811/24333' target='_blank' rel='noopener'>http://hdl.handle.net/1811/24333</a>
				</li>
			</ol>
		</section>

		<!-- Footer metadata -->
		<footer class='paper-footer-meta'>
			<div><em>Wolo Codes for Geographic Grid Addresses and Exact Decimal Coordinates</em></div>
			<div><strong>doc v1.3.0</strong></div>
		</footer>

	</article>
</div>
<?php require('../HTML/Fragment/Component_bottom_nav.php') ?>
