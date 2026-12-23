# Wolo Code demo audio sources

## Current 54.2-second wide and portrait editions

Both editions use the piano opening from 5450cb8 with a gentler volume change and the original walkthrough music in 74cf8fd. The isolated garden narration enters at 5.07 seconds over the same piano track. The mix rejoins the earlier master at 8.2 seconds. The mix subtracts the old lines using the isolated narrator and dialogue tracks. Google AI Studio generated two complete 24 kHz takes with Gemini 3.8 Flash TTS, Gero and the Friendly style. The script uses “Woh-loh” for pronunciation. [Number explanation](voice/number.flac) begins at 20.730 seconds and [app instruction “Open the app and type the three words”](voice/instruction.flac) at 32.133 seconds. Both are lossless copies of the generated WAV files with no internal edits. The isolated keyboard stem reduces typing volume under the second cue. The historical recording credits below still apply.

## Archived Meeting Point edition

“Meeting Point” was generated with OpenAI Sound specifically for the Wolo Code demo. The prompt described a gentle instrumental at 89 bpm with felt piano, guitar, bass and brushed percussion. No existing recording, artist or song was supplied as a musical reference. The exported score repeats a passage with a 640 ms crossfade and preserves the final chord. The WAV and MP3 are in the workspace exports directory. Generation does not establish exclusivity or guarantee clearance.

The mix at a446ba4 used this score exclusively. It draws on the existing voice and logo recordings described below, plus the sibling shorts project’s isolated dialogue, keyboard and meeting stems saved under `voice/` as FLAC. The last word of the closing line comes from “See the exact spot”. The mix leaves a pause after “Wolo Code”, compresses speech gently, lowers keyboard sounds and ducks music under the voices. The previous music tracks are absent from this mix. This record does not confirm independent clearance of the pre-existing speech and sound effects.

## Earlier edition

This record covers the 48.33-second [About video](../../Root/Resource/About/wolo-core.mp4). The [English captions](../../Root/Resource/About/wolo-core.vtt) and [opening script](captions.txt) are separate from the mix.

## Opening music · 0:05–0:22.800

[prelude.flac](prelude.flac) is a local soft-piano synthesis of bars 1–4 of Johann Sebastian Bach’s Prelude in C major, BWV 846, from *The Well-Tempered Clavier*, Book I. The tempo is 57 bpm. The notes were synthesized from oscillators for this project without using a third-party performance, sample library or recording.

The composition and the historical edition are public domain. [IMSLP’s score listing](https://imslp.org/wiki/Prelude_and_Fugue_in_C_major%2C_BWV_846_%28Bach%2C_Johann_Sebastian%29) identifies score #02206 as Franz Kroll’s edition in *Bach-Gesellschaft Ausgabe*, volume XIV, pages 1–5, Breitkopf & Härtel, Leipzig, 1866. The public-domain finding applies to the score. The project makes no separate public-domain dedication of the resulting audio or finished mix.

## Lalbagh narration · 0:00.530–0:05.650

[The opening voice](voice/lalbagh.flac) uses Gero in Google AI Studio with Gemini 3.8 Flash TTS and the Friendly style, matching the airport sequence. The prompt spells Lalbagh as “Lahl Bahg”. The downloaded 24 kHz mono WAV is stored losslessly as FLAC.

## Airport transition · 0:05.980–0:09.310

[The transition](voice/airport-bridge.flac) uses the same Gero voice, model and Friendly style. The line is “At the airport, a pillar number tells you exactly where.”

## Airport and pillar narration · 0:09.533–0:24.733

[narrator.flac](narrator.flac) contains the Gero voice generated in [Google AI Studio](https://aistudio.google.com/generate-speech) with Gemini 3.8 Flash TTS. The five lines were separated at pauses, aligned with the existing captions and reduced by 4 dB before mixing.

## Effects and walkthrough

- The opening whoosh is the project’s [logo-air.wav](logo-air.wav), introduced in site commit 9697364. Its earlier provenance is undocumented.
- At 0:23.355 the original 25-second Wolo Code walkthrough mix fades in under the end of the opening narration. It includes music, the host, guest, later narrator, keyboard clicks and meeting chime. The source is `Root/Resource/About/wolo-core.mp4` at site revision `66ca8755f4106c900731b57db56fdc1a6043f681`. Its SHA-256 is `62c14540ba4df8da17b22df41aaccf3695cc2f576f429f0a187822b287df0b9d`.
- The project owner confirmed the prior audio was public domain and requested web publication. The supplied mix does not identify the later speakers, voice models, composer or recording credits. Their identities and the prior audio’s public-domain status could not be independently verified.
- [narrate.py](narrate.py) takes only the picture from the intermediate master at 2aecdee. This excludes the separate Pixabay lead-in from the earlier preview. The old Translate clips in `voice/` are also excluded.

## Release check

The final MP4 SHA-256 is `68d6a2d7a0dc166d0c7e10382dc267b46b201425fc96b9916f55b8a3b07f3307`. Recheck the sources and update this digest when replacing audio.
