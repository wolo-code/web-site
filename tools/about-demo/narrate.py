"""Replace only the garden sequence and mix the logo effect and optional timed narration into the pre-narration master."""
import os
from pathlib import Path
import subprocess
import sys

here = Path(__file__).resolve().parent
master, frames, output = map(Path, sys.argv[1:4])
if master.resolve() == output.resolve():
    raise ValueError("Keep the original master separate")
if any(not (frames / f"{i:04}.png").is_file() for i in range(342)):
    raise ValueError("Render all 342 opening frames first")
inputs = ["-i", here / "logo-air.wav"]
filters = [
    "[0:v:0]split[before][after]",
    "[before]trim=end_frame=136,setpts=PTS-STARTPTS[logo]",
    "[1:v]trim=end_frame=342,scale=out_color_matrix=bt709,format=yuv420p,setsar=1[opening]",
    "[after]trim=start_frame=478,setpts=PTS-STARTPTS[body]",
    "[logo][opening][body]concat=n=3:v=1:a=0[film]",
    "[2:a]volume=-6dB,pan=stereo|c0=c0|c1=c0[air]",
]
if len(sys.argv) == 5:
    inputs.extend(["-i", sys.argv[4]])
    filters.extend([
        "[0:a]volume='1-0.70*clip((t-4.1)/0.45,0,1)*clip((16.15-t)/0.55,0,1)':eval=frame[bed]",
        "[3:a]aresample=48000,adelay=4533:all=1[voice]",
        "[bed][air][voice]amix=inputs=3:duration=first:normalize=0[audio]",
    ])
else:
    filters.append("[0:a][air]amix=inputs=2:duration=first:normalize=0[audio]")
subprocess.run([
    os.getenv("FFMPEG_PATH", "ffmpeg"), "-y", "-loglevel", "error",
    "-i", master, "-framerate", "30", "-i", frames / "%04d.png", *inputs,
    "-filter_complex", ";".join(filters), "-map", "[film]", "-map", "[audio]", "-map", "0:v:1",
    "-c:v:0", "libx264", "-preset", "fast", "-crf", "16", "-pix_fmt:v:0", "yuv420p",
    "-colorspace:v:0", "bt709", "-color_trc:v:0", "bt709", "-color_primaries:v:0", "bt709",
    "-c:a", "aac", "-b:a", "224k", "-c:v:1", "copy", "-disposition:v:1", "attached_pic",
    "-t", "39.533333", "-movflags", "+faststart", output
], check=True)
