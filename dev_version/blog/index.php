<?php
$page = "blog";
include('../inc/register_globals.php');
include ("../inc/config.php");
include ("../inc/header.php");
include("../inc/conect.php"); 

/* Resumo dos posts: primeiro parágrafo; se passar do limite,
   corta no fim de uma palavra completa e acrescenta "…". */
if (!function_exists('resumo_post')) {
   function resumo_post($texto, $max = 260)
   {
      $t = preg_replace('#<\s*(br|/p|/div|/li)[^>]*>#i', "\n", (string)$texto);
      $t = html_entity_decode(strip_tags($t), ENT_QUOTES, 'UTF-8');
      $t = trim(str_replace("\r", '', $t));
      $partes = preg_split('/\n+/u', $t, -1, PREG_SPLIT_NO_EMPTY);
      $p = trim(isset($partes[0]) ? $partes[0] : $t);
      $p = preg_replace('/\s+/u', ' ', $p);
      if (function_exists('mb_strlen') && mb_strlen($p, 'UTF-8') > $max) {
         $corte = mb_substr($p, 0, $max + 1, 'UTF-8');
         $espaco = mb_strrpos($corte, ' ', 0, 'UTF-8');
         if ($espaco !== false && $espaco > 0) {
            $corte = mb_substr($corte, 0, $espaco, 'UTF-8');
         }
         $p = rtrim($corte, " ,;:-") . '…';
      }
      return htmlspecialchars($p, ENT_QUOTES, 'UTF-8');
   }
}

    $v = $_SERVER['REQUEST_URI'];

    $v = str_replace("-", " & ", $v);  
    $v = str_replace("/blog/ai & machine & learning", "ai & machine learning", $v);  
    $str = str_replace("/blog/", "", $v); 
    //$str=stringParaBusca($v);

    $mod = "new";
    if ($v != '') { 
      $queryselnew="SELECT * FROM blog_categorias WHERE blc_Nome LIKE \"" . $conexao->real_escape_string($str) . "\"";
    } else {
       $queryselnew="SELECT * FROM blog_categorias";
    }
    
      $selnew = $conexao->query($queryselnew);
      $row_selnew = $selnew->fetch_object();
      
      $link = numerals_slug($row_selnew->blo_Nome);
      
      
 
?>
<link
rel='stylesheet' id='screen-css'  href='<?php echo $url;?>wp-content/themes/numerals/_/css/blog.css?ver=6' type='text/css' media='all' />
<main class="main-content ajax-wrapper"><div class="c-blog-header"><div class="c-blog-header__wrapper wrapper"><ul class="c-blog-header__categories c-blog-header__categories--all"><li class="cat-item<?php if ($row_selnew->blc_codigo == "") { echo "-all"; }?>"><a href="<?php echo $url?>blog">Todas</a></li>

