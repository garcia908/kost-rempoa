CREATE DATABASE IF NOT EXISTS `db_kost` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_kost`;

CREATE TABLE IF NOT EXISTS `tb_kamar` (
    `id_kamar` INT(11) NOT NULL AUTO_INCREMENT,
    `no_kamar` VARCHAR(20) NOT NULL,
    `harga_bulanan` INT(11) NOT NULL,
    `status_kamar` ENUM('Kosong', 'Terisi') NOT NULL DEFAULT 'Kosong',
    PRIMARY KEY (`id_kamar`),
    UNIQUE KEY `unik_no_kamar` (`no_kamar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tb_penghuni` (
    `id_penghuni` INT(11) NOT NULL AUTO_INCREMENT,
    `id_kamar` INT(11) NOT NULL,
    `nama_penghuni` VARCHAR(100) NOT NULL,
    `no_hp` VARCHAR(20) NOT NULL,
    `tanggal_masuk` DATE NOT NULL,
    `tanggal_bayar` DATE NOT NULL,
    `lama_sewa` INT(11) NOT NULL,
    `total_bayar` INT(11) NOT NULL,
    `tanggal_jatuh_tempo` DATE NOT NULL,
    `status_bayar` ENUM('Lunas', 'Jatuh Tempo') NOT NULL DEFAULT 'Lunas',
    PRIMARY KEY (`id_penghuni`),
    KEY `idx_id_kamar` (`id_kamar`),
    CONSTRAINT `fk_penghuni_kamar` FOREIGN KEY (`id_kamar`)
        REFERENCES `tb_kamar` (`id_kamar`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `tb_kamar` (`id_kamar`, `no_kamar`, `harga_bulanan`, `status_kamar`) VALUES
(1, 'A-01', 850000, 'Terisi'),
(2, 'A-02', 850000, 'Terisi'),
(3, 'A-03', 1000000, 'Terisi'),
(4, 'B-01', 1200000, 'Kosong'),
(5, 'B-02', 1200000, 'Kosong');

INSERT IGNORE INTO `tb_penghuni` (
    `id_penghuni`,
    `id_kamar`,
    `nama_penghuni`,
    `no_hp`,
    `tanggal_masuk`,
    `tanggal_bayar`,
    `lama_sewa`,
    `total_bayar`,
    `tanggal_jatuh_tempo`,
    `status_bayar`
) VALUES
(1, 1, 'Andi Pratama', '081234567890', '2026-11-01', '2026-11-01', 3, 2550000, '2027-02-01', 'Lunas'),
(2, 2, 'Siti Nurhaliza', '085298765432', '2026-10-15', '2026-11-15', 2, 1700000, '2027-01-15', 'Lunas'),
(3, 3, 'Budi Santoso', '087811223344', '2026-08-10', '2026-09-10', 1, 1000000, '2026-10-10', 'Jatuh Tempo');
