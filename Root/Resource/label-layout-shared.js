export const SVG_WIDTH = 1200;
export const BRAND_BLUE = "#69b7cf";
export const CITY_COLOR = "#333333";
export const SECTION_COLOR = CITY_COLOR; // backward compatibility
export const FOOTER_TEXT = "Scan or enter at www.wolo.codes";

function boxFromMetrics(left, baseline, width, fontSize) {
  return {
    left,
    right: left + width,
    top: baseline - fontSize * 0.82,
    bottom: baseline + fontSize * 0.26
  };
}

function overlap(a, b, pad = 0) {
  return !(
    a.right + pad <= b.left ||
    b.right + pad <= a.left ||
    a.bottom + pad <= b.top ||
    b.bottom + pad <= a.top
  );
}

export function parseCodeWords(codeOrUrl) {
  const raw = String(codeOrUrl || "").trim();
  if (!raw) return "";
  let code = raw;
  try {
    const maybe = new URL(raw);
    code = (maybe.pathname || "").replace(/^\/+/, "");
  } catch {
    // keep raw when not a URL
  }
  const clean = code
    .toLowerCase()
    .replace(/[^a-z0-9.\-\s]/g, "")
    .replace(/\s+/g, "");
  const tokens = clean.split(".").filter(Boolean);
  if (tokens.length >= 3) return tokens.slice(-3).join(" ");
  return clean.replaceAll(".", " ");
}

export function formatCityFromCode(codeOrUrl) {
  const raw = String(codeOrUrl || "").trim();
  if (!raw) return "";
  let code = raw;
  try {
    const maybe = new URL(raw);
    code = (maybe.pathname || "").replace(/^\/+/, "");
  } catch {}
  const clean = code
    .toLowerCase()
    .replace(/[^a-z0-9.\-\s]/g, "")
    .replace(/\s+/g, "");
  const tokens = clean.split(".").filter(Boolean);
  if (tokens.length >= 4) {
    const cityTokens = tokens.slice(0, -3);
    return cityTokens
      .map(t =>
        t
          .split("-")
          .map(w => (w ? w[0].toUpperCase() + w.slice(1) : ""))
          .join(" ")
      )
      .join(" ");
  }
  return "";
}

function fitHero(words, maxWidth, measureText) {
  const baseSize = 78;
  const letterSpacing = 1;
  const minSingle = 44;
  const minDual = 38;
  const singleWidth = measureText(words, baseSize, letterSpacing);
  const singleScale = Math.min(1, maxWidth / Math.max(singleWidth, 1));
  if (baseSize * singleScale >= minSingle) {
    return { lines: [words], size: baseSize * singleScale, letterSpacing };
  }

  const tokens = words.trim().split(/\s+/);
  let best = { lines: [words], size: minDual, letterSpacing };
  for (let split = 1; split < tokens.length; split += 1) {
    const first = tokens.slice(0, split).join(" ");
    const second = tokens.slice(split).join(" ");
    const width = Math.max(
      measureText(first, baseSize, letterSpacing),
      measureText(second, baseSize, letterSpacing)
    );
    const size = Math.min(baseSize, (maxWidth / Math.max(width, 1)) * baseSize);
    if (size > best.size) best = { lines: [first, second], size, letterSpacing };
  }
  best.size = Math.max(best.size, minDual);
  return best;
}

