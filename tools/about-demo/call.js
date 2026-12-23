// Preserve the bubble's entrance and exit while keeping the slash independent.
const hostQuestion = questionBubble;
questionBubble = t => hostQuestion(t).replace('Wolo code?', 'Wolo Code?');
const guestReply = replyBubble;
replyBubble = t => {
    const n = 789 + t*30;
    const cues = [904,921,936,945];
    const words = WORDS.split(' ').map((word,i) => {
        const phase = seg(n,cues[i],cues[i+1]);
        const pulse = Math.sin(Math.PI*phase)**2;
        const x = [61,260,412][i];
        const text = T(x,181,word,{size:54+10*pulse,font:'Abel',weight:700,
            extra:'dominant-baseline="central"'});
        return (pulse > .001 ? '<g opacity="'+(.24*pulse)+'" filter="url(#softWord)">'+
            text.replace(INK,'#00adab').replace('font-weight="700"','font-weight="700" stroke="#00adab" stroke-width="7"')+'</g>' : '') + text;
    }).join('');
    const reply = '<defs><filter id="softWord" x="-40%" y="-80%" width="180%" height="260%"><feGaussianBlur stdDeviation="6"/></filter></defs>' +
        codeCity(48,105,53) + words +
        T(568,181,CLOSE_SLASH,{size:62,font:'Abel',weight:700,fill:DBLUE,extra:'dominant-baseline="central"'});
    return guestReply(t).replace(codeWords(305,145,62,true),reply);
};
