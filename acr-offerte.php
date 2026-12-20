<?php
declare(strict_types=1);
$services = ['Takeldienst / depannage','Autotransport','Repatriëring','Veilingtransport','Motortransport','Internationale verhuis','Andere aanvraag'];
$sources = ['takeldienstacr.be'=>'Takeldienst / depannage','takeldienst.gent'=>'Takeldienst / depannage','takeldienstindebuurt.be'=>'Takeldienst / depannage','depannageoostvlaanderen.be'=>'Takeldienst / depannage','autorepatriering.be'=>'Repatriëring','veilingtransport.be'=>'Veilingtransport','motoexpress.be'=>'Motortransport','acrautotransport.be'=>'Autotransport','transportnaartenerife.be'=>'Autotransport','transportnaarspanje.be'=>'Autotransport','internationaleverhuis.be'=>'Internationale verhuis'];
$requestedSource=isset($_GET['bron']) && is_string($_GET['bron']) ? strtolower(trim($_GET['bron'])) : '';
$source=isset($sources[$requestedSource]) ? $requestedSource : 'takeldienstacr.be';
$service = $_SERVER['REQUEST_METHOD']==='POST' ? (isset($_POST['dienst']) && is_string($_POST['dienst']) ? trim($_POST['dienst']) : '') : $sources[$source];
$location = isset($_POST['locatie']) && is_string($_POST['locatie']) ? trim($_POST['locatie']) : '';
$destination = isset($_POST['bestemming']) && is_string($_POST['bestemming']) ? trim($_POST['bestemming']) : '';
$message = isset($_POST['bericht']) && is_string($_POST['bericht']) ? trim($_POST['bericht']) : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!in_array($service,$services,true) || $location === '' ||
        strlen($location)>800 || strlen($destination)>800 || $message==='' || strlen($message)>12000) {
        $_POST['bericht']='';
    } else {
        $_POST['bericht']="Bronwebsite: ".$source." (centrale ACR-aanvraag)\nDienst: ".$service."\nLocatie: ".$location."\nBestemming: ".($destination!==''?$destination:'Niet opgegeven')."\n\n".$message;
    }
}
require __DIR__.'/_source/source/mail-handler.php';
header('X-Robots-Tag: noindex, nofollow', true);
if ($sent) { $service=$location=$destination=$message=''; }
?>
<!doctype html>
<html lang="nl-BE">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><meta name="theme-color" content="#111827"><title>Vraag hulp of transport aan | Takeldienst ACR</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f3f5f8;color:#182133;font:16px/1.5 system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}header{background:#121c2c;color:#fff;padding:19px max(20px,calc((100vw - 780px)/2));display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}header a{color:white;text-decoration:none}header strong{font-size:23px;letter-spacing:-.03em}header small{display:block;color:#cad3df}.wrap{max-width:780px;margin:0 auto;padding:32px 20px 48px}h1{font-size:clamp(28px,5vw,41px);line-height:1.13;letter-spacing:-.035em;margin:0 0 12px}.lead{color:#465367;margin:0 0 20px}.actions{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:24px}.actions a{padding:10px 15px;border-radius:8px;font-weight:650;text-decoration:none;background:#fff;color:#152842;border:1px solid #c8d0db}.actions a:first-child{background:#15375e;color:white;border-color:#15375e}.panel{background:#fff;border:1px solid #dce1e8;border-radius:14px;padding:clamp(18px,4vw,30px);box-shadow:0 6px 24px #1728400b}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}label{display:block;font-weight:650;font-size:14px}.full{grid-column:1/-1}input,select,textarea{display:block;width:100%;margin-top:5px;border:1px solid #b9c3cf;border-radius:7px;padding:12px;background:#fff;color:#14233b;font:inherit;min-height:44px}textarea{resize:vertical;min-height:120px}input:focus,select:focus,textarea:focus,a:focus,button:focus{outline:3px solid #f1b84a;outline-offset:2px}.submit{width:100%;border:0;border-radius:8px;background:#efb632;color:#172135;font:inherit;font-weight:750;padding:15px;margin-top:16px;cursor:pointer}.small{font-size:13px;color:#58667b;margin-bottom:0}.notice{padding:14px 16px;border-radius:8px;margin:0 0 18px;font-weight:600}.success{background:#e2f5e8;color:#176233}.error{background:#fce7e7;color:#9d2525}.honeypot{position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden}.footer{margin-top:22px;text-align:center;color:#58667b;font-size:13px}.footer a,.small a{color:#15375e}@media(max-width:600px){.grid{grid-template-columns:1fr}.wrap{padding-top:24px}}
</style></head>
<body><header><a href="https://www.takeldienstacr.be/"><strong>Takeldienst ACR</strong><small>Depannage &amp; voertuigtransport</small></a><a href="tel:+32471379064">0471 37 90 64</a></header>
<main class="wrap"><h1>Vraag hulp of transport aan</h1><p class="lead">Vertel ons waar je voertuig staat en welke hulp je nodig hebt. Bij dringende pech of een ongeval bel je het best rechtstreeks.</p>
<div class="actions"><a href="tel:+32471379064">Bel 0471 37 90 64</a><a href="https://wa.me/32471379064">WhatsApp</a><a href="mailto:depannageacr@hotmail.com">E-mail</a></div>
<section class="panel" aria-label="Aanvraagformulier">
<?php if($sent): ?><p role="status" class="notice success">Je aanvraag is verzonden naar ACR. We bekijken je vraag en brengen je op de hoogte. Een aanvraag is geen boeking.</p><?php elseif($error!==''): ?><p role="alert" class="notice error"><?php echo h($error); ?></p><?php endif; ?>
<form action="/acr-offerte.php?bron=<?php echo h($source); ?>" method="post">
<input type="hidden" name="token" value="<?php echo h($_SESSION['token']); ?>">
<div class="honeypot" aria-hidden="true"><label>Website<input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
<div class="grid">
<label class="full">Waarvoor heb je hulp nodig? *<select name="dienst" required><option value="">Maak een keuze</option><?php foreach($services as $option): ?><option value="<?php echo h($option); ?>"<?php if($service===$option) echo ' selected'; ?>><?php echo h($option); ?></option><?php endforeach; ?></select></label>
<label>Naam *<input name="naam" autocomplete="name" required maxlength="120" value="<?php echo h($values['naam']); ?>"></label>
<label>Telefoonnummer<input type="tel" name="telefoon" autocomplete="tel" maxlength="50" value="<?php echo h($values['telefoon']); ?>"></label>
<label class="full">E-mailadres *<input type="email" name="email" autocomplete="email" required maxlength="254" value="<?php echo h($values['email']); ?>"></label>
<label>Locatie voertuig *<input name="locatie" required maxlength="200" placeholder="Gemeente, adres of postcode" value="<?php echo h($location); ?>"></label>
<label>Bestemming (indien bekend)<input name="bestemming" maxlength="200" value="<?php echo h($destination); ?>"></label>
<label>Voertuig of lading<input name="wagen" maxlength="350" value="<?php echo h($values['wagen']); ?>"></label>
<label>Wanneer heb je hulp nodig?<input name="tijd" maxlength="200" value="<?php echo h($values['tijd']); ?>"></label>
<label class="full">Je vraag of probleem *<textarea name="bericht" required maxlength="3000" placeholder="Bijvoorbeeld: voertuig start niet, staat op een parking, moet worden opgehaald."><?php echo h($message); ?></textarea></label>
</div>
<p class="small">Velden met * zijn verplicht. Je gegevens worden per e-mail aan ACR bezorgd om je aanvraag te behandelen. Bron: <?php echo h($source); ?>. Deel alleen wat nodig is. Foto's kun je via WhatsApp sturen.</p>
<button class="submit" type="submit">Verstuur mijn aanvraag</button>
</form>
</section>
<p class="footer"><a href="https://<?php echo h($source); ?>/">Terug naar <?php echo h($source); ?></a> · <a href="https://www.takeldienstacr.be/privacy/">Privacy</a> · ACR</p></main>
</body></html>