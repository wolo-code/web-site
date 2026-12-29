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
	grid-template-columns: 1.7rem 26% 1fr 13%;
	gap: 1.25rem;
	padding: 1.85rem 0;
}
.philosophy-art {
	width: 100%;
	align-self: center;
	fill: #15535c;
	background: radial-gradient(circle, #e9f6f6 69%, transparent 70%);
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
		grid-template-columns: 1.5rem 1fr clamp(48px, 14vw, 76px);
		align-items: center;
		gap: .6rem;
		padding: 1.4rem 0;
	}
	.philosophy-principle p {
		grid-column: 2 / -1;
	}
	.philosophy-art {
		grid-area: 1 / 3;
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
			<p>A roadside stall and a shopping centre deserve equal treatment. There’s no place for ads or paid prominence in Wolo Code</p>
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
			<p>You should decide who sees your location. Your device can convert coordinates into a Wolo Code and back without sending either to a server</p>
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
			<p>A Wolo Code starts with a city or region to give you a sense of where you are. Three words then pinpoint the spot</p>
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
			<p>Wolo Code is open to scrutiny. Read the <a class="content-link XURL" href="/paper" data-target="paper" data-title="Paper">technical paper</a>, browse the <a class="content-link" href="https://wcodes.org/wordlist">public wordlist</a> or inspect the code on <a class="content-link" href="https://github.com/wolo-code">GitHub</a>. The code is publicly visible, but its licence isn’t open source</p>
			<svg class="philosophy-art" viewBox="0 0 104 104" aria-hidden="true">
				<rect x="11" y="21" width="68" height="58" rx="6" fill="#60b6a5"/>
				<path d="M20 35h49M20 45h35M20 55h42M20 65h24" stroke="white" stroke-width="4"/>
				<path d="M71 65 90 84" stroke="#ef7952" stroke-width="12" stroke-linecap="round"/>
				<circle cx="60" cy="54" r="21" fill="#d6f4f1" stroke="#15535c" stroke-width="7"/>
				<path d="M46 49h24M46 58h18" stroke="#23857d" stroke-width="5"/>
			</svg>
		</section>
		<section class="philosophy-principle">
			<h2>Resilient offline</h2>
			<p>A network outage shouldn’t leave you without an address. Once your device has the wordlist and the city and region data, it can read and generate Wolo Codes without relying on a central server</p>
			<svg class="philosophy-art" viewBox="0 0 104 104" aria-hidden="true">
				<rect x="20" y="10" width="47" height="84" rx="8"/>
				<rect x="25" y="19" width="37" height="62" rx="3" fill="#ace2d6"/>
				<path fill="#e95438" d="M44 66Q30 49 30 42a14 14 0 0 1 28 0Q58 49 44 66"/>
				<circle cx="44" cy="42" r="5" fill="white"/>
				<circle cx="70" cy="69" r="20" fill="#ffca77"/>
				<path d="m60 69 7 7 13-15" fill="none" stroke="#15535c" stroke-width="5"/>
			</svg>
		</section>
		<section class="philosophy-principle">
			<h2>Freedom of use</h2>
			<p>Say it over the phone, print it on a <a class="content-link XURL" href="/labels" data-target="labels" data-title="Labels">label</a> or send it in a message. You should be able to share an address even if you and the other person use different apps</p>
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
</article>
<?php require('../HTML/Fragment/Component_bottom_nav.php') ?>
