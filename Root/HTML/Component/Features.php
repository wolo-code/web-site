<style>
.feature-atlas { display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%,18rem),1fr)); gap:1.4rem; margin:1.5rem 0 3rem; }
.feature-atlas article { min-width:0; border-bottom:1px solid color-mix(in srgb,currentColor 22%,transparent); padding-bottom:1.3rem; }
.feature-atlas h3 { font-size:1.45rem; margin:.85rem 0 .35rem; }
.feature-atlas p { margin:0; line-height:1.55; }
.feature-atlas a { font-weight:650; }
.feature-art { position:relative; isolation:isolate; overflow:hidden; height:11rem; border-radius:14px; display:flex; align-items:center; justify-content:center; gap:.6rem; background:#deeadc; color:#183b33; font:650 .87rem/1.35 system-ui,sans-serif; }
.feature-art img { display:block; }
.feature-art .scene { position:absolute; z-index:-1; inset:0; width:100%; height:100%; object-fit:cover; }
.feature-art .ticket { position:relative; padding:.65rem .9rem; border-radius:.4rem; background:white; color:#183b33; box-shadow:0 4px 14px #132b3020; }
.feature-art .code { display:inline-block; position:relative; margin-left:.6em; text-align:left; }
.feature-art .code:before { content:'＼'; position:absolute; right:100%; }
.feature-art.map { background-color:#e4eee1; background-image:linear-gradient(32deg,transparent 44%,white 45% 49%,transparent 50%),repeating-linear-gradient(105deg,transparent 0 36px,#c4daca 37px 39px); }
.feature-art .pin { font-size:2.2rem; color:#af3c28; line-height:1; }
.feature-art.stack { flex-direction:column; background:#e5e9f6; }
.feature-art.stack .ticket { width:65%; }
.feature-art.label { background:#ede6d8; }
.feature-art.label img,.feature-art.scan img { width:70%; height:76%; object-fit:contain; }
.feature-art.scan { background:#244444; }
.feature-art.scan:after { content:''; position:absolute; width:76%; height:82%; background:linear-gradient(#96efd3,#96efd3) center/100% 2px no-repeat; border-inline:2px dashed #96efd3; pointer-events:none; }
.feature-art.cities { flex-wrap:wrap; align-content:center; background:#fae4d7; }
.feature-art.request { background:#e1edf4; }
.feature-art.request .ticket { transform:rotate(-4deg); font-size:1.05rem; }
.feature-art.request b { position:absolute; right:-.65rem; top:-.9rem; border-radius:50%; background:#19526c; color:white; padding:.15rem .55rem; }
</style>
<?php $featureCode = '<span class="code">Bengaluru<br>leopard lotus guitar /</span>'; ?>
<div class="feature-atlas">
  <article>
    <div class="feature-art" aria-hidden="true"><img class="scene" src="/about/lalbagh-garden.jpg" alt=""><span class="ticket"><?= $featureCode ?></span></div>
    <h3>Encode</h3>
    <p>Pick a point on the map to get its city and three words. This one marks Lalbagh Glass House in Bengaluru.</p>
  </article>
  <article>
    <div class="feature-art map" aria-hidden="true"><span class="ticket"><?= $featureCode ?></span><span>→</span><span class="pin">📍</span></div>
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
    <div class="feature-art map stack" aria-hidden="true"><span class="ticket">✓ &nbsp; Word list</span><span class="ticket">✓ &nbsp; Cached cities</span><span class="ticket">✓ &nbsp; Recent map area</span></div>
    <h3>Works offline</h3>
    <p>After one online visit, the web app can encode and decode with its cached cities and word list, show recent map tiles and queue saves. Sign-in and new map areas need a connection.</p>
  </article>
  <article>
    <div class="feature-art stack" aria-hidden="true"><span class="ticket">★ &nbsp; Glass House</span><span class="ticket">★ &nbsp; Café entrance</span></div>
    <h3>Address book</h3>
    <p>Save the places you return to in your cloud address book. Recall an entrance or meeting spot without typing its code again.</p>
  </article>
  <article>
    <div class="feature-art cities" aria-hidden="true"><span class="ticket">City A</span><span>→</span><span class="pin">📍</span><span>←</span><span class="ticket">City B</span></div>
    <h3>Change city</h3>
    <p>Choose a different reference city for the same point. Its three words change while the pin stays put.</p>
  </article>
  <article>
    <div class="feature-art request" aria-hidden="true"><span class="ticket">City request<b>+</b></span></div>
    <h3>Add city</h3>
    <p>If your city is missing from the list, request its addition as a reference city.</p>
  </article>
</div>
<?php require('../HTML/Fragment/Component_bottom_nav.php') ?>
