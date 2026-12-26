# About video

## Creator Introduction

The current 30 fps masters contain 1,800 portrait frames and 1,801 wide frames. The commands below recreate earlier editions and will overwrite the introduction if used directly. For subsequent walkthrough edits, keep frames 0–280 and the matching audio from the current masters. The original garden resumes at frame 281 (frame 107 of revision 94f7f55). Later captions move forward by 5.8 seconds.

Frames 0–95 show the Wolo Code Logo Reveal. The portrait shot starts wide and eases into a gentle zoom and pan, keeping the illuminated Wolo Code sign visible throughout. The portrait frame fades to warm off-white below the presenter. The **Creator Nameplate** reads “Ujjwal Singh” above “Inventor” in both editions. In wide shots the nameplate fades in above the illuminated sign. Both nameplates fade out from 0:06.07 to 0:07.03 while Ujjwal continues speaking. The portrait **Nameplate Notch** fades out over the next 0.4 seconds, disappearing at 0:07.43. The portrait **Lalbagh Hero** shows the **Wolo Code Logo** directly on the dark background. The **Lalbagh Hero Marker** keeps a single sharp circular center throughout the zoom. A translucent **Logo Backplate** with softly blurred edges separates the logo from the light backgrounds in the airport, pillar and call scenes and on the **Demo End Card**. Both editions use a motion-tracked blink in the **Creator Introduction**. The **Demo Soundtrack** retains the 4 dB lift on “Code” and uses a low cut, warmer low mids, softened treble and gentle compression on the introduction. The voice level is matched to the following narration through “Meet me at the park”. The wide **Lalbagh Hero** and **Airport Drop-off** headings use SF Bold with paired quotation marks. Both editions use a soft blue glow around the lettering, with a slightly wider halo in portrait. Frames 96–280 show Ujjwal with a brief blink. The recording starts at 0.867 seconds of the original take and continues in voiceover over the garden. Keep the invitation in the audio mix and external captions. Both formats share the same soundtrack and WebVTT file. The pillar heading reads “each covering a 1m radius”. The **Glass House Marker** grows in place from 0:31.40 to 0:32.53 with its tip on the meeting point, then holds for one second before the **Call Transition**. The **Pillar Radius** heading and **1m Scale** keep the numeral and unit tight throughout the fades. The **Lalbagh Hero Marker**, **Glass House Marker** and **Destination Marker** use the same red fill as the **Demo Thumbnail**. The **Creator Introduction** shows one tracked blink with a gradual reopening. The wide **Airport Drop-off** zooms gently toward pillar 11. In the wide **Meeting Scene**, “Right on the spot” and the two walkers fade together before the **Demo End Card**. The **Demo Soundtrack** sustains the “n” in “an everyday problem” and lets “Your exact spot” trail off naturally. The opening.js timeline starts at master frame 556.

## Wide edition before the introduction

After the scene and portrait commands below, run `python3 tools/about-demo/wide.py ../../exports/wolo-core-wide.mp4` on macOS with Pillow and FFmpeg. Set `FFMPEG` to the executable path if needed. The output directory must exist. The renderer produces a 1920 × 1080 MP4, a JPEG poster and a matching external WebVTT file. Copy the MP4 and JPEG into `Root/Resource/About/`. The About player uses them at 861px and above. Both formats share the portrait WebVTT file.

The scene cuts and crops match the 1,627-frame portrait master. Check them again when replacing that master. The wide edition uses the four-gate illustration for the opening zoom and copies the stereo track directly.

## Captions

Edit `Root/Resource/About/wolo-core.vtt` in the site repository to change the timed captions shown by the CC button. Caption edits do not require an MP4 render. The separate `tools/about-demo/captions.txt` contains the airport and pillar narration script.

## Speech and animation pass

From the site repository, run these commands with Playwright Chromium, Pillow, FFmpeg and the sibling shorts checkout (1f171aa) before rendering the wide edition.

```sh
frames=$(mktemp -d)
python3 tools/about-demo/refresh_scenes.py ../../../shorts "$frames"
python3 tools/about-demo/finish_portrait.py "$frames"
```

The portrait pass uses the master at 74cf8fd for the original picture and walkthrough music. It applies the garden caption, pillar heading, SVG chat bubbles and map descent. The wide render takes the finished soundtrack directly from the portrait MP4.

