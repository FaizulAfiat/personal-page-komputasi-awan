<?php
require_once __DIR__ . '/portfolio_data.php';
require_once __DIR__ . '/app/services/qna_service.php';

$ctx = qna_bootstrap();
$served = __DIR__ . '/app/partials/served_by.php';
$csrfToken = $ctx['csrf_token'];
$personalInfo = $portfolioData['personalInfo'];
$skills = $portfolioData['skills'];
$projects = $portfolioData['projects'] ?? [];
$experience = $portfolioData['experience'] ?? [];
$education = $portfolioData['education'] ?? [];

$qnaList = qna_list_questions($ctx, ['urut' => 'upvote'], 3);
$qnaSummary = [
    'available' => !$qnaList['error'],
    'total' => $qnaList['total_data'],
    'items' => $qnaList['items'],
];

$allTags = ['All'];
foreach ($projects as $p) {
    if (!empty($p['tags'])) {
        foreach ($p['tags'] as $t) {
            if (!in_array($t, $allTags)) {
                $allTags[] = $t;
            }
        }
    }
}

function renderExperienceImages($images) {
    if (empty($images)) return '';
    $filtered = array_values(array_filter($images));
    $count = count($filtered);
    if ($count === 0) return '';

    $html = '';
    if ($count === 1) {
        $img = htmlspecialchars($filtered[0]);
        $html .= '<div style="margin-top: 1rem; border-radius: 12px; overflow: hidden; border: 1px solid var(--glass-border); height: 320px;">';
        $html .= '<img src="' . $img . '" alt="Experience Media" class="previewable-image" style="width: 100%; height: 100%; object-fit: cover; cursor: zoom-in;" />';
        $html .= '</div>';
    } elseif ($count === 2) {
        $html .= '<div style="margin-top: 1rem; border-radius: 12px; overflow: hidden; border: 1px solid var(--glass-border); display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; padding: 0.35rem; background: var(--bg-primary); height: 280px;">';
        foreach ($filtered as $img) {
            $html .= '<img src="' . htmlspecialchars($img) . '" alt="Experience Media" class="previewable-image" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px; cursor: zoom-in;" />';
        }
        $html .= '</div>';
    } elseif ($count === 3) {
        $html .= '<div style="margin-top: 1rem; border-radius: 12px; overflow: hidden; border: 1px solid var(--glass-border); display: grid; grid-template-columns: 2fr 1fr; grid-template-rows: 1fr 1fr; gap: 0.5rem; padding: 0.35rem; background: var(--bg-primary); height: 360px;">';
        $html .= '<img src="' . htmlspecialchars($filtered[0]) . '" alt="Experience Media 1" class="previewable-image" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px; cursor: zoom-in; grid-row: span 2;" />';
        $html .= '<img src="' . htmlspecialchars($filtered[1]) . '" alt="Experience Media 2" class="previewable-image" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px; cursor: zoom-in; grid-column: 2; grid-row: 1;" />';
        $html .= '<img src="' . htmlspecialchars($filtered[2]) . '" alt="Experience Media 3" class="previewable-image" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px; cursor: zoom-in; grid-column: 2; grid-row: 2;" />';
        $html .= '</div>';
    } else {
        $html .= '<div style="margin-top: 1rem; border-radius: 12px; overflow: hidden; border: 1px solid var(--glass-border); display: grid; grid-template-columns: 1fr 1fr; grid-template-rows: 1fr 1fr; gap: 0.5rem; padding: 0.35rem; background: var(--bg-primary); height: 360px;">';
        for ($i = 0; $i < min(4, $count); $i++) {
            $html .= '<img src="' . htmlspecialchars($filtered[$i]) . '" alt="Experience Media ' . ($i + 1) . '" class="previewable-image" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px; cursor: zoom-in;" />';
        }
        $html .= '</div>';
    }
    return $html;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <link rel="icon" type="image/png" href="./images/notion_icon.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($personalInfo['name']); ?> | Portofolio</title>
  <meta name="description" content="Portofolio profesional <?= htmlspecialchars($personalInfo['name']); ?> - <?= htmlspecialchars($personalInfo['title']); ?>" />

  <link rel="stylesheet" href="./assets/portfolio.css" />

  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

  <div class="served-by-container">
    <?php if (file_exists($served)) include $served; ?>
  </div>

  <header style="position: sticky; top: 0; z-index: 100;">
    <nav class="glass" style="border-top: none; border-left: none; border-right: none; background: rgba(255, 255, 255, 0.9);">
      <div class="container" style="display: flex; justify-content: space-between; align-items: center; height: 70px;">
        <div style="display: flex; align-items: center; gap: 6px; font-size: 0.9rem; font-weight: 500;">
          <span style="color: var(--text-secondary);"><?= htmlspecialchars($personalInfo['name']); ?></span>
          <span style="color: var(--text-muted);">/</span>
          <span style="font-weight: 600;">Portofolio</span>
        </div>

        <div style="display: flex; gap: 2rem; align-items: center;">
          <div class="nav-links-container" style="display: flex; gap: 1.5rem;">
            <a href="#about" style="color: var(--text-secondary); text-decoration: none; font-size: 0.9rem; font-weight: 500;">About</a>
            <a href="#skills" style="color: var(--text-secondary); text-decoration: none; font-size: 0.9rem; font-weight: 500;">Skills</a>
            <a href="#projects" style="color: var(--text-secondary); text-decoration: none; font-size: 0.9rem; font-weight: 500;">Projects</a>
            <a href="#experience" style="color: var(--text-secondary); text-decoration: none; font-size: 0.9rem; font-weight: 500;">Experience</a>
            <a href="#qna" style="color: var(--text-secondary); text-decoration: none; font-size: 0.9rem; font-weight: 500;">Q&amp;A</a>
            <a href="#contact" style="color: var(--text-secondary); text-decoration: none; font-size: 0.9rem; font-weight: 500;">Contact</a>
            <a href="qna.php" style="color: var(--accent-cyan); text-decoration: none; font-size: 0.9rem; font-weight: 600;">App Q&amp;A</a>
          </div>

          <a href="<?= htmlspecialchars($personalInfo['socials']['resume']); ?>" target="_blank" rel="noreferrer" class="neon-button" style="padding: 0.4rem 1rem; font-size: 0.8rem;">
            Resume <i data-lucide="download" style="width: 14px; height: 14px; margin-left: 4px;"></i>
          </a>
        </div>
      </div>
    </nav>
  </header>

  <main>

  <section id="home" style="min-height: auto; padding-top: 4rem; padding-bottom: 3rem;">
    <div class="container hero-grid">
      <div>
        <h1 style="margin-bottom: 0.25rem; font-weight: 800; letter-spacing: -0.03em;">
          <?= htmlspecialchars($personalInfo['name']); ?>
        </h1>

        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem; flex-wrap: wrap;">
          <span class="text-mono" style="font-size: 1rem; color: var(--accent-cyan); font-weight: 600;">
            NIM: <?= htmlspecialchars($personalInfo['nim']); ?>
          </span>
          <span style="color: var(--text-muted);">•</span>
          <span class="text-mono" style="font-size: 1rem; color: var(--text-secondary); font-weight: 500;">
            <?= htmlspecialchars($personalInfo['title']); ?>
          </span>
        </div>

        <p style="margin-bottom: 2rem; max-width: 700px; line-height: 1.7; color: var(--text-secondary); font-size: 1.05rem;">
          <?= $personalInfo['tagline']; ?>
        </p>

        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
          <a href="#projects" class="neon-button">
            Explore Projects
          </a>
          <a href="#contact" class="neon-button purple">
            Get In Touch
          </a>
        </div>
      </div>

      <div style="display: flex; justify-content: flex-end; align-items: center;">
        <div style="cursor: default;" title="Hello, I'm <?= htmlspecialchars($personalInfo['name']); ?>!">
          <img
            src="./images/notion_transparent.png"
            alt="Notion Face"
            style="width: 260px; height: 260px; object-fit: contain; display: block;"
          />
        </div>
      </div>
    </div>
  </section>

  <section id="about" style="background: rgba(34, 139, 70, 0.02);">
    <div class="container">
      <div style="margin-bottom: 2.5rem;">
        <h2>About Me</h2>
      </div>

      <div class="about-grid">
        <div style="display: flex; justify-content: center;">
          <div class="glass" style="padding: 0.5rem; width: 280px; border-radius: 16px;">
            <img
              src="<?= htmlspecialchars($personalInfo['avatar']); ?>"
              alt="<?= htmlspecialchars($personalInfo['name']); ?>"
              style="width: 100%; height: 320px; object-fit: cover; border-radius: 12px; filter: grayscale(5%) contrast(100%);"
            />
          </div>
        </div>

        <div>
          <h3 style="margin-bottom: 0.5rem; font-weight: 600;">Get to know about me!</h3>
          <p class="text-mono" style="color: var(--accent-cyan); font-weight: 600; font-size: 0.95rem; margin-bottom: 1rem;">
            <?= htmlspecialchars($personalInfo['name']); ?> &mdash; NIM: <?= htmlspecialchars($personalInfo['nim']); ?>
          </p>
          <p style="margin-bottom: 1.5rem; line-height: 1.8;">
            <?= htmlspecialchars($personalInfo['bio']); ?>
          </p>
        </div>
      </div>
    </div>
  </section>

  <section id="skills">
    <div class="container">
      <div style="margin-bottom: 2.5rem;">
        <h2>Competencies</h2>
      </div>

      <div style="display: flex; flex-direction: column; gap: 3rem;">
        <?php foreach ($skills as $cat): ?>
          <div style="margin-bottom: 2.5rem;">
            <h3 class="text-mono" style="font-size: 1.1rem; color: var(--text-secondary); margin-bottom: 1.5rem; border-left: 3px solid var(--accent-cyan); padding-left: 0.75rem;">
              <?= htmlspecialchars($cat['category']); ?>
            </h3>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
              <?php foreach ($cat['items'] as $skill): ?>
                <div class="tilt-card" style="padding: 1.5rem; display: flex; align-items: center; gap: 1.25rem;">
                  <div style="background: rgba(255, 255, 255, 0.9); padding: 0.75rem; border-radius: 8px; border: 1px solid var(--glass-border); display: flex; justify-content: center; align-items: center;">
                    <i data-lucide="<?= htmlspecialchars($skill['icon']); ?>" style="width: 24px; height: 24px; color: <?= htmlspecialchars($skill['color']); ?>;"></i>
                  </div>

                  <div style="flex: 1;">
                    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.25rem;"><?= htmlspecialchars($skill['name']); ?></h4>
                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.75rem; color: var(--text-muted);">
                      <span class="text-mono"><?= htmlspecialchars($skill['level']); ?></span>
                      <span>System Active</span>
                    </div>

                    <?php
                    $width = ($skill['level'] === 'Expert') ? '90%' : (($skill['level'] === 'Advanced') ? '75%' : '55%');
                    ?>
                    <div style="width: 100%; height: 4px; background-color: var(--bg-tertiary); border-radius: 2px; margin-top: 0.5rem; overflow: hidden;">
                      <div style="width: <?= $width; ?>; height: 100%; background-color: <?= htmlspecialchars($skill['color']); ?>; box-shadow: 0 0 8px <?= htmlspecialchars($skill['color']); ?>;"></div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="projects" style="background: rgba(34, 139, 70, 0.02);">
    <div class="container">
      <div style="margin-bottom: 2rem;">
        <h2>Projects</h2>
      </div>

      <div style="display: flex; justify-content: center; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 3rem;">
        <?php foreach ($allTags as $idx => $tag): ?>
          <button
            class="filter-btn"
            data-tag="<?= htmlspecialchars($tag); ?>"
            style="background: <?= $idx === 0 ? 'var(--accent-cyan)' : 'transparent'; ?>;
                   color: <?= $idx === 0 ? 'var(--bg-primary)' : 'var(--text-secondary)'; ?>;
                   border: 1px solid <?= $idx === 0 ? 'var(--accent-cyan)' : 'var(--glass-border)'; ?>;
                   padding: 0.4rem 1rem;
                   border-radius: 20px;
                   font-size: 0.8rem;
                   font-family: var(--font-mono);
                   font-weight: 600;
                   cursor: pointer;
                   transition: all var(--transition-fast);
                   <?= $idx === 0 ? 'box-shadow: 0 0 15px rgba(0, 255, 255, 0.3);' : ''; ?>"
          >
            <?= htmlspecialchars($tag); ?>
          </button>
        <?php endforeach; ?>
      </div>

      <div id="projectsGrid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(330px, 1fr)); gap: 2rem;">
        <?php foreach ($projects as $project): ?>
          <div class="project-card-wrapper" data-tags="<?= htmlspecialchars(implode(',', $project['tags'])); ?>" style="transition: all 0.3s ease;">
            <div class="tilt-card" style="height: 100%; display: flex; flex-direction: column; overflow: hidden; position: relative;">
              
              <?php if (!empty($project['unfinished'])): ?>
                <div style="position: absolute; top: 16px; right: -28px; background: var(--text-primary); color: #ffffff; font-size: 0.6rem; font-weight: 700; letter-spacing: 0.08em; padding: 3px 28px; transform: rotate(45deg); z-index: 10; box-shadow: 0 1px 3px rgba(15,15,15,0.1); pointer-events: none; text-transform: uppercase;">
                  UNFINISHED
                </div>
              <?php endif; ?>

              <div style="position: relative; overflow: hidden; height: 200px;">
                <img
                  src="<?= htmlspecialchars($project['image']); ?>"
                  alt="<?= htmlspecialchars($project['title']); ?>"
                  class="previewable-image"
                  style="width: 100%; height: 100%; object-fit: cover; cursor: zoom-in; display: block;"
                />
                <div style="position: absolute; top: 12px; right: 12px; z-index: 2; background: rgba(255, 255, 255, 0.92); border: 1px solid var(--glass-border); border-radius: 8px; padding: 0.2rem 0.5rem; font-size: 0.7rem; color: var(--accent-cyan); font-family: var(--font-mono);">
                  Project Node #<?= htmlspecialchars($project['id']); ?>
                </div>
              </div>

              <div style="padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem; flex: 1; justify-content: space-between;">
                <div>
                  <h4 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 0.5rem;"><?= htmlspecialchars($project['title']); ?></h4>
                  <p style="font-size: 0.88rem; color: var(--text-secondary); line-height: 1.6;">
                    <?= htmlspecialchars($project['description']); ?>
                  </p>
                </div>

                <div>
                  <div style="display: flex; flex-wrap: wrap; gap: 0.4rem; margin-bottom: 1rem;">
                    <?php foreach ($project['tags'] as $tag): ?>
                      <span class="notion-tag"><?= htmlspecialchars($tag); ?></span>
                    <?php endforeach; ?>
                  </div>

                  <div style="display: flex; gap: 1.5rem; border-top: 1px solid var(--glass-border); padding-top: 1rem;">
                    <?php if (!empty($project['codeLink']) && $project['codeLink'] !== '#'): ?>
                      <a href="<?= htmlspecialchars($project['codeLink']); ?>" target="_blank" rel="noreferrer" style="display: flex; align-items: center; gap: 6px; color: var(--accent-cyan); text-decoration: none; font-size: 0.8rem; font-weight: 600; font-family: var(--font-mono);">
                        <i data-lucide="github" style="width: 14px; height: 14px;"></i> SOURCE_CODE
                      </a>
                    <?php else: ?>
                      <span style="display: flex; align-items: center; gap: 6px; color: var(--text-muted); font-size: 0.8rem; font-weight: 600; font-family: var(--font-mono);">
                        <i data-lucide="github" style="width: 14px; height: 14px;"></i> PRIVATE_REPO
                      </span>
                    <?php endif; ?>
                    <?php if (!empty($project['demoLink']) && $project['demoLink'] !== '#'): ?>
                      <a href="<?= htmlspecialchars($project['demoLink']); ?>" target="_blank" rel="noreferrer" style="display: flex; align-items: center; gap: 6px; color: var(--text-primary); text-decoration: none; font-size: 0.8rem; font-weight: 600; font-family: var(--font-mono);">
                        <i data-lucide="external-link" style="width: 14px; height: 14px;"></i> LIVE_DEMO
                      </a>
                    <?php else: ?>
                      <span style="display: flex; align-items: center; gap: 6px; color: var(--text-muted); font-size: 0.8rem; font-weight: 600; font-family: var(--font-mono);">
                        <i data-lucide="external-link" style="width: 14px; height: 14px;"></i> LOCAL_DEMO
                      </span>
                    <?php endif; ?>
                  </div>
                </div>
              </div>

            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Experience & Education Section -->
  <section id="experience">
    <div class="container" style="max-width: 800px;">
      <?php if (!empty($education)): ?>
        <div id="education" style="margin-bottom: 3.5rem;">
          <div style="margin-bottom: 2rem;">
            <h2>Education</h2>
          </div>

          <div style="position: relative; padding-left: 2rem; border-left: 1.5px solid var(--glass-border);">
            <?php foreach ($education as $edu): ?>
              <div style="position: relative; margin-bottom: 1.5rem;">
                <div style="position: absolute; left: calc(-2rem - 5px); top: 8px; width: 8px; height: 8px; border-radius: 50%; background-color: var(--accent-cyan); border: 1px solid var(--accent-cyan);"></div>
                <span class="text-mono" style="font-size: 0.8rem; color: var(--accent-cyan); font-weight: 600;">
                  <?= htmlspecialchars($edu['period']); ?>
                </span>
                <h3 style="font-size: 1.2rem; margin-top: 0.25rem; margin-bottom: 0.25rem; font-weight: 700;">
                  <?= htmlspecialchars($edu['degree']); ?> <span style="color: var(--accent-purple);">@ <?= htmlspecialchars($edu['institution']); ?></span>
                </h3>
                <p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.5rem;">
                  <?= htmlspecialchars($edu['description']); ?>
                </p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <div style="margin-bottom: 2.5rem;">
        <h2>Experiences</h2>
      </div>

      <div style="position: relative; padding-left: 2rem; border-left: 1.5px solid var(--glass-border);">
        <?php foreach ($experience as $idx => $exp): ?>
          <div style="position: relative; margin-bottom: 2.5rem;">
            <!-- Timeline Node Point -->
            <div style="position: absolute; left: calc(-2rem - 5px); top: 8px; width: 8px; height: 8px; border-radius: 50%; background-color: <?= $idx === 0 ? 'var(--accent-cyan)' : 'var(--bg-tertiary)'; ?>; border: 1px solid <?= $idx === 0 ? 'var(--accent-cyan)' : 'var(--glass-border)'; ?>;"></div>

            <span class="text-mono" style="font-size: 0.8rem; color: <?= $idx === 0 ? 'var(--accent-cyan)' : 'var(--text-muted)'; ?>; font-weight: 600;">
              <?= htmlspecialchars($exp['period']); ?>
            </span>

            <h3 style="font-size: 1.2rem; margin-top: 0.25rem; margin-bottom: 0.25rem; font-weight: 700;">
              <?= htmlspecialchars($exp['role']); ?> <span style="color: var(--accent-purple);">@ <?= htmlspecialchars($exp['company']); ?></span>
            </h3>

            <p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.75rem;">
              <?= htmlspecialchars($exp['description']); ?>
            </p>

            <?= renderExperienceImages($exp['images'] ?? []); ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Embedded Shared Q&A Summary Section -->
  <section id="qna" style="background: rgba(35, 131, 226, 0.025);">
    <div class="container" style="max-width: 850px;">
      <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem;">
        <div>
          <h2>Public Q&amp;A Room</h2>
          <p style="font-size: 0.9rem; color: var(--text-secondary);">
            Ringkasan pertanyaan terbaru dari aplikasi bersama kelompok (Route: <code><?= htmlspecialchars(defined('MEMBER_ROUTE') ? MEMBER_ROUTE : 'm0'); ?></code>).
          </p>
        </div>
        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
          <a href="qna-tanya.php" class="neon-button">Ajukan Pertanyaan</a>
          <a href="qna.php" class="neon-button" style="border-color: var(--accent-cyan); color: var(--accent-cyan);">Buka Aplikasi Q&amp;A</a>
        </div>
      </div>

      <?php if (!$qnaSummary['available']): ?>
        <div class="glass" style="padding: 1.5rem; text-align: center; color: var(--text-secondary); font-size: 0.9rem;">
          Pratinjau Q&amp;A belum terhubung ke database lokal. Pastikan PostgreSQL berjalan atau buka <a href="qna.php" style="color: var(--accent-cyan); text-decoration: underline;">halaman aplikasi Q&amp;A</a>.
        </div>
      <?php elseif (empty($qnaSummary['items'])): ?>
        <div class="glass" style="padding: 2rem; text-align: center;">
          <p style="color: var(--text-secondary); margin-bottom: 1rem;">Belum ada pertanyaan publik saat ini. Jadilah yang pertama bertanya!</p>
          <a href="qna-tanya.php" class="neon-button">Tanya Sekarang</a>
        </div>
      <?php else: ?>
        <div style="display: grid; gap: 1rem;">
          <?php foreach ($qnaSummary['items'] as $qItem): ?>
            <article class="glass" style="padding: 1.25rem 1.5rem;">
              <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 0.5rem;">
                <span class="text-mono" style="font-size: 0.78rem; color: var(--text-secondary);">
                  <?= htmlspecialchars($qItem['nama']); ?> &bull; <?= htmlspecialchars($qItem['topik']); ?>
                </span>
                <div style="display: flex; gap: 0.5rem; align-items: center; font-size: 0.75rem;" class="text-mono">
                  <span style="padding: 0.15rem 0.5rem; border-radius: 99px; border: 1px solid var(--glass-border); background: var(--bg-secondary);">
                    ▲ <?= (int)$qItem['upvote']; ?> Upvote
                  </span>
                  <span style="padding: 0.15rem 0.5rem; border-radius: 99px; border: 1px solid var(--glass-border); background: <?= (int)$qItem['jumlah_jawaban'] > 0 ? 'rgba(46, 125, 50, 0.1)' : 'var(--bg-secondary)'; ?>; color: <?= (int)$qItem['jumlah_jawaban'] > 0 ? 'var(--accent-green)' : 'var(--text-secondary)'; ?>;">
                    <?= (int)$qItem['jumlah_jawaban'] > 0 ? ((int)$qItem['jumlah_jawaban'] . ' Jawaban') : 'Menunggu Jawaban'; ?>
                  </span>
                </div>
              </div>
              <p style="font-size: 0.95rem; color: var(--text-primary); margin-bottom: 0.75rem;">
                <?= htmlspecialchars(mb_strimwidth((string)$qItem['isi'], 0, 180, '...')); ?>
              </p>
              <a href="qna-jawab.php?id=<?= (int)$qItem['id']; ?>" style="font-size: 0.8rem; font-weight: 600; color: var(--accent-cyan); text-decoration: none;">
                Lihat &amp; Jawab &rarr;
              </a>
            </article>
          <?php endforeach; ?>
        </div>
        <p style="margin-top: 1rem; font-size: 0.82rem; color: var(--text-muted); text-align: right;" class="text-mono">
          Menampilkan <?= count($qnaSummary['items']); ?> dari <?= $qnaSummary['total']; ?> pertanyaan publik
        </p>
      <?php endif; ?>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" style="background: rgba(34, 139, 70, 0.02);">
    <div class="container" style="max-width: 650px;">
      <div style="margin-bottom: 2.5rem;">
        <h2>Send me a message</h2>
      </div>

      <div class="qna-card-static" style="padding: 2.5rem;">
        <form id="contactForm" style="display: flex; flex-direction: column; gap: 1.25rem;" action="contact.php" method="POST">
          <input type="hidden" name="csrf_token" id="contactCsrfToken" value="<?= htmlspecialchars($csrfToken); ?>" />
          <div style="display: flex; flex-direction: column; gap: 0.4rem;">
            <label for="contactName" style="font-size: 0.85rem; font-weight: 600; color: var(--text-primary);">Name :</label>
            <input
              type="text"
              id="contactName"
              name="name"
              maxlength="100"
              required
              placeholder="Enter your name..."
              class="qna-input"
            />
          </div>

          <div style="display: flex; flex-direction: column; gap: 0.4rem;">
            <label for="contactEmail" style="font-size: 0.85rem; font-weight: 600; color: var(--text-primary);">Email :</label>
            <input
              type="email"
              id="contactEmail"
              name="email"
              maxlength="254"
              required
              placeholder="Enter your email..."
              class="qna-input"
            />
          </div>

          <div style="display: flex; flex-direction: column; gap: 0.4rem;">
            <label for="contactMessage" style="font-size: 0.85rem; font-weight: 600; color: var(--text-primary);">Pesan :</label>
            <textarea
              id="contactMessage"
              name="message"
              rows="4"
              minlength="10"
              maxlength="2000"
              required
              placeholder="Write your message (min. 10 characters)..."
              class="qna-input"
              style="padding: 0.75rem 1rem; resize: none;"
            ></textarea>
          </div>

          <button
            type="submit"
            id="contactSubmitBtn"
            class="neon-button purple"
            style="justify-content: center; width: 100%; padding: 0.85rem; font-size: 0.95rem; margin-top: 0.5rem;"
          >
            <span style="display: flex; align-items: center; gap: 8px;">
              <i data-lucide="send" style="width: 16px; height: 16px;"></i> SEND_MESSAGE_SIGNAL
            </span>
          </button>

          <div id="contactFormAlert" style="display: none; font-size: 0.8rem; text-align: center; margin-top: 0.5rem; font-family: var(--font-mono);"></div>
        </form>
      </div>
    </div>
  </section>
  </main>

  <!-- Footer -->
  <footer style="padding: 3rem 0; border-top: 1px solid var(--glass-border); background: var(--bg-secondary); text-align: center;">
    <div class="container" style="display: flex; flex-direction: column; gap: 1rem; align-items: center;">
      <div style="display: flex; gap: 1.5rem;">
        <a href="<?= htmlspecialchars($personalInfo['socials']['github']); ?>" target="_blank" rel="noreferrer" style="color: var(--text-muted);">
          <i data-lucide="github" style="width: 20px; height: 20px;"></i>
        </a>
        <a href="<?= htmlspecialchars($personalInfo['socials']['linkedin']); ?>" target="_blank" rel="noreferrer" style="color: var(--text-muted);">
          <i data-lucide="linkedin" style="width: 20px; height: 20px;"></i>
        </a>
        <a href="mailto:<?= htmlspecialchars($personalInfo['socials']['email']); ?>" style="color: var(--text-muted);">
          <i data-lucide="mail" style="width: 20px; height: 20px;"></i>
        </a>
      </div>

      <p style="font-size: 0.8rem; color: var(--text-muted);">
        &copy; <?= date('Y'); ?> <?= htmlspecialchars($personalInfo['name']); ?>. All Rights Reserved.
      </p>

      <?php $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'; ?>
      <div class="text-mono" style="font-size: 0.7rem; color: var(--accent-cyan); display: flex; align-items: center; gap: 6px; opacity: 0.6;">
        <span style="width: 6px; height: 6px; background-color: var(--accent-cyan); border-radius: 50%;"></span>
        CONNECTION_STATUS: <?= $isHttps ? 'SECURE_HTTPS' : 'HTTP_LOCAL_DEV'; ?>
      </div>
    </div>
  </footer>

  <!-- Lightbox Modal -->
  <div id="lightboxModal" class="lightbox-modal">
    <div class="lightbox-card" onclick="event.stopPropagation();">
      <img id="lightboxImg" src="" alt="Preview" style="max-width: 100%; max-height: 75vh; display: block; object-fit: contain; border-radius: 8px;" />
      <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.5rem; padding: 0 0.5rem;">
        <span style="font-size: 0.75rem; color: var(--text-secondary);">Image Preview</span>
        <button id="lightboxClose" class="neon-button" style="padding: 0.2rem 0.6rem; font-size: 0.75rem;">Close</button>
      </div>
    </div>
  </div>

  <!-- Floating AI Assistant Companion Button -->
  <button id="aiFab" class="ai-fab" title="Chat with AI Assistant">
    <img src="./images/notion-agent.png" alt="Agent Icon" style="width: 28px; height: 28px; object-fit: contain;" />
    <span class="ai-fab-badge"></span>
  </button>

  <!-- Floating AI Assistant Window -->
  <div id="aiChatWindow" class="ai-chat-window">
    <div style="padding: 0.85rem 1rem; border-bottom: 1px solid var(--glass-border); display: flex; align-items: center; justify-content: space-between; background: rgba(35, 131, 226, 0.05);">
      <div style="display: flex; align-items: center; gap: 0.75rem;">
        <img src="./images/notion-agent.png" alt="Notion Agent" style="width: 24px; height: 24px; object-fit: contain;" />
        <div>
          <h4 style="font-size: 0.95rem; font-weight: 600; color: var(--text-primary); margin: 0;">FAQ Assistant</h4>
          <span style="font-size: 0.75rem; color: var(--accent-green); display: flex; align-items: center; gap: 4px;">
            <span style="width: 6px; height: 6px; border-radius: 50%; background-color: var(--accent-green); display: inline-block;"></span>
            Online
          </span>
        </div>
      </div>
      <button id="aiCloseBtn" style="background: none; border: none; cursor: pointer; color: var(--text-muted); display: flex; align-items: center;">
        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
      </button>
    </div>

    <!-- Messages Container -->
    <div id="aiMessages" style="flex: 1; padding: 1.25rem; overflow-y: auto; display: flex; flex-direction: column; gap: 1rem;">
      <div style="display: flex; justify-content: flex-start;">
        <div style="max-width: 80%; padding: 0.65rem 0.9rem; border-radius: 12px; font-size: 0.85rem; line-height: 1.45; background: var(--bg-secondary); border: 1px solid var(--glass-border); color: var(--text-primary);">
          Hello! I'm Faizul's Assistant, your guide to Faizul's portfolio. Ask me anything about his skills or projects.
        </div>
      </div>
    </div>

    <!-- Preset Action Buttons -->
    <div style="padding: 0.5rem 1rem; display: flex; flex-wrap: wrap; gap: 0.5rem; border-top: 1px solid var(--glass-border); background: rgba(0,0,0,0.015);">
      <button class="preset-btn" data-preset="skills" style="background: #ffffff; border: 1px solid var(--glass-border); border-radius: 9999px; padding: 0.25rem 0.65rem; font-size: 0.75rem; color: var(--text-secondary); cursor: pointer;">What are your main skills?</button>
      <button class="preset-btn" data-preset="projects" style="background: #ffffff; border: 1px solid var(--glass-border); border-radius: 9999px; padding: 0.25rem 0.65rem; font-size: 0.75rem; color: var(--text-secondary); cursor: pointer;">Show me your best projects!</button>
      <button class="preset-btn" data-preset="contact" style="background: #ffffff; border: 1px solid var(--glass-border); border-radius: 9999px; padding: 0.25rem 0.65rem; font-size: 0.75rem; color: var(--text-secondary); cursor: pointer;">How can I contact Faizul?</button>
      <button class="preset-btn" data-preset="remote" style="background: #ffffff; border: 1px solid var(--glass-border); border-radius: 9999px; padding: 0.25rem 0.65rem; font-size: 0.75rem; color: var(--text-secondary); cursor: pointer;">Do you accept remote projects?</button>
    </div>

    <!-- Chat Input Form -->
    <form id="aiChatForm" style="padding: 1rem; display: flex; gap: 0.5rem; border-top: 1px solid var(--glass-border); background: rgba(0,0,0,0.015); margin: 0;">
      <input
        type="text"
        id="aiChatInput"
        placeholder="Write a message..."
        class="qna-input"
        style="flex: 1; padding: 0.5rem 0.75rem; font-size: 0.85rem;"
      />
      <button
        type="submit"
        style="background: rgba(35, 131, 226, 0.1); border: 1px solid var(--accent-cyan); border-radius: 8px; width: 36px; height: 36px; display: flex; justify-content: center; align-items: center; color: var(--accent-cyan); cursor: pointer;"
      >
        <i data-lucide="send" style="width: 16px; height: 16px;"></i>
      </button>
    </form>
  </div>

  <!-- Interactive JavaScript -->
  <script src="./assets/portfolio.js"></script>
</body>
</html>