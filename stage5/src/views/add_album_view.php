<h1>Add New Album</h1>

<div class="form-card">
    <form action="/actions/create_album.php" method="POST">
        <div class="form-group">
            <label for="title">Album Title</label>
            <input type="text" id="title" name="title" required placeholder="e.g. Dark Side of the Moon">
        </div>

        <div class="form-group">
            <label for="isni">Artist</label>
            <select id="isni" name="isni" required>
                <option value="">-- Select an Artist --</option>
                <?php foreach ($artists as $artist): ?>
                    <option value="<?= htmlspecialchars((string)$artist['isni']) ?>">
                        <?= htmlspecialchars($artist['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="release_year">Release Year</label>
            <input type="number" id="release_year" name="release_year" min="1900" max="<?= date('Y') + 1 ?>" required placeholder="e.g. 1973">
        </div>

        <div class="form-group">
            <label for="type">Album Type</label>
            <select id="type" name="type" required>
                <option value="Studio">Studio</option>
                <option value="Live">Live</option>
                <option value="Compilation">Compilation</option>
                <option value="EP">EP</option>
                <option value="Single">Single</option>
            </select>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Save Album</button>
            <a href="/albums.php" class="btn btn-delete" style="padding: 10px 20px; font-size: 0.95rem;">Cancel</a>
        </div>
    </form>
</div>