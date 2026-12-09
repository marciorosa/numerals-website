<?php 
$page = "contact";
include('../inc/register_globals.php');
include ("../inc/config.php");
include ("../inc/header.php"); ?>
<main
class="main-content ajax-wrapper"><section
class="section--hero theme--dark" style="background-image: url(<?php echo $upload_url;?>contact_main.jpg?v=30)"><div
class="wrapper"><p
class="headline"></p><h1>atuação global</h1></div> </section><section
class="section--contact theme--brand" id="details"> <article
class="wrapper"> <header
class="section-header">

</header><div
class="section-content"><div
class="contact" data-inview="bottom"><div
class="contact-details">

<div
class="wysiwyg-content">

<p>SÃO PAULO</p><p>Alameda Vicente Pinzon, 54<br/>Vila Olímpia, São Paulo - SP</p>
<p>LONDON</p><p>4-5 Bonhill Street<br>London EC2A 4BX</p>
<p>MADRI</p><p>Calle Moreno Nieto, <br/>2 Madrid, Spain 28005</p>

</div></div>

<div
class="contact-details"><div
class="wysiwyg-content">
<p>SEOUL</p><p>대치동 948 영동대로 417 <br/>오토웨이타워 지하 2층</p>
<p>TEL AVIV</p><p>Electra Tower- 34th Floor<br>98 Yigal Alon Street</p>
<p>WARSAW</p><p>Ząbkowska 27/31 <br/>03-736 Warszawa</p>
</div></div>

<form class="contact-form" data-form="contact" action="index.php" method="post"><div
class="input-group--placeholder"> <label>nome</label> <input
type="text" name="name" placeholder="nome" /> <span
class="error-message">Please fill in correctly</span></div><div
class="input-group--placeholder"> <label>e-mail</label> <input
type="email" name="email" placeholder="e-mail" /> <span
class="error-message">Please fill in correctly</span></div><div
class="input-group--placeholder"> <label>mensagem</label><textarea name="detalhes" placeholder="mensagem"></textarea><span
class="error-message">Please fill in correctly</span></div><div
class="button-group has-ajax-message"> <button
class="button has-hover" type="submit"> <span
class="label">enviar</span> </button><div
class="ajax-message ok">Sua mensagem foi enviada.</div><div
class="ajax-message error">Erro. Verifique seus dados.</div></div></form><div
class="contact-details layout--smaller"><div
class="wysiwyg-content"></div></div></div>
<div class="map" id="map" data-inview="bottom"></div></div> </article> </section></main>

<?php include ("../inc/footer.php"); ?>
