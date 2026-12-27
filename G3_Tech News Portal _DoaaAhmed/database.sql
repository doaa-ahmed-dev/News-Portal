CREATE DATABASE IF NOT EXISTS tech_news_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tech_news_portal;

DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255),
    category_id INT NOT NULL,
    status ENUM('draft', 'published') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
);

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

INSERT INTO categories (id, name, description) VALUES
(1, 'Artificial Intelligence', 'AI tools, chatbots and machine learning news.'),
(2, 'Cybersecurity', 'Staying safe online: scams, passwords and protection.'),
(3, 'Gadgets', 'Phones, laptops, routers and other devices.'),
(4, 'Programming', 'Languages, frameworks and tips for developers.');

INSERT INTO posts (id, title, content, image, category_id, status, created_at) VALUES
(1, 'AI on Your Phone: Why On-Device Intelligence Matters',
'The newest phones can run AI models directly on the device, without sending everything to the cloud. Voice notes are written out, photos are improved and messages are translated even without internet.

On-device AI has two big advantages. The first is privacy, because personal data stays on the phone. The second is speed, because there is no waiting for a far-away server. The disadvantage is that phone models are smaller than cloud models, so they cannot do everything.

Good to know: features like live translation and photo search often work offline. When you buy a new phone, check how many years of updates it gets, because on-device AI features improve with software updates.',
'on-device-ai.jpg', 1, 'published', '2026-11-20 10:00:00'),
(2, 'How AI Is Helping Doctors Detect Diseases Earlier',
'Hospitals now use AI systems that read X-rays and medical scans and highlight suspicious areas for the doctors. In some studies, these systems found early signs of diseases that human eyes missed.

The AI does not replace the doctor. It works like a second pair of eyes: it marks the areas that need attention, and the doctor makes the final decision and explains it to the patient.

Experts say the biggest challenge is trust and testing. Every AI medical tool must be tested on thousands of patients before hospitals can depend on it.',
'ai-medicine.jpg', 1, 'published', '2026-11-21 12:30:00'),
(3, 'QR Code Scams: Think Twice Before You Scan',
'QR codes are everywhere now: restaurant menus, parking meters and posters. Scammers have started placing fake QR code stickers on top of the real ones. Scanning the fake code opens a website that steals card numbers or passwords.

Warning signs: a sticker placed over another code, a poster that asks for payment details, and a link that looks strange after you scan it.

Stay safe: check that the code is printed and not a sticker, read the link before you open it, and never enter card details on a page you reached from a random code.',
'qr-scam.jpg', 2, 'published', '2026-11-22 09:15:00'),
(4, 'Two-Factor Authentication: 5 Minutes That Protect Your Accounts',
'Two-factor authentication (2FA) adds a second step after your password, usually a code from an app or a text message. Even if someone steals your password, they cannot enter your account without the second step.

Turning it on takes about five minutes. Open the security settings of your email or social media account, choose two-factor authentication, and follow the steps. An authenticator app is safer than SMS codes.

Start with your email account, because it can reset all your other passwords. Then add 2FA to your social media, banking and school accounts.',
'two-factor.jpg', 2, 'published', '2026-11-23 15:45:00'),
(5, 'Smart Rings and AI Pins: The New Wave of Wearable Gadgets',
'Wearable technology is moving beyond the smartwatch. Smart rings measure sleep, heart rate and daily activity inside a tiny ring that needs charging only once a week.

New devices like AI pins and smart glasses try to answer questions and take photos without a screen. They are interesting ideas, but they are still expensive and not always useful in daily life.

Advice for buyers: choose the device that solves a real problem for you, such as sleep tracking or quick notifications, and check the battery life and privacy settings before you pay.',
'wearables.jpg', 3, 'published', '2026-11-24 11:00:00'),
(6, 'USB-C Everywhere: One Charger for All Your Devices',
'New rules in many countries require phones, tablets and laptops to use the same USB-C port. This means one cable and one charger can power almost every device you own.

The benefits are clear: less electronic waste, fewer cables in your bag, and no more searching for the "right" charger at a friend''s house.

When you buy a cable, check its power rating. A good 60W or 100W USB-C cable can charge a laptop, while a cheap cable may charge it very slowly.',
'usbc.jpg', 3, 'published', '2026-11-25 14:20:00'),
(7, 'Python or JavaScript? Choosing Your First Programming Language',
'Students often ask which programming language to learn first. Python has clean, simple syntax and is popular in AI, data science and school courses. JavaScript runs in every browser and powers interactive websites.

The good news: your first language teaches the ideas that all languages share, such as variables, loops, conditions and functions. Switching to a second language later is much easier.

A simple rule: if you like data, AI or automation, start with Python. If you like websites and design, start with JavaScript. The most important step is to build small projects, like this news portal.',
'python-js.jpg', 4, 'published', '2026-11-26 16:10:00'),
(8, 'Brain-Computer Interfaces Explained (coming soon)', 'This article is still a draft. It will explain how brain-computer interfaces read brain signals and how they can help people with disabilities.', 'brain-interface.jpg', 1, 'draft', '2026-11-27 09:00:00');

INSERT INTO comments (post_id, name, email, comment, created_at) VALUES
(1, 'Sara', 'sara@example.com', 'I tried live translation offline on a trip. It really works without internet!', '2026-11-20 18:05:00'),
(3, 'Omar', 'omar@example.com', 'A fake QR code almost got me at a parking meter last month. Great warning.', '2026-11-22 20:40:00'),
(7, 'Mona', 'mona@example.com', 'We started with Python at school, now I want to try JavaScript for websites.', '2026-11-24 09:30:00');

INSERT INTO users (username, password) VALUES ('admin', '$2y$10$VqCQk/5iJbuyLRi3qPLT7Ovf5OvbRwq48uOdL132e884M6EgmijR6');
