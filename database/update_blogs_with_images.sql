-- SQL Script to update existing blogs with cover images and insert new ones
-- Run this in your cPanel phpMyAdmin SQL tab

-- 1. Update existing blogs
UPDATE `blogs` SET `cover_image` = 'blog_system_design.png' WHERE `slug` = 'why-developers-should-learn-system-design-early';
UPDATE `blogs` SET `cover_image` = 'blog_css_frontend.png' WHERE `slug` = 'css-grid-vs-flexbox-decision-framework';
UPDATE `blogs` SET `cover_image` = 'blog_career_developer.png' WHERE `slug` = 'honest-guide-productive-fresher-developer';

-- 2. Insert new blogs (more in every category)
INSERT INTO `blogs` (`title`, `slug`, `excerpt`, `content`, `category`, `tags`, `status`, `featured`, `read_time`, `views`, `cover_image`) VALUES

('Mastering Database Design and Indexing', 
 'mastering-database-design-indexing', 
 'A deep dive into database performance and how proper indexing strategies can save your application under heavy load.', 
 '<p>Databases are the core of any data-intensive application. While ORMs make things easy, they also hide the complexities of queries.</p><h2>The Power of B-Tree Indexes</h2><p>Understanding B-Trees will elevate your backend skills forever. An index reduces the search space from O(N) to O(log N).</p>', 
 'Engineering', '["database","backend","sql"]', 1, 0, 8, 0, 'blog_backend_api.png'),

('Modern React Patterns You Should Know', 
 'modern-react-patterns', 
 'React has evolved. Are you still writing components like its 2018? Lets explore Server Components and proper custom Hooks.', 
 '<p>With the introduction of Server Components, the boundary between client and server has shifted.</p><h2>Embrace Composition over Context</h2><p>Passing props down isnt always evil. It often beats complex and slow Context providers.</p>', 
 'Frontend', '["react","frontend","javascript"]', 1, 0, 6, 0, 'blog_modern_react.png'),

('Navigating Technical Interviews with Confidence', 
 'navigating-technical-interviews', 
 'Technical interviews are fundamentally broken, but you still have to pass them. Here is a workable strategy to optimize your chances.', 
 '<p>Do not just memorize LeetCode and System Design basics...</p><h2>Communicate Your Thoughts</h2><p>Communication is the most underrated skill. Interviewers evaluate how you approach a problem, not just if you can solve it.</p>', 
 'Career', '["interview","career","developer"]', 1, 0, 5, 0, 'blog_career_interview.png');
