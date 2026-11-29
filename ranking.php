<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filmoteka</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 

        //$db = new mysqli('localhost', 'filip', '0104', 'Filmoteka');
$host = getenv('DB_HOST') ?: 'localhost';
$dbName = getenv('DB_NAME') ?: 'Filmoteka';
$user = getenv('DB_USERNAME') ?: (getenv('DB_USER') ?: 'filip');
$pass = getenv('DB_PASSWORD') ?: (getenv('DB_PASS') ?: '0104');
$port = (int) (getenv('DB_PORT') ?: 3306);

$db = new mysqli($host, $user, $pass, $dbName, $port);
if ($db->connect_error) {
    die('Blad polaczenia z baza danych.');
}
$db->set_charset('utf8mb4');
        $username = 'uzytkowniku';

        $kwMoviePoster = "SELECT poster, title, rating, director FROM Filmy ORDER BY rating DESC";
        $moviePoster = $db->query($kwMoviePoster);
    ?>

    <header id="headerIndex">
        <div id="pageTitle">
            <h1>Filmoteka</h1>
        </div>

        <div id="searchBar" class="header-border">
            <div id="bar">
                
            </div>
        </div>

        <div id="profile" class="header-border">
            <div id="profile-circle">
                <div id="profile-background">
                    <div id="profile-head"></div>
                    <div id="profile-body"></div>
                </div>
            </div>
        </div>
    </header>

    <nav>
        <div class="user-name">
            <p>Witaj <?= $username ?></p>
        </div>

        <div id="nav">
            <ul>
                <li><a href="index.php">Biblioteka Filmow</a></li>
                <li><a href="">Ranking</a></li>
                <li><a href="update.php">Aktualizuj biblioteke</a></li>
            </ul>
        </div>

        <div id="nav-empty">

        </div>
    </nav>

    <main id="ranking">
        <div class="movies" id="moviesranked">

            <div class="movie-posters" id="movies-ranking">
                <?php while($row = $moviePoster -> fetch_assoc()){ ?>
                    <a href="movie.php?title=<?= urlencode($row['title']); ?>"><img src="<?= $row['poster']; ?>" alt="<?= htmlspecialchars($row['title']); ?>"></a>
                <?php } ?>
            </div>
        </div>
    </main>


    <?php 

        $db -> close();

    ?>
</body>
</html>
