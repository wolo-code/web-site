// Use a single camera target from the globe through the garden. The map stays
// attached to the same point as the streets appear and the view settles.
const streetMap = svg => svg.replaceAll('#f1f5f3','#dbe7ee').replaceAll('#d9ecd6','#a4dfad')
    .replaceAll('#c6e4c1','#70bf8c').replaceAll('#cbe7c6','#86ce95')
    .replaceAll('#cde6f1','#62c4e1').replaceAll('#7da97d','#225f47').replaceAll('#a5b2b8','#536d82');
const originalNav = screenNav;
const descentStart = 13.76;
const descentEnd = 16.06;
screenNav = t => {
	if (t < NAVIGATION_START) return '';
	if (t >= descentEnd) {
		// Rejoin the original arrival without moving the handshake or chime.
		return streetMap(originalNav(lerp(14.8,18,seg(t,descentEnd,18.23))));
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
		art += G(x,y,scale,city,
			`<defs><pattern id="blocks" width="330" height="240" patternUnits="userSpaceOnUse" patternTransform="rotate(-12)">
				<rect width="330" height="240" fill="#c5d7e4"/>
				<path d="M0 0H330M0 0V240M0 120H330M165 0V240" stroke="white" stroke-width="14"/>
			</pattern></defs>
			<rect x="-10000" y="-20000" width="20000" height="40000" fill="url(#blocks)"/>
			<path d="M-4200 2600 Q-900 -200 480 -300 T3700 -2500 M-1700 -4000 L-600 400 1700 3900" stroke="white" stroke-width="48" fill="none"/>`
			+ G(-dx,-dy,1,1,streetMap(MAP))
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
