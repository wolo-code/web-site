<style>
.philosophy-page {
	--ink: #163f4b;
	--accent: #176b77;
	--rule: #d6e6e7;
	--sky: #e9f6f6;
	--hills: #badecf;
	--bank: #71b6a4;
	--water: #97d4de;
	--art-bg: #e9f6f6;
	--bird: #387981;
	--bank-fg: #27837e;
	--bridge: #14515a;
	--hill-fg: #206b68;
	--tree-near: #164e54;
	width: min(100%, 1040px);
	box-sizing: border-box;
	margin: 0 auto 2rem;
	padding: 0 clamp(12px, 2vw, 20px);
	font: 1.0625rem/1.55 system-ui, sans-serif;
	color: #40565d;
}
html.dark-mode .philosophy-page {
	--ink: #e5f3f7;
	--accent: #92dedb;
	--rule: #374b57;
	--sky: #18333f;
	--hills: #335e60;
	--bank: #428479;
	--water: #357789;
	--art-bg: #cfe3e5;
	--bird: #8fc7c9;
	--bank-fg: #2f968d;
	--bridge: #76b8b6;
	--hill-fg: #237470;
	--tree-near: #5aa39e;
	color: #d0d9df;
}
.philosophy-intro {
	position: relative;
	isolation: isolate;
	overflow: hidden;
	border-radius: 20px;
	background: var(--sky);
	padding: clamp(26px, 5vw, 48px);
}
.philosophy-intro svg {
	position: absolute;
	bottom: 0;
	right: 0;
	width: 48%;
	z-index: -1;
}
#content .philosophy-page h2 {
	font-family: inherit;
	color: var(--ink) !important;
	letter-spacing: -.025em;
	line-height: 1.16;
	margin: 0;
	padding: 0;
	text-wrap: balance;
}
#content .philosophy-intro h2 {
	font-size: clamp(2rem, 4.6vw, 3.25rem);
	letter-spacing: -.04em;
	line-height: 1.06;
	max-width: 55%;
}
#content .philosophy-page p {
	margin: 0;
	padding: 0;
	text-wrap: pretty;
}
#content .philosophy-intro p {
	margin-top: 1rem;
	max-width: 51%;
	font-size: 1.125rem;
}
#content .philosophy-intro strong {
	color: var(--accent) !important;
}
.philosophy-principles {
	counter-reset: principle;
	margin: 1rem clamp(0px, 2vw, 24px);
}
.philosophy-principle {
	display: grid;
	grid-template-columns: 1.7rem 25% 1fr min(11%, 104px);
	align-items: start;
	gap: 1rem;
	padding: 1.85rem 0;
}
.philosophy-art {
	width: 100%;
	align-self: center;
	fill: #15535c;
	background: radial-gradient(circle, var(--art-bg) 69%, transparent 70%);
}
.philosophy-principle + .philosophy-principle {
	border-top: 1px solid var(--rule);
}
.philosophy-principle::before {
	counter-increment: principle;
	content: counter(principle, decimal-leading-zero);
	color: var(--accent);
	font: 600 .875rem/1.75rem ui-monospace, monospace;
	letter-spacing: .06em;
}
#content .philosophy-principle h2 {
	font-size: 1.45rem;
	font-weight: 650;
}
.philosophy-page a.content-link {
	color: var(--accent) !important;
	text-decoration: underline;
	text-underline-offset: .18em;
	font-weight: 550;
}
.philosophy-page a.content-link[href^="http"]::after {
	content: "\2197" / "";
	display: inline-block;
	margin-left: .18em;
	font-size: .85em;
	line-height: 1;
	text-decoration: none;
}
.philosophy-page a:hover {
	text-decoration-thickness: 2px;
}
.philosophy-page a:focus-visible {
	outline: 2px solid var(--accent);
	outline-offset: 4px;
}
#content .philosophy-page .philosophy-pledge {
	padding: clamp(28px, 5vw, 48px) 16px;
	background: #153f49;
	border-radius: 20px;
	text-align: center;
	color: #fff;
	font-size: clamp(1.35rem, 3.3vw, 2rem);
	font-weight: 650;
	line-height: 1.3;
	letter-spacing: -.025em;
	text-wrap: balance;
}
.philosophy-pledge span {
	display: block;
	color: #a5e6da;
}
.philosophy-actions {
	display: flex;
	flex-wrap: wrap;
	justify-content: center;
	gap: .75rem 1.5rem;
	margin-top: 1.25rem;
	font-size: .975rem;
}
@media (max-width: 850px) {
	.philosophy-intro {
		padding: 26px 22px 0;
	}
	#content .philosophy-intro h2,
	#content .philosophy-intro p {
		max-width: none;
	}
	.philosophy-intro svg {
		display: block;
		position: static;
		width: min(100% + 44px, 360px);
		max-width: none;
		margin: 0 -22px 0 auto;
	}
	.philosophy-principle {
		grid-template-columns: 1.5rem 1fr clamp(48px, 14vw, 76px);
		align-items: center;
		gap: .6rem;
		padding: 1.4rem 0;
	}
	.philosophy-principle p {
		grid-column: 1 / -1;
	}
	.philosophy-art {
		grid-area: 1 / 3;
	}
}
@media (max-width: 480px) {
	.philosophy-principles { margin-inline: 0; }
	.philosophy-page, #content .philosophy-intro p { font-size: 1rem; }
	.philosophy-intro { padding-inline: 16px; }
	.philosophy-intro svg { width: min(100% + 32px, 360px); margin-inline-end: -16px; }
	#content .philosophy-page .philosophy-pledge { font-size: clamp(1rem, 5vw, 1.35rem); }
}
</style>

