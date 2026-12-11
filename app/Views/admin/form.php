<?= $this->include('layout/header', ['pageTitle' => empty($article) ? 'Add Article' : 'Edit Article']) ?>
<div class="form-box wide-form">
    <h2 class="mb-4"><?= empty($article) ? 'Add New Article' : 'Edit Article' ?></h2>
    <form method="post" enctype="multipart/form-data" action="<?= empty($article) ? site_url('admin/save') : site_url('admin/update/' . $article['id']) ?>">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label">Title</label><input type="text" name="title" class="form-control" value="<?= esc(old('title', $article['title'] ?? '')) ?>" required></div>
        <div class="mb-3"><label class="form-label">Category</label>
            <select name="category_id" class="form-select">
                <option value="">Select Category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>" <?= (string) old('category_id', $article['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>><?= esc($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3"><label class="form-label">Author</label><input type="text" name="author" class="form-control" value="<?= esc(old('author', $article['author'] ?? session()->get('fullname'))) ?>" required></div>
        <div class="mb-3"><label class="form-label">Article Image (JPG, PNG or WEBP, max 2 MB)</label><input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp"></div>
        <?php if (!empty($article['image'])): ?><p>Current image: <?= esc($article['image']) ?></p><?php endif; ?>
        <div class="mb-3"><label class="form-label">Content</label><textarea name="content" class="form-control" rows="8" required><?= esc(old('content', $article['content'] ?? '')) ?></textarea></div>
        <button class="btn btn-primary">Save Article</button>
        <a href="<?= site_url('admin') ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?= $this->include('layout/footer') ?>
