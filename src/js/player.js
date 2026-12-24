import "./../css/player.scss";
import H5AP from "./player/single";
import { initGlobalPlayHandler } from "../utils/globalPlayHandler";
import { getPlayerData, markStarted } from "../utils/playerData";
const H5AP_Obj = new H5AP();

// Initialize global play handler for pausing other players when one starts playing
initGlobalPlayHandler();

if (typeof window.h5apInit === "undefined") {
  window.h5apInit = function () {
    document.dispatchEvent(new Event("h5ap_init"));
  };
}

(function ($) {
  const initStandardPlayers = function () {
    // if script not exists or extract
    const mainScript = document.getElementById("h5ap-player-js");
    if (!mainScript && typeof h5apPlayer !== "undefined") {
      const ioScript = document.createElement("script");
      ioScript.src = window?.h5apPlayer?.plyrio_js || false;
      ioScript.src && document.getElementsByTagName("head")[0].appendChild(ioScript);
      ioScript.id = "h5ap-plyr-js";

      var script = document.createElement("script");
      script.src = window?.h5apPlayer?.plyr_js || false;
      script.id = "h5ap-player-js";
      script.src && document.getElementsByTagName("head")[0].appendChild(script);
    }

    /**
     * for single video
     */
    const h5apAudios = document.querySelectorAll(".h5ap_standard_player");

    Object.keys(h5apAudios).map((item) => {
      const audioPlayer = $(h5apAudios[item])[0];
      if (audioPlayer.dataset?.h5apInitialized) return;
      // Only players the widget rendered have options from the server (markup typed into a post has none).
      const data = getPlayerData(audioPlayer);
      if (!data) return;
      audioPlayer.dataset.h5apInitialized = "true";
      markStarted(audioPlayer);
      const options = { ...data };

      const initPlayer = () => {
        if (options) H5AP_Obj.audioPlayer(audioPlayer, options);
      };

      const isLazyLoad = options.lazy_load !== undefined ? (options.lazy_load === true || options.lazy_load === "1" || options.lazy_load === 1) : (window.h5apPlayer?.lazyLoad === true);

      if (isLazyLoad && typeof IntersectionObserver !== "undefined") {
        const observer = new IntersectionObserver((entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              initPlayer();
              observer.unobserve(audioPlayer);
            }
          });
        }, { rootMargin: '200px' });
        observer.observe(audioPlayer);
      } else {
        initPlayer();
      }
    });

  };

  $(document).ready(initStandardPlayers);
  document.addEventListener("h5ap_init", initStandardPlayers);

  /**
   * This is for Elementor
   */
  $(window).on("elementor/frontend/init", function () {
    //This is for simple audio player
    elementorFrontend.hooks.addAction("frontend/element_ready/SimpleAudioPlayer.default", function (scope, $) {
      const players = $(scope).find(".h5ap_standard_player");
      // window.players = players;
      players.map((index, item) => {
        item = $(players[index]);
        const el = item[0];
        if (!el || el.dataset?.h5apInitialized) return;
        const data = getPlayerData(el);
        if (!data) return;
        el.dataset.h5apInitialized = "true";
        markStarted(el);
        H5AP_Obj.audioPlayer(el, { ...data });
      });
    });
  });
})(jQuery);
