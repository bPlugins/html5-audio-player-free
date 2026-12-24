import toHHMMSS from "../../utils/toHHMMSS";
import { startAutoplay } from '../../utils/autoplay';
import handleWave from "../../blocks/audioplayer/Common/players/wave/handleWave";
import bindExtraSeekButtons from "../../utils/bindExtraSeekButtons";
import trackPlayer from "../../utils/h5apAnalytics";
import { escHTML, escURL } from "../../utils/escape";
import safeSeconds from "../../utils/safeSeconds";

// Control names Plyr builds itself; anything else in a saved list is dropped.
const PLYR_CONTROLS = ["play-large", "restart", "rewind", "play", "fast-forward", "progress", "current-time", "duration", "mute", "volume", "captions", "settings", "pip", "airplay", "download", "fullscreen"];
const DEFAULT_CONTROLS = ["play", "progress", "current-time", "duration", "mute", "volume", "settings"];

class H5AP {
  audioPlayer(audioPlayer, options) {
    const $ = jQuery;
    const otherControls = {
      repeat: true,
    };
    options.i18n = {};
    if (typeof h5ap_i18n != "undefined") {
      options.i18n = h5ap_i18n;
    }
    let { controls, i18n, title, artist, poster, muted, autoplay, source, skin, disableDownload, fusionDownload, color, background, repeat, primaryColor, waveType, preload } = options;
    const seekTime = safeSeconds(options.seekTime, 10);
    const startTime = safeSeconds(options.startTime, 0, 86400);
    // A list of control names only: Plyr would insert a string of HTML as it is. The skins below build their own.
    controls = Array.isArray(controls) ? controls.filter((name) => PLYR_CONTROLS.includes(name)) : DEFAULT_CONTROLS;

    // Google Drive proxy: googleapis.com/drive, drive.google.com, docs.google.com URLs cannot be streamed directly in the browser
    // due to CORS/Range-request limitations. Route them through the WordPress proxy endpoint.
    // NOTE: We must also update the <audio src=""> attribute directly because Plyr reads the
    // existing DOM attribute (set by PHP at render time), not the JS `source` variable.
    if (source && typeof source === 'string' && (source.includes('googleapis.com/drive') || source.includes('docs.google.com/uc') || source.includes('drive.google.com/uc') || source.includes('drive.google.com/file/d/'))) {
      const ajaxUrl = (window.h5apPlayer && window.h5apPlayer.ajaxUrl) ? window.h5apPlayer.ajaxUrl : '';
      if (ajaxUrl) {
        // Convert standard Google Drive link to direct download link first
        if ((source.includes('drive.google.com') || source.includes('docs.google.com')) && !source.includes('/uc')) {
          let fileId = '';
          const fileDMatch = source.match(/\/file\/d\/([a-zA-Z0-9_-]+)/);
          if (fileDMatch) {
            fileId = fileDMatch[1];
          } else {
            const idParamMatch = source.match(/[?&]id=([a-zA-Z0-9_-]+)/);
            if (idParamMatch) {
              fileId = idParamMatch[1];
            }
          }
          if (fileId) {
            source = 'https://docs.google.com/uc?export=download&id=' + fileId;
          }
        }
        source = ajaxUrl + '?action=h5ap_gdrive_proxy&url=' + encodeURIComponent(source);
        // Update the <audio> element src BEFORE Plyr initializes so it uses the proxy URL
        $(audioPlayer).find('audio').attr('src', source);
      }
    }

    if (skin === "default" && disableDownload === false) {
      otherControls.download = true;
    }

    if (skin === "fusion" && fusionDownload === true) {
      otherControls.download = true;
    }

    //initialize skin
    if (skin === "fusion") {
      controls = this.skinFusion(poster, title, source, otherControls);
    }

    if (skin === "wave") {
      controls = this.skinWave(poster, title, artist, background, color);
    }

    if (skin === "stamp") {
      controls = this.skinStamp();
    }

    //remove focus
    $(".h5ap-skin_default .plyr__control").on("focus", function () {
      setTimeout(() => {
        this.blur();
      }, 1000);
    });

    const isMuted = muted === "true" || muted === true;
    const effectiveMuted = isMuted || !!autoplay;

    //initialize player
    if (Array.isArray(controls)) {
      const standardOrder = ['restart', 'rewind', 'play', 'fast-forward', 'progress', 'current-time', 'duration', 'mute', 'volume', 'settings', 'download'];
      controls.sort((a, b) => {
        const indexA = standardOrder.indexOf(a);
        const indexB = standardOrder.indexOf(b);
        if (indexA !== -1 && indexB !== -1) return indexA - indexB;
        return 0;
      });
    }

    const audioDOM = $(audioPlayer).find("audio")[0];
    // Plyr merges options from this attribute (icon sprite URL, controls HTML); use only the options set here.
    if (audioDOM) {
      audioDOM.removeAttribute("data-plyr-config");
    }
    const effectivePreload = preload || (audioDOM ? audioDOM.getAttribute("preload") : null) || "metadata";

    const player = new Plyr($(audioPlayer).find("audio"), {
      controls,
      i18n,
      seekTime,
      loop: {
        active: repeat,
      },
      muted: effectiveMuted,
      storage: { enabled: false },
      autoplay,
      speed: { selected: 1, options: h5apPlayer?.speed ? h5apPlayer.speed.map(Number) : [0.5, 1, 1.5, 2] },
    });
    bindExtraSeekButtons(player);
    // Widgets like Elementor Simple put the file in a <source> tag instead of the options, so fall back to the element.
    const mediaSrc = () => {
      const el = player.media || audioDOM;
      if (!el) return "";
      const sourceTag = el.querySelector ? el.querySelector("source") : null;
      return el.currentSrc || el.getAttribute("src") || (sourceTag ? sourceTag.getAttribute("src") : "") || "";
    };
    trackPlayer(player, () => ({ src: (typeof source === "string" && source) || mediaSrc(), title }), { surface: 'elementor' });

    const setDurationText = (dur) => {
      const $durEl = $(audioPlayer).find(".plyr__time--duration");
      if ($durEl.length > 0) {
        if (dur && !isNaN(dur) && dur > 0) {
          $durEl.text(toHHMMSS(dur));
        } else {
          $durEl.text("00:00");
        }
      }
    };

    const updateDuration = () => {
      const audioDOMEl = $(audioPlayer).find("audio")[0];
      const dur = player.duration || (audioDOMEl && audioDOMEl.duration);
      setDurationText(dur);
    };

    player.on("ready", updateDuration);
    player.on("loadedmetadata", updateDuration);
    player.on("canplay", updateDuration);
    player.on("durationchange", updateDuration);

    if (audioDOM) {
      audioDOM.setAttribute("preload", effectivePreload);
      audioDOM.addEventListener("loadedmetadata", updateDuration);
      audioDOM.addEventListener("canplay", updateDuration);
      audioDOM.addEventListener("durationchange", updateDuration);
      audioDOM.addEventListener("loadeddata", updateDuration);
      if (audioDOM.readyState >= 1) {
        updateDuration();
      } else if (effectivePreload !== 'none') {
        try { audioDOM.load(); } catch (e) { }
      }
    }

    const isPreloadNone = effectivePreload === 'none';
    if (!isPreloadNone && source && typeof source === 'string' && source.trim() !== '') {
      const tempAudio = new Audio();
      tempAudio.preload = "metadata";
      const handleLoaded = () => {
        if (tempAudio.duration && !isNaN(tempAudio.duration) && tempAudio.duration > 0) {
          setDurationText(tempAudio.duration);
        }
      };
      tempAudio.addEventListener("loadedmetadata", handleLoaded);
      tempAudio.addEventListener("durationchange", handleLoaded);
      tempAudio.addEventListener("canplay", handleLoaded);
      tempAudio.addEventListener("loadeddata", handleLoaded);
      tempAudio.src = source;
      if (tempAudio.readyState >= 1) {
        handleLoaded();
      }
    } else {
      updateDuration();
    }

    player.on("ready", function () {
      const currentTime = parseInt(startTime);
      player.currentTime = currentTime;
      const interval = setInterval(() => {
        if (currentTime > player.currentTime) {
          player.currentTime = currentTime;
        } else {
          clearInterval(interval);
        }
      }, 50);
    });

    if (skin != "default") {
      player.speed = 1;
    }

    if (autoplay) {
      startAutoplay(player);
    }

    if (skin === "wave" && player) {
      this.wave(audioPlayer, player, primaryColor, background, waveType, source);
    }

    //apply stamp player style
    if (options.skin === "stamp" && color != "") {
      $(audioPlayer).find(".h5ap-StampAudioPlayerSkin button svg").css("fill", color);
      $(audioPlayer).find(".h5ap-StampAudioPlayerSkin .h5ap-extraOptions .h5ap-audioTitle").css("color", color);
      $(audioPlayer).find(".h5ap-StampAudioPlayerSkin .h5ap-mainOptions .h5ap-controls .h5ap-audioProgressView .h5ap-progressWrap .h5ap-currentTime").css("color", color);
      $(audioPlayer).find(".h5ap-StampAudioPlayerSkin .h5ap-mainOptions .h5ap-controls .h5ap-audioProgressView .h5ap-progressWrap .h5ap-totalTime").css("color", color);
      $(audioPlayer).find(".h5ap-StampAudioPlayerSkin .h5ap-mainOptions .h5ap-controls .h5ap-playPauseAudio").css("border-color", color);
      $(audioPlayer).find(".h5ap-audioTitle").text(title);
    }

    // responsive design if container width less than 500px
    if ($(audioPlayer).width() < 500 && skin === "fusion") {
      $(audioPlayer).addClass("h5ap-skinFusionMobile");
    }

    //dynamic repeat button
    $(audioPlayer)
      .find('[data-plyr="repeat"]')
      .on("click", function () {
        $(this).attr("data-active", $(this).attr("data-active") === "true" ? "false" : "true");
      });
    if (repeat === true) {
      $(audioPlayer).find('[data-plyr="repeat"]').attr("data-active", "true");
    }

    player.on("ended", function () {
      const repeat = $(audioPlayer).find('[data-plyr="repeat"]').attr("data-active");
      if (repeat === "true") {
        player.play();
      }
    });

    //dynamic repeat button for playlist
    $(audioPlayer)
      .find('[data-plyr="playlist"]')
      .on("click", function () {
        $(this).attr("data-active", $(this).attr("data-active") === "true" ? "false" : "true");
      });

    player.on("ready", function () {
      const loadingPlaceholder = player.elements.container?.nextElementSibling;
      if (loadingPlaceholder && loadingPlaceholder.classList.contains("h5ap_lp")) {
        loadingPlaceholder.style.display = "none";
      }

      const container = player.elements.container;
      if (container) {
        const muteBtn = container.querySelector('button[data-plyr="mute"]');
        if (muteBtn && !muteBtn.getAttribute('aria-label')) {
          muteBtn.setAttribute('aria-label', 'Mute');
        }
        const rewindBtn = container.querySelector('button[data-plyr="rewind"]');
        if (rewindBtn && !rewindBtn.getAttribute('aria-label')) {
          rewindBtn.setAttribute('aria-label', `Rewind ${seekTime || 10}s`);
        }
        const ffBtn = container.querySelector('button[data-plyr="fast-forward"]');
        if (ffBtn && !ffBtn.getAttribute('aria-label')) {
          ffBtn.setAttribute('aria-label', `Forward ${seekTime || 10}s`);
        }
      }
    });
  }

