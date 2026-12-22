"""Render the Lalbagh opening and closing card around the narrated walkthrough."""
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
    logo = (media.parent / 'logo_full.svg').read_text().replace('-55 -18 228 100', '-165 -18 430 100')
    scene = (Path(__file__).with_name('lalbagh.html')).read_text()
    scene = scene.replace('<!--logo-->', logo).replace('lalbagh-gates.jpg', (media / 'lalbagh-gates.jpg').as_uri())
    (work / 'scene.html').write_text(scene, encoding='utf-8')
    page.goto((work / 'scene.html').as_uri())
    page.evaluate('document.images[0].decode()')
    # Replace the 136-frame opening in the 43-second master.
    for shot, count in [('intro', 196)]:
        for frame in range(count):
            page.evaluate('draw', [shot, frame])
            page.screenshot(path=str(work / f'{shot}-{frame:04}.jpg'), quality=98)
            if shot == 'intro' and frame == 165:
                page.screenshot(path=str(work / 'cover.png'))
        encode('-framerate', '30', '-i', work / f'{shot}-%04d.jpg', '-vf',
               'scale=out_color_matrix=bt709:out_range=tv,format=yuv420p,setsar=1',
               '-c:v', 'libx264', '-preset', 'fast', '-crf', '19', '-g', '60',
               '-color_range', 'tv', '-chroma_sample_location', 'left', '-colorspace', 'bt709', '-color_trc', 'iec61966-2-1', '-color_primaries', 'bt709',
               work / f'{shot}.mp4')
    browser.close()
    encode('-ss', '4.533334', '-i', master, '-map', '0:v:0', '-c', 'copy', work / 'body.mp4')
    (work / 'list.txt').write_text('file intro.mp4\nfile body.mp4\n')
    encode('-f', 'concat', '-i', work / 'list.txt', '-i', master, '-i', work / 'cover.png',
           '-i', Path(__file__).parent / 'voice/lalbagh.flac',
           '-filter_complex',
           '[1:a]adelay=2000:all=1[bed];'
           '[3:a]adelay=320:all=1,pan=stereo|c0=c0|c1=c0[voice];'
           '[bed][voice]amix=inputs=2:duration=first:normalize=0,atrim=end=45.333[a]',
           '-map', '0:v', '-map', '[a]', '-map', '2:v', '-c:v', 'copy', '-c:a', 'aac', '-b:a', '224k',
           '-disposition:v:1', 'attached_pic', '-movflags', '+faststart', work / 'film.mp4')
    output.write_bytes((work / 'film.mp4').read_bytes())
    poster.write_bytes((work / 'cover.png').read_bytes())
