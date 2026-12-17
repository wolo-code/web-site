"""Replace only the garden sequence and mix the five Google TTS cues into the pre-narration master."""
import os
from pathlib import Path
import subprocess
import sys

here = Path(__file__).resolve().parent
master, frames, output = map(Path, sys.argv[1:])
if master.resolve() == output.resolve():
    raise ValueError("Keep the original master separate")
if any(not (frames / f"{i:04}.png").is_file() for i in range(342)):
    raise ValueError("Render all 342 opening frames first")
cues = [(4520, 1.12), (6160, 1.15), (8270, 1.32), (10970, 1.20), (13480, 1.10)]
inputs = []
filters = [
    "[0:v:0]split[before][after]",
    "[before]trim=end_frame=136,setpts=PTS-STARTPTS[logo]",
    "[1:v]trim=end_frame=342,scale=out_color_matrix=bt709,format=yuv420p,setsar=1[opening]",
    "[after]trim=start_frame=478,setpts=PTS-STARTPTS[body]",
    "[logo][opening][body]concat=n=3:v=1:a=0[film]",
    "[0:a]volume='1-0.70*clip((t-4.1)/0.45,0,1)*clip((16.15-t)/0.55,0,1)':eval=frame[bed]",
]
for i, (start, tempo) in enumerate(cues, 1):
    inputs.extend(["-i", here / "voice" / f"voice{i}.mp3"])
    filters.append(f"[{i+1}:a]atempo={tempo},aresample=48000,pan=stereo|c0=c0|c1=c0,"
                   f"adelay={start}:all=1[v{i}]")
filters.append("[bed][v1][v2][v3][v4][v5]amix=inputs=6:duration=first:normalize=0[audio]")
subprocess.run([
    os.getenv("FFMPEG_PATH", "ffmpeg"), "-y", "-loglevel", "error",
    "-i", master, "-framerate", "30", "-i", frames / "%04d.png", *inputs,
    "-filter_complex", ";".join(filters), "-map", "[film]", "-map", "[audio]", "-map", "0:v:1",
    "-c:v:0", "libx264", "-preset", "fast", "-crf", "16", "-pix_fmt:v:0", "yuv420p",
    "-colorspace:v:0", "bt709", "-color_trc:v:0", "bt709", "-color_primaries:v:0", "bt709",
    "-c:a", "aac", "-b:a", "224k", "-c:v:1", "copy", "-disposition:v:1", "attached_pic",
    "-t", "39.533333", "-movflags", "+faststart", output
], check=True)
