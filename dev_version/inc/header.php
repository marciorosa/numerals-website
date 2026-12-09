<?php
   /* $cod = str_replace("-", " ", $v);
    $str=stringParaBusca($cod);  
      $queryselnew="SELECT * FROM produtos INNER JOIN produtos_categorias ON produtos.pra_codigo = produtos_categorias.pra_codigo WHERE `pro_Nome` REGEXP \"" . $str . "\"";
      $selnew = mysql_query($queryselnew, $conexao);
      $row_selnew = mysql_fetch_object($selnew);   
      $codigo = $row_selnew->com_codigo;
     */ ?>
<!doctype html><html
class="no-js" lang="pt-BR" prefix="og: http://ogp.me/ns#"><head><meta
charset="UTF-8"><title
data-site-title>Consultoria em IA | Inteligência Artificial com Blockchain (Numerals) </title>
 <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "url": "<?php echo $url?>",
      "logo": "<?php echo $url?>manifest/logo.png"
    }
    </script>
    <meta
name="Copyright" content="Copyright &copy; Numerals. All Rights Reserved."><meta
name="viewport" content="width=device-width, initial-scale=1"><link
rel="profile" href="http://gmpg.org/xfn/11" /><meta
name="description" content="Numerals, seu parceiro em projetos de IA: desenvolvemos soluções de inteligência artificial, software e blockchain, do protótipo à produção."/><meta
name="robots" content="noodp"/>
<!-- Google tag (gtag.js) --> <script async src="https://www.googletagmanager.com/gtag/js?id=AW-1016056788"></script> <script> window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', 'AW-1016056788'); </script>
<?php if ($desc != "post") { ?> 
<link rel="canonical" href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>" />
<link rel="alternate" hreflang="en"  href="<?php echo $url;?>">
<meta property="og:locale" content="pt_BR" />
<meta property="og:type" content="website" />
<meta property="og:title" content=">Consultoria em IA | Inteligência Artificial com Blockchain (Numerals)" />
<meta property="og:description" content="Numerals, seu parceiro em projetos de IA: desenvolvemos soluções de inteligência artificial, software e blockchain, do protótipo à produção." />
<meta property="og:image" content="<?php echo $upload_url;?>thumb.png" />
<meta property="og:url" content="<?php echo $url;?>" />
<meta property="og:site_name" content=">Consultoria em IA | Inteligência Artificial com Blockchain (Numerals)" />
<meta name="twitter:card" content="summary" />
<meta name="twitter:description" content="Numerals, seu parceiro em projetos de IA: desenvolvemos soluções de inteligência artificial, software e blockchain, do protótipo à produção." />
<meta name="twitter:title" content=">Consultoria em IA | Inteligência Artificial com Blockchain (Numerals)" /><meta name="twitter:site" content="@numerals" />
<meta name="twitter:creator" content="@numerals" />


<?php
?>
<?php } else { 

      // Post pelo endereço amigável (/blog/post/<slug>)
      $mod = "new";
      $row_selnew = numerals_find_post($conexao, numerals_request_slug());
      if (!$row_selnew) { if (!headers_sent()) { http_response_code(404); } $row_selnew = (object) array('blo_Nome' => 'Post não encontrado', 'blo_imagem' => ''); }
      
      //$data = DataMySQLBrasil($row_selnew->blo_Data);

      ?>
<link rel="canonical" href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>" />
<meta property="og:locale" content="pt_BR" />
<meta property="og:type" content="website" />
<meta property="og:title" content="<?php echo $row_selnew->blo_Nome ?>" />
<meta property="og:description" content="Numerals, seu parceiro em projetos de IA: desenvolvemos soluções de inteligência artificial, software e blockchain, do protótipo à produção." />
<meta property="og:image" content="<?php echo $upload_url;?><?php echo $row_selnew->blo_imagem; ?>" />
<meta property="og:url" content="<?php echo $userfacebook;?>" />
<meta property="og:site_name" content="<?php echo $row_selnew->blo_Nome ?>" />
<meta name="twitter:card" content="summary" />
<meta name="twitter:description" content="Numerals, seu parceiro em projetos de IA: desenvolvemos soluções de inteligência artificial, software e blockchain, do protótipo à produção." />
<meta name="twitter:title" content=">Consultoria em IA | Inteligência Artificial com Blockchain (Numerals)" /><meta name="twitter:site" content="@numerals" />
<meta name="twitter:creator" content="@numerals" />

<?php } ?>

