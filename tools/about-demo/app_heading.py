"""Build the transparent portrait instruction overlay from clean paper edges."""
from PIL import Image, ImageDraw, ImageFont
from pathlib import Path
import sys

def heading(frame, output):
    patch = Image.new('RGBA',(520,92))
    for y in range(92):
        # Continue the paper's curved boundary between the two clean margins.
        row = frame.crop((280,112+y%8,800,113+y%8))
        bottom = frame.crop((280,204+y%6,800,205+y%6))
        patch.paste(Image.blend(row,bottom,y/91),(0,y))
    font = ImageFont.truetype('/System/Library/Fonts/Supplemental/Arial Narrow Bold.ttf',72)
    ImageDraw.Draw(patch).text((260,13),'Open the app',font=font,anchor='mt',fill='#142e39',stroke_width=1)
    patch.save(output)

if __name__ == '__main__':
    heading(Image.open(sys.argv[1]),Path(sys.argv[2]))
