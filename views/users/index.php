<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2>Users</h2>
        <a class="btn btn-primary" href="/users/create">Add User</a>
    </div>
    <table class="table table-striped table-hover">
        <thead>
            <th>ID</th>
            <th>Email</th>
            <th>Actions</th>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user->id ?></td>
                    <td><?= htmlspecialchars($user->email) ?></td>
                    <td>
                        <div class="btn-group" role="group">
                            <a class="btn btn-info" href="/users/view?id=<?= $user->id ?>">View</a>
                            <a class="btn btn-warning" href="/users/edit?id=<?= $user->id ?>">Edit</a>
                            <a class="btn btn-danger" href="/users/delete?id=<?= $user->id ?>"
                               onclick="return confirm('Delete this user?')">Delete</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
