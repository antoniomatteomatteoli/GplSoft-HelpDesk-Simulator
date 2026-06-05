<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['apri_ticket'])) {
    $id_cliente = $_POST['id_cliente'];
    $titolo = $_POST['titolo'];
    $descrizione = $_POST['descrizione'];

    $sql = "INSERT INTO ticket (id_cliente, titolo, descrizione) VALUES ('$id_cliente', '$titolo', '$descrizione')";
    $conn->query($sql);
    header("Location: index.php");
    exit();
}

$clienti = $conn->query("SELECT * FROM utenti WHERE ruolo = 'cliente'");
$ticket = $conn->query("SELECT ticket.*, utenti.nome FROM ticket JOIN utenti ON ticket.id_cliente = utenti.id_utente ORDER BY data_creazione DESC");
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Area Cliente - Help-Desk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Apri un nuovo Ticket</h2>

<form action="index.php" method="POST">
    <input type="hidden" name="apri_ticket" value="1">

    <label>Seleziona Cliente:</label><br>
    <select name="id_cliente" required>
        <?php while($c = $clienti->fetch_assoc()) echo "<option value='".$c['id_utente']."'>".$c['nome']."</option>"; ?>
    </select>

    <br><br>

    <label>Oggetto:</label><br>
    <input type="text" name="titolo" required>

    <br><br>

    <label>Descrizione:</label><br>
    <textarea name="descrizione" rows="4" required></textarea>

    <br><br>

    <button type="submit">Invia Segnalazione</button>
</form>

<h2>I Tuoi Ticket Inviati</h2>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Oggetto</th>
        <th>Stato</th>
        <th>Azione</th>
    </tr>

    <?php while($t = $ticket->fetch_assoc()) { ?>

    <?php
    $classeStato = '';

    if($t['stato'] == 'Aperto')
        $classeStato = 'stato-aperto';
    elseif($t['stato'] == 'In Lavorazione')
        $classeStato = 'stato-lavorazione';
    elseif($t['stato'] == 'Risolto')
        $classeStato = 'stato-risolto';
    ?>

    <tr>
        <td><?php echo $t['id_ticket']; ?></td>
        <td><?php echo $t['titolo']; ?></td>
        <td>
            <strong class="<?php echo $classeStato; ?>">
                <?php echo $t['stato']; ?>
            </strong>
        </td>
        <td>
            <a href="ticket.php?id=<?php echo $t['id_ticket']; ?>">Apri Chat</a>
        </td>
    </tr>

    <?php } ?>
</table>

<br>

<p>
    <a href="dashboard.php">Vai alla Dashboard Tecnico >></a>
</p>

</body>
</html>