  /**
   *
   * @param {String} poster
   * @param {String} title
   * @param {URL} source
   * @param {Object} otherControls
   * @returns Fusion Skin
   */
  skinFusion(poster = null, title = null, source = null, otherControls = { download: false }) {
    const download =
      otherControls?.download === true
        ? `<a class="plyr__controls__item plyr__control plyr__download" href="${escURL(source)}" target="_blank" download data-plyr="download">
          <svg aria-hidden="true" focusable="false">
            <use xlink:href="#plyr-download"></use>
          </svg>
          <span class="plyr__sr-only">Download</span>
        </a>`
        : "";
    const repeat =
      otherControls?.repeat === true
        ? `<button type="button" data-active="false" class="plyr__control" aria-label="Repeat" title="Repeat" data-plyr="repeat"><svg class="h5ap-icon" aria-hidden="true" focusable="false">
        <use xlink:href="#h5ap-exchange"></use></svg></button>`
        : "";
    const playlist = otherControls?.playlist === true ? `<button type="button" class="plyr__control" data-active="true" aria-label="Playlist" title="Playlist" data-plyr="playlist"><span class="dashicons dashicons-playlist-audio" aria-hidden="true"></span></button>` : "";
    return `<div class="plyr__controls h5ap-radius">
    <div class="plyr__controls h5ap-rewind_play_fastforward">
    <img class="h5ap-thumbnails" src="${escURL(poster)}" alt="${String(title || 'Audio thumbnail').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;')}">
    <div class="plyr__controls">
    <button type="button" class="plyr__control" aria-label="Rewind {seektime}s" title="Rewind {seektime}s" data-plyr="rewind">
      <svg role="presentation"><use xlink:href="#plyr-rewind"></use></svg>
      <span class="plyr__tooltip" role="tooltip">Rewind {seektime}s</span>
    </button>
    <button type="button" class="plyr__control" aria-label="Play, {title}" data-plyr="play">
      <svg class="icon--pressed" role="presentation"><use xlink:href="#plyr-pause"></use></svg>
      <svg class="icon--not-pressed" role="presentation"><use xlink:href="#plyr-play"></use></svg>
      <span class="label--pressed plyr__tooltip" role="tooltip">Pause</span>
      <span class="label--not-pressed plyr__tooltip" role="tooltip">Play</span>
    </button>
    <button type="button" class="plyr__control" aria-label="Forward {seektime}s" title="Forward {seektime}s" data-plyr="fast-forward">
      <svg role="presentation"><use xlink:href="#plyr-fast-forward"></use></svg>
      <span class="plyr__tooltip" role="tooltip">Forward {seektime}s</span>
    </button>
    </div>
    </div>
    <div class="h5ap-infos">
      <div class="h5ap-title">
        <h3>${escHTML(title)}</h3>
    </div>
        <div class="h5ap-time_progress">
        <div class="plyr__time plyr__time--current" aria-label="Current time">00:00</div>
        <div class="plyr__progress">
          <input data-plyr="seek" type="range" min="0" max="100" step="0.01" value="0" aria-label="Seek">
          <progress class="plyr__progress__buffer" min="0" max="100" value="0">% buffered</progress>
          <span role="tooltip" class="plyr__tooltip">00:00</span>
        </div>
        <div class="plyr__time plyr__time--duration" aria-label="Duration">00:00</div>
        </div>
      </div>
    <div class="h5ap-other_controls">
      <div class="h5ap-extra_controls">
        ${download}
        ${repeat}
        ${playlist}
      </div>
      <div class="h5ap-volume_controls">
      <button type="button" class="plyr__control" aria-label="Mute" data-plyr="mute">
          <svg class="icon--pressed" role="presentation"><use xlink:href="#plyr-muted"></use></svg>
          <svg class="icon--not-pressed" role="presentation"><use xlink:href="#plyr-volume"></use></svg>
          <span class="label--pressed plyr__tooltip" role="tooltip">Unmute</span>
          <span class="label--not-pressed plyr__tooltip" role="tooltip">Mute</span>
      </button>
      <div class="plyr__volume">
          <input data-plyr="volume" type="range" min="0" max="1" step="0.05" value="1" autocomplete="off" aria-label="Volume">
      </div>
      </div>
    </div>
  </div>`;
  }

