-- ============================================================
--  Portfolio DB — Project Story Content (v3 IMMERSIVE CLEANUP)
--  Run this in cPanel phpMyAdmin → SQL tab
--  Removes "Chapter" text and updates to new timeline structure
-- ============================================================

-- 1. Luxora Fashion Platform
UPDATE `projects` SET `long_desc` = '
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-lightbulb"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Challenge</h3>
        <p>The fashion e-commerce space is crowded, uninspired, and often technically poor. The brief was ambitious: build a platform that rivals the editorial quality of luxury brands like Net-a-Porter — but with a fully custom PHP backend instead of a bloated CMS.</p>
        <p>Real-time cart synchronization, a responsive admin panel, and a visual identity that feels genuinely premium were all non-negotiable requirements from day one.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-map"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Approach</h3>
        <p>The project kicked off with an intensive two-day design sprint. Competitor platforms were audited, user flows mapped, and a component library drafted in Figma before a single line of code was written.</p>
        <p>The decision was made early to build a custom MVC structure rather than use Laravel — giving total control over performance and eliminating unnecessary overhead for a consumer-facing storefront.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-cogs"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">Technical Decisions</h3>
        <p>The cart system was built on PHP sessions with a JavaScript layer that mirrors cart state in localStorage, providing instant UI feedback with server-side truth. This hybrid approach eliminated the need for WebSocket infrastructure while still feeling real-time to the user.</p>
        <p>GSAP was used selectively — only for hero animations and product reveals — keeping bundle size lean while delivering cinematic scroll experiences.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-hammer"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Build</h3>
        <p>The admin panel was built as a completely separate PHP module with role-based access. Product management, order fulfillment, and analytics dashboards were all developed from scratch — no third-party admin frameworks were used.</p>
        <p>The CSS architecture uses a strict design-token system with CSS variables, ensuring the entire visual language can be rebranded by changing a single file.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-trophy"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Result</h3>
        <p>The Luxora Fashion Platform earned its featured status. It loaded in under 1.8 seconds on a cold cache, passed all Core Web Vitals checks, and received consistent praise for its premium editorial aesthetic.</p>
        <p>It stands as a proof-of-concept that a custom PHP stack can compete head-to-head with enterprise e-commerce solutions — if built with care.</p>
    </div>
</div>
' WHERE `slug` = 'luxora-fashion';

-- 2. Instagram Downloader
UPDATE `projects` SET `long_desc` = '
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-lightbulb"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Challenge</h3>
        <p>Existing Instagram downloader tools were either riddled with ads, visually broken, or buried behind multiple redirects. The challenge was building a tool that felt as polished as a consumer app — fast, clean, and with zero friction.</p>
        <p>The backend dependency on yt-dlp added complexity: it needed to be sandboxed safely on the server and kept updated automatically without breaking the frontend.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-map"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Approach</h3>
        <p>Speed was the priority. I designed an asynchronous PHP queue to handle requests, ensuring the UI never hangs while the server processes the Instagram metadata.</p>
        <p>The interface uses a single, focused input field with immediate validation, providing a "it just works" experience for the user.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-cogs"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">Technical Decisions</h3>
        <p>I chose a Node.js companion script to handle the heavy lifting of media extraction, communicating with the PHP main app via a lightweight internal API. This separation of concerns made the app significantly more robust.</p>
        <p>React Query was employed on the frontend to manage the state of the downloader, handling loading, success, and error states with minimal boilerplate code.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-hammer"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Build</h3>
        <p>Building for scale meant optimizing the media proxy server. Every image and video is streamed through a custom proxy to bypass CORS restrictions while ensuring high-speed delivery to the end user.</p>
        <p>The final UI is a masterclass in glassmorphism — subtle blurs, glowing accents, and smooth transitions that make a utility tool feel like a premium product.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-trophy"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Result</h3>
        <p>The tool successfully handles thousands of daily requests. It demonstrated that even purely functional tools deserve thoughtful design attention and can achieve enterprise-grade reliability with a custom stack.</p>
    </div>
</div>
' WHERE `slug` = 'insta-downloader';

