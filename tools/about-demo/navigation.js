// Use a single camera target from the globe through the garden. The map stays
// attached to the same point as the streets appear and the view settles.
const streetMap = svg => svg.replaceAll('#f1f5f3','#dbe7ee').replaceAll('#d9ecd6','#a4dfad')
    .replaceAll('#c6e4c1','#70bf8c').replaceAll('#cbe7c6','#86ce95')
    .replaceAll('#cde6f1','#62c4e1').replaceAll('#7da97d','#225f47').replaceAll('#a5b2b8','#536d82');
// The local map's opaque ground masks the wider city grid underneath.
const gardenMap = streetMap(MAP) +
    '<rect x="-400" y="-500" width="1500" height="2400" fill="none" stroke="#fff" stroke-width="18"/>';
function cityStreets(scale) {
    // Reveal smaller streets as their spacing becomes legible. Keep their
    // positions fixed in world coordinates and fade to the local paths at arrival.
    const layers = [[2240, 38, 0], [1120, 24, .065], [560, 16, .15], [280, 10, .33]];
    const out = 1 - eio(seg(scale, .57, .96));
    return layers.map(([size, width, start], i) => {
        const opacity = out * (i ? eio(seg(scale, start, start*1.7)) : 1);
        if (!opacity) return '';
        const h = size*.72;
        const stroke = Math.max(width, 1.6/scale);
        return `<defs><pattern id="roads${i}" width="${size}" height="${h}"
          patternUnits="userSpaceOnUse" patternTransform="rotate(-3)">
          <path d="M0 ${h/2}H${size} M${size/2} 0V${h}" fill="none"
            stroke="${i ? '#fff' : '#fff0bb'}" stroke-width="${stroke}"/>
          </pattern></defs>
          <rect x="-12000" y="-20000" width="24000" height="40000"
            opacity="${opacity}" fill="url(#roads${i})"/>`;
    }).join('');
}
const originalNav = screenNav;
const descentStart = 13.76;
const descentEnd = 16.06;
screenNav = t => {
	if (t < NAVIGATION_START) return '';
	if (t >= descentEnd) {
		// Rejoin the original arrival without moving the handshake or chime.
		const nav = streetMap(originalNav(lerp(14.8,18,seg(t,descentEnd,18.23))));
        // Right-align each digit in the same three slots as the metres count down.
        return nav.replace(/>(\d+) m · (\d+) min walk<\/text>/, (_, distance, minutes) => {
            const slots = [158,178,198].slice(-distance.length).join(' ');
            return '><tspan x="' + slots + '">' + distance + '</tspan>' +
                '<tspan x="225">m · </tspan><tspan x="273">' + minutes +
                '</tspan><tspan x="300">min walk</tspan></text>';
        });
	}
	const elapsed = t - descentStart;
	const fade = eio(seg(t,NAVIGATION_START,descentStart));
	const travel = seg(elapsed,0,descentEnd-descentStart);
	const [dx,dy] = DESTINATION;
	const x = lerp(332,dx,eio(travel)), y = lerp(650,dy,eio(travel));
	const city = seg(elapsed,.63,1.19);
	const marker = eio(seg(elapsed,1.65,2.30));
	let art = rr(0,0,664,1344,0,'#e4f3fb');
	if (city < 1) {
		const globeScale = 20**(seg(elapsed,0,1.25)**1.45);
		art += G(x,y,globeScale,1,
			`<image href="${window.land}" x="-280" y="-280" width="560" height="560"/>`);
	}
	if (city > 0) {
		// Ease logarithmic magnification to a stop over the last 1.67 seconds.
		const progress = seg(elapsed,.63,2.30);
		const scale = .04**((1-progress)**1.65);
		art += G(x,y,scale,eio(city),
			`<rect x="-12000" y="-20000" width="24000" height="40000" fill="#dbe7ee"/>`
			+ cityStreets(scale)
			+ G(-dx,-dy,1,1,gardenMap)
			+ G(211-dx,940-dy,1,marker,`<circle r="30" fill="${BLUE}" opacity=".25"/>
				<circle r="17" fill="${DBLUE}" stroke="white" stroke-width="7"/>`));
	}
	art += G(x,y,1,1-marker,
		`<circle r="22" fill="${BLUE}" opacity=".3"/><circle r="8" fill="${DBLUE}" stroke="white" stroke-width="3"/>`);
	return `<g opacity="${fade}">${art}${pin(x,y,.35+.65*marker,marker)}</g>`;
};

// Draw the flower beds in the walkers' coordinate system, behind both people.
function flower(x,y,size,color) {
	const petals = Array.from({length:5}, (_,i) =>
		`<ellipse cy="-7" rx="5" ry="7" transform="rotate(${i*72})" fill="${color}"/>`).join('');
	return G(x,y,size,1,`<path d="M0 33V0" stroke="#49885c" stroke-width="3"/>
		<path d="M0 28Q-14 28 -15 14Q-2 14 0 28M0 22Q13 21 14 9Q3 10 0 22" fill="#619c63"/>
		${petals}<circle r="5" fill="#ffdc78"/>`);
}
const gardenFlowers = [[192,1304,.84],[218,1293,1],[242,1305,.70],[302,1281,.72],
	[778,1285,.8],[847,1300,.9],[870,1291,.72],[889,1306,.86]]
	.map(([x,y,s],i) => flower(x,y,s,['#ef8074','#fffdf3','#f3aa40'][i%3])).join('');
const walker = person;
person = (x,y,dir,...args) => (dir===1 ? gardenFlowers : '') + walker(x,y,dir,...args);
