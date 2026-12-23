const gulp = require("gulp");
const zip = require("gulp-zip");
const browserSync = require("browser-sync").create();
const fs = require("fs");


function bundle() {
  if (fs.existsSync("bundled")) {
    fs.rmSync("bundled", { recursive: true, force: true });
  }

  return gulp
    .src([
      "**/*",
      "!node_modules/**",
      "!scripts/**",
      "!zip/**",
      "!composer.lock",
      "!bundled/**",
      "!gulpfile.js",
      "!package-lock.json",
      "!.gitignore",
      "!**/.DS_Store",
      "!**/*.map",
      "!.eslintrc.js",
      "!pnpm-lock.yaml",
      "!readme.md",
      "!todo.txt",
      "!languages/*en_US*",
      // The source code is on GitHub (linked in readme.txt), so it is not shipped in the zip.
      "!src/**",
      "!package.json",
      "!webpack.config.js",
      "!babel.config.js",
      "!tailwind.config.js",
      "!phpcs.xml.dist",
      // Plugin icons that the Freemius SDK downloads and caches at run time are not part of the plugin.
      "!vendor/freemius/wordpress-sdk/assets/img/html5-video-player.png",
      "!vendor/freemius/wordpress-sdk/assets/img/html5-audio-player.png",
    ])
    .pipe(gulp.dest("bundled/html5-audio-player"));
}

exports.bundle = bundle;

exports.zip = () => {
  return (
    gulp
      .src(["bundled/**"])
      .pipe(zip("html5-audio-player.zip"))
      .pipe(gulp.dest("zip"))
  );
};


function serve() {
  browserSync.init({
    proxy: "http://free-plugins-dev.local", // replace with your local site URL
    files: [
      "**/*.php",
      "**/*.css",
      "**/*.js"
    ],
    open: false,   // prevents auto-opening browser
    notify: false  // disables browser notifications
  });

  // Watch all files in the folder
  gulp.watch("src/**/*.*").on("change", browserSync.reload);
}

exports.serve = serve;