<article class="philosophy-page no-auto-cover">
	<header class="philosophy-intro">
		<h2>A common language for locations</h2>
		<p>“Meet me at the park at five.” The time is clear. But where in the park?</p>
		<p>We built Wolo Code to make saying <strong>where</strong> as easy as saying <strong>when</strong></p>
		<svg viewBox="0 0 420 350" aria-hidden="true">
			<circle cx="310" cy="112" r="62" fill="#ffca77"/>
			<path d="M105 87q10-3 16 6 3-11 15-13m5-19q7-2 11 4 3-7 11-8" stroke="var(--bird)" stroke-width="3" fill="none" stroke-linecap="round"/>
			<path fill="var(--hills)" d="M0 350Q126 126 239 162T420 91V350H0Z"/>
			<path fill="var(--bank)" d="M0 350Q94 177 220 201T420 146V350H0Z"/>
			<path fill="var(--water)" d="M0 350Q93 230 218 228T420 247V350H0Z"/>
			<path fill="var(--bank-fg)" d="M293 247Q358 202 420 216V350H178Q410 289 293 247"/>
			<g fill="var(--bridge)">
				<path d="M352 229v-32h-24l28-79 28 79h-24v32zm43-13v-39h-26l30-98 30 98h-26v39z"/>
				<path fill-rule="evenodd" d="M110 270v-32Q210 178 316 238v32h-30C275 217 152 217 140 270Z"/>
				<path d="M115 235v-19m32 4v-19m32 9v-19m34 16v-19m34 22v-17m32 26v-18m32 33v-17m-196 1q98-58 196 0" stroke="var(--bridge)" stroke-width="5" fill="none"/>
			</g>
			<path fill="var(--hill-fg)" d="M0 350Q68 215 143 250q75 30-22 58-45 13-41 42Z"/>
			<path fill="var(--tree-near)" d="M79 278v-42c-46 7-14-85 4-85s50 92 4 85v42zm-45 38v-48c-29 6-7-54 4-54s33 60 4 54v48z"/>
			<path d="M20 350Q48 286 130 257M304 253Q366 242 428 290" stroke="#ffdf9f" stroke-width="5" stroke-dasharray="3 12" stroke-linecap="round" fill="none"/>
			<path d="M168 262h38m29 11h43m-85 16h51m-108 43h26m86-22h21m-64-38h9" stroke="#fff" opacity=".65" stroke-width="3" stroke-linecap="round"/>
			<path fill="#e95438" d="M213 184c-11-15-40-44-40-71a40 40 0 1 1 80 0c0 27-29 56-40 71Z"/>
			<circle cx="213" cy="113" r="15" fill="#fff"/>
		</svg>
	</header>

	<div class="philosophy-principles">
		<section class="philosophy-principle">
			<h2>Access for everyone</h2>
			<p>Our aim is to bring everyone on board, from personal users to businesses and <a class="content-link XURL" href="/gis_integration" data-target="gis_integration" data-title="GIS integration guide">integration</a> partners</p>
			<svg class="philosophy-art" viewBox="0 0 104 104" aria-hidden="true">
				<circle cx="30" cy="44" r="10" fill="#ffbd61"/>
				<circle cx="74" cy="44" r="10" fill="#ef7952"/>
				<path fill="#29958b" d="M12 72a18 18 0 0 1 36 0Zm44 0a18 18 0 0 1 36 0Z"/>
				<circle cx="52" cy="33" r="13"/>
				<path d="M29 80v-6a23 23 0 0 1 46 0v6Z"/>
			</svg>
		</section>
		<section class="philosophy-principle">
			<h2>Neutral by design</h2>
			<p>Every platform that supports Wolo Code receives the same importance. None is prioritized over another</p>
			<svg class="philosophy-art" viewBox="0 0 104 104" aria-hidden="true">
				<path d="M47 24h10v55H47zM30 79h44v6H30zM15 30h74v5H15z"/>
				<path d="M8 58l16-25 16 25m24 0 16-25 16 25" fill="none" stroke="#33918a" stroke-width="3"/>
				<path fill="#ef7952" d="M6 57h36a18 15 0 0 1-36 0Z"/>
				<path fill="#ffbd61" d="M62 57h36a18 15 0 0 1-36 0Z"/>
				<circle cx="52" cy="32" r="7" fill="#ffca77"/>
			</svg>
		</section>
		<section class="philosophy-principle">
			<h2>Privacy by design</h2>
			<p>You decide who sees your location. Your device can calculate a Wolo Code locally</p>
			<svg class="philosophy-art" viewBox="0 0 104 104" aria-hidden="true">
				<path d="M52 10Q69 22 86 23V45Q86 76 52 94Q18 76 18 45V23Q35 22 52 10"/>
				<path fill="#23857d" d="M52 10Q69 22 86 23V45Q86 76 52 94Z"/>
				<rect x="41" y="31" width="22" height="28" rx="11" fill="none" stroke="#fff" stroke-width="5"/>
				<rect x="33" y="45" width="38" height="26" rx="5" fill="#ffca77"/>
				<circle cx="52" cy="56" r="4"/><path d="M50 56h4v9h-4z"/>
			</svg>
		</section>
		<section class="philosophy-principle">
			<h2>Rooted in geography</h2>
			<p>A familiar city or region tells you roughly where to look. Three words pinpoint the exact spot</p>
			<svg class="philosophy-art" viewBox="0 0 104 104" aria-hidden="true">
				<circle cx="74" cy="29" r="14" fill="#ffca77"/>
				<path fill="#63b5a2" d="M5 78 39 26 73 78Z"/>
				<path d="M35 78 70 41 99 78Z"/>
				<path fill="#fff" d="M27 44 39 26 51 44 40 40 36 46Z"/>
				<path fill="#e95438" d="M52 68Q36 49 36 39a16 16 0 0 1 32 0Q68 49 52 68"/>
				<circle cx="52" cy="39" r="6" fill="white"/>
			</svg>
		</section>
		<section class="philosophy-principle">
			<h2>Transparent by design</h2>
			<p>See how Wolo Code works. Read the <a class="content-link XURL" href="/paper" data-target="paper" data-title="Paper">technical paper</a>, explore the <a class="content-link" href="https://wcodes.org/wordlist">public wordlist</a> or inspect the code on <a class="content-link" href="https://github.com/wolo-code">GitHub</a></p>
			<svg class="philosophy-art" viewBox="0 0 104 104" aria-hidden="true">
				<rect x="11" y="21" width="68" height="58" rx="6" fill="#60b6a5"/>
				<path d="M20 35h49M20 45h35M20 55h42M20 65h24" stroke="white" stroke-width="4"/>
				<path d="M71 65 90 84" stroke="#ef7952" stroke-width="12" stroke-linecap="round"/>
				<circle cx="60" cy="54" r="21" fill="#d6f4f1" stroke="#15535c" stroke-width="7"/>
				<path d="M46 49h24M46 58h18" stroke="#23857d" stroke-width="5"/>
			</svg>
		</section>
		<section class="philosophy-principle">
			<h2>Independent by design</h2>
			<p>Other systems should be able to encode and decode a Wolo Code without relying on our servers or API</p>
			<svg class="philosophy-art" viewBox="0 0 104 104" aria-hidden="true">
				<defs>
					<g id="philosophy-system-pin">
						<path fill="#e95438" d="M0 12Q-9 2-9-2a9 9 0 1 1 18 0Q9 2 0 12"/>
						<circle cy="-2" r="3.5" fill="#fff"/>
					</g>
				</defs>
				<!-- Direct exchanges between peers, with no central service. -->
				<g stroke="#157b78" stroke-width="3.2" fill="none" stroke-linecap="round" stroke-linejoin="round">
					<path d="M27 32Q19 40 19 51m-5-6 5 6 6-5"/>
					<path d="M51 72H67m-6-6 6 6-6 6"/>
					<path d="M83 48Q82 38 76 32m-1 8 1-8 8 1"/>
				</g>
				<!-- The three systems bypass a central server. -->
				<g transform="translate(52 52)">
					<rect x="-11" y="-9" width="22" height="8" rx="2"/>
					<rect x="-11" y="1" width="22" height="8" rx="2"/>
					<g fill="#ffca77">
						<circle cx="-7" cy="-5" r="1.6"/>
						<circle cx="-7" cy="5" r="1.6"/>
					</g>
					<path d="M-11 11 11-11" stroke="var(--art-bg)" stroke-width="7" stroke-linecap="round"/>
					<path d="M-11 11 11-11" stroke="#db402e" stroke-width="4" stroke-linecap="round"/>
				</g>
				<!-- Mapping workstation -->
				<g transform="translate(18.2 6) scale(.65)">
					<rect x="21" y="5" width="62" height="38" rx="5"/>
					<rect x="25" y="9" width="54" height="30" rx="2" fill="#9bdbca"/>
					<path d="M25 33 65 9M35 9 79 33M56 39 79 23" stroke="#fff" stroke-width="3" fill="none"/>
					<path d="M47 42h10v5h9v4H38v-4h9Z"/>
					<use href="#philosophy-system-pin" transform="translate(52 24) scale(1.1)"/>
				</g>
				<!-- Fleet system -->
				<g transform="translate(7 25) scale(.59)">
					<path fill="#ffbd57" d="M44 62h13l9 13v12H44Z"/>
					<path d="M49 66h6l6 9H49Z"/>
					<rect x="4" y="55" width="41" height="33" rx="4" fill="#23847c"/>
					<rect x="8" y="59" width="33" height="24" rx="2" fill="#fff"/>
					<use href="#philosophy-system-pin" transform="translate(24.5 71) scale(.86)"/>
					<path d="M4 84h62v5H4Z"/>
					<circle cx="17" cy="89" r="7"/><circle cx="54" cy="89" r="7"/>
					<g fill="#fff"><circle cx="17" cy="89" r="3"/><circle cx="54" cy="89" r="3"/></g>
				</g>
				<!-- Handheld device -->
				<g transform="translate(21.8 18) scale(.7)">
					<rect x="72" y="49" width="28" height="46" rx="5"/>
					<rect x="75.5" y="54" width="21" height="33" rx="2" fill="#fff1ce"/>
					<use href="#philosophy-system-pin" transform="translate(86 70) scale(.88)"/>
					<path stroke="#fff" stroke-width="2" stroke-linecap="round" d="M83 91h6"/>
				</g>
			</svg>
		</section>
		<section class="philosophy-principle">
			<h2>Your choice of medium</h2>
			<p>You can share the same Wolo Code over the phone, on a printed <a class="content-link XURL" href="/labels" data-target="labels" data-title="Labels">label</a> or in a message</p>
			<svg class="philosophy-art" viewBox="0 0 104 104" aria-hidden="true">
				<path d="M9 22h65v44H38L21 81V66H9Z"/>
				<path d="M20 35h40M20 46h24" stroke="#fff" stroke-width="5"/>
				<path fill="#319589" d="M42 46h53v33H83v12L68 79H42Z"/>
				<path d="M53 62h31" stroke="#ffda87" stroke-width="6" stroke-dasharray="6 6"/>
			</svg>
		</section>
	</div>

	<p class="philosophy-pledge">
		Every place deserves an address.
		<span>Everyone deserves the freedom to use it</span>
	</p>
	<nav class="philosophy-actions" aria-label="Next steps">
		<a class="content-link" href="/">Open web app</a>
		<a class="content-link XURL" href="/about" data-target="about" data-title="About">How Wolo Code works</a>
	</nav>
</article>
<?php require('../HTML/Fragment/Component_bottom_nav.php') ?>
