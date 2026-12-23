"""Finish the 48.33s Lalbagh master with the original reveal and store card."""
import os
from pathlib import Path
import subprocess
import tempfile

here = Path(__file__).resolve().parent
film = Path('Root/Resource/About/wolo-core.mp4')
ffmpeg = os.getenv('FFMPEG_PATH', 'ffmpeg')

def extract(revision, destination):
    with destination.open('wb') as stream:
        subprocess.run(['git', 'show', f'{revision}:{film}'], cwd=here, stdout=stream, check=True)

with tempfile.TemporaryDirectory() as directory:
    work = Path(directory)
    extract('97f1832', work / 'logo.mp4')
    extract('5f5e2f2', work / 'master.mp4')
    subprocess.run(['swift', here / 'EndCard.swift', work], check=True)
    # Extend the last garden frame across the start of the call at frame 742.
    # Both dissolves preserve the master audio timeline after the 96-frame lead.
    filters = (
        '[0:v:0]trim=end_frame=108,fps=30,settb=AVTB,format=yuv444p[logo];'
        '[1:v:0]split[garden][call];'
        '[garden]trim=end_frame=742,tpad=stop_mode=clone:stop=7,fps=30,settb=AVTB,format=yuv444p[left];'
        '[call]trim=start_frame=742,setpts=PTS-STARTPTS,tpad=start_mode=clone:start=7,'
        'fps=30,settb=AVTB,format=yuv444p[right];'
        '[left][right]xfade=transition=fadewhite:duration=0.466667:offset=24.5,fps=30,settb=AVTB[body];'
        '[logo][body]xfade=duration=0.4:offset=3.2,format=yuv420p,'
        'tpad=stop_mode=clone:stop=80[base];'
        '[2:v]format=yuva420p,fade=in:0:12:alpha=1,setpts=PTS+49.7/TB[card];'
        '[base][card]overlay=0:1380[video];'
        '[0:a]atrim=end=3.2,afade=out:st=2.7:d=0.5[lead];'
        '[1:a]afade=in:d=0.12[main];'
        '[lead][main]concat=n=2:v=0:a=1,apad=whole_dur=54.2[audio]'
    )
    subprocess.run([
        ffmpeg, '-v', 'error', '-i', work / 'logo.mp4', '-i', work / 'master.mp4',
        '-framerate', '30', '-i', work / '%03d.png', '-filter_complex', filters,
        '-map', '[video]', '-map', '[audio]', '-map', '1:v:1',
        '-c:v:0', 'libx264', '-preset', 'fast', '-crf', '17', '-g', '60',
        '-colorspace:v:0', 'bt709', '-color_primaries:v:0', 'bt709', '-color_trc:v:0', 'bt709',
        '-c:a', 'aac', '-b:a', '224k', '-c:v:1', 'copy', '-disposition:v:1', 'attached_pic',
        '-movflags', '+faststart', work / 'finished.mp4'
    ], check=True)
    (here.parents[1] / film).write_bytes((work / 'finished.mp4').read_bytes())
