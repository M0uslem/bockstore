CREATE DATABASE IF NOT EXISTS library;
USE library;

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    auteur VARCHAR(255) NOT NULL,
    prix FLOAT NOT NULL,
    description TEXT,
    image VARCHAR(255),
    stock INT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO users (username, password)
VALUES ('mouslem', 'mouslem123')
ON DUPLICATE KEY UPDATE username = username;

INSERT INTO books (titre, auteur, prix, description, image, stock) VALUES
('أب غني أب فقير', 'روبرت كيوساكي', 13.50, 'كتاب في تطوير الذات وبناء الوعي المالي.', 'https://covers.openlibrary.org/b/isbn/9781612681139-L.jpg', 20),
('العادات السبع للناس الأكثر فاعلية', 'ستيفن كوفي', 14.20, 'يركز على عادات النجاح الشخصي والمهني.', 'https://covers.openlibrary.org/b/isbn/9780743269513-L.jpg', 18),
('العادات الذرية', 'جيمس كلير', 12.90, 'خطوات عملية لتغيير السلوك وبناء عادات جيدة.', 'https://covers.openlibrary.org/b/isbn/9780735211292-L.jpg', 22),
('فكر وازدد ثراءً', 'نابليون هيل', 11.80, 'مبادئ ذهنية لتحقيق النجاح المالي والمهني.', 'https://covers.openlibrary.org/b/isbn/9781585424337-L.jpg', 19),
('قوة اللحظة الحاضرة', 'إيكهارت تولي', 15.00, 'دعوة للوعي باللحظة الحالية والتوازن الداخلي.', 'https://covers.openlibrary.org/b/isbn/9781577314806-L.jpg', 14),
('كيف تكسب الأصدقاء وتؤثر في الناس', 'ديل كارنيجي', 13.10, 'أساليب فعالة للتواصل وبناء العلاقات.', 'https://covers.openlibrary.org/b/isbn/9780671027032-L.jpg', 24),
('البحث عن المعنى', 'فيكتور فرانكل', 12.40, 'تجربة إنسانية حول المعنى والصمود النفسي.', 'https://covers.openlibrary.org/b/isbn/9780807014295-L.jpg', 16),
('الخيميائي', 'باولو كويلو', 10.90, 'رحلة رمزية لاكتشاف الذات وتحقيق الحلم.', 'https://covers.openlibrary.org/b/isbn/9780061122415-L.jpg', 21),
('مقدمة ابن خلدون', 'ابن خلدون', 18.50, 'مرجع تأسيسي في التاريخ والعمران والاجتماع.', 'https://covers.openlibrary.org/b/isbn/9780691166285-L.jpg', 12),
('الكامل في التاريخ', 'ابن الأثير', 19.30, 'موسوعة تاريخية توثق أحداثا عبر عصور متعددة.', 'https://covers.openlibrary.org/b/isbn/9782745153074-L.jpg', 10),
('فتوح البلدان', 'البلاذري', 17.60, 'يتناول تاريخ الفتوح وتنظيم الأمصار.', 'https://covers.openlibrary.org/b/isbn/9786144161425-L.jpg', 11),
('تاريخ الرسل والملوك', 'الطبري', 20.00, 'أحد أهم المصادر في التاريخ الإسلامي المبكر.', 'https://covers.openlibrary.org/b/isbn/9789004045418-L.jpg', 9),
('صبح الأعشى', 'القلقشندي', 16.80, 'موسوعة أدبية تاريخية في شؤون الدولة والكتابة.', 'https://covers.openlibrary.org/b/isbn/9789953282750-L.jpg', 13),
('البداية والنهاية', 'ابن كثير', 21.20, 'سرد تاريخي يبدأ من الخلق حتى أحداث متأخرة.', 'https://covers.openlibrary.org/b/isbn/9789953431202-L.jpg', 8);
