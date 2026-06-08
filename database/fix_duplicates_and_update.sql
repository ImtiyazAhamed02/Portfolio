-- SAFE Update Script (Won't cause duplicate errors)
-- Run this in your cPanel phpMyAdmin SQL tab

-- 1. Update existing blogs with their relevant images
UPDATE `blogs` SET `cover_image` = 'blog_system_design.png' WHERE `slug` = 'why-developers-should-learn-system-design-early';
UPDATE `blogs` SET `cover_image` = 'blog_css_frontend.png' WHERE `slug` = 'css-grid-vs-flexbox-decision-framework';
UPDATE `blogs` SET `cover_image` = 'blog_career_developer.png' WHERE `slug` = 'honest-guide-productive-fresher-developer';

-- 2. Insert new blogs ONLY if they don't exist (using INSERT IGNORE)
INSERT IGNORE INTO `blogs` (`title`, `slug`, `excerpt`, `content`, `category`, `tags`, `status`, `featured`, `read_time`, `views`, `cover_image`) VALUES

('Mastering Database Design and Indexing', 
 'mastering-database-design-indexing', 
 'A deep dive into database performance and how proper indexing strategies can save your application under heavy load.', 
 '<p>Databases are the core of any data-intensive application...</p><h2>The Power of B-Tree Indexes</h2><p>Understanding B-Trees will elevate your backend skills forever.</p>', 
 'Engineering', '["database","backend","sql"]', 1, 0, 8, 0, 'blog_backend_api.png'),

('Modern React Patterns You Should Know', 
 'modern-react-patterns', 
 'React has evolved. Are you still writing components like its 2018? Lets explore Server Components and proper custom Hooks.', 
 '<p>With the introduction of Server Components, the boundary between client and server has shifted.</p>', 
 'Frontend', '["react","frontend","javascript"]', 1, 0, 6, 0, 'blog_modern_react.png'),

('Navigating Technical Interviews with Confidence', 
 'navigating-technical-interviews', 
 'Technical interviews are fundamentally broken, but you still have to pass them. Here is a workable strategy to optimize your chances.', 
 '<p>Communication is the most underrated skill. Interviewers evaluate how you approach a problem, not just if you can solve it.</p>', 
 'Career', '["interview","career","developer"]', 1, 0, 5, 0, 'blog_career_interview.png');
