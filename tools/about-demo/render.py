"""Render the About edition from Wolo Shorts 1f171aa and its original 25s mix.

python3 render.py /path/to/shorts
Requires Python Playwright with Chromium and ffmpeg on PATH (or FFMPEG_PATH).
"""
import os
import subprocess
import sys
from pathlib import Path
from tempfile import TemporaryDirectory

from playwright.sync_api import sync_playwright

here = Path(__file__).resolve().parent
shorts = Path(sys.argv[1]).resolve()
media = here.parents[1] / 'Root/Resource/About'
garden = (media / 'lalbagh-garden.jpg').as_uri()
ffmpeg = os.environ.get('FFMPEG_PATH', 'ffmpeg')
poster = media / 'wolo-core-poster.png'

with TemporaryDirectory() as work, sync_playwright() as pw:
    browser = pw.chromium.launch()
    page = browser.new_page(viewport={'width': 1080, 'height': 1920})
    page.goto((shorts / 'src/index.html').as_uri())
    page.evaluate('window.ready')
    page.add_script_tag(path=str(here / 'opening.js'))
    page.evaluate('''async ([url, airport]) => {
        for (const src of [url, airport]) {
            const img = new Image();
            img.src = src;
            await img.decode();
        }
        // Keep the full reference visible during the caller's spoken shorthand.
        const reply = replyBubble;
        replyBubble = t => reply(t).replace(codeWords(305,145,62,true),
            codeCity(48,105,53) + codeWords(305,181,62));
        window.draw = frame => {
            if (frame < 456) opening(frame < 0 ? 7.5 : frame/30, url, airport, frame < 0);
            else render((frame-414)/30);
        };
    }''', [garden, (here / 'airport.jpg').as_uri()])
    page.evaluate('draw(-1)')
    if len(sys.argv) == 3:
        frames = Path(sys.argv[2])
        frames.mkdir(parents=True, exist_ok=True)
        for frame in range(456):
            page.evaluate('draw', frame)
            page.screenshot(path=str(frames / f'{frame:04}.png'))
        # Replace the navigation shot without moving the arrival or soundtrack.
        page.add_script_tag(path=str(here / 'navigation.js'))
        for frame in range(405, 540):
            page.evaluate('render', frame / 30)
            page.screenshot(path=str(frames / f'nav-{frame:04}.png'))
        browser.close()
        sys.exit(0)
    page.screenshot(path=str(poster))
    # Render just the new opening and revised conversation. The remaining frames
    # are unchanged in the source reel, including the globe and arrival sequence.
    for frame in range(576):
        page.evaluate('draw', frame)
        page.screenshot(path=f'{work}/{frame:04}.png')
    browser.close()
    subprocess.run([
        ffmpeg, '-loglevel', 'error', '-y', '-framerate', '30', '-i', f'{work}/%04d.png',
        '-itsoffset', '13.8', '-i', str(shorts / 'out/wolo-core.mp4'), '-i', str(poster),
        '-filter_complex',
        '[0:v]scale=out_color_matrix=bt709,format=yuv420p,setsar=1[intro];'
        '[1:v:0]trim=start_frame=162,setpts=PTS-STARTPTS[rest];'
        '[intro][rest]concat=n=2:v=1:a=0[out]',
        '-map', '[out]', '-map', '1:a:0', '-map', '2:v:0', '-c:a', 'copy',
        '-c:v:0', 'libx264', '-crf', '17', '-preset', 'fast', '-pix_fmt:v:0', 'yuv420p',
        '-colorspace:v:0', 'bt709', '-color_trc:v:0', 'bt709', '-color_primaries:v:0', 'bt709',
        '-c:v:1', 'copy', '-disposition:v:1', 'attached_pic', '-movflags', '+faststart',
        str(media / 'wolo-core.mp4')
    ], check=True)
