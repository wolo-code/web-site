"""Apply the shared audio and motion pass to the original portrait release."""
from pathlib import Path
from subprocess import run, Popen, PIPE
from tempfile import TemporaryDirectory
import os, sys
from math import sin, pi
from PIL import Image, ImageFilter

here = Path(__file__).resolve().parent
film = Path('Root/Resource/About/wolo-core.mp4')
out = here.parents[1] / film
ff = [os.getenv('FFMPEG','ffmpeg'), '-loglevel','error','-y']

def accent_frame(frame,n):
    if n < 220:
        # Limit the halo to the garden caption's light letterforms.
        box = (155,535,925,629)
        area = frame.crop(box)
        mask = area.convert('L').point(lambda x: max(0,x-105))
        area.paste('#e2ffff',(0,0,*area.size),mask.filter(ImageFilter.GaussianBlur(6)))
        frame.paste(area,box)
        return
    # Follow the moving ink, keeping the first word aligned with the city.
    # Follow the upward slide as the reply leaves the screen.
    lift = {939:2,940:5,941:10,942:17,943:25,944:36}.get(n,0)
    row = frame.crop((350,1230-lift,925,1322-lift))
    # The reply settles over its first two frames. Keep the same boundaries
    # through the fade, when the letter shapes no longer have full contrast.
    groups = [(51,215),(238,350),(370,503),(520,541)]
    if n==904:
        groups = [(41,212),(235,352),(374,512),(530,552)]
    elif n==905:
        groups = [(48,215),(237,350),(371,506),(523,544)]
    for i,(start,end) in enumerate([(904,921),(921,936),(936,945)]):
        if not start <= n < end:
            continue
        lo,hi = groups[i]
        scale = 1 + .19*sin(pi*(n-start)/(end-start))**2
        word = row.crop((lo-2,0,hi+3,92))
        width = round(word.width*scale)
        height = round(word.height*scale)
        extra = width-word.width
        # Share the extra width among the following spaces and the right margin.
        # Sample the fading bubble above the lettering, including the
        # changing backdrop near the end of the call.
        canvas = row.crop((0,0,575,8)).resize((575,120))
        for j,(left,right) in enumerate(groups):
            glyph = row.crop((left-2,0,right+3,92))
            shift = 0
            if j==i:
                glyph = glyph.resize((width,height),Image.Resampling.BICUBIC)
                shift = -min(extra//2,10) if i else 0
            elif j>i:
                shift = max(0,extra-(0 if i==0 else min(extra//2,10))-8*(j-i))
            paper = row.getpixel((left,4))[0]
            alpha = glyph.getchannel('R').point(lambda v: min(255,max(0,(paper-v-4)*24)))
            canvas.paste(glyph,(left-2+shift,(120-glyph.height)//2),alpha)
        frame.paste(canvas,(350,1216-lift))

scenes = Path(sys.argv[1])
with TemporaryDirectory(dir=out.parent) as tmp:
    work = Path(tmp)
    master = work/'source.mp4'
    with master.open('wb') as dst:
        run(['git','show',f'74cf8fd:{film}'],cwd=here,stdout=dst,check=True)
    for first,last,name in [(122,218,'label'),(904,947,'reply')]:
        reader = Popen(ff+['-ss',str(first/30),'-i',master,'-map','0:v:0','-frames:v',
                          str(last-first+1),'-pix_fmt','rgb24','-f','rawvideo','-'],stdout=PIPE)
        for n in range(first,last+1):
            frame = Image.frombytes('RGB',(1080,1920),reader.stdout.read(1080*1920*3))
            accent_frame(frame,n)
            if n==165:
                frame.save(work/'cover.png')
            crop = (154,534,926,630) if first==122 else (300,1174,900,1342)
            frame.crop(crop).save(work/f'{name}{n-first:03}.png')
        if reader.wait():
            raise RuntimeError('Portrait frame extraction failed')
    filters = (here/'brand-mix.txt').read_text().strip() + (
        ';[3:v]setpts=PTS+122/30/TB[label];[4:v]setpts=PTS+904/30/TB[reply];'
        '[0:v:0][label]overlay=154:534:eof_action=pass[g];'
        '[g][reply]overlay=300:1174:eof_action=pass[r];'
        '[6:v]curves=r=0/0 1/.976:g=0/0 1/.965:b=0/0 1/.914,setpts=PTS+539/30/TB[head];[7:v]curves=r=0/0 1/.976:g=0/0 1/.965:b=0/0 1/.914,setpts=PTS+1216/30/TB[nav];'
        '[r][head]overlay=0:182:eof_action=pass[p];'
        '[p][nav]overlay=eof_action=pass[v]')
    run(ff+['-i',master,'-i',here/'narrator.flac','-i',here/'voice/code.flac',
            '-framerate','30','-i',work/'label%03d.png','-framerate','30','-i',work/'reply%03d.png',
            '-i',work/'cover.png',
            '-framerate','30','-start_number','539','-i',scenes/'radius-%d.png',
            '-framerate','30','-start_number','427','-i',scenes/'nav-%04d.png',
            '-i',here/'prelude.flac','-i',here/'logo-air.wav',
            '-filter_complex',filters,'-map','[v]','-map','[mix]','-map','5:v',
            '-c:v:0','libx264','-preset','veryfast','-crf','16','-g','60','-pix_fmt:v:0','yuv420p',
            '-c:a','aac','-b:a','224k','-c:v:1','copy','-disposition:v:1','attached_pic',
            '-movflags','+faststart',work/'finished.mp4'],check=True)
    (work/'finished.mp4').replace(out)
    out.with_name('wolo-core-poster.png').write_bytes((work/'cover.png').read_bytes())
