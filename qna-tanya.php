<?php
require_once __DIR__ . '/app/services/qna_service.php';

$ctx = qna_bootstrap();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    qna_handle_question_submit($ctx, 'qna-tanya.php?status=sukses', 'qna-tanya.php');
}

$csrfToken = $ctx['csrf_token'];
$formFlash = qna_consume_flash('qna_form_flash');
$submittedOk = (($_GET['status'] ?? '') === 'sukses');
$served = __DIR__ . '/app/partials/served_by.php';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <link rel="icon" type="image/png" href="./images/notion_icon.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ajukan Pertanyaan | <?= qna_e($ctx['member_nama']); ?></title>
  <link rel="stylesheet" href="./assets/qna.css" />
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

  <div class="served-by-container">
    <?php if (is_file($served)) include $served; ?>
  </div>

  <header style="position: sticky; top: 0; z-index: 100;">
    <nav class="glass" style="border-top: none; border-left: none; border-right: none; background: rgba(255, 255, 255, 0.9);">
      <div class="container" style="display: flex; justify-content: space-between; align-items: center; height: 70px;">
        <div style="display: flex; align-items: center; gap: 6px; font-size: 0.9rem; font-weight: 500;">
          <a href="index.php" style="color: var(--text-secondary); text-decoration: none;"><?= qna_e($ctx['member_nama']); ?></a>
          <span style="color: var(--text-muted);">/</span>
          <a href="qna.php" style="color: var(--text-secondary); text-decoration: none;">Q&amp;A Room</a>
          <span style="color: var(--text-muted);">/</span>
          <span style="font-weight: 600;">Tanya</span>
        </div>

        <div style="display: flex; gap: 0.75rem; align-items: center;">
          <a href="qna.php" class="neon-button">
            <i data-lucide="arrow-left" style="width: 14px; height: 14px;"></i> Daftar Pertanyaan
          </a>
        </div>
      </div>
    </nav>
  </header>

  <main>
    <section style="padding-top: 5.5rem; border-bottom: none;">
      <div class="container" style="max-width: 680px;">
        <div style="margin-bottom: 2rem;">
          <p class="text-mono" style="color: var(--accent-cyan); margin-bottom: 0.4rem;">
            AJUKAN PERTANYAAN &bull; ROUTE: <?= qna_e($ctx['site_id']); ?>
          </p>
          <h1 style="font-size: 2rem; font-weight: 800; margin-bottom: 0.5rem;">What’s on your mind?</h1>
          <p style="color: var(--text-secondary);">
            Pertanyaan Anda akan dicatat atas ruang Q&amp;A <strong><?= qna_e($ctx['member_nama']); ?></strong> pada server rute <code><?= qna_e($ctx['site_id']); ?></code>.
          </p>
        </div>

        <?php if ($formFlash): ?>
          <div class="qna-alert qna-alert-<?= qna_e($formFlash['type']); ?>" role="alert">
            <?= qna_e($formFlash['message']); ?>
          </div>
        <?php endif; ?>

        <?php if ($submittedOk): ?>
          <div class="qna-alert qna-alert-success" role="status">
            ✓ Pertanyaanmu berhasil dikirim dan tersimpan di database!
            <a href="qna.php" style="color: inherit; font-weight: 700; text-decoration: underline; margin-left: 0.5rem;">Lihat di Daftar Pertanyaan &rarr;</a>
          </div>
        <?php endif; ?>

        <div class="qna-card-static" style="padding: 2rem;">
          <form action="qna-tanya.php" method="POST" id="askQuestionForm" style="display: flex; flex-direction: column; gap: 1.25rem;">
            <input type="hidden" name="csrf_token" value="<?= qna_e($csrfToken); ?>" />

            <div style="display: flex; flex-direction: column; gap: 0.4rem;">
              <label for="senderName" style="font-size: 0.85rem; font-weight: 600;">Nama / Identitas Pengirim *</label>
              <input id="senderName" name="nama" type="text" maxlength="100" required placeholder="Contoh: Budi Santoso atau Anonim" class="qna-input" />
            </div>

            <div style="display: flex; flex-direction: column; gap: 0.4rem;">
              <label for="senderEmail" style="font-size: 0.85rem; font-weight: 600;">Email <span style="color: var(--text-muted); font-weight: 400;">(Opsional, privat)</span></label>
              <input id="senderEmail" name="email" type="email" maxlength="254" placeholder="nama@domain.com" class="qna-input" />
            </div>

            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
              <label style="font-size: 0.85rem; font-weight: 600;">Topik Pertanyaan *</label>
              <input id="selectedTopic" name="topik" type="hidden" value="Portofolio & Desain" />
              <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                <button type="button" class="qna-pill active topic-pill" data-topic="Portofolio & Desain">Portofolio &amp; Desain</button>
                <button type="button" class="qna-pill topic-pill" data-topic="Karir & Magang">Karir &amp; Magang</button>
                <button type="button" class="qna-pill topic-pill" data-topic="Kuliah & Skripsi">Kuliah &amp; Skripsi</button>
              </div>
            </div>

            <div class="qna-composer">
              <div class="qna-composer-header">
                <label for="questionBody" style="font-size: 0.85rem; font-weight: 600;">Pertanyaan Lengkap <span style="color: #ba1a1a;">*</span></label>
                <span id="charCounter" class="text-mono" style="font-size: 0.75rem;">0/500</span>
              </div>
              <textarea id="questionBody" name="isi_pertanyaan" rows="5" minlength="10" maxlength="500" required placeholder="Tulis pertanyaanmu minimal 10 karakter..." class="qna-composer-textarea" style="min-height: 135px;"></textarea>
              <div class="qna-composer-footer">
                <span id="minValidationHint" class="text-mono" style="font-size: 0.75rem;">Minimal 10 karakter</span>
                <span class="text-mono" style="font-size: 0.72rem;">Tampil di papan publik <?= qna_e($ctx['site_id']); ?></span>
              </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; padding-top: 0.5rem;">
              <a href="qna.php" class="neon-button">Batal</a>
              <button type="submit" class="qna-btn-primary">
                <i data-lucide="send" style="width: 14px; height: 14px;"></i> Kirim Pertanyaan
              </button>
            </div>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer style="padding: 2.5rem 0; border-top: 1px solid var(--glass-border); background: var(--bg-secondary); text-align: center;">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
      <span class="text-mono" style="font-size: 0.78rem;">Q&amp;A Room &bull; Backend bersama di <code>app/</code></span>
      <a href="index.php" class="text-mono" style="color: var(--accent-cyan); text-decoration: none; font-size: 0.78rem;">&larr; Kembali ke Portofolio</a>
    </div>
  </footer>

  <script>
    if (window.lucide) window.lucide.createIcons();

    const topicInput = document.getElementById('selectedTopic');
    const topicPills = document.querySelectorAll('.topic-pill');
    topicPills.forEach((pill) => {
      pill.addEventListener('click', () => {
        topicInput.value = pill.getAttribute('data-topic') || 'Portofolio & Desain';
        topicPills.forEach((p) => p.classList.remove('active'));
        pill.classList.add('active');
      });
    });

    const bodyInput = document.getElementById('questionBody');
    const counter = document.getElementById('charCounter');
    const hint = document.getElementById('minValidationHint');
    if (bodyInput && counter && hint) {
      bodyInput.addEventListener('input', () => {
        const len = bodyInput.value.length;
        counter.textContent = `${len}/500`;
        if (len >= 10) {
          hint.textContent = 'Minimal karakter terpenuhi ✓';
          hint.style.color = 'var(--accent-green)';
        } else {
          hint.textContent = `Minimal 10 karakter (${10 - len} lagi)`;
          hint.style.color = 'var(--text-muted)';
        }
      });
    }
  </script>
</body>
</html>
