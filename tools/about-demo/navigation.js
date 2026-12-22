// Spend 1.7 seconds on the descent, then rejoin the walkthrough at arrival.
const originalNav = screenNav;
screenNav = t => {
	if (t < 13.8) return originalNav(t);
	if (t < 15.5) return originalNav(lerp(13.93, 14.8, seg(t, 13.8, 15.5)));
	return originalNav(lerp(14.8, 18, seg(t, 15.5, 18)));
};

// Keep the spot fixed while crossing from the globe to a wider city grid.
// The walkthrough draws its detailed map over this layer at the end.
globeView = (x, y, zoom, reveal) => {
	const city = eio(seg(zoom, .28, .72));
	let art = rr(0,0,664,1344,0,'#eaf5f9');
	if (city < 1) art += G(x,y,24**zoom,1,
		`<image href="${NAVIGATION_GLOBE}" x="-280" y="-280" width="560" height="560"/>`);
	if (city > 0) {
		const scale = lerp(.055 * 12**zoom, lerp(.66, 1, zoom), seg(zoom, .58, .84));
		art += G(x,y,scale,city,
			`<defs><pattern id="blocks" width="330" height="240" patternUnits="userSpaceOnUse" patternTransform="rotate(-12)">
				<rect width="330" height="240" fill="#e1e9eb"/>
				<path d="M0 0H330M0 0V240M0 120H330M165 0V240" stroke="white" stroke-width="14"/>
			</pattern></defs>
			<rect x="-8000" y="-10000" width="16000" height="20000" fill="url(#blocks)"/>
			<path d="M-4200 2600 Q-900 -200 480 -300 T3700 -2500 M-1700 -4000 L-600 400 1700 3900" stroke="white" stroke-width="48" fill="none"/>`
			+ G(-DESTINATION[0],-DESTINATION[1],1,1,MAP));
	}
	return art + G(x,y,1,1-reveal,
		`<circle r="22" fill="${BLUE}" opacity=".3"/><circle r="8" fill="${DBLUE}" stroke="white" stroke-width="3"/>`);
};
