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

        if(isset($_POST['title'], $_POST['year'], $_POST['director'], $_POST['genre'], $_POST['duration'], $_POST['rating'], $_POST['descript'])){

            $title = $db -> real_escape_string($_POST['title']);
            $year = $_POST['year'];
            $director = $db -> real_escape_string($_POST['director']);
            $genre = trim($_POST['genre']);
            $duration = $_POST['duration'];
            $rating = $_POST['rating'];
            $description = $_POST['descript'];
            $poster = $_POST['poster'];

            $updateDatabase = "INSERT INTO Filmy (title, year, director, genre, duration, rating, description, poster) VALUES ('$title', $year, '$director', '$genre', $duration, $rating, '$description', '$poster')";

            $db -> query($updateDatabase);

        }
    ?>

    <header>
        <div id="pageTitle">
            <h1>Filmoteka</h1>
        </div>

        <div id="searchBar">
            <div id="bar">
                
            </div>
        </div>

        <div id="profile">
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
                <li><a href="ranking.php">Ranking</a></li>
                <li><a href="">Aktualizuj biblioteke</a></li>
            </ul>
        </div>

        <div id="nav-empty">

        </div>
    </nav>

    <main id="form">
        <form action="#" method="post" id="formUpdate">
            <h2>Dodaj film do biblioteki</h2>

            <label>
                Tytul filmu: <input type="text" placeholder="Tu wpisz tytul filmu" name="title" required>
            </label>

            <label>
                Rok produkcji: <input type="number" step=1 name="year" placeholder="np. 1980" required>
            </label>

            <label>
                Rezyser: <input type="text" name="director" placeholder="np. Stanley Kubrick" required>
            </label>

            <label>
                Gatunek: <input type="text" name="genre" placeholder="np. Dramat" required>
            </label>

            <label>
                Czas trwania: <input type="number" step=1 name="duration" placeholder="np. 120" required>
            </label>

            <label>
                Ocena: <input type="number" step=0.01 max=10 min=0 name="rating" placeholder="np. 8.32" required>
            </label>

            <label>
                Opis: <input type="text" name="descript" placeholder="krotki opis filmu" required>
            </label>

            <label>
                Plakat: <input type="url" name="poster" placeholder="Link do obrazu" required>
            </label>

            <button>Dodaj</button>
        </form>
    </main>


    <?php 

        $db -> close();

    ?>
</body>
</html>
