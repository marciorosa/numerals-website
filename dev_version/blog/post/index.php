<?php
$page = "blog";
$desc = "post";
include ("../../inc/register_globals.php");
include ("../../inc/config.php");
include("../../inc/conect.php"); 
include ("../../inc/header.php");

    // $row_selnew já vem do inc/header.php (numerals_find_post)
    $mod = "new";
    if (!$row_selnew || !isset($row_selnew->blo_codigo)) {
        $row_selnew = (object) array('blo_codigo' => 0, 'blo_Nome' => 'Post não encontrado', 'blo_imagem' => '', 'blo_Texto' => '<p>Este post não existe ou foi removido. <a href="/blog/">Ver todos os posts</a>.</p>', 'blo_Autor' => '', 'blo_tags' => '', 'blo_Data' => '', 'blc_codigo' => 0, 'blc_Nome' => '');
    }
      
      
      $data = DataMySQLBrasil($row_selnew->blo_Data);

      $usertwitter = $url . $_SERVER['REQUEST_URI'] . "&text=". $row_selnew->blo_Nome . "&via=numerals_inc";
      $sharetwiter = urlencode($row_selnew->blo_Nome); 

      //$userfacebook = "https://www.numerals.com.br" . $_SERVER['REQUEST_URI'];
      $sharefacebook = urlencode($userfacebook); 
                   
?>


