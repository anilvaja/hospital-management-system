const { app, BrowserWindow, Menu, dialog } = require('electron');
const { spawn } = require('child_process');
const path = require('path');
const fs = require('fs');
const http = require('http');

let mainWindow = null;
let phpProcess = null;
const PORT = 8089;
const HOST = '127.0.0.1';

// Get clean app root directory
const projectRoot = app.getAppPath();

// Locate bundled portable PHP binary or fallback to system php
function getPhpBinaryPath() {
    const bundledPhpPath = path.join(projectRoot, 'desktop', 'php', 'php.exe');
    if (fs.existsSync(bundledPhpPath)) {
        return bundledPhpPath;
    }
    return 'php';
}

// App Data Directory for SQLite Database and Storage
const userAppDataPath = path.join(app.getPath('userData'), 'HMS_Data');
if (!fs.existsSync(userAppDataPath)) {
    fs.mkdirSync(userAppDataPath, { recursive: true });
}

// Ensure PHP temporary upload directory exists
const phpTempDir = path.join(projectRoot, 'desktop', 'php', 'temp');
if (!fs.existsSync(phpTempDir)) {
    fs.mkdirSync(phpTempDir, { recursive: true });
}

// Copy default sqlite database if not present in user AppData
const localDbPath = path.join(userAppDataPath, 'database.sqlite');
const projectDbPath = path.join(projectRoot, 'database', 'database.sqlite');

if (!fs.existsSync(localDbPath) && fs.existsSync(projectDbPath)) {
    fs.copyFileSync(projectDbPath, localDbPath);
} else if (!fs.existsSync(localDbPath)) {
    fs.writeFileSync(localDbPath, '');
}

function startPhpServer() {
    const phpBinary = getPhpBinaryPath();
    const phpIniPath = path.join(projectRoot, 'desktop', 'php', 'php.ini');
    console.log(`Using PHP binary: ${phpBinary}`);

    const phpArgs = ['artisan', 'serve', `--host=${HOST}`, `--port=${PORT}`];
    if (fs.existsSync(phpIniPath)) {
        phpArgs.unshift('-c', phpIniPath);
    }

    // Spawn background PHP server directly (shell: false prevents cmd.exe ENOENT errors)
    phpProcess = spawn(phpBinary, phpArgs, {
        cwd: projectRoot,
        env: {
            ...process.env,
            PHP_BINARY: phpBinary,
            PHPRC: phpIniPath,
            TMP: phpTempDir,
            TEMP: phpTempDir,
            DB_CONNECTION: 'sqlite',
            DB_DATABASE: localDbPath,
            APP_URL: `http://${HOST}:${PORT}`,
        },
        shell: false,
    });

    phpProcess.on('error', (err) => {
        console.error('[PHP Process Error]:', err);
    });

    phpProcess.stdout.on('data', (data) => {
        console.log(`[PHP Log]: ${data}`);
    });

    phpProcess.stderr.on('data', (data) => {
        console.error(`[PHP Error]: ${data}`);
    });
}

function pollServerAndLoad(retries = 40) {
    http.get(`http://${HOST}:${PORT}`, (res) => {
        if (mainWindow) {
            mainWindow.loadURL(`http://${HOST}:${PORT}`);
        }
    }).on('error', (err) => {
        if (retries > 0) {
            setTimeout(() => pollServerAndLoad(retries - 1), 500);
        } else if (mainWindow) {
            dialog.showErrorBox(
                'Local Server Error',
                'Failed to start embedded PHP server on port 8089.'
            );
        }
    });
}

function createWindow() {
    mainWindow = new BrowserWindow({
        width: 1440,
        height: 900,
        minWidth: 1024,
        minHeight: 700,
        title: 'Hospital Management System',
        webPreferences: {
            nodeIntegration: false,
            contextIsolation: true,
        },
        autoHideMenuBar: false,
    });

    // Initial Loading Screen HTML
    const loadingHtml = `
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body {
                    margin: 0; padding: 0;
                    display: flex; flex-direction: column; align-items: center; justify-content: center;
                    height: 100vh; background: #0f172a; color: #f8fafc; font-family: system-ui, sans-serif;
                }
                .spinner {
                    width: 48px; height: 48px; border: 5px solid rgba(255,255,255,0.1);
                    border-top-color: #10b981; border-radius: 50%; animation: spin 1s infinite linear;
                }
                @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
                h2 { margin-top: 24px; font-weight: 700; font-size: 20px; }
                p { margin-top: 8px; color: #94a3b8; font-size: 13px; }
            </style>
        </head>
        <body>
            <div class="spinner"></div>
            <h2>Hospital Management System</h2>
            <p>Starting bundled PHP engine & SQLite database...</p>
        </body>
        </html>
    `;

    mainWindow.loadURL(`data:text/html;charset=utf-8,${encodeURIComponent(loadingHtml)}`);

    // Custom Application Menu Bar
    const menuTemplate = [
        {
            label: 'File',
            submenu: [
                {
                    label: 'Export Database Backup',
                    click: async () => {
                        const { filePath } = await dialog.showSaveDialog({
                            title: 'Save Database Backup',
                            defaultPath: path.join(app.getPath('downloads'), `HMS_Backup_${new Date().toISOString().split('T')[0]}.sqlite`),
                            filters: [{ name: 'SQLite Database', extensions: ['sqlite', 'db'] }],
                        });

                        if (filePath && fs.existsSync(localDbPath)) {
                            fs.copyFileSync(localDbPath, filePath);
                            dialog.showMessageBox(mainWindow, {
                                type: 'info',
                                title: 'Backup Complete',
                                message: `Database backup saved successfully to:\n${filePath}`,
                            });
                        }
                    },
                },
                { type: 'separator' },
                { role: 'quit' },
            ],
        },
        {
            label: 'View',
            submenu: [
                { role: 'reload' },
                { role: 'forceReload' },
                { role: 'toggleDevTools' },
                { type: 'separator' },
                { role: 'resetZoom' },
                { role: 'zoomIn' },
                { role: 'zoomOut' },
                { type: 'separator' },
                { role: 'togglefullscreen' },
            ],
        },
        {
            label: 'Help',
            submenu: [
                {
                    label: 'About Hospital Management System',
                    click: () => {
                        dialog.showMessageBox(mainWindow, {
                            type: 'info',
                            title: 'About HMS',
                            message: 'Hospital Management System v1.0\nStandalone Local Desktop Edition\nRunning on bundled Portable PHP 8.3 & SQLite Engine.',
                        });
                    },
                },
            ],
        },
    ];

    const menu = Menu.buildFromTemplate(menuTemplate);
    Menu.setApplicationMenu(menu);

    // Poll until server is ready then load URL
    pollServerAndLoad();

    mainWindow.on('closed', () => {
        mainWindow = null;
    });
}

app.whenReady().then(() => {
    startPhpServer();
    createWindow();

    app.on('activate', () => {
        if (BrowserWindow.getAllWindows().length === 0) {
            createWindow();
        }
    });
});

app.on('window-all-closed', () => {
    if (phpProcess) {
        phpProcess.kill();
    }
    if (process.platform !== 'darwin') {
        app.quit();
    }
});
