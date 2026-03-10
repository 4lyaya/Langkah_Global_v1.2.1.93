// generate-structure.js

const dirTree = require("directory-tree");
const fs = require("fs");
const path = require("path");

const ROOT = "./";

// 🔥 PERUBAHAN UTAMA: Hanya mendefinisikan folder 'app' yang akan dipindai
const STRUCTURE = {
    "App": { path: ".github/app/" }
};

// Abaikan direktori/file yang tidak perlu saat memindai
// Regex ini dibuat umum untuk menghindari masalah
const IGNORE = /node_modules|vendor|\.idea|\.vscode|\.DS_Store|Thumbs\.db/;

/**
 * Membaca konten file. Mengembalikan string error jika gagal.
 * @param {string} filePath - Jalur absolut ke file.
 * @returns {string}
 */
function readFileContent(filePath) {
    // Lewati file binary atau yang terlalu besar
    const BINARY_EXTENSIONS = /\.(jpg|jpeg|png|gif|ico|svg|woff|woff2|ttf|eot|otf|mp3|mp4|webm|pdf|zip|tar|gz|rar|exe|dll|so|dylib)$/i;
    if (BINARY_EXTENSIONS.test(filePath)) {
        return "[binary file - content skipped]";
    }

    try {
        const stats = fs.statSync(filePath);
        // Lewati jika file lebih besar dari 1MB
        if (stats.size > 1024 * 1024) {
            return "[large file - content skipped]";
        }
        return fs.readFileSync(filePath, "utf8");
    } catch (error) {
        return `[Gagal membaca file: ${error.message}]`;
    }
}

/**
 * Fungsi rekursif untuk membangun struktur pohon.
 * Fungsi inilah yang menambahkan 'content' untuk setiap file.
 * @param {object} node - Node dari directory-tree.
 * @returns {object}
 */
function buildTree(node) {
    const result = {
        name: node.name,
        type: node.type,
        path: path.relative(ROOT, node.path).replace(/\\/g, "/")
    };

    // --- BAGIAN KRUSIAL ---
    // Jika node adalah sebuah file, baca isinya dan tambahkan ke hasil.
    if (node.type === "file") {
        result.content = readFileContent(node.path);
    }
    // ---------------------------------

    // Jika node memiliki anak (direktori), panggil fungsi ini secara rekursif
    if (node.children) {
        result.children = node.children.map(buildTree);
    }

    return result;
}

/**
 * Memproses sebuah direktori atau file berdasarkan konfigurasi STRUCTURE.
 * @param {string} dirPath - Jalur relatif dari ROOT.
 * @param {string} name - Nama kunci dari STRUCTURE (misal: "App").
 * @returns {object|null}
 */
function processDirectory(dirPath, name) {
    const fullPath = path.join(ROOT, dirPath);

    if (!fs.existsSync(fullPath)) {
        return null;
    }

    // Periksa apakah ini adalah file atau direktori
    const stats = fs.lstatSync(fullPath);

    if (stats.isFile()) {
        // Jika ini file, baca kontennya langsung
        return {
            name: name,
            type: "file",
            path: dirPath,
            content: readFileContent(fullPath)
        };
    }

    if (stats.isDirectory()) {
        // Jika ini direktori, bangun pohon dari isinya
        const tree = dirTree(fullPath, {
            exclude: IGNORE
        });

        if (!tree) return null;

        // Mulai membangun pohon dari anak-anak direktori ini
        // Fungsi buildTree akan dipanggil untuk setiap anak
        const children = tree.children ? tree.children.map(buildTree) : [];

        return {
            name: name,
            type: "directory",
            path: dirPath,
            children: children
        };
    }

    return null;
}


// --- Eksekusi Utama ---
const output = {
    project: "Laravel App Directory Structure",
    generated_at: new Date().toISOString(),
    structure: {}
};

console.log("🚀 Mulai memindai folder 'app'...");

for (const [key, config] of Object.entries(STRUCTURE)) {
    const result = processDirectory(config.path, key);
    if (result) {
        output.structure[key] = result;
        console.log(`✅ Selesai memproses: ${key}`);
    } else {
        console.log(`⚠️  Dilewati (tidak ditemukan): ${key}`);
    }
}

// 🔥 Nama file output diubah agar lebih deskriptif
const outputFile = "laravel-app-no-content-structure.json";
fs.writeFileSync(outputFile, JSON.stringify(output, null, 2), "utf8");

console.log(`\n🎉 Selesai! Struktur folder 'app' telah disimpan ke: ${outputFile}`);
console.log("\n📁 Struktur yang termasuk dalam output:");
Object.keys(output.structure).forEach(key => {
    console.log(`   • ${key}`);
});