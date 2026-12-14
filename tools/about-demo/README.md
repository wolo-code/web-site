# About video

The About edition uses the Wolo Shorts project at revision `1f171aa` and its original 25-second export at `out/wolo-core.mp4`. The source export has SHA-256 `721c8d5eb5e37c99bf31ecc501c99dfd89dcc449e29fccdd3a5e2cdec5924810`. The renderer reads that project without modifying it.

With Python Playwright, Chromium and FFmpeg installed, run this from the site repository. Set `FFMPEG_PATH` if FFmpeg is outside your PATH.

```sh
python3 tools/about-demo/render.py /path/to/shorts
```

The renderer replaces `Root/Resource/About/wolo-core.mp4` and `wolo-core-poster.png`. It draws the opening through 11.4 seconds, resumes the call at source time 1.4 seconds with Bengaluru in the reply, then joins the original walkthrough at source time 5.4 seconds. The original audio starts 10 seconds later. The English cues in `wolo-core.vtt` use the final timeline.

## Illustration

The interactive scene and video share `Root/Resource/About/lalbagh-garden.jpg`. The built-in image generator created the background with the following prompt. The page and video each draw their own pillars and text.

> Create a beautiful landscape 3:2 full-bleed editorial travel illustration, the background plate for an interactive explainer. Lalbagh Glass House, Bengaluru, India, seen directly from the front across its sunny garden plaza. Distinctive delicate Victorian iron and glass conservatory, a large central arched barrel-vault glass roof with ornate deep red iron ribs and lower glass wings, airy reflections of sky, a dark open entrance. Entire building centered in the upper half of the image. Giant lush dark teal tree canopies frame top corners, layers of bright green tropical palms, abundant vermilion and pink flowers hugging outer edges, turquoise sky and glowing cream clouds, two or three tiny distant visitors in Indian dress very near the entrance for scale. The lower 47% must be a broad empty pale warm sandstone paved forecourt, subtle perspective seams, some leaf shadows from left, unobstructed across whole foreground for interactive markers added later. Bright golden morning light. Elegant screenprinted vintage travel poster meets contemporary animation background, confident graphic shapes, beautiful light and shadows, sophisticated limited palette, slight paper grain, handmade, inviting, specific. No words, lettering, text, signs, logos, borders, UI, numbers, freestanding pillars, posts or markers, no close-up people.
