let mix = require('laravel-mix');
const Path = require("path");
const FS = require("fs");
let jsFiles = [];
let cssFiles = [];
const folder = './node_modules/@pnotify/';

function ThroughDirectory(Directory) {
    FS.readdirSync(Directory).forEach(File => {
        const Absolute = Path.join(Directory, File);

        if (FS.statSync(Absolute).isDirectory()) {
            return ThroughDirectory(Absolute);
        } else if (typeof (Absolute) === 'string') {
            if (Absolute.endsWith('.js')) {
                return jsFiles.push(Absolute);
            } else if (Absolute.endsWith('.css')) {
                return cssFiles.push(Absolute);
            }
        }
    });
}

ThroughDirectory(folder);

mix.scripts(jsFiles, 'public/js/pnotify.js');
mix.styles(cssFiles, 'public/css/pnotify.css');
