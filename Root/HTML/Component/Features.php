<?php $featureCode = '<span class="code">Bengaluru<br>leopard lotus guitar /</span>'; ?>
<div class="feature-atlas">
  <article>
    <div class="feature-art" aria-hidden="true"><img class="scene" src="/about/lalbagh-garden.jpg" alt=""><span class="marker"><?php require __DIR__ . '/../Fragment/Location_marker.php'; ?></span><span class="arrow">→</span><span class="ticket"><?= $featureCode ?></span></div>
    <h3>Encode</h3>
    <p>Pick a point on the map to get its city and three words. This one marks Lalbagh Glass House in Bengaluru.</p>
  </article>
  <article>
    <div class="feature-art map" aria-hidden="true"><span class="ticket"><?= $featureCode ?></span><span class="arrow">→</span><span class="marker"><?php require __DIR__ . '/../Fragment/Location_marker.php'; ?></span></div>
    <h3>Decode</h3>
    <p>Enter the city and three words to find the same spot again, with about two metres of precision. <a href="/bengaluru.leopard.lotus.guitar">Find the Glass House on the map</a>.</p>
  </article>
  <article>
    <div class="feature-art label" aria-hidden="true"><img src="/labels/lalbagh.svg" alt=""></div>
    <h3>Labels</h3>
    <p>Give visitors a code they can take with them. <a href="/label">Make a printable label</a> for an entrance, meeting point or landmark.</p>
  </article>
  <article>
    <div class="feature-art scan" aria-hidden="true"><img src="/labels/lalbagh.svg" alt=""></div>
    <h3>Scan Wolo Code</h3>
    <p>Like a human-readable QR code, a label works by sight or camera. Read it aloud, type it, or scan it from a photo. Review the recognised words and address details, then open the map or save the place.</p>
  </article>
  <article>
    <div class="feature-art stack offline" aria-hidden="true"><span class="ticket">✓ &nbsp; Word list</span><span class="ticket">✓ &nbsp; Cached cities</span><span class="ticket">✓ &nbsp; Recent map area</span><svg class="disconnect" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.7" stroke-linecap="round"><path d="M3 10Q16 0 29 10M7 15Q16 8 25 15M11 20Q16 16 21 20"/><circle cx="16" cy="25" r="1"/><path d="M3 3l26 26" stroke="#f5f8ff" stroke-width="6"/><path d="M3 3l26 26"/></svg></div>
    <h3>Works offline</h3>
    <p>After one online visit, the web app can encode and decode with its cached cities and word list, show recent map tiles and queue saves. Sign-in and new map areas need a connection.</p>
  </article>
  <article>
    <div class="feature-art book" aria-hidden="true"><div class="pages"><strong>Address book</strong><span>Glass House</span><span>Café entrance</span></div></div>
    <h3>Address book</h3>
    <p>Save the places you return to in your cloud address book. Recall an entrance or meeting spot without typing its code again.</p>
  </article>
  <article>
    <div class="feature-art map ranges" aria-hidden="true">
      <svg viewBox="0 0 300 170">
        <circle cx="100" cy="76" r="62" fill="#479c8d" fill-opacity=".35" stroke="#33796e"/>
        <circle cx="200" cy="76" r="62" fill="#e6ac55" fill-opacity=".42" stroke="#9b702f"/>
        <g fill="#263c38" text-anchor="middle"><text x="92" y="80">City A</text><text x="208" y="80">City B</text></g>
        <circle cx="150" cy="90" r="5" fill="#193e3a" stroke="white" stroke-width="2"/>
      </svg>
    </div>
    <h3>Change city</h3>
    <p>Choose a different reference city for the same point. Its three words change while the pin stays put.</p>
  </article>
  <article>
    <div class="feature-art map ranges" aria-hidden="true">
      <svg viewBox="0 0 300 170">
        <circle cx="100" cy="76" r="46" fill="#479c8d" fill-opacity=".35" stroke="#33796e"/>
        <circle cx="200" cy="76" r="46" fill="#e6ac55" fill-opacity=".42" stroke="#9b702f"/>
        <g fill="#263c38" text-anchor="middle"><text x="92" y="80">City A</text><text x="208" y="80">City B</text></g>
        <circle cx="150" cy="134" r="5" fill="#193e3a" stroke="white" stroke-width="2"/><text x="150" y="156" text-anchor="middle" fill="#263c38">Outside both ranges</text>
      </svg>
    </div>
    <h3>Add city</h3>
    <p>If your city is missing from the list, request its addition as a reference city.</p>
  </article>
</div>
<?php require('../HTML/Fragment/Component_bottom_nav.php') ?>
