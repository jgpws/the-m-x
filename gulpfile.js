const gulp = require("gulp");
const sass = require("gulp-sass")(require("sass"));
const sourcemaps = require("gulp-sourcemaps");
const autoprefixer = require("gulp-autoprefixer");
const jshint = require("gulp-jshint");
const plumber = require("gulp-plumber");
const c = require("ansi-colors");
const browserSync = require("browser-sync").create();
const groupmq = require("gulp-group-css-media-queries");

const { Transform } = require("stream");
const orderedStreams = require("ordered-read-streams");
const CleanCSS = require("clean-css");
const gulpIf = require("gulp-if");
const isProduction = process.argv.includes("--production");

const uglify = require("gulp-terser");
const concatCSS = require("gulp-concat");
const concatJS = require("gulp-concat");

const rename = require("gulp-rename");
const reloadBrowser = browserSync.reload;

const { series } = require("gulp");
const { parallel } = require("gulp");

const jsFiles = [
  "./build/js/source/the-mx-scripts.js",
  "./build/js/source/navigation.js",
  "./build/js/source/skip-link-focus-fix.js",
  "./build/js/source/colorbox-main.js",
  "./build/js/source/restore-js.js",
];

const layoutStyles = [
  "./build/css/layouts/mx-grid.css",
  "./build/css/layouts/content-sidebar-overlay.css",
  "./build/css/layouts/content-sidebar.css",
  "./build/css/layouts/sidebar-content.css",
];

const animStylesVendor = [
  "./build/css/vendor/animate.css",
  "./build/css/vendor/spinner.css",
];

const animJSFiles = [
  "./build/js/source/animations.js",
  "./build/js/source/rtl-animations.js",
];

const jsSepFiles = [
  "./build/js/source/add-skrollr-data-attributes.js",
  "./build/js/source/mx-skrollr-init.js",
  "./build/js/source/gallery-slider.js",
];

function createOrderedStream(fileArray, options = {}) {
  const defaultOptions = Object.assign({ read: true }, options);
  const streams = fileArray.map((path) => gulp.src(path, defaultOptions));
  return orderedStreams(streams);
}

var onError = function (err) {
  console.log("An error occurred:", c.magenta(err.message));
  this.emit("end");
};

function minifyCleanCSS(options = { level: 1 }) {
  return new Transform({
    objectMode: true,
    transform(file, encoding, callback) {
      if (file.isNull() || file.isDirectory()) {
        return callback(null, file);
      }

      if (file.isBuffer()) {
        // Pass existing sourcemaps to clean-css if sourcemaps.init() ran
        const cleanOptions = {
          ...options,
          sourceMap: Boolean(file.sourceMap),
        };

        const output = new CleanCSS(cleanOptions).minify(
          file.contents.toString(),
          file.sourceMap ? JSON.stringify(file.sourceMap) : undefined
        );

        if (output.errors && output.errors.length > 0) {
          return callback(new Error(output.errors.join("\n")));
        }

        file.contents = Buffer.from(output.styles);

        // Update the vinyl file's sourcemap so sourcemaps.write()
        if (file.sourceMap && output.sourceMap) {
          const map = JSON.parse(output.sourceMap.toString());
          map.file = file.relative;
          file.sourceMap = map;
        }
      }

      callback(null, file);
    },
  });
}

// Development tasks

// Styles
function style() {
  return (
    gulp
      .src("./sass/combined/**/*.scss")
      .pipe(plumber({ errorHandler: onError }))
      .pipe(gulpIf(!isProduction, sourcemaps.init()))
      .pipe(
        sass({
          includePaths: ["sass"],
        })
      )
      .pipe(autoprefixer())
      //.pipe(groupmq()) // Uncomment, then run style before running minifyStyle; incompatible with gulp-sourcemaps
      .pipe(
        gulpIf(!isProduction, sourcemaps.write("./maps"), {
          sourceRoot: "../../sass",
        })
      )
      .pipe(gulp.dest("./build"))
      .pipe(browserSync.stream())
  );
}

function CSSSepFiles() {
  return gulp
    .src(["./sass/separate/**/*.scss", "!./sass/separate/rtl.scss"])
    .pipe(plumber({ errorHandler: onError }))
    .pipe(gulpIf(!isProduction, sourcemaps.init()))
    .pipe(sass({ includePaths: ["sass"] }))
    .pipe(autoprefixer())
    .pipe(gulpIf(!isProduction, sourcemaps.write("../../maps")))
    .pipe(gulp.dest("./build"))
    .pipe(browserSync.stream());
}

function compileRTL() {
  return gulp
    .src("./sass/separate/rtl.scss")
    .pipe(plumber({ errorHandler: onError }))
    .pipe(gulpIf(!isProduction, sourcemaps.init()))
    .pipe(sass())
    .pipe(autoprefixer())
    .pipe(gulpIf(!isProduction, sourcemaps.write("../maps")))
    .pipe(gulp.dest("./build"))
    .pipe(browserSync.stream());
}

// Run minify functions with --production to exclude sourcemaps
function minifyStyle() {
  return gulp
    .src("./build/style.css")
    .pipe(gulpIf(!isProduction, sourcemaps.init({ loadMaps: true })))
    .pipe(minifyCleanCSS({ level: 1 }))
    .pipe(
      rename({
        suffix: ".min",
      })
    )
    .pipe(
      gulpIf(!isProduction, sourcemaps.write("./maps"), {
        sourceRoot: "../../sass",
      })
    )
    .pipe(gulp.dest("./build"))
    .pipe(browserSync.stream());
}

