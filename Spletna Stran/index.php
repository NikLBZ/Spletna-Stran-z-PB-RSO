<?php
require __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Začetna stran</title>
    <link rel="stylesheet" href="style.css">
    <script src="skripta.js" defer></script>
</head>
<body>

    <header>

    <nav class="navigacija">
    <a href="index.php" aria-current="page">O zvezdah</a> |
    <a href="podstran1.php">Kontakt</a> |
    <?php if (isset($_SESSION['rights_id']) && $_SESSION['rights_id'] >= 2): ?>
    <a href="podstran3.php">Zvezdno društvo</a> |
    <?php endif; ?>
    <a href="logout.php">Odjava</a>
    </nav>

    

    <h1 class="GlavniN">Zvezde</h1>

    <div class="glavatxt"> 
    <p>Ko ponoči pogledamo v nebo, lahko opazimo tisoče drobnih svetlobnih točk, ki že milijarde let osvetljujejo prostranstva vesolja. Te točke so zvezde – ogromne krogle vročih plinov, ki v svoji notranjosti proizvajajo energijo in oddajajo svetlobo. Čeprav so nam videti majhne in oddaljene, so mnoge izmed njih nepredstavljivo večje od Zemlje in od našega Sonca oddaljene več sto ali celo tisoč svetlobnih let.</p>
    <p>Zvezde niso zgolj svetle pike na nočnem nebu. So ključni gradniki vesolja, saj v njih nastajajo številni kemični elementi, iz katerih so sestavljeni planeti in živa bitja. Rodijo se v velikanskih oblakih plina in prahu, milijone ali milijarde let proizvajajo energijo, nato pa glede na svojo maso in sestavo počasi ali burno zaključijo svoje življenje. Nekatere se spremenijo v bele pritlikavke, druge eksplodirajo kot supernove, najmasivnejše pa lahko za seboj pustijo nevtronske zvezde ali črne luknje.</p>
    <p>Vsaka zvezda ima svoj edinstven zgodovinski potek, od rojstva v oblakih do končnega življenja. Njihova življenjska znamka je odvisna od mase, ki določa hitrost in način, kako bodo oddajale energijo. Zvezde so ključni za razumevanje osnovnih procesov v vesolju in pomembne za razvoj življenja na planetih.</p>
    </div>

    </header>


    <hr class="odsek">

    <main>

        <h2 class="podN">O zvezdah</h2>

        <div class="maintxt">
        <p>Zvezde so ogromne krogle vročih plinov, ki v svoji notranjosti proizvajajo energijo in oddajajo svetlobo. Njihovo življenje se začne v velikanskih oblakih plina in prahu, kjer se zvezde rodijo. Glede na svojo maso in sestavo zvezde počasi ali burno zaključijo svoje življenje. Nekatere se spremenijo v bele pritlikavke, druge eksplodirajo kot supernove, najmasivnejše pa lahko za seboj pustijo nevtronske zvezde ali črne luknje.</p>
        <p>Barva zvezde je povezana z njeno površinsko temperaturo: modre zvezde so praviloma bolj vroče, rdeče pa hladnejše. Tudi naše Sonce je zvezda; zdi se nam veliko in svetlo predvsem zato, ker je Zemlji najbližje. Svetloba oddaljenih zvezd potrebuje veliko časa, da doseže Zemljo, zato z opazovanjem vesolja gledamo tudi v njegovo preteklost.</p>
        <p>Ljudje so za lažje opazovanje zvezde povezali v ozvezdja in jim dali imena. Zvezde v istem ozvezdju so na nebu videti blizu, čeprav so lahko v resnici zelo različno oddaljene od Zemlje.</p>
        </div>


        <hr class="odsek">

        <h2 class="podN">Zanimivosti</h2>
        <div class="maintxt">
        <p>Najbližja zvezda je Sonce, ki je od Zemlje oddaljeno približno 150 milijonov kilometrov. Najbližja zvezda po Soncu je Proksima Kentavra, ki je od nas oddaljena približno 4,24 svetlobnih let. To pomeni, da svetloba, ki jo vidimo danes, iz te zvezde izvira iz leta 2019.</p>
        <p>Največja znana zvezda je UY Scuti, ki je od nas oddaljena približno 9.500 svetlobnih let. Njena premerna velikost je ocenjena na približno 1.700-krat večjo od premera Sonca. Če bi bila UY Scuti postavljena v središče našega Osončnega sistema, bi njena površina segala skoraj do orbite Saturna.</p>
        <p>Najmanjša znana zvezda je EBLM J0555-57Ab, ki je od nas oddaljena približno 600 svetlobnih let. Njena premerna velikost je ocenjena na približno 0,08-krat večjo od premera Sonca. Čeprav je majhna, je še vedno dovolj velika, da lahko ohranja jedrsko fuzijo in s tem proizvaja energijo.</p>
        </div>
        <img class="slika" src="https://static.wikia.nocookie.net/scaleoftheuniverse/images/4/47/Eblm.jpg/revision/latest?cb=20250216184930" alt="Render Zvezde EBLM J0555-57Ab">

        <hr class="odsek">

        <h2 class="podN">Zanimive zvezde</h2>

        <p class="maintxt">Navedeni so primeri zvezd, ki so se nam zdele še posebej zanimive.</p>

        <table class="tabela">
            <caption>Primeri zanimivih zvezd</caption>
            <tr>
                <th>Ime zvezde</th>
                <th>Tip</th>
                <th>Oddaljenost</th>
                <th>Starost</th>
            </tr>
            <tr>
                <td>Sonce</td>
                <td>Rumena pritlikavka</td>
                <td>0 svetlobnih let</td>
                <td>4,6 milijarde let</td>
            </tr>
            <tr>
                <td>Proksima Kentavra</td>
                <td>Rdeča pritlikavka</td>
                <td>4,24 svetlobnih let</td>
                <td>4,8 milijarde let</td>
            </tr>
            <tr> 
                <td>UY Scuti</td>
                <td>Rdeči supervelikan</td>
                <td>9.500 svetlobnih let</td>
                <td>100 milijard let</td>
            </tr>
            <tr>
                <td>Betelgeza</td>
                <td>Rdeči supervelikan</td>
                <td>642,5 svetlobnih let</td>
                <td>8 milijonov let</td>
            </tr>
        </table>

        <hr class="odsek">


        <h2 id="zivljenje-zvezd" class="podN">Življenje zvezd</h2>

     <div class="dva-stolpca">
        <div class="stolpec">
           <h3>Rojstvo in življenje</h3>
           <p>Zvezde nastanejo v velikih oblakih plina in prahu. Ko se snov zaradi gravitacije stisne, se jedro segreje in začne se jedrska fuzija. Zvezda nato milijone ali milijarde let oddaja svetlobo in toploto.</p>
        </div>
        <div class="stolpec">
           <h3>Konec zvezde</h3>
           <p>Ko zvezdi zmanjka goriva, se njena prihodnost določi predvsem z njeno maso. Manjše zvezde se lahko spremenijo v bele pritlikavke, masivnejše pa lahko eksplodirajo kot supernove in za seboj pustijo nevtronsko zvezdo ali črno luknjo.</p>
        </div>
    </div>

        <hr class="odsek">

        <h2 class="podN">Kako spoznavamo zvezde?</h2>
        <div class="maintxt">
            <p>V notranjosti zvezde je zaradi velikega tlaka in temperature mogoča jedrska fuzija. Pri njej se lažja atomska jedra združujejo v težja, pri tem pa se sprošča energija. Ta energija potuje proti površju zvezde in se nato širi v prostor kot svetloba in toplota.</p>
            <p>Astronomi zvezde razvrščajo glede na njihovo svetlost, barvo, temperaturo in velikost. Barva jim pomaga oceniti temperaturo površja: modrikaste zvezde so običajno vroče, rdečkaste pa hladnejše. Za raziskovanje uporabljajo teleskope in analizirajo svetlobo, ki jo zvezde oddajajo.</p>
            <p>Ker svetloba potuje s končno hitrostjo, zvezde vidimo takšne, kot so bile, ko je njihova svetloba krenila proti nam. Sončeva svetloba do Zemlje potuje približno osem minut, svetloba oddaljenih zvezd pa lahko potuje več let ali celo tisočletij.</p>
        </div>

        <img class="slika" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRrrhHLJ837lW5eWkb0tY3Qka2WhpH1eAlOr3xuESa96g&s=10" alt="Orionska Nebula">
        <img class="slika" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTNS_jRWIA44eWx_1AS3BGgnOnZSneVZuvpZgyCqZB0hw&s=10" alt="Pillars of Creation">

        <p class="maintxt">Prikazani sliki predstavljata procese, Orionsko nebulo in "Pillars of Creation", obe sta galaktični nebuli, ki sta nastali iz sesedanja vodika, helija in drugih lahkih elementov pod svojo lastno gravitacijo.</p>
    


    </main>

    <footer class="noga">
        <p>Nik Božič 2026 - Zvezde</p>
    </footer>

</body>
</html> 






//4. odstavek
