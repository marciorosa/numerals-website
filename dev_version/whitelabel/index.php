<?php
$page = "services";

    include('../inc/register_globals.php');
    include("../inc/config.php");
    include("../inc/conect.php");  
    include ("../inc/header.php");

    $cod = str_replace("-", " ", $v);
    $str=stringParaBusca($cod);  
      $queryselnew="SELECT * FROM produtos INNER JOIN produtos_categorias ON produtos.pra_codigo = produtos_categorias.pra_codigo WHERE `pro_Nome` REGEXP \"" . $conexao->real_escape_string($str) . "\"";
   
       $selnew = $conexao->query($queryselnew);
  
         $row_selnew = $selnew->fetch_object(); 
?>
<main
class="main-content ajax-wrapper"><article
class="single"> <section
class="section--hero theme--dark has-shadows" style="background-image: url(<?php echo $upload_url;?><?php echo $row_selnew->pro_imagem; ?>)"><div
class="wrapper"><h1><?php echo $row_selnew->pro_Nome; ?></h1><p
class="description"><?php echo $row_selnew->pra_Nome ?></p></div> </section><section
class="section--case-intro"><div
class="bg-helper wrapper"><div
class="block"><div
class="field" data-field="#000000"></div></div><div
class="block"><div
class="field" data-field="#000000"></div></div></div><div
class="wrapper"><div
class="block block--important"> <header
class="section--header"><h2 class="headline--large" data-inview="bottom"></h2> </header><div
class="section-introduction"><div
class="introduction" data-inview="bottom"><div
class="wysiwyg-content"><?php echo $row_selnew->pro_Desafio; ?><h3><?php echo $row_selnew->pro_Resumo; ?></h3></div></div></div></div><div
class="block"> <header
class="section--header"><h2 class="headline--large" data-inview="bottom">Vantagens:</h2> </header><div
class="section-introduction"><div
class="introduction" data-inview="bottom"> <?php echo str_replace(",", "<br/>", "$row_selnew->pro_Tags"); ?></div></div></div></div> </section><section
class="section--feature" style="background-image:url(<?php echo $upload_url;?><?php echo $v ?>-1.png)"><div
class="wrapper"> <article
class="features theme--brand no-mix-mode"><div
class="feature"><div
class="feature-content"> <?php echo $row_selnew->pro_Chamada; ?></div></div> </article></div> </section><section
class="section--solution theme--dimmed"><div
class="wrapper"> <header
class="section-header"><h2 class="headline--large" data-inview="bottom"></h2> </header><div
class="part--text-image layout--expanded-image"><div
class="bg-helper"><div
class="block"><div
class="field" data-field="#000000"></div></div><div
class="block"><div
class="field" data-field="#000000"></div></div></div><div
class="content"><div
class="text" data-inview="bottom"><div
class="wysiwyg-content"><?php echo $row_selnew->pro_Solucao; ?><h3><?php echo $row_selnew->pro_ResumoSolucao; ?></h3></div></div> <figure
class="picture" data-inview="bottom"> <img
src="<?php echo $upload_url;?><?php echo $v ?>-2.png" alt=""> </figure></div></div><div
class="part--wide-image-text"><div
class="content"> <figure
class="picture" data-inview="bottom"> <img
src="<?php echo $upload_url;?><?php echo $row_selnew->pro_arquivo; ?>" alt=""> <figcaption><div
class="picture-description type--right" style="<?php echo $row_selnew->pro_StyleInfo1; ?>"> <span
class="label"><?php echo $row_selnew->pro_Info1; ?></span></div><div
class="picture-description type--right" style="<?php echo $row_selnew->pro_StyleInfo2; ?>"> <span
class="label"><?php echo $row_selnew->pro_Info2; ?></span></div> </figcaption> </figure><div
class="text" data-inview="bottom"><div
class="wysiwyg-content"></div></div></div></div></div> </section><section
class="section--impact"><div
class="bg-helper wrapper"><div
class="block"><div
class="field" data-field="#000000"></div></div></div><div
class="wrapper"><div
class="block"> <header
class="section--header"><h2 class="headline--large" data-inview="bottom"></h2> </header><div
class="section-introduction"><div
class="introduction" data-inview="bottom"><p><?php echo $row_selnew->pro_Resultados; ?></p></div></div></div></div> </section><section
class="section--numbers theme--dark" style="background-image:url(<?php echo $upload_url;?><?php echo $v ?>-3.png)"><div
class="wrapper"> <header
class="section--header"><h2 class="headline--large"><?php echo $row_selnew->pro_Projeto; ?> em números:</h2> </header>
<ul
class="enumeration"><li
data-inview="bottom"> <span
class="value"><?php echo $row_selnew->pro_Numero; ?></span> <span
class="description"><?php echo $row_selnew->pro_Legenda; ?></span></li><li
data-inview="bottom"> <span
class="value"><?php echo $row_selnew->pro_Numero2; ?></span> <span
class="description"><?php echo $row_selnew->pro_Legenda2; ?></span></li><li
data-inview="bottom"> <span
class="value"><?php echo $row_selnew->pro_Numero3; ?></span> <span
class="description"><?php echo $row_selnew->pro_Legenda3; ?></span></li></ul>
</div> </section> <section
class="section--cta theme--brand"><div
class="wrapper"> <article
class="cta" data-inview="bottom"><h2>
    Quer receber um 
<br/> contato de nosso <br
/>  comercial?</h2><form
class="form--micro" data-form="mailchimp"> <input
type="hidden" name="language" value="pt" />
<div
class="input-group--placeholder"> <label>Telefone</label> 

<input
name="telefone" type="telefone" placeholder="telefone" /> 

<button
type="submit" class="button"> <span
class="label">OK!</span> </button></div>

<div
class="ajax-message ok"> obrigado pelo contato.</div><div
class="ajax-message warning"> email já cadastrado</div><div
class="ajax-message error"> erro, email inválido</div></form> </article></main>
<?php 
    include ("../inc/footer.php");
?>