function createMinimalistLayout(label, measureText, heroWords) {
  const cityFromCode = formatCityFromCode(label.code || label.url);
  let resolvedCity = String(label.city || label.territory || "").trim();
  let resolvedSection = String(
    label.section !== undefined && label.section !== null ? label.section : label.segment || ""
  ).trim();

  // If section was provided, but city was not, and section matches the code's city prefix, treat it as legacy city
  if (!resolvedCity && resolvedSection && cityFromCode && resolvedSection.toLowerCase() === cityFromCode.toLowerCase() && !label.segment) {
    resolvedCity = resolvedSection;
    resolvedSection = "";
  }
  const city = resolvedCity || cityFromCode;
  const hasCity = !label.omitCity && !!city;
  const hasSection = !label.omitSection && !label.omitSegment && !!resolvedSection;
  const hasTitle = !label.omitTitle && !!String(label.title || "").trim();
  const hasAddress1 = !label.omitAddress1 && !!String(label.address1 || "").trim();
  const hasAddress2 = !label.omitAddress2 && !!String(label.address2 || "").trim();
  const hasHeader = !label.omitHeader;
  const hasFooter = !label.omitFooter;

  const topRule = hasHeader ? { x: 180, y: 28, w: 840, h: 5 } : null;
  const logo = hasHeader ? { w: 284, h: 284 / 4.56 } : null;
  if (logo) {
    logo.x = (SVG_WIDTH - logo.w) / 2;
    logo.y = topRule.y + topRule.h + 18;
  }

  const bracket = { x: 220, w: 760, h: 230, stroke: 3, arm: 22 };
  const textLeft = bracket.x + 30;
  const textRight = bracket.x + bracket.w - 30;
  const textCenter = (textLeft + textRight) / 2;

  const titleFont = 44;
  const sectionFont = 30;
  const cityFont = 34;
  const addressFont = 42;
  const addressStep = Math.round(addressFont * 1.3);

  let titleBaseline = null;
  let sectionBaseline = null;
  let bracketTop;

  const startY = hasHeader ? (logo.y + logo.h) : 16;

  if (hasTitle && hasSection) {
    titleBaseline = startY + 44;
    sectionBaseline = titleBaseline + 40;
    bracketTop = sectionBaseline + 22;
  } else if (hasTitle) {
    titleBaseline = startY + 46;
    bracketTop = titleBaseline + 20;
  } else if (hasSection) {
    sectionBaseline = startY + 42;
    bracketTop = sectionBaseline + 22;
  } else {
    bracketTop = startY + 24;
  }

  const bracketMid = bracketTop + bracket.h / 2;
  const hero = fitHero(heroWords, textRight - textLeft - 40, measureText);
  const heroLineHeight = hero.size * 1.12;

  let heroOneBaseline;
  let heroTwoBaseline;

  if (hero.lines.length === 1) {
    heroOneBaseline = Math.round(bracketMid + hero.size * 0.35);
    heroTwoBaseline = heroOneBaseline;
  } else {
    heroOneBaseline = Math.round(bracketMid - heroLineHeight / 2 + hero.size * 0.35);
    heroTwoBaseline = heroOneBaseline + heroLineHeight;
  }

  const heroOneTop = heroOneBaseline - hero.size * 0.82;
  const cityBaseline = hasCity
    ? Math.max(
        Math.round(bracketTop + 14 + cityFont * 0.82),
        Math.round(heroOneTop - 8 - cityFont * 0.26)
      )
    : null;

  const addressItems = [];
  if (hasAddress1) addressItems.push({ key: "address1", text: label.address1 });
  if (hasAddress2) addressItems.push({ key: "address2", text: label.address2 });

  let address1Baseline = null;
  let address2Baseline = null;
  let address1Text = "";
  let address2Text = "";

  if (addressItems.length === 1) {
    address1Baseline = bracketTop + bracket.h + 52;
    address1Text = addressItems[0].text;
  } else if (addressItems.length >= 2) {
    address1Baseline = bracketTop + bracket.h + 52;
    address2Baseline = address1Baseline + addressStep;
    address1Text = addressItems[0].text;
    address2Text = addressItems[1].text;
  }

  let footer = null;
  let svgHeight;
  if (hasFooter) {
    footer = { x: 180, w: 840, h: 58 };
    if (addressItems.length === 2) {
      footer.y = Math.round(address2Baseline + 30);
    } else if (addressItems.length === 1) {
      footer.y = Math.round(address1Baseline + 32);
    } else {
      footer.y = Math.round(bracketTop + bracket.h + 30);
    }
    svgHeight = footer.y + footer.h + 22;
  } else {
    if (addressItems.length === 2) {
      svgHeight = Math.round(address2Baseline + 40);
    } else if (addressItems.length === 1) {
      svgHeight = Math.round(address1Baseline + 40);
    } else {
      svgHeight = Math.round(bracketTop + bracket.h + 36);
    }
  }

  const cityWidth = hasCity ? measureText(city, cityFont, 0.6) : 0;
  const heroOneWidth = measureText(hero.lines[0], hero.size, hero.letterSpacing);
  const heroTwoWidth = hero.lines.length > 1 ? measureText(hero.lines[1], hero.size, hero.letterSpacing) : 0;
  // Keep the city and first word aligned even when the city is wider.
  const codeLeft = Math.min(textCenter - heroOneWidth / 2, textRight - cityWidth);
  const heroRight = Math.max(
    codeLeft + heroOneWidth,
    hero.lines.length > 1 ? textCenter + heroTwoWidth / 2 : -Infinity
  );
  const slashFont = 30;
  const slashGap = 18;
  const slashWidth = measureText("/", slashFont, 0);
  const slashBaseline = hero.lines.length > 1 ? heroTwoBaseline : heroOneBaseline;
  const slashBox = boxFromMetrics(heroRight + slashGap, slashBaseline, slashWidth, slashFont);

  const cityBox = hasCity ? boxFromMetrics(codeLeft, cityBaseline, cityWidth, cityFont) : null;
  const sectionBox = hasSection ? boxFromMetrics(textCenter - measureText(resolvedSection, sectionFont, 0.4) / 2, sectionBaseline, measureText(resolvedSection, sectionFont, 0.4), sectionFont) : null;

  const boxes = {
    title: hasTitle ? boxFromMetrics(textCenter - measureText(label.title, titleFont, 0.2) / 2, titleBaseline, measureText(label.title, titleFont, 0.2), titleFont) : null,
    section: sectionBox,
    city: cityBox,
    heroOne: boxFromMetrics(codeLeft, heroOneBaseline, heroOneWidth, hero.size),
    heroTwo: hero.lines.length > 1 ? boxFromMetrics(textCenter - heroTwoWidth / 2, heroTwoBaseline, heroTwoWidth, hero.size) : null,
    address1: address1Baseline ? boxFromMetrics(textCenter - measureText(address1Text, addressFont, 0.2) / 2, address1Baseline, measureText(address1Text, addressFont, 0.2), addressFont) : null,
    address2: address2Baseline ? boxFromMetrics(textCenter - measureText(address2Text, addressFont, 0.2) / 2, address2Baseline, measureText(address2Text, addressFont, 0.2), addressFont) : null,
    footer: footer ? boxFromMetrics(SVG_WIDTH / 2 - measureText(FOOTER_TEXT, 30, 0) / 2, footer.y + 39, measureText(FOOTER_TEXT, 30, 0), 30) : null
  };

  const bracketBounds = {
    left: bracket.x + 18,
    right: bracket.x + bracket.w - 18,
    top: bracketTop + 14,
    bottom: bracketTop + bracket.h - 14
  };
  const contentBounds = {
    left: 100,
    right: SVG_WIDTH - 100,
    top: topRule ? topRule.y + topRule.h + 8 : 8,
    bottom: footer ? footer.y - 16 : svgHeight - 16
  };

  const checkInside = (name, box, bounds) => {
    if (!box) return;
    if (box.left < bounds.left || box.right > bounds.right || box.top < bounds.top || box.bottom > bounds.bottom) {
      throw new Error(`Layout overflow for "${name}"`);
    }
  };

  if (boxes.city) checkInside("city", boxes.city, bracketBounds);
  checkInside("hero line 1", boxes.heroOne, bracketBounds);
  if (boxes.heroTwo) checkInside("hero line 2", boxes.heroTwo, bracketBounds);
  if (boxes.title) checkInside("title", boxes.title, contentBounds);
  if (boxes.section) checkInside("section", boxes.section, contentBounds);
  if (boxes.address1) checkInside("address1", boxes.address1, contentBounds);
  if (boxes.address2) checkInside("address2", boxes.address2, contentBounds);
  if (footer && boxes.footer) {
    checkInside("footer", boxes.footer, {
      left: footer.x + 16,
      right: footer.x + footer.w - 16,
      top: footer.y + 4,
      bottom: footer.y + footer.h - 4
    });
  }
  if (boxes.city && boxes.city.bottom + 4 > boxes.heroOne.top) throw new Error("Layout collision: city overlaps hero words");
  if (overlap(slashBox, boxes.heroTwo || boxes.heroOne, 0)) throw new Error("Layout collision: closing slash overlaps words");

  const allText = [boxes.title, boxes.section, boxes.city, boxes.heroOne, boxes.heroTwo, boxes.address1, boxes.address2, boxes.footer].filter(Boolean);
  for (let i = 0; i < allText.length; i += 1) {
    for (let j = i + 1; j < allText.length; j += 1) {
      if (overlap(allText[i], allText[j], 2)) throw new Error(`Text overlap detected between blocks ${i} and ${j}`);
    }
  }
  if (logo && topRule && logo.y - (topRule.y + topRule.h) < 12) throw new Error("Logo must keep minimum gap under top rule");

  return {
    variant: "minimalist",
    canvasWidth: SVG_WIDTH,
    hasTitle,
    hasSection,
    hasCity,
    hasAddress1: !!address1Text,
    hasAddress2: !!address2Text,
    hasHeader,
    hasFooter,
    sectionText: resolvedSection,
    cityText: city,
    address1Text,
    address2Text,
    heroWords,
    hero,
    topRule,
    logo,
    bracket: { ...bracket, top: bracketTop },
    textLeft: codeLeft,
    textCenter,
    titleBaseline,
    sectionBaseline,
    cityBaseline,
    heroOneBaseline,
    heroTwoBaseline,
    address1Baseline,
    address2Baseline,
    footer,
    svgHeight,
    citySlashX: cityBox ? cityBox.left - 20 : textLeft - 20,
    heroSlashX: slashBox.left,
    // Aliases for backward compatibility
    hasSegment: hasSection,
    segmentBaseline: sectionBaseline,
    segmentText: resolvedSection,
    sectionSlashX: cityBox ? cityBox.left - 20 : textLeft - 20
  };
}

