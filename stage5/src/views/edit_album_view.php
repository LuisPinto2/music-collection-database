<div class="page-header">
    <h1>Edit Album</h1>
    <a href="albums.php" class="btn btn-edit">← Back</a>
</div>

<div class="form-card">
    <form action="actions/update_album.php" method="POST">
        <input type="hidden" name="mbid" value="<?= htmlspecialchars($album['mbid']) ?>">

        <div class="form-group">
            <label for="title">Album Title</label>
            <input type="text" id="title" name="title" required value="<?= htmlspecialchars($album['title']) ?>">
        </div>

        <div class="form-group">
            <label for="isni">Artist</label>
            <select id="isni" name="isni" required>
                <option value="">-- Select an Artist --</option>
                <?php foreach ($artists as $artist): ?>
                    <option value="<?= htmlspecialchars($artist['isni']) ?>" <?= $artist['isni'] === $album['isni'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($artist['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="release_year">Release Year</label>
            <input type="number" id="release_year" name="release_year" min="1900" max="<?= date('Y') + 1 ?>" required value="<?= htmlspecialchars((string)$album['release_year']) ?>">
        </div>

        <div class="form-group">
            <label for="type">Album Type</label>
            <select id="type" name="type" required>
                <?php
                $types = ['Studio', 'Live', 'Compilation', 'EP', 'Single'];
                foreach ($types as $t):
                ?>
                    <option value="<?= $t ?>" <?= $album['type'] === $t ? 'selected' : '' ?>>
                        <?= $t ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Album</button>
    </form>
</div>