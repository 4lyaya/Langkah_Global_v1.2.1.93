const dirTree = require("directory-tree");
const fs = require("fs");
const path = require("path");

const ROOT = "./";

// Struktur lengkap Laravel yang ingin dipindai
const STRUCTURE = {
    // App Core
    "Controllers": { path: "app/Http/Controllers" },
    "Middleware": { path: "app/Http/Middleware" },
    "Requests": { path: "app/Http/Requests" },
    "Models": { path: "app/Models" },
    "Providers": { path: "app/Providers" },
    "Console": { path: "app/Console" },
    "Exceptions": { path: "app/Exceptions" },

    // Config
    "Config": { path: "config" },

    // Database
    "Migrations": { path: "database/migrations" },
    "Seeders": { path: "database/seeders" },
    "Factories": { path: "database/factories" },

    // Resources
    "Views": { path: "resources/views" },
    "Lang": { path: "resources/lang" },
    "Sass": { path: "resources/sass" },
    "JS": { path: "resources/js" },
    "CSS": { path: "resources/css" },

    // Routes
    "Routes": { path: "routes" },

    // Tests
    "Feature_Tests": { path: "tests/Feature" },
    "Unit_Tests": { path: "tests/Unit" },

    // Public assets
    "Public": { path: "public" },

    // Bootstrap
    "Bootstrap": { path: "bootstrap" },

    // Storage (hanya struktur, tidak isi file yang besar)
    "Storage_App": { path: "storage/app" },
    "Storage_Logs": { path: "storage/logs", skipContent: true },

    // Root files penting
    "Artisan": { path: "artisan", isFile: true },
    "Composer_JSON": { path: "composer.json", isFile: true },
    "Composer_Lock": { path: "composer.lock", isFile: true, skipContent: true },
    "Package_JSON": { path: "package.json", isFile: true },
    "Package_Lock": { path: "package-lock.json", isFile: true, skipContent: true },
    "Webpack_Mix": { path: "webpack.mix.js", isFile: true },
    "Vite_Config": { path: "vite.config.js", isFile: true },

    // Tailwind CSS Config
    "Tailwind_Config_JS": { path: "tailwind.config.js", isFile: true },
    "Tailwind_Config_TS": { path: "tailwind.config.ts", isFile: true },
    "PostCSS_Config": { path: "postcss.config.js", isFile: true },
    "PostCSS_Config_CJS": { path: "postcss.config.cjs", isFile: true },
    "PostCSS_Config_MJS": { path: "postcss.config.mjs", isFile: true },
    "CSS_Tailwind": { path: "resources/css/app.css", isFile: true },
    "CSS_Tailwind_Input": { path: "resources/css/tailwind.css", isFile: true },

    // Environment & Config
    "Env_Example": { path: ".env.example", isFile: true },
    "Env": { path: ".env", isFile: true, sensitive: true },
    "GitIgnore": { path: ".gitignore", isFile: true },
    "Readme": { path: "README.md", isFile: true },
    "PhpUnit": { path: "phpunit.xml", isFile: true },
    "EditorConfig": { path: ".editorconfig", isFile: true }
};

// Folder/file yang di-ignore sepenuhnya
const IGNORE = /node_modules|\.git|vendor|\.idea|\.vscode|\.DS_Store|Thumbs\.db|storage\/framework\/cache|storage\/framework\/sessions|storage\/framework\/testing|storage\/framework\/views|bootstrap\/cache\/packages\.php|bootstrap\/cache\/services\.php/;

// File binary yang tidak perlu dibaca
const BINARY_EXTENSIONS = /\.(jpg|jpeg|png|gif|ico|svg|woff|woff2|ttf|eot|otf|mp3|mp4|webm|pdf|zip|tar|gz|rar|exe|dll|so|dylib)$/i;

// File yang terlalu besar untuk dibaca
const LARGE_FILES = /composer\.lock|package-lock\.json|yarn\.lock|\.min\.(js|css)$/;

// 🔥 KONFIGURASI UNTUK MENGHAPUS LIMIT
const MAX_DEPTH = 10; // Batas kedalaman directory (null untuk unlimited)
const MAX_FILES = null; // null = unlimited, atau set ke number yang besar

