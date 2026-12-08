<?php
require __DIR__ . '/auth.php';
requireRights(2);
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireRights(3);

    $message = trim($_POST['daily_message'] ?? '');
    $saveMessage = $pdo->prepare(
        'INSERT INTO daily_message (id, message) VALUES (1, :message)
         ON DUPLICATE KEY UPDATE message = VALUES(message)'
    );
    $saveMessage->execute(['message' => $message]);

    header('Location: podstran3.php');
    exit;
}

$messageQuery = $pdo->query('SELECT message FROM daily_message WHERE id = 1');
$dailyMessage = $messageQuery->fetchColumn();
?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zvezdno društvo</title>
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body>
    <header>
        <nav class="navigacija">
            <a href="index.php">O zvezdah</a> |
            <a href="podstran1.php">Kontakt</a> |
            <a href="podstran3.php" aria-current="page">Zvezdno društvo</a> |
            <a href="logout.php">Odjava</a>
        </nav>
    </header>

    <main>
        <h1 class="GlavniN">Zvezdno društvo</h1>
        <p class="maintxt">Dobrodošel/a, <?= htmlspecialchars($_SESSION['username'] ?? 'član', ENT_QUOTES, 'UTF-8') ?>. Ta prostor je namenjen članom zvezdnega društva Zvezda.</p>
        <p class="maintxt">Kot član z dostopom druge ravni lahko sodeluješ pri opazovanjih, izmenjavi znanja in pripravi društvenih dogodkov. Na tem mestu najdeš pomembna obvestila, prihajajoče dejavnosti ter nasvete za varno in uspešno opazovanje neba.</p>

        <section class="stolpec motd">
            <h2>Sporočilo dneva</h2>
            <p><?= $dailyMessage !== false && $dailyMessage !== ''
                ? nl2br(htmlspecialchars($dailyMessage, ENT_QUOTES, 'UTF-8'))
                : 'Sporočilo še ni nastavljeno.' ?></p>
            <?php if ((int) $_SESSION['rights_id'] >= 3): ?>
                <form class="motd-form" method="post">
                    <label for="daily_message">Uredi sporočilo:</label>
                    <textarea id="daily_message" name="daily_message"><?= htmlspecialchars($dailyMessage === false ? '' : $dailyMessage, ENT_QUOTES, 'UTF-8') ?></textarea>
                    <button type="submit">Shrani</button>
                </form>
            <?php endif; ?>
        </section>

        <hr class="odsek">

        <h2 class="podN">Članska območja</h2>
        <div class="dva-stolpca">
            <section class="stolpec">
                <h3>Opazovalni večeri</h3>
                <p>Na skupinska opazovanja se seznanimo z nočnim nebom, različnimi teleskopi in iskanjem zanimivih objektov. Pred začetkom preverimo vremensko napoved in svetlobno onesnaženost.</p>
            </section>
            <section class="stolpec">
                <h3>Teleskopi in oprema</h3>
                <p>Društvena oprema vključuje reflektor, refraktor in pripadajoče leče. Člani pred izposojo opravijo kratek uvod in opremo po uporabi vrnejo očiščeno ter popišejo morebitne poškodbe.</p>
            </section>
        </div>

        <div class="dva-stolpca">
            <section class="stolpec">
                <h3>Astrofotografija</h3>
                <p>Deli svoje fotografije zvezd, ozvezdij in meglic ter pridobivaj nasvete o sestavi fotografije, sledljivosti, izpostavitvi in obdelavi surovih podatkov.</p>
            </section>
            <section class="stolpec">
                <h3>Članski dogodki</h3>
                <p>Udeleži se predavanj, izletov na temna opazovališča, izmenjav opreme in srečanj z ljubitelji astronomije iz okolice.</p>
            </section>
        </div>

        <hr class="odsek">

        <h2 class="podN">Prihajajoče dejavnosti</h2>
        <table class="tabela">
            <caption>Članski koledar</caption>
            <tr>
                <th>Dejavnost</th>
                <th>Dogodek</th>
                <th>Oprema</th>
            </tr>
            <tr>
                <td>Januar – marec</td>
                <td>Večerni ogled Orionove in Jupitrovega sistema</td>
                <td>Teleskop, očala in zvezdna karta</td>
            </tr>
            <tr>
                <td>Vsak prvi petek</td>
                <td>Srečanje članov in izmenjava opazovalnih izkušenj</td>
                <td>Društveno zbornica</td>
            </tr>
            <tr>
                <td>Poleti</td>
                <td>Izlet na lokalno opazovališče in astrofotografija</td>
                <td>Fotoaparat, stativ in temen odeja</td>
            </tr>
        </table>

        <hr class="odsek">

        <h2 class="podN">Članska obvestila</h2>
        <div class="dva-stolpca">
            <section class="stolpec">
                <h3>Pravila opazovanja</h3>
                <p>Na opazovališče prinesi primerno svetlečo opremo, toplo obleko in osebni napitek. Pri uporabi svetilk uporabljaj rdečo luč, da se oči lažje prilagodijo temi.</p>
            </section>
            <section class="stolpec">
                <h3>Varna uporaba teleskopa</h3>
                <p>Teleskopa nikoli ne usmerjaj neposredno v Sonce brez ustreznega certificiranega sončnega filtra. Zunanji del opreme med uporabo previdno premikaj in ga ne pustite nenadzorovanega.</p>
            </section>
        </div>

        <hr class="odsek">

        <h2 class="podN">Predlogi za naslednje opazovanje</h2>
        <div class="maintxt">
            <p><strong>Mizar in Alkor:</strong> preizkus razločljivosti zvezd z dvojnim teleskopskim ogledom.</p>
            <p><strong>Orionova meglica:</strong> primerneje opazovanje plinske meglice in iskanje štirih zvezd Trapeza.</p>
            <p><strong>Luna:</strong> opazovanje kraterjev ob meji med svetlo in temo stranjo ter primerjava značilnih luninih morij.</p>
            <p><strong>Jupiter in Saturna:</strong> opazovanje planetnih pasov, največjih Jupitrovih lun in Saturnovega obroča.</p>
        </div>

        <hr class="odsek">

        <h2 class="podN">Pridruži se dejavnosti</h2>
        <p class="maintxt">Če želiš predlagati opazovalni cilj, se prijaviti na izlet ali poslati člansko poročilo, se obrni na vodstvo društva preko kontaktnega obrazca. Pri poročilu navedi datum, kraj, uporabljeno opremo, vreme in vidno temo.</p>
    </main>

    <footer class="noga">
        <p>Zvezdno društvo Zvezda - Dostopno za člane</p>
    </footer>
</body>
</html>
