<?php
session_start();
include 'config.php';

// Jika tombol favorit ditekan
if (isset($_POST['add_fav'])) {
    $_SESSION['favorites'][] = [
        'title' => $_POST['fav_title'],
        'url' => $_POST['fav_url']
    ];
}

// Ambil berita dari API GNews
$url = "https://gnews.io/api/v4/top-headlines?lang=id&country=id&token=" . $apiKey;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
    exit;
}

curl_close($ch);
$data = json_decode($response, true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News App - PHP Native</title>
    <style>
        body {
            background-color: #f8f9fa;
            color: #333;
            font-family: Arial, sans-serif;
            transition: 0.3s;
            margin: 0;
            padding: 0;
        }
        .dark-mode {
            background-color: #121212;
            color: #fff;
        }
        header {
            padding: 15px;
            text-align: center;
            background: #007bff;
            color: white;
        }
        header button {
            margin-top: 10px;
            padding: 8px 14px;
            border: none;
            border-radius: 5px;
            background: white;
            color: #007bff;
            cursor: pointer;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            padding: 15px;
        }
        .card {
            background: #fff;
            color: #000;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 15px;
            transition: 0.3s;
        }
        .dark-mode .card {
            background: #1e1e1e;
            color: #fff;
        }
        .card img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }
        button, a {
            display: inline-block;
            margin-top: 8px;
            text-decoration: none;
            background: #007bff;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            border: none;
        }
        button:hover, a:hover {
            background: #0056b3;
        }
        h2 {
            text-align: center;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        ul li {
            margin: 5px 0;
        }
        ul li a {
            color: #007bff;
            text-decoration: none;
        }
        ul li a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<header>
    <h1> News App - API Gnews</h1>
    <button onclick="toggleDarkMode()"> Mode Hitam siap menghantam</button>
</header>

<div class="cards">
<?php
if (!empty($data['articles'])):
    foreach ($data['articles'] as $article): ?>
        <div class="card">
            <img src="<?= htmlspecialchars($article['image']); ?>" alt="Gambar Berita">
            <h3><?= htmlspecialchars($article['title']); ?></h3>
            <p><?= htmlspecialchars($article['description']); ?></p>
            <a href="<?= htmlspecialchars($article['url']); ?>" target="_blank">Baca selengkapnya</a>

            <form action="news.php" method="post">
                <input type="hidden" name="fav_title" value="<?= htmlspecialchars($article['title']); ?>">
                <input type="hidden" name="fav_url" value="<?= htmlspecialchars($article['url']); ?>">
                <button type="submit" name="add_fav">do you Like It?</button>
            </form>
        </div>
<?php
    endforeach;
else:
    echo "<p style='text-align:center;'>Gagal mengambil berita atau API tidak merespon.</p>";
endif;
?>
</div>

<?php if (!empty($_SESSION['favorites'])): ?>
    <hr>
    <h2> Berita Favorit Anda</h2>
    <ul>
        <?php foreach ($_SESSION['favorites'] as $fav): ?>
            <li><a href="<?= htmlspecialchars($fav['url']); ?>" target="_blank"><?= htmlspecialchars($fav['title']); ?></a></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<script>
function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
}
if (localStorage.getItem('darkMode') === 'true') {
    document.body.classList.add('dark-mode');
}
</script>
</body>
</html>
