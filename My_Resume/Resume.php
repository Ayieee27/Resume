<?php
$resume = [
    'name' => 'Ayessa Marie B. Luzon',
    'title' => 'Bachelor of Science in Computer Science - Student',
    'contact' => [
        'Email' => '22-06139@g.batstate-u.edu.ph',
        'Phone' => '+63 9551590368',
        'Location' => 'Bolbok, Batangas City',
        'Civil Status' => 'Single',
        'Date of Birth'=> 'April 27, 2004',
        'Citizenship'=> 'Filipino',
    ],
    'summary' => "Motivated and detail-oriented Computer Science student with a strong foundation in web development, programming, and database management. Eager to contribute technical skills and problem-solving abilities to support organizational growth, while continuously enhancing knowledge and expertise in software development.",
    'experience' => [
        [
            'role' => 'Admin Secretary',
            'company' => 'LLD - AQUA C',
            'period' => 'Jan 2023 — Present',
            'details' => [
                'Provided administrative and clerical support, including managing correspondence, scheduling, and record keeping.',
                'Prepared, formatted, and maintained official documents and reports with accuracy.',
                'Handled data entry, maintained databases, and assisted with project coordination tasks.',
            ],
        ],
    ],
    'education' => [
        [
            'school' => 'University of Batangas - Elementary',
            'period' => '2016',
            'degree' => 'Elementary Graduate'
        ],
        [
            'school' => 'University of Batangas - Secondary (JHS)',
            'period' => '2020',
            'degree' => 'Junior High School Graduate'
        ],
        [
            'school' => 'University of Batangas - Secondary (SHS)',
            'period' => '2022',
            'degree' => 'Senior High School Graduate'
        ],
        [
            'school' => 'Batangas State University - TNEU',
            'period' => '2022 — 2026',
            'degree' => 'Bachelor of Science in Computer Science'
        ],
    ],
    'skills' => [
        'PHP', 'Laravel', 'PostgreSQL', 'MySQL', 'HTML', 'CSS', 'JavaScript',
        'Time Management', 'Problem-Solving', 'Technical Proficiency', 'Team Collaboration'
    ]
];
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo $resume['name']; ?> — Resume</title>
    <style>
        body {
            font-family: Arial, sans-serif; 
            margin:0; 
            padding:20px; 
            color:#222;
            background: url("images/resubg.jpg") no-repeat center center fixed;
            background-size: cover;
        }
        .container { 
            max-width:900px; 
            margin:0 auto; 
            background:#fff; 
            padding:28px; 
            border-radius:8px; 
            box-shadow:0 6px 18px rgba(0,0,0,.08); 
        }
        header { 
            display:flex; 
            justify-content:space-between; 
            align-items:center; 
            gap:20px; 
            border-bottom:2px solid #eee; 
            padding-bottom:15px; 
            margin-bottom:20px; 
        }
        .profile-pic {
            width:190px;
            height:190px;
            border-radius:50%;
            object-fit:cover;
            border:3px solid #0b74de;
        }
        .left h1 { margin:0; font-size:26px; color:#0b74de; }
        .title { color:#444; margin:4px 0 0; font-size:15px; font-weight:500; }
        .contact { text-align:right; font-size:14px; color:#555; }
        h2 { color:#0b74de; font-size:17px; margin-top:25px; margin-bottom:10px; border-bottom:1px solid #eee; padding-bottom:5px; }
        ul { margin:6px 0; padding-left:18px; }
        .skills span { display:inline-block; margin:4px 6px 4px 0; font-size:13px; padding:6px 10px; border-radius:4px; background:#eef4fb; }
        .two-col { display:grid; grid-template-columns: 1fr 280px; gap:30px; }
        @media(max-width:760px) { 
            .two-col { grid-template-columns: 1fr; } 
            .contact { text-align:left; } 
        }
        .download-btn {
            display:inline-block;
            margin-top:20px;
            padding:10px 16px;
            background:#0b74de;
            color:#fff;
            text-decoration:none;
            border-radius:5px;
            font-size:14px;
        }
        .download-btn:hover {
            background:#095bb5;
        }
    </style>
</head>
<body>
<div class="container">
    <header>
        <div class="left">
            <img src="images/profile pic.png" alt="Profile Picture" class="profile-pic">
            <h1><?php echo $resume['name']; ?></h1>
            <p class="title"><?php echo $resume['title']; ?></p>
        </div>
        <div class="contact">
            <?php foreach ($resume['contact'] as $key => $value): ?>
                <div><strong><?php echo $key; ?>:</strong> <?php echo $value; ?></div>
            <?php endforeach; ?>
        </div>
    </header>

    <div class="two-col">
        <main>
            <h2>Professional Summary</h2>
            <p><?php echo $resume['summary']; ?></p>

            <h2>Experience</h2>
            <?php foreach ($resume['experience'] as $exp): ?>
                <div style="margin-bottom:16px">
                    <strong><?php echo $exp['role']; ?></strong> — <em><?php echo $exp['company']; ?></em>
                    <div style="font-size:13px;color:#666"><?php echo $exp['period']; ?></div>
                    <ul>
                        <?php foreach ($exp['details'] as $d): ?>
                            <li><?php echo $d; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </main>

        <aside>
            <?php if (!empty($resume['skills'])): ?>
                <h2>Skills</h2>
                <div class="skills">
                    <?php foreach ($resume['skills'] as $skill): ?>
                        <span><?php echo $skill; ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <h2>Education</h2>
            <?php foreach ($resume['education'] as $ed): ?>
                <div style="margin-bottom:10px">
                    <strong><?php echo $ed['degree']; ?></strong>
                    <div style="font-size:13px;color:#666"><?php echo $ed['school']; ?> • <?php echo $ed['period']; ?></div>
                </div>
            <?php endforeach; ?>
        </aside>
    </div>

    <!-- Download button -->
    <a href="download.php" class="download-btn">Download as PDF</a>
</div>
</body>
</html>
