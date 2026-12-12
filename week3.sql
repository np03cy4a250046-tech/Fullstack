CREATE TABLE level (
  level_id INT AUTO_INCREMENT PRIMARY KEY,
  level_name VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE course (
  course_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  description TEXT,
  image VARCHAR(255),
  alt VARCHAR(255),
  length_weeks INT NOT NULL,
  level_id INT NOT NULL,
  FOREIGN KEY (level_id) REFERENCES level(level_id)
) ENGINE=InnoDB;

CREATE TABLE resource (
  resource_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  description TEXT,
  url VARCHAR(255),
  course_id INT NOT NULL,
  FOREIGN KEY (course_id) REFERENCES course(course_id)
) ENGINE=InnoDB;

-- ============================================
-- 4. INSERT SAMPLE DATA
-- (Database Fundamentals has no resources on purpose,
--  to show INNER JOIN vs LEFT JOIN)
-- ============================================

INSERT INTO level (level_name) VALUES
('Beginner'),
('Intermediate');

INSERT INTO course (title, description, image, alt, length_weeks, level_id) VALUES
('Web Development', 'Learn how websites are structured with HTML and styled with CSS.', 'images/web.svg', 'HTML and CSS code banner', 6, 1),
('Programming Basics', 'Understand variables, conditions, loops and problem-solving.', 'images/programming.svg', 'Code braces banner', 8, 1),
('Computer Networking', 'Discover IP addresses, networks, subnetting and the internet.', 'images/networking.svg', 'Network banner', 5, 1),
('Database Fundamentals', 'Design tables and write SQL queries to store and retrieve data.', 'images/database.svg', 'Database banner', 7, 2);

INSERT INTO resource (title, description, url, course_id) VALUES
('HTML semantic elements', 'How header, main, section, article and footer organise a page.', 'https://developer.mozilla.org/en-US/docs/Glossary/Semantics#semantics_in_html', 1),
('CSS layout fundamentals', 'The box model, Flexbox and Grid for page layouts.', 'https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/CSS_layout', 1),
('JavaScript variables', 'How to store and use values in a program.', 'https://www.w3schools.com/js/js_variables.asp', 2),
('JavaScript loops', 'Repeat actions with for and while loops.', 'https://www.w3schools.com/js/js_loops.asp', 2),
('What is an IP address?', 'How devices are identified on a network.', 'https://www.cloudflare.com/learning/network-layer/what-is-an-ip-address/', 3);

-- Check the data (expected: 4 courses, 5 resources)
SELECT * FROM course;
SELECT * FROM resource;

-- ============================================
-- 5. JOIN QUERIES
-- ============================================

-- INNER JOIN (expected: 5 rows, no Database Fundamentals)
SELECT c.title AS course, r.title AS resource
FROM course c
INNER JOIN resource r ON r.course_id = c.course_id;

-- LEFT JOIN (expected: 6 rows, Database Fundamentals shows NULL)
SELECT c.title AS course, r.title AS resource
FROM course c
LEFT JOIN resource r ON c.course_id = r.course_id;

-- ============================================
-- 6. VIEW
-- ============================================

CREATE VIEW course_resources AS
SELECT c.title AS course,
       l.level_name AS level_name,
       r.title AS resource,
       r.url AS resource_url
FROM course c
INNER JOIN level l ON c.level_id = l.level_id
INNER JOIN resource r ON r.course_id = c.course_id;

-- Test the view (expected: 5 rows)
SELECT * FROM course_resources;

-- ============================================
-- 7. AGGREGATION AND GROUP BY
-- Question: how many resources does each course have?
-- ============================================

SELECT c.title AS course, COUNT(r.resource_id) AS resource_count
FROM course c
LEFT JOIN resource r ON c.course_id = r.course_id
GROUP BY c.course_id, c.title;

-- ============================================
-- 8. CTE
-- Question: which courses have more than one resource?
-- ============================================

WITH resource_counts AS (
  SELECT course_id, COUNT(*) AS resource_count
  FROM resource
  GROUP BY course_id
)
SELECT c.title AS course, rc.resource_count
FROM course c
INNER JOIN resource_counts rc ON c.course_id = rc.course_id
WHERE rc.resource_count > 1;
