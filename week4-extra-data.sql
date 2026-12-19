-- Week 4: extra sample rows so pagination (10 per page) has a page 2.
-- Run once in phpMyAdmin AFTER week3.sql. Total becomes 14 courses.

INSERT INTO course (title, description, image, alt, length_weeks, level_id) VALUES
('Git and Version Control', 'Track changes, create branches and collaborate with Git.', 'images/programming.svg', 'Code braces banner', 4, 1),
('Responsive Web Design', 'Make pages adapt to phones, tablets and desktops with media queries.', 'images/web.svg', 'HTML and CSS code banner', 5, 1),
('JavaScript Essentials', 'Add behaviour to pages with variables, functions and the DOM.', 'images/programming.svg', 'Code braces banner', 8, 1),
('Introduction to PHP', 'Write server-side code with arrays, functions and forms.', 'images/programming.svg', 'Code braces banner', 6, 1),
('Network Security Basics', 'Learn firewalls, encryption and common threats.', 'images/networking.svg', 'Network banner', 6, 2),
('Advanced SQL', 'Subqueries, views, CTEs and query optimisation.', 'images/database.svg', 'Database banner', 6, 2),
('Web APIs and JSON', 'Fetch and send data between browser and server.', 'images/web.svg', 'HTML and CSS code banner', 5, 2),
('Data Structures', 'Lists, stacks, queues and trees explained step by step.', 'images/programming.svg', 'Code braces banner', 9, 2),
('Cloud Fundamentals', 'Servers, storage and deployment in the cloud.', 'images/networking.svg', 'Network banner', 4, 2),
('Database Design Workshop', 'Plan entities, keys and relationships, then normalise them.', 'images/database.svg', 'Database banner', 3, 1);

-- Check (expected: 14 courses)
SELECT COUNT(*) FROM course;
