"""Render the standalone 16:9 About edition with Pillow and FFmpeg."""
from pathlib import Path
from subprocess import Popen, PIPE, check_output
from PIL import Image, ImageDraw, ImageFont, ImageChops, ImageFilter
from math import cos, pi
import os, sys

assets = Path(__file__).resolve().parents[2] / 'Root/Resource/About'
source = assets / 'wolo-core.mp4'
out = Path(sys.argv[1])
ff = [os.getenv('FFMPEG', 'ffmpeg'), '-loglevel', 'error']
size = (1920,1080)
garden = Image.open(assets / 'lalbagh-gates.jpg').convert('RGB')
paper = (240, 242, 230)
base = Image.new('RGB', size, paper)
fonts = {s: ImageFont.truetype('/System/Library/Fonts/Supplemental/Arial Bold.ttf',s)
         for s in (38,52,78,90)}
still = check_output(ff+['-ss','16','-i',str(source),'-frames:v','1','-f','rawvideo','-pix_fmt','rgb24','-'])
logo = Image.frombytes('RGB',(1080,1920),still).crop((362,68,718,155))
mask = logo.getchannel('R').point(lambda v: max(0,min(255,(237-v)*2)))
plate = Image.new('L',(412,142))
ImageDraw.Draw(plate).rounded_rectangle((6,6,405,135),radius=34,fill=115)
plate = plate.filter(ImageFilter.GaussianBlur(2))

def brand(canvas, lift=14):
    canvas.paste('white',(70,880-lift,482,1022-lift),plate)
    canvas.paste('#086e7c',(98,907-lift,454,994-lift),mask)

brand(base)

# The smoke comes from the camera master, before the portrait release's
# compression passes. Resolve the lettering from 2x vector masks.
mark = Image.open(Path(sys.argv[2])/'reveal.png').convert('RGBA')
alpha = mark.getchannel('A')
ink_mask = ImageChops.multiply(alpha,mark.getchannel('R').point(lambda v: 255 if v<180 else 0))
gradient = Image.new('RGB',(1,2160))
gradient.putdata([(round(95-74*min(1,y/1350)),round(176-49*min(1,y/1350)),
                   round(202-54*min(1,y/1350))) for y in range(2160)])
lockup = Image.new('RGB',mark.size,paper)
lockup.paste('#96aeb0',(0,0,*mark.size),alpha)
lockup.paste(gradient.resize(mark.size),(0,0,*mark.size),ink_mask)
lockup = lockup.resize(size,Image.Resampling.LANCZOS)
# Only the top 800 rows contain clean smoke. Keep the camera's baked
# lettering outside the crop, and move the plume above the vector artwork.
outline = alpha.resize(size,Image.Resampling.LANCZOS)
smoke = Popen(ff+['-i',str(Path(__file__).with_name('logo-portrait.mp4')),
    '-vf','crop=1080:800:0:0,scale=1920:1422:flags=lanczos',
    '-frames:v','65','-pix_fmt','rgb24','-f','rawvideo','-'],stdout=PIPE)

def reveal(n):
    if n >= 65:
        return lockup
    shot = Image.frombytes('RGB',(1920,1422),smoke.stdout.read(1920*1422*3))
    if n == 64 and smoke.wait():
        raise RuntimeError('Smoke footage could not be decoded')
    # Key out the neutral studio backdrop before compositing the single mark.
    delta = ImageChops.difference(shot,Image.new('RGB',shot.size,(184,191,193)))
    r,g,b = delta.split()
    matte = ImageChops.lighter(r,ImageChops.lighter(g,b)).point(lambda v: round(255*ease((v-5)/48)))
    strength = 1-ease((n-42)/22)
    edge = Image.new('L',(1,1422))
    edge.putdata([round(255*strength*(1-ease((y-1120)/300))) for y in range(1422)])
    y = -round(270+1140*ease((n-13)/53))
    canvas = Image.new('RGB',size,paper)
    canvas.paste(shot,(0,y),ImageChops.multiply(matte,edge.resize(shot.size)))
    # Both lines emerge together. Never crossfade two different letter shapes.
    opacity = ease((n-33)/12)
    canvas.paste(lockup,(0,0),outline.point(lambda v: round(v*opacity)))
    return canvas