<link rel="apple-touch-icon" sizes="57x57" href="<?php echo $url;?>wp-content/ico/apple-icon-57x57.png">
<link rel="apple-touch-icon" sizes="60x60" href="<?php echo $url;?>wp-content/ico/apple-icon-60x60.png">
<link rel="apple-touch-icon" sizes="72x72" href="<?php echo $url;?>wp-content/ico/apple-icon-72x72.png">
<link rel="apple-touch-icon" sizes="76x76" href="<?php echo $url;?>wp-content/ico/apple-icon-76x76.png">
<link rel="apple-touch-icon" sizes="114x114" href="<?php echo $url;?>wp-content/ico/apple-icon-114x114.png">
<link rel="apple-touch-icon" sizes="120x120" href="<?php echo $url;?>wp-content/ico/apple-icon-120x120.png">
<link rel="apple-touch-icon" sizes="144x144" href="<?php echo $url;?>wp-content/ico/apple-icon-144x144.png">
<link rel="apple-touch-icon" sizes="152x152" href="<?php echo $url;?>wp-content/ico/apple-icon-152x152.png">
<link rel="apple-touch-icon" sizes="180x180" href="<?php echo $url;?>wp-content/ico/apple-icon-180x180.png">
<link rel="icon" type="image/png" sizes="192x192"  href="<?php echo $url;?>wp-content/ico/android-icon-192x192.png">
<link rel="icon" type="image/png" sizes="32x32" href="<?php echo $url;?>wp-content/ico/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="96x96" href="<?php echo $url;?>wp-content/ico/favicon-96x96.png">
<link rel="icon" type="image/png" sizes="16x16" href="<?php echo $url;?>wp-content/ico/favicon-16x16.png">
<link rel="manifest" href="<?php echo $url;?>wp-content/ico/manifest.json">
<meta name="msapplication-TileColor" content="#ffffff">
<meta name="msapplication-TileImage" content="<?php echo $url;?>wp-content/ico/ms-icon-144x144.png">
<link rel="icon" href="<?php echo $url;?>wp-content/ico/favicon.ico">
<meta name="theme-color" content="#ffffff">
<script type='application/ld+json'>{"@context":"http:\/\/schema.org","@type":"WebSite","url":"http:\/\/<?php echo $url;?>\/","name":"Numerals","potentialAction":{"@type":"SearchAction","target":"http:\/\/<?php echo $url;?>\/?s={search_term_string}","query-input":"required name=search_term_string"}}</script><script type='application/ld+json'>{"@context":"http:\/\/schema.org","@type":"Organization","url":"http:\/\/numerals.com.br\/","sameAs":["https:\/\/www.facebook.com\/numerals\/","https:\/\/www.linkedin.com\/company\/numerals","https:\/\/twitter.com\/numerals"],"name":"Numerals","logo":"http:\/\/<?php echo $url;?>\/upload\/logo.png"}</script>



<link
rel='dns-prefetch' href='http://s.w.org/' />
<link href="https://fonts.googleapis.com/css?family=Dosis:600" rel="stylesheet">
<link
rel='stylesheet' id='screen-css'  href='<?php echo $url;?>wp-content/themes/numerals/_/css/main.min.css?ver=28' type='text/css' media='all' />

