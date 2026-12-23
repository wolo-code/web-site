"""Render the revised pillar heading and navigation descent into a work directory."""
from pathlib import Path
from playwright.sync_api import sync_playwright
from navigation import render_navigation
import sys

here = Path(__file__).resolve().parent
shorts = Path(sys.argv[1]).resolve()
work = Path(sys.argv[2]).resolve()
work.mkdir(parents=True,exist_ok=True)
with sync_playwright() as pw:
    browser = pw.chromium.launch()
    page = browser.new_page(viewport={'width':1080,'height':1920})
    page.goto((shorts/'src/index.html').as_uri())
    page.evaluate('window.ready')
    page.add_script_tag(path=str(here/'opening.js'))
    page.add_script_tag(path=str(here/'call.js'))
    for n in range(848,951):
        page.evaluate('render',(n-789)/30)
        page.screenshot(path=str(work/f'call-{n}.png'),clip=dict(x=0,y=810,width=1080,height=684))
    # The pillar sequence starts at 12.733 seconds in the current master.
    for n in range(539,632):
        page.evaluate('t => opening(t,"","",false)',(n-382)/30)
        page.screenshot(path=str(work/f'radius-{n}.png'),clip=dict(x=0,y=182,width=1080,height=268))
    render_navigation(page,shorts,work,range(427,550))
    # Rasterize the original vector paths above delivery resolution.
    page = browser.new_page(viewport={'width':1920,'height':1080},device_scale_factor=2)
    page.set_content('<style>body{margin:0}svg{display:block}</style><svg id="logo"></svg>')
    marks = [(here.parents[1]/'Root/Resource'/name).read_text()
             for name in ('logo_wolo.svg','logo_code.svg')]
    page.evaluate('''marks => {
        const logo = document.querySelector('#logo');
        logo.setAttribute('width',1920);
        logo.setAttribute('height',1080);
        marks.forEach((mark,i) => {
            const svg = new DOMParser().parseFromString(mark,'image/svg+xml').documentElement;
            const [x,y,w,h] = i ? [670,701,580,145] : [135,215,1650,438];
            logo.appendChild(svg);
            const b=svg.getBBox();
            svg.setAttribute('viewBox',[b.x,b.y,b.width,b.height].join(' '));
            svg.setAttribute('preserveAspectRatio','none');
            for(const [k,v] of Object.entries({x,y,width:w,height:h})) svg.setAttribute(k,v);
        });
    }''',marks)
    page.screenshot(path=str(work/'reveal.png'),omit_background=True)
    browser.close()
