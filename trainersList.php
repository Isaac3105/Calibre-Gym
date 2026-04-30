<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <link rel="stylesheet" href="./css/reset.css">
        <link rel="stylesheet" href="./css/base.css">
        <link rel="stylesheet" href="./css/components.css">
        <link rel="stylesheet" href="./css/pages/trainersList.css">
        <link rel="stylesheet" href="./css/responsive.css">

        <script src="./js/components.js" defer></script>
        
        
        <title>Calibre Gymnasium - Trainers</title>
    </head>
    <body>
        <c-header></c-header>
        <main>
            <h1>Trainers</h1>
            <p>Have a look at our experienced trainers</p>

            <section id="trainers-list">
                <?php
                    $db = new PDO('sqlite:news.db');
                    $stmt = $db->prepare('
                    SELECT news.*, users.*, COUNT(comments.id) AS comments
                    FROM news JOIN
                    users USING (username) LEFT JOIN
                    comments ON comments.news_id = news.id
                    GROUP BY news.id, users.username
                    ORDER BY published DESC
                    ');
                    $stmt->execute();
                    $articles = $stmt->fetchAll();

                    foreach( $articles as $article) {
                    echo '
                    <article>
                        <header>
                        <h1><a href="item.html">' . $article['title'] . '</a></h1>
                        </header>
                        <img src="https://picsum.photos/600/300?city" alt="">
                        <p>' . $article['introduction'] . '</p>
                        <p>' . $article['fulltext'] . '</p>
                        <footer>
                        <span class="author">' . $article['username'] . '</span>';
                        $tags = explode(',', $article['tags']);
                        foreach( $tags as $tag ) {
                            echo '
                            <span class="tags"><a href="index.html">#' . $tag . '</a></span>
                            ';
                        }
                        echo '
                        <span class="date">' . date('F j', $article['published']) . '</span>
                        <a class="comments" href="item.html#comments">' . $article['comments'] . '</a>
                        </footer>
                    </article>
                    ';
                    
                    }
                ?>
            </section>

            <section id="trainers-list">
                <article class="trainer-card">
                    <img src="./images/Trainer1.png" alt="Trainer 1">
                    <h2>John Doe</h2>
                    <p>Strength and Conditioning Coach</p>
                </article>
                <article class="trainer-card">
                    <img src="./images/Trainer2.png" alt="Trainer 2">
                    <h2>Jane Smith</h2>
                    <p>Yoga Instructor</p>
                </article>
                <article class="trainer-card">
                    <img src="./images/Trainer3.png" alt="Trainer 3">
                    <h2>Mike Johnson</h2>
                    <p>Personal Trainer</p>
                </article>
        </main>
        <c-footer></c-footer>
    </body>
</html>