function shouldReadContent(filePath, config = {}) {
    if (config.skipContent) return false;
    if (BINARY_EXTENSIONS.test(filePath)) return false;
    if (LARGE_FILES.test(filePath)) return false;

    try {
        const stats = fs.statSync(filePath);
        if (stats.size > 1024 * 1024) return false;
    } catch {
        return false;
    }

    return true;
}

function readFileContent(filePath, config = {}) {
    if (config.sensitive) {
        return "[SENSITIVE CONTENT - MASKED]";
    }

    if (!shouldReadContent(filePath, config)) {
        return "[binary or large file - content skipped]";
    }

    try {
        return fs.readFileSync(filePath, "utf8");
    } catch (err) {
        return `[Error reading file: ${err.message}]`;
    }
}

function processDirectory(dirPath, name, config = {}) {
    const fullPath = path.join(ROOT, dirPath);

    if (!fs.existsSync(fullPath)) {
        return null;
    }

    if (config.isFile || fs.statSync(fullPath).isFile()) {
        return {
            name: name,
            type: "file",
            path: dirPath.replace(/\//g, path.sep),
            extension: path.extname(dirPath),
            size: fs.statSync(fullPath).size,
            content: readFileContent(fullPath, config)
        };
    }

    // 🔥 MENGGUNAKAN OPTIONS depth UNTUK MENGHAPUS LIMIT 1200
    const tree = dirTree(fullPath, {
        exclude: IGNORE,
        attributes: ["type", "size", "extension"],
        depth: MAX_DEPTH,        // 🔥 Limit kedalaman (null untuk unlimited)
        // normalizePath: true,  // Optional: normalize path
    });

    if (!tree) return null;

    function buildTree(node, currentDepth = 0) {
        const result = {
            name: node.name,
            type: node.type,
            path: node.path.replace(/\\/g, "/"),
            extension: node.extension || null,
            size: node.size || 0
        };

        if (node.type === "file") {
            const shouldRead = shouldReadContent(node.path);
            if (shouldRead) {
                result.content = readFileContent(node.path);
            } else {
                result.content = "[content skipped - binary or large file]";
            }
        }

        if (node.children) {
            result.children = node.children.map(child => buildTree(child, currentDepth + 1));
        }

        return result;
    }

    return {
        name: name,
        type: "directory",
        path: dirPath,
        children: tree.children ? tree.children.map(child => buildTree(child, 1)) : []
    };
}

const output = {
    project: "Laravel",
    generated_at: new Date().toISOString(),
    root_path: path.resolve(ROOT),
    structure: {}
};

console.log("🔍 Scanning Laravel project structure...\n");
console.log(`   ⚙️  Max Depth: ${MAX_DEPTH === null ? 'Unlimited' : MAX_DEPTH}`);
console.log(`   ⚙️  Max Files: ${MAX_FILES === null ? 'Unlimited' : MAX_FILES}\n`);

for (const [key, config] of Object.entries(STRUCTURE)) {
    process.stdout.write(`   Scanning ${key}... `);
    const result = processDirectory(config.path, key, config);
    if (result) {
        output.structure[key] = result;
        console.log("✅");
    } else {
        console.log("⚠️  Not found");
    }
}

// Hitung statistik
let totalFiles = 0;
let totalDirs = 0;
let totalSize = 0;

function countStats(obj) {
    if (obj.type === "file") {
        totalFiles++;
        totalSize += obj.size || 0;
    } else if (obj.type === "directory") {
        totalDirs++;
        if (obj.children) {
            obj.children.forEach(countStats);
        }
    }
}

Object.values(output.structure).forEach(countStats);

output.statistics = {
    total_files: totalFiles,
    total_directories: totalDirs,
    total_size_bytes: totalSize,
    total_size_mb: (totalSize / (1024 * 1024)).toFixed(2)
};

// Simpan ke file
const outputFile = "laravel-structure.json";
fs.writeFileSync(outputFile, JSON.stringify(output, null, 2), "utf8");

console.log(`\n✅ Done! File saved: ${outputFile}`);
console.log(`\n📊 Statistics:`);
console.log(`   • Total Files: ${totalFiles}`);
console.log(`   • Total Directories: ${totalDirs}`);
console.log(`   • Total Size: ${output.statistics.total_size_mb} MB`);
console.log(`\n📁 Structure included:`);
Object.keys(output.structure).forEach(key => {
    console.log(`   • ${key}`);
});