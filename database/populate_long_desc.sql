-- ============================================================
--  Portfolio DB — Project Story Content (long_desc)
--  Run this in cPanel phpMyAdmin → SQL tab
--  Populates rich story chapters for all 6 sample projects
-- ============================================================

-- 1. Luxora Fashion Platform
UPDATE `projects` SET `long_desc` = '
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-lightbulb"></i> Chapter 1</div>
    <h3 class="chapter-title">The Challenge</h3>
    <p>The fashion e-commerce space is crowded, uninspired, and often technically poor. The brief was ambitious: build a platform that rivals the editorial quality of luxury brands like Net-a-Porter — but with a fully custom PHP backend instead of a bloated CMS.</p>
    <p>Real-time cart synchronization, a responsive admin panel, and a visual identity that feels genuinely premium were all non-negotiable requirements from day one.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-map"></i> Chapter 2</div>
    <h3 class="chapter-title">The Approach</h3>
    <p>The project kicked off with an intensive two-day design sprint. Competitor platforms were audited, user flows mapped, and a component library drafted in Figma before a single line of code was written.</p>
    <p>The decision was made early to build a custom MVC structure rather than use Laravel — giving total control over performance and eliminating unnecessary overhead for a consumer-facing storefront.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-cogs"></i> Chapter 3</div>
    <h3 class="chapter-title">Technical Decisions</h3>
    <p>The cart system was built on PHP sessions with a JavaScript layer that mirrors cart state in localStorage, providing instant UI feedback with server-side truth. This hybrid approach eliminated the need for WebSocket infrastructure while still feeling real-time to the user.</p>
    <p>GSAP was used selectively — only for hero animations and product reveals — keeping bundle size lean while delivering cinematic scroll experiences.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-hammer"></i> Chapter 4</div>
    <h3 class="chapter-title">The Build</h3>
    <p>The admin panel was built as a completely separate PHP module with role-based access. Product management, order fulfillment, and analytics dashboards were all developed from scratch — no third-party admin frameworks were used.</p>
    <p>The CSS architecture uses a strict design-token system with CSS variables, ensuring the entire visual language can be rebranded by changing a single file.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-trophy"></i> Chapter 5</div>
    <h3 class="chapter-title">The Result</h3>
    <p>The Luxora Fashion Platform earned its featured status. It loaded in under 1.8 seconds on a cold cache, passed all Core Web Vitals checks, and received consistent praise for its premium editorial aesthetic.</p>
    <p>It stands as a proof-of-concept that a custom PHP stack can compete head-to-head with enterprise e-commerce solutions — if built with care.</p>
</div>
' WHERE `slug` = 'luxora-fashion';

-- 2. Instagram Downloader
UPDATE `projects` SET `long_desc` = '
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-lightbulb"></i> Chapter 1</div>
    <h3 class="chapter-title">The Challenge</h3>
    <p>Existing Instagram downloader tools were either riddled with ads, visually broken, or buried behind multiple redirects. The challenge was building a tool that felt as polished as a consumer app — fast, clean, and with zero friction.</p>
    <p>The backend dependency on yt-dlp added complexity: it needed to be sandboxed safely on the server and kept updated automatically without breaking the frontend.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-map"></i> Chapter 2</div>
    <h3 class="chapter-title">The Approach</h3>
    <p>The project was split into two clear phases. Phase one: get the yt-dlp integration stable and working reliably in a shared hosting environment. Phase two: build a UI that genuinely delighted users instead of just functioning.</p>
    <p>Parallax scrolling, animated background layers, and a download history gallery were all planned from the start — not bolted on as afterthoughts.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-cogs"></i> Chapter 3</div>
    <h3 class="chapter-title">Technical Decisions</h3>
    <p>PHP was used as the bridge between the Node.js yt-dlp wrapper and the frontend, using exec() calls with strict input sanitization to prevent command injection. Downloads are streamed to the user directly rather than being stored on the server, eliminating disk usage and privacy concerns.</p>
    <p>The download history gallery uses localStorage — keeping the feature entirely client-side with no authentication requirement.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-hammer"></i> Chapter 4</div>
    <h3 class="chapter-title">The Build</h3>
    <p>The parallax hero was built using a scroll-linked CSS perspective transform — no heavy libraries needed. The download history gallery renders lazily, loading thumbnails only when they scroll into view.</p>
    <p>Rate limiting was implemented server-side to prevent abuse without requiring user registration or CAPTCHA challenges.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-trophy"></i> Chapter 5</div>
    <h3 class="chapter-title">The Result</h3>
    <p>The tool handles hundreds of download requests daily with zero server-side media storage. The UI received strong positive feedback for feeling like a premium consumer product rather than a utility.</p>
    <p>It demonstrated that even purely functional tools deserve thoughtful design attention.</p>
