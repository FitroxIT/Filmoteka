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
        $condition = [];

        if(isset($_GET['biblioteka'])){
            header('Location: index.php');
        }

        if(!empty($_GET['searchbar'])) {
            $q = $db->real_escape_string(trim($_GET['searchbar']));

            $condition[] = "(title LIKE '%$q%' OR director LIKE '%$q%' OR CAST(year AS CHAR) LIKE '%$q%' OR genre LIKE '%$q%')";
        } 
        if (isset($_GET['filterSubmit'])) {     
        
            if(!empty($_GET['boxgenre'])){
                $genre = $db->real_escape_string($_GET['boxgenre']);
                $condition[] = "genre LIKE '%$genre%'";
            }
            
            if(!empty($_GET['directorSelect'])){
                $director = $db->real_escape_string($_GET['directorSelect']);
                $condition[] = "director = '$director'";
            }

            if(!empty($_GET['minYear'])){
                $minYear = $_GET['minYear'];
                $condition[] = "year >= $minYear";
            }

            if(!empty($_GET['maxYear'])){
                $maxYear = $_GET['maxYear'];
                $condition[] = "year <= $maxYear";
            }

            if(!empty($_GET['maxRating'])){
                $maxRating = $_GET['maxRating'];
                $condition[] = "rating <= $maxRating";
            }

            if(!empty($_GET['minRating'])){
                $minRating = $_GET['minRating'];
                $condition[] = "rating >= $minRating";
            }

            if(!empty($_GET['maxDuration'])){
                $maxD = $_GET['maxDuration'];
                $condition[] = "duration <= $maxD";
            }

            if(!empty($_GET['minDuration'])){
                $minD = $_GET['minDuration'];
                $condition[] = "duration >= $minD";
            }

            if(!empty($condition)){
                $kwMoviePoster = "SELECT poster, title FROM Filmy WHERE " .  implode(" AND ", $condition);
                $kwCount = "SELECT COUNT(id) as ilosc FROM Filmy WHERE " .  implode(" AND ", $condition);
            }
        }  

        if (!empty($condition)) {
            $where = " WHERE " . implode(" AND ", $condition);
            $kwMoviePoster = "SELECT poster, title FROM Filmy" . $where;
            $kwCount = "SELECT COUNT(id) as ilosc FROM Filmy" . $where;
        } else {
            $kwMoviePoster = "SELECT poster, title FROM Filmy";
            $kwCount = "SELECT COUNT(id) as ilosc FROM Filmy";
        }
        $moviePoster = $db->query($kwMoviePoster);

        $kwFiltersGenre = "SELECT DISTINCT genre FROM Filmy";
        $kwFiltersDirector = "SELECT DISTINCT director FROM Filmy";
        
        //$kwMoviePoster = "SELECT poster, title FROM Filmy";


        $filterGenre = $db -> query($kwFiltersGenre);
        $filterDirector = $db -> query($kwFiltersDirector);
        $Count = $db -> query($kwCount);
        //$moviePoster = $db -> query($kwMoviePoster);
    ?>

    <header id="headerIndex">
        <div id="pageTitle">
            <h1>Filmoteka</h1>
        </div>

        <div id="searchBar" class="header-border">
            <div id="bar">
                <form action="#" method="get" id="formularzInput">
                    <input type="text" placeholder="Tytul filmu, autor, rok produkcji, gatunek" id="search-bar" name="searchbar" value="<?= htmlspecialchars($_GET['searchbar'] ?? '') ?>">
                </form>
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
        <div class="user-name" id="user-name">
            <p>Witaj <?= $username ?></p>
        </div>

        <div id="nav">
            <ul>
                <li><a href="?biblioteka">Biblioteka Filmow</a></li>
                <li><a href="ranking.php">Ranking</a></li>
                <li><a href="update.php">Aktualizuj biblioteke</a></li>
            </ul>
        </div>

        <div id="nav-empty">

        </div>
    </nav>

    <main id="movies">
        <div class="options">
            <form action="#" method="get" id="filters">
                <p class="paragrafTitle">Filtry</p>
                <?php
                    $genre = [];
                    while ($row = $filterGenre->fetch_assoc()) {
                        foreach (explode(',', $row['genre']) as $g) {
                            $gatunki[] = trim($g);
                        }
                    }
                    $gatunki = array_unique(array_filter($gatunki));
                ?>
                <ul>Gatunek:
                    <?php foreach ($gatunki as $g){ ?>
                        <li><label><input type="radio" name="boxgenre" value="<?= $g ?>"><?= htmlspecialchars($g) ?></label></li>
                    <?php } ?>
                </ul>

                <ul>Rok produkcji:
                    <li>
                        min <input type="number" name="minYear">
                    </li>
                    <li>
                        max <input type="number" name="maxYear">
                    </li>
                </ul>

                <ul>Czas trwania:
                    <li>
                        min <input type="number" name="minDuration">
                    </li>
                    <li>
                        max <input type="number" name="maxDuration">
                    </li>
                </ul>

                <ul>Ocena:
                    <li>
                        min <input type="number" name="minRating" step=0.1>
                    </li>
                    <li>
                        max <input type="number" name="maxRating" step=0.1>
                    </li>
                </ul>

                <?php
                    $director = [];
                    while ($row = $filterDirector->fetch_assoc()) {
                        foreach (explode(',', $row['director']) as $d) {
                            $director[] = trim($d);
                        }
                    }
                    $director = array_unique(array_filter($director));
                ?>
                <p>Rezyser: <select name="directorSelect" id="">
                    <option value="">Brak</option>

                    <?php foreach ($director as $d){ ?>
                        <option value="<?= htmlspecialchars($d) ?>"><?= htmlspecialchars($d) ?></option>
                    <?php } ?>
                </select></p>

                <button name="filterSubmit">Zatwierdz filtry</button>
            </form>


        </div>

        <div class="movies">
            <div class="movies-count">
                    <?php while($row = $Count -> fetch_assoc()){ ?>
                        <p class="paragrafTitle" id="pt">Ilość filmów znajdujących się w bibliotece: <?= $row['ilosc']; ?></p>
                    <?php } ?>
            </div>
            <div class="movie-posters">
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