<link
rel='stylesheet' id='screen-css'  href='<?php echo $url;?>wp-content/themes/numerals/_/css/blog.css?ver=3' type='text/css' media='all' />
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
<div id="blog-header-search-trigger" class="c-blog-header__search-trigger"> <svg id="effc65e5-5413-48e1-adc0-927dbc21a93c" data-name="Warstwa 1" xmlns="http://www.w3.org/2000/svg" width="16.8" height="15.29" viewBox="0 0 16.8 15.29"><defs><style>.\30 0e19c8b-68b0-4289-aa6e-9e889659cec9{fill:#a40c09;}</style></defs><title>icon-search</title><path class="00e19c8b-68b0-4289-aa6e-9e889659cec9" d="M7450.62,452.34a6,6,0,1,1-6-6A6,6,0,0,1,7450.62,452.34Zm-10.36,0a4.31,4.31,0,1,0,4.31-4.31A4.31,4.31,0,0,0,7440.27,452.34Z" transform="translate(-7438.53 -446.29)"></path><path class="00e19c8b-68b0-4289-aa6e-9e889659cec9" d="M7449.25,454.76l5.8,5a0.52,0.52,0,0,1,.15.81l-0.65.75a0.5,0.5,0,0,1-.79.07l-5.87-5.1" transform="translate(-7438.53 -446.29)"></path></svg></div></div><div id="blog-header-search" class="c-blog-header__search-form"><form class="c-blog-header__search-form-wrapper wrapper" role="search" method="get" action="<?php echo $url;?>blog/"> <input id="blog-header-search-input" class="c-blog-header__search-input" type="search" name="s" placeholder="search" value="" autocomplete="off"><button class="c-blog-header__search-btn" type="submit"> <svg id="effc65e5-5413-48e1-adc0-927dbc21a93c" data-name="Warstwa 1" xmlns="http://www.w3.org/2000/svg" width="16.8" height="15.29" viewBox="0 0 16.8 15.29"><defs><style>.\30 0e19c8b-68b0-4289-aa6e-9e889659cec9{fill:#a40c09;}</style></defs><title>icon-search</title><path class="00e19c8b-68b0-4289-aa6e-9e889659cec9" d="M7450.62,452.34a6,6,0,1,1-6-6A6,6,0,0,1,7450.62,452.34Zm-10.36,0a4.31,4.31,0,1,0,4.31-4.31A4.31,4.31,0,0,0,7440.27,452.34Z" transform="translate(-7438.53 -446.29)"></path><path class="00e19c8b-68b0-4289-aa6e-9e889659cec9" d="M7449.25,454.76l5.8,5a0.52,0.52,0,0,1,.15.81l-0.65.75a0.5,0.5,0,0,1-.79.07l-5.87-5.1" transform="translate(-7438.53 -446.29)"></path></svg> </button></form></div></div>
<article class="single" data-disqus-post-id="2473 http://www.sparkbit.pl/?p=2473" data-disqus-post-url="https://www.sparkbit.pl/make-use-potential-artificial-intelligence-banking-part-1/">
  <section class="c-post">
    <div class="c-post__picture-wrapper">
      <figure class="c-post__picture">


        <img width="1694" height="1205" src=<?php echo $upload_url;?><?php echo $row_selnew->blo_imagem; ?>" class="attachment-1000 size-1000 wp-post-image loadPromise" alt="key-791390 2" srcset="<?php echo $upload_url;?><?php echo $row_selnew->blo_imagem; ?>">
        </figure>
        <div class="c-post__title">
          <div class="wrapper">
            <h1><?php echo $row_selnew->blo_Nome ?></h1>
          </div>
        </div>
      </div>
      <div class="c-post__wrapper wrapper">
        <div class="c-post__tags">
          <span class="c-post__tags-label">categorias:</span>
          <a class="c-post__tag" href="<?php echo $linkcat; ?>"><?php echo $row_selnew->blc_Nome ?></a>
          <br>
            <span class="c-post__tags-label">tags:</span>
            <p class="c-post__tag"><?php echo $row_selnew->blo_tags ?></p>
          </div>
          <div class="c-post__content">
            <div class="c-post__header">
              <a href=""> <?php echo $row_selnew->blo_Autor ?></a>
              <span><?php echo $data;?></span>
            </div>
            <div class="c-post__desc">
              <div class="wysiwyg-content">
                <?php echo $row_selnew->blo_Texto ?>
        
              </div>
            </div>
          </div>
          <div class="c-post__social">
            <div class="c-share">
              <span class="c-share__label">share:</span>
              <div>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $sharefacebook; ?>" target="_blank" rel="nofollow" class="c-share__link" title="Share on Facebook">
                  <svg
                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 14.21 14.21">
                    <path d="M13.42 0H.78A.78.78 0 0 0 0 .78v12.64a.78.78 0 0 0 .78.78H7.6V8.7H5.73V6.6H7.6V4.98a2.58 2.58 0 0 1 2.76-2.83 15.19 15.19 0 0 1 1.65.08v1.91h-1.15a.89.89 0 0 0-1.06 1V6.6h2.12l-.32 2.1H9.8v5.5h3.62a.78.78 0 0 0 .78-.78V.78a.78.78 0 0 0-.78-.78z" fill="#fff"></path>
                  </svg>
                </a>
                <a href="https://twitter.com/intent/tweet?text=<?php echo $sharetwiter ?>&url=<?php echo $userfacebook;?>&hashtags=<?php echo $row_selnew->blo_tags ?>" target="_blank" rel="nofollow" class="c-share__link" title="Share on Twitter">

                  <svg
                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 15 12">
                    <path d="M13.4 3v.4c0 4.7-3.8 8.6-8.5 8.6h-.1c-1.6 0-3.3-.5-4.7-1.4h.7c1.4 0 2.7-.4 3.8-1.2-1.3 0-2.4-.9-2.8-2.1.2 0 .4.1.6.1.3 0 .5 0 .8-.1C1.8 7 .7 5.8.8 4.3c.4.2.9.4 1.4.4C.8 3.7.3 2 1.1.6c1.5 1.9 3.8 3 6.2 3.1C6.9 2.1 7.9.5 9.4 0c1.1-.3 2.4 0 3.1.9.7-.1 1.3-.4 1.9-.7-.2.7-.7 1.3-1.3 1.7.6-.1 1.2-.2 1.7-.5-.3.6-.8 1.2-1.4 1.6z" fill="#fff"></path>
                  </svg>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="section--author-info">
        <div class="wrapper">
          <div class="bio">
            <div class="main-info">
              <span class="name">   <?php echo $row_selnew->blo_Autor;?></span>
              <span class="description"></span>
            </div>
            <ul class="meta"></ul>
          </div>
        </div>
      </section>
     


<section
class="section--see-also"><div
class="wrapper"><div
class="argumenter"><div
class="box layout--square layout--outer-left theme--white size--1-4"><div
class="content"><div
class="field" data-field="#000000"></div></div></div><div
class="box theme--white size--3-4 layout--void"><div
class="content"><div
class="argumenter"><div
class="box theme--brand size--1-3 layout--square"><div
class="content"><h3>Veja<br
/> também</h3></div></div> 

<?php
     $queryselblog="SELECT blo_codigo, blo_Nome, blo_imagem FROM blog ORDER BY blo_codigo DESC ";
      $selblog = $conexao->query($queryselblog);
      while ($row_selblog = $selblog->fetch_object()) { 
     $link = numerals_slug($row_selblog->blo_Nome);
?> 

<article
class="post-link box size--1-3 layout--square"> <a
href="<?php echo  $link; ?>" title="<?php echo $row_selblog->blo_Nome ?>" class="content" data-inview="bottom"> <figure
class="picture"> <img
width="330" height="185" src="<?php echo $upload_url;?><?php echo $row_selblog->blo_imagem ?>" class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="<?php echo $row_selblog->blo_Nome ?>" /> </figure><div
class="post-link-content"><h2 class="title"><?php echo $row_selblog->blo_Nome ?></h2></div> </a> </article> 


<?php } ?>


</div></div></div></div></div> </section> </article></main>

<?php
include ("../../inc/footer.php");
?>