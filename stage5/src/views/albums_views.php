<div class="page-header">
    <h1>Albums Catalog</h1>
    <a href="add_album.php" class="btn btn-create">+ ADD NEW ALBUM</a>
</div>

<?php if (empty($albums)): ?>
    <p>No albums found in the catalog.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Artist</th>
                <th>Year</th>
                <th>Type</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($albums as $album): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($album['title']) ?></strong></td>
                    <td><?= htmlspecialchars($album['artist_name']) ?></td>
                    <td><?= htmlspecialchars($album['release_year']) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($album['type']) ?></span></td>
                    <td>
                        <a href="edit_album.php?mbid=<?= htmlspecialchars($album['mbid']) ?>" class="btn btn-edit">Edit</a>
                        <form action="actions/delete_album.php" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this album?');">
                            <input type="hidden" name="mbid" value="<?= htmlspecialchars($album['mbid']) ?>">
                            <button type="submit" class="btn btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>