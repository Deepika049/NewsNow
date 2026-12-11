<?= $this->include('layout/header', ['pageTitle' => $article['title']]) ?>
<article class="article-page mx-auto">
    <a href="<?= site_url('/') ?>" class="text-decoration-none">← Back to Home</a>
    <p class="text-primary mt-3 mb-1"><?= esc($article['category_name'] ?? 'General') ?></p>
    <h1 class="mt-1"><?= esc($article['title']) ?></h1>
    <p class="text-muted">Written by <?= esc($article['author']) ?> | <?= esc($article['created_at']) ?></p>
    <?php if (!empty($article['image'])): ?>
        <img src="<?= base_url('uploads/' . $article['image']) ?>" class="img-fluid article-image mb-4" alt="Article image">
    <?php endif; ?>
    <div class="article-content"><?= nl2br(esc($article['content'])) ?></div>
</article>
<?= $this->include('layout/footer') ?>
