<?php
require_once __DIR__ . '/app/services/qna_service.php';

$ctx = qna_bootstrap();
$csrfToken = $ctx['csrf_token'];
$dbError = $ctx['db_error'];

$flash = qna_consume_flash('qna_jawab_flash');
$postAlert = qna_handle_detail_post($ctx, 'qna-jawab.php');
$alert = $postAlert ? $postAlert['message'] : ($flash['message'] ?? null);
$alertType = $postAlert ? $postAlert['type'] : ($flash['type'] ?? 'info');
$isOwner = $ctx['is_owner'];

$pertanyaanId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$detail = qna_get_question_detail($ctx, $pertanyaanId);
if (!empty($detail['error']) && !$dbError) {
    $dbError = 'Data pertanyaan belum dapat dimuat. Pastikan PostgreSQL berjalan dan skema app/sql/schema.sql sudah diimpor.';
}
$pertanyaan = $detail['pertanyaan'];
$daftarJawaban = $detail['daftar_jawaban'];
$semuaPertanyaan = $detail['semua_pertanyaan'];
$served = __DIR__ . '/app/partials/served_by.php';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <link rel="icon" type="image/png" href="./images/notion_icon.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $pertanyaan ? 'Jawab #' . (int)$pertanyaan['id'] : 'Kelola & Jawab Pertanyaan'; ?> | <?= qna_e($ctx['member_nama']); ?></title>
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
          <span style="font-weight: 600;">Jawaban</span>
        </div>

        <div style="display: flex; gap: 0.75rem; align-items: center;">
          <a href="qna.php" class="neon-button">
            <i data-lucide="arrow-left" style="width: 14px; height: 14px;"></i> Daftar Publik
          </a>
          <a href="qna-tanya.php" class="neon-button" style="border-color: var(--accent-cyan); color: var(--accent-cyan);">
            <i data-lucide="plus" style="width: 14px; height: 14px;"></i> Tanya Baru
          </a>
        </div>
      </div>
    </nav>
  </header>

  <main>
    <section style="padding-top: 5.5rem; border-bottom: none;">
      <div class="container" style="max-width: 850px;">

        <?php if ($alert): ?>
          <div class="qna-alert qna-alert-<?= qna_e($alertType); ?>" role="status">
            <?= qna_e($alert); ?>
          </div>
        <?php endif; ?>

        <?php if ($dbError): ?>
          <div class="qna-alert qna-alert-error" role="alert">
            <?= qna_e($dbError); ?>
          </div>
        <?php endif; ?>

        <?php if ($pertanyaan): ?>
          <article class="glass" style="padding: 1.75rem; margin-bottom: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; padding-bottom: 1rem; border-bottom: 1px solid var(--glass-border); margin-bottom: 1.25rem;">
              <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;">
                <span class="qna-badge">Penanya: <?= qna_e($pertanyaan['nama']); ?></span>
                <span class="qna-badge">Topik: <?= qna_e($pertanyaan['topik'] ?? 'Umum'); ?></span>
                <span class="qna-badge">Node: <?= qna_e($pertanyaan['route_id']); ?></span>
                <span class="qna-badge">▲ <?= (int)$pertanyaan['upvote']; ?> Upvote</span>
              </div>

              <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;">
                <?php if ($pertanyaan['disembunyikan']): ?>
                  <span class="qna-badge qna-badge-hidden">🔒 Disembunyikan</span>
                <?php else: ?>
                  <span class="qna-badge qna-badge-answered">● Publik</span>
                <?php endif; ?>

                <?php if ($isOwner): ?>
                  <form method="POST" action="qna-jawab.php" onsubmit="return confirm('Ubah status visibilitas pertanyaan ini?');" style="margin: 0;">
                    <input type="hidden" name="csrf_token" value="<?= qna_e($csrfToken); ?>" />
                    <input type="hidden" name="action" value="moderasi" />
                    <input type="hidden" name="pertanyaan_id" value="<?= (int)$pertanyaan['id']; ?>" />
                    <button type="submit" class="neon-button">
                      <?= $pertanyaan['disembunyikan'] ? 'Pulihkan ke Publik' : 'Sembunyikan'; ?>
                    </button>
                  </form>
                  <form method="POST" action="qna-jawab.php" style="margin: 0;">
                    <input type="hidden" name="csrf_token" value="<?= qna_e($csrfToken); ?>" />
                    <input type="hidden" name="action" value="owner_logout" />
                    <input type="hidden" name="pertanyaan_id" value="<?= (int)$pertanyaan['id']; ?>" />
                    <button type="submit" class="neon-button">Kunci</button>
                  </form>
                <?php else: ?>
                  <form method="POST" action="qna-jawab.php" style="display: flex; gap: 0.4rem; align-items: center; margin: 0;">
                    <input type="hidden" name="csrf_token" value="<?= qna_e($csrfToken); ?>" />
                    <input type="hidden" name="action" value="owner_login" />
                    <input type="hidden" name="pertanyaan_id" value="<?= (int)$pertanyaan['id']; ?>" />
                    <input type="password" name="mod_key" placeholder="Kunci Pemilik" required class="qna-input" style="width: 140px; padding: 0.35rem 0.6rem; font-size: 0.8rem;" />
                    <button type="submit" class="neon-button">Buka Moderasi</button>
                  </form>
                <?php endif; ?>
              </div>
            </div>

            <h1 style="font-size: 1.45rem; font-weight: 700; line-height: 1.5; white-space: pre-wrap; overflow-wrap: anywhere;"><?= qna_e($pertanyaan['isi']); ?></h1>
            <p class="text-mono" style="margin-top: 0.75rem; font-size: 0.78rem;">
              Dikirim pada <?= qna_e(qna_format_tanggal($pertanyaan['created_at'])); ?>
            </p>
          </article>

          <div id="jawaban-terbaru" style="margin-bottom: 2.5rem;">
            <h2 style="font-size: 1.35rem;">Tanggapan &amp; Diskusi (<?= count($daftarJawaban); ?>)</h2>

            <?php if (empty($daftarJawaban)): ?>
              <div class="glass" style="padding: 1.75rem; text-align: center; color: var(--text-secondary);">
                Belum ada jawaban untuk pertanyaan ini. Tulis tanggapan pertama melalui form di bawah.
              </div>
            <?php else: ?>
              <div style="display: grid; gap: 1rem;">
                <?php foreach ($daftarJawaban as $idx => $j): ?>
                  <article class="glass" style="padding: 1.25rem 1.5rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.65rem;">
                      <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <strong><?= qna_e($j['nama_penjawab'] ?: 'Anggota ' . $j['route_id']); ?></strong>
                        <span class="qna-badge">Node <?= qna_e($j['route_id']); ?></span>
                      </div>
                      <span class="text-mono" style="font-size: 0.75rem;">
                        #<?= $idx + 1; ?> &bull; <?= qna_e(qna_format_tanggal($j['created_at'])); ?>
                      </span>
                    </div>
                    <p style="white-space: pre-wrap; line-height: 1.65; color: var(--text-primary);"><?= qna_e($j['isi']); ?></p>
                  </article>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>

          <div class="qna-card-static" style="padding: 1.75rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1.25rem;">
              <div>
                <h3 style="font-size: 1.15rem; margin-bottom: 0.3rem;">Tulis Jawaban</h3>
                <p style="font-size: 0.85rem; color: var(--text-secondary);">
                  Tanggapan akan dipublikasikan pada diskusi pertanyaan #<?= (int)$pertanyaan['id']; ?>.
                </p>
              </div>
              <span class="qna-badge" style="background: rgba(35, 131, 226, 0.08); border-color: rgba(35, 131, 226, 0.25); color: var(--accent-cyan);">
                ✦ <?= qna_e($ctx['site_id']); ?> &bull; <?= qna_e($ctx['member_nama']); ?>
              </span>
            </div>

            <form id="formJawab" method="POST" action="qna-jawab.php" style="display: flex; flex-direction: column; gap: 1.1rem;">
              <input type="hidden" name="csrf_token" value="<?= qna_e($csrfToken); ?>" />
              <input type="hidden" name="action" value="jawab" />
              <input type="hidden" name="pertanyaan_id" value="<?= (int)$pertanyaan['id']; ?>" />

              <div class="qna-composer">
                <div class="qna-composer-header">
                  <label for="inputIsi" style="font-size: 0.82rem; font-weight: 600; color: var(--text-primary); display: flex; align-items: center; gap: 6px;">
                    <i data-lucide="message-square-plus" style="width: 15px; height: 15px; color: var(--accent-cyan);"></i>
                    Isi Jawaban <span style="color: #ba1a1a;">*</span>
                  </label>
                  <span id="charCounter" class="text-mono" style="font-size: 0.74rem;">0 / 5000</span>
                </div>

                <textarea id="inputIsi" name="isi" rows="6" minlength="3" maxlength="5000" required placeholder="Tuliskan jawaban, langkah penyelesaian, atau penjelasan lengkap untuk penanya..." class="qna-composer-textarea"></textarea>

                <div class="qna-composer-footer">
                  <span id="answerHint" class="text-mono" style="font-size: 0.74rem;">Minimal 3 karakter untuk mengirim</span>
                  <span class="text-mono" style="font-size: 0.72rem;">Disimpan ke node PostgreSQL bersama</span>
                </div>
              </div>

              <div style="display: flex; justify-content: flex-end; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
                <a href="qna-jawab.php" class="neon-button">Pilih Pertanyaan Lain</a>
                <button type="submit" class="qna-btn-primary">
                  <i data-lucide="send" style="width: 14px; height: 14px;"></i> Kirim Jawaban
                </button>
              </div>
            </form>
          </div>
        <?php else: ?>
          <div style="margin-bottom: 2rem;">
            <p class="text-mono" style="color: var(--accent-cyan); margin-bottom: 0.4rem;">
              KELOLA &amp; JAWAB &bull; ROUTE: <?= qna_e($ctx['site_id']); ?>
            </p>
            <h1 style="font-size: 2rem; font-weight: 800; margin-bottom: 0.5rem;">Pilih Pertanyaan untuk Dijawab</h1>
            <p style="color: var(--text-secondary);">
              Termasuk pertanyaan yang sedang disembunyikan agar pemilik laman dapat meninjau atau memulihkannya.
            </p>
          </div>

          <?php if (empty($semuaPertanyaan)): ?>
            <div class="glass" style="padding: 2.5rem; text-align: center;">
              <p style="color: var(--text-secondary); margin-bottom: 1rem;">Belum ada pertanyaan yang tersimpan di ruang Q&amp;A ini.</p>
              <a href="qna-tanya.php" class="neon-button" style="border-color: var(--accent-cyan); color: var(--accent-cyan);">Ajukan Pertanyaan Pertama</a>
            </div>
          <?php else: ?>
            <div style="display: grid; gap: 1rem;">
              <?php foreach ($semuaPertanyaan as $p): ?>
                <article class="glass" style="padding: 1.25rem 1.5rem;">
                  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.65rem;">
                    <span class="text-mono" style="font-size: 0.78rem; color: var(--text-secondary);">
                      Dari: <strong><?= qna_e($p['nama']); ?></strong> &bull; Node <?= qna_e($p['route_id']); ?> &bull; <?= qna_e(qna_format_tanggal($p['created_at'])); ?>
                    </span>
                    <?php if ($p['disembunyikan']): ?>
                      <span class="qna-badge qna-badge-hidden">🔒 Disembunyikan</span>
                    <?php else: ?>
                      <span class="qna-badge qna-badge-answered">● Publik</span>
                    <?php endif; ?>
                  </div>

                  <p style="font-size: 1rem; font-weight: 600; margin-bottom: 0.85rem;">
                    <?= qna_e(mb_strimwidth((string)$p['isi'], 0, 180, '...')); ?>
                  </p>

                  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--glass-border);">
                    <div style="display: flex; gap: 0.5rem;">
                      <span class="qna-badge"><?= (int)$p['jumlah_jawaban']; ?> Jawaban</span>
                      <span class="qna-badge">▲ <?= (int)$p['upvote']; ?> Upvote</span>
                    </div>
                    <a href="qna-jawab.php?id=<?= (int)$p['id']; ?>" class="neon-button" style="border-color: var(--accent-cyan); color: var(--accent-cyan);">
                      Buka &amp; Jawab &rarr;
                    </a>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        <?php endif; ?>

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

    const inputIsi = document.getElementById('inputIsi');
    const counter = document.getElementById('charCounter');
    const answerHint = document.getElementById('answerHint');
    if (inputIsi && counter) {
      inputIsi.addEventListener('input', () => {
        const len = inputIsi.value.trim().length;
        counter.textContent = `${inputIsi.value.length} / 5000`;
        if (answerHint) {
          if (len >= 3) {
            answerHint.textContent = 'Siap dikirim ✓';
            answerHint.style.color = 'var(--accent-green)';
          } else {
            answerHint.textContent = `Minimal 3 karakter (${3 - len} lagi)`;
            answerHint.style.color = 'var(--text-muted)';
          }
        }
      });
    }
  </script>
</body>
</html>
