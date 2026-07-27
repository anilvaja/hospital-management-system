const fs = require('fs');
const path = require('path');
const https = require('https');
const { execSync } = require('child_process');

const phpDir = path.join(__dirname, 'php');

if (!fs.existsSync(phpDir)) {
    fs.mkdirSync(phpDir, { recursive: true });
}

// Download URL for official Windows PHP 8.3 Non-Thread-Safe x64 build
const phpZipUrl = 'https://windows.php.net/downloads/releases/php-8.3.16-nts-Win32-vs16-x64.zip';
const zipPath = path.join(__dirname, 'php-8.3.zip');

console.log('Downloading Portable Windows PHP 8.3 CLI binary...');

const file = fs.createWriteStream(zipPath);
https.get(phpZipUrl, (response) => {
    if (response.statusCode === 301 || response.statusCode === 302) {
        https.get(response.headers.location, (res) => {
            res.pipe(file);
            file.on('finish', () => {
                file.close(() => extractPhp());
            });
        });
    } else {
        response.pipe(file);
        file.on('finish', () => {
            file.close(() => extractPhp());
        });
    }
}).on('error', (err) => {
    console.error('Download failed:', err.message);
});

function extractPhp() {
    console.log('Extracting PHP binary into desktop/php/...');
    try {
        // Use PowerShell Expand-Archive to extract
        execSync(`powershell -Command "Expand-Archive -Path '${zipPath}' -DestinationPath '${phpDir}' -Force"`);
        fs.unlinkSync(zipPath);
        
        // Create custom production php.ini with SQLite & OpenSSL enabled
        const phpIniContent = `
[PHP]
engine = On
short_open_tag = Off
precision = 14
output_buffering = 4096
zlib.output_compression = Off
implicit_flush = Off
serialize_precision = -1
zend.enable_gc = On
max_execution_time = 300
max_input_time = 60
memory_limit = 512M
error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT
display_errors = Off
display_startup_errors = Off
log_errors = On
request_order = "GP"
register_argc_argv = Off
auto_globals_jit = On
post_max_size = 64M
upload_max_filesize = 32M
upload_tmp_dir = "temp"
sys_temp_dir = "temp"
default_mimetype = "text/html"
default_charset = "UTF-8"
extension_dir = "ext"

extension=curl
extension=fileinfo
extension=mbstring
extension=openssl
extension=pdo_sqlite
extension=sqlite3
extension=gd
`;
        fs.writeFileSync(path.join(phpDir, 'php.ini'), phpIniContent.trim());
        console.log('Successfully configured Portable Windows PHP 8.3 CLI engine with SQLite!');
    } catch (e) {
        console.error('Extraction error:', e.message);
    }
}
