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
    subprocess.run(['swift', here / 'Garden.swift', work], check=True)
    subprocess.run([ffmpeg, '-v', 'error', '-i', work / 'garden-165.jpg',
                    work / 'cover.png'], check=True)
    # Extend the last garden frame across the start of the call at frame 742.
    # Both dissolves preserve the master audio timeline after the 96-frame lead.
    filters = (
        '[0:v:0]trim=end_frame=108,fps=30,settb=AVTB,format=yuv444p[logo];'
        '[3:v]format=yuva420p,fade=out:179:14:alpha=1[wide];'
        '[1:v:0][wide]overlay=eof_action=pass,split[garden][call];'
        '[garden]trim=end_frame=742,tpad=stop_mode=clone:stop=7,fps=30,settb=AVTB,format=yuv444p[left];'
        '[call]trim=start_frame=742,setpts=PTS-STARTPTS,tpad=start_mode=clone:start=7,'
        'fps=30,settb=AVTB,format=yuv444p[right];'
        '[left][right]xfade=transition=fadewhite:duration=0.466667:offset=24.5,fps=30,settb=AVTB[body];'
        '[logo][body]xfade=duration=0.4:offset=3.2,format=yuv420p,'
        'tpad=stop_mode=clone:stop=80[base];'
        '[2:v]format=yuva420p,fade=in:0:12:alpha=1,setpts=PTS+49.7/TB[card];'
        '[base][card]overlay=0:1380[composite];'
        # Warm the highlights and keep the fine grain fixed between frames.
        "[composite]curves=r='0/0 .75/.75 1/1':g='0/0 .75/.75 1/.973':"
        "b='0/0 .70/.70 1/.922':enable='gte(t,9.5)',format=yuv420p,"
        "noise=c0s=3:c0f=u:enable='gte(t,9.5)'[video];"
        '[0:a]atrim=end=3.2,afade=out:st=2.7:d=0.5[lead];'
        # Let the viewer read the invitation before the narrator enters at "One address".
        '[4:a]atrim=end=2.08,afade=in:d=0.12,volume=0.45[piano];'
        '[1:a]atrim=start=1.82,asetpts=PTS-STARTPTS[narration];'
        '[piano][narration]acrossfade=d=0.26[main];'
        '[lead][main]concat=n=2:v=0:a=1,apad=whole_dur=54.2[audio]'
    )
    subprocess.run([
        ffmpeg, '-v', 'error', '-i', work / 'logo.mp4', '-i', work / 'master.mp4',
        '-framerate', '30', '-i', work / '%03d.png',
        '-framerate', '30', '-i', work / 'garden-%03d.jpg',
        '-i', here / 'prelude.flac', '-i', work / 'cover.png', '-filter_complex', filters,
        '-map', '[video]', '-map', '[audio]', '-map', '5:v:0',
        '-c:v:0', 'libx264', '-preset', 'fast', '-crf', '19', '-g', '60',
        '-colorspace:v:0', 'bt709', '-color_primaries:v:0', 'bt709', '-color_trc:v:0', 'bt709',
        '-c:a', 'aac', '-b:a', '224k', '-c:v:1', 'copy', '-disposition:v:1', 'attached_pic',
        '-movflags', '+faststart', work / 'finished.mp4'
    ], check=True)
    (here.parents[1] / film).with_name('wolo-core-poster.png').write_bytes((work / 'cover.png').read_bytes())
    (here.parents[1] / film).write_bytes((work / 'finished.mp4').read_bytes())
