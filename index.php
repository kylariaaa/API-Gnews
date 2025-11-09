<?php include 'news.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>API News App GNews</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1> Berita Indonesia Terkini</h1>

    <!-- \U0001f50d Form pencarian -->
    <form method="get" class="search-form">
        <input type="text" name="q" placeholder="Cari berita..." value="<?= htmlspecialchars($query ?? '') ?>">
        <button type="submit">Cari</button>
    </form>

    <!-- \U0001f5c2\ufe0f Filter kategori -->
    <form method="get" class="category-form">
        <label for="category">Kategori:</label>
        <select name="category" id="category" onchange="this.form.submit()">
            <option value="">-- Semua --</option>
            <option value="general" <?= ($category == 'general' ? 'selected' : '') ?>>Umum</option>
            <option value="technology" <?= ($category == 'technology' ? 'selected' : '') ?>>Teknologi</option>
            <option value="sports" <?= ($category == 'sports' ? 'selected' : '') ?>>Olahraga</option>
            <option value="business" <?= ($category == 'business' ? 'selected' : '') ?>>Bisnis</option>
            <option value="entertainment" <?= ($category == 'entertainment' ? 'selected' : '') ?>>Hiburan</option>
            <option value="world" <?= ($category == 'world' ? 'selected' : '') ?>>Internasional</option>
        </select>
    </form>

    <?php foreach ($data['articles'] as $article): ?>
        <div class="card">
            <img src="<?= htmlspecialchars($article['image']); ?>" alt="Gambar Berita">
            <h3><?= htmlspecialchars($article['title']); ?></h3>
            <p><?= htmlspecialchars($article['description']); ?></p>
            <a href="<?= htmlspecialchars($article['url']); ?>" target="_blank">Baca selengkapnya</a>

            <!-- Tombol tambah ke favorit -->
            <form action="news.php" method="post" style="margin-top: 10px;">
                <input type="hidden" name="fav_title" value="<?= htmlspecialchars($article['title']); ?>">
                <input type="hidden" name="fav_url" value="<?= htmlspecialchars($article['url']); ?>">
                <button type="submit" name="add_fav">⭐ Tambah ke Favorit</button>
            </form>
        </div>
    <?php endforeach; ?>
    </div>
</body>

</html>