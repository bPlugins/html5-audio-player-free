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
          // wording or a lock in this free plugin, and its crown and padlock icons are drawn as a star, a circle
          // and an arrow; bpl-tools itself is not changed.
          const cleaned = js
            .replace(/https:\/\/bit\.ly\/3cXEKWf/g, "https://github.com/immerjs/immer/blob/main/src/utils/errors.ts")
            .replace(/Ready to unlock everything\?/g, "Want the Pro features?")
            .replace(/See exactly what unlocks when you upgrade\./g, "See what the Pro version adds to the free plugin.")
            .replace(/\{x:"3",y:"11",width:"18",height:"11",rx:"2"\}/g, '{x:"0",y:"0",width:"0",height:"0"}')
            .replace(/M7 11V7a5 5 0 0110 0v4/g, "M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z")
            .replace(/M3 17l3-9 4 5 2-7 2 7 4-5 3 9/g, "M12 3l2.6 5.6 6.1.6-4.6 4.1 1.3 6-5.4-3.1-5.4 3.1 1.3-6L3.3 9.2l6.1-.6z")
            .replace(/m297 71\.2c9\.2[^"']*/g, "M72 216a200 200 0 1 0 400 0a200 200 0 1 0-400 0z")
            .replace(/M2\.5 5\.16931[^"']*/g, "M5.17 12V1.5M1.5 5.17 5.17 1.5l3.67 3.67");
          // The editor scripts use the prefixed class names that the editor CSS has (see ScopeSharedEditorCss).
          const prefixed = isEditorBundle(name)
            ? cleaned.replace(/"([\w .-]*)"/g, (match, str) => {
              const out = prefixClassString(str);
              return out === str ? match : `"${out}"`;
            })
            : cleaned;
          if (prefixed !== js) {
            compilation.updateAsset(name, new sources.RawSource(prefixed));
            return;
          }
          if (cleaned !== js) {
            compilation.updateAsset(name, new sources.RawSource(cleaned));
          }
        });
      });
    });
  }
}

// The shared bpl-tools styles bundled into the block editor CSS use generic names (spacing helpers such as .mt10 and
// .gap5, and a few panel classes) and hold a few rules for WordPress's own editor. In this plugin's copy those class
// names get an "h5ap-" prefix in the editor CSS and in the editor scripts that use them, the button rule applies only
// inside this plugin's panels, the editor rules only to this plugin's blocks, and the rules for the editor canvas and
// for boxes this plugin does not use are dropped. bpl-tools itself is not changed.
const H5AP_BLOCKS = '[data-type^="h5ap/"]';
const EDITOR_PANELS = ".block-editor-block-inspector,.components-popover,.components-modal__frame,.bPlPanelBody,.bplPanelBody";
const DROP_SELECTOR = /bPlBlockIcon|\.onSale|bPlNowEditing|bPlInspectorInfo|\.components-modal__content \.right|^\s*\.edit-post-visual-editor \.editor-styles-wrapper\s*$|CalendarDay|DayPicker|bPlVideoModal|bPlMediaArea/;
// Generic class names from bpl-tools that get the "h5ap-" prefix.
const PREFIX_CLASS = /^(?:(?:gap|m[tblr])\d+|panel-custom-color-control-container|panel-custom-tab|custom-single-tab|customSubscribePanel)$/;
const PREFIX_CLASS_IN_CSS = /\.((?:gap|m[tblr])\d+|panel-custom-color-control-container|panel-custom-tab|custom-single-tab|customSubscribePanel)(?![\w-])/g;
const isEditorBundle = (name) => /^blocks\/[^/]+\/index\.(js|css)$/.test(name.replace(/\\/g, "/"));
// "mt20 mb5" -> "h5ap-mt20 h5ap-mb5" in a string of class names; other strings are not changed.
const prefixClassString = (str) => str.split(" ").map((token) => {
  const dot = token.startsWith(".") ? "." : "";
  const name = dot ? token.slice(1) : token;
  return PREFIX_CLASS.test(name) ? `${dot}h5ap-${name}` : token;
}).join(" ");
// Wrappers of this plugin's players (blocks, saved players, the Elementor widget). Plyr rules are limited to them, so
// another plugin's Plyr player on the same page keeps its own look.
const H5AP_PLAYERS = ".wp-block-h5ap-audioplayer,.wp-block-h5ap-audioplaylist,.wp-block-h5ap-radio-player,.h5ap_player,.h5ap_standard_player,.h5ap_playlist,.skin_simple";
const scopeSharedSelector = (selector, editorBundle) => {
  const s = selector.trim();
  if (/^\.plyr/.test(s)) {
    return `:where(${H5AP_PLAYERS}) ${s}`;
  }
  if (editorBundle && PREFIX_CLASS_IN_CSS.test(s)) {
    PREFIX_CLASS_IN_CSS.lastIndex = 0;
    return s.replace(PREFIX_CLASS_IN_CSS, ".h5ap-$1");
  }
  PREFIX_CLASS_IN_CSS.lastIndex = 0;
  if (s === ".components-button.has-icon .dashicon") {
    return `:where(.bPlPanelBody,.bplPanelBody) ${s}`;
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
              return kept.map((sel) => scopeSharedSelector(sel, isEditorBundle(name))).join(",") + "{" + body + "}";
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