<link
rel='stylesheet' id='screen-css'  href='<?php echo $url;?>wp-content/themes/numerals/_/css/price.css?ver=23' type='text/css' media='all' />
<!-- Tema claro (fundos brancos, texto preto). Para voltar ao tema anterior, remova a linha abaixo. -->
<link rel='stylesheet' id='tema-claro-css' href='<?php echo $url;?>wp-content/themes/numerals/_/css/tema-claro.css?ver=40' type='text/css' media='all' />
<script type='text/javascript' src='<?php echo $url;?>wp-content/themes/numerals/_/js/dist/init.min.js?ver=1479817460'></script>
<link
rel='https://api.w.org/' href='wp-json/index.html' /><link
rel="wlwmanifest" type="application/wlwmanifest+xml" href="<?php echo $url;?>wp-includes/wlwmanifest.xml" /><link
rel='shortlink' href='index.html' />
<style>
#background-video { width: 100vw; height: 100vh; object-fit: cover; position: fixed; left: 0; right: 0; top: 0; bottom: 0; z-index: -1;}
</style>
<style type="text/css" id="syntaxhighlighteranchor"></style></head>
<body
class="home page page-id-5 page-template-default" data-base-href="<?php echo $url;?>" data-home-url="<?php echo $url;?>" data-assets-href="<?php echo $url;?>wp-content/themes/numerals/"><div
class="preloader"><div
class="logo">
<svg id="Camada_1" data-name="Camada 1" xmlns="http://www.w3.org/2000/svg" viewBox="178.57 14.19 625.21 142.46"><defs><style>.cls-1{fill:#fff;}</style></defs><title>Consultoria em IA | Inteligência Artificial com Blockchain (Numerals)</title><path class="cls-1" d="M360.08 49.85L377.41 49.85L413.00 104.43L413.21 104.43L413.21 49.85L426.28 49.85L426.28 123.32L409.68 123.32L373.36 66.97L373.15 66.97L373.15 123.32L360.08 123.32ZM486.05 123.32L474.22 123.32L474.22 115.33L474.01 115.33C472.84 117.82 471.04 119.98 468.62 121.81C466.20 123.64 462.91 124.56 458.76 124.56C455.44 124.56 452.62 124.03 450.31 122.95C447.99 121.88 446.10 120.43 444.65 118.59C443.20 116.76 442.16 114.67 441.54 112.32C440.91 109.97 440.60 107.51 440.60 104.95L440.60 73.51L453.06 73.51L453.06 98.72C453.06 100.11 453.12 101.65 453.26 103.34C453.40 105.04 453.76 106.63 454.35 108.11C454.94 109.60 455.84 110.85 457.05 111.85C458.26 112.85 459.97 113.35 462.19 113.35C464.26 113.35 466.01 113.01 467.43 112.32C468.84 111.63 470.02 110.69 470.95 109.52C471.89 108.34 472.56 106.99 472.98 105.47C473.39 103.95 473.60 102.36 473.60 100.70L473.60 73.51L486.05 73.51ZM498.71 73.51L510.54 73.51L510.54 81.29L510.75 81.29C511.85 78.94 513.63 76.85 516.09 75.01C518.55 73.18 521.85 72.26 526.00 72.26C533.82 72.26 539.01 75.34 541.57 81.50C543.36 78.32 545.61 75.98 548.31 74.49C551.01 73.01 554.23 72.26 557.96 72.26C561.28 72.26 564.08 72.82 566.37 73.92C568.65 75.03 570.50 76.55 571.92 78.49C573.34 80.43 574.36 82.69 574.98 85.29C575.60 87.88 575.91 90.67 575.91 93.64L575.91 123.32L563.46 123.32L563.46 95.09C563.46 93.57 563.32 92.10 563.05 90.68C562.77 89.27 562.28 88.02 561.59 86.95C560.90 85.88 559.97 85.03 558.79 84.41C557.61 83.78 556.09 83.47 554.23 83.47C552.29 83.47 550.65 83.83 549.30 84.56C547.95 85.29 546.84 86.26 545.98 87.47C545.11 88.68 544.49 90.06 544.11 91.62C543.73 93.17 543.54 94.75 543.54 96.34L543.54 123.32L531.09 123.32L531.09 93.64C531.09 90.53 530.43 88.05 529.11 86.22C527.80 84.39 525.62 83.47 522.58 83.47C520.50 83.47 518.75 83.82 517.34 84.51C515.92 85.20 514.74 86.13 513.81 87.31C512.87 88.49 512.20 89.84 511.79 91.36C511.37 92.88 511.16 94.47 511.16 96.13L511.16 123.32L498.71 123.32ZM623.96 93.43C623.89 89.77 622.74 86.88 620.53 84.77C618.32 82.66 615.24 81.60 611.30 81.60C607.56 81.60 604.60 82.68 602.42 84.82C600.25 86.96 598.91 89.84 598.43 93.43ZM598.43 102.77C598.84 106.51 600.30 109.41 602.79 111.49C605.28 113.56 608.29 114.60 611.81 114.60C614.93 114.60 617.54 113.96 619.65 112.68C621.76 111.40 623.61 109.79 625.20 107.86L634.12 114.60C631.22 118.20 627.97 120.76 624.37 122.28C620.77 123.80 617.00 124.56 613.06 124.56C609.32 124.56 605.80 123.94 602.48 122.69C599.15 121.45 596.28 119.69 593.86 117.40C591.44 115.12 589.52 112.37 588.10 109.15C586.68 105.94 585.98 102.36 585.98 98.41C585.98 94.47 586.68 90.89 588.10 87.67C589.52 84.46 591.44 81.71 593.86 79.42C596.28 77.14 599.15 75.38 602.48 74.13C605.80 72.89 609.32 72.26 613.06 72.26C616.52 72.26 619.68 72.87 622.55 74.08C625.42 75.29 627.88 77.04 629.92 79.32C631.96 81.60 633.55 84.42 634.70 87.78C635.84 91.13 636.41 94.99 636.41 99.35L636.41 102.77ZM647.10 73.51L659.55 73.51L659.55 81.40L659.75 81.40C661.14 78.49 663.11 76.24 665.67 74.65C668.23 73.06 671.17 72.26 674.49 72.26C675.25 72.26 675.99 72.33 676.72 72.47C677.45 72.61 678.19 72.78 678.95 72.99L678.95 85.03C677.91 84.75 676.89 84.53 675.89 84.35C674.89 84.18 673.90 84.09 672.93 84.09C670.03 84.09 667.69 84.63 665.93 85.70C664.16 86.78 662.82 88.00 661.88 89.39C660.95 90.77 660.32 92.15 660.01 93.54C659.70 94.92 659.55 95.96 659.55 96.65L659.55 123.32L647.10 123.32ZM716.93 101.01L714.33 101.01C712.61 101.01 710.67 101.08 708.52 101.21C706.38 101.35 704.36 101.68 702.45 102.20C700.55 102.72 698.94 103.48 697.63 104.48C696.31 105.49 695.66 106.89 695.66 108.69C695.66 109.86 695.92 110.85 696.43 111.64C696.95 112.44 697.63 113.11 698.46 113.67C699.29 114.22 700.22 114.62 701.26 114.86C702.30 115.10 703.34 115.22 704.37 115.22C708.66 115.22 711.83 114.20 713.87 112.16C715.91 110.12 716.93 107.34 716.93 103.81ZM717.66 116.47L717.34 116.47C715.54 119.31 713.26 121.36 710.50 122.64C707.73 123.92 704.68 124.56 701.36 124.56C699.08 124.56 696.85 124.25 694.67 123.63C692.49 123.01 690.55 122.07 688.86 120.83C687.16 119.58 685.80 118.03 684.76 116.16C683.72 114.29 683.20 112.11 683.20 109.62C683.20 106.92 683.69 104.62 684.66 102.72C685.62 100.82 686.92 99.23 688.55 97.95C690.17 96.67 692.06 95.65 694.20 94.89C696.35 94.12 698.58 93.55 700.90 93.17C703.21 92.79 705.55 92.55 707.90 92.45C710.25 92.34 712.47 92.29 714.54 92.29L717.66 92.29L717.66 90.94C717.66 87.83 716.58 85.49 714.44 83.94C712.29 82.38 709.56 81.60 706.24 81.60C703.61 81.60 701.16 82.07 698.87 83.00C696.59 83.94 694.62 85.20 692.96 86.79L686.42 80.25C689.19 77.42 692.42 75.38 696.12 74.13C699.82 72.89 703.65 72.26 707.59 72.26C711.12 72.26 714.09 72.66 716.51 73.46C718.93 74.25 720.94 75.27 722.53 76.52C724.12 77.76 725.35 79.20 726.22 80.82C727.08 82.45 727.70 84.09 728.08 85.75C728.46 87.41 728.69 89.02 728.76 90.58C728.83 92.14 728.86 93.50 728.86 94.68L728.86 123.32L717.66 123.32ZM741.52 44.87L753.97 44.87L753.97 123.32L741.52 123.32ZM793.92 87.31C791.50 83.92 788.25 82.23 784.17 82.23C782.51 82.23 780.88 82.64 779.29 83.47C777.70 84.30 776.90 85.65 776.90 87.52C776.90 89.04 777.56 90.15 778.88 90.84C780.19 91.53 781.85 92.12 783.86 92.60C785.86 93.09 788.02 93.59 790.34 94.11C792.66 94.63 794.82 95.42 796.83 96.49C798.83 97.57 800.49 99.04 801.81 100.90C803.12 102.77 803.78 105.33 803.78 108.58C803.78 111.56 803.14 114.07 801.86 116.11C800.58 118.15 798.92 119.79 796.88 121.03C794.84 122.28 792.54 123.18 789.98 123.73C787.42 124.29 784.86 124.56 782.30 124.56C778.42 124.56 774.86 124.01 771.61 122.90C768.36 121.80 765.45 119.79 762.89 116.88L771.20 109.10C772.79 110.90 774.50 112.37 776.33 113.51C778.16 114.65 780.40 115.22 783.02 115.22C783.92 115.22 784.86 115.12 785.83 114.91C786.79 114.71 787.70 114.36 788.52 113.87C789.36 113.39 790.03 112.79 790.55 112.06C791.07 111.33 791.33 110.49 791.33 109.52C791.33 107.79 790.67 106.51 789.36 105.68C788.04 104.85 786.38 104.17 784.37 103.65C782.37 103.13 780.21 102.65 777.89 102.20C775.57 101.75 773.41 101.03 771.40 100.02C769.40 99.02 767.74 97.62 766.42 95.82C765.11 94.02 764.45 91.53 764.45 88.35C764.45 85.58 765.02 83.18 766.16 81.14C767.30 79.10 768.81 77.42 770.68 76.10C772.54 74.79 774.69 73.82 777.11 73.20C779.53 72.58 781.99 72.26 784.48 72.26C787.80 72.26 791.08 72.83 794.34 73.98C797.59 75.12 800.22 77.07 802.22 79.84ZM320.05 86.34L320.05 86.34L320.05 86.34ZM249.58 14.91L249.58 14.91L249.58 14.90ZM267.69 105.73L251.00 147.90L240.35 99.69ZM310.51 89.82L254.20 146.14L270.16 105.78ZM233.75 64.11L250.00 23.03L260.37 69.98ZM262.87 70.53L252.33 22.81L310.59 81.07ZM312.27 86.62L270.12 103.31L264.07 75.97ZM261.57 75.42L267.75 103.36L239.81 97.19L233.64 69.25ZM191.49 78.58L242.96 27.11L228.36 63.98ZM245.46 146.21L187.19 87.95L234.91 98.49ZM187.42 85.61L228.49 69.37L234.37 95.99ZM320.96 84.90L320.92 84.69C320.89 84.61 320.86 84.54 320.81 84.42C320.77 84.35 320.75 84.28 320.70 84.19C320.61 84.03 320.51 83.89 320.40 83.78L320.33 83.67L251.58 14.91C251.51 14.85 251.45 14.80 251.31 14.70L251.07 14.53C250.87 14.42 250.66 14.32 250.42 14.26L250.24 14.23C250.09 14.20 249.95 14.19 249.81 14.19L249.65 14.20C249.58 14.20 249.51 14.20 249.46 14.21L249.27 14.23C249.11 14.26 248.95 14.32 248.84 14.37L248.71 14.42C248.51 14.51 248.32 14.64 248.12 14.82L179.26 83.68C179.06 83.88 178.91 84.10 178.76 84.44C178.70 84.59 178.65 84.74 178.62 84.88L178.57 85.29C178.57 85.49 178.58 85.68 178.62 85.88L178.65 86.05C178.70 86.26 178.79 86.47 178.90 86.66L178.99 86.82C179.03 86.87 179.07 86.91 179.16 87.02L179.26 87.15L247.96 155.86L248.14 156.00C248.30 156.15 248.50 156.28 248.73 156.39C248.80 156.42 248.87 156.46 248.89 156.46L249.08 156.54C249.32 156.61 249.55 156.65 249.79 156.65L249.81 156.65C250.54 156.65 251.24 156.32 251.69 155.79L320.28 87.19L320.49 86.98L320.49 86.93C320.50 86.92 320.51 86.90 320.52 86.89C320.56 86.84 320.60 86.79 320.64 86.73L320.78 86.45C320.86 86.28 320.92 86.10 320.96 85.94C320.97 85.86 320.98 85.77 321.00 85.67C321.01 85.53 321.02 85.36 321.00 85.21C321.00 85.11 320.98 85.00 320.96 84.90"/></svg>
</div></div><div
class="lines-helper"><div
class="wrapper"><div
class="line"></div><div
class="line"></div><div
class="line"></div><div
class="line"></div><div
class="line"></div></div></div><div
class="overall" data-body-class="home page page-id-5 page-template-default" id="top"><header
class="header"><div
class="wrapper"><a
href="<?php echo $url;?>" class="logo" title="Numerals">

<svg id="Camada_1" data-name="Camada 1" xmlns="http://www.w3.org/2000/svg" viewBox="178.57 14.19 625.21 142.46"><defs><style>.cls-1{fill:#fff;}</style></defs><title>Consultoria em IA | Inteligência Artificial com Blockchain (Numerals)</title><path class="cls-1" d="M360.08 49.85L377.41 49.85L413.00 104.43L413.21 104.43L413.21 49.85L426.28 49.85L426.28 123.32L409.68 123.32L373.36 66.97L373.15 66.97L373.15 123.32L360.08 123.32ZM486.05 123.32L474.22 123.32L474.22 115.33L474.01 115.33C472.84 117.82 471.04 119.98 468.62 121.81C466.20 123.64 462.91 124.56 458.76 124.56C455.44 124.56 452.62 124.03 450.31 122.95C447.99 121.88 446.10 120.43 444.65 118.59C443.20 116.76 442.16 114.67 441.54 112.32C440.91 109.97 440.60 107.51 440.60 104.95L440.60 73.51L453.06 73.51L453.06 98.72C453.06 100.11 453.12 101.65 453.26 103.34C453.40 105.04 453.76 106.63 454.35 108.11C454.94 109.60 455.84 110.85 457.05 111.85C458.26 112.85 459.97 113.35 462.19 113.35C464.26 113.35 466.01 113.01 467.43 112.32C468.84 111.63 470.02 110.69 470.95 109.52C471.89 108.34 472.56 106.99 472.98 105.47C473.39 103.95 473.60 102.36 473.60 100.70L473.60 73.51L486.05 73.51ZM498.71 73.51L510.54 73.51L510.54 81.29L510.75 81.29C511.85 78.94 513.63 76.85 516.09 75.01C518.55 73.18 521.85 72.26 526.00 72.26C533.82 72.26 539.01 75.34 541.57 81.50C543.36 78.32 545.61 75.98 548.31 74.49C551.01 73.01 554.23 72.26 557.96 72.26C561.28 72.26 564.08 72.82 566.37 73.92C568.65 75.03 570.50 76.55 571.92 78.49C573.34 80.43 574.36 82.69 574.98 85.29C575.60 87.88 575.91 90.67 575.91 93.64L575.91 123.32L563.46 123.32L563.46 95.09C563.46 93.57 563.32 92.10 563.05 90.68C562.77 89.27 562.28 88.02 561.59 86.95C560.90 85.88 559.97 85.03 558.79 84.41C557.61 83.78 556.09 83.47 554.23 83.47C552.29 83.47 550.65 83.83 549.30 84.56C547.95 85.29 546.84 86.26 545.98 87.47C545.11 88.68 544.49 90.06 544.11 91.62C543.73 93.17 543.54 94.75 543.54 96.34L543.54 123.32L531.09 123.32L531.09 93.64C531.09 90.53 530.43 88.05 529.11 86.22C527.80 84.39 525.62 83.47 522.58 83.47C520.50 83.47 518.75 83.82 517.34 84.51C515.92 85.20 514.74 86.13 513.81 87.31C512.87 88.49 512.20 89.84 511.79 91.36C511.37 92.88 511.16 94.47 511.16 96.13L511.16 123.32L498.71 123.32ZM623.96 93.43C623.89 89.77 622.74 86.88 620.53 84.77C618.32 82.66 615.24 81.60 611.30 81.60C607.56 81.60 604.60 82.68 602.42 84.82C600.25 86.96 598.91 89.84 598.43 93.43ZM598.43 102.77C598.84 106.51 600.30 109.41 602.79 111.49C605.28 113.56 608.29 114.60 611.81 114.60C614.93 114.60 617.54 113.96 619.65 112.68C621.76 111.40 623.61 109.79 625.20 107.86L634.12 114.60C631.22 118.20 627.97 120.76 624.37 122.28C620.77 123.80 617.00 124.56 613.06 124.56C609.32 124.56 605.80 123.94 602.48 122.69C599.15 121.45 596.28 119.69 593.86 117.40C591.44 115.12 589.52 112.37 588.10 109.15C586.68 105.94 585.98 102.36 585.98 98.41C585.98 94.47 586.68 90.89 588.10 87.67C589.52 84.46 591.44 81.71 593.86 79.42C596.28 77.14 599.15 75.38 602.48 74.13C605.80 72.89 609.32 72.26 613.06 72.26C616.52 72.26 619.68 72.87 622.55 74.08C625.42 75.29 627.88 77.04 629.92 79.32C631.96 81.60 633.55 84.42 634.70 87.78C635.84 91.13 636.41 94.99 636.41 99.35L636.41 102.77ZM647.10 73.51L659.55 73.51L659.55 81.40L659.75 81.40C661.14 78.49 663.11 76.24 665.67 74.65C668.23 73.06 671.17 72.26 674.49 72.26C675.25 72.26 675.99 72.33 676.72 72.47C677.45 72.61 678.19 72.78 678.95 72.99L678.95 85.03C677.91 84.75 676.89 84.53 675.89 84.35C674.89 84.18 673.90 84.09 672.93 84.09C670.03 84.09 667.69 84.63 665.93 85.70C664.16 86.78 662.82 88.00 661.88 89.39C660.95 90.77 660.32 92.15 660.01 93.54C659.70 94.92 659.55 95.96 659.55 96.65L659.55 123.32L647.10 123.32ZM716.93 101.01L714.33 101.01C712.61 101.01 710.67 101.08 708.52 101.21C706.38 101.35 704.36 101.68 702.45 102.20C700.55 102.72 698.94 103.48 697.63 104.48C696.31 105.49 695.66 106.89 695.66 108.69C695.66 109.86 695.92 110.85 696.43 111.64C696.95 112.44 697.63 113.11 698.46 113.67C699.29 114.22 700.22 114.62 701.26 114.86C702.30 115.10 703.34 115.22 704.37 115.22C708.66 115.22 711.83 114.20 713.87 112.16C715.91 110.12 716.93 107.34 716.93 103.81ZM717.66 116.47L717.34 116.47C715.54 119.31 713.26 121.36 710.50 122.64C707.73 123.92 704.68 124.56 701.36 124.56C699.08 124.56 696.85 124.25 694.67 123.63C692.49 123.01 690.55 122.07 688.86 120.83C687.16 119.58 685.80 118.03 684.76 116.16C683.72 114.29 683.20 112.11 683.20 109.62C683.20 106.92 683.69 104.62 684.66 102.72C685.62 100.82 686.92 99.23 688.55 97.95C690.17 96.67 692.06 95.65 694.20 94.89C696.35 94.12 698.58 93.55 700.90 93.17C703.21 92.79 705.55 92.55 707.90 92.45C710.25 92.34 712.47 92.29 714.54 92.29L717.66 92.29L717.66 90.94C717.66 87.83 716.58 85.49 714.44 83.94C712.29 82.38 709.56 81.60 706.24 81.60C703.61 81.60 701.16 82.07 698.87 83.00C696.59 83.94 694.62 85.20 692.96 86.79L686.42 80.25C689.19 77.42 692.42 75.38 696.12 74.13C699.82 72.89 703.65 72.26 707.59 72.26C711.12 72.26 714.09 72.66 716.51 73.46C718.93 74.25 720.94 75.27 722.53 76.52C724.12 77.76 725.35 79.20 726.22 80.82C727.08 82.45 727.70 84.09 728.08 85.75C728.46 87.41 728.69 89.02 728.76 90.58C728.83 92.14 728.86 93.50 728.86 94.68L728.86 123.32L717.66 123.32ZM741.52 44.87L753.97 44.87L753.97 123.32L741.52 123.32ZM793.92 87.31C791.50 83.92 788.25 82.23 784.17 82.23C782.51 82.23 780.88 82.64 779.29 83.47C777.70 84.30 776.90 85.65 776.90 87.52C776.90 89.04 777.56 90.15 778.88 90.84C780.19 91.53 781.85 92.12 783.86 92.60C785.86 93.09 788.02 93.59 790.34 94.11C792.66 94.63 794.82 95.42 796.83 96.49C798.83 97.57 800.49 99.04 801.81 100.90C803.12 102.77 803.78 105.33 803.78 108.58C803.78 111.56 803.14 114.07 801.86 116.11C800.58 118.15 798.92 119.79 796.88 121.03C794.84 122.28 792.54 123.18 789.98 123.73C787.42 124.29 784.86 124.56 782.30 124.56C778.42 124.56 774.86 124.01 771.61 122.90C768.36 121.80 765.45 119.79 762.89 116.88L771.20 109.10C772.79 110.90 774.50 112.37 776.33 113.51C778.16 114.65 780.40 115.22 783.02 115.22C783.92 115.22 784.86 115.12 785.83 114.91C786.79 114.71 787.70 114.36 788.52 113.87C789.36 113.39 790.03 112.79 790.55 112.06C791.07 111.33 791.33 110.49 791.33 109.52C791.33 107.79 790.67 106.51 789.36 105.68C788.04 104.85 786.38 104.17 784.37 103.65C782.37 103.13 780.21 102.65 777.89 102.20C775.57 101.75 773.41 101.03 771.40 100.02C769.40 99.02 767.74 97.62 766.42 95.82C765.11 94.02 764.45 91.53 764.45 88.35C764.45 85.58 765.02 83.18 766.16 81.14C767.30 79.10 768.81 77.42 770.68 76.10C772.54 74.79 774.69 73.82 777.11 73.20C779.53 72.58 781.99 72.26 784.48 72.26C787.80 72.26 791.08 72.83 794.34 73.98C797.59 75.12 800.22 77.07 802.22 79.84ZM320.05 86.34L320.05 86.34L320.05 86.34ZM249.58 14.91L249.58 14.91L249.58 14.90ZM267.69 105.73L251.00 147.90L240.35 99.69ZM310.51 89.82L254.20 146.14L270.16 105.78ZM233.75 64.11L250.00 23.03L260.37 69.98ZM262.87 70.53L252.33 22.81L310.59 81.07ZM312.27 86.62L270.12 103.31L264.07 75.97ZM261.57 75.42L267.75 103.36L239.81 97.19L233.64 69.25ZM191.49 78.58L242.96 27.11L228.36 63.98ZM245.46 146.21L187.19 87.95L234.91 98.49ZM187.42 85.61L228.49 69.37L234.37 95.99ZM320.96 84.90L320.92 84.69C320.89 84.61 320.86 84.54 320.81 84.42C320.77 84.35 320.75 84.28 320.70 84.19C320.61 84.03 320.51 83.89 320.40 83.78L320.33 83.67L251.58 14.91C251.51 14.85 251.45 14.80 251.31 14.70L251.07 14.53C250.87 14.42 250.66 14.32 250.42 14.26L250.24 14.23C250.09 14.20 249.95 14.19 249.81 14.19L249.65 14.20C249.58 14.20 249.51 14.20 249.46 14.21L249.27 14.23C249.11 14.26 248.95 14.32 248.84 14.37L248.71 14.42C248.51 14.51 248.32 14.64 248.12 14.82L179.26 83.68C179.06 83.88 178.91 84.10 178.76 84.44C178.70 84.59 178.65 84.74 178.62 84.88L178.57 85.29C178.57 85.49 178.58 85.68 178.62 85.88L178.65 86.05C178.70 86.26 178.79 86.47 178.90 86.66L178.99 86.82C179.03 86.87 179.07 86.91 179.16 87.02L179.26 87.15L247.96 155.86L248.14 156.00C248.30 156.15 248.50 156.28 248.73 156.39C248.80 156.42 248.87 156.46 248.89 156.46L249.08 156.54C249.32 156.61 249.55 156.65 249.79 156.65L249.81 156.65C250.54 156.65 251.24 156.32 251.69 155.79L320.28 87.19L320.49 86.98L320.49 86.93C320.50 86.92 320.51 86.90 320.52 86.89C320.56 86.84 320.60 86.79 320.64 86.73L320.78 86.45C320.86 86.28 320.92 86.10 320.96 85.94C320.97 85.86 320.98 85.77 321.00 85.67C321.01 85.53 321.02 85.36 321.00 85.21C321.00 85.11 320.98 85.00 320.96 84.90"/></svg>

</a><div
class="buttons-container"><button
class="burger"><span
class="label">Menu</span></button></div><nav
class="nav--main"><div
class="menu-container"><ul
id="menu-menu" class="menu"><li
id="menu-item-24" class="menu-item menu-item-type-post_type <?php if ($page == "services") { ?>current-menu-item <?php }?> menu-item-object-page menu-item-24 not-current"><a target="_parent" onclick="window.location='<?php echo $url;?>solutions';" style="cursor: pointer;">Soluções</a></li><li
id="menu-item-25" class="menu-item menu-item-type-post_type <?php if ($page == "process") { ?>current-menu-item <?php }?> menu-item-object-page menu-item-25 not-current"><a
href="<?php echo $url;?>process/">Processo</a></li>
<li
id="menu-item-27" class="menu-item menu-item-type-post_type <?php if ($page == "about") { ?>current-menu-item <?php }?> menu-item-object-page menu-item-27 not-current"><a
href="<?php echo $url;?>about-us/">Empresa</a></li>
<li
id="menu-item-29" class="menu-item menu-item-type-post_type <?php if ($page == "blog") { ?>current-menu-item <?php }?>  menu-item-object-page menu-item-29 not-current"><a target="_parent" onclick="window.location='<?php echo $url;?>blog';" style="cursor: pointer;">Blog</a></li>
<li
id="menu-item-28" class="menu-item menu-item-type-post_type <?php if ($page == "careers") { ?>current-menu-item <?php }?> menu-item-object-page menu-item-28 not-current"><a
href="<?php echo $url;?>careers/">Carreira</a></li><li
id="menu-item-30" class="menu-item menu-item-type-post_type <?php if ($page == "contact") { ?>current-menu-item <?php }?>menu-item-object-page menu-item-30 not-current"><a
href="<?php echo $url;?>contact/">Contato</a></li>

 <?php if ($contrate == "1") { ?>

<!--li onclick="openInNewTab('<?php echo $url;?>store/?pro=<?php echo $codigo;?>');"
id="menu-item-30" class="menu-item menu-item-type-post_type <?php if ($page == "products") { ?>current-menu-item <?php }?>menu-item-object-page menu-item-30 not-current"><a 
href="<?php echo $url;?>cart/?pro=<?php echo $codigo;?>" style= "background: #a40c09!important;
  color: #fff!important;";
>Contrate</a></li-->

<li id="menu-item-30" class="menu-item menu-item-type-post_type <?php if ($page == "products") { ?>current-menu-item <?php }?>menu-item-object-page menu-item-30 not-current"><a 
href="#contrate" style= "background: #a40c09!important;
  color: #fff!important;";
>Contrate</a></li>

<?php } ?>

</ul></div><div class="nav-mobile-extra"><a class="nav-mobile-extra__cta" href="<?php echo $url;?>contact/">Fale conosco <span aria-hidden="true">&rarr;</span></a><ul class="nav-mobile-extra__links"><li><a href="http://linkedin.com/company/numerals" target="_blank" rel="noopener">LinkedIn</a></li><li><a href="https://instagram.com/numerals" target="_blank" rel="noopener">Instagram</a></li><li><a href="<?php echo $url;?>blog/">Blog</a></li><li><a href="<?php echo $url;?>politica-privacidade/">Política de privacidade</a></li></ul></div></nav></div></header>

