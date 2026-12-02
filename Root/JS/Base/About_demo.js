(function() {
	var currentDemo;
	var viewportObserver;

	function bindDemo(content) {
		var demo = content.querySelector('.about-demo');
		if(demo === currentDemo)
			return;
		if(viewportObserver) {
			viewportObserver.disconnect();
			viewportObserver = null;
		}
		currentDemo = demo;
		if(!demo)
			return;

		var video = demo.querySelector('.about-demo-video');
		var sound = demo.querySelector('.about-demo-sound');
		function updateSound() {
			var muted = video.muted || video.volume === 0;
			var label = muted ? 'Unmute' : 'Mute';
			sound.dataset.muted = String(muted);
			sound.setAttribute('aria-label', label);
			sound.title = label;
		}

		sound.addEventListener('click', function() {
			var enableSound = video.muted || video.volume === 0;
			if(enableSound && video.volume === 0)
				video.volume = 1;
			video.muted = !enableSound;
			updateSound();
		});
		video.addEventListener('volumechange', updateSound);
		updateSound();
		sound.hidden = false;

		if(typeof IntersectionObserver !== 'function')
			return;
		var observer = new IntersectionObserver(function(entries) {
			var entry = entries[entries.length - 1];
			if(entry.intersectionRatio < 0.5 || !demo.isConnected)
				return;
			observer.disconnect();
			var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			if(!reduceMotion && video.muted && video.paused && !video.ended)
				video.play().catch(function() { /* Native Play remains available. */ });
		}, { threshold: 0.5 });
		video.addEventListener('play', function() {
			observer.disconnect();
		}, { once: true });
		viewportObserver = observer;
		observer.observe(video);
	}

	function init() {
		var content = document.getElementById('content');
		if(!content)
			return;
		bindDemo(content);
		if(typeof MutationObserver === 'function') {
			new MutationObserver(function() {
				bindDemo(content);
			}).observe(content, { childList: true });
		}
	}

	if(document.readyState === 'loading')
		document.addEventListener('DOMContentLoaded', init);
	else
		init();
})();
