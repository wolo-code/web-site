from pathlib import Path


def render_navigation(page, shorts, frames, indices):
    here = Path(__file__).resolve().parent
    page.add_script_tag(path=str(here / 'navigation.js'))
    globe = (shorts / 'assets/navigation-globe.svg').read_text()
    globe = globe.replace('#e1f4f8', '#65d2e7').replace('#a9d6e8', '#1267ac').replace('#8bc0d3', '#1c739d')
    # One latitude gradient across all land paths, including smaller islands.
    start = globe.index('<radialGradient id="land"')
    end = globe.index('</radialGradient>', start) + len('</radialGradient>')
    globe = globe[:start] + '''<linearGradient id="land" gradientUnits="userSpaceOnUse"
            x1="0" y1="10" x2="0" y2="550">
        <stop stop-color="#d6e8bd"/><stop offset=".22" stop-color="#75b27c"/>
        <stop offset=".37" stop-color="#ebcc88"/><stop offset=".49" stop-color="#9cca76"/>
        <stop offset=".61" stop-color="#4aaf77"/><stop offset=".78" stop-color="#dfc487"/>
        <stop offset="1" stop-color="#85bd94"/></linearGradient>''' + globe[end:]
    globe = globe.replace('#88bfa4', '#477f67')
    page.evaluate("""async svg => {
        window.land = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
        const img = new Image();
        img.src = window.land;
        await img.decode();
    }""", globe)
    for frame in indices:
        page.evaluate('render', frame / 30)
        page.screenshot(path=str(frames / f'nav-{frame:04}.png'))
