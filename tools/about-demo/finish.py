"""Finish the 35-second About master with the portrait logo and music lead-in."""
import os
from pathlib import Path
import subprocess
import sys

master, intro, music, output = map(Path, sys.argv[1:])
if master.resolve() == output.resolve():
    raise ValueError("Use a separate output file")

# The 109-frame logo rounds to 136 frames at 30 fps. Sample the end card
# before the example animates in, retaining the background circle.
subprocess.run([
    os.getenv("FFMPEG_PATH", "ffmpeg"), "-y", "-loglevel", "error",
    "-i", intro, "-i", master, "-ss", "32.6", "-i", master, "-i", music,
    "-filter_complex",
    "[0:v]fps=30,scale=1080:1920:flags=lanczos:out_color_matrix=bt709,setsar=1[logo];"
    "[2:v:0]trim=end_frame=1,crop=1080:330:0:550,setpts=PTS-STARTPTS[clean];"
    "[1:v:0]fps=30[base];[base][clean]overlay=0:550:enable='gte(t,32.65)'[body];"
    "[logo][body]concat=n=2:v=1:a=0[film];"
    "[3:a]atrim=duration=15.533333,volume=-1dB[lead];"
    "[1:a]asetpts=PTS-STARTPTS[mix];"
    "[lead][mix]acrossfade=d=1,apad[audio]",
    "-map", "[film]", "-map", "[audio]", "-map", "1:v:1",
    "-t", "39.533333", "-c:v:0", "libx264", "-preset", "fast", "-crf", "16",
    "-pix_fmt:v:0", "yuv420p", "-colorspace:v:0", "bt709",
    "-color_trc:v:0", "bt709", "-color_primaries:v:0", "bt709",
    "-c:a", "aac", "-b:a", "224k", "-c:v:1", "copy",
    "-disposition:v:1", "attached_pic", "-movflags", "+faststart", output
], check=True)
