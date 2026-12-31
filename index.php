<?php
$profile = array(
    'name' => 'shettiiiiii',
    'title' => 'Full-Stack Developer and AI Enthusiast.',
    'summary' => 'Results-driven BCA fresher specializing in full-stack web development, backend engineering, generative AI, and prompt-driven applications. I enjoy building practical digital products with clean interfaces and reliable logic.',
    'location' => 'Davanagere, Karnataka',
    'phone' => '+91 6362479867',
    'phone_link' => 'tel:+916362479867',
    'instagram' => 'https://www.instagram.com/shettiiii/',
    'whatsapp' => 'https://wa.me/916362479867',
    'email' => 'shettiiiiii@gmail.com',
    'image' => 'assets/profile-photo.jpg?v=202612311452',
    'resume' => 'assets/SHETTY-A-P-RESUME.pdf',
);

$heroPoints = array(
    'Davanagere, Karnataka',
    'PHP, MySQL, Python, JavaScript',
    'Focused on secure, useful digital products',
);

$stats = array(
    array('value' => '4', 'label' => 'Major academic projects'),
    array('value' => '6+', 'label' => 'Core technologies used'),
    array('value' => '1', 'label' => 'Technical fest win'),
);

$focusCards = array(
    array(
        'label' => 'What I bring',
        'title' => 'Full-stack execution',
        'copy' => 'Comfortable working across HTML, CSS, PHP, JavaScript, databases, and AI-powered applications.',
    ),
    array(
        'label' => 'How I work',
        'title' => 'Structured and practical',
        'copy' => 'I focus on validation, authentication, database design, and simple interfaces that are easy to use and maintain.',
    ),
    array(
        'label' => 'Mindset',
        'title' => 'Always learning',
        'copy' => 'I enjoy improving through hands-on builds, problem solving, debugging, and project-based learning.',
    ),
);

$skills = array(
    array(
        'title' => 'Generative AI',
        'copy' => 'Building and using generative AI solutions for text, images, automation, and intelligent workflows.',
        'items' => array('Generative AI', 'Large Language Models', 'RAG', 'AI Workflows', 'Text Generation'),
    ),
    array(
        'title' => 'Prompt Engineering',
        'copy' => 'Creating clear prompts, structured instructions, reusable templates, and reliable AI responses.',
        'items' => array('Prompt Design', 'Prompt Optimization', 'Few-Shot Prompting', 'Chain-of-Thought', 'System Prompts'),
    ),
    array(
        'title' => 'AI Development',
        'copy' => 'Developing AI-powered applications and integrating models through APIs and backend systems.',
        'items' => array('Python', 'AI APIs', 'OpenAI Tools', 'LangChain', 'Model Integration'),
    ),
    array(
        'title' => 'AI Content Creation',
        'copy' => 'Using AI tools to plan, write, edit, and improve engaging digital content.',
        'items' => array('AI Writing', 'Content Strategy', 'SEO Content', 'Editing', 'Social Media'),
    ),
    array(
        'title' => 'Web Development',
        'copy' => 'Building modern, responsive, and intelligent full-stack web applications.',
        'items' => array('HTML5', 'CSS3', 'JavaScript', 'PHP', 'REST APIs', 'MySQL'),
    ),
    array(
        'title' => 'AI Tools & Automation',
        'copy' => 'Automating repetitive tasks and creating practical AI-assisted developer workflows.',
        'items' => array('Automation', 'Chatbots', 'AI Assistants', 'GitHub Copilot', 'Data Analysis'),
    ),
);

$projects = array(
    array(
        'year' => '2026',
        'type' => 'Academic Project',
        'name' => 'AI Content Generator',
        'summary' => 'A full-stack PHP and MySQL application that creates, organizes, and improves written content with AI-assisted workflows.',
        'points' => array(
            'Built content generation workflows with reusable prompt templates.',
            'Created an admin dashboard for saved prompts, generated results, and analytics.',
            'Designed organized data storage for content categories and history.',
        ),
        'stack' => array('PHP', 'MySQL', 'JavaScript', 'Generative AI'),
    ),
    array(
        'year' => '2026',
        'type' => 'Academic Project',
        'name' => 'AI Chat Assistant',
        'summary' => 'A Python and PHP assistant that answers questions, improves prompts, and supports everyday content and development tasks.',
        'points' => array(
            'Built conversational workflows for AI-powered responses.',
            'Designed a relational database for chat history and prompt management.',
            'Created a PHP dashboard for testing, reviewing, and organizing interactions.',
        ),
        'stack' => array('Python', 'PHP', 'MySQL', 'Prompt Engineering'),
    ),
    array(
        'year' => '2026',
        'type' => 'Academic Project',
        'name' => 'Local Finder System',
        'summary' => 'A complete full-stack web application with role-based access, location management, service discovery, and reservation workflows.',
        'points' => array(
            'Developed CRUD modules for services, categories, and location-based workflows.',
            'Implemented role-based access control for safer administration.',
            'Structured the app around practical database design and user flow automation.',
        ),
        'stack' => array('PHP', 'MySQL', 'HTML5', 'CSS3', 'JavaScript'),
    ),
    array(
        'year' => '2025',
        'type' => 'Academic Project',
        'name' => 'Bike Showroom Management System',
        'summary' => 'An object-oriented desktop application in C# for showroom operations, route validation, seat allocation, and structured user workflows.',
        'points' => array(
            'Designed the project around OOP concepts and consistent workflow handling.',
            'Used Oracle 10g for structured storage and retrieval of records.',
            'Focused on reliable user actions and organized business logic.',
        ),
        'stack' => array('C#', '.NET', 'Oracle 10g', 'Desktop Development'),
    ),
);

