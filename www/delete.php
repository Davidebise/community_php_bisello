<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$currentUserId = (int) $_SESSION['user_id'];

$pdo = new PDO(
        "mysql:host=db;dbname=communitydb;charset=utf8mb4",
        getenv("DB_USER"),
        getenv("DB_PASSWORD")
    );

   $queryCanzoni = $pdo->query("SELECT IdCanzone, Nome, PosClassifica, NumStream, AnnoPubblicazione, IdUtente
    FROM CANZONE 
    ORDER BY PosClassifica");
    $canzoni = $queryCanzoni->fetchAll(PDO::FETCH_OBJ);
    if (count($canzoni) === 0) {
        echo "<p>Nessuna canzone registrata.</p>";
    }

    $queryArtisti = $pdo->query("SELECT IdArtista, Nome, AscoltatoriMensili, PosClassifica, Etichetta, IdUtente 
    FROM ARTISTA
    ORDER BY PosClassifica");
    $artisti = $queryArtisti->fetchAll(PDO::FETCH_OBJ);
    if (count($artisti) === 0) {
        echo "<p>Nessun artista registrato.</p>";
    }

    $queryAlbum = $pdo->query("SELECT IdAlbum, Nome, PosClassifica, Genere, NumStream, IdUtente 
    FROM ALBUM
    ORDER BY PosClassifica");
    $album = $queryAlbum->fetchAll(PDO::FETCH_OBJ);
    if (count($album) === 0) {
        echo "<p>Nessun album registrato.</p>";
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST["id"] ?? "";
    $table = $_POST["table"] ?? "";

    try {
        if ($table === "canzone") {
            $query = $pdo->prepare("DELETE FROM CANZONE WHERE IdCanzone = ? AND IdUtente = ?");
            $query->execute([$id, $currentUserId]);
        } elseif ($table === "artista") {
            $query = $pdo->prepare("DELETE FROM ARTISTA WHERE IdArtista = ? AND IdUtente = ?");
            $query->execute([$id, $currentUserId]);
        } elseif ($table === "album") {
            $query = $pdo->prepare("DELETE FROM ALBUM WHERE IdAlbum = ? AND IdUtente = ?");
            $query->execute([$id, $currentUserId]);
        }

        header("Location: delete.php");
        exit;

    } catch (PDOException $e) {
        echo "Errore: " . htmlspecialchars($e->getMessage());
    }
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
                    <th>Elimina</th>
                </tr>
            </thead>
            <tbody>
                <?php

                foreach ($canzoni as $canzone) {
    $puoEliminare = ((int) $canzone->IdUtente === $currentUserId);
    $disabledAttr = $puoEliminare ? '' : ' disabled';

    echo "<tr>";
    echo "<td>" . htmlspecialchars($canzone->IdCanzone) . "</td>";
    echo "<td>" . htmlspecialchars($canzone->PosClassifica) . "</td>";
    echo "<td>" . htmlspecialchars($canzone->Nome) . "</td>";
    echo "<td>" . htmlspecialchars($canzone->NumStream) . "</td>";
    echo "<td>" . htmlspecialchars($canzone->AnnoPubblicazione) . "</td>";
    echo "<td>";
    echo '<form action="delete.php" method="POST" onsubmit="return confirm(\'Sei sicuro di voler eliminare questa canzone?\');">';
    echo '<input type="hidden" name="id" value="' . htmlspecialchars($canzone->IdCanzone) . '">';
    echo '<input type="hidden" name="table" value="canzone">';
    echo '<button type="submit"' . $disabledAttr . '>Elimina</button>';
    echo '</form>';
    echo "</td>";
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
                    <th>Etichetta</th>
                    <th>Elimina</th>
                </tr>
            </thead>
            <tbody>
                <?php
        foreach ($artisti as $artista) {
    $puoEliminare = ((int) $artista->IdUtente === $currentUserId);
    $disabledAttr = $puoEliminare ? '' : ' disabled';

    echo "<tr>";
    echo "<td>" . htmlspecialchars($artista->IdArtista) . "</td>";
    echo "<td>" . htmlspecialchars($artista->Nome) . "</td>";
    echo "<td>" . htmlspecialchars($artista->PosClassifica) . "</td>";
    echo "<td>" . htmlspecialchars($artista->AscoltatoriMensili) . "</td>";
    echo "<td>" . htmlspecialchars($artista->Etichetta) . "</td>";
    echo "<td>";
    echo '<form action="delete.php" method="POST" onsubmit="return confirm(\'Sei sicuro di voler eliminare questo artista?\');">';
    echo '<input type="hidden" name="id" value="' . htmlspecialchars($artista->IdArtista) . '">';
    echo '<input type="hidden" name="table" value="artista">';
    echo '<button type="submit"' . $disabledAttr . '>Elimina</button>';
    echo '</form>';
    echo "</td>";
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
                    <th>Elimina</th>
                </tr>
            </thead>
            <tbody>
                <?php
        foreach ($album as $al) {
    $puoEliminare = ((int) $al->IdUtente === $currentUserId);
    $disabledAttr = $puoEliminare ? '' : ' disabled';

    echo "<tr>";
    echo "<td>" . htmlspecialchars($al->IdAlbum) . "</td>";
    echo "<td>" . htmlspecialchars($al->Nome) . "</td>";
    echo "<td>" . htmlspecialchars($al->PosClassifica) . "</td>";
    echo "<td>" . htmlspecialchars($al->Genere) . "</td>";
    echo "<td>" . htmlspecialchars($al->NumStream) . "</td>";
    echo "<td>";
    echo '<form action="delete.php" method="POST" onsubmit="return confirm(\'Sei sicuro di voler eliminare questo album?\');">';
    echo '<input type="hidden" name="id" value="' . htmlspecialchars($al->IdAlbum) . '">';
    echo '<input type="hidden" name="table" value="album">';
    echo '<button type="submit"' . $disabledAttr . '>Elimina</button>';
    echo '</form>';
    echo "</td>";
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