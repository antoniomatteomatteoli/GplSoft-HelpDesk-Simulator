<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['aggiorna_stato'])) {
    $id_ticket = $_POST['id_ticket'];
    $nuovo_stato = $_POST['nuovo_stato'];

    $conn->query("UPDATE ticket SET stato = '$nuovo_stato' WHERE id_ticket = $id_ticket");

    header("Location: dashboard.php");
    exit();
}

$ticket = $conn->query("SELECT ticket.*, utenti.nome FROM ticket JOIN utenti ON ticket.id_cliente = utenti.id_utente ORDER BY data_creazione DESC");
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Tecnico</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Pannello Controllo Tecnico</h2>

<p>
    <a href="index.php"><< Torna all'Area Cliente</a>
</p>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Cliente</th>
        <th>Oggetto</th>
        <th>Stato Attuale</th>
        <th>Cambia Stato</th>
        <th>Chat</th>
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
        <td><?php echo $t['nome']; ?></td>
        <td><?php echo $t['titolo']; ?></td>

        <td>
            <strong class="<?php echo $classeStato; ?>">
                <?php echo $t['stato']; ?>
            </strong>
        </td>

        <td>
            <form action="dashboard.php" method="POST" style="margin:0;">
                <input type="hidden" name="aggiorna_stato" value="1">
                <input type="hidden" name="id_ticket" value="<?php echo $t['id_ticket']; ?>">

                <select name="nuovo_stato">
                    <option value="Aperto" <?php if($t['stato']=='Aperto') echo 'selected'; ?>>Aperto</option>
                    <option value="In Lavorazione" <?php if($t['stato']=='In Lavorazione') echo 'selected'; ?>>In Lavorazione</option>
                    <option value="Risolto" <?php if($t['stato']=='Risolto') echo 'selected'; ?>>Risolto</option>
                </select>

                <button type="submit">Aggiorna</button>
            </form>
        </td>

        <td>
            <a href="ticket.php?id=<?php echo $t['id_ticket']; ?>">Gestisci e Rispondi</a>
        </td>
    </tr>

    <?php } ?>
</table>

</body>
</html>