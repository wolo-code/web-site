// About-specific scenes. Uses the existing Wolo Shorts SVG drawing helpers and timeline.
function pillar(x, height, selected, number, pulse) {
	const w = selected ? 55 : 42;
	const y = -height;
	const ink = selected ? '#006976' : DARK;
	const rim = selected ? '#b4fff9' : '#b9dee5';
	const r = 106 + 50 * pulse;
	const side = x !== 540;
	return G(x, side ? 1128 : 1174, side ? .88 : 1, Math.min(1, height / 70), `
		<ellipse rx="104" ry="23" fill="url(#ring)"/>
		${selected ? `<ellipse rx="${r}" ry="${r * .24}" fill="none" stroke="#fff" stroke-width="9" opacity="${1-pulse}"/>` : ''}
		<ellipse rx="97" ry="24" fill="none" stroke="${ink}" stroke-width="10" opacity=".8"/>
		<ellipse rx="97" ry="24" fill="none" stroke="white" stroke-width="5"/>
		<path d="M${-w} ${y} V0 a${w} 14 0 0 0 ${2*w} 0 V${y}Z"
			fill="url(#${selected ? 'bright' : 'dim'})" stroke="white" stroke-width="5"/>
		<ellipse cy="${y}" rx="${w}" ry="14" fill="${rim}" fill-opacity=".8" stroke="white" stroke-width="5"/>
		` + (number ? rr(-74, y+38, 148, 94, 18, ink)
			+ T(0, y+111, number, {size: 74, fill: 'white', weight: 700, anchor: 'middle'}) : ''));
}

function opening(t, garden, poster) {
	const fade = (start, end) => seg(t, start, start+.25) * (1-seg(t, end-.25, end));
	const title = (a, b, opacity) => G(540, 283+30*(1-opacity), 1, opacity,
		T(0, 0, a, {size: a.length > 24 ? 76 : 83, weight: 700, anchor: 'middle', fill: DARK}) +
		T(0, 106, b, {size: b.length > 19 ? 87 : 96, weight: 700, anchor: 'middle', fill: '#097a8d'}));
	const line = (y, str, size, fill=DARK, x=540) => T(x, y, str, {size, fill, weight: 650, anchor: 'middle'});

	let art = `<defs>
		<radialGradient id="ring">
			<stop stop-color="#0d6e81" stop-opacity=".78"/>
			<stop offset=".82" stop-color="#16b6c4" stop-opacity=".22"/>
			<stop offset="1" stop-color="#bcffff" stop-opacity=".6"/>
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
		art += title('“Meet me at', 'pillar #11”', 1-seg(t,3.6,3.85));
		art += title('Imagine invisible pillars', 'each covering a metre', fade(3.85,6.4));
		art += title('One big number', 'Just three words', fade(6.4,8.95));
		art += title('In Bengaluru, these words', 'pinpoint this spot', seg(t,8.95,9.25));
	}
	const expand = poster ? 0 : eio(seg(t,3.55,4.35));
	const offset = 275 * expand;
	art += `<image href="${garden}" x="0" y="468" width="1080" height="${820 + 632 * expand}" preserveAspectRatio="xMidYMid slice"/>`;
	const lift = (offset) => 1-seg(t,3.7,4.05) + eo(seg(t,4.05+offset,4.42+offset));
	const pick = eo(seg(t,.55,.95));
	const pinDrop = eo(seg(t,9.05,9.5));
	const shrink = 1-seg(t,8.9,9.25);
	for (let i=0; i<3; i++) {
		const highlight = i===1 && pick>0;
		const height = (192 + (highlight ? 74 * pick : 0)) * lift(i*.15) * shrink;
		art += G(0,offset,1,1,pillar(227+313*i, height*(1+.42*expand), highlight,
			t<3.85 ? String(10+i) : '', (t+.3)%1));
	}
	const measure = fade(4.4,6.35);
	if (measure > 0) {
		art += G(795,1490,1,measure,rr(0,0,232,90,20,'#123742')
			+ line(54,'1 m',49,'white',116)
			+ '<path d="M32 60v14h168V60" fill="none" stroke="white" stroke-width="5"/>');
	}
	if (t>9.05) art += pin(540,1174+offset-(1-pinDrop)*440,2.2,pinDrop);
	if (poster) {
		art += line(1440, 'Bengaluru', 73, '#097a8d') + line(1552, 'leopard lotus guitar', 90)
			+ line(1760, 'Lalbagh Glass House', 54);
	} else {
		art += G(0,0,1,fade(.9,3.85),line(1480, 'Would you say “one-one”?', 73)
			+ G(0,0,1,seg(t,1.88,2.15),line(1620, 'You’d say “eleven”', 97, '#097a8d')));
		// Match the explorer's three dictionary indices and their word order.
		const address = seg(t,8.95,9.35);
		const serial = seg(t,4.15,4.42) * (1-address);
		const groups = ['474', '499', '387'];
		const words = ['leopard', 'lotus', 'guitar'];
		const reveal = i => seg(t,6.45+i*.4,6.68+i*.4);
		if (serial) {
			art += G(540,1470,1,serial,
				'<ellipse rx="232" ry="72" fill="#006675" stroke="#ecffff" stroke-width="6"/>'
				+ groups.map((n,i) => line(21,n+(i<2?',':''),62,
					reveal(i)>0 && reveal(i)<1 ? '#ffde80' : 'white', (i-1)*123)).join(''));
		}
		if (t>6.35) {
			const top = 910-94*address;
			art += G(540,top,1,seg(t,6.35,6.55),
				rr(-440,0,880,122+94*address,28,'#123742','white',5)
				+ '<path d="M-25 120l25 32 25-32" fill="#123742" transform="translate(0 ' + 94*address + ')"/>'
				+ G(0,0,1,address,line(84,'Bengaluru',74,'#91e7ef',0))
				+ G(0,94*address,1,1,line(87,OPEN_SLASH,74,'white',-392)
					+ words.map((word,i) => G(0,0,1,reveal(i),
						line(87,word,78,'white',[-229,27,247][i]))).join('')
					+ line(87,CLOSE_SLASH,74,'white',392)));
			art += G(540,1480,1,address,rr(-330,0,660,94,22,'#123742')
				+ line(66,'Lalbagh Glass House',58,'white',0));
		}
	}
	document.getElementById('s').innerHTML = art;
}