The mix keeps the earlier piano lead and uses complete Gero takes from voice/number.flac and voice/instruction.flac. The wide reveal crops the original 3D animation from the portrait master. The word pulses in call.js use fixed positions for the three words and closing slash. Run refresh_scenes.py after changing the animation.

## Original portrait edition

Run `python3 tools/about-demo/release.py` from the site repository on macOS with Swift and FFmpeg. The script reads the logo and its audio from 97f1832 and the Lalbagh master from 5f5e2f2. Both revisions must be available locally. The four-gate zoom in `Garden.swift` opens with “Meet me at the park” over piano. Frame 165 supplies the poster and embedded cover. The original narration resumes at “One address”. The script warms the highlights, adds stationary grain after the garden, dissolves into the call and renders the store badges from the site SVGs. The final film runs 54.2 seconds. The checked-in WebVTT cues include the lead.

## Lalbagh master

The 48.33-second film opens with a 286-frame sequence from the Glass House pin to airport pillar 11. Gero says “Meet me at Lalbagh” followed by “One address. Hundreds of meeting spots” and “Where exactly?” The poster uses frame 165. The garden dissolves into the airport as Gero explains what a pillar number does. The original airport example begins at 9.533 seconds and the closing card starts at 45.833 seconds.

From the site repository, use Python Playwright, Chromium and FFmpeg with the previous finished film as the source. It includes the final end card and audio edit. The script replaces the first 136 frames and delays the existing soundtrack by five seconds. It also redraws frames 951–1120 of the source using the sibling shorts checkout (animation revision 1f171aa).

```sh
git show 037277b:Root/Resource/About/wolo-core.mp4 > /tmp/gates-base.mp4
python3 tools/about-demo/lalbagh.py /tmp/gates-base.mp4 ../../../shorts
```

## Narrated master before the Lalbagh introduction

The 43.33-second film uses the 136-frame portrait logo and a 456-frame narrated airport and garden opening. The renderer takes the CODE paths from `Root/Resource/logo_code.svg` and fades them in beneath Wolo as the smoke clears. The airport text reads “one-one” followed by “or ‘eleven’”. The side serials clear the central ring and fade as the words appear. A dotted line connects the raised pin to the meeting spot.

The two-argument render draws 270 navigation and meeting frames (405–674 in Wolo Shorts, 955–1224 in the film). The 69-frame zoom in `navigation.js` uses blue oceans and green and sandy land bands and keeps the green garden aligned with the map as the camera slows. The city uses one camera and reveals progressively finer roads across the full viewport. Flower beds sit behind the two walkers. The edit returns to the master at 40.83 seconds, preserving audio and caption timing.

The logo whoosh comes from `logo-air.wav`. The first 17.8 seconds use `prelude.flac`, a soft piano rendering of bars 1–4 of J. S. Bach’s Prelude in C major, BWV 846 (Bach-Gesellschaft, volume XIV, 1866), at 57 bpm. The original walkthrough mix fades in at 18.355 seconds. See [audio sources and licenses](AUDIO_SOURCES.md).

The default speech in `narrator.flac` uses Gero from Google AI Studio (Gemini 3.8 Flash TTS). The five lines start 0.10, 2.00, 5.25, 8.33 and 11.67 seconds after the logo. For pronunciation, “Wolo” was read as “Woh-loh” and “Lalbagh” as “Lahl Bahg”. To change the narration, append a timed recording as the fifth argument to `narrate.py`. It starts at 4.533 seconds and should fit within 15.2 seconds. Match the five lines in `captions.txt` to the WebVTT cues. The Translate clips in `voice/` belong to an earlier script.

The silent `logo-portrait.mp4` is a 1080 × 1920 Cycles render of the Wolo Tall camera in `Intro/Wolo-Tall.blend`, frames 39–100 at 24 fps, 32 samples with OptiX denoising. The 30 fps export holds the final frame through frame 135. The final mix smooths render noise and jagged edges only on these logo frames. It keeps a constant 30 fps and inserts keyframes at most two seconds apart to limit decoding after a seek. The current walkthrough and its audio start 3.8 seconds later than in the previous edition.