  skinStamp() {
    return `<div class="h5ap-StampAudioPlayerSkin h5ap-radius">
     <button type="button" class="h5ap-muteUnmute plyr__control" aria-label="Mute" data-plyr="mute"><svg class="icon--pressed" aria-hidden="true" focusable="false"><use xlink:href="#plyr-muted"></use></svg><svg class="icon--not-pressed" aria-hidden="true" focusable="false"><use xlink:href="#plyr-volume"></use></svg></button>
     <div class="h5ap-extraOptions">
     <h3 class="h5ap-audioTitle">Audio Title</h3>

     <div class="h5ap-audioSound">
     <input data-plyr="volume" type="range" name="sound" id="audioRange" value=".5" min="0" max="1" step="0.001" />
      </div>
      </div>

     <div class="h5ap-mainOptions">
     <button class="h5ap-leftAudio plyr__controls__item plyr__control" aria-label="Rewind {seektime}s" title="Rewind {seektime}s" data-plyr="rewind"><svg aria-hidden="true" focusable="false"><use xlink:href="#plyr-rewind"></use></svg></button>

     <div class="h5ap-controls">
     <div class="h5ap-play_forward_rewind">
      <button class="plyr__controls__item plyr__control" aria-label="Rewind {seektime}s" title="Rewind {seektime}s" data-plyr="rewind"><svg aria-hidden="true" focusable="false"><use xlink:href="#plyr-rewind"></use></svg></button>
      <button class="plyr__controls__item plyr__control h5ap-playPauseAudio" type="button" data-plyr="play" aria-label="Play"><svg class="icon--pressed" aria-hidden="true" focusable="false"><use xlink:href="#plyr-pause"></use></svg><svg class="icon--not-pressed" aria-hidden="true" focusable="false"><use xlink:href="#plyr-play"></use></svg></button>
      <button class="plyr__controls__item plyr__control" aria-label="Forward {seektime}s" title="Forward {seektime}s" data-plyr="fast-forward"><svg aria-hidden="true" focusable="false"><use xlink:href="#plyr-fast-forward"></use></svg></button>
     </div>

     <div class="h5ap-audioProgressView">
      <div class="h5ap-progressWrap">
      <span class="h5ap-currentTime plyr__time--current">00:00</span>
      <div class="plyr__controls__item plyr__progress__container"><div class="plyr__progress"><input data-plyr="seek" type="range" min="0" max="100" step="0.01" value="0" autocomplete="off" role="slider" aria-label="Seek" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="plyr-seek-7930" aria-valuetext="00:00 of 03:05" seek-value="14.901800327332243" style="--value:0%;"><progress class="plyr__progress__buffer" min="0" max="100" value="0" role="progressbar" aria-hidden="true">% buffered</progress><span class="plyr__tooltip" style="left: 11.2357%;">00:20</span></div></div>
      <span class="h5ap-totalTime plyr__time--duration">00:00</span>
        </div>
        </div>
      </div>

     <button class="h5ap-rightAudio plyr__controls__item plyr__control" aria-label="Forward {seektime}s" title="Forward {seektime}s" data-plyr="fast-forward"><svg aria-hidden="true" focusable="false"><use xlink:href="#plyr-fast-forward"></use></svg></button>
      </div>
      </div>`;
  }

