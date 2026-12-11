
<?= $this->include('layout/header', ['pageTitle' => 'Categories']) ?>

<h2 class="mb-4">News Categories</h2>

<div class="mb-4">
    <?php if (!empty($categories)): ?>
        <?php foreach ($categories as $category): ?>
            <a href="<?= site_url('category/' . $category['id']) ?>"
               class="btn btn-outline-primary me-2 mb-2">
                <?= esc($category['name']) ?>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<h3 class="mb-3">Latest News</h3>

<div class="row">
    <?php if (!empty($articles)): ?>
        <?php foreach ($articles as $article): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">

                    <?php if (!empty($article['image'])): ?>
                        <img src="<?= base_url('uploads/' . $article['image']) ?>"
                             class="card-img-top"
                             alt="News image">
                    <?php endif; ?>

                    <div class="card-body">
                        <h5><?= esc($article['title']) ?></h5>

                        <p>Category: <?= esc($article['category_name'] ?? 'General') ?></p>

                        <p>Author: <?= esc($article['author']) ?></p>

                        <a href="<?= site_url('article/' . $article['id']) ?>"
                           class="btn btn-primary">Read More</a>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No news articles found.</p>
    <?php endif; ?>
</div>

<?= $this->include('layout/footer') ?>
