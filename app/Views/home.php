<?= $this->include('layout/header', ['pageTitle' => 'NewsNow - Home']) ?>
<section class="p-4 p-md-5 mb-4 rounded hero-section">
    <h1 class="display-5 fw-bold">Stay informed with NewsNow</h1>
    <p class="lead">Your daily source for technology, science and the latest updates.</p>
    <a href="<?= site_url('category') ?>" class="btn btn-primary">Explore Categories</a>
</section>
<h2 class="section-title mb-3">Latest News</h2>
<div class="row">
<?php if (!empty($articles)): ?>
    <?php foreach ($articles as $article): ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card news-card h-100">
                <?php if (!empty($article['image'])): ?>
                    <img src="<?= base_url('uploads/' . $article['image']) ?>" class="card-img-top news-image" alt="News image">
                <?php else: ?>
                    <div class="image-placeholder">NewsNow</div>
                <?php endif; ?>
                <div class="card-body">
                    <span class="badge bg-primary"><?= esc($article['category_name'] ?? 'General') ?></span>
                    <h5 class="card-title mt-2"><?= esc($article['title']) ?></h5>
                    <p class="small text-muted">By <?= esc($article['author']) ?></p>
                    <p><?= esc(substr($article['content'], 0, 130)) ?>...</p>
                    <a href="<?= site_url('article/' . $article['id']) ?>" class="btn btn-sm btn-dark">Read More</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No news articles are available.</p>
<?php endif; ?>
</div>
<?= $this->include('layout/footer') ?>
