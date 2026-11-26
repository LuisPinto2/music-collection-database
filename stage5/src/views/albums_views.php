<div class="page-header">
    <h1>Albums Catalog</h1>
    <a href="/add_album.php" class="btn btn-create">+ ADD NEW ALBUM</a>
</div>

<form action="/albums.php" method="GET" class="filter-bar" id="filter-form">
    <input type="text" name="search" placeholder="Album title..." value="<?= htmlspecialchars($search) ?>" autocomplete="off">

    <input type="text" name="artist" placeholder="Artist name..." value="<?= htmlspecialchars($artist) ?>" autocomplete="off">

    <select name="type">
        <option value="">All Types</option>
        <?php foreach ($allowedTypes as $t): ?>
            <option value="<?= $t ?>" <?= $type === $t ? 'selected' : '' ?>>
                <?= $t ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="number" name="year" placeholder="Year" min="1900" max="<?= date('Y') + 1 ?>" value="<?= $year ? htmlspecialchars((string)$year) : '' ?>">

    <button type="button" id="clear-filters" class="btn btn-delete" style="<?= ($search !== '' || $artist !== '' || $type !== '' || $year) ? '' : 'display: none;' ?>">
        Clear
    </button>
</form>

<div id="albums-container">
    <table id="albums-table" style="<?= empty($albums) ? 'display: none;' : '' ?>">
        <thead>
            <tr>
                <th>Title</th>
                <th>Artist</th>
                <th>Year</th>
                <th>Type</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="albums-tbody">
            <?php foreach ($albums as $album): ?>
                <tr>
                    <td><?= htmlspecialchars($album['title']) ?></td>
                    <td><?= htmlspecialchars($album['artist_name']) ?></td>
                    <td><?= htmlspecialchars((string)$album['release_year']) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($album['type']) ?></span></td>
                    <td>
                        <a href="/edit_album.php?mbid=<?= urlencode($album['mbid']) ?>" class="btn btn-edit">Edit</a>
                        <form action="/actions/delete_album.php" method="POST" style="display: inline;" onsubmit="return confirm('Delete this album?');">
                            <input type="hidden" name="mbid" value="<?= htmlspecialchars($album['mbid']) ?>">
                            <button type="submit" class="btn btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div id="empty-state" style="<?= empty($albums) ? '' : 'display: none;' ?> background-color: var(--bg-surface); border: 1px solid var(--border-color); border-radius: 10px; padding: 32px; text-align: center; color: var(--text-secondary);">
        No albums found matching your filters.
    </div>
</div>