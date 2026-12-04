-- ============================================================
-- Seed dữ liệu author, publisher, book_author, book_publisher
-- từ dữ liệu sách hiện có trong bảng book
-- ============================================================

-- ----------------------
-- AUTHORS (22 tác giả)
-- ----------------------
INSERT INTO author (AuthorID, Name, Status) VALUES
(1,  'Adam Silvera',               1),
(2,  'Madeline Miller',            1),
(3,  'Ransom Riggs',               1),
(4,  'Harry Kemelman',             1),
(5,  'Peter Swanson',              1),
(6,  'Sui Ishida',                 1),
(7,  'Richard Powers',             1),
(8,  'Kristin Hannah',             1),
(9,  'Nguyễn Văn Hiển',           1),
(10, 'Nguyễn Lăng Bình',          1),
(11, 'Antoine de Saint-Exupéry',  1),
(12, 'Đỗ Hồng Ngọc',              1),
(13, 'Hà Nhi',                    1),
(14, 'Stephen Hawking',           1),
(15, 'Leonard Mlodinow',          1),
(16, 'Henry Brighton',            1),
(17, 'Howard Selina',             1),
(18, 'Đỗ Anh Thư',               1),
(19, 'Mary Turner Thomson',       1),
(20, 'Matt Haig',                 1),
(21, 'Sarah Pearse',              1),
(22, 'J.K. Rowling',              1);

-- ----------------------
-- PUBLISHERS (20 NXB)
-- ----------------------
INSERT INTO publisher (PublisherID, Name, Status) VALUES
(1,  'Quill Tree Books',                                    1),
(2,  'Bloomsbury Publishing',                              1),
(3,  'Dutton Books for Young Readers',                     1),
(4,  'Fawcett Books',                                      1),
(5,  'William Morrow Paperbacks',                          1),
(6,  'VIZ Media',                                          1),
(7,  'Penguin',                                            1),
(8,  'St. Martins Press',                                  1),
(9,  'Nhà Xuất Bản Chính Trị Quốc Gia Sự Thật',          1),
(10, 'Nhà xuất bản Đại Học Sư Phạm Hà Nội',              1),
(11, 'Nhà xuất bản Thanh niên',                           1),
(12, 'NXB Tổng hợp thành phố Hồ Chí Minh',               1),
(13, 'NXB Phụ nữ Việt Nam',                               1),
(14, 'NXB Trẻ',                                           1),
(15, 'NXB Dân Trí',                                       1),
(16, 'NXB Tri Thức',                                      1),
(17, 'Little A',                                           1),
(18, 'Canongate Books',                                    1),
(19, 'Viking',                                             1),
(20, 'Bloomsbury Children',                                1);

-- ----------------------
-- BOOK_AUTHOR
-- ----------------------
INSERT INTO book_author (BookID, AuthorID, SortOrder) VALUES
(1,  1,  0),   -- They Both Die At The End        → Adam Silvera
(2,  2,  0),   -- The Song Of Achilles            → Madeline Miller
(3,  3,  0),   -- The Desolations of Devils Acre  → Ransom Riggs
(4,  4,  0),   -- That Day the Rabbi Left Town    → Harry Kemelman
(5,  5,  0),   -- Eight Perfect Murders           → Peter Swanson
(6,  6,  0),   -- Tokyo Ghoul Monster Edition     → Sui Ishida
(7,  7,  0),   -- The Other Story                 → Richard Powers
(8,  8,  0),   -- The Four Winds                  → Kristin Hannah
(9,  9,  0),   -- Kinh tế Việt Nam                → Nguyễn Văn Hiển
(10, 10, 0),   -- Phương pháp dạy học tích cực   → Nguyễn Lăng Bình
(11, 11, 0),   -- Hoàng Tử bé                    → Antoine de Saint-Exupéry
(12, 12, 0),   -- Có một con mắt sách             → Đỗ Hồng Ngọc
(13, 13, 0),   -- Truyện hay cho bé tập 3         → Hà Nhi
(14, 14, 0),   -- Bản thiết kế vĩ đại             → Stephen Hawking
(14, 15, 1),   -- Bản thiết kế vĩ đại             → Leonard Mlodinow
(15, 16, 0),   -- Dẫn nhập ngắn về khoa học AI   → Henry Brighton
(15, 17, 1),   -- Dẫn nhập ngắn về khoa học AI   → Howard Selina
(16, 18, 0),   -- Triết học khoa học              → Đỗ Anh Thư
(17, 19, 0),   -- The Psychopath                  → Mary Turner Thomson
(18, 20, 0),   -- The midnight library            → Matt Haig
(19, 21, 0),   -- The Sanatorium                  → Sarah Pearse
(20, 22, 0);   -- Harry Potter                    → J.K. Rowling

-- ----------------------
-- BOOK_PUBLISHER
-- ----------------------
INSERT INTO book_publisher (BookID, PublisherID) VALUES
(1,  1),   -- They Both Die At The End        → Quill Tree Books
(2,  2),   -- The Song Of Achilles            → Bloomsbury Publishing
(3,  3),   -- The Desolations of Devils Acre  → Dutton Books for Young Readers
(4,  4),   -- That Day the Rabbi Left Town    → Fawcett Books
(5,  5),   -- Eight Perfect Murders           → William Morrow Paperbacks
(6,  6),   -- Tokyo Ghoul Monster Edition     → VIZ Media
(7,  7),   -- The Other Story                 → Penguin
(8,  8),   -- The Four Winds                  → St. Martins Press
(9,  9),   -- Kinh tế Việt Nam                → NXB Chính Trị Quốc Gia Sự Thật
(10, 10),  -- Phương pháp dạy học tích cực   → NXB Đại Học Sư Phạm Hà Nội
(11, 11),  -- Hoàng Tử bé                    → NXB Thanh niên
(12, 12),  -- Có một con mắt sách             → NXB Tổng hợp TP.HCM
(13, 13),  -- Truyện hay cho bé tập 3         → NXB Phụ nữ Việt Nam
(14, 14),  -- Bản thiết kế vĩ đại             → NXB Trẻ
(15, 15),  -- Dẫn nhập ngắn về khoa học AI   → NXB Dân Trí
(16, 16),  -- Triết học khoa học              → NXB Tri Thức
(17, 17),  -- The Psychopath                  → Little A
(18, 18),  -- The midnight library            → Canongate Books
(19, 19),  -- The Sanatorium                  → Viking
(20, 20);  -- Harry Potter                    → Bloomsbury Children
