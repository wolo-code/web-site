// About-specific scenes. Uses the existing Wolo Shorts SVG drawing helpers and timeline.
function pillar(x, height, selected, number, glow) {
	const w = selected ? 55 : 42;
	const y = -height;
	// Leave the front of the coverage ring clear for the serial.
	const base = selected && !number ? -20 : 0;
	const ink = selected ? '#006976' : DARK;
	const rim = selected ? '#b4fff9' : '#b9dee5';
	const side = x !== 540;
	return G(x, side ? 1128 : 1174, side ? .88 : 1, Math.min(1, height / 70), `
		${selected ? `
			<ellipse rx="224" ry="72" fill="url(#ring)" stroke="#006075" stroke-width="6"/>
			<ellipse rx="221" ry="69" fill="#61f4ff" opacity="${glow}"/>`
			: '<ellipse rx="78" ry="19" fill="#18333a" opacity=".44"/>'}
		<path d="M${-w} ${y} V${base} a${w} 14 0 0 0 ${2*w} 0 V${y} a${w} 14 0 0 1 ${-2*w} 0Z"
			fill="url(#${selected ? 'bright' : 'dim'})" stroke="white" stroke-width="5"/>
		<ellipse cy="${y}" rx="${w}" ry="14" fill="${rim}" fill-opacity=".8" stroke="white" stroke-width="5"/>
		` + (number ? rr(-74, y+38, 148, 94, 18, ink)
			+ T(0, y+111, number, {size: 74, fill: 'white', weight: 700, anchor: 'middle'}) : ''));
}

