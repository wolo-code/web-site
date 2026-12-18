# Wolo Code demo audio sources

This record covers the 43.33-second [About video](../../Root/Resource/About/wolo-core.mp4). The [English captions](../../Root/Resource/About/wolo-core.vtt) and [opening script](captions.txt) are separate from the mix.

## Opening music · 0:00–0:17.800

[prelude.flac](prelude.flac) is a local soft-piano synthesis of bars 1–4 of Johann Sebastian Bach’s Prelude in C major, BWV 846, from *The Well-Tempered Clavier*, Book I. The tempo is 57 bpm. The notes were synthesized from oscillators for this project without using a third-party performance, sample library or recording.

The composition and the historical edition are public domain. [IMSLP’s score listing](https://imslp.org/wiki/Prelude_and_Fugue_in_C_major%2C_BWV_846_%28Bach%2C_Johann_Sebastian%29) identifies score #02206 as Franz Kroll’s edition in *Bach-Gesellschaft Ausgabe*, volume XIV, pages 1–5, Breitkopf & Härtel, Leipzig, 1866. The public-domain finding applies to the score. The project makes no separate public-domain dedication of the resulting audio or finished mix.

## Opening narration · 0:04.533–0:19.733

[narrator.flac](narrator.flac) uses the American English male preset [am_michael](https://huggingface.co/hexgrad/Kokoro-82M/blob/main/voices/am_michael.pt) from [Kokoro 82M v1.0](https://huggingface.co/hexgrad/Kokoro-82M). The local render used kokoro-js 1.2.1, the [quantized ONNX model](https://huggingface.co/onnx-community/Kokoro-82M-v1.0-ONNX), CPU inference and speed 0.93. The model cards list Apache License 2.0. That license describes the model weights and does not establish public-domain status for the narration. The site distributes rendered speech only.

## Effects and walkthrough

- The opening whoosh is the project’s [logo-air.wav](logo-air.wav), introduced in site commit 9697364. Its earlier provenance is undocumented.
- At 0:18.355 the original 25-second Wolo walkthrough mix fades in under the end of the opening narration. It includes music, the host, guest, later narrator, keyboard clicks and meeting chime. The source is `Root/Resource/About/wolo-core.mp4` at site revision `66ca8755f4106c900731b57db56fdc1a6043f681`. Its SHA-256 is `62c14540ba4df8da17b22df41aaccf3695cc2f576f429f0a187822b287df0b9d`.
- The project owner confirmed the prior audio was public domain and requested web publication. The supplied mix does not identify the later speakers, voice models, composer or recording credits. Their identities and the prior audio’s public-domain status could not be independently verified.
- [narrate.py](narrate.py) takes only the picture from the intermediate master at 2aecdee. This excludes the separate Pixabay lead-in from the earlier preview. The old Translate clips in `voice/` are also excluded.

## Release check

The final MP4 SHA-256 is `1db60b7059f8734bfefcc44a83adc7d011df5200247bd8e44f9d412cbb0a6922`. Recheck the sources and update this digest when replacing audio.
