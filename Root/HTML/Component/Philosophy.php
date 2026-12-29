<style>
.philosophy-page {
	--ink: #163f4b;
	--accent: #176b77;
	--rule: #d6e6e7;
	--sky: #e9f6f6;
	--hills: #badecf;
	--bank: #71b6a4;
	--water: #97d4de;
	width: min(100%, 940px);
	box-sizing: border-box;
	margin: 0 auto 2rem;
	padding: 0 clamp(12px, 3vw, 32px);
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
	grid-template-columns: 2rem 30% 1fr;
	gap: 1.25rem;
	padding: 1.85rem 0;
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
@media (max-width: 740px) {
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
		grid-template-columns: 1.8rem 1fr;
		gap: .6rem;
		padding: 1.4rem 0;
	}
	.philosophy-principle p {
		grid-column: 2;
	}
}
</style>

<article class="philosophy-page no-auto-cover">
	<header class="philosophy-intro">
		<h2>A common language for locations</h2>
		<p>“Meet me at the park at five.” The time is clear. But which gate, which bench, which side of the bridge?</p>
		<p>We built Wolo Code to make saying <strong>where</strong> as easy as saying <strong>when</strong></p>
		<svg viewBox="0 0 420 350" aria-hidden="true">
			<circle cx="310" cy="112" r="62" fill="#ffca77"/>
			<path d="M105 87q10-3 16 6 3-11 15-13m5-19q7-2 11 4 3-7 11-8" stroke="#387981" stroke-width="3" fill="none" stroke-linecap="round"/>
			<path fill="var(--hills)" d="M0 350Q126 126 239 162T420 91V350H0Z"/>
			<path fill="var(--bank)" d="M0 350Q94 177 220 201T420 146V350H0Z"/>
			<path fill="var(--water)" d="M0 350Q93 230 218 228T420 247V350H0Z"/>
			<path fill="#27837e" d="M293 247Q358 202 420 216V350H178Q410 289 293 247"/>
			<g fill="#14515a">
				<path d="M352 229v-32h-24l28-79 28 79h-24v32zm43-13v-39h-26l30-98 30 98h-26v39z"/>
				<path fill-rule="evenodd" d="M110 270v-32Q210 178 316 238v32h-30C275 217 152 217 140 270Z"/>
				<path d="M115 235v-19m32 4v-19m32 9v-19m34 16v-19m34 22v-17m32 26v-18m32 33v-17m-196 1q98-58 196 0" stroke="#14515a" stroke-width="5" fill="none"/>
			</g>
			<path fill="#206b68" d="M0 350Q68 215 143 250q75 30-22 58-45 13-41 42Z"/>
			<path fill="#164e54" d="M79 278v-42c-46 7-14-85 4-85s50 92 4 85v42zm-45 38v-48c-29 6-7-54 4-54s33 60 4 54v48z"/>
			<path d="M20 350Q48 286 130 257M304 253Q366 242 428 290" stroke="#ffdf9f" stroke-width="5" stroke-dasharray="3 12" stroke-linecap="round" fill="none"/>
			<path d="M168 262h38m29 11h43m-85 16h51m-108 43h26m86-22h21m-64-38h9" stroke="#fff" opacity=".65" stroke-width="3" stroke-linecap="round"/>
			<path fill="#e95438" d="M213 184c-11-15-40-44-40-71a40 40 0 1 1 80 0c0 27-29 56-40 71Z"/>
			<circle cx="213" cy="113" r="15" fill="var(--sky)"/>
		</svg>
	</header>

	<div class="philosophy-principles">
		<section class="philosophy-principle">
			<h2>Access for everyone</h2>
			<p>A shared language becomes more useful as more people learn it. We put adoption before revenue. Everyone should be able to find, share and display a Wolo Code without charge</p>
		</section>
		<section class="philosophy-principle">
			<h2>Neutral by design</h2>
			<p>A roadside stall and a shopping centre deserve equal treatment. There’s no place for ads or paid prominence in Wolo Code</p>
		</section>
		<section class="philosophy-principle">
			<h2>Rooted in geography</h2>
			<p>A Wolo Code starts with a city or region to give you a sense of where you are. Three words then pinpoint the spot</p>
		</section>
		<section class="philosophy-principle">
			<h2>Privacy by design</h2>
			<p>You should decide who sees your location. Your device can convert coordinates into a Wolo Code and back without sending either to a server</p>
		</section>
		<section class="philosophy-principle">
			<h2>Independent of a central service</h2>
			<p>With the wordlist and city and region data stored locally, an app can encode and decode a Wolo Code without calling a remote API. Those calculations keep working even when the network goes down</p>
		</section>
		<section class="philosophy-principle">
			<h2>Transparent by design</h2>
			<p>Wolo Code is open to scrutiny. Read the <a class="content-link XURL" href="/paper" data-target="paper" data-title="Paper">technical paper</a>, browse the <a class="content-link" href="https://wcodes.org/wordlist">public wordlist</a> or inspect the code on <a class="content-link" href="https://github.com/wolo-code">GitHub</a>. The code is publicly visible, but its licence isn’t open source</p>
		</section>
		<section class="philosophy-principle">
			<h2>Freedom of use</h2>
			<p>Say it over the phone, print it on a <a class="content-link XURL" href="/labels" data-target="labels" data-title="Labels">label</a> or send it in a message. You should be able to share an address even if you and the other person use different apps</p>
		</section>
	</div>

	<p class="philosophy-pledge">
		Every place deserves an address.
		<span>Everyone deserves the freedom to use it</span>
	</p>
</article>
<?php require('../HTML/Fragment/Component_bottom_nav.php') ?>