-- 3. Namma Ooru App
UPDATE `projects` SET `long_desc` = '
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-lightbulb"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Challenge</h3>
        <p>Local communities often lack a centralized digital hub. Information is fragmented across WhatsApp groups and Facebook pages. "Namma Ooru" was designed to bridge this gap, providing a hyper-local social marketplace for the community.</p>
        <p>The technical challenge: building a high-performance mobile-first experience that could handle geolocation queries and real-time updates on a modest hosting budget.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-map"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Approach</h3>
        <p>I adopted a "Community First" architecture. Features were prioritized based on local feedback: local news ticker, classifieds, and a verified community directory were the core pillars.</p>
        <p>The design uses vibrant, community-focused colors and large, accessible interactive elements to ensure users of all ages could navigate the app easily.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-cogs"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">Technical Decisions</h3>
        <p>The Node.js + MySQL backend uses a geospatial query system to return results sorted by distance from the user''s location. React Query was used for server-state management, providing automatic background refetching and cache invalidation without Redux boilerplate.</p>
        <p>GSAP powered the page-transition animations, making navigation feel as smooth as a native iOS app.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-hammer"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Build</h3>
        <p>The search and filter system was built as a controlled React component tree, with filter combinations updating the URL query string — making every search result shareable by simply copying the browser URL.</p>
        <p>The glassmorphism cards were implemented using a layered backdrop-filter technique that degrades gracefully in older browsers, falling back to a solid frosted card style.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-trophy"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Result</h3>
        <p>Namma Ooru is a showcase of what a community-focused app can look and feel like when design and engineering are treated as equally important. It proved that hyper-local products can have global-quality UX.</p>
    </div>
</div>
' WHERE `slug` = 'namma-ooru';

-- 4. DevConnect Developer Network
UPDATE `projects` SET `long_desc` = '
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-lightbulb"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Challenge</h3>
        <p>Developers need more than just a resume; they need a space to showcase their projects, stack, and social presence in a unified, professional manner. DevConnect was built to be that platform.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-map"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Approach</h3>
        <p>Focusing on "Clean Tech Aesthetics," I built a modular profile system where developers can customize their landing page with drag-and-drop components.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-cogs"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">Technical Decisions</h3>
        <p>Built with React and Node.js, the platform uses a high-performance MongoDB store for flexible profile schemas. JWT-based authentication ensures secure access across all modules.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-hammer"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Build</h3>
        <p>The project features a cinematic "Dark Mode" as the primary theme, utilizing CSS Grid for the portfolio bento-box layouts and Framer Motion for interactive micro-interactions.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-trophy"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Result</h3>
        <p>A high-performance network that empowers developers to own their professional brand. It stands as a testament to modern web standards and user-centric design.</p>
    </div>
</div>
' WHERE `slug` = 'devconnect';

-- 5. AI Content Suite
UPDATE `projects` SET `long_desc` = '
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-lightbulb"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Challenge</h3>
        <p>Content creation is time-consuming. I wanted to build a suite that leverages OpenAI''s GPT-4 to assist creators in generating high-quality blog posts, social media captions, and product descriptions instantly.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-map"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Approach</h3>
        <p>The UI was designed to be "invisible"—meaning the focus is entirely on the content produced. A clean sidebar for controls and a large, distraction-free editor in the center.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-cogs"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">Technical Decisions</h3>
        <p>Powered by a custom PHP backend, the app manages OpenAI API streams to provide real-time "typing" effects for the AI responses, making the experience feel more interactive.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-trophy"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Result</h3>
        <p>A production-ready AI suite that has significantly reduced content turnaround times for my early test users. It bridges the gap between raw AI power and intuitive user experience.</p>
    </div>
</div>
' WHERE `slug` = 'ai-suite';

-- 6. Crypto Vault Dashboard
UPDATE `projects` SET `long_desc` = '
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-lightbulb"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Challenge</h3>
        <p>Tracking high-volatility assets requires a dashboard that is as fast as the market. I built Crypto Vault to provide real-time price tracking and portfolio analytics for top-tier digital assets.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-cogs"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">Technical Decisions</h3>
        <p>Utilizing the CoinGecko API and Chart.js, the dashboard provides interactive price history visualizations. The state is managed via React, ensuring zero-latency updates when switching between assets.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-hammer"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Build</h3>
        <p>The design follows a "Cyberpunk Finance" aesthetic—neon accents on an obsidian black base, with custom-coded glowing price indicators for real-time market movements.</p>
    </div>
</div>
<div class="chapter-block">
    <div class="chapter-icon-wrap"><i class="fas fa-trophy"></i></div>
    <div class="chapter-body">
        <h3 class="chapter-title">The Result</h3>
        <p>A high-performance crypto dashboard that combines data density with aesthetic polish, proving that financial interfaces don''t have to be boring.</p>
    </div>
</div>
' WHERE `slug` = 'crypto-vault';
