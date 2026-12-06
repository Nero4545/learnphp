<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container">
    <table class="table table-striped table-hover">
        <tbody>
            <tr>
                <th>ID</th>
                <td><?= $user->id ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($user->email) ?></td>
            </tr>
        </tbody>
    </table>
    <a class="btn btn-warning" href="/users/edit?id=<?= $user->id ?>">Edit</a>
    <a class="btn btn-secondary" href="/users">Back</a>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
