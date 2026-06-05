<?php
include 'db.php';

$id_ticket = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['invia_messaggio'])) {
    $id_utente = $_POST['id_utente'];
    $testo = $_POST['testo'];

    $conn->query("INSERT INTO messaggi (id_ticket, id_utente, testo) VALUES ($id_ticket, $id_utente, '$testo')");

    header("Location: ticket.php?id=$id_ticket");
    exit();
}

$t_res = $conn->query("SELECT ticket.*, utenti.nome FROM ticket JOIN utenti ON ticket.id_cliente = utenti.id_utente WHERE id_ticket = $id_ticket");
$ticket = $t_res->fetch_assoc();

$classeStato = '';

if($ticket['stato'] == 'Aperto')
    $classeStato = 'stato-aperto';
elseif($ticket['stato'] == 'In Lavorazione')
    $classeStato = 'stato-lavorazione';
elseif($ticket['stato'] == 'Risolto')
    $classeStato = 'stato-risolto';

$messaggi = $conn->query("SELECT messaggi.*, utenti.nome, utenti.ruolo FROM messaggi JOIN utenti ON messaggi.id_utente = utenti.id_utente WHERE id_ticket = $id_ticket ORDER BY data_invio ASC");
$utenti = $conn->query("SELECT * FROM utenti");
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Ticket #<?php echo $ticket['id_ticket']; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Dettaglio Ticket #<?php echo $ticket['id_ticket']; ?></h2>

<p><strong>Cliente:</strong> <?php echo $ticket['nome']; ?></p>

<p><strong>Oggetto:</strong> <?php echo $ticket['titolo']; ?></p>

<p><strong>Descrizione:</strong> <?php echo $ticket['descrizione']; ?></p>

<p>
    <strong>Stato Corrente:</strong>
    <span class="<?php echo $classeStato; ?>">
        <?php echo $ticket['stato']; ?>
    </span>
</p>

<hr>

<h3>Comunicazioni</h3>

<div style="background:#f4f4f4; padding:10px; max-width:500px; border:1px solid #ccc;">
    <?php if($messaggi->num_rows == 0) echo "<p>Nessun messaggio.</p>"; ?>

    <?php while($m = $messaggi->fetch_assoc()) { ?>

        <?php $c = ($m['ruolo'] == 'tecnico') ? 'blue' : 'green'; ?>

        <p>
            <strong style="color:<?php echo $c; ?>;">
                <?php echo $m['nome']; ?>:
            </strong>
            <?php echo $m['testo']; ?>
        </p>

    <?php } ?>
</div>

<br>

<form action="ticket.php?id=<?php echo $id_ticket; ?>" method="POST">
    <input type="hidden" name="invia_messaggio" value="1">

    <label>Invia come:</label>

    <select name="id_utente" required>
        <?php while($u = $utenti->fetch_assoc()) echo "<option value='".$u['id_utente']."'>".$u['nome']."</option>"; ?>
    </select>

    <br><br>

    <textarea name="testo" rows="3" cols="40" placeholder="Scrivi qui il messaggio..." required></textarea>

    <br><br>

    <button type="submit">Invia</button>
</form>

<br>

<p>
    <a href="index.php">Torna a Index Cliente</a> |
    <a href="dashboard.php">Torna a Dashboard Tecnico</a>
</p>

</body>
</html>