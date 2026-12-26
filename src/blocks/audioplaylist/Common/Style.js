import { useEffect, useState } from 'react';
import { isSafeId } from '../../../utils/playerData';
import { cssValue } from '../../../utils/cleanStyle';

const Style = ({ attributes, id }) => {
  const { primaryColor, hoverColor, textColor, bgColor, radius, width, alignment } = attributes;
  const [CSS, setCSS] = useState("");

  useEffect(() => {
    const mainColor = cssValue(primaryColor) || '#00b2ff';
    const CSS = `#${id}{
      --theme-skin-wave-color: ${mainColor};
      --plyr-color-main: ${mainColor};
      display: flex;
      justify-content:${cssValue(alignment) || 'left'};
      width: 100%;
    }
    #${id} .plyr, 
    #${id} .h5ap_playlist,
    #${id} .h5ap-skin_playlist1,
    #${id} .flat-black-player-container{ 
      width: ${cssValue(width) || '100%'};
      max-width: 100%;
      box-sizing: border-box;
    }
    #${id} .h5ap-skin_playlist1 {
      --theme-skin-wave-color: ${mainColor};
      --plyr-color-main: ${mainColor};
      background-color: ${cssValue(bgColor) || '#18181b'} !important;
      border-radius: ${cssValue(radius) || '16px'} !important;
      color: ${cssValue(textColor) || '#ffffff'} !important;
    }
    #${id} .plyr,
    #${id} .plyr-wrapper,
    #${id} .plyr__controls {
      background: transparent !important;
      color: ${cssValue(textColor) || '#ffffff'} !important;
    }
    #${id} .plyr {
      --theme-skin-wave-color: ${mainColor};
      --plyr-color-main: ${mainColor};
      color: ${cssValue(textColor) || '#ffffff'} !important;
    }
    #${id} [data-plyr="playlist-title"] {
      color: ${cssValue(textColor) || '#ffffff'} !important;
    }
    #${id} [data-plyr="playlist-artist"] {
      color: ${cssValue(textColor) || 'rgba(255,255,255,0.7)'} !important;
    }
    #${id} .h5ap-podcast-date {
      color: ${cssValue(textColor) || 'rgba(255,255,255,0.6)'} !important;
    }
    #${id} .h5ap-podcast-desc-text {
      color: ${cssValue(textColor) || 'rgba(255,255,255,0.75)'} !important;
    }
    #${id} .plyr__time {
      color: ${cssValue(textColor) || '#ffffff'} !important;
    }
    #${id} .plyr__control {
      color: ${cssValue(textColor) || '#ffffff'} !important;
    }
    #${id} .h5ap-show-more-btn {
      color: ${mainColor} !important;
    }
    #${id} .h5ap-subscribe-btn {
      background-color: ${mainColor} !important;
      color: #ffffff !important;
    }
    #${id} input[type=range],
    #${id} .plyr__progress input[type=range],
    #${id} input[type=range][data-plyr="seek"],
    #${id} .plyr--full-ui input[type=range] {
      outline: none !important;
      box-shadow: none !important;
      border: none !important;
    }
    #${id} input[type=range]:focus,
    #${id} input[type=range]:focus-visible,
    #${id} input[type=range]:active {
      outline: none !important;
      box-shadow: none !important;
      border: none !important;
    }
    `;

    setCSS(CSS);
  }, [width, bgColor, radius, id, hoverColor, primaryColor, alignment, textColor]);

  // The id goes into a CSS selector: an id with any other characters gets no CSS.
  return isSafeId(id) ? <style>{CSS}</style> : null;
};

export default Style;
