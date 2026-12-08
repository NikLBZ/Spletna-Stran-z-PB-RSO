<?php
require __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Podstran 1</title>
    <link rel="stylesheet" href="style.css">
    <script src="skripta.js" defer></script>
</head>
<body>

    <header>
    <nav class="navigacija">
    <a href="index.php">O zvezdah</a> |
    <a href="podstran1.php" aria-current="page">Kontakt</a> |
    <?php if (isset($_SESSION['rights_id']) && $_SESSION['rights_id'] >= 2): ?>
    <a href="podstran3.php">Zvezdno društvo</a> |
    <?php endif; ?>
    <a href="logout.php">Odjava</a>
    </nav>
   </header>

   <main>
           <h1 class="GlavniN">Kontakt</h1>

           <p class="maintxt">Če imate vprašanja ali predloge, nam napišite!</p>

           <form class="obrazec" id="main-form"> 
               <label for="ime">Ime:</label><br>
               <input id="ime" name="ime" type="text" required><br><br> 

               <label for="email">E-pošta:</label><br>
               <input id="email" name="email" type="email" required><br><br>

               <label for="tema">Tema:</label><br>
               <select id="tema" name="tema">
                   <option value="vprašanje">Vprašanje</option>
                   <option value="predlog">Predlog</option>
                   <option value="pritožba">Pritožba</option>
               </select><br><br>

               <label for="sporocilo">Sporočilo:</label><br>
               <textarea id="sporocilo" name="sporocilo" required></textarea><br><br>

               <button type="submit">Pošlji</button>
               
           </form>

               <div id="oddano-sporocilo" class="maintxt" aria-live="polite" hidden>
               <h2 class="podN">Oddano sporočilo</h2>
               <dl>
                   <dt>Ime:</dt>
                   <dd id="izpis-ime"></dd>
                   <dt>E-pošta:</dt>
                   <dd id="izpis-email"></dd>
                   <dt>Tema:</dt>
                   <dd id="izpis-tema"></dd>
                   <dt>Sporočilo:</dt>
                   <dd id="izpis-sporocilo"></dd>
               </dl>
           </div>

           <p class="maintxt">Odgovor na sporočilo bo poslan na vaš e-poštni naslov. Lahko ga pričakujete v naslednjih 24 urah. Če odgovora ni, sporočilo pošljite znova.</p>

           <p class="maintxt">Če želite, nas lahko kontaktirate tudi preko e-pošte: <a href="mailto:info@zvezde.si">info@zvezde.si</a></p>

           <p class="maintxt">Zahvaljujemo se za vaše sporočilo :D</p>

           

       </main>

       <footer class="noga">
        <p>Nik Božič 2026 - Zvezde</p>
       </footer>

   

</body>
</html>