<?php
     $queryselcat="SELECT * FROM blog_categorias ORDER BY blc_codigo DESC ";

      $selcat = $conexao->query($queryselcat);
         while ($row_selcat = $selcat->fetch_object()) { 
             
     $linkcat = friendlyURL($row_selcat->blc_Nome);
?> 
  <li class="cat-item cat-item-<?php if ($row_selnew->blc_codigo == $row_selcat->blc_codigo) { echo "all"; }?>"><a href="/blog/<?php echo $linkcat;?>"><?php echo $row_selcat->blc_Nome ?></a></li>
<?php }?>
</ul>
<div id="blog-header-search-trigger" class="c-blog-header__search-trigger"> <svg id="effc65e5-5413-48e1-adc0-927dbc21a93c" data-name="Warstwa 1" xmlns="http://www.w3.org/2000/svg" width="16.8" height="15.29" viewBox="0 0 16.8 15.29"><defs><style>.\30 0e19c8b-68b0-4289-aa6e-9e889659cec9{fill:#a40c09;}</style></defs><title>icon-search</title><path class="00e19c8b-68b0-4289-aa6e-9e889659cec9" d="M7450.62,452.34a6,6,0,1,1-6-6A6,6,0,0,1,7450.62,452.34Zm-10.36,0a4.31,4.31,0,1,0,4.31-4.31A4.31,4.31,0,0,0,7440.27,452.34Z" transform="translate(-7438.53 -446.29)"></path><path class="00e19c8b-68b0-4289-aa6e-9e889659cec9" d="M7449.25,454.76l5.8,5a0.52,0.52,0,0,1,.15.81l-0.65.75a0.5,0.5,0,0,1-.79.07l-5.87-5.1" transform="translate(-7438.53 -446.29)"></path></svg></div></div><div id="blog-header-search" class="c-blog-header__search-form"><form class="c-blog-header__search-form-wrapper wrapper" role="search" method="get" action="<?php echo $url;?>blog/"> <input id="blog-header-search-input" class="c-blog-header__search-input" type="search" name="s" placeholder="search" value="" autocomplete="off"><button class="c-blog-header__search-btn" type="submit"> <svg id="effc65e5-5413-48e1-adc0-927dbc21a93c" data-name="Warstwa 1" xmlns="http://www.w3.org/2000/svg" width="16.8" height="15.29" viewBox="0 0 16.8 15.29"><defs><style>.\30 0e19c8b-68b0-4289-aa6e-9e889659cec9{fill:#a40c09;}</style></defs><title>icon-search</title><path class="00e19c8b-68b0-4289-aa6e-9e889659cec9" d="M7450.62,452.34a6,6,0,1,1-6-6A6,6,0,0,1,7450.62,452.34Zm-10.36,0a4.31,4.31,0,1,0,4.31-4.31A4.31,4.31,0,0,0,7440.27,452.34Z" transform="translate(-7438.53 -446.29)"></path><path class="00e19c8b-68b0-4289-aa6e-9e889659cec9" d="M7449.25,454.76l5.8,5a0.52,0.52,0,0,1,.15.81l-0.65.75a0.5,0.5,0,0,1-.79.07l-5.87-5.1" transform="translate(-7438.53 -446.29)"></path></svg> </button></form></div></div><section class="section--posts-list"><div class="wrapper"> 
  <section class="c-posts"><div class="c-posts__list"> 

<?php
 if ($row_selnew->blc_codigo != '') { 
     $queryselblog="SELECT blog.blo_codigo, blog.blo_Nome, blog.blo_imagem, blog.blo_Data, blog.blo_Texto, blog_categorias.blc_Nome FROM blog INNER JOIN blog_categorias ON blog.blc_codigo = blog_categorias.blc_codigo AND blog_categorias.blc_codigo = $row_selnew->blc_codigo ORDER BY blog.blo_codigo DESC ";
 } else {
      $queryselblog="SELECT blog.blo_codigo, blog.blo_Nome, blog.blo_imagem, blog.blo_Data, blog.blo_Texto, blog_categorias.blc_Nome FROM blog INNER JOIN blog_categorias ON blog.blc_codigo = blog_categorias.blc_codigo ORDER BY blog.blo_codigo DESC ";
 }
      $selblog = $conexao->query($queryselblog);

          while ($row_selblog = $selblog->fetch_object()) { 
      $link = numerals_slug($row_selblog->blo_Nome);
      $data = DataMySQLBrasil($row_selblog->blo_Data);
      $linkcat = friendlyURL($row_selblog->blc_Nome);

?> 

  <article class="c-posts__post inview-visible inview-applied" data-inview="bottom"><div class="c-posts__post-header"><div> <a href="<?php echo $url . "blog/" . $linkcat ?>"><?php echo $row_selblog->blc_Nome ?></a></div> <span><?php echo $data ?></span></div><h2 class="c-posts__post-title"> <a href="<?php echo $url . "blog/post/" . $link ?>" title="<?php echo $row_selblog->blo_Nome ?>"> <?php echo $row_selblog->blo_Nome ?> </a></h2><div class="c-posts__post-picture-wrapper"> <a href="<?php echo $url . "blog/post/" . $link ?>" title="<?php echo $row_selblog->blo_Nome ?>" class="c-posts__post-picture-link"> <figure class="c-posts__post-picture"> <img width="1694" height="1205" src="<?php echo $upload_url;?><?php echo $row_selblog->blo_imagem ?>" class="attachment-1000 size-1000 wp-post-image"> </figure> </a></div><div class="c-posts__post-desc"><?php echo resumo_post($row_selblog->blo_Texto, 260) ?></div> </article> 
<?php } ?>
</div></section>


<div
class="e-newsletter e-newsletter--popup theme--brand" style="display:none;"> <strong>NEWSLETTER</strong><form
class="form--micro" data-form="mailchimp"> <input
type="hidden" name="language" value="en"/><div
class="e-newsletter__input-group"> <input
name="email" type="email" placeholder="e-mail" class="e-newsletter__input-group-input"/> <button
type="submit" class="button e-newsletter__input-group-btn"> <span
class="label">enviar</span> </button></div><div
class="ajax-message ok"> obrigado por se cadastrar</div><div
class="ajax-message warning"> email já cadastrado</div><div
class="ajax-message error"> erro, email inválido</div></form> <a
href="index.html#0" title="" class="e-newsletter--popup-close [ js-newsletter--popup-close ]">&times;</a></div> </section><section
class="section--cta theme--brand"><div
class="wrapper"> <article
class="cta" data-inview="bottom"><h2>Receba os últimos<br
/> artigos diretamente<br
/> em seu email</h2><form
class="form--micro" data-form="mailchimp"> <input
type="hidden" name="language" value="en" /><div
class="input-group--placeholder"> <label>e-mail</label> <input
name="email" type="email" placeholder="e-mail" /> <button
type="submit" class="button"> <span
class="label">Ok!</span> </button></div><div
class="ajax-message ok"> obrigado por se cadastrar</div><div
class="ajax-message warning"> email já cadastrado</div><div
class="ajax-message error"> erro, email inválido</div></form> </article></div> </section></main>
<script type="text/javascript">


</script>
<?php
include ("../inc/footer.php");
?>