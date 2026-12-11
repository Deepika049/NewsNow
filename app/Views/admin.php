
<!DOCTYPE html>
<html>
<head>
    <title>NewsNow - Admin</title>
</head>
<body>

<h1>NewsNow Admin</h1>

<p>
    <a href="<?= site_url('/') ?>">Home</a> |
    <a href="<?= site_url('logout') ?>">Logout</a>
</p>

<hr>

<h2>Manage Articles</h2>

<p><a href="<?= site_url('admin/add') ?>">Add New Article</a></p>

<?php if ($articles): ?>

    <table border="1" cellpadding="8">

        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Category</th>
            <th>Action</th>
        </tr>

        <?php foreach ($articles as $article): ?>

            <tr>
                <td><?= esc($article['id']) ?></td>
                <td><?= esc($article['title']) ?></td>
                <td><?= esc($article['category_name'] ?? 'General') ?></td>

                <td>
                    <a href="<?= site_url('admin/edit/' . $article['id']) ?>">
                        Edit
                    </a>

                    |

                    <form method="POST"
                          action="<?= site_url('admin/delete/' . $article['id']) ?>"
                          style="display:inline">

                        <?= csrf_field() ?>

                        <button type="submit"
                                onclick="return confirm('Delete this article?')">
                            Delete
                        </button>

                    </form>
                </td>
            </tr>

        <?php endforeach; ?>

    </table>

<?php else: ?>

    <p>No articles available.</p>

<?php endif; ?>

</body>
</html>
