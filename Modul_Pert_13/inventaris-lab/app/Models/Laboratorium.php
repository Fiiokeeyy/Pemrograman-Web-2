<?php

namespace App\Models;

class Laboratorium
{
    // Data statis ruang laboratorium komputer (minimal 5 data)
    private static $data_lab = [
        [
            'kode_lab'          => 'LAB-01',
            'nama_lab'          => 'Laboratorium Pemrograman Komputer Dasar',
            'penanggung_jawab'  => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc'      => 40,
            'status'            => 'Tersedia',
            'fasilitas'         => '40 PC Core i5 Gen 12, RAM 16GB, SSD NVMe 512GB, Proyektor Full HD, AC Split 2 PK (2 Unit), Smart Whiteboard, Gigabit LAN Switch, High-Speed Internet 100 Mbps.'
        ],
        [
            'kode_lab'          => 'LAB-02',
            'nama_lab'          => 'Laboratorium Jaringan & Keamanan Siber',
            'penanggung_jawab'  => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc'      => 35,
            'status'            => 'Sedang Maintenance',
            'fasilitas'         => '35 PC Core i7, Rack Server Dell PowerEdge, Cisco Router & Switch 24-Port, Patch Panel Cat6, Crimping Tool Kit & Fluke Cable Tester, AC 2 PK, UPS Backup 3000VA.'
        ],
        [
            'kode_lab'          => 'LAB-03',
            'nama_lab'          => 'Laboratorium Rekayasa Perangkat Lunak & Basis Data',
            'penanggung_jawab'  => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc'      => 45,
            'status'            => 'Tersedia',
            'fasilitas'         => '45 PC Core i7 Gen 13, Dual Monitor IPS 24 inch, RAM 32GB, Local PostgreSQL & Redis Server, Sound System Kelas, AC Split 2.5 PK, Audio Visual Recorder untuk Pembelajaran.'
        ],
        [
            'kode_lab'          => 'LAB-04',
            'nama_lab'          => 'Laboratorium Kecerdasan Buatan & Multimedia',
            'penanggung_jawab'  => 'Aufa Wafi Dhaifullah, S.Kom., M.Cs.',
            'kapasitas_pc'      => 30,
            'status'            => 'Tersedia',
            'fasilitas'         => '30 Workstation PC Core i9, GPU NVIDIA RTX 4080 16GB, RAM 64GB DDR5, Meta Quest 3 VR Headsets, Drawing Tablet Wacom, Layar Interaktif Touchscreen 75 inch.'
        ],
        [
            'kode_lab'          => 'LAB-05',
            'nama_lab'          => 'Laboratorium Cloud Computing & Riset Mandiri',
            'penanggung_jawab'  => 'Hendra Saputra, S.T., M.Kom.',
            'kapasitas_pc'      => 25,
            'status'            => 'Sedang Maintenance',
            'fasilitas'         => '25 PC Core i7, Akses Dedicated Kubernetes Cluster, Fiber Optic 1 Gbps, Genset Otomatis, Smart Door Lock RFID, Fingerprint Scanner, AC 2 PK.'
        ],
    ];

    // Method 1: Mengembalikan seluruh data lab
    public static function ambilSemuaLab()
    {
        return self::$data_lab;
    }

    // Method 2: Mengembalikan satu data lab spesifik berdasarkan kode (misal: LAB-01)
    public static function cariKodeLab($kode)
    {
        foreach (self::$data_lab as $lab) {
            // Case-insensitive comparison
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    // Method 3: Mengembalikan daftar lab berdasarkan statusnya
    public static function filterBerdasarkanStatus($status)
    {
        $hasil_filter = [];
        $status_cari = strtolower(trim($status));

        foreach (self::$data_lab as $lab) {
            $status_lab = strtolower(trim($lab['status']));

            // Mendukung pencarian "tersedia" atau "maintenance"
            if ($status_cari === 'maintenance' || $status_cari === 'sedang maintenance') {
                if (str_contains($status_lab, 'maintenance')) {
                    $hasil_filter[] = $lab;
                }
            } elseif ($status_cari === 'tersedia') {
                if ($status_lab === 'tersedia') {
                    $hasil_filter[] = $lab;
                }
            } elseif ($status_lab === $status_cari) {
                $hasil_filter[] = $lab;
            }
        }

        return $hasil_filter;
    }
}
