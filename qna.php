<?php
require_once __DIR__ . '/app/services/qna_service.php';

$ctx = qna_bootstrap();
$csrfToken = $ctx['csrf_token'];

$perHalaman = 5;
$halamanParam = filter_input(INPUT_GET, 'halaman', FILTER_VALIDATE_INT);
$halamanParam = (!$halamanParam || $halamanParam < 1) ? 1 : (int)$halamanParam;
$sortParam = (($_GET['urut'] ?? 'terbaru') === 'upvote') ? 'upvote' : 'terbaru';
$cariParam = trim((string)($_GET['cari'] ?? ''));

qna_handle_upvote($ctx, qna_build_list_url('qna.php', $halamanParam, $sortParam, $cariParam), 'qna_ui_list_flash');

$flash = qna_consume_flash('qna_ui_list_flash');
$list = qna_list_questions($ctx, $_GET, $perHalaman);
$pertanyaan = $list['items'];
$totalData = $list['total_data'];
$totalUpvote = $list['total_upvote'];
$totalHalaman = $list['total_halaman'];
$halaman = $list['halaman'];
$sort = $list['sort'];
$cari = $list['cari'];
$error = $list['error'];
$served = __DIR__ . '/app/partials/served_by.php';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <link rel="icon" type="image/png" href="./images/notion_icon.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Q&amp;A Room | <?= qna_e($ctx['member_nama']); ?></title>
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
          <span style="font-weight: 600;">Q&amp;A Room</span>
        </div>

        <div style="display: flex; gap: 0.75rem; align-items: center;">
          <a href="index.php" class="neon-button">
            <i data-lucide="arrow-left" style="width: 14px; height: 14px;"></i> Portofolio
          </a>
          <a href="qna-tanya.php" class="neon-button" style="border-color: var(--accent-cyan); color: var(--accent-cyan);">
            <i data-lucide="plus" style="width: 14px; height: 14px;"></i> Tanya
          </a>
        </div>
      </div>
    </nav>
  </header>

  <main>
    <section style="padding-top: 5.5rem; border-bottom: none;">
      <div class="container">
        <div style="margin-bottom: 2rem;">
          <p class="text-mono" style="color: var(--accent-cyan); margin-bottom: 0.4rem;">
            SHARED Q&amp;A SPACE &bull; ROUTE: <?= qna_e($ctx['site_id']); ?>
          </p>
          <h1 style="font-size: 2.1rem; font-weight: 800; margin-bottom: 0.6rem;">Public Q&amp;A Board</h1>
          <p style="color: var(--text-secondary); max-width: 680px;">
            Ajukan pertanyaan seputar pengalaman kuliah, proyek, atau teknologi. Pengunjung dapat memberi upvote pada pertanyaan yang paling ingin diketahui jawabannya.
          </p>
        </div>

        <?php if ($flash): ?>
          <div class="qna-alert qna-alert-<?= qna_e($flash['type']); ?>" role="status">
            <?= qna_e($flash['message']); ?>
          </div>
        <?php endif; ?>

        <?php if ($error): ?>
          <div class="qna-alert qna-alert-error" role="alert">
            Daftar pertanyaan belum dapat dimuat. Pastikan PostgreSQL berjalan dan skema `app/sql/schema.sql` sudah diimpor.
          </div>
        <?php endif; ?>

        <div class="qna-stats">
          <div class="glass" style="padding: 1rem 1.25rem;">
            <span class="text-mono" style="font-size: 0.72rem;">TOTAL PERTANYAAN</span>
            <div style="font-size: 1.65rem; font-weight: 800; margin-top: 0.2rem;"><?= number_format($totalData, 0, ',', '.'); ?></div>
          </div>
          <div class="glass" style="padding: 1rem 1.25rem;">
            <span class="text-mono" style="font-size: 0.72rem;">TOTAL DUKUNGAN</span>
            <div style="font-size: 1.65rem; font-weight: 800; margin-top: 0.2rem; color: var(--accent-cyan);"><?= number_format($totalUpvote, 0, ',', '.'); ?></div>
          </div>
          <div class="glass" style="padding: 1rem 1.25rem;">
            <span class="text-mono" style="font-size: 0.72rem;">HALAMAN</span>
            <div style="font-size: 1.65rem; font-weight: 800; margin-top: 0.2rem;"><?= $halaman; ?> <span style="font-size: 0.9rem; font-weight: 500; color: var(--text-muted);">/ <?= $totalHalaman; ?></span></div>
          </div>
        </div>

        <div class="glass" style="padding: 1.25rem; margin-bottom: 2rem;">
          <form action="qna.php" method="get" style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
            <input type="search" name="cari" value="<?= qna_e($cari); ?>" placeholder="Cari kata kunci, nama penanya, atau topik..." class="qna-input" style="flex: 1; min-width: 220px;" />
            <input type="hidden" name="urut" value="<?= qna_e($sort); ?>" />
            <button type="submit" class="neon-button" style="border-color: var(--accent-cyan); color: var(--accent-cyan);">
              <i data-lucide="search" style="width: 14px; height: 14px;"></i> Cari
            </button>
          </form>

          <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem; margin-top: 1rem; padding-top: 0.85rem; border-top: 1px solid var(--glass-border);">
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
              <a href="<?= qna_e(qna_build_list_url('qna.php', 1, 'terbaru', $cari)); ?>" class="qna-pill <?= $sort === 'terbaru' ? 'active' : ''; ?>">Terbaru</a>
              <a href="<?= qna_e(qna_build_list_url('qna.php', 1, 'upvote', $cari)); ?>" class="qna-pill <?= $sort === 'upvote' ? 'active' : ''; ?>">↑ Paling Banyak Didukung</a>
            </div>
            <a href="qna-jawab.php" class="text-mono" style="color: var(--accent-cyan); text-decoration: none; font-size: 0.78rem;">
              Kelola &amp; Jawab Pertanyaan &rarr;
            </a>
          </div>
        </div>

        <?php if (!$error && empty($pertanyaan)): ?>
          <div class="glass" style="padding: 2.5rem; text-align: center;">
            <h3 style="margin-bottom: 0.5rem;"><?= $cari !== '' ? 'Pertanyaan tidak ditemukan.' : 'Belum ada pertanyaan di ruang ini.' ?></h3>
            <p style="color: var(--text-secondary); margin-bottom: 1.25rem;">
              <?= $cari !== '' ? 'Coba kata kunci lain atau hapus filter pencarian.' : 'Jadilah orang pertama yang mengajukan pertanyaan!' ?>
            </p>
            <?php if ($cari !== ''): ?>
              <a href="qna.php" class="neon-button">Reset Pencarian</a>
            <?php else: ?>
              <a href="qna-tanya.php" class="neon-button" style="border-color: var(--accent-cyan); color: var(--accent-cyan);">Ajukan Pertanyaan</a>
            <?php endif; ?>
          </div>
        <?php else: ?>
          <div style="display: grid; gap: 1.25rem;">
            <?php foreach ($pertanyaan as $item): ?>
              <article class="glass" style="padding: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 0.85rem;">
                  <div class="text-mono" style="font-size: 0.78rem; color: var(--text-secondary);">
                    #<?= str_pad((string)$item['id'], 3, '0', STR_PAD_LEFT); ?> &bull;
                    <strong><?= qna_e(trim((string)$item['nama']) !== '' ? $item['nama'] : 'Anonim'); ?></strong> &bull;
                    <?= qna_e(qna_format_tanggal($item['created_at'])); ?>
                  </div>
                  <?php if ($item['jumlah_jawaban'] > 0): ?>
                    <span class="qna-badge qna-badge-answered">✓ Terjawab (<?= (int)$item['jumlah_jawaban']; ?>)</span>
                  <?php else: ?>
                    <span class="qna-badge">Menunggu Jawaban</span>
                  <?php endif; ?>
                </div>

                <h3 style="font-size: 1.15rem; font-weight: 600; line-height: 1.5; margin-bottom: 1rem; white-space: pre-wrap; overflow-wrap: anywhere;"><?= qna_e($item['isi']); ?></h3>

                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; padding-top: 0.85rem; border-top: 1px solid var(--glass-border);">
                  <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <span class="qna-badge"><?= qna_e($item['topik'] ?? 'Umum'); ?></span>
                    <span class="qna-badge">Server: <?= qna_e($item['nama_server'] ?? $item['route_id']); ?></span>
                  </div>

                  <div style="display: flex; gap: 0.65rem; align-items: center; flex-wrap: wrap;">
                    <a href="qna-jawab.php?id=<?= (int)$item['id']; ?>" class="neon-button">
                      Lihat &amp; Jawab
                    </a>
                    <form class="upvote-form" method="post" action="<?= qna_e(qna_build_list_url('qna.php', $halaman, $sort, $cari)); ?>" style="margin: 0;">
                      <input type="hidden" name="aksi" value="upvote" />
                      <input type="hidden" name="id_pertanyaan" value="<?= (int)$item['id']; ?>" />
                      <input type="hidden" name="csrf_token" value="<?= qna_e($csrfToken); ?>" />
                      <button type="submit" class="neon-button upvote-button" <?= $item['already_voted'] ? 'disabled' : ''; ?> style="<?= $item['already_voted'] ? 'opacity: 0.65; cursor: default;' : 'border-color: var(--accent-cyan); color: var(--accent-cyan);'; ?>">
                        ▲ <strong><?= number_format((int)$item['upvote'], 0, ',', '.'); ?></strong>
                        <span class="upvote-action"><?= $item['already_voted'] ? '✓ Didukung' : 'Dukung'; ?></span>
                      </button>
                    </form>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          </div>

          <?php if ($totalHalaman > 1): ?>
            <nav aria-label="Navigasi halaman" style="display: flex; justify-content: center; gap: 0.5rem; flex-wrap: wrap; margin-top: 2rem;">
              <?php if ($halaman > 1): ?>
                <a class="qna-pill" href="<?= qna_e(qna_build_list_url('qna.php', $halaman - 1, $sort, $cari)); ?>">&larr; Sebelumnya</a>
              <?php endif; ?>
              <?php for ($i = max(1, $halaman - 2); $i <= min($totalHalaman, $halaman + 2); $i++): ?>
                <a class="qna-pill <?= $i === $halaman ? 'active' : ''; ?>" href="<?= qna_e(qna_build_list_url('qna.php', $i, $sort, $cari)); ?>"><?= $i; ?></a>
              <?php endfor; ?>
              <?php if ($halaman < $totalHalaman): ?>
                <a class="qna-pill" href="<?= qna_e(qna_build_list_url('qna.php', $halaman + 1, $sort, $cari)); ?>">Berikutnya &rarr;</a>
              <?php endif; ?>
            </nav>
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

    document.querySelectorAll('.upvote-form').forEach((form) => {
      form.addEventListener('submit', async (event) => {
        const button = form.querySelector('.upvote-button');
        if (!button || button.disabled || !window.fetch) return;
        event.preventDefault();
        button.disabled = true;

        try {
          const response = await fetch(form.getAttribute('action') || window.location.href, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
          });
          const data = await response.json();
          if (response.ok && data.success) {
            const countEl = button.querySelector('strong');
            const actionEl = button.querySelector('.upvote-action');
            if (countEl && typeof data.upvote === 'number') {
              countEl.textContent = new Intl.NumberFormat('id-ID').format(data.upvote);
            }
            if (actionEl) actionEl.textContent = '✓ Didukung';
            button.style.opacity = '0.65';
            button.style.cursor = 'default';
          } else {
            button.disabled = false;
            if (data && data.message) alert(data.message);
          }
        } catch (err) {
          button.disabled = false;
          form.submit();
        }
      });
    });
  </script>
</body>
</html>