  skinWave(poster = "", title = "", author = "") {
    return `<div class="h5ap-wave h5ap-radius">
      <div class="h5ap-thumb">
        <img src="${escURL(poster)}" />
      </div>
      <div class="h5ap-info-wave">
        <div class="h5ap-wave">
          <canvas id="wave-canvas"></canvas>
          <div class="plyr__time plyr__time--current" aria-label="Current time">00:00</div>
          <div class="plyr__time plyr__time--duration" aria-label="Duration">00:00</div>
        </div>
        <div class="h5ap-info">
          <div class="h5ap-play">
            <button type="button" class="plyr__control" aria-label="Play, {title}" data-plyr="play">
              <svg class="icon--pressed" role="presentation"><use xlink:href="#plyr-pause"></use></svg>
              <svg class="icon--not-pressed" role="presentation"><use xlink:href="#plyr-play"></use></svg>
              <span class="label--pressed plyr__tooltip" role="tooltip">Pause</span>
              <span class="label--not-pressed plyr__tooltip" role="tooltip">Play</span>
            </button>
          </div>
          <div class="h5ap-title-author">
            ${title && `<h2 title="${escHTML(title)}">${escHTML(title)}</h2>`}
            ${author && `<p>${escHTML(author)}</p>`}
          </div>
          <div class="h5ap-volume_controls">
            <button type="button" class="plyr__control" aria-label="Mute" data-plyr="mute">
                <svg class="icon--pressed" role="presentation"><use xlink:href="#plyr-muted"></use></svg>
                <svg class="icon--not-pressed" role="presentation"><use xlink:href="#plyr-volume"></use></svg>
                <span class="label--pressed plyr__tooltip" role="tooltip">Unmute</span>
                <span class="label--not-pressed plyr__tooltip" role="tooltip">Mute</span>
            </button>
            <div class="plyr__volume">
                <input data-plyr="volume" type="range" min="0" max="1" step="0.05" value="1" autocomplete="off" aria-label="Volume">
            </div>
          </div>
        </div>
      </div>
    </div>`;
  }

  wave(wrapper, player, color = "#fff", background = "#333", waveType = "equalizer", sourceUrl = "") {
    const activeWaveType = waveType || 'equalizer';

    const cleanup = handleWave(wrapper, player, color, background, activeWaveType, sourceUrl);
    if (cleanup) {
      player.on("destroy", () => {
        cleanup();
      });
    }
  }

}

export default H5AP;
