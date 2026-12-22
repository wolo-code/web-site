"""Replace the 136-frame logo intro in the narrated master, keeping its audio and walkthrough."""
import os
import subprocess
import sys
from pathlib import Path
from tempfile import TemporaryDirectory

from playwright.sync_api import sync_playwright

media = Path(__file__).resolve().parents[2] / 'Root/Resource/About'
master = Path(sys.argv[1]).resolve()
output = media / 'wolo-core.mp4'
poster = media / 'wolo-core-poster.png'
if master == output:
    raise ValueError('Use a separate copy of the narrated master')


def encode(*args):
    subprocess.run([os.getenv('FFMPEG_PATH', 'ffmpeg'), '-y', '-loglevel', 'error', *args], check=True)


with TemporaryDirectory() as tmp, sync_playwright() as pw:
    work = Path(tmp)
    browser = pw.chromium.launch()
    page = browser.new_page(viewport={'width': 1080, 'height': 1920})
    # Match the airport shot's brand placement and keep all four gates visible.
    logo = (media.parent / 'logo_full.svg').read_text().replace('-55 -18 228 100', '-165 -18 430 100')
    (work / 'scene.html').write_text(f'''<!doctype html><meta charset="utf-8">
<style>
body {{margin:0;background:#f6fafc;color:#16303b;text-align:center;font:700 88px/1.15 system-ui}}
svg {{display:block;width:344px;height:80px;margin:72px auto 95px}}
strong {{color:#097a8d}}
figure {{position:relative;margin:94px 0 96px}}
img {{display:block;width:100%}}
i {{position:absolute;width:98px;height:98px;border:6px solid white;border-radius:50%;
    box-shadow:0 0 0 5px #097a8d,0 4px 20px #16303baa;transform:translate(-50%,-50%)}}
</style>
{logo}
“Meet me at<br><strong>Lalbagh.”</strong>
<figure><img src="{(media / 'lalbagh-gates.jpg').as_uri()}">
<i style="left:21%;top:44%"></i><i style="left:51%;top:17%"></i>
<i style="left:79%;top:44%"></i><i style="left:51%;top:82%"></i></figure>
<div>But where<br><strong>exactly?</strong></div>
''', encoding='utf-8')
    page.goto((work / 'scene.html').as_uri())
    page.evaluate('document.images[0].decode()')
    # Hold the invitation, then highlight the gates and reveal the question.
    for frame in range(54):
        page.evaluate('''n => {
            const ramp = x => Math.min(1, Math.max(0, x / 10));
            document.querySelectorAll('i').forEach((ring, j) => {
                ring.style.opacity = ramp(n - 14 - j * 7);
            });
            document.querySelector('div').style.opacity = ramp(n - 43);
        }''', frame)
        page.screenshot(path=str(work / f'{frame:04}.png'))
    browser.close()
    cover = work / '0053.png'
    encode('-framerate', '30', '-i', work / '%04d.png', '-vf',
           'tpad=stop_mode=clone:stop=82,scale=out_color_matrix=bt709,format=yuv420p,setsar=1',
           '-c:v', 'libx264', '-preset', 'fast', '-crf', '17', '-g', '60',
           '-colorspace', 'bt709', '-color_trc', 'iec61966-2-1', '-color_primaries', 'bt709',
           work / 'intro.mp4')
    # Frame 136 is a forced keyframe in narrate.py. Copy from there without re-encoding.
    encode('-ss', '4.533334', '-i', master, '-map', '0:v:0', '-c', 'copy', work / 'body.mp4')
    (work / 'list.txt').write_text('file intro.mp4\nfile body.mp4\n')
    encode('-f', 'concat', '-i', work / 'list.txt', '-i', master, '-i', cover,
           '-map', '0:v:0', '-map', '1:a:0', '-map', '2:v:0', '-c', 'copy',
           '-disposition:v:1', 'attached_pic', '-movflags', '+faststart', work / 'film.mp4')
    output.write_bytes((work / 'film.mp4').read_bytes())
    poster.write_bytes(cover.read_bytes())
