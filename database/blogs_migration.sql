-- Blog System Database Migration
-- Run this in your cPanel phpMyAdmin SQL tab

CREATE TABLE IF NOT EXISTS `blogs` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`        VARCHAR(255) NOT NULL,
  `slug`         VARCHAR(255) NOT NULL UNIQUE,
  `excerpt`      TEXT,
  `content`      LONGTEXT,
  `cover_image`  VARCHAR(255) DEFAULT NULL,
  `category`     VARCHAR(100) DEFAULT 'General',
  `tags`         TEXT DEFAULT NULL,
  `status`       TINYINT(1) NOT NULL DEFAULT 0  COMMENT '0=draft 1=published',
  `featured`     TINYINT(1) NOT NULL DEFAULT 0,
  `read_time`    TINYINT UNSIGNED DEFAULT 5      COMMENT 'minutes',
  `views`        INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status_featured` (`status`, `featured`),
  KEY `idx_category`  (`category`),
  KEY `idx_slug`      (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed with 3 sample posts so the page isn't empty immediately
INSERT INTO `blogs` (`title`, `slug`, `excerpt`, `content`, `category`, `tags`, `status`, `featured`, `read_time`, `views`, `cover_image`) VALUES

('Why Every Developer Should Learn System Design Early',
 'why-developers-should-learn-system-design-early',
 'System design is no longer a senior-only topic. The earlier you understand how large systems talk to each other, the better your everyday code will be.',
 '<p>When I wrote my first CRUD application, I thought I had cracked software engineering. Rows in, rows out. Simple. What nobody told me was that the real craft begins when that CRUD app needs to handle 10,000 concurrent users without melting the database.</p>

<h2>What Is System Design, Really?</h2>
<p>System design is the discipline of deciding <em>how</em> your software components will communicate, scale, and fail gracefully. It covers load balancers, caching layers, message queues, database sharding, and more. It sounds scary, but the core ideas are simpler than you think.</p>

<h2>The Three Laws I Wish I Had Learned on Day One</h2>
<h3>1. Everything Fails — Design for It</h3>
<p>A database will go down. An API will time out. A disk will fill up. Good system design bakes failure handling in from the start, rather than bolting it on after the incident.</p>

<h3>2. Premature Optimization Is the Root of Some Evil, But Zero Optimization Is Catastrophic</h3>
<p>Knuth was right — do not micro-optimize character comparisons. But ignoring the N+1 query problem in your ORM on day one will haunt you on day 300, when the query log looks like a horror novel.</p>

<h3>3. Your Database Is Not Your Application</h3>
<p>Too many developers treat the database as the brain of the app, piling stored procedures, triggers, and business logic inside it. Keep your database a fast, dumb store. Put intelligence in the application layer where you can test, version, and deploy it independently.</p>

<h2>Actionable First Steps</h2>
<ul>
  <li>Read <strong>Designing Data-Intensive Applications</strong> by Martin Kleppmann. Chapter by chapter, even 30 minutes a day.</li>
  <li>Draw an architecture diagram of every side project you build. Even if it is a single box, the habit builds instinct.</li>
  <li>Study one open-source project per month — read how Redis handles persistence, or how Nginx routes requests.</li>
</ul>

<p>The developers who move fast at scale are not the ones who type fastest. They are the ones who drew the right boxes on a whiteboard before writing a single line of code.</p>',
 'Engineering', '["system design","architecture","backend","career"]', 1, 1, 8, 0, 'blog_system_design.png'),

('CSS Grid vs Flexbox: A Definitive Decision Framework',
 'css-grid-vs-flexbox-decision-framework',
 'The CSS layout wars are over — both won. Here is a battle-tested mental model for choosing the right tool every single time, without Googling it.',
 '<p>Every week, a developer somewhere pauses mid-keystroke and asks: <em>"Should I use Grid or Flex here?"</em> After a decade of building layouts, I have distilled the answer into a single question.</p>

<h2>The One Question That Decides Everything</h2>
<blockquote><strong>Are you arranging items in ONE direction, or are you placing them on a TWO-dimensional canvas?</strong></blockquote>
<p>One direction → Flexbox. Two dimensions → Grid. That is 95% of every layout decision you will ever make.</p>

<h2>Where Flexbox Excels</h2>
<p>Flexbox is a <strong>content-first</strong> model. You let the content size dictate how space is distributed. This makes it perfect for:</p>
<ul>
  <li>Navigation bars (logo left, links center, button right)</li>
  <li>Card internals (icon + text side by side)</li>
  <li>Centering a single item perfectly</li>
  <li>Horizontal scrolling carousels</li>
</ul>

<h2>Where Grid Excels</h2>
<p>Grid is a <strong>layout-first</strong> model. You define the structure, then place content into it. This makes it perfect for:</p>
<ul>
  <li>Full page layouts (sidebar + main + aside)</li>
  <li>Dashboards with named regions</li>
  <li>Image galleries</li>
  <li>Any design where alignment matters across both axes</li>
</ul>

<h2>The Hybrid Pattern (Senior Developer Secret)</h2>
<p>The most powerful layouts use <strong>Grid for the macro layout</strong> and <strong>Flexbox for the micro components</strong>. Grid handles the page skeleton; Flexbox handles every interactive widget inside it. This separation of concerns keeps your CSS readable, predictable, and easy to debug.</p>

<pre><code>/* Page skeleton — Grid */
.page { display: grid; grid-template-columns: 260px 1fr; grid-template-rows: auto 1fr auto; }

/* Nav widget inside the header — Flexbox */
.navbar { display: flex; align-items: center; justify-content: space-between; }</code></pre>

<p>Stop picking one and defending it religiously. Use both. They are tools, not religions.</p>',
 'Frontend', '["css","flexbox","grid","webdev","tutorial"]', 1, 1, 6, 0, 'blog_css_frontend.png'),

('The Honest Guide to Being a Productive Fresher Developer',
 'honest-guide-productive-fresher-developer',
 'Nobody tells you the truth about the first year. Here is what actually matters — and what is pure noise — when you are starting your developer career.',
 '<p>Bootcamps and tutorials teach you to write code. Your first job teaches you to be a developer. These are wildly different skills, and the gap between them catches almost everyone off guard.</p>

<h2>The Uncomfortable Truth About Productivity</h2>
<p>In your first year, you will feel unproductive constantly. You will spend three hours on a bug that a senior solves in eight minutes. This is not failure — this is the learning tax, and everyone pays it. The goal is not to avoid it; it is to pay it efficiently.</p>

<h2>What Actually Moves the Needle</h2>

<h3>Read Code More Than You Write It</h3>
<p>The fastest way to level up is to read production codebases. Not tutorials. Not toy projects. Real code with its messy trade-offs, legacy decisions, and clever tricks. When you read how an open-source library solves a problem you have seen before, you download years of experience in minutes.</p>

<h3>Debug Loudly</h3>
<p>When you are stuck, narrate your debugging process aloud or in writing. "The value enters this function as X, but exits as Y. The transformation happens here. So the bug must be..." This forces structured thinking and makes it dramatically easier to ask for help, because you arrive with context, not just a vague error message.</p>

<h3>Ship Small, Ship Often</h3>
<p>Perfectionism is productivity poison for freshers. A working feature with rough edges shipped today beats a polished feature still in your branch next week. Get things in front of real users. Feedback is worth more than another refactor.</p>

<h3>Own Your Environment</h3>
<p>Learn your editor deeply — keyboard shortcuts, debugging tools, extensions. Configure your terminal so it feels fast. Slow tooling creates micro-pauses that kill flow state a hundred times a day. An investment of one afternoon here pays dividends for years.</p>

<h2>What Is Pure Noise</h2>
<ul>
  <li>Learning five frameworks simultaneously</li>
  <li>Optimizing code before it works</li>
  <li>Following Twitter debates about which language is best</li>
  <li>Comparing yourself to seniors who have 10,000 hours on you</li>
</ul>

<p>Build things. Break things. Read the error messages. Ask good questions. That is the whole game, and it is simpler than the industry wants you to believe.</p>',
 'Career', '["career","fresher","productivity","developer","tips"]', 1, 0, 7, 0, 'blog_career_developer.png'),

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
