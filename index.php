<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>Photo Gallery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>📸 Photo Gallery</h1>
    <p>思い出の写真を閲覧・ダウンロードできるサイト</p>
</header>

<div class="search">
    <input type="text" placeholder="写真を検索">
</div>

<div class="gallery">

    <div class="card">
        <img src="images/sea.jpg" alt="海">
        <h3>海</h3>
        <a href="detail.php?id=1">見る</a>
    </div>

    <div class="card">
        <img src="images/sky.jpg" alt="空">
        <h3>空</h3>
        <a href="detail.php?id=2">見る</a>
    </div>

    <div class="card">
        <img src="images/flower.jpg" alt="花">
        <h3>花</h3>
        <a href="detail.php?id=3">見る</a>
    </div>

</div>

</body>
</html>