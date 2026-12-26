<?php
if (!defined('MEMBER_NAMA')) {
    if (file_exists(__DIR__ . '/identity.php')) {
        require_once __DIR__ . '/identity.php';
    }
}

$portfolioData = [
    'personalInfo' => [
        'name' => defined('MEMBER_NAMA') ? MEMBER_NAMA : "Faizul 'Afiat",
        'nim' => defined('MEMBER_NIM') ? MEMBER_NIM : "103012400356",
        'title' => "Software Developer",
        'subtitle' => "Informatics Engineering Student & Software Developer",
        'tagline' => "Heyyo everyone! Make your self comfortable and let me introduce myself while we enjoy a cup of coffee. Before we get started, feel free to check my <a href='./images/resume.pdf' target='_blank' rel='noopener noreferrer' style='color: var(--accent-cyan); text-decoration: underline; font-weight: 600;'>resume</a>.",
        'bio' => "I am a junior Software Developer and Informatics Engineering student at Telkom University. I have experience in handling cross-functional projects, managing database systems, and adapting quickly to complex technical and collaborative environments. And yet, i'm still learning to be a better developer. My dad told me if i wanna become a programmer, i shouldn't turn a blind eye to the world of technology",
        'avatar' => "./images/faizul.jpeg",
        'socials' => [
            'github' => "https://github.com/FaizulAfiat",
            'linkedin' => "https://www.linkedin.com/in/faizulafiat",
            'email' => "faizulafwork@gmail.com",
            'resume' => "./images/resume.pdf"
        ]
    ],

    'education' => [
        [
            'period' => '2024 - Present',
            'degree' => 'Bachelor of Informatics Engineering (S1 Teknik Informatika)',
            'institution' => 'Telkom University',
            'description' => 'Focusing on software engineering, database systems, distributed & cloud computing, and web application development.'
        ]
    ],

    'projects' => [
        [
            'id' => 1,
            'title' => "Padel Management Application",
            'description' => "A Padel court and session management application built using Java Enterprise Web technologies (Servlet/JSP) that implements the core principles of Object-Oriented Programming (OOP), developed as a 4th-semester college group project.",
            'image' => "./images/project1.png",
            'tags' => ["Java", "HTML5", "CSS3", "JavaScript"],
            'demoLink' => "#",
            'codeLink' => "https://github.com/FaizulAfiat",
            'featured' => true,
            'unfinished' => true
        ],
        [
            'id' => 2,
            'title' => "Library Management System",
            'description' => "A web-based library management system for tracking book inventory, member management, and loan records built with PHP and MySQL.",
            'image' => "./images/project2.svg",
            'tags' => ["PHP", "MySQL", "Bootstrap", "SQL"],
            'demoLink' => "#",
            'codeLink' => "https://github.com/FaizulAfiat",
            'featured' => true,
            'unfinished' => false
        ],
        [
            'id' => 3,
            'title' => "Hostel Allocation System",
            'description' => "A hostel room allocation and scheduling system for university students, optimizing room assignments based on preferences and constraints.",
            'image' => "./images/project3.svg",
            'tags' => ["Python", "Flask", "SQLite", "CSS"],
            'demoLink' => "#",
            'codeLink' => "https://github.com/FaizulAfiat",
            'featured' => false,
            'unfinished' => false
        ],
    ],

    'skills' => [
        [
            'category' => "Programming & Databases",
            'items' => [
                ['name' => 'Go', 'level' => 'Advanced', 'icon' => 'terminal', 'color' => 'var(--accent-cyan)'],
                ['name' => 'SQL & Databases', 'level' => 'Advanced', 'icon' => 'database', 'color' => 'var(--accent-purple)'],
                ['name' => 'PHP', 'level' => 'Advanced', 'icon' => 'code', 'color' => 'var(--accent-green)'],
                ['name' => 'Python', 'level' => 'Intermediate', 'icon' => 'file-code', 'color' => 'var(--accent-cyan)'],
                ['name' => 'Java & C++', 'level' => 'Intermediate', 'icon' => 'cpu', 'color' => 'var(--accent-purple)']
            ]
        ],
        [
            'category' => "Frontend Web Technologies",
            'items' => [
                ['name' => 'ReactJS', 'level' => 'Advanced', 'icon' => 'cpu', 'color' => 'var(--accent-cyan)'],
                ['name' => 'HTML5 & CSS3', 'level' => 'Expert', 'icon' => 'paintbrush', 'color' => 'var(--accent-purple)'],
                ['name' => 'JavaScript (ES6+)', 'level' => 'Advanced', 'icon' => 'terminal', 'color' => 'var(--accent-cyan)']
            ]
        ],
        [
            'category' => "Expertise & Professional Skills",
            'items' => [
                ['name' => 'Management Skills', 'level' => 'Advanced', 'icon' => 'folder-git-2', 'color' => 'var(--accent-cyan)'],
                ['name' => 'Communication Skills', 'level' => 'Advanced', 'icon' => 'message-square', 'color' => 'var(--accent-purple)'],
                ['name' => 'Critical Thinking', 'level' => 'Advanced', 'icon' => 'brain', 'color' => 'var(--accent-green)']
            ]
        ]
    ],

    'experience' => [
        [
            'period' => 'October 2025 - February 2026',
            'role' => 'Leader',
            'company' => 'PERFECT 2026 - PERMIB',
            'description' => 'Led a large-scale student event series, co-ordinated cross-functional teams, and established the core vision, mission, and organizational structure of the project. Managed strategic communication, risk mitigation plans, and established partnership agreements with various media partners.',
            'images' => [
                './images/perfect1.jpg',
                './images/perfect2.jpg',
                './images/perfect3.jpg',
                './images/perfect4.jpg'
            ]
        ],
        [
            'period' => 'April 2024 - June 2024',
            'role' => 'Frontend Developer',
            'company' => 'PT. Savana Madani Teknologi',
            'description' => 'Successfully delivered assigned web development projects by managing tasks effectively and consistently meeting tight launch deadlines. Provided critical support for ongoing software projects by collaborating with team members to resolve frontend issues and implement innovative interface solutions.',
            'images' => [
                './images/samalogi1.JPG'
            ]
        ]
    ]
];
