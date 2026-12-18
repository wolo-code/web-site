"""Replace the garden sequence and first 14 seconds of music in the 2aecdee master."""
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
inputs = ["-i", here / "logo-air.wav", "-i", here / "prelude.flac",
          "-i", sys.argv[4] if len(sys.argv) == 5 else here / "narrator.flac"]
filters = [
    "[0:v:0]split[before][after]",
    "[before]trim=end_frame=136,setpts=PTS-STARTPTS[logo]",
    "[1:v]trim=end_frame=342,scale=out_color_matrix=bt709,format=yuv420p,setsar=1[opening]",
    "[after]trim=start_frame=478,setpts=PTS-STARTPTS,split=3[base][icons][blank]",
    # The closing icons span y=894..1244. Shift them up 110 px to center
    # the group at y=960, filling the vacated strip from the same background.
    "[icons]crop=216:454:432:830[group]",
    "[blank]crop=216:110:432:680[paper]",
    "[base][paper]overlay=432:1174:enable='gte(n,642)'[clean]",
    "[clean][group]overlay=432:720:enable='gte(n,642)'[body]",
    "[logo][opening][body]concat=n=3:v=1:a=0[film]",
    "[2:a]volume=-6dB,pan=stereo|c0=c0|c1=c0[air]",
    "[0:a]afade=t=in:st=14:d=1.55:curve=qua[body_audio]",
    "[4:a]aresample=48000,adelay=4533:all=1,pan=stereo|c0=c0|c1=c0[voice]",
    "[body_audio][air][3:a][voice]amix=inputs=4:duration=first:normalize=0[audio]",
]
subprocess.run([
    os.getenv("FFMPEG_PATH", "ffmpeg"), "-y", "-loglevel", "error",
    "-i", master, "-framerate", "30", "-i", frames / "%04d.png", *inputs,
    "-filter_complex", ";".join(filters), "-map", "[film]", "-map", "[audio]", "-map", "0:v:1",
    "-c:v:0", "libx264", "-preset", "veryfast", "-threads:v:0", "6", "-crf", "15", "-pix_fmt:v:0", "yuv420p",
    "-colorspace:v:0", "bt709", "-color_trc:v:0", "bt709", "-color_primaries:v:0", "bt709",
    "-c:a", "aac", "-b:a", "224k", "-c:v:1", "copy", "-disposition:v:1", "attached_pic",
    "-t", "39.533333", "-movflags", "+faststart", output
], check=True)
