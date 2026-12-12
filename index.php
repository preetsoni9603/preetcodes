<?php include 'header.php'; ?>

<section id="skills">
  <div class="wrap">
    <div class="section-head">
      <h2 class="section-title">Skills</h2>
      
    </div>
    <div class="skills-wrap">
      <div class="skills-intro">
        <p>The tools I reach for most, sharpened through real internships and projects rather than tutorials. Comfortable across the stack, from pixel-level UI to REST APIs and databases.</p>
      </div>
      <div class="skills-grid">
        <div class="skill-card"><b>Java</b><div class="bar"><i style="width:90%"></i></div></div>
        <div class="skill-card"><b>JavaScript</b><div class="bar"><i style="width:85%"></i></div></div>
        <div class="skill-card"><b>React.js</b><div class="bar"><i style="width:85%"></i></div></div>
        <div class="skill-card"><b>PHP / MySQL</b><div class="bar"><i style="width:80%"></i></div></div>
        <div class="skill-card"><b>Python / FastAPI</b><div class="bar"><i style="width:75%"></i></div></div>
        <div class="skill-card"><b>HTML / CSS</b><div class="bar"><i style="width:92%"></i></div></div>
        <div class="skill-card"><b>WordPress</b><div class="bar"><i style="width:78%"></i></div></div>
        <div class="skill-card"><b>Git / GitHub</b><div class="bar"><i style="width:85%"></i></div></div>
        <div class="skill-card"><b>REST API</b><div class="bar"><i style="width:82%"></i></div></div>
        <div class="skill-card"><b>Trello / JIRA</b><div class="bar"><i style="width:80%"></i></div></div>
      </div>
    </div>
  </div>
</section>

<section id="experience" style="background:var(--paper); border-top:1px solid var(--cream-line); border-bottom:1px solid var(--cream-line);">
  <div class="wrap">
    <div class="section-head">
      <h2 class="section-title">Experience</h2>
     
    </div>
    <div class="exp-list">

      <div class="exp-item current">
        <div class="exp-card">
          <div class="exp-top-row">
            <h3 class="exp-role">Department Director Intern – Web Development</h3>
            <span class="exp-dates">May 2026 – Aug 2026</span>
          </div>
          <p class="exp-org">Resilience Inc. · Tampa, FL (Remote)</p>
          <ul class="exp-bullets">
            <li>Directed engineering workflows for a team of 8 web development interns across two high-traffic production web portals (myselena.org, mylearningtools.org), establishing code review standards, branch management protocols, and weekly sprint release cycles.</li>
            <li>Led full-stack UI/UX redesigns for core platform web applications, including AIMEE and I RIZE, improving page load efficiency by 35% and running multi-browser automated QA testing before production deployments.</li>
            <li>Engineered an automated submission processing engine using PHP REST endpoints and MySQL triggers, eliminating manual response delays and cutting backend operational overhead by 40%.</li>
            <li>Mentored junior engineers on OOP principles, component modularity, and database query optimization, and worked directly with executive stakeholders to align product roadmaps.</li>
            <li>Implemented CI/CD automation for staging deployment verification, reducing post-release bug rates by 25% across live production sites.</li>
          </ul>
        </div>
      </div>

      <div class="exp-item">
        <div class="exp-card">
          <div class="exp-top-row">
            <h3 class="exp-role">Web Developer Intern</h3>
            <span class="exp-dates">Jan 2026 – May 2026</span>
          </div>
          <p class="exp-org">Resilience Inc. · Tampa, FL (Remote)</p>
          <ul class="exp-bullets">
            <li>Optimized site-wide on-page SEO, dynamic Open Graph metadata, and semantic XML sitemaps, driving a 50% increase in organic search traffic and improving Google search rankings.</li>
            <li>Developed responsive frontend components with WordPress, Elementor, HTML5/CSS3, and custom PHP backend hooks tailored to complex client requirements.</li>
            <li>Refactored custom JavaScript/jQuery modules to streamline client-side event listeners and reduce DOM manipulation latency, improving mobile responsiveness.</li>
          </ul>
        </div>
      </div>

      <div class="exp-item">
        <div class="exp-card">
          <div class="exp-top-row">
            <h3 class="exp-role">Web Developer Intern</h3>
            <span class="exp-dates">Nov 2023 – Apr 2024</span>
          </div>
          <p class="exp-org">Stypix · Ahmedabad, India (Remote)</p>
          <ul class="exp-bullets">
            <li>Built dynamic, scalable web applications using PHP, MySQL, JavaScript (ES6+), and Bootstrap, turning Figma designs into pixel-perfect, accessible front-end pages.</li>
            <li>Resolved critical cross-browser compatibility issues, optimized SQL queries to cut database response times by 20%, and took part in peer code reviews.</li>
            <li>Integrated asynchronous AJAX calls for real-time form validation and data fetching, updating the page smoothly without full reloads.</li>
          </ul>
        </div>
      </div>

      <div class="exp-item">
        <div class="exp-card">
          <div class="exp-top-row">
            <h3 class="exp-role">Graphic Designer</h3>
            <span class="exp-dates">Dec 2023 – Oct 2024</span>
          </div>
          <p class="exp-org">Soni Creative · Nadiad, India</p>
          <ul class="exp-bullets">
            <li>Designed visual media assets for corporate identity and promotional marketing materials using creative design software and established workflows.</li>
          </ul>
        </div>
      </div>

    </div>
  </div>
</section>

