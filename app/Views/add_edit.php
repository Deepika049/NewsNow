
<!DOCTYPE html>
<html>
<head>
    <title>NewsNow - Add or Edit Article</title>
</head>
<body>

<h1>NewsNow</h1>

<p><a href="<?= site_url('admin') ?>">Back to Admin</a></p>

<hr>

<h2><?= $article ? 'Edit Article' : 'Add Article' ?></h2>

<?php if ($message !== ''): ?>
    <p><?= esc($message) ?></p>
<?php endif; ?>

<form method="POST"
      enctype="multipart/form-data"
      action="<?= $article
          ? site_url('admin/edit/' . $article['id'])
          : site_url('admin/add') ?>">

    <?= csrf_field() ?>

    <p>
        <label>Article Title:</label><br>
        <input type="text" name="title"
               value="<?= esc($article['title'] ?? '') ?>" required>
    </p>

    <p>
        <label>Category:</label><br>

        <select name="category_id" required>

            <option value="">Select Category</option>

            <?php foreach ($categories as $category): ?>

                <option value="<?= $category['id'] ?>"
                    <?= ($article['category_id'] ?? '') == $category['id']
                        ? 'selected' : '' ?>>

                    <?= esc($category['name']) ?>

                </option>

            <?php endforeach; ?>

        </select>
    </p>

    <p>
        <label>Author:</label><br>
        <input type="text" name="author"
               value="<?= esc($article['author'] ?? session()->get('fullname')) ?>"
               required>
    </p>

    <p>
        <label>Article Image:</label><br>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
    </p>

    <?php if (!empty($article['image'])): ?>
        <p>Current image:</p>
        <img src="<?= base_url($article['image']) ?>"
             width="150" alt="Current article image">
    <?php endif; ?>

    <p>
        <label>Article Content:</label><br>

        <textarea name="content" rows="10" cols="60"
                  required><?= esc($article['content'] ?? '') ?></textarea>
    </p>

    <button type="submit">Save Article</button>

</form>

</body>
</html>
