-- SQL Script untuk User Tier AI System
-- Menambahkan sistem tier untuk AI provider berdasarkan user

-- Tambahkan kolom tier ke tabel users (jika belum ada)
ALTER TABLE users ADD COLUMN IF NOT EXISTS user_tier ENUM('free', 'pro', 'enterprise') DEFAULT 'free';

-- Tambahkan pengaturan AI tier
INSERT INTO app_settings (setting_key, setting_value, description) VALUES
('ai_tier_system_enabled', '1', 'Status sistem tier AI (1=aktif, 0=nonaktif)'),
('ai_free_tier_provider', 'gemini-flash', 'AI provider untuk user free tier'),
('ai_pro_tier_provider', 'gemini-pro', 'AI provider untuk user pro tier'),
('ai_enterprise_tier_provider', 'openai-gpt4', 'AI provider untuk user enterprise tier'),
('ai_free_tier_limits', '{"daily_requests": 50, "monthly_requests": 1000}', 'Limit untuk free tier'),
('ai_pro_tier_limits', '{"daily_requests": 500, "monthly_requests": 10000}', 'Limit untuk pro tier'),
('ai_enterprise_tier_limits', '{"daily_requests": 5000, "monthly_requests": 100000}', 'Limit untuk enterprise tier'),
('ai_fallback_enabled', '1', 'Fallback ke tier lebih rendah jika limit habis')
ON DUPLICATE KEY UPDATE 
setting_value = VALUES(setting_value),
description = VALUES(description);

-- Tambahkan tabel untuk tracking AI usage
CREATE TABLE IF NOT EXISTS ai_usage_tracking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    tier ENUM('free', 'pro', 'enterprise'),
    provider VARCHAR(50),
    request_count INT DEFAULT 1,
    usage_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_date (user_id, usage_date),
    INDEX idx_tier_date (tier, usage_date)
);

-- Update existing users ke free tier
UPDATE users SET user_tier = 'free' WHERE user_tier IS NULL;
