import gulp from "gulp";
import * as _sass from "sass";
import gSass from "gulp-sass";
import concat from "gulp-concat";
import minifyCSS from "gulp-minify-css";
import uglify from "gulp-uglify";

const sass = gSass(_sass);

const paths = {
    src: {
        sass: "./src/sass/**/*.scss",
        js: "./src/js/**/*.js",
    },
    block: {
        sass: "./inc/blocks/**/*.scss",
    },
    dest: {
        css: "./assets/css",
        js: "./assets/js",
    },
};

// Tarefa para compilar arquivos SCSS para CSS dos blocos wordpress
gulp.task("compileBlocks", function () {
    return gulp
        .src(paths.block.sass)
        .pipe(sass().on("error", sass.logError))
        .pipe(minifyCSS())
        .pipe(gulp.dest(function (file) {
            return file.base;
        }));
});

// Tarefa para compilar arquivos SCSS para CSS e agrupá-los em um único arquivo
gulp.task("sass", function () {
    return gulp
        .src(paths.src.sass)
        .pipe(sass().on("error", sass.logError))
        .pipe(concat("styles.min.css"))
        .pipe(minifyCSS())
        .pipe(gulp.dest(paths.dest.css));
});

// Tarefa para minificar arquivos JS
gulp.task("minify-js", function () {
    return gulp.src(paths.src.js).pipe(uglify()).pipe(gulp.dest(paths.dest.js));
});

// Tarefa de watch para executar automaticamente as tarefas ao detectar mudanças nos arquivos
gulp.task("watch", function () {
    gulp.watch(paths.block.sass, gulp.series("compileBlocks"));
    gulp.watch(paths.src.sass, gulp.series("sass"));
    gulp.watch(paths.src.js, gulp.series("minify-js"));
});

// Tarefa padrão (default) que é executada ao digitar apenas 'gulp' no terminal
gulp.task("default", gulp.series("sass", "compileBlocks", "minify-js", "watch"));
