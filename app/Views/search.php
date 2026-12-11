<?= $this->include('layout/header', ['pageTitle' => 'NewsNow - Search']) ?>
<h2 class="section-title">Search News</h2>
<form method="get" action="<?= site_url('search') ?>" class="row mb-4">
    <div class="col-md-9"><input class="form-control" name="q" value="<?= esc($keyword) ?>" placeholder="Enter a title, author or keyword"></div>
    <div class="col-md-3 mt-2 mt-md-0"><button class="btn btn-primary w-100">Search</button></div>
</form>
<?php if ($keyword !== ''): ?>
    <h5>Search results for: <?= esc($keyword) ?></h5>
    <?php if (!empty($articles)): ?>
        <?php foreach ($articles as $article): ?>
            <div class="card mb-3"><div class="card-body">
                <h5><?= esc($article['title']) ?></h5>
                <p><?= esc(substr($article['content'], 0, 180)) ?>...</p>
                <a href="<?= site_url('article/' . $article['id']) ?>">Read full article</a>
            </div></div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No matching articles found.</p>
    <?php endif; ?>
<?php endif; ?>
<?= $this->include('layout/footer') ?>
