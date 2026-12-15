import fs from 'node:fs';
import path from 'node:path';

const rootDir = process.cwd();
const scanDirs = [
    'app',
    'database/migrations',
    'database/seeders',
    'routes',
    'resources/views',
    'resources/js',
    'resources/css',
    'tests',
    'scripts',
];

const violations = [];

function walk(dir) {
    if (!fs.existsSync(dir)) {
        return;
    }
    for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
        const fullPath = path.join(dir, entry.name);
        if (entry.isDirectory()) {
            walk(fullPath);
            continue;
        }
        checkFile(fullPath);
    }
}

function checkFile(filePath) {
    const ext = path.extname(filePath);
    const rel = path.relative(rootDir, filePath);
    const allowedExt = ['.php', '.js', '.mjs', '.css'];
    if (!allowedExt.includes(ext)) {
        return;
    }

    const content = fs.readFileSync(filePath, 'utf8');
    const isBlade = filePath.endsWith('.blade.php');
    const isCheckerSelf = rel === 'scripts/check-rules.mjs';

    if (isCheckerSelf) {
        return;
    }

    const lines = content.split('\n');
    lines.forEach((line, idx) => {
        const lineNo = idx + 1;
        const trimmed = line.trim();

        if (isBlade) {
            if (/\{\{--/.test(line) || /<!--/.test(line)) {
                violations.push(`${rel}:${lineNo} -> Forbidden Blade/HTML comment`);
            }
            if (/\s:?style\s*=/.test(line)) {
                violations.push(`${rel}:${lineNo} -> Forbidden inline style attribute`);
            }
            return;
        }

        if (ext === '.php' || ext === '.js' || ext === '.mjs') {
            if (trimmed.startsWith('//') || trimmed.startsWith('/*') || trimmed.startsWith('* ') || trimmed === '*/') {
                violations.push(`${rel}:${lineNo} -> Forbidden comment`);
            }
            if (ext === '.php' && trimmed.startsWith('#') && !trimmed.startsWith('#[')) {
                violations.push(`${rel}:${lineNo} -> Forbidden hash comment`);
            }
            if (/(?<!:)\/\//.test(line.replace(/(['"`])(?:\\.|(?!\1).)*\1/g, ''))) {
                violations.push(`${rel}:${lineNo} -> Forbidden inline slash comment`);
            }
        }

        if (ext === '.css') {
            const withoutStrings = line.replace(/(['"])(?:\\.|(?!\1).)*\1/g, '');
            if (/\/\*/.test(withoutStrings)) {
                violations.push(`${rel}:${lineNo} -> Forbidden CSS comment`);
            }
        }
    });
}

for (const dir of scanDirs) {
    walk(path.join(rootDir, dir));
}

if (violations.length > 0) {
    console.error('Rule check failed:');
    for (const v of violations) {
        console.error(`  - ${v}`);
    }
    process.exit(1);
}

console.log('Rule check passed: Zero Comments & Zero Inline Style verified.');
