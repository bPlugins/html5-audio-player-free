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
          const cleaned = js.replace(/https:\/\/bit\.ly\/3cXEKWf/g, "https://github.com/immerjs/immer/blob/main/src/utils/errors.ts");
          if (cleaned !== js) {
            compilation.updateAsset(name, new sources.RawSource(cleaned));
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
  plugins: [...plugins, new ReplaceShortLinks()],
  optimization: {
    // Webpack's default minifier, but keep the "translators:" comments so the
    // translation template explains each placeholder.
    minimizer: [new TerserPlugin({ terserOptions: { compress: { passes: 2 }, format: { comments: /translators:/i } } })],
  },
};