<section id="projects">
  <div class="wrap">
    <div class="section-head">
      <h2 class="section-title">Projects</h2>
      <span class="section-note">./built</span>
    </div>
    <div class="projects-grid">

      <div class="project-card featured" style="--card-glow: var(--coral);">
        <div class="project-top">
          <h3 class="project-title">SLU Marketplace — Campus Buy &amp; Sell Platform</h3>
          <span class="project-num">01</span>
        </div>
        <p class="project-desc">A full-stack campus marketplace with Auth0 SLU-only access, cart, test-mode payments and campus meetup requests, deployed on Vercel with a Neon Postgres database. PostgreSQL full-text search reaches Precision@5 of 0.93 at a 60 ms median over 3,000+ listings, and content-based recommendations scored 1.00 against 0.06 for a popular-only baseline. An atomic conditional UPDATE inside a transaction prevents overselling: with 20 buyers checking out 5 units at once, exactly 5 sold every time.</p>
        <div class="project-bottom">
          <div class="project-stack"><span class="tag">React</span><span class="tag">FastAPI</span><span class="tag">PostgreSQL</span><span class="tag">Auth0</span><span class="tag">Vercel</span></div>
          <div class="project-links">
            <a href="https://github.com/preetsoni9603/campus-marketplace" target="_blank" rel="noopener">Code ↗</a>
          </div>
        </div>
      </div>

      <div class="project-card" style="--card-glow: var(--indigo);">
        <div class="project-top">
          <h3 class="project-title">Trend-Fx — Live Forex Dashboard</h3>
          <span class="project-num">02</span>
        </div>
        <p class="project-desc">A real-time financial analytics dashboard built with React.js and Recharts, fed by REST API endpoints for live forex trade tracking, with a Python/FastAPI trend forecasting algorithm that predicts currency movements from historical data.</p>
        <div class="project-bottom">
          <div class="project-stack"><span class="tag">React.js</span><span class="tag">FastAPI</span><span class="tag">Recharts</span></div>
          <div class="project-links">
            <a href="https://github.com/preetsoni9603" target="_blank" rel="noopener">Code ↗</a>
          </div>
        </div>
      </div>

      <div class="project-card" style="--card-glow: var(--coral);">
        <div class="project-top">
          <h3 class="project-title">2D Adventure Game Engine</h3>
          <span class="project-num">03</span>
        </div>
        <p class="project-desc">A tile-based 2D game engine with a fixed-timestep game loop, custom keyboard input handling and object-oriented entity inheritance, plus rule-based NPC behavior and AABB bounding-box collision detection for interactive map entities.</p>
        <div class="project-bottom">
          <div class="project-stack"><span class="tag">Java</span><span class="tag">Swing</span><span class="tag">OOP</span></div>
          <div class="project-links">
            <a href="https://github.com/preetsoni9603" target="_blank" rel="noopener">Code ↗</a>
          </div>
        </div>
      </div>

      <div class="project-card" style="--card-glow: var(--indigo);">
        <div class="project-top">
          <h3 class="project-title">E-Learning Platform</h3>
          <span class="project-num">04</span>
        </div>
        <p class="project-desc">Backend database integrations and content management features built with PHP and MySQL during the Stypix internship, with student navigation workflows and course filtering logic that made content easier to find.</p>
        <div class="project-bottom">
          <div class="project-stack"><span class="tag">PHP</span><span class="tag">MySQL</span><span class="tag">HTML/CSS</span></div>
          <div class="project-links">
            <a href="https://github.com/preetsoni9603" target="_blank" rel="noopener">Code ↗</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<section id="courses">
  <div class="wrap">
    <div class="section-head">
      <h2 class="section-title">Education &amp; Certifications</h2>
      <span class="section-note">learning.log</span>
    </div>

    <div class="edu-grid" style="margin-bottom:36px;">
      <div class="edu-card">
        <p class="edu-degree">Master of Science, Computer Science</p>
        <p class="edu-school">Saint Louis University</p>
        <p class="edu-dates">Jan 2025 – Dec 2026</p>
      </div>
      <div class="edu-card">
        <p class="edu-degree">Bachelor of Computer Applications</p>
        <p class="edu-school">Parul University</p>
        <p class="edu-dates">Mar 2021 – May 2024</p>
      </div>
    </div>

    <ul class="cert-list">
      <li><b>Agents and Workflows</b> — OpenAI Academy (Oct 2026)</li>
      <li><b>Introduction to Claude Cowork</b> — Anthropic Academy (Oct 2026)</li>
      <li><b>Claude Code 101</b> — Anthropic Academy (Sep 2026)</li>
      <li><b>Claude 101</b> — Anthropic Academy (Sep 2026)</li>
      <li><b>Applied AI Foundations</b> — OpenAI Academy (Sep 2026)</li>
      <li><b>AI Foundations</b> — OpenAI Academy (Aug 2026)</li>
      <li><b>Career Essentials: Getting Started with Your Professional Journey</b> (Nov 2024)</li>
      <li><b>Java Training</b> — Spoken Tutorial, IIT Bombay (Jun 2023)</li>
    </ul>
  </div>
</section>

<section id="resume">
  <div class="wrap">
    <div class="resume-card">
      <div>
        <h3>Want the full picture?</h3>
        <p>Full experience, education, and skills in one page</p>
      </div>
      <a class="btn btn-primary" href="/Preet_Soni_Resume.pdf?v=2026-12" download="Preet_Soni_Resume.pdf">Download Resume</a>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>