function createCodeLayout(label, measureText, heroWords) {
  const cityFromCode = formatCityFromCode(label.code || label.url);
  let resolvedCity = String(label.city || label.territory || "").trim();
  let resolvedSection = String(
    label.section !== undefined && label.section !== null ? label.section : label.segment || ""
  ).trim();

  if (!resolvedCity && resolvedSection && cityFromCode && resolvedSection.toLowerCase() === cityFromCode.toLowerCase() && !label.segment) {
    resolvedCity = resolvedSection;
    resolvedSection = "";
  }
  const city = resolvedCity || cityFromCode;
  const hasCity = !label.omitCity && !!city;
  const canvasWidth = 760;
  const canvasHeight = 520;
  const bracket = { x: 76, top: 90, w: 608, h: 360, stroke: 3, arm: 22 };
  const textLeft = bracket.x + 30;
  const textRight = bracket.x + bracket.w - 30;
  const textCenter = (textLeft + textRight) / 2;
  const cityFont = 34;

  const hero = fitHero(heroWords, textRight - textLeft - 36, measureText);
  const bracketMid = bracket.top + bracket.h / 2;
  const heroLineHeight = hero.size * 1.12;

  let heroOneBaseline;
  let heroTwoBaseline;

  if (hero.lines.length === 1) {
    heroOneBaseline = Math.round(bracketMid + hero.size * 0.35);
    heroTwoBaseline = heroOneBaseline;
  } else {
    heroOneBaseline = Math.round(bracketMid - heroLineHeight / 2 + hero.size * 0.35);
    heroTwoBaseline = heroOneBaseline + heroLineHeight;
  }

  const heroOneTop = heroOneBaseline - hero.size * 0.82;
  const cityBaseline = hasCity
    ? Math.max(
        Math.round(bracket.top + 14 + cityFont * 0.82),
        Math.round(heroOneTop - 8 - cityFont * 0.26)
      )
    : null;

  const cityWidth = hasCity ? measureText(city, cityFont, 0.6) : 0;
  const heroOneWidth = measureText(hero.lines[0], hero.size, hero.letterSpacing);
  const heroTwoWidth = hero.lines.length > 1 ? measureText(hero.lines[1], hero.size, hero.letterSpacing) : 0;
  // Keep the city and first word aligned even when the city is wider.
  const codeLeft = Math.min(textCenter - heroOneWidth / 2, textRight - cityWidth);
  const heroRight = Math.max(
    codeLeft + heroOneWidth,
    hero.lines.length > 1 ? textCenter + heroTwoWidth / 2 : -Infinity
  );
  const slashFont = 30;
  const slashGap = 18;
  const slashWidth = measureText("/", slashFont, 0);
  const slashBaseline = hero.lines.length > 1 ? heroTwoBaseline : heroOneBaseline;
  const slashBox = boxFromMetrics(heroRight + slashGap, slashBaseline, slashWidth, slashFont);

  const cityBox = hasCity ? boxFromMetrics(codeLeft, cityBaseline, cityWidth, cityFont) : null;

  const boxes = {
    city: cityBox,
    heroOne: boxFromMetrics(codeLeft, heroOneBaseline, heroOneWidth, hero.size),
    heroTwo: hero.lines.length > 1 ? boxFromMetrics(textCenter - heroTwoWidth / 2, heroTwoBaseline, heroTwoWidth, hero.size) : null
  };

  const bracketBounds = {
    left: bracket.x + 18,
    right: bracket.x + bracket.w - 18,
    top: bracket.top + 14,
    bottom: bracket.top + bracket.h - 14
  };
  const checkInside = (name, box, bounds) => {
    if (!box) return;
    if (box.left < bounds.left || box.right > bounds.right || box.top < bounds.top || box.bottom > bounds.bottom) {
      throw new Error(`Layout overflow for "${name}"`);
    }
  };
  if (boxes.city) checkInside("city", boxes.city, bracketBounds);
  checkInside("hero line 1", boxes.heroOne, bracketBounds);
  if (boxes.heroTwo) checkInside("hero line 2", boxes.heroTwo, bracketBounds);
  if (boxes.city && boxes.city.bottom + 4 > boxes.heroOne.top) throw new Error("Layout collision: city overlaps hero words");
  if (overlap(slashBox, boxes.heroTwo || boxes.heroOne, 0)) throw new Error("Layout collision: closing slash overlaps words");

  const allText = [boxes.city, boxes.heroOne, boxes.heroTwo].filter(Boolean);
  for (let i = 0; i < allText.length; i += 1) {
    for (let j = i + 1; j < allText.length; j += 1) {
      if (overlap(allText[i], allText[j], 2)) throw new Error(`Text overlap detected between blocks ${i} and ${j}`);
    }
  }

  return {
    variant: "code",
    canvasWidth,
    hasTitle: false,
    hasSection: false,
    hasCity,
    hasAddress1: false,
    hasAddress2: false,
    sectionText: "",
    cityText: city,
    address1Text: "",
    address2Text: "",
    heroWords,
    hero,
    topRule: null,
    logo: null,
    bracket,
    textLeft: codeLeft,
    textCenter,
    titleBaseline: null,
    sectionBaseline: null,
    cityBaseline,
    heroOneBaseline,
    heroTwoBaseline,
    address1Baseline: null,
    address2Baseline: null,
    footer: null,
    svgHeight: canvasHeight,
    citySlashX: cityBox ? cityBox.left - 20 : textLeft - 20,
    heroSlashX: slashBox.left,
    // Aliases for backward compatibility
    hasSegment: false,
    segmentBaseline: null,
    segmentText: "",
    sectionSlashX: cityBox ? cityBox.left - 20 : textLeft - 20
  };
}

export function createLabelLayout(label, measureText, variant = "minimalist") {
  const heroWords = parseCodeWords(label.code || label.url);
  if (!heroWords) throw new Error(`Label "${label.slug ?? "unknown"}" has invalid code`);
  if (variant === "code") return createCodeLayout(label, measureText, heroWords);
  return createMinimalistLayout(label, measureText, heroWords);
}
