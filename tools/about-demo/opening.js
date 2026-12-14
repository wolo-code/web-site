// About-specific scenes. Uses the existing Wolo Shorts SVG drawing helpers and timeline.
function pillar(x, height, selected, number, pulse) {
	const w = selected ? 55 : 42;
	const y = -height;
	const ink = selected ? '#006976' : DARK;
	const rim = selected ? '#b4fff9' : '#b9dee5';
	const r = 106 + 50 * pulse;
	return G(x, 1174, 1, Math.min(1, height / 70), `
		<ellipse rx="104" ry="23" fill="#442712" opacity=".32"/>
		${selected ? `<ellipse rx="${r}" ry="${r * .24}" fill="none" stroke="#fff" stroke-width="9" opacity="${1-pulse}"/>` : ''}
		<ellipse rx="97" ry="24" fill="none" stroke="${ink}" stroke-width="12"/>
		<ellipse rx="97" ry="24" fill="none" stroke="white" stroke-width="5"/>
		<path d="M${-w} ${y} V0 a${w} 14 0 0 0 ${2*w} 0 V${y}Z"
			fill="url(#${selected ? 'bright' : 'dim'})" stroke="white" stroke-width="5"/>
		<ellipse cy="${y}" rx="${w}" ry="14" fill="${rim}" stroke="white" stroke-width="5"/>
		` + (number ? rr(-74, y+38, 148, 94, 18, ink)
			+ T(0, y+111, number, {size: 74, fill: 'white', weight: 700, anchor: 'middle'}) : ''));
}

function opening(t, garden, poster) {
	const fade = (start, end) => seg(t, start, start+.25) * (1-seg(t, end-.25, end));
	const title = (a, b, opacity) => G(540, 283+30*(1-opacity), 1, opacity,
		T(0, 0, a, {size: 83, weight: 700, anchor: 'middle', fill: DARK}) +
		T(0, 106, b, {size: 96, weight: 700, anchor: 'middle', fill: '#097a8d'}));
	const line = (y, str, size, fill=DARK, x=540) => T(x, y, str, {size, fill, weight: 650, anchor: 'middle'});

	let art = `<defs>
		<linearGradient id="bright"><stop stop-color="#006275"/><stop offset=".32" stop-color="#42edda"/>
			<stop offset=".8" stop-color="#00a4ae"/><stop offset="1" stop-color="#006274"/></linearGradient>
		<linearGradient id="dim"><stop stop-color="#113243"/><stop offset=".32" stop-color="#558b99"/>
			<stop offset="1" stop-color="#113243"/></linearGradient>
	</defs>` + rr(0,0,1080,1920,0,'#f6fafc') + logo(540,112,344);
	if (poster) {
		art += title('How can three words', 'point to a place?', 1);
	} else {
		art += title('“Meet me at', 'pillar eleven.”', 1-seg(t,2.6,2.85));
		art += title('Imagine invisible pillars', 'two metres apart.', fade(2.85,5.65));
		art += title('One big number.', 'Just three words.', fade(5.65,8.55));
		art += title('Add the city.', 'Share the spot.', seg(t,8.55,8.85));
	}
	art += `<image href="${garden}" x="0" y="468" width="1080" height="820" preserveAspectRatio="xMidYMid slice"/>`;
	const lift = (offset) => 1-seg(t,2.7,3.1) + eo(seg(t,3.3+offset,3.82+offset));
	const pick = eo(seg(t,.55,.95));
	const pinDrop = eo(seg(t,8.67,9.2));
	const shrink = 1-seg(t,8.5,8.9);
	for (let i=0; i<3; i++) {
		const highlight = i===1 && pick>0;
		const height = (192 + (highlight ? 74 * pick : 0)) * lift(i*.15) * shrink;
		art += pillar(204+336*i, height, highlight, t<2.9 ? String(10+i) : '', (t+.3)%1);
	}
	const measure = fade(3.82,5.6);
	if (measure > 0) {
		art += G(0,0,1,measure,`<path d="M204 1215v44m0-22h336m0-22v44" stroke="${DARK}" stroke-width="5"/>`
			+ rr(306,1202,132,70,20,DARK) + line(1254,'2 m',50,'#fff',372));
	}
	if (t>8.67) art += pin(540,1174-(1-pinDrop)*440,2.2,pinDrop);
	if (poster) {
		art += line(1440, 'Bengaluru', 73, '#097a8d') + line(1552, 'leopard lotus guitar', 90)
			+ line(1760, 'Lalbagh Glass House', 54);
	} else {
		art += G(0,0,1,fade(.45,2.85),line(1515, 'eleven  =  11', 120)
			+ line(1640, 'Two ways to say the same thing.', 57, '#097a8d'));
		art += G(0,0,1,fade(2.9,5.65),line(1460, 'Each has its own number.', 71)
			+ G(540,1635,eo(seg(t,3.95,4.4)),1,T(0,0,'497,536,387',{size:120,weight:700,fill:'#097a8d',anchor:'middle'})));
		const address = seg(t,8.55,8.95);
		art += G(0,0,1,seg(t,5.65,5.9),G(0,0,1,1-address,line(1435,'497,536,387',103,'#097a8d') + line(1515,'=',78,'#097a8d'))
			+ G(0,0,1,address,codeCity(110,1455,76))
			+ G(0,0,1,seg(t,6.1,6.35),line(1590,'leopard',84,DARK,276))
			+ G(0,0,1,seg(t,6.5,6.75),line(1590,'lotus',84,DARK,568))
			+ G(0,0,1,seg(t,6.9,7.15),line(1590,'guitar',84,DARK,816))
			+ G(0,0,1,address,T(948,1590,'/',{size:80,fill:DBLUE})
				+ line(1770,'Lalbagh Glass House',57,'#097a8d')));
	}
	document.getElementById('s').innerHTML = art;
}
