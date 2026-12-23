"""Apply the shared audio and glow pass to the original portrait release."""
from pathlib import Path
from subprocess import run, Popen, PIPE
from tempfile import TemporaryDirectory
import os
from PIL import Image, ImageFilter, ImageChops

here = Path(__file__).resolve().parent
film = Path('Root/Resource/About/wolo-core.mp4')
out = here.parents[1] / film
ff = [os.getenv('FFMPEG','ffmpeg'), '-loglevel','error','-y']

def glow(frame,n):
    if n < 220:
        # Limit the halo to the garden caption's light letterforms.
        box = (155,535,925,629)
        area = frame.crop(box)
        mask = area.convert('L').point(lambda x: max(0,x-105))
        area.paste('#e2ffff',(0,0,*area.size),mask.filter(ImageFilter.GaussianBlur(6)))
        frame.paste(area,box)
        return
    # Track each word by its ink bounds as the reply bubble settles.
    for start,end,lo,hi in [(904,921,340,572),(921,937,576,700),(937,948,704,870)]:
        if not start <= n < end:
            continue
        # The whole bubble arrives slightly oversize.
        if n < 907:
            lo = 360 if start==904 else lo
        box = (lo,1230,hi,1320)
        area = frame.crop(box)
        letters = area.convert('L').point(lambda x: 255 if x < 115 else 0)
        bounds = letters.getbbox()
        if not bounds:
            continue
        x0,_,x1,_ = bounds
        outer = (lo+x0-29,1215,lo+x1+29,1340)
        region = frame.crop(outer)
        mask = Image.new('L',region.size)
        mask.paste(letters, (lo-outer[0],15))
        strength = min(1,(n-start+1)/3,(end-n)/3)
        halo = mask.filter(ImageFilter.MaxFilter(15)).filter(ImageFilter.GaussianBlur(9))
        ink = region.convert('L').point(lambda v: max(0,min(255,(v-80)*2)))
        alpha = ImageChops.multiply(halo,ink).point(lambda v: round(v*.84*strength))
        region.paste('#36e2d1',(0,0,*region.size),alpha)
        frame.paste(region,outer)

with TemporaryDirectory() as tmp:
    work = Path(tmp)
    master = work/'source.mp4'
    with master.open('wb') as dst:
        run(['git','show',f'74cf8fd:{film}'],cwd=here,stdout=dst,check=True)
    for first,last,name in [(122,218,'label'),(904,947,'reply')]:
        reader = Popen(ff+['-ss',str(first/30),'-i',master,'-map','0:v:0','-frames:v',
                          str(last-first+1),'-pix_fmt','rgb24','-f','rawvideo','-'],stdout=PIPE)
        for n in range(first,last+1):
            frame = Image.frombytes('RGB',(1080,1920),reader.stdout.read(1080*1920*3))
            glow(frame,n)
            if n==165:
                frame.save(work/'cover.png')
            crop = (154,534,926,630) if first==122 else (300,1214,900,1342)
            frame.crop(crop).save(work/f'{name}{n-first:03}.png')
        if reader.wait():
            raise RuntimeError('Portrait frame extraction failed')
    filters = (here/'brand-mix.txt').read_text().strip() + (
        ';[3:v]setpts=PTS+122/30/TB[label];[4:v]setpts=PTS+904/30/TB[reply];'
        '[0:v:0][label]overlay=154:534:eof_action=pass[g];'
        '[g][reply]overlay=300:1214:eof_action=pass[v]')
    run(ff+['-i',master,'-i',here/'narrator.flac','-i',here/'voice/code.flac',
            '-framerate','30','-i',work/'label%03d.png','-framerate','30','-i',work/'reply%03d.png',
            '-i',work/'cover.png','-filter_complex',filters,'-map','[v]','-map','[mix]','-map','5:v',
            '-c:v:0','libx264','-preset','veryfast','-crf','16','-g','60','-pix_fmt:v:0','yuv420p',
            '-c:a','aac','-b:a','224k','-c:v:1','copy','-disposition:v:1','attached_pic',
            '-movflags','+faststart',work/'finished.mp4'],check=True)
    out.write_bytes((work/'finished.mp4').read_bytes())
    out.with_name('wolo-core-poster.png').write_bytes((work/'cover.png').read_bytes())
