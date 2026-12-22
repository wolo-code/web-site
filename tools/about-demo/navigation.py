from pathlib import Path


def render_navigation(page, shorts, frames, indices):
    here = Path(__file__).resolve().parent
    page.add_script_tag(path=str(here / 'navigation.js'))
    globe = (shorts / 'assets/navigation-globe.svg').read_text()
    globe = globe.replace('#e1f4f8', '#65d2e7').replace('#a9d6e8', '#1267ac').replace('#8bc0d3', '#1c739d')
    globe = globe.replace('#d5ebca', '#ffe4a8').replace('#a8d2ab', '#dbab6b').replace('#88bfa4', '#b68247')
    page.evaluate("""async svg => {
        window.land = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
        const img = new Image();
        img.src = window.land;
        await img.decode();
    }""", globe)
    for frame in indices:
        page.evaluate('render', frame / 30)
        page.screenshot(path=str(frames / f'nav-{frame:04}.png'))