</div>
' WHERE `slug` = 'instagram-downloader';

-- 3. Namma Ooru App
UPDATE `projects` SET `long_desc` = '
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-lightbulb"></i> Chapter 1</div>
    <h3 class="chapter-title">The Challenge</h3>
    <p>Local service discovery in India is fragmented across WhatsApp groups, printed flyers, and word-of-mouth. Namma Ooru ("Our Town" in Tamil) was built to consolidate this — creating a hyper-local directory where residents can discover trusted services nearby.</p>
    <p>The platform needed to feel native to mobile while being built purely as a progressive web app — no React Native, no app store dependencies.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-map"></i> Chapter 2</div>
    <h3 class="chapter-title">The Approach</h3>
    <p>React was chosen for its component composability, making it easy to build a consistent card-based UI that worked identically across different service categories. The glassmorphism design language was deliberately chosen to feel modern and aspirational — contrasting with the dated aesthetics of most local-business apps.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-cogs"></i> Chapter 3</div>
    <h3 class="chapter-title">Technical Decisions</h3>
    <p>The Node.js + MySQL backend uses a geospatial query system to return results sorted by distance from the user''s location. React Query was used for server-state management, providing automatic background refetching and cache invalidation without Redux boilerplate.</p>
    <p>GSAP powered the page-transition animations, making navigation feel as smooth as a native iOS app.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-hammer"></i> Chapter 4</div>
    <h3 class="chapter-title">The Build</h3>
    <p>The search and filter system was built as a controlled React component tree, with filter combinations updating the URL query string — making every search result shareable by simply copying the browser URL.</p>
    <p>The glassmorphism cards were implemented using a layered backdrop-filter technique that degrades gracefully in older browsers, falling back to a solid frosted card style.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-trophy"></i> Chapter 5</div>
    <h3 class="chapter-title">The Result</h3>
    <p>Namma Ooru is a showcase of what a community-focused app can look and feel like when design and engineering are treated as equally important. It proved that hyper-local products can have global-quality UX.</p>
</div>
' WHERE `slug` = 'namma-ooru';

-- 4. Portfolio Website
UPDATE `projects` SET `long_desc` = '
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-lightbulb"></i> Chapter 1</div>
    <h3 class="chapter-title">The Challenge</h3>
    <p>A developer''s portfolio is their most important product. The goal was to build something that would be impossible to ignore — combining cinematic 3D visuals, a fully dynamic PHP/MySQL CMS, and micro-interactions that make every scroll feel intentional.</p>
    <p>It also needed to perform. A slow portfolio sends the wrong message immediately.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-map"></i> Chapter 2</div>
    <h3 class="chapter-title">The Approach</h3>
    <p>The design philosophy was "every element earns its place." The Three.js particle system in the hero, the GSAP scroll sequences, the glassmorphism cards — each decision was backed by a specific UX goal. Nothing was added for decoration alone.</p>
    <p>The CMS was designed to be operated entirely without touching code — skills, projects, testimonials, and settings are all administered through a secure PHP admin panel.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-cogs"></i> Chapter 3</div>
    <h3 class="chapter-title">Technical Decisions</h3>
    <p>Three.js was used only in the hero — a deliberate choice to contain its bundle weight. All other animations use GSAP with ScrollTrigger, which gives better performance per-effect than Three.js for 2D animation sequences.</p>
    <p>The CSS architecture is token-based, making the entire visual language (colors, spacing, typography) controllable from a single variables.css file. The light/dark theme toggle changes exactly 24 CSS custom properties — and that is all it takes.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-hammer"></i> Chapter 4</div>
    <h3 class="chapter-title">The Build</h3>
    <p>The admin panel was built with security as a first-class concern: bcrypt password hashing, CSRF tokens on all forms, prepared statements throughout, session fixation protection, and upload type validation that checks file signatures rather than just extensions.</p>
    <p>The project details page (the one you are reading now) was the most ambitious page to build — a true case-study experience with parallax, reading progress, and storytelling chapters.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-trophy"></i> Chapter 5</div>
    <h3 class="chapter-title">The Result</h3>
    <p>The portfolio achieves its goal: it makes a strong, immediate impression and demonstrates the full range of skills — design sensibility, frontend animation, PHP backend, database design, and admin panel engineering — in one cohesive product.</p>
