-- SQL untuk menambahkan pengaturan chatbot ke database ePoint
-- Jalankan script ini untuk mengaktifkan pengaturan chatbot

-- Pengaturan Dasar Chatbot
INSERT INTO app_settings (setting_key, setting_value) VALUES 
('chatbot_enabled', '1'),
('chatbot_name', 'ePoint Assistant'),
('chatbot_description', 'Saya siap membantu Anda dengan informasi tentang aplikasi ePoint dan layanan konseling.'),
('chatbot_status', 'Online'),
('chatbot_avatar', 'fas fa-robot'),
('chatbot_theme', 'modern'),
('chatbot_position', 'bottom-right'),
('chatbot_welcome_message', 'Halo! Saya ePoint Assistant. Saya siap membantu Anda dengan informasi tentang aplikasi ePoint dan layanan konseling. Ada yang bisa saya bantu?');

-- Pengaturan Tampilan
INSERT INTO app_settings (setting_key, setting_value) VALUES 
('chatbot_show_notification', '1'),
('chatbot_auto_open', '0');

-- Quick Actions (JSON format)
INSERT INTO app_settings (setting_key, setting_value) VALUES 
('chatbot_quick_actions', '["Apa itu ePoint?","Cara login ke ePoint","Fitur dashboard ePoint","Manajemen kasus siswa","Laporan dan dokumentasi","Troubleshooting teknis"]');

-- FAQ (JSON format)
INSERT INTO app_settings (setting_key, setting_value) VALUES 
('chatbot_faq', '[{"question":"Apa itu ePoint?","answer":"ePoint adalah sistem manajemen sekolah yang membantu mengelola point siswa, layanan BK, dan laporan akademik."},{"question":"Bagaimana cara login ke ePoint?","answer":"Gunakan username dan password yang diberikan oleh administrator. Pilih jenis login sesuai dengan peran Anda (Siswa, Admin, atau Guru BK)."},{"question":"Apa saja fitur utama ePoint?","answer":"Fitur utama meliputi: Manajemen Point, Layanan BK, Kasus Siswa, Kunjungan Rumah, Laporan Real-time, dan Mobile Friendly."}]');

-- Informasi Aplikasi untuk Chatbot
INSERT INTO app_settings (setting_key, setting_value) VALUES 
('chatbot_app_features', 'Manajemen Point, Layanan BK, Kasus Siswa, Kunjungan Rumah, Laporan Real-time, Mobile Friendly');

-- Pengaturan Ollama AI
INSERT INTO app_settings (setting_key, setting_value) VALUES 
('chatbot_ollama_enabled', '0'),
('chatbot_ollama_url', 'http://localhost:11434'),
('chatbot_ollama_model', 'llama2:7b');

-- Update existing settings if they exist
UPDATE app_settings SET setting_value = '1' WHERE setting_key = 'chatbot_enabled';
UPDATE app_settings SET setting_value = 'ePoint Assistant' WHERE setting_key = 'chatbot_name';
UPDATE app_settings SET setting_value = 'Saya siap membantu Anda dengan informasi tentang aplikasi ePoint dan layanan konseling.' WHERE setting_key = 'chatbot_description';
UPDATE app_settings SET setting_value = 'Online' WHERE setting_key = 'chatbot_status';
UPDATE app_settings SET setting_value = 'fas fa-robot' WHERE setting_key = 'chatbot_avatar';
UPDATE app_settings SET setting_value = 'modern' WHERE setting_key = 'chatbot_theme';
UPDATE app_settings SET setting_value = 'bottom-right' WHERE setting_key = 'chatbot_position';
UPDATE app_settings SET setting_value = 'Halo! Saya ePoint Assistant. Saya siap membantu Anda dengan informasi tentang aplikasi ePoint dan layanan konseling. Ada yang bisa saya bantu?' WHERE setting_key = 'chatbot_welcome_message';
UPDATE app_settings SET setting_value = '1' WHERE setting_key = 'chatbot_show_notification';
UPDATE app_settings SET setting_value = '0' WHERE setting_key = 'chatbot_auto_open';
UPDATE app_settings SET setting_value = '["Apa itu ePoint?","Cara login ke ePoint","Fitur dashboard ePoint","Manajemen kasus siswa","Laporan dan dokumentasi","Troubleshooting teknis"]' WHERE setting_key = 'chatbot_quick_actions';
UPDATE app_settings SET setting_value = '[{"question":"Apa itu ePoint?","answer":"ePoint adalah sistem manajemen sekolah yang membantu mengelola point siswa, layanan BK, dan laporan akademik."},{"question":"Bagaimana cara login ke ePoint?","answer":"Gunakan username dan password yang diberikan oleh administrator. Pilih jenis login sesuai dengan peran Anda (Siswa, Admin, atau Guru BK)."},{"question":"Apa saja fitur utama ePoint?","answer":"Fitur utama meliputi: Manajemen Point, Layanan BK, Kasus Siswa, Kunjungan Rumah, Laporan Real-time, dan Mobile Friendly."}]' WHERE setting_key = 'chatbot_faq';
UPDATE app_settings SET setting_value = 'Manajemen Point, Layanan BK, Kasus Siswa, Kunjungan Rumah, Laporan Real-time, Mobile Friendly' WHERE setting_key = 'chatbot_app_features';
UPDATE app_settings SET setting_value = '0' WHERE setting_key = 'chatbot_ollama_enabled';
UPDATE app_settings SET setting_value = 'http://localhost:11434' WHERE setting_key = 'chatbot_ollama_url';
UPDATE app_settings SET setting_value = 'llama2:7b' WHERE setting_key = 'chatbot_ollama_model';
