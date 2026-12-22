"""Fit the high-resolution logo and narrated garden sequence to the 2aecdee walkthrough."""
import os
from pathlib import Path
import subprocess
import sys

here = Path(__file__).resolve().parent
master, frames, output, walkthrough = map(Path, sys.argv[1:5])
if output.resolve() in (master.resolve(), walkthrough.resolve()):
    raise ValueError("Keep the original master separate")
if any(not (frames / f"{i:04}.png").is_file() for i in range(456)):
    raise ValueError("Render all 456 opening frames first")
if any(not (frames / f"nav-{i:04}.png").is_file() for i in range(405, 675)):
    raise ValueError("Render all 270 navigation and meeting frames first")
inputs = ["-i", here / "logo-air.wav", "-i", here / "prelude.flac",
          "-i", sys.argv[5] if len(sys.argv) == 6 else here / "narrator.flac",
          "-i", here / "logo-portrait.mp4",
          "-i", here.parents[1] / "Root/Resource/About/wolo-core-poster.png",
          "-i", walkthrough, "-framerate", "30", "-start_number", "405", "-i", frames / "nav-%04d.png",
          "-i", frames / "code.png"]
filters = [
    # Smooth render noise and stair-stepped edges as the smoke clears.
    # Keep the text and illustrations in the rest of the film unfiltered.
    "[5:v]trim=end_frame=136,setpts=PTS-STARTPTS,setsar=1,"
    "hqdn3d=2:1.5:3:2,gblur=sigma=0.65:steps=3,split[smoke][plain]",
    "[9:v]format=rgba[code]",
    "[smoke][code]overlay=(W-w)/2:1100[mark]",
    "[plain][mark]blend=all_expr='A+(B-A)*clip((N-30)/49,0,1)',format=yuv420p[logo]",
    "[1:v]trim=end_frame=456,scale=out_color_matrix=bt709,format=yuv420p,setsar=1[opening]",
    "[0:v:0]trim=start_frame=478,setpts=PTS-STARTPTS,split=3[base][icons][blank]",
    # The closing icons span y=894..1244. Shift them up 110 px to center
    # the group at y=960, filling the vacated strip from the same background.
    "[icons]crop=216:454:432:830[group]",
    "[blank]crop=216:110:432:680[paper]",
    "[base][paper]overlay=432:1174:enable='gte(n,642)'[clean]",
    "[clean][group]overlay=432:720:enable='gte(n,642)'[body]",
    # Walkthrough time starts at film frame 550. The body begins 42 frames later.
    "[body]split[before][after]",
    "[before]trim=end_frame=363,setpts=PTS-STARTPTS[call]",
    "[8:v]trim=end_frame=270,scale=out_color_matrix=bt709,format=yuv420p,setsar=1[nav]",
    "[after]trim=start_frame=633,setpts=PTS-STARTPTS[arrival]",
    "[logo][opening][call][nav][arrival]concat=n=5:v=1:a=0,fps=30[film]",
    "[2:a]volume=-6dB,pan=stereo|c0=c0|c1=c0[air]",
    # Use the original 25-second mix directly. The older picture master
    # includes a separate stock music lead-in. Keep the measured AAC offset.
    "[7:a]aresample=48000,asetpts=PTS-STARTPTS,afade=t=in:d=0.95,adelay=881024S:all=1[body_audio]",
    "[4:a]aresample=48000,adelay=4533:all=1,pan=stereo|c0=c0|c1=c0[voice]",
    "[body_audio][air][3:a][voice]amix=inputs=4:duration=first:normalize=0[audio]",
]
subprocess.run([
    os.getenv("FFMPEG_PATH", "ffmpeg"), "-y", "-loglevel", "error",
    "-i", master, "-framerate", "30", "-i", frames / "%04d.png", *inputs,
    "-filter_complex", ";".join(filters), "-map", "[film]", "-map", "[audio]", "-map", "6:v:0",
    "-c:v:0", "libx264", "-preset", "fast", "-threads:v:0", "6", "-crf", "17", "-pix_fmt:v:0", "yuv420p",
    # Limit seek preroll to two seconds and start the opening, garden and walkthrough on a clean frame.
    "-g:v:0", "60", "-force_key_frames:v:0", "expr:eq(n,136)+eq(n,293)+eq(n,592)",
    "-x264-params:v:0", "zones=0,135,b=1.2",
    "-colorspace:v:0", "bt709", "-color_trc:v:0", "bt709", "-color_primaries:v:0", "bt709",
    "-c:a", "aac", "-b:a", "224k", "-c:v:1", "copy", "-disposition:v:1", "attached_pic",
    "-t", "43.333333", "-movflags", "+faststart", output
], check=True)
