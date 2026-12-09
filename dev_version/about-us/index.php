<?php
$page = "about";
include('../inc/register_globals.php');
include ("../inc/config.php");
include ("../inc/header.php");
?>
<main
class="main-content ajax-wrapper"><section
class="section--hero theme--dark" style="background-image: url(<?php echo $upload_url;?>about_main.jpg?v=4); background-position: bottom center"><div
class="wrapper"><p
class="headline"></p><h1>IA &amp; Machine Learning</h1></div> </section><section
class="section--founders" id="details"> <article
class="wrapper"> <header
class="section-header"><p
class="headline" data-inview="bottom"></p><h1 data-inview="bottom">Excelência é saber como fazer bem algo e ter prazer nisso.</h1> </header><ul
class="competencies"><li
data-inview="bottom" data-eq-height="competencies"><h3 class="h4">Somos Competentes</h3><div
class="content lead"> Nós acreditamos que se um trabalho vale a pena ser feito, ele deve ser feito com o que se tem de melhor. Acreditamos que a realização profissional e que a relação prazerosa com o trabalho é alcançada quando rompemos as barreiras tradicionais de desempenho e alcançamos a excelência no que fazemos.</div></li><li
data-inview="bottom" data-eq-height="competencies"><h3 class="h4">Somos Confiáveis</h3><div
class="content lead"> Perseguimos incansavelmente a missão de ser um gerador único de valor na indústria de TI, provendo serviços superiores e honrando os compromissos assumidos. Acreditamos que essa é melhor forma de garantir a qualidade do relacionamento no longo prazo.</div></li><li
data-inview="bottom" data-eq-height="competencies"><h3 class="h4">Somos Obstinados</h3><div
class="content lead"> Vivemos uma insatisfação criativa que nos impele à busca de novos níveis de excelência. Acreditamos que nunca é cedo para inventar o futuro e que amanhã seremos melhores que hoje.</div></li></ul><div
class="argumenter"><div
class="box layout--square theme--gray"><div
class="content" data-inview="bottom"><h3>Somos pessoas dispostas a fazer a diferença, a competir e vencer.</h3></div></div><div
class="box layout--square theme--brand"><div
class="content" data-inview="bottom"><h3>Nós acreditamos que um trabalho deve ser feito com o que se tem de melhor.</h3></div></div><div
class="box theme--primary size--1-4">
</div>
 </article> </section><section
class="section--cta theme--brand"><div
class="wrapper"> <article
class="cta" data-inview="bottom"><h2>Nós somos a Numerals. Quer fazer parte desse time?</h2> <a
href="<?php echo $url?>careers/" class="button--more"> <span
class="label">vagas</span> </a> </article></div> </section></main>
<?php
include ("../inc/footer.php");
?>