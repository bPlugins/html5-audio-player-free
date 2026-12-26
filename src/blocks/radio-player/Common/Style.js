import { useState, useEffect } from 'react';
import { isSafeId } from '../../../utils/playerData';
import { cssValue } from '../../../utils/cleanStyle';

import { getBorderCSS, getColorsCSS, isValidCSS } from './../../../../../bpl-tools/utils/getCSS';
import { typoCSS } from './typoCSS';

const Style = ({ attributes, id }) => {
  const { primaryColor, styles, radius, width, align, alignment } = attributes;
  const [CSS, setCSS] = useState();
  const { playIcon, title, statusText, background, progressbarColor, iconColor, radioIconColor, 
    secondaryBackground, border, subtitle, track } = styles;
  
  // Fonts are never loaded from Google here (WordPress.org rule); a saved font family still applies if the site has it.
  useEffect(() => {
    const CSS = `
    ${typoCSS(`#${id} .h5ap-title`, title?.typography || {})}
    ${typoCSS(`#${id} .h5ap-subtitle`, subtitle?.typography || {})}
    ${typoCSS(`#${id} [data-plyr=current-track]`, track?.typography || {})}
    #${id}{
      display: flex;
      justify-content: ${cssValue(alignment)};
      --h5ap-radio-primary-color: ${cssValue(primaryColor)};
      --h5ap-radio-icon-color: ${cssValue(radioIconColor)};
      --h5ap-radio-progress-color: ${cssValue(progressbarColor)};
      --h5ap-radio-icons-color: ${cssValue(iconColor)};
    }
    #${id} .h5ap-play-icon {
      ${getColorsCSS(playIcon)}
    }
    #${id} .h5ap-status-text {
      ${getColorsCSS(statusText)}
    }

    #${id} .h5ap-title, #${id} .h5ap-subtitle  {
      color: ${cssValue(title?.color)}
    }
    
    #${id} [data-plyr=current-track] {
      ${isValidCSS('color', track?.color)}
    }
   
    #${id} .h5ap-radio-wrapper{
      width: ${cssValue(width)};
    }
    #${id} .h5ap-secondary-container {
      ${isValidCSS('background', secondaryBackground)}
    }
    
    #${id} .h5ap-skin_container {
      ${isValidCSS('background', background)}
      ${getBorderCSS(border)}
    }
     
    #${id} .h5ap-radius{
      border-radius: ${cssValue(radius)}
    }
    
    `.replace(/\s+/g, " ").trim();

    setCSS(CSS);

  }, [width, background, radius, id, secondaryBackground, primaryColor, align, alignment, radioIconColor, styles]);

  // The id goes into a CSS selector: an id with any other characters gets no CSS.
  return isSafeId(id) ? <style>{CSS}</style> : null;
};

export default Style;
