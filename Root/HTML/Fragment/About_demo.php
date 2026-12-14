<?php $demoVideoUrl = ($_GET['mode'] ?? '') === 'prod' ? 'https://wolo-codes.web.app/about/wolo-core.mp4' : '/about/wolo-core.mp4'; ?>
<div class='about-demo'>
	<div class='about-demo-frame'>
		<div class='about-demo-header'>
			<span class='about-demo-badge'>35-sec demo</span>
			<span class='about-demo-caption-title'>Meet at the Glass House</span>
		</div>
		<div class='about-demo-stage'>
			<video class='about-demo-video' aria-label='Wolo Code demo' width='1080' height='1920' controls playsinline muted preload='metadata' poster='/about/wolo-core-poster.png'>
				<source src='<?= $demoVideoUrl ?>' type='video/mp4'>
				<track kind='captions' src='/about/wolo-core.vtt' srclang='en' label='English'>
			</video>
			<button class='about-demo-play-overlay' type='button' aria-label='Play demo video' hidden>
				<svg viewBox='0 0 24 24' width='26' height='26' fill='currentColor' aria-hidden='true' focusable='false'>
					<path d='M8 5.5v13l11-6.5z'/>
				</svg>
			</button>
		</div>
		<div class='about-demo-captions' aria-live='polite' hidden></div>
		<div class='about-demo-controls' hidden>
			<button class='about-demo-btn about-demo-play' type='button' aria-label='Play' title='Play' data-playing='false'>
				<svg class='about-demo-icon-play' viewBox='0 0 24 24' width='18' height='18' fill='currentColor' aria-hidden='true' focusable='false'>
					<path d='M8 5.5v13l11-6.5z'/>
				</svg>
				<svg class='about-demo-icon-pause' viewBox='0 0 24 24' width='18' height='18' fill='currentColor' aria-hidden='true' focusable='false'>
					<path d='M7 5h3.5v14H7zm6.5 0H17v14h-3.5z'/>
				</svg>
			</button>
			<input class='about-demo-seek' type='range' min='0' max='100' step='0.1' value='0' aria-label='Seek video'>
			<span class='about-demo-time'>0:00</span>
			<button class='about-demo-btn about-demo-cc' type='button' aria-label='Hide captions' title='Captions' aria-pressed='true'>CC</button>
			<button class='about-demo-btn about-demo-sound' type='button' aria-label='Unmute' title='Unmute' data-muted='true'>
				<svg viewBox='0 0 24 24' width='18' height='18' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true' focusable='false'>
					<path d='M11 5 6 9H3v6h3l5 4z'/>
					<path class='about-demo-muted-mark' d='m16 9 6 6m0-6-6 6'/>
					<path class='about-demo-sound-waves' d='M15 9a4 4 0 0 1 0 6m3-9a8 8 0 0 1 0 12'/>
				</svg>
			</button>
		</div>
	</div>
</div>
