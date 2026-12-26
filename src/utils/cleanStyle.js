// The same rules as h5ap_clean_style_attributes() and Transcript::sanitize_color() in PHP, for the editor and the
// front-end scripts. A block's colours, sizes and alignment are written into a <style> tag, so a value must not be
// able to end the CSS rule and add its own, or make the browser load an outside file. Such a value is emptied, and
// the block uses its default. Normal values (colours, gradients, sizes, CSS variables) are kept as they are, and the
// saved post content is not changed.

const STYLE_KEY = /color|background|^bg$|gradient|width|radius|height|padding|margin|size|border|align|font|letter|lineHeight|textTransform|textDecoration/i;
const BREAKS_OUT = /[;{}<>\\]|\/\*|@import/i;
const LOADS_FILE = /(?:url|image|image-set|cross-fade|element|expression|paint|src)\s*\(|javascript:/i;

export const isUnsafeCSSValue = (value) => typeof value === 'string' && (BREAKS_OUT.test(value) || LOADS_FILE.test(value));

const isObject = (value) => value !== null && typeof value === 'object';

/**
 * A copy of the attributes in which every unsafe style value is ''. Returns the same object when nothing changes,
 * so React sees no new props. Values inside a style key (a list, or an object such as a border) are checked too.
 */
export const cleanStyleAttributes = (attributes, inStyle = false) => {
  if (!isObject(attributes)) {
    return attributes;
  }
  let changed = false;
  const copy = Array.isArray(attributes) ? [...attributes] : { ...attributes };
  Object.keys(copy).forEach((key) => {
    const value = copy[key];
    const isStyle = inStyle || STYLE_KEY.test(key);
    if (isObject(value)) {
      const cleaned = cleanStyleAttributes(value, isStyle);
      if (cleaned !== value) {
        copy[key] = cleaned;
        changed = true;
      }
    } else if (isStyle && isUnsafeCSSValue(value)) {
      copy[key] = '';
      changed = true;
    }
  });
  return changed ? copy : attributes;
};

/**
 * One value for a CSS declaration: a number or a safe string, otherwise ''.
 */
export const cssValue = (value) => {
  if (typeof value === 'number') {
    return Number.isFinite(value) ? String(value) : '';
  }
  return typeof value === 'string' && !isUnsafeCSSValue(value) ? value : '';
};

/**
 * A transcript colour: #hex, rgb[a]() / hsl[a]() with numbers only, or transparent; otherwise ''.
 */
export const cleanTranscriptColor = (value) => {
  const color = typeof value === 'string' ? value.trim() : '';
  if (/^#([0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/i.test(color) || /^(rgba?|hsla?)\(\s*[0-9.,%\s/]+\)$/i.test(color) || color.toLowerCase() === 'transparent') {
    return color;
  }
  return '';
};
