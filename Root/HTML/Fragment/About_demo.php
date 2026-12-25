<?php
$demoVideoUrl = function ($name) {
	if (($_GET['mode'] ?? '') !== 'prod') return '/about/' . $name;
	$revision = hash_file('sha256', __DIR__ . '/../../Resource/About/' . $name);
	return 'https://media.wolo.codes/' . $name . '?v=' . $revision;
};
?>
<div class='about-demo'>
	<div class='about-demo-frame'>
		<div class='about-demo-stage'>
			<video class='about-demo-video' aria-label='Wolo Code demo' width='1080' height='1920' controls playsinline muted preload='metadata' poster='/about/wolo-core-poster.png'>
				<source media='(min-width: 861px)' src='<?= $demoVideoUrl('wolo-core-wide.mp4') ?>' type='video/mp4' data-poster='/about/wolo-core-wide.jpg'>
				<source src='<?= $demoVideoUrl('wolo-core.mp4') ?>' type='video/mp4' data-poster='/about/wolo-core-poster.png'>
				<track kind='captions' src='/about/wolo-core.vtt' srclang='en' label='English'>
			</video>
			<button class='about-demo-play-overlay' type='button' aria-label='Play demo video' hidden>
				<svg viewBox='0 0 24 24' width='26' height='26' fill='currentColor' aria-hidden='true' focusable='false'>
					<path d='M8 5.5v13l11-6.5z'/>
				</svg>
			</button>
			<div class='about-demo-captions' aria-live='polite' hidden></div>
		</div>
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
			<button class='about-demo-btn about-demo-fullscreen' type='button' aria-label='Enter fullscreen' title='Enter fullscreen' aria-pressed='false' hidden>
				<svg class='about-demo-fullscreen-enter' viewBox='0 0 24 24' width='18' height='18' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true' focusable='false'>
					<path d='M4 9V4h5m6 0h5v5m0 6v5h-5m-6 0H4v-5'/>
				</svg>
				<svg class='about-demo-fullscreen-exit' viewBox='0 0 24 24' width='18' height='18' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true' focusable='false'>
					<path d='M9 4v5H4m16 0h-5V4m0 16v-5h5m-16 0h5v5'/>
				</svg>
			</button>
		</div>
	</div>
</div>
