const defaultConfig = require("@wordpress/scripts/config/webpack.config.js");
const path = require("path");
const TerserPlugin = require("terser-webpack-plugin");

const plugins = defaultConfig.plugins.filter((p) => {
  if (Object.values(p).length === 2 && Object.values(p)?.[1]["filename"] && Object.values(p)?.[1]["filename"] === "[name]-rtl.css") {
    return false;
  }
  return true;
});

// Immer's minified error message points to a bit.ly short link. The built files point to the same page on GitHub
// instead, so no URL shortener is shipped.
class ReplaceShortLinks {
  apply(compiler) {
    compiler.hooks.thisCompilation.tap("ReplaceShortLinks", (compilation) => {
      const { Compilation, sources } = compiler.webpack;
      compilation.hooks.processAssets.tap({ name: "ReplaceShortLinks", stage: Compilation.PROCESS_ASSETS_STAGE_OPTIMIZE_SIZE + 1 }, (assets) => {
        Object.keys(assets).filter((name) => name.endsWith(".js")).forEach((name) => {
          const js = assets[name].source().toString();
          // bpl-tools' default texts and its padlock icon (used for "Secure checkout") are not shown with "unlock"
          // wording or a lock in this free plugin; bpl-tools itself is not changed.
          const cleaned = js
            .replace(/https:\/\/bit\.ly\/3cXEKWf/g, "https://github.com/immerjs/immer/blob/main/src/utils/errors.ts")
            .replace(/Ready to unlock everything\?/g, "Want the Pro features?")
            .replace(/See exactly what unlocks when you upgrade\./g, "See what the Pro version adds to the free plugin.")
            .replace(/\{x:"3",y:"11",width:"18",height:"11",rx:"2"\}/g, '{x:"0",y:"0",width:"0",height:"0"}')
            .replace(/M7 11V7a5 5 0 0110 0v4/g, "M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z");
          if (cleaned !== js) {
            compilation.updateAsset(name, new sources.RawSource(cleaned));
          }
        });
      });
    });
  }
}

// The shared bpl-tools styles bundled into the block editor CSS use generic names (spacing helpers such as .mt10 and
// .gap5) and hold a few rules for WordPress's own editor. In this plugin's copy the helpers apply only inside the
// block settings sidebar, popovers and dialogs, the editor rules only to this plugin's blocks, and the rules for
// boxes this plugin does not use are dropped. bpl-tools itself is not changed.
const H5AP_BLOCKS = '[data-type^="h5ap/"]';
const EDITOR_PANELS = ".block-editor-block-inspector,.components-popover,.components-modal__frame,.bPlPanelBody,.bplPanelBody";
const DROP_SELECTOR = /bPlBlockIcon|\.onSale|bPlNowEditing|bPlInspectorInfo|\.components-modal__content \.right/;
// Wrappers of this plugin's players (blocks, saved players, the Elementor widget). Plyr rules are limited to them, so
// another plugin's Plyr player on the same page keeps its own look.
const H5AP_PLAYERS = ".wp-block-h5ap-audioplayer,.wp-block-h5ap-audioplaylist,.wp-block-h5ap-radio-player,.h5ap_player,.h5ap_standard_player,.h5ap_playlist,.skin_simple";
const scopeSharedSelector = (selector) => {
  const s = selector.trim();
  if (/^\.plyr/.test(s)) {
    return `:where(${H5AP_PLAYERS}) ${s}`;
  }
  if (/^\.(gap|m[tblr])\d+$/.test(s) || /^\.(customSubscribePanel|panel-custom-color-control-container)\b/.test(s) || s === ".components-button.has-icon .dashicon") {
    return `:where(${EDITOR_PANELS}) ${s}`;
  }
  if (s === ".edit-post-visual-editor .editor-styles-wrapper") {
    return `${s}:has(${H5AP_BLOCKS})`;
  }
  if (s === ".block-editor-block-list__block[data-align=full]" || s === ".wp-block[data-align=full]") {
    return `${s}:is(${H5AP_BLOCKS})`;
  }
  return selector;
};
class ScopeSharedEditorCss {
  apply(compiler) {
    compiler.hooks.thisCompilation.tap("ScopeSharedEditorCss", (compilation) => {
      const { Compilation, sources } = compiler.webpack;
      compilation.hooks.processAssets.tap({ name: "ScopeSharedEditorCss", stage: Compilation.PROCESS_ASSETS_STAGE_OPTIMIZE_SIZE + 1 }, (assets) => {
        Object.keys(assets).filter((name) => name.endsWith(".css")).forEach((name) => {
          const css = assets[name].source().toString();
          const scoped = css
            // A rule list whose selectors are all dropped goes away; otherwise only the dropped selectors go.
            .replace(/(?<=^|[{};])([^{};@]+)\{([^{}]*)\}/g, (match, selectors, body) => {
              const kept = selectors.split(",").filter((sel) => !DROP_SELECTOR.test(sel));
              if (!kept.length) {
                return "";
              }
              return kept.map(scopeSharedSelector).join(",") + "{" + body + "}";
            });
          if (scoped !== css) {
            compilation.updateAsset(name, new sources.RawSource(scoped));
          }
        });
      });
    });
  }
}

const entry = {
  ...defaultConfig.entry(),
  admin: "./src/js/admin.js",
  dashboard: "./src/dashboard/admin.js",
  player: "./src/js/player.js",
  analytics: "./src/analytics/index.js",
  transcript: "./src/js/transcript.js",
};

module.exports = {
  ...defaultConfig,
  entry,
  resolve: {
    ...defaultConfig.resolve,
    // bpl-tools sits next to this plugin and has no node_modules of its own in a clean
    // checkout; its imports (for example @dnd-kit and immer) resolve from this plugin's packages.
    modules: [path.resolve(__dirname, "node_modules"), "node_modules"],
  },
  plugins: [...plugins, new ReplaceShortLinks(), new ScopeSharedEditorCss()],
  optimization: {
    // Webpack's default minifier, but keep library licence banners and the "translators:" comments so the
    // translation template explains each placeholder.
    minimizer: [new TerserPlugin({ terserOptions: { compress: { passes: 2 }, format: { comments: /translators:|@license|@preserve|^!/i } } })],
  },
};
