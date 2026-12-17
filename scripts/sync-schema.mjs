import 'dotenv/config';
import mysql from 'mysql2/promise';

async function columnExists(conn, tableName, columnName) {
    const [rows] = await conn.execute(
        'SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1',
        [tableName, columnName],
    );
    return rows.length > 0;
}

async function indexExists(conn, tableName, indexName) {
    const [rows] = await conn.execute(
        'SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1',
        [tableName, indexName],
    );
    return rows.length > 0;
}

async function main() {
    const dsn = process.env.DATABASE_URL;
    if (!dsn) {
        throw new Error('DATABASE_URL tidak ditemukan di .env');
    }

    const conn = await mysql.createConnection(dsn);
    try {
        if (!(await columnExists(conn, 'users', 'crm_stage'))) {
            await conn.execute(
                "ALTER TABLE users ADD COLUMN crm_stage ENUM('baru','prospek','aktif','prioritas','tidak_aktif') NOT NULL DEFAULT 'baru' AFTER role",
            );
        }
        if (!(await columnExists(conn, 'users', 'crm_note'))) {
            await conn.execute('ALTER TABLE users ADD COLUMN crm_note VARCHAR(300) NULL AFTER crm_stage');
        }

        await conn.execute('ALTER TABLE music_tracks MODIFY COLUMN file_path VARCHAR(255) NULL');
        if (!(await columnExists(conn, 'music_tracks', 'youtube_url'))) {
            await conn.execute('ALTER TABLE music_tracks ADD COLUMN youtube_url VARCHAR(255) NULL AFTER file_path');
        }
        if (!(await columnExists(conn, 'music_tracks', 'start_seconds'))) {
            await conn.execute('ALTER TABLE music_tracks ADD COLUMN start_seconds INT NOT NULL DEFAULT 0 AFTER youtube_url');
        }

        if (!(await columnExists(conn, 'wishes', 'visitor_hash'))) {
            await conn.execute('ALTER TABLE wishes ADD COLUMN visitor_hash VARCHAR(64) NULL AFTER guest_id');
        }
        if (!(await indexExists(conn, 'wishes', 'wishes_inv_visitor_idx'))) {
            await conn.execute('ALTER TABLE wishes ADD INDEX wishes_inv_visitor_idx (invitation_id, visitor_hash)');
        }
        if (!(await indexExists(conn, 'wishes', 'wishes_inv_guest_idx'))) {
            await conn.execute('ALTER TABLE wishes ADD INDEX wishes_inv_guest_idx (invitation_id, guest_id)');
        }

        console.log('Sinkronisasi skema MySQL selesai.');
    } finally {
        await conn.end();
    }
}

main().catch((err) => {
    console.error(err);
    process.exit(1);
});
