<?php $demoVideoUrl = ($_GET['mode'] ?? '') === 'prod' ? 'https://wolo-codes.web.app/about/wolo-core.mp4' : '/about/wolo-core.mp4'; ?>
<div class='about-demo'>
	<video class='about-demo-video' aria-label='Wolo Code demo' width='1080' height='1920' controls playsinline muted preload='none' poster='/about/wolo-core-poster.png'>
		<source src='<?= $demoVideoUrl ?>' type='video/mp4'>
		<track kind='captions' src='/about/wolo-core.vtt' srclang='en' label='English'>
	</video>
	<button class='about-demo-sound' type='button' aria-label='Unmute' title='Unmute' data-muted='true' hidden>
		<svg viewBox='0 0 24 24' width='24' height='24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true' focusable='false'>
			<path d='M11 5 6 9H3v6h3l5 4z'/>
			<path class='about-demo-muted-mark' d='m16 9 6 6m0-6-6 6'/>
			<path class='about-demo-sound-waves' d='M15 9a4 4 0 0 1 0 6m3-9a8 8 0 0 1 0 12'/>
		</svg>
	</button>
</div>