function minifySepCSSFiles() {
  return gulp
    .src([
      "./build/css/source/block-editor/gutenberg-editor-styles.css",
      "./build/css/source/animations.css",
      "./build/css/source/mx-woocommerce-styles.css",
      "./build/css/source/customizer/reverse-to-black.css",
    ])
    .pipe(gulpIf(!isProduction, sourcemaps.init({ loadMaps: true })))
    .pipe(minifyCleanCSS({ level: 1 }))
    .pipe(rename({ suffix: ".min" }))
    .pipe(
      gulpIf(!isProduction, sourcemaps.write("../../maps"), {
        sourceRoot: "../../sass",
      })
    )
    .pipe(gulp.dest("./build/css/minfiles"))
    .pipe(browserSync.stream());
}

function concatLayoutCSS() {
  return createOrderedStream(layoutStyles)
    .pipe(gulpIf(!isProduction, sourcemaps.init({ loadMaps: true })))
    .pipe(concatCSS("layout-styles.css"))
    .pipe(minifyCleanCSS({ level: 1 }))
    .pipe(rename({ suffix: ".min" }))
    .pipe(gulpIf(!isProduction, sourcemaps.write("../../maps")))
    .pipe(gulp.dest("./build/css/minfiles"))
    .pipe(browserSync.stream());
}

function concatAnimVendorCSS() {
  return createOrderedStream(animStylesVendor)
    .pipe(gulpIf(!isProduction, sourcemaps.init({ loadMaps: true })))
    .pipe(concatCSS("animation-styles-vendor.min.css"))
    .pipe(minifyCleanCSS({ level: 1 }))
    .pipe(gulpIf(!isProduction, sourcemaps.write("../../maps")))
    .pipe(gulp.dest("./build/css/minfiles"));
}

function reloadLayoutDir() {
  return gulp.src(layoutStyles).pipe(browserSync.stream());
}

function reloadAnimDir() {
  return gulp.src(animStylesVendor).pipe(browserSync.stream());
}

// Scripts
function compileJS() {
  return createOrderedStream(jsFiles)
    .pipe(sourcemaps.init())
    .pipe(concatJS("scripts.min.js"))
    .pipe(sourcemaps.write("../../maps"))
    .pipe(gulp.dest("./build/js/minfiles"));
}

function buildJSProd() {
  return createOrderedStream(jsFiles)
    .pipe(concatJS("scripts.min.js"))
    .pipe(uglify())
    .pipe(gulp.dest("./build/js/minfiles"));
}

function buildSepJSProd() {
  return gulp
    .src(jsSepFiles)
    .pipe(gulpIf(!isProduction, sourcemaps.init()))
    .pipe(uglify())
    .pipe(
      rename({
        suffix: ".min",
      })
    )
    .pipe(gulpIf(!isProduction, sourcemaps.write("../../maps")))
    .pipe(gulp.dest("./build/js/minfiles"));
}

function buildAnimationsJS() {
  return gulp
    .src(animJSFiles, { allowEmpty: true })
    .pipe(gulpIf(!isProduction, sourcemaps.init()))
    .pipe(concatJS("animations.min.js"))
    .pipe(uglify())
    .pipe(gulpIf(!isProduction, sourcemaps.write("../../maps")))
    .pipe(gulp.dest("./build/js/minfiles"));
}

function jsHint() {
  return gulp
    .src("./build/js/source/*.js")
    .pipe(jshint())
    .pipe(jshint.reporter("default"));
}

function browsersyncStart() {
  browserSync.init({
    proxy: "localhost/wordpress/",
  });
}

function watchTask(cb) {
  gulp.watch("./sass/combined/**/*.scss", style);
  gulp.watch(
    "./sass/separate/**/*.scss",
    series(CSSSepFiles, minifySepCSSFiles)
  );
  gulp.watch("./sass/separate/rtl.scss", compileRTL);
  //gulp.watch('.build/js/source/*.js', jsHint);
  gulp.watch(jsFiles, compileJS);
  gulp.watch(animJSFiles, buildAnimationsJS);
  gulp.watch(jsSepFiles, buildSepJSProd);
  gulp.watch("./build/style.css", minifyStyle);
  gulp.watch(layoutStyles, series(concatLayoutCSS, reloadLayoutDir));
  gulp.watch(animStylesVendor, series(concatAnimVendorCSS, reloadAnimDir));
  gulp.watch("./build/**/*.php").on("change", reloadBrowser);
  gulp.watch("./build/js/**/*.js").on("change", reloadBrowser);
  cb();
}

exports.compileJS = compileJS;
exports.buildAnimationsJS = buildAnimationsJS;
exports.buildSepJSProd = buildSepJSProd;
exports.style = style;
exports.CSSSepFiles = CSSSepFiles;
exports.rtl = compileRTL;
exports.minifyStyle = minifyStyle;
exports.minifySepCSSFiles = minifySepCSSFiles;
exports.concatLayoutCSS = concatLayoutCSS;
exports.concatAnimVendorCSS = concatAnimVendorCSS;
exports.jsHint = jsHint;

exports.watchTask = parallel(browsersyncStart, watchTask);
exports.buildCSS = series(
  minifyStyle,
  minifySepCSSFiles,
  concatLayoutCSS,
  concatAnimVendorCSS
); // Run with --production flag for final build
exports.buildJS = series(buildJSProd, buildSepJSProd);