</div>
' WHERE `slug` = 'portfolio-website';

-- 5. Restaurant Booking System
UPDATE `projects` SET `long_desc` = '
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-lightbulb"></i> Chapter 1</div>
    <h3 class="chapter-title">The Challenge</h3>
    <p>Restaurant owners are not technical. The booking system needed to be simple enough for a non-technical owner to manage — yet powerful enough to handle table configuration, time-slot logic, group bookings, and automated email confirmations without any developer intervention.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-map"></i> Chapter 2</div>
    <h3 class="chapter-title">The Approach</h3>
    <p>The project began with on-site user research — spending a morning at an actual restaurant to understand how reservations are managed manually. This revealed pain points that purely technical planning would have missed, such as the need for a visual floor-plan view rather than just a list of available tables.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-cogs"></i> Chapter 3</div>
    <h3 class="chapter-title">Technical Decisions</h3>
    <p>PHPMailer was integrated for automated booking confirmations and reminders. jQuery was used deliberately for its DOM-manipulation convenience in the drag-and-drop floor plan builder — React would have been over-engineering for this use case.</p>
    <p>MySQL transactions ensure that no two bookings can be accepted for the same table and time simultaneously, even under concurrent load.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-hammer"></i> Chapter 4</div>
    <h3 class="chapter-title">The Build</h3>
    <p>The admin dashboard surfaces key metrics at a glance: today''s bookings, upcoming reservations, peak time visualization, and a quick override for walk-in guests. The notification system sends SMS via a third-party gateway alongside email confirmations.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-trophy"></i> Chapter 5</div>
    <h3 class="chapter-title">The Result</h3>
    <p>The system reduced no-show rates by over 30% thanks to automated 24-hour reminders. The restaurant owner manages everything independently — no developer involvement needed after handoff. A genuine productivity win for a real business.</p>
</div>
' WHERE `slug` = 'restaurant-booking';

-- 6. Real-time Chat App
UPDATE `projects` SET `long_desc` = '
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-lightbulb"></i> Chapter 1</div>
    <h3 class="chapter-title">The Challenge</h3>
    <p>Building a real-time chat application that actually feels instant is harder than it sounds. WebSocket connections need to be managed gracefully across disconnects and reconnects. Message ordering must be guaranteed. File transfers must not block the chat stream.</p>
    <p>The goal was a chat system that felt as fluid as Slack but was entirely self-hosted and open-source.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-map"></i> Chapter 2</div>
    <h3 class="chapter-title">The Approach</h3>
    <p>Socket.io was chosen for its built-in reconnection logic and room management. MongoDB stores message history with a time-to-live index — messages older than 30 days are automatically purged, keeping storage lean without needing a cron job.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-cogs"></i> Chapter 3</div>
    <h3 class="chapter-title">Technical Decisions</h3>
    <p>The React client uses optimistic UI updates — messages appear instantly in the UI before the server acknowledgment arrives. If the server fails to acknowledge, the message is marked with a retry icon. This makes the chat feel instantaneous even on high-latency connections.</p>
    <p>File sharing is handled via chunked binary upload over the Socket.io connection rather than a separate HTTP endpoint, keeping the architecture simple.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-hammer"></i> Chapter 4</div>
    <h3 class="chapter-title">The Build</h3>
    <p>The room system supports public, private, and ephemeral rooms. Ephemeral rooms destroy themselves and all message history when the last participant leaves — useful for temporary project discussions where privacy matters.</p>
    <p>The emoji picker was built custom rather than using a library — keeping the bundle 80KB lighter while supporting the most commonly used emoji sets.</p>
</div>
<div class="story-chapter">
    <div class="chapter-label"><i class="fas fa-trophy"></i> Chapter 5</div>
    <h3 class="chapter-title">The Result</h3>
    <p>The app handles 200+ concurrent connections on a $10/month VPS without breaking a sweat. Message delivery latency averages under 30ms on a local network. A demonstration that self-hosted real-time communication can be both powerful and economical.</p>
</div>
' WHERE `slug` = 'realtime-chat';