$education = array(
    array(
        'year' => 'BCA',
        'title' => 'Bachelor of Computer Applications',
        'institution' => 'JH Patel Institute College',
        'result' => 'GPA: 6.8 / 10',
    ),
    array(
        'year' => 'PUC',
        'title' => 'Pre-University Course',
        'institution' => 'Karnataka State Board',
        'result' => '51%',
    ),
    array(
        'year' => 'SSLC',
        'title' => 'Secondary School Leaving Certificate',
        'institution' => 'Karnataka State Board',
        'result' => '61.75%',
    ),
);

$achievements = array(
    'AI and Generative AI Foundations',
    '1st Place - Aakansha Technical Fest',
);

$contactCards = array(
    array(
        'label' => 'Email',
        'value' => 'shettiiiiii@gmail.com',
        'link' => 'mailto:shettiiiiii@gmail.com',
    ),
    array(
        'label' => 'Phone',
        'value' => '+91 6362479867',
        'link' => 'tel:+916362479867',
    ),
    array(
        'label' => 'Location',
        'value' => 'Davanagere, Karnataka',
        'link' => '',
    ),
);

function escape($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escape($profile['name']) ?> | Modern Portfolio</title>
    <meta name="description" content="Modern personal portfolio for <?php echo escape($profile['name']) ?>, a full-stack developer and AI enthusiast.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=202612311504">
</head>
<body>
    <header class="site-header">
        <div class="site-header-inner">
            <a class="brand site-brand" href="#top" aria-label="Go to top">
                <span class="brand-mark">SAP</span>
                <span class="brand-copy">
                    <strong><?php echo escape($profile['name']) ?></strong>
                    <span>Portfolio</span>
                </span>
            </a>

            <nav class="site-nav" aria-label="Primary navigation">
                <a href="#about">About</a>
                <a href="#skills">Skills</a>
                <a href="#projects">Projects</a>
                <a href="#education">Education</a>
                <a href="#contact">Contact</a>
            </nav>

            <a class="button button-ghost site-resume" href="<?php echo escape($profile['resume']) ?>" download>Resume</a>
        </div>
    </header>

    <div class="page-shell">
        <header class="hero" id="top">
            <div class="hero-layout">
                <section class="hero-copy">
                    <p class="hero-kicker">Open to software developer and AI opportunities</p>
                    <h1><?php echo escape($profile['name']) ?></h1>
                    <p class="hero-subtitle"><?php echo escape($profile['title']) ?></p>
                    <p class="hero-summary"><?php echo escape($profile['summary']) ?></p>

                    <div class="hero-actions">
                        <a class="button button-primary" href="<?php echo escape($profile['resume']) ?>" download>Download Resume</a>
                        <a class="button button-secondary" href="mailto:<?php echo escape($profile['email']) ?>">Hire Me</a>
                    </div>

                    <ul class="list-reset hero-points">
                        <?php foreach ($heroPoints as $point): ?>
                            <li><?php echo escape($point) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="stats-grid">
                        <?php foreach ($stats as $stat): ?>
                            <article class="stat-card">
                                <span class="stat-value"><?php echo escape($stat['value']) ?></span>
                                <span class="stat-label"><?php echo escape($stat['label']) ?></span>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <aside class="hero-visual">
                    <span class="hero-name" aria-hidden="true"><?php echo escape($profile['name']) ?></span>
                    <div class="portrait-card">
                        <div class="portrait-frame">
                            <img src="<?php echo escape($profile['image']) ?>" alt="Portrait of <?php echo escape($profile['name']) ?>">
                        </div>
                    </div>
                    <div class="signal-card signal-card-bottom">
                        <span class="signal-title">Current Focus</span>
                        <strong>AI applications, web development, and prompt automation</strong>
                    </div>
                </aside>
            </div>
        </header>

        <main>
            <section class="section section-about" id="about">
                <div class="section-head">
                    <p class="section-kicker">About</p>
                    <h2>Building web products that are clean, useful, and future-ready.</h2>
                </div>

                <div class="about-layout">
                    <article class="story-card">
                        <p>I like creating applications that are practical in real use, not just good on paper. My work combines frontend presentation, backend logic, data management, and user-focused structure so the final result feels polished and reliable.</p>
                        <p>From AI content tools to admin dashboards and location-based systems, I enjoy turning project ideas into working software that solves real problems and can be improved over time.</p>
                    </article>

                    <div class="focus-stack">
                        <?php foreach ($focusCards as $card): ?>
                            <article class="focus-card">
                                <p class="focus-label"><?php echo escape($card['label']) ?></p>
                                <h3><?php echo escape($card['title']) ?></h3>
                                <p><?php echo escape($card['copy']) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="section section-skills" id="skills">
                <div class="section-head">
                    <p class="section-kicker">Skills</p>
                    <h2>A modern toolkit across AI development, web engineering, and content creation.</h2>
                </div>

                <div class="skills-grid">
                    <?php foreach ($skills as $skill): ?>
                        <article class="skill-card">
                            <h3><?php echo escape($skill['title']) ?></h3>
                            <p class="skill-copy"><?php echo escape($skill['copy']) ?></p>
                            <div class="tag-list">
                                <?php foreach ($skill['items'] as $item): ?>
                                    <span class="tag"><?php echo escape($item) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="section section-projects" id="projects">
                <div class="section-head">
                    <p class="section-kicker">Projects</p>
                    <h2>Selected work that shows both implementation skill and real problem-solving.</h2>
                </div>

                <div class="projects-list">
                    <?php foreach ($projects as $project): ?>
                        <article class="project-card">
                            <div class="project-meta">
                                <span><?php echo escape($project['year']) ?></span>
                                <span><?php echo escape($project['type']) ?></span>
                            </div>
                            <h3><?php echo escape($project['name']) ?></h3>
                            <p class="project-summary"><?php echo escape($project['summary']) ?></p>
                            <ul class="project-points">
                                <?php foreach ($project['points'] as $point): ?>
                                    <li><?php echo escape($point) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="tag-list">
                                <?php foreach ($project['stack'] as $item): ?>
                                    <span class="tag tag-dark"><?php echo escape($item) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="section section-journey" id="education">
                <div class="section-head">
                    <p class="section-kicker">Education</p>
                    <h2>Academic background, certifications, and growth milestones.</h2>
                </div>

                <div class="journey-layout">
                    <div class="timeline-panel">
                        <?php foreach ($education as $item): ?>
                            <article class="timeline-item">
                                <span class="timeline-dot"></span>
                                <div>
                                    <p class="timeline-year"><?php echo escape($item['year']) ?></p>
                                    <h3><?php echo escape($item['title']) ?></h3>
                                    <p><?php echo escape($item['institution']) ?></p>
                                    <strong><?php echo escape($item['result']) ?></strong>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <aside class="achievement-panel">
                        <p class="focus-label">Highlights</p>
                        <h3>Certifications and achievements</h3>
                        <ul class="achievement-list">
                            <?php foreach ($achievements as $achievement): ?>
                                <li><?php echo escape($achievement) ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="achievement-note">
                            <p>I am especially interested in roles where I can grow through real product work, collaboration, and secure software development.</p>
                        </div>
                    </aside>
                </div>
            </section>

            <section class="section section-contact" id="contact">
                <div class="contact-layout">
                    <div class="contact-copy">
                        <p class="section-kicker">Contact</p>
                        <h2>Let's build something modern, useful, and dependable.</h2>
                        <p>If you are hiring for an entry-level developer or AI-focused role, I would be glad to connect and talk through my projects and skills.</p>

                        <div class="hero-actions">
                            <a class="button button-primary" href="mailto:<?php echo escape($profile['email']) ?>">Send Email</a>
                            <a class="button button-secondary contact-secondary" href="<?php echo escape($profile['phone_link']) ?>">Call Me</a>
                            <a class="button button-secondary contact-secondary" href="<?php echo escape($profile['instagram']) ?>" target="_blank" rel="noopener noreferrer">Instagram</a>
                            <a class="button button-secondary contact-secondary" href="<?php echo escape($profile['whatsapp']) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                        </div>
                    </div>

                    <div class="contact-cards">
                        <?php foreach ($contactCards as $card): ?>
                            <article class="contact-card">
                                <span class="contact-label"><?php echo escape($card['label']) ?></span>
                                <?php if ($card['link'] !== ''): ?>
                                    <a href="<?php echo escape($card['link']) ?>"><?php echo escape($card['value']) ?></a>
                                <?php else: ?>
                                    <p><?php echo escape($card['value']) ?></p>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        </main>

        <footer class="footer">
            <p>&copy; <?php echo date('Y') ?> <?php echo escape($profile['name']) ?>. Built with HTML, CSS, and PHP.</p>
        </footer>
    </div>
</body>
</html>

