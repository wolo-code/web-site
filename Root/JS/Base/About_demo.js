(function() {
	if (window.__woloAboutDemoVersion === 8)
		return;
	window.__woloAboutDemoVersion = 8;

	var currentDemo;
	var demoLayout;
	var viewportObserver;
	var explorerObserver;
	var revealObserver;
	var copyBound = false;

	function formatTime(seconds) {
		if (!isFinite(seconds) || seconds < 0)
			return '0:00';
		var whole = Math.floor(seconds);
		var mins = Math.floor(whole / 60);
		var secs = whole % 60;
		return mins + ':' + (secs < 10 ? '0' : '') + secs;
	}

	function copyText(text) {
		if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function')
			return navigator.clipboard.writeText(text);
		return new Promise(function(resolve, reject) {
			try {
				var area = document.createElement('textarea');
				area.value = text;
				area.setAttribute('readonly', '');
				area.style.position = 'fixed';
				area.style.opacity = '0';
				document.body.appendChild(area);
				area.select();
				var ok = document.execCommand('copy');
				document.body.removeChild(area);
				if (ok) resolve(); else reject();
			} catch (err) {
				reject(err);
			}
		});
	}

	function bindCopyButtons(content) {
		if (copyBound || content.dataset.aboutCopyV2 === '1')
			return;
		copyBound = true;
		content.dataset.aboutCopyV2 = '1';
		content.addEventListener('click', function(event) {
			var button = event.target.closest('.about-copy-btn');
			if (!button)
				return;
			var value = button.getAttribute('data-copy');
			if (!value)
				return;
			if (button.dataset.copied === 'true') return;
			var label = button.getAttribute('aria-label');
			copyText(value).then(function() {
				if (button.getAttribute('data-copy') !== value)
					return;
				if (button._copyTimer)
					clearTimeout(button._copyTimer);
				button.dataset.copied = 'true';
				button.setAttribute('aria-label', 'Copied');
				button._copyTimer = setTimeout(function() {
					button.dataset.copied = 'false';
					button.setAttribute('aria-label', label);
				}, 1800);
			}).catch(function() {});
		});
	}

	function bindExplorer(intro) {
		var posts = intro.querySelectorAll('.about-post');
		var reveals = new WeakMap();

		function typePlaque(post, startDelay) {
			(reveals.get(post) || []).forEach(function(animation) { animation.cancel(); });
			var reveal = [];
			reveals.set(post, reveal);
			if (!post.animate || window.matchMedia('(prefers-reduced-motion: reduce)').matches)
				return;
			var delay = startDelay;
			function show(part, interval) {
				reveal.push(part.animate([{opacity: 0}, {opacity: 1}], {
					duration: 150, delay: delay, fill: 'backwards'
				}));
				delay += interval;
			}
			var words = post.querySelector('.about-plaque').children;
			Array.from(post.querySelectorAll('.about-post-number span')).forEach(function(group, i) {
				// Keep the full serial readable while linking each index to its word.
				reveal.push(group.animate([
					{ color: '#fff', textShadow: '0 0 .2em #00414c, 0 0 .35em #00515c', offset: .25 },
					{ color: '#fff', textShadow: '0 0 .2em #00414c, 0 0 .35em #00515c', offset: .7 }
				], { duration: 600, delay: delay }));
				show(words[i], 620);
			});
			show(words[3], 0);
		}

		var scene = intro.querySelector('.about-scene');
		var entrances = [];
		function stopEntrance() {
			if (explorerObserver) {
				explorerObserver.disconnect();
				explorerObserver = null;
			}
			scene.classList.remove('about-waiting');
			entrances.forEach(function(animation) { animation.cancel(); });
			entrances = [];
		}
		if (scene.animate && typeof IntersectionObserver === 'function' &&
			!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			scene.classList.add('about-waiting');
			explorerObserver = new IntersectionObserver(function(entries) {
				if (!entries.some(function(entry) { return entry.intersectionRatio >= .5; }))
					return;
				stopEntrance();
				if (window.matchMedia('(prefers-reduced-motion: reduce)').matches)
					return;
				posts.forEach(function(post, i) {
					entrances.push(post.querySelector('.about-beam').animate(
						[{scale: '1 0'}, {scale: '1 1'}],
						{duration: 540, delay: i * 90, easing: 'cubic-bezier(.2,.75,.3,1)', fill: 'backwards'}
					));
				});
				var middle = posts[1];
				middle.querySelectorAll('.about-plaque, .about-post-number, .about-coverage').forEach(function(part) {
					entrances.push(part.animate([{opacity: 0}, {opacity: 1}],
						{duration: 240, delay: 580, fill: 'backwards'}));
				});
				typePlaque(middle, 980);
			}, {threshold: .5});
			explorerObserver.observe(scene);
		}

		intro.querySelector('.about-prompt').hidden = false;
		posts.forEach(function(post) {
			post.disabled = false;
			post.addEventListener('click', function() {
				stopEntrance();
				typePlaque(post, 280);
				if (post.getAttribute('aria-pressed') === 'true')
					return;
				posts.forEach(function(other) {
					other.setAttribute('aria-pressed', String(other === post));
				});
			});
		});
	}

	function revealSections(page) {
		if (!page || typeof IntersectionObserver !== 'function' ||
			window.matchMedia('(prefers-reduced-motion: reduce)').matches)
			return;

		revealObserver = new IntersectionObserver(function(entries, observer) {
			entries.forEach(function(entry) {
				if (!entry.isIntersecting)
					return;
				observer.unobserve(entry.target);
				entry.target.classList.add('about-enter');
			});
		}, {rootMargin: '0px 0px -32px'});
		page.querySelectorAll('.about-gates figcaption, .about-comparison, .about-section-head, .about-step, .about-pillar, .about-example-card, .about-card, .about-app-links, .about-data-use').forEach(function(item) {
			revealObserver.observe(item);
		});
	}

	function bindDemo(content) {
		var demo = content.querySelector('.about-demo');
		if (demo !== currentDemo && demoLayout) {
			demoLayout.onchange = null;
			demoLayout = null;
		}
		if (demo !== currentDemo && revealObserver) {
			revealObserver.disconnect();
			revealObserver = null;
		}
		if (demo !== currentDemo && explorerObserver) {
			explorerObserver.disconnect();
			explorerObserver = null;
		}
		if (!demo) {
			if (viewportObserver) {
				viewportObserver.disconnect();
				viewportObserver = null;
			}
			currentDemo = null;
			return;
		}
		if (demo === currentDemo && demo.dataset.aboutDemoV2 === '1')
			return;
		if (viewportObserver) {
			viewportObserver.disconnect();
			viewportObserver = null;
		}
		var intro = content.querySelector('.about-intro');
		revealSections(content.querySelector('.about-page'));
		if (intro)
			bindExplorer(intro);
		currentDemo = demo;
		demo.dataset.aboutDemoV2 = '1';

		var video = demo.querySelector('.about-demo-video');
		var controls = demo.querySelector('.about-demo-controls');
		var frame = demo.querySelector('.about-demo-frame');
		var fullscreenBtn = demo.querySelector('.about-demo-fullscreen');
		var playBtn = demo.querySelector('.about-demo-play');
		var overlayPlay = demo.querySelector('.about-demo-play-overlay');
		var seek = demo.querySelector('.about-demo-seek');
		var timeEl = demo.querySelector('.about-demo-time');
		var ccBtn = demo.querySelector('.about-demo-cc');
		var captionsBox = demo.querySelector('.about-demo-captions');
		var sound = demo.querySelector('.about-demo-sound');
		if (!video || !controls || !playBtn || !seek || !sound)
			return;

		function bindSoundButton() {
			if (!demo.isConnected || demo !== currentDemo)
				return;
			var currentBtn = demo.querySelector('.about-demo-sound');
			if (!currentBtn)
				return;
			var hadFocus = document.activeElement === currentBtn;
			var freshSound = currentBtn.cloneNode(true);
			if (currentBtn.parentNode)
				currentBtn.parentNode.replaceChild(freshSound, currentBtn);
			sound = freshSound;
			sound.addEventListener('click', function(event) {
				event.stopImmediatePropagation();
				var enableSound = video.muted || video.volume === 0;
				if (enableSound && video.volume === 0)
					video.volume = 1;
				video.muted = !enableSound;
				updateSound();
			});
			updateSound();
			if (hadFocus)
				sound.focus({ preventScroll: true });
		}

		bindSoundButton();
		if (document.readyState === 'interactive')
			document.addEventListener('DOMContentLoaded', bindSoundButton, { once: true });
		setTimeout(bindSoundButton, 0);

		var captionsEnabled = true;
		var isScrubbing = false;

		video.removeAttribute('controls');
		controls.hidden = false;

		function getTrack() {
			return video.textTracks && video.textTracks.length ? video.textTracks[0] : null;
		}

		function syncTrackMode() {
			var track = getTrack();
			if (track)
				track.mode = 'hidden';
		}

		function updateCaptions() {
			if (!captionsBox)
				return;
			if (ccBtn) {
				ccBtn.setAttribute('aria-pressed', String(captionsEnabled));
				ccBtn.setAttribute('aria-label', captionsEnabled ? 'Hide captions' : 'Show captions');
			}
			if (!captionsEnabled) {
				captionsBox.hidden = true;
				return;
			}
			var track = getTrack();
			var text = '';
			if (track && track.activeCues && track.activeCues.length) {
				var parts = [];
				for (var i = 0; i < track.activeCues.length; i++)
					parts.push(track.activeCues[i].text);
				text = parts.join(' ').trim();
			}
			captionsBox.textContent = text;
			captionsBox.hidden = !text;
		}

		function updatePlayState() {
			var playing = !video.paused && !video.ended;
			playBtn.dataset.playing = String(playing);
			playBtn.setAttribute('aria-label', playing ? 'Pause' : 'Play');
			playBtn.title = playing ? 'Pause' : 'Play';
			if (overlayPlay)
				overlayPlay.hidden = playing;
			updateCaptions();
		}

		function updateSound() {
			var muted = video.muted || video.volume === 0;
			var label = muted ? 'Unmute' : 'Mute';
			sound.dataset.muted = String(muted);
			sound.setAttribute('aria-label', label);
			sound.title = label;
		}

		function updateTime() {
			var duration = isFinite(video.duration) && video.duration > 0 ? video.duration : 0;
			if (duration > 0) {
				seek.max = String(duration);
				if (!isScrubbing)
					seek.value = String(video.currentTime || 0);
			}
			seek.style.setProperty('--demo-progress', (duration ? Number(seek.value) / duration * 100 : 0) + '%');
			if (timeEl) {
				var total = Math.round(duration);
				var elapsed = video.ended ? total : video.currentTime;
				timeEl.textContent = formatTime(elapsed) + (duration ? ' / ' + formatTime(total) : '');
			}
		}

		var playRequest = 0;
		var startTimer;
		var reloadOnPlay = false;

		function clearStartTimer() {
			clearTimeout(startTimer);
		}

		function watchStart() {
			clearStartTimer();
			var position = video.currentTime;
			startTimer = setTimeout(function() {
				if (!demo.isConnected || video.paused || video.ended || video.currentTime !== position)
					return;
				// A pending play() can remain unresolved when a range request stalls.
				reloadOnPlay = true;
				video.pause();
				updatePlayState();
			}, 8000);
		}

		function startPlayback() {
			var request = ++playRequest;
			if (video.error || reloadOnPlay) {
				var position = video.currentTime;
				reloadOnPlay = false;
				video.load();
				if (position > 0)
					video.currentTime = position;
			} else if (video.ended) {
				video.currentTime = 0;
			}
			video.play().catch(function(error) {
				// A later click may already have started another play request.
				if (request !== playRequest)
					return;
				clearStartTimer();
				reloadOnPlay = error.name !== 'NotAllowedError' && error.name !== 'AbortError';
				video.pause();
				updatePlayState();
			});
		}

		function togglePlay() {
			if (viewportObserver) {
				viewportObserver.disconnect();
				viewportObserver = null;
			}
			if (video.paused || video.ended) {
				startPlayback();
			} else {
				++playRequest;
				video.pause();
			}
		}

		playBtn.addEventListener('click', togglePlay);
		video.addEventListener('click', togglePlay);
		if (overlayPlay)
			overlayPlay.addEventListener('click', togglePlay);

		seek.addEventListener('pointerdown', function() { isScrubbing = true; });
		seek.addEventListener('pointerup', function() { isScrubbing = false; });
		seek.addEventListener('input', function() {
			var targetTime = parseFloat(seek.value);
			if (isFinite(targetTime))
				video.currentTime = targetTime;
			updateTime();
		});
		seek.addEventListener('change', function() {
			isScrubbing = false;
		});

		if (ccBtn) {
			ccBtn.addEventListener('click', function() {
				captionsEnabled = !captionsEnabled;
				updateCaptions();
			});
		}

		if (fullscreenBtn && frame) {
			var canFullscreen = document.fullscreenEnabled && typeof frame.requestFullscreen === 'function';
			var canNativeFullscreen = typeof video.webkitEnterFullscreen === 'function';
			fullscreenBtn.hidden = !canFullscreen && !canNativeFullscreen;

			function updateFullscreen() {
				var active = document.fullscreenElement === frame || !!video.webkitDisplayingFullscreen;
				var label = active ? 'Exit fullscreen' : 'Enter fullscreen';
				fullscreenBtn.setAttribute('aria-pressed', String(active));
				fullscreenBtn.setAttribute('aria-label', label);
				fullscreenBtn.title = label;
			}

			frame.addEventListener('fullscreenchange', updateFullscreen);
			video.addEventListener('webkitbeginfullscreen', updateFullscreen);
			video.addEventListener('webkitendfullscreen', updateFullscreen);
			fullscreenBtn.addEventListener('click', function() {
				if (document.fullscreenElement === frame)
					document.exitFullscreen().catch(updateFullscreen);
				else if (video.webkitDisplayingFullscreen)
					video.webkitExitFullscreen();
				else if (canFullscreen)
					frame.requestFullscreen().catch(updateFullscreen);
				else if (canNativeFullscreen) {
					var track = getTrack();
					if (track)
						track.mode = captionsEnabled ? 'showing' : 'hidden';
					try {
						video.webkitEnterFullscreen();
					} catch (error) {
						syncTrackMode();
					}
				}
			});
			video.addEventListener('webkitendfullscreen', syncTrackMode);
		}

		var wide = video.querySelector('source[media]');
		var tall = video.querySelector('source:not([media])');
		if (wide && tall && window.matchMedia) {
			demoLayout = window.matchMedia(wide.media);
			video.poster = (demoLayout.matches ? wide : tall).dataset.poster;
			demoLayout.onchange = function(event) {
				var position = video.currentTime;
				var resume = !video.paused && !video.ended;
				++playRequest;
				clearStartTimer();
				reloadOnPlay = false;
				video.poster = (event.matches ? wide : tall).dataset.poster;
				video.load();
				if (position > 0)
					video.currentTime = position;
				if (resume)
					startPlayback();
			};
		}

		video.addEventListener('play', updatePlayState);
		video.addEventListener('play', watchStart);
		video.addEventListener('waiting', watchStart);
		video.addEventListener('playing', clearStartTimer);
		video.addEventListener('pause', clearStartTimer);
		video.addEventListener('error', function() {
			clearStartTimer();
			video.pause();
			updatePlayState();
		});
		video.addEventListener('pause', updatePlayState);
		video.addEventListener('ended', updatePlayState);
		video.addEventListener('volumechange', updateSound);
		video.addEventListener('loadedmetadata', function() {
			syncTrackMode();
			updateTime();
			updateCaptions();
		});
		video.addEventListener('timeupdate', function() {
			updateTime();
			updateCaptions();
		});

		syncTrackMode();
		if (video.textTracks && typeof video.textTracks.addEventListener === 'function') {
			video.textTracks.addEventListener('addtrack', function(e) {
				syncTrackMode();
				if (e.track)
					e.track.addEventListener('cuechange', updateCaptions);
			});
		}
		var initialTrack = getTrack();
		if (initialTrack)
			initialTrack.addEventListener('cuechange', updateCaptions);

		updatePlayState();
		updateSound();
		updateTime();
		updateCaptions();

		if (typeof IntersectionObserver !== 'function')
			return;
		var observer = new IntersectionObserver(function(entries) {
			var entry = entries[entries.length - 1];
			if (observer !== viewportObserver || entry.intersectionRatio < 0.5 || !demo.isConnected)
				return;
			observer.disconnect();
			var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			if (!reduceMotion && video.muted && video.paused && !video.ended)
				startPlayback();
		}, { threshold: 0.5 });
		video.addEventListener('play', function() {
			observer.disconnect();
		}, { once: true });
		viewportObserver = observer;
		observer.observe(video);
	}

	function init() {
		var content = document.getElementById('content');
		if (!content)
			return;
		bindCopyButtons(content);
		bindDemo(content);
		if (typeof MutationObserver === 'function') {
			new MutationObserver(function() {
				bindDemo(content);
			}).observe(content, { childList: true });
		}
	}

	if (document.readyState === 'loading')
		document.addEventListener('DOMContentLoaded', init);
	else
		init();
})();
