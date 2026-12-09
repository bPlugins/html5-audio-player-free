import { isValidCSS } from './../../../../../bpl-tools/utils/getCSS';
import { sanitizeCSSValue } from './../../../../../bpl-tools/utils/common';
import { tabBreakpoint, mobileBreakpoint } from './../../../../../bpl-tools/utils/data';

const withUnit = (size) => {
  const value = String(size ?? '');
  if (['px', 'em', 'rem', '%', 'vh', 'vw'].some((unit) => value.endsWith(unit))) {
    return value;
  }
  return typeof size === 'number' ? `${value}px` : '';
};

/**
 * Typography CSS for the radio player (size, weight, style, case, decoration, line height, letter spacing).
 * Same output as bpl-tools getTypoCSS().styles, but it never builds a Google Fonts link:
 * a saved font family is used only if the site already has that font.
 */
export const typoCSS = (selector, typo) => {
  const { fontFamily = 'Default', fontCategory = 'sans-serif', fontWeight, fontSize = {}, fontStyle, textTransform, textDecoration, lineHeight, letterSpace } = typo || {};
  const desktop = fontSize?.desktop || fontSize;
  const tablet = fontSize?.tablet || desktop;
  const mobile = fontSize?.mobile || tablet;
  const family = !fontFamily || fontFamily === 'Default' ? '' : `font-family: '${sanitizeCSSValue(fontFamily).replace(/['"]/g, '')}', ${sanitizeCSSValue(fontCategory)};`;

  return `${selector}{
    ${family}
    ${isValidCSS('font-weight', fontWeight)}
    ${isValidCSS('font-size', withUnit(desktop))}
    ${isValidCSS('font-style', fontStyle)}
    ${isValidCSS('text-transform', textTransform)}
    ${isValidCSS('text-decoration', textDecoration)}
    ${isValidCSS('line-height', lineHeight)}
    ${isValidCSS('letter-spacing', letterSpace)}
  }
  ${tabBreakpoint} { ${selector}{ ${isValidCSS('font-size', withUnit(tablet))} } }
  ${mobileBreakpoint} { ${selector}{ ${isValidCSS('font-size', withUnit(mobile))} } }`;
};
