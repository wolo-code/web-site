"""Apply the shared audio and motion pass to the original portrait release."""
from pathlib import Path
from subprocess import run, Popen, PIPE
from tempfile import TemporaryDirectory
import os, sys
from app_heading import heading
from PIL import Image, ImageFilter

here = Path(__file__).resolve().parent
film = Path('Root/Resource/About/wolo-core.mp4')
out = here.parents[1] / film
ff = [os.getenv('FFMPEG','ffmpeg'), '-loglevel','error','-y']

scenes = Path(sys.argv[1])
with TemporaryDirectory(dir=out.parent) as tmp:
    work = Path(tmp)
    master = work/'source.mp4'
    with master.open('wb') as dst:
        run(['git','show',f'74cf8fd:{film}'],cwd=here,stdout=dst,check=True)
    # The caption is the only raster adjustment. Rebuild both chat bubbles
    # from their SVG source so the slash and inactive words never move.
    reader = Popen(ff+['-ss',str(122/30),'-i',master,'-map','0:v:0','-frames:v',
                      '97','-pix_fmt','rgb24','-f','rawvideo','-'],stdout=PIPE)
    for n in range(122,219):
        frame = Image.frombytes('RGB',(1080,1920),reader.stdout.read(1080*1920*3))
        box = (155,535,925,629)
        area = frame.crop(box)
        mask = area.convert('L').point(lambda x: max(0,x-105))
        area.paste('#e2ffff',(0,0,*area.size),mask.filter(ImageFilter.GaussianBlur(6)))
        frame.paste(area,box)
        if n==165:
            frame.save(work/'cover.png')
        frame.crop((154,534,926,630)).save(work/f'label{n-122:03}.png')
    if reader.wait():
        raise RuntimeError('Portrait frame extraction failed')
    # Restore the clean paper under the two airport headings. During the
    # dissolve, sample its strength from the untouched edge of the title band.
    reader = Popen(ff+['-ss',str(277/30),'-i',master,'-map','0:v:0','-frames:v',
                      '105','-pix_fmt','rgb24','-f','rawvideo','-'],stdout=PIPE)
    for n in range(277,382):
        frame = Image.frombytes('RGB',(1080,1920),reader.stdout.read(1080*1920*3))
        top = frame.crop((0,232,1080,420))
        if n == 277:
            garden = top
        if n < 369:
            paper = Image.new('RGB',top.size,(239,240,229))
            def edge(pic):
                return pic.crop((0,0,120,188)).resize((1,1)).getpixel((0,0))[0]
            weight = max(0,min(1,(edge(top)-edge(garden))/(239-edge(garden))))
            top = Image.blend(garden,paper,weight)
        top.save(work/f'top-{n}.png')
        if n == 294:
            frame.crop((0,1340,1080,1640)).save(work/'blank.png')
    if reader.wait():
        raise RuntimeError('Airport frame extraction failed')
    paper_frame = run(ff+['-ss','33','-i',master,'-frames:v','1','-pix_fmt','rgb24','-f','rawvideo','-'],stdout=PIPE,check=True)
    heading(Image.frombytes('RGB',(1080,1920),paper_frame.stdout),work/'app.png')
    filters = (here/'brand-mix.txt').read_text().strip() + (
        ';[3:v]setpts=PTS+122/30/TB[label];[4:v]curves=r=0/0 1/.976:g=0/0 1/.965:b=0/0 1/.914,setpts=PTS+848/30/TB[reply];'
        '[0:v:0][label]overlay=154:534:eof_action=pass[g];'
        '[g][reply]overlay=0:810:eof_action=pass[r];'
        '[6:v]curves=r=0/0 1/.976:g=0/0 1/.965:b=0/0 1/.914,setpts=PTS+539/30/TB[head];[7:v]curves=r=0/0 1/.976:g=0/0 1/.965:b=0/0 1/.914,setpts=PTS+1216/30/TB[nav];'
        '[r][head]overlay=0:182:eof_action=pass[p];'
        '[p][nav]overlay=eof_action=pass[base];'
        '[11:v]setpts=PTS+277/30/TB[top];[base][top]overlay=0:232:eof_action=pass[t];'
        "[t][12:v]overlay=0:1340:enable='between(n,295,381)'[scene];"
        "[16:v]loop=loop=140:size=1:start=0, setpts=N/25/TB,fps=30,format=rgba,split[bg][txt];"
        "[bg]crop=520:12:0:0,scale=520:92[blank];[txt]fade=in:n=8:alpha=1,fade=out:s=126:n=8:alpha=1[fade];"
        "[blank][fade]overlay,setpts=PTS+952/30/TB[title];[scene][title]overlay=280:118:enable='between(n,952,1085)'[v]")
    run(ff+['-i',master,'-i',here/'narrator.flac','-i',here/'voice/dialogue.flac',
            '-framerate','30','-i',work/'label%03d.png','-framerate','30','-start_number','848','-i',scenes/'call-%d.png',
            '-i',work/'cover.png',
            '-framerate','30','-start_number','539','-i',scenes/'radius-%d.png',
            '-framerate','30','-start_number','427','-i',scenes/'nav-%04d.png',
            '-i',here/'prelude.flac','-i',here/'logo-air.wav','-i',here/'voice/keyboard.flac',
            '-framerate','30','-start_number','277','-i',work/'top-%d.png','-i',work/'blank.png',
            '-i',here/'voice/number.flac','-i',here/'voice/instruction.flac','-i',here/'voice/lalbagh.flac',
            '-i',work/'app.png','-filter_complex',filters,'-map','[v]','-map','[mix]','-map','5:v',
            '-c:v:0','libx264','-preset','veryfast','-crf','16','-g','60','-pix_fmt:v:0','yuv420p',
            '-c:a','aac','-b:a','224k','-c:v:1','copy','-disposition:v:1','attached_pic',
            '-movflags','+faststart',work/'finished.mp4'],check=True)
    (work/'finished.mp4').replace(out)
    out.with_name('wolo-core-poster.png').write_bytes((work/'cover.png').read_bytes())
