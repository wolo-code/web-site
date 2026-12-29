<style>
.philosophy-page {
	--philosophy-ink: #244653;
	--philosophy-text: #4f585c;
	--philosophy-accent: #286779;
	--philosophy-line: #dce8eb;
	--philosophy-panel: #edf6f8;
	width: min(100%, 860px);
	box-sizing: border-box;
	margin: 0 auto 2rem;
	padding: 0 clamp(14px, 3vw, 32px);
	font-family: system-ui, sans-serif;
	font-size: 1rem;
	line-height: 1.65;
	color: var(--philosophy-text);
}
.philosophy-page .philosophy-intro {
	padding: clamp(26px, 6vw, 56px) clamp(20px, 5vw, 48px);
	border-radius: 16px;
	background: var(--philosophy-panel);
	border: 1px solid var(--philosophy-line);
}
.philosophy-page h2,
html.dark-mode .philosophy-page h2 {
	font-family: inherit;
	color: var(--philosophy-ink) !important;
	letter-spacing: -.025em;
	line-height: 1.2;
	padding: 0;
}
.philosophy-page .philosophy-intro h2 {
	max-width: 15ch;
	margin: 0 0 1rem;
	font-size: clamp(2.1rem, 5vw, 3.4rem);
	font-weight: 700;
}
#content .philosophy-page p:not(.philosophy-pledge) {
	padding: 0;
}
.philosophy-page .philosophy-intro p {
	max-width: 48ch;
	margin: 0;
	font-size: clamp(1.05rem, 2vw, 1.25rem);
}
.philosophy-page .philosophy-intro p + p {
	margin-top: .8rem;
	color: var(--philosophy-accent);
	font-weight: 600;
}
.philosophy-principles {
	margin: 1.8rem 0;
}
.philosophy-principle {
	display: grid;
	grid-template-columns: minmax(0, .85fr) minmax(0, 1.4fr);
	gap: clamp(16px, 4vw, 40px);
	padding: 1.6rem 0;
	border-bottom: 1px solid var(--philosophy-line);
}
.philosophy-principle:last-child {
	border-bottom: 0;
}
.philosophy-principle h2 {
	margin: .1rem 0 0;
	font-size: clamp(1.3rem, 2.5vw, 1.6rem);
	font-weight: 650;
}
.philosophy-principle p {
	margin: 0;
}
.philosophy-principle p + p {
	margin-top: .75rem;
}
.philosophy-page a.content-link {
	color: var(--philosophy-accent) !important;
	text-decoration: underline;
	text-underline-offset: .18em;
	font-weight: 550;
}
.philosophy-page a:focus-visible {
	outline: 2px solid var(--philosophy-accent);
	outline-offset: 4px;
	border-radius: 2px;
}
#content .philosophy-page .philosophy-pledge {
	margin: 0;
	padding: clamp(24px, 5vw, 44px) clamp(18px, 4vw, 36px);
	background: var(--philosophy-panel);
	border: 1px solid var(--philosophy-line);
	border-radius: 16px;
	text-align: center;
	color: var(--philosophy-ink);
	font-size: clamp(1.35rem, 3vw, 2rem);
	font-weight: 650;
	line-height: 1.4;
	letter-spacing: -.02em;
}
.philosophy-pledge span {
	display: block;
}
html.dark-mode .philosophy-page {
	--philosophy-ink: #e5f3f7;
	--philosophy-text: #d0d9df;
	--philosophy-accent: #8ad0e2;
	--philosophy-line: #374b57;
	--philosophy-panel: #223340;
}
@media (max-width: 640px) {
	.philosophy-principle {
		grid-template-columns: minmax(0, 1fr);
		gap: .65rem;
		padding: 1.4rem 0;
	}
	.philosophy-principles {
		margin: .75rem 0 1.5rem;
	}
}
</style>

<article class="philosophy-page no-auto-cover">
	<header class="philosophy-intro">
		<h2>A common language for locations</h2>
		<p>Everyone should be able to communicate a location as easily as they communicate a time.</p>
		<p>Wolo Code is built around this belief</p>
	</header>

	<div class="philosophy-principles">
		<section class="philosophy-principle">
			<h2>Free by principle</h2>
			<div>
				<p>Identifying, communicating and displaying a location should be free for everyone, whether an individual, a business or an institution.</p>
			</div>
		</section>

		<section class="philosophy-principle">
			<h2>Neutral by design</h2>
			<div>
				<p>Every location has equal standing in geography. An addressing system should treat each one equally.</p>
				<p>No advertisements. No paid prominence. No preferential treatment</p>
			</div>
		</section>

		<section class="philosophy-principle">
			<h2>Rooted in geography</h2>
			<div>
				<p>Digital addressing should complement the way we already understand places. Familiar cities, regions and their geographical relationships are fundamental to Wolo Code.</p>
			</div>
		</section>

		<section class="philosophy-principle">
			<h2>Transparent by design</h2>
			<div>
				<p>Trust begins with understanding. The mathematics behind an addressing system should be available for examination, discussion and improvement.</p>
				<p>Explore the <a class="content-link XURL" href="/paper" data-target="paper" data-title="Paper">technical paper</a> and the <a class="content-link" href="https://wcodes.org/wordlist">public wordlist</a> to see how Wolo Code works</p>
			</div>
		</section>

		<section class="philosophy-principle">
			<h2>Freedom of use</h2>
			<div>
				<p>An address should be just as easy to communicate over a phone call or on a printed <a class="content-link XURL" href="/labels" data-target="labels" data-title="Labels">label</a> as through a digital application. It should transcend devices, applications and platforms.</p>
			</div>
		</section>

		<section class="philosophy-principle">
			<h2>Adoption before monetisation</h2>
			<div>
				<p>The value of a common language lies in how widely it is understood. Our foremost objective is adoption, making precise location communication a natural part of everyday life.</p>
				<p>Commercial considerations must preserve the accessibility, neutrality and usefulness of the addressing system</p>
			</div>
		</section>
	</div>

	<p class="philosophy-pledge">
		<span>Every place deserves an address.</span>
		<span>Everyone deserves the freedom to use it.</span>
	</p>
</article>
<?php require('../HTML/Fragment/Component_bottom_nav.php') ?>