def ease(x):
    return (1-cos(pi*min(1,max(0,x))))/2

def panel(canvas, image, w, h, cx=1370, radius=42):
    shape = Image.new('L',(w,h))
    ImageDraw.Draw(shape).rounded_rectangle((0,0,w-1,h-1),radius,255)
    canvas.paste(image.resize((w,h),Image.Resampling.BILINEAR),(cx-w//2,540-h//2),shape)

# Frame, title, accent, supporting copy.
beats = [
 (96,'“Meet me at','the park”','Lalbagh Botanical Garden\nBengaluru'),
 (155,'One address.','Hundreds of\nmeeting spots',''),
 (235,'But where','exactly?',''),
 (282,'','',''),
 (378,'“Meet me at','pillar #11”',''),
 (441,'“one-one”','or “eleven”',''),
 (538,'Imagine','invisible pillars','Each with a radius of 1m'),
 (631,'One big number','Just three words',''),
 (731,'For example','Lalbagh\nGlass House',''),
 (838,'Meeting someone?','Ask for their\nWolo Code',''),
 (953,'Open Wolo Code','Type the words',''),
 (1110,'See the','exact spot',''),
 (1200,'Tap Navigate','Walk straight\nthere',''),
 (1362,'Right on the spot','Zero friction',''),
]
# Keep the gates and pillar clear of the upper title band.
airport = Image.open(Path(__file__).with_name('airport-wide.png')).convert('RGB').resize(size)
shade = Image.new('L',(1,1080))
shade.putdata([round(213*(1-ease(y/390)) + 158*ease((y-790)/290)) for y in range(1080)])
shade = shade.resize(size)
ink = Image.new('RGB',size,'#031e27')

# Scale only the printed pin about its tip in the garden artwork.
pin_mask = Image.new('L',garden.size)
pen = ImageDraw.Draw(pin_mask)
pen.ellipse((1015,319,1088,393),255)
pen.polygon([(1019,373),(1051,426),(1084,373)],255)
pin_mask = pin_mask.filter(ImageFilter.GaussianBlur(0.7))

def breathe(pic,n,left,top,scale):
    pulse = 1 + .038*(1-cos(2*pi*(n-96)/82))
    k = scale/pulse
    transform = (k,0,1051+(left-1051)/pulse,0,k,426+(top-426)/pulse)
    # Restrict resampling to the moving marker's bounding box.
    x = int((1051-left)/scale)-140
    y = int((426-top)/scale)-355
    a,b,c,d,e,f = transform
    local = (a,b,c+x*k,d,e,f+y*k)
    def patch(source):
        return source.transform((280,364),Image.Transform.AFFINE,local,Image.Resampling.BICUBIC)
    pic.paste(patch(garden),(x,y),patch(pin_mask))

def landscape(n, start, title, accent, sub):
    if n < 282:
        z = ease((n-135)/120)
        w = garden.width/(1.125+1.55*z)
        h = w*9/16
        x,y = 887+165*z,443-120*z
        pic = garden.transform(size,Image.Transform.EXTENT,
            (x-w/2,y-h/2,x+w/2,y+h/2),Image.Resampling.BICUBIC)
        breathe(pic,n,x-w/2,y-h/2,w/1920)
    else:
        pic = airport
    c = Image.composite(ink,pic,shade)
    brand(c)
    d = ImageDraw.Draw(c)
    y = 68 + round(20*(1-ease((n-start)/10)))
    if start == 282:
        return c
    headline = (title+' '+accent).replace('\n',' ')
    font = fonts[90]
    while font.getlength(headline)>1720:
        font = font.font_variant(size=font.size-2)
    if start == 441:
        # A light band keeps both portrait title colours legible on the roof.
        d.rounded_rectangle((435,y-28,1485,y+108),radius=38,fill=paper)
        x = (1920-font.getlength(headline))/2
        d.text((x,y),title,font=font,fill='#102e39',anchor='lt')
        d.text((x+font.getlength(title+' '),y),accent,font=font,fill='#007889',anchor='lt')
    else:
        d.text((960,y),headline,font=font,fill='white',anchor='mt')
    if n < 235:
        label = Image.new('RGBA',(960,90))
        ImageDraw.Draw(label).text((949,45),beats[0][3].replace('\n',', '),
            font=fonts[38],fill='white',anchor='rm',stroke_width=2,stroke_fill=(0,25,32,110))
        opacity = ease((235-n)/15)
        halo = label.getchannel('A').filter(ImageFilter.GaussianBlur(6))
        c.paste('#e2ffff',(890,892,1850,982),halo.point(lambda v: round(v*.35*opacity)))
        c.paste(label,(890,892),label.getchannel('A').point(lambda v: round(v*opacity)))
    return c

def closing(f,n):
    c = base.copy()
    d = ImageDraw.Draw(c)
    # Draw the pin at double resolution for smooth edges.
    pin = Image.new('L',(400,500))
    pen = ImageDraw.Draw(pin)
    pen.ellipse((8,4,392,388),255)
    pen.polygon([(40,302),(200,498),(360,302)],255)
    pen.ellipse((117,113,283,279),0)
    c.paste('#168da2',(860,100,1060,350),pin.resize((200,250)))
    phrase = 'Three words — Your exact spot'
    d.text((960,423),phrase,font=fonts[90],fill='#007889',anchor='mt')
    if n>=1503:
        # Keep the original link, animated glints and store artwork together.
        badges = f.crop((40,1430,1040,1900))
        r,g,b = ImageChops.difference(badges,Image.new('RGB',badges.size,paper)).split()
        fade = ease((n-1503)/12)
        alpha = ImageChops.lighter(r,ImageChops.lighter(g,b)).point(
            lambda v: round(255*fade*ease((v-12)/15)))
        c.paste(badges,(460,570),alpha)
    return c

def layout(f,n):
    if n < 96:
        return reveal(n)
    c = base.copy()
    start,title,accent,sub = next(b for b in reversed(beats) if n>=b[0])
    if n < 538:
        return landscape(n,start,title,accent,sub)
    if n >= 1468:
        return closing(f,n)
    d = ImageDraw.Draw(c)
    y = 365 + round(22*(1-ease((n-start)/10)))
    for label,s,color in [(title,78,'#102e39'),(accent,90,'#007889'),(sub,38,'#3c555d')]:
        for line in label.splitlines():
            font = fonts[s]
            while font.getlength(line)>715:
                font = font.font_variant(size=font.size-2)
            d.text((108,y),line,font=font,fill=color,anchor='lt')
            y += font.size+14
        y += 18
    if n<838:
        panel(c,f.crop((0,470,1080,1918)),756,1014)
    elif n<953:
        panel(c,f.crop((0,403,1080,1530)),930,970)
    elif n<1362:
        panel(c,f.crop((180,287,900,1680)),524,1014,radius=57)
    else:
        panel(c,f.crop((0,310,1080,1600)),840,1004)
    return c

raw = ['-f','rawvideo','-pix_fmt','rgb24']
reader = Popen(ff+['-i',str(source),'-map','0:v:0',*raw,'-'],stdout=PIPE)
writer = Popen(ff+['-y',*raw,'-s','1920x1080','-r','30','-i','-','-i',str(source),
    '-map','0:v','-map','1:a','-c:a','copy','-c:v','libx264','-preset','veryfast',
    '-crf','16','-g','60','-pix_fmt','yuv420p','-movflags','+faststart',str(out)],stdin=PIPE)
n = 0
while data := reader.stdout.read(1080*1920*3):
    # Hold the last clean crop while the portrait master changes layout.
    if 532 <= n < 538 or 945 <= n < 953 or 1340 <= n < 1362:
        writer.stdin.write(previous.tobytes())
        n += 1
        continue
    frame = layout(Image.frombytes('RGB',(1080,1920),data),n)
    if n in (96,282,538,838,953,1362,1468):
        prior,cut = previous,n
    if n>=96 and n<cut+10:
        frame = Image.blend(prior,frame,ease((n-cut+1)/10))
    if n==125:
        frame.save(out.with_suffix('.jpg'),quality=95)
    writer.stdin.write(frame.tobytes())
    previous = frame
    n += 1
writer.stdin.close()
if reader.wait() or writer.wait() or n!=1627:
    raise RuntimeError(f'Check render and source duration ({n} frames)')
captions = source.with_suffix('.vtt').read_text()
out.with_suffix('.vtt').write_text(captions)