function opening(t, garden, airport, poster) {
	const fade = (start, end) => seg(t, start, start+.25) * (1-seg(t, end-.25, end));
	const title = (a, b, opacity) => G(540, 283+30*(1-opacity), 1, opacity,
		T(0, 0, a, {size: a.length > 24 ? 76 : 83, weight: 700, anchor: 'middle', fill: DARK}) +
		T(0, 106, b, {size: b.length > 24 ? 79 : b.length > 19 ? 87 : 96, weight: 700, anchor: 'middle', fill: '#097a8d'}));
	const line = (y, str, size, fill=DARK, x=540) => T(x, y, str, {size, fill, weight: 650, anchor: 'middle'});

	let art = `<defs>
		<radialGradient id="ring">
			<stop stop-color="#08768b" stop-opacity=".85"/>
			<stop offset=".65" stop-color="#02c6ce" stop-opacity=".4"/>
			<stop offset="1" stop-color="#ccffff" stop-opacity=".73"/>
		</radialGradient>
		<linearGradient id="bright">
			<stop stop-color="#006275"/><stop offset=".16" stop-color="#38d9d7" stop-opacity=".86"/>
			<stop offset=".27" stop-color="#ceffff" stop-opacity=".7"/>
			<stop offset=".39" stop-color="#00d6d1" stop-opacity=".47"/>
			<stop offset=".85" stop-color="#007f97" stop-opacity=".78"/><stop offset="1" stop-color="#006274"/>
		</linearGradient>
		<linearGradient id="dim">
			<stop stop-color="#113243"/><stop offset=".24" stop-color="#b3eeff" stop-opacity=".6"/>
			<stop offset=".4" stop-color="#437997" stop-opacity=".4"/>
			<stop offset=".86" stop-color="#124359" stop-opacity=".78"/><stop offset="1" stop-color="#113243"/>
		</linearGradient>
	</defs>` + rr(0,0,1080,1920,0,'#f6fafc') + logo(540,112,344);
	if (poster) {
		art += title('How can three words', 'point to a place?', 1);
	} else {
		art += title('“Meet me at', 'pillar #11”', 1-seg(t,4.98,5.23));
		art += title('Imagine invisible pillars', 'each covering a 1 m radius', fade(5.23,8.31));
		art += title('One big number', 'Just three words', fade(8.31,11.65));
		art += title('For example', 'Lalbagh Glass House', seg(t,11.65,11.95));
	}
	const expand = poster ? 0 : eio(seg(t,4.93,5.73));
	const offset = 420 * expand;
	art += `<image href="${garden}" x="0" y="468" width="1080" height="${820 + 632 * expand}" preserveAspectRatio="xMidYMid slice"/>`;
	if (!poster && t < 5.23) {
		art += `<image href="${airport}" x="0" y="468" width="1080" height="${820 + 632 * expand}" opacity="${1-seg(t,4.93,5.23)}" preserveAspectRatio="xMidYMid slice"/>`;
	}
	const lift = (offset) => eo(seg(t,5.43+offset,5.80+offset));
	const pick = eo(seg(t,.55,.95));
	const marker = eo(seg(t,11.75,12.25));
	const spacing = 341;
	const shrink = 1-seg(t,11.6,11.95);
	for (let i=0; i<3; i++) {
		const highlight = i===1 && pick>0;
		const height = (192 + (highlight ? 74 * pick : 0)) * lift(i*.07) * shrink;
		art += G(0,offset,1,1,pillar(540+spacing*(i-1), height*(1+.54*expand), highlight,
			'', .16*(1-Math.cos(t*2*Math.PI/3.4))));
	}
	const measure = fade(5.55,8.26);
	if (!poster && measure > 0) {
		art += G(919,1730,1,measure,
			line(16,'1 m',48,'#8d3019',0)
			+ '<path d="M-115 -13v26m0-13h60m170-13v26m0-13h-60" fill="none" stroke="#8d3019" stroke-width="5"/>');
	}
	if (marker) {
		// Accelerate toward the spot, then settle after a small rebound.
		const ground = 1174 + offset;
		const fall = seg(t, 13.1, 13.95);
		const bounce = seg(t, 13.95, 14.16);
		const rise = ((ground - 1176) * .8 - 70 * 1.6) * (1 - fall * fall)
			+ 32 * bounce * (1 - bounce);
		art += G(540,ground,1,marker,`
			<g opacity="${seg(rise, 0, 28)}">
			<circle r="10" fill="#006976" stroke="white" stroke-width="4"/>
			<path d="M0 -18V${-Math.max(18,rise)}" stroke="#124451" stroke-width="7" stroke-linecap="round" stroke-dasharray="1 16"/>
			</g>
			<g transform="translate(0 ${-rise}) scale(1.6)">
				<path d="M0 0C-10 -24 -36 -42 -36 -70A36 36 0 1 1 36 -70C36 -42 10 -24 0 0Z" fill="${BLUE}" stroke="white" stroke-width="4"/>
				<circle cy="-70" r="14" fill="white"/>
			</g>`);
	}
	if (poster) {
		art += line(1440, 'Bengaluru', 73, '#097a8d') + line(1552, 'leopard lotus guitar', 90)
			+ line(1760, 'Lalbagh Glass House', 54);
	} else {
		art += G(0,0,1,fade(1.8,5.23),line(1480, '“one-one”', 97)
			+ G(0,0,1,seg(t,3.55,3.82),line(1620, 'or “eleven”', 97, '#097a8d')));
		// Match the explorer's three dictionary indices and their word order.
		const address = seg(t,11.65,12.05);
		const serial = seg(t,5.53,5.8) * (1-address);
		const groups = ['474', '499', '387'];
		const words = ['leopard', 'lotus', 'guitar'];
		const reveal = i => seg(t,8.58+i*.62,8.86+i*.62);
		if (serial) {
			for (const side of [-1, 1]) {
				art += G(540+spacing*side,1128+offset+57,1,serial*(1-seg(t,8.32,8.62)),
					'<g stroke="#fff7e8" stroke-width="4" paint-order="stroke">'
					+ T(0,0,`474,499,${387+side}`,{size:34,weight:500,fill:DARK,anchor:'middle'})
					+ '</g>');
			}
			art += G(540,1174+offset+32,1,serial,
				'<g stroke="#e2ffff" stroke-width="3" paint-order="stroke">'
				+ groups.map((n,i) => line(11,n+(i<2?',':''),47,
					reveal(i)>0 && reveal(i)<1 ? '#a34b08' : '#073c45', (i-1)*91)).join('')
				+ '</g>');
		}
		if (t>8.26) {
			const top = 1024-94*address;
			const edge = 122+94*address;
			art += G(540,top,1,seg(t,8.26,8.46),
				`<path d="M-412 0H412q28 0 28 28V${edge-28}q0 28-28 28H25l-25 30-25-30H-412q-28 0-28-28V28q0-28 28-28Z"
					fill="#123742" stroke="white" stroke-width="5" stroke-linejoin="round"/>`
				+ G(0,0,1,address,T(-346,84,'Bengaluru',{size:74,weight:650,fill:'#91e7ef'}))
				+ G(0,94*address,1,1,line(87-97*address,OPEN_SLASH,74,'white',-392)
					+ words.map((word,i) => G(0,0,1,reveal(i),
						T([-346,-48,153][i],87,word,{size:78,weight:650,fill:'white'}))).join('')
					+ line(87,CLOSE_SLASH,74,'white',392)));
		}
	}
	document.getElementById('s').innerHTML = art;
}
