<nav class='about-app-links' aria-label='<?= htmlspecialchars($appLinksLabel ?? 'Get Wolo Code', ENT_QUOTES, 'UTF-8') ?>'>
	<?php require __DIR__ . '/About_web_app_link.php'; ?>
	<div class='about-app-option'>
		<a class='about-app-badge' href='https://play.google.com/store/apps/details?id=codes.wolo.droid'>
			<img src='/Google-Play-badge.svg' width='162' height='48' alt='Get it on Google Play'>
		</a>
		<small>Android (PWA)</small>
	</div>
	<div class='about-app-option about-app-option-soon'>
		<span class='about-app-badge'>
			<img src='/Apple-App-Store-badge.svg' width='162' height='48' alt='App Store'>
		</span>
		<small>Coming soon &middot; use web app on iOS</small>
	</div>
</nav>
