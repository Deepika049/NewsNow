
<?= $this->include('layout/header', ['pageTitle' => 'Admin Dashboard']) ?>

<h2>Admin Dashboard</h2>

<p>Welcome to the NewsNow Admin Panel.</p>

<a href="<?= site_url('admin/add') ?>" class="btn btn-primary mb-3">
    Add New Article
</a>

<h3>Manage Articles</h3>

<?php if (!empty($articles)): ?>

<table class="table table-bordered">

    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($articles as $article): ?>
        <tr>
            <td><?= esc($article['id']) ?></td>
            <td><?= esc($article['title']) ?></td>
            <td><?= esc($article['author']) ?></td>
            <td>
                <a href="<?= site_url('admin/edit/'.$article['id']) ?>"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="<?= site_url('admin/delete/'.$article['id']) ?>"
                      method="post" style="display:inline;">

                    <?= csrf_field() ?>

                    <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete this article?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>

</table>

<?php else: ?>

<p>No articles available.</p>

<?php endif; ?>

<?= $this->include('layout/footer') ?>
