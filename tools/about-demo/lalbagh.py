"""Replace the Lalbagh opening and navigation zoom in the 037277b master."""
import os
from navigation import render_navigation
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
    # Use the actual first airport frame so the moving crop settles without a cut.
    encode('-ss', '4.534', '-i', master, '-frames:v', '1', work / 'airport.png')
    (work / 'scene.html').write_text(scene, encoding='utf-8')
    page.goto((work / 'scene.html').as_uri())
    page.evaluate('document.images[0].decode()')
    # Replace the 136-frame opening in the 43-second master.
    for frame in range(286):
        page.evaluate('draw', ['intro', frame])
        page.screenshot(path=str(work / f'intro-{frame:04}.jpg'), quality=98)
        if frame == 165:
            page.screenshot(path=str(work / 'cover.png'))
    encode('-framerate', '30', '-i', work / 'intro-%04d.jpg', '-vf',
           'scale=out_color_matrix=bt709:out_range=tv,format=yuv420p,setsar=1',
           '-c:v', 'libx264', '-preset', 'fast', '-crf', '19', '-g', '60',
           '-color_range', 'tv', '-chroma_sample_location', 'left', '-colorspace', 'bt709', '-color_trc', 'iec61966-2-1', '-color_primaries', 'bt709',
           work / 'intro.mp4')
    shorts = Path(sys.argv[2]).resolve()
    page.goto((shorts / 'src/index.html').as_uri())
    page.evaluate('window.ready')
    page.add_script_tag(path=str(Path(__file__).with_name('opening.js').resolve()))
    # Keyframes 951 and 1121 surround the globe zoom in the 037277b master.
    render_navigation(page, shorts, work, range(401, 571))
    browser.close()
    encode('-ss', '4.533334', '-i', master, '-map', '0:v:0', '-frames:v', '815', '-c', 'copy', work / 'body.mp4')
    encode('-framerate', '30', '-start_number', '401', '-i', work / 'nav-%04d.png',
           '-vf', 'scale=out_color_matrix=bt709,format=yuv420p,setsar=1',
           '-c:v', 'libx264', '-crf', '17', '-g', '60', '-colorspace', 'bt709', work / 'zoom.mp4')
    encode('-ss', '37.366667', '-i', master, '-map', '0:v:0', '-c', 'copy', work / 'arrival.mp4')
    (work / 'list.txt').write_text('file intro.mp4\nfile body.mp4\nfile zoom.mp4\nfile arrival.mp4\n')
    encode('-f', 'concat', '-i', work / 'list.txt', '-i', master, '-i', work / 'cover.png',
           '-i', Path(__file__).parent / 'voice/lalbagh.flac',
           '-i', Path(__file__).parent / 'voice/airport-bridge.flac',
           '-filter_complex',
           "[1:a]volume='0.35+0.65*clip((t-1.2)/2,0,1)':eval=frame,adelay=5000:all=1[bed];"
           '[3:a]adelay=530:all=1,pan=stereo|c0=c0|c1=c0[voice];'
           '[4:a]adelay=5980:all=1,pan=stereo|c0=c0|c1=c0[bridge];'
           '[bed][voice][bridge]amix=inputs=3:duration=first:normalize=0,atrim=end=48.333[a]',
           '-map', '0:v', '-map', '[a]', '-map', '2:v', '-c:v', 'copy', '-c:a', 'aac', '-b:a', '224k',
           '-disposition:v:1', 'attached_pic', '-movflags', '+faststart', work / 'film.mp4')
    output.write_bytes((work / 'film.mp4').read_bytes())
    poster.write_bytes((work / 'cover.png').read_bytes())