From the site repository, with Python Playwright, Chromium and FFmpeg installed, extract the picture master and the original walkthrough mix separately. Use a fresh directory for the frames.

```powershell
$film = "Root/Resource/About/wolo-core.mp4"
git archive --format=zip -o "$env:TEMP/about-base.zip" 2aecdee $film
Expand-Archive "$env:TEMP/about-base.zip" "$env:TEMP/about-base" -Force
git archive --format=zip -o "$env:TEMP/about-walkthrough.zip" 66ca875 $film
Expand-Archive "$env:TEMP/about-walkthrough.zip" "$env:TEMP/about-walkthrough" -Force
$frames = Join-Path $env:TEMP ([guid]::NewGuid().ToString())
python tools/about-demo/render.py ../../../Intro/wolo-shorts/project $frames
python tools/about-demo/narrate.py "$env:TEMP/about-base/$film" $frames "$env:TEMP/narrated-master.mp4" "$env:TEMP/about-walkthrough/$film"
```

## Previous edition without opening narration

Use the 35-second About master from site commit f0a80f3. From the workspace root in PowerShell, run

```powershell
$site = "Web/site/project"
$film = "Root/Resource/About/wolo-core.mp4"
git -C $site archive --format=zip -o "$env:TEMP/about-master.zip" f0a80f3 $film
Expand-Archive "$env:TEMP/about-master.zip" "$env:TEMP/about-master" -Force
python "$site/tools/about-demo/finish.py" "$env:TEMP/about-master/$film" Intro/Cuts/Wolo-Tall-39.mp4 Intro/wolo-shorts/project/out/wolo-core-music.wav "$site/$film"
```

The logo adds 136 frames at 30 fps. The music crossfades into the master mix, and the end card uses a clean background from before the example appears. The checked-in captions include the 4.533-second offset.

## Original 35-second master

The About edition uses the Wolo Shorts project at revision `1f171aa` and its original 25-second export at `out/wolo-core.mp4`. The source export has SHA-256 `721c8d5eb5e37c99bf31ecc501c99dfd89dcc449e29fccdd3a5e2cdec5924810`. The renderer reads that project without modifying it.

With Python Playwright, Chromium and FFmpeg installed, run this from the site repository. Set `FFMPEG_PATH` if FFmpeg is outside your PATH.

```sh
python3 tools/about-demo/render.py /path/to/shorts
```

In the current renderer, the one-argument command replaces `Root/Resource/About/wolo-core.mp4` and `wolo-core-poster.png`. It draws the opening through 15.2 seconds, resumes the call at source time 1.4 seconds with Bengaluru in the reply, then joins the original walkthrough at source time 5.4 seconds. The original audio starts 13.8 seconds later. The current captions are for the finished edition.

## Illustration

The generated airport illustration in `airport.jpg` includes pillar 11. It fills the picture area from 4.533 seconds until the crossfade to the garden at 9.46–9.76 seconds. The poster keeps the garden.

The interactive scene and video share `Root/Resource/About/lalbagh-garden.jpg`. The built-in image generator created the background with the following prompt. The page and video each draw their own pillars and text.

> Create a beautiful landscape 3:2 full-bleed editorial travel illustration, the background plate for an interactive explainer. Lalbagh Glass House, Bengaluru, India, seen directly from the front across its sunny garden plaza. Distinctive delicate Victorian iron and glass conservatory, a large central arched barrel-vault glass roof with ornate deep red iron ribs and lower glass wings, airy reflections of sky, a dark open entrance. Entire building centered in the upper half of the image. Giant lush dark teal tree canopies frame top corners, layers of bright green tropical palms, abundant vermilion and pink flowers hugging outer edges, turquoise sky and glowing cream clouds, two or three tiny distant visitors in Indian dress very near the entrance for scale. The lower 47% must be a broad empty pale warm sandstone paved forecourt, subtle perspective seams, some leaf shadows from left, unobstructed across whole foreground for interactive markers added later. Bright golden morning light. Elegant screenprinted vintage travel poster meets contemporary animation background, confident graphic shapes, beautiful light and shadows, sophisticated limited palette, slight paper grain, handmade, inviting, specific. No words, lettering, text, signs, logos, borders, UI, numbers, freestanding pillars, posts or markers, no close-up people.
