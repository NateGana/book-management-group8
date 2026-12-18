
USE book_management;

-- Sample categories
INSERT IGNORE INTO categories (name) VALUES
('Programming'),
('Science'),
('Mathematics'),
('History'),
('Literature'),
('Technology'),
('Education'),
('Fiction');

-- Sample books
INSERT IGNORE INTO books
(title, author, isbn, category_id, year_published, quantity)
VALUES
('Clean Code', 'Robert C. Martin', '9780132350884', 1, 2008, 10),
('Introduction to Algorithms', 'Thomas H. Cormen', '9780262046305', 1, 2022, 5),
('A Brief History of Time', 'Stephen Hawking', '9780553380163', 2, 1988, 8),
('The Art of Mathematics', 'John Stillwell', '9780387215097', 3, 2002, 6),
('The Philippine Revolution', 'Teodoro Agoncillo', '9789715501354', 4, 1990, 4),
('Noli Me Tangere', 'Jose Rizal', '9780143039693', 5, 1887, 12),
('Computer Networking', 'Andrew S. Tanenbaum', '9780132126953', 6, 2010, 7),
('Learning PHP and MySQL', 'Michele E. Davis', '9780596005439', 1, 2004, 9);
