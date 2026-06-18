<?php
header('Content-Type: application/json; charset=utf-8');

$storageDir = __DIR__ . DIRECTORY_SEPARATOR . 'storage';
$contentFile = $storageDir . DIRECTORY_SEPARATOR . 'content.json';

function defaultContent(): array
{
    return [
        'profile' => [
            'name' => 'Muhammad Rayhan',
            'role' => 'Full-Stack Developer',
            'headline' => 'Saya membangun aplikasi web yang rapi, aman, dan mudah dipakai.',
            'summary' => 'Saya fokus pada pengembangan sistem informasi, automasi proses, dan integrasi aplikasi yang membantu pekerjaan berjalan lebih efisien.',
            'about' => 'Saya terbiasa mengerjakan aplikasi dari perancangan database, backend, UI, sampai automasi laporan. Prioritas saya adalah struktur yang jelas, alur kerja yang praktis, dan hasil yang mudah dipelihara.',
            'email' => 'rayhan@example.com',
            'github' => 'https://github.com/',
            'photo' => 'profile.jpeg',
            'cv' => '',
        ],
        'stats' => [
            ['value' => '2025', 'label' => 'Internship'],
            ['value' => '4+', 'label' => 'Area stack'],
            ['value' => '2', 'label' => 'Project utama'],
        ],
        'education' => [
            [
                'period' => '2022 - Sekarang',
                'school' => 'Universitas / Kampus Anda',
                'degree' => 'Program Studi Sistem Informasi',
                'details' => [
                    'Fokus pada pengembangan aplikasi web, database, dan analisis sistem.',
                    'Aktif mengerjakan project berbasis kebutuhan bisnis dan operasional.',
                ],
            ],
        ],
        'experiences' => [
            [
                'period' => '2025',
                'role' => 'Full-Stack Developer Intern',
                'company' => 'Kementerian Ketenagakerjaan RI',
                'achievements' => [
                    'Mengembangkan sistem pelaporan digital berbasis web untuk pengelolaan data ketenagakerjaan.',
                    'Merancang struktur database untuk mendukung pengolahan data yang lebih efisien.',
                    'Meningkatkan keamanan input melalui validasi dan pencegahan SQL Injection.',
                    'Mengotomatisasi proses pembuatan laporan menggunakan Google Apps Script.',
                ],
            ],
        ],
        'organizations' => [
            [
                'period' => '2024 - 2025',
                'role' => 'Anggota Divisi Teknologi',
                'organization' => 'Organisasi Kampus / Komunitas',
                'achievements' => [
                    'Mendukung kebutuhan teknis kegiatan organisasi.',
                    'Membantu dokumentasi data dan publikasi digital.',
                ],
            ],
        ],
        'certifications' => [
            [
                'year' => '2025',
                'title' => 'Sertifikasi Web Development',
                'issuer' => 'Penyelenggara Sertifikasi',
                'credential' => 'Credential ID',
                'image' => '',
                'skills' => ['Web Development', 'Backend', 'Database'],
            ],
        ],
        'projects' => [
            [
                'title' => 'Wajib Lapor Ketenagakerjaan (WLKP) System',
                'desc' => 'Sistem pelaporan digital untuk membantu pengelolaan data ketenagakerjaan dan inspeksi.',
                'tech' => ['Laravel', 'PostgreSQL', 'Tailwind CSS'],
                'image' => 'wlkp.png',
            ],
            [
                'title' => 'Automated Credential ID Generator',
                'desc' => 'Automasi pembuatan ID card fisik dari database Excel ke format cetak yang siap digunakan.',
                'tech' => ['Excel VBA', 'Microsoft Word', 'Automation'],
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=900&q=80',
            ],
        ],
        'skills' => [
            ['category' => 'Frontend', 'items' => ['Vue 3', 'JavaScript', 'Tailwind CSS', 'Vite']],
            ['category' => 'Backend', 'items' => ['Laravel', 'PHP', 'REST API']],
            ['category' => 'Database', 'items' => ['PostgreSQL', 'MySQL', 'Data Modeling']],
            ['category' => 'Tools', 'items' => ['Git', 'WSL Ubuntu', 'Excel VBA', 'Vercel']],
        ],
    ];
}

function ensureStorage(string $storageDir): void
{
    if (!is_dir($storageDir) && !mkdir($storageDir, 0755, true)) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Folder storage belum bisa dibuat.']);
        exit;
    }
}

function readContent(string $contentFile, string $storageDir): array
{
    ensureStorage($storageDir);

    if (!is_file($contentFile)) {
        $default = defaultContent();
        file_put_contents($contentFile, json_encode($default, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
        return $default;
    }

    $content = json_decode(file_get_contents($contentFile), true);
    return is_array($content) ? $content : defaultContent();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode([
        'success' => true,
        'data' => readContent($contentFile, $storageDir),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode request tidak didukung.']);
    exit;
}

$payload = json_decode(file_get_contents('php://input'), true);

if (!is_array($payload) || !isset($payload['data']) || !is_array($payload['data'])) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Format data tidak valid.']);
    exit;
}

ensureStorage($storageDir);

$saved = file_put_contents(
    $contentFile,
    json_encode($payload['data'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    LOCK_EX
);

if ($saved === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Konten belum bisa disimpan.']);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Konten website berhasil disimpan.']);
