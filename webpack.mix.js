const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js('resources/js/app.js', 'public/js')
    .sass('resources/sass/app.scss', 'public/css')
    .scripts([
        'public/js/jquery.nicescroll.min.js',
        'public/js/moment.min.js',
        'public/js/bootstrap-select.js',
        'public/Plantilla/js/scripts.js',
        'public/Plantilla/js/custom.js',
        /*christian*/
        'public/js/sweetalert.min.js',
        'public/js/toastr.min.js',
        'node_modules/izitoast/dist/js/iziToast.min.js',
    ], 'public/js/jsAll.js')
    .styles(
        [
            'public/css/bootstrap.min.css',
            'public/Plantilla/css/style.css',
            'public/Plantilla/css/style.css',
            'public/css/bootstrap-select.css',
            /*christian*/
            'public/css/sweetalert.css',
            'public/css/toastr.min.css',
            'node_modules/izitoast/dist/css/iziToast.min.css',
        ],
        'public/css/styleAll.css')
    .copy('node_modules/@fortawesome/fontawesome-free/webfonts', 'public/webfonts');

