    <?php

        session_start(); //inizializza sessione


        if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {

        header("Location: login.php");
        exit();
        }

        $pdo = new PDO(
            "mysql:host=db;dbname=communitydb;charset=utf8mb4",
            getenv("DB_USER"),
            getenv("DB_PASSWORD")
        );

        $queryCanzoni = $pdo->query("SELECT C.IdCanzone, C.Nome AS NomeCanzone, C.PosClassifica, C.NumStream, C.AnnoPubblicazione, U.Nome AS NomeUtente
        FROM CANZONE C
        INNER JOIN UTENTI U ON U.IdUtente = C.IdUtente
        ORDER BY PosClassifica");

        $canzoni = $queryCanzoni->fetchAll(PDO::FETCH_OBJ);
        if (count($canzoni) === 0) {
            echo "<p>Nessuna canzone registrata.</p>";
        }

        $queryArtisti = $pdo->query("SELECT A.IdArtista, A.Nome AS NomeArtista, A.AscoltatoriMensili, A.PosClassifica, A.Etichetta, U.Nome AS NomeUtente
        FROM ARTISTA A
        INNER JOIN UTENTI U ON U.IdUtente = A.IdUtente
        ORDER BY PosClassifica");
        $artisti = $queryArtisti->fetchAll(PDO::FETCH_OBJ);
        if (count($artisti) === 0) {
            echo "<p>Nessun artista registrato.</p>";
        }

        $queryAlbum = $pdo->query("SELECT A.IdAlbum, A.Nome AS NomeAlbum, A.PosClassifica, A.Genere, A.NumStream, U.Nome AS NomeUtente
        FROM ALBUM A
        INNER JOIN UTENTI U ON U.IdUtente = A.IdUtente
        ORDER BY PosClassifica");
        $album = $queryAlbum->fetchAll(PDO::FETCH_OBJ);
        if (count($album) === 0) {
            echo "<p>Nessuna album registrato.</p>";
        }
        ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style/style_index.css">
        <title>Classifica Canzoni</title>
    </head>

    <body>
        <header>
            <h1>Classifica globale di Spotify</h1>
            <nav class="menu">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="add.php">Aggiungi</a></li>
                    <li><a href="delete.php">Elimina</a></li>
                    <li><a href="modify.php">Modifica</a></li>
                </ul>
            </nav>
        </header>

        <div class="table-container">
            <h2>Tabella Canzoni</h2>
            <table border="1" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Posizione</th>
                        <th>Nome Canzone</th>
                        <th>Numero Stream</th>
                        <th>Anno Pubblicazione</th>
                        <th>Utente</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    foreach ($canzoni as $canzone) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($canzone->IdCanzone) . "</td>";
                        echo "<td>" . htmlspecialchars($canzone->PosClassifica) . "</td>";
                        echo "<td>" . htmlspecialchars($canzone->NomeCanzone) . "</td>";
                        echo "<td>" . htmlspecialchars($canzone->NumStream) . "</td>";
                        echo "<td>" . htmlspecialchars($canzone->AnnoPubblicazione) . "</td>";
                        echo "<td>" . htmlspecialchars($canzone->NomeUtente) . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
            <br>

            <h2>Tabella Artisti</h2>
            <table border="1" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nome Artista</th>
                        <th>Posizione</th>
                        <th>Ascoltatori Mensili</th>
                        <th>Etichetta</th>.
                        <th>Utente</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
            foreach ($artisti as $artista) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($artista->IdArtista) . "</td>";
                echo "<td>" . htmlspecialchars($artista->NomeArtista) . "</td>";
                echo "<td>" . htmlspecialchars($artista->PosClassifica) . "</td>";
                echo "<td>" . htmlspecialchars($artista->AscoltatoriMensili) . "</td>";
                echo "<td>" . htmlspecialchars($artista->Etichetta) . "</td>";
                echo "<td>" . htmlspecialchars($canzone->NomeUtente) . "</td>";
                echo "</tr>";
            }
            ?>
                </tbody>
            </table>

            <h2>Tabella Album</h2>
            <table border="1" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nome Album</th>
                        <th>Posizione</th>
                        <th>Genere</th>
                        <th>Numero Stream</th>
                        <th>Utente</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
            foreach ($album as $al) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($al->IdAlbum) . "</td>";
                echo "<td>" . htmlspecialchars($al->NomeAlbum) . "</td>";
                echo "<td>" . htmlspecialchars($al->PosClassifica) . "</td>";
                echo "<td>" . htmlspecialchars($al->Genere) . "</td>";
                echo "<td>" . htmlspecialchars($al->NumStream) . "</td>";
                echo "<td>" . htmlspecialchars($canzone->NomeUtente) . "</td>";
                echo "</tr>";
            }
            ?>
                </tbody>
            </table>
        </div>
        <div class="footer-logout">
            <form action="logout.php" method="POST">
                <button type="submit" class="btn_logout">Esci</button>
            </form>
        </div>
    </body>

    </html>