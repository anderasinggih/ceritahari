import 'dotenv/config';
import mysql from 'mysql2/promise';

async function tableExists(conn, tableName) {
    const [rows] = await conn.execute(
        'SELECT 1 FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? LIMIT 1',
        [tableName],
    );
    return rows.length > 0;
}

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

        if (!(await columnExists(conn, 'themes', 'tier_level'))) {
            await conn.execute("ALTER TABLE themes ADD COLUMN tier_level ENUM('basic','plus','exclusive') NOT NULL DEFAULT 'basic' AFTER map_style_variant");
        }
        if (!(await indexExists(conn, 'themes', 'themes_tier_idx'))) {
            await conn.execute('ALTER TABLE themes ADD INDEX themes_tier_idx (tier_level)');
        }
        if (!(await columnExists(conn, 'themes', 'base_price'))) {
            await conn.execute('ALTER TABLE themes ADD COLUMN base_price BIGINT NOT NULL DEFAULT 0 AFTER tier_level');
        }
        if (!(await columnExists(conn, 'themes', 'strike_price'))) {
            await conn.execute('ALTER TABLE themes ADD COLUMN strike_price BIGINT NULL AFTER base_price');
        }
        if (!(await columnExists(conn, 'themes', 'photo_price'))) {
            await conn.execute('ALTER TABLE themes ADD COLUMN photo_price BIGINT NOT NULL DEFAULT 0 AFTER strike_price');
        }
        if (!(await columnExists(conn, 'themes', 'video_price'))) {
            await conn.execute('ALTER TABLE themes ADD COLUMN video_price BIGINT NOT NULL DEFAULT 0 AFTER photo_price');
        }

        if (!(await columnExists(conn, 'packages', 'allowed_theme_tiers_json'))) {
            await conn.execute('ALTER TABLE packages ADD COLUMN allowed_theme_tiers_json JSON NULL AFTER remove_branding');
            await conn.execute("UPDATE packages SET allowed_theme_tiers_json = '[\"basic\"]' WHERE code = 'dasar'");
            await conn.execute("UPDATE packages SET allowed_theme_tiers_json = '[\"basic\",\"plus\"]' WHERE code = 'lengkap'");
            await conn.execute("UPDATE packages SET allowed_theme_tiers_json = '[\"basic\",\"plus\",\"exclusive\"]' WHERE code = 'prioritas'");
            await conn.execute("UPDATE packages SET allowed_theme_tiers_json = '[\"basic\"]' WHERE allowed_theme_tiers_json IS NULL");
            await conn.execute('ALTER TABLE packages MODIFY COLUMN allowed_theme_tiers_json JSON NOT NULL');
        }

        if (!(await columnExists(conn, 'promos', 'strike_price'))) {
            await conn.execute('ALTER TABLE promos ADD COLUMN strike_price BIGINT NULL AFTER max_discount_amount');
        }

        await conn.execute('ALTER TABLE orders MODIFY COLUMN package_id INT NULL');
        if (!(await columnExists(conn, 'orders', 'selected_options_json'))) {
            await conn.execute('ALTER TABLE orders ADD COLUMN selected_options_json JSON NULL AFTER total_amount');
        }

        if (!(await tableExists(conn, 'testimonials'))) {
            await conn.execute(`
                CREATE TABLE testimonials (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    user_id INT NULL,
                    invitation_id INT NULL,
                    author_name VARCHAR(120) NOT NULL,
                    author_role VARCHAR(120) NULL,
                    rating INT NOT NULL DEFAULT 5,
                    message TEXT NOT NULL,
                    is_published BOOLEAN NOT NULL DEFAULT FALSE,
                    sort_order INT NOT NULL DEFAULT 0,
                    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX testimonials_published_idx (is_published),
                    INDEX testimonials_user_idx (user_id),
                    CONSTRAINT testimonials_user_fk FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
                    CONSTRAINT testimonials_inv_fk FOREIGN KEY (invitation_id) REFERENCES invitations(id) ON DELETE SET NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            `);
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
