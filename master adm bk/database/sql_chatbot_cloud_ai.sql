-- SQL Script untuk menambahkan pengaturan Cloud AI ke database
-- Jalankan script ini untuk menambahkan pengaturan chatbot cloud AI

-- Tambahkan pengaturan Cloud AI
INSERT INTO app_settings (setting_key, setting_value, setting_description) VALUES
('chatbot_ai_provider', 'gemini', 'AI Provider yang digunakan (gemini, openai, huggingface, ollama)'),
('chatbot_api_key', '', 'API Key untuk cloud AI provider'),
('chatbot_cloud_enabled', '1', 'Status aktifasi cloud AI (1=aktif, 0=nonaktif)'),
('chatbot_fallback_enabled', '1', 'Status fallback ke rule-based (1=aktif, 0=nonaktif)')
ON DUPLICATE KEY UPDATE 
setting_value = VALUES(setting_value),
setting_description = VALUES(setting_description);

-- Update existing chatbot settings jika belum ada
INSERT IGNORE INTO app_settings (setting_key, setting_value, setting_description) VALUES
('chatbot_name', 'SISBK Assistant', 'Nama chatbot yang ditampilkan'),
('chatbot_description', 'Saya siap membantu Anda dengan informasi tentang aplikasi SISBK dan layanan konseling.', 'Deskripsi chatbot'),
('chatbot_status', 'Online', 'Status chatbot (Online, Busy, Away)'),
('chatbot_avatar', 'fas fa-robot', 'Icon avatar chatbot'),
('chatbot_theme', 'modern', 'Tema tampilan chatbot'),
('chatbot_position', 'bottom-right', 'Posisi widget chatbot'),
('chatbot_welcome_message', 'Halo! Saya siap membantu Anda dengan informasi tentang aplikasi SISBK dan layanan konseling. Ada yang bisa saya bantu?', 'Pesan selamat datang'),
('chatbot_show_notification', '1', 'Tampilkan notifikasi badge (1=ya, 0=tidak)'),
('chatbot_auto_open', '0', 'Buka otomatis untuk user baru (1=ya, 0=tidak)'),
('chatbot_quick_actions', '["Apa itu SISBK?", "Cara login ke SISBK", "Fitur dashboard SISBK", "Manajemen kasus siswa", "Laporan dan dokumentasi", "Troubleshooting teknis"]', 'Quick actions untuk chatbot'),
('chatbot_faq', '[{"question":"Apa itu SISBK?","answer":"SISBK adalah sistem manajemen sekolah yang membantu mengelola point siswa, layanan BK, dan laporan akademik."},{"question":"Bagaimana cara login ke SISBK?","answer":"Gunakan username dan password yang diberikan oleh administrator. Pilih jenis login sesuai dengan peran Anda (Siswa, Admin, atau Guru BK)."},{"question":"Apa saja fitur utama SISBK?","answer":"Fitur utama meliputi: Manajemen Point, Layanan BK, Kasus Siswa, Kunjungan Rumah, Laporan Real-time, dan Mobile Friendly."}]', 'FAQ untuk chatbot'),
('chatbot_ollama_enabled', '0', 'Status aktifasi Ollama AI (1=aktif, 0=nonaktif)'),
('chatbot_ollama_url', 'http://localhost:11434', 'URL server Ollama'),
('chatbot_ollama_model', 'llama2:7b', 'Model AI Ollama yang digunakan'),
('chatbot_enabled', '1', 'Status aktifasi chatbot (1=aktif, 0=nonaktif)');

-- Tampilkan status pengaturan
SELECT 
    setting_key,
    setting_value,
    setting_description
FROM app_settings 
WHERE setting_key LIKE 'chatbot_%' 
ORDER BY setting_key;
