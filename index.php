<?php
// Seção aberta ao carregar, conforme o endereço (o .htaccess manda /crypto, /sobre etc. para este arquivo).
// O JavaScript lê data-template e data-sector do <main id="site-wrapper">.
$nm_slug = strtolower(trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/'));
$nm_template = 'sector';
$nm_setor = 'buildchain';
if (in_array($nm_slug, ['buildchain', 'crypto', 'biology', 'engineering', 'economics'], true)) {
    $nm_setor = $nm_slug;
} elseif ($nm_slug === 'galaxy') {
    $nm_template = 'galaxy';
} elseif ($nm_slug === 'sobre' || $nm_slug === 'landing') {
    $nm_template = 'landing';
}
?>
<!DOCTYPE html>
<html lang="pt-BR"><head>

  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Numerals Token | Investimento em startups, blockchain e Web3</title>
  <meta name="description" content="A Numerals investe nas startups mais inovadoras de amanhã: Web3, biologia programável, computação e engenharia, conhecimento e dados. Conheça o Numerals Token.">
  <link rel="canonical" href="https://numerals.com.br/">
  <link rel="alternate" type="text/markdown" href="https://numerals.com.br/index.md" title="Numerals em Markdown">

  <meta name="robots" content="index,follow,max-image-preview:large">
  <meta name="google" content="notranslate">

  <meta property="og:url" content="https://numerals.com.br/">
  <meta property="og:type" content="website">
  <meta property="og:title" content="Numerals Token | Investimento em startups, blockchain e Web3">
  <meta property="og:image" content="https://numerals.com.br/ico/android-chrome-512x512.png">
  <meta property="og:image:width" content="512">
  <meta property="og:image:height" content="512">
  <meta property="og:image:alt" content="Numerals">
  <meta property="og:description" content="A Numerals investe nas startups mais inovadoras de amanhã: Web3, biologia programável, computação e engenharia, conhecimento e dados.">
  <meta property="og:site_name" content="Numerals">
  <meta property="og:locale" content="pt_BR">
  <meta name="twitter:card" content="summary">
  <meta name="twitter:site" content="@buildinbrazil">
  <meta name="twitter:title" content="Numerals Token | Investimento em startups, blockchain e Web3">
  <meta name="twitter:description" content="A Numerals investe nas startups mais inovadoras de amanhã: Web3, biologia programável, computação e engenharia, conhecimento e dados.">
  <meta name="twitter:image" content="https://numerals.com.br/ico/android-chrome-512x512.png">

  <link rel="apple-touch-icon" sizes="180x180" href="https://numerals.com.br/ico/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="https://numerals.com.br/ico/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="https://numerals.com.br/ico/favicon-16x16.png">
  <link rel="manifest" href="https://numerals.com.br/ico/site.webmanifest">
  <link rel="shortcut icon" href="https://numerals.com.br/ico/favicon.ico">
  <meta name="msapplication-TileColor" content="#ffffff">
  <meta name="theme-color" content="#000000">

  <link rel="stylesheet" href="bundle/main.css?v=5">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "Organization",
        "@id": "https://numerals.com.br/#organization",
        "name": "Numerals",
        "alternateName": "Numerals Token",
        "legalName": "M&C LTDA",
        "taxID": "68.716.930/0001-80",
        "url": "https://numerals.com.br/",
        "logo": "https://numerals.com.br/ico/android-chrome-512x512.png",
        "description": "A Numerals investe em startups e iniciativas de tecnologia criteriosamente selecionadas, em Web3 e blockchain, biologia programável, computação e engenharia, conhecimento e dados, e desenvolve software financeiro com foco em experiência do usuário e segurança.",
        "email": "contato@numerals.com.br",
        "telephone": "+55 11 94492-0944",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "Rua Gustavo Ambrust, 36 - Cambuí",
          "addressLocality": "Campinas",
          "addressRegion": "SP",
          "addressCountry": "BR"
        },
        "contactPoint": {
          "@type": "ContactPoint",
          "contactType": "customer service",
          "email": "contato@numerals.com.br",
          "telephone": "+55 11 94492-0944",
          "availableLanguage": ["pt-BR", "en"]
        },
        "founder": { "@type": "Person", "name": "Marcio Rosa", "jobTitle": "Chairman" },
        "sameAs": [
          "https://www.linkedin.com/company/numerals",
          "https://www.instagram.com/numerals",
          "https://x.com/buildinbrazil",
          "https://token.numerals.com.br/"
        ]
      },
      {
        "@type": "WebSite",
        "@id": "https://numerals.com.br/#website",
        "url": "https://numerals.com.br/",
        "name": "Numerals",
        "inLanguage": "pt-BR",
        "publisher": { "@id": "https://numerals.com.br/#organization" }
      },
      {
        "@type": "WebPage",
        "@id": "https://numerals.com.br/#webpage",
        "url": "https://numerals.com.br/",
        "name": "Numerals Token | Investimento em startups, blockchain e Web3",
        "description": "A Numerals investe nas startups mais inovadoras de amanhã: Web3, biologia programável, computação e engenharia, conhecimento e dados.",
        "inLanguage": "pt-BR",
        "isPartOf": { "@id": "https://numerals.com.br/#website" },
        "about": { "@id": "https://numerals.com.br/#organization" },
        "primaryImageOfPage": "https://numerals.com.br/ico/android-chrome-512x512.png"
      }
    ]
  }
  </script>
  <script src="js/webmcp.js" defer></script>

</head>


<style>
img[src$=".svg"] {
   height: 0!important; /* Oculta o elemento, mas ele ainda ocupa espaço no layout */
}
</style>

  <body class="">
    <h1 style="position:absolute;width:1px;height:1px;margin:-1px;padding:0;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;border:0;">Numerals Token: investimento nas startups mais inovadoras de amanhã</h1>
 
    <!-- Shared data -->
    <script>
      const data = {
        colors: {"buildchain":"#4676f0","crypto":"#0064b9","biology":"#d072f1","engineering":"#9f5ef1","economics":"#6d48ff"},
        logoColors: {"buildchain":"#4676f0","crypto":"#c7dee8","biology":"#d7c1de","engineering":"#ccb9e5","economics":"#afa7cf"},
        titles: {"landing":"Numerals","buildchain":"Numerals","crypto":"Numerals","biology":"Numerals","engineering":"Numerals","economics":"Numerals"}
      };
    </script>

    <!-- Header -->
    <button class="header" data-target="landing" data-audio-play="button2">
   
    <img class="header__logo" src="assets/svg/Numerals.svg?w=134&amp;auto=format" alt="Numerals Token"> 
  
</button>


    <!-- Main wrapper -->
    
      <main id="site-wrapper" data-template="<?= $nm_template ?>" data-sector="<?= $nm_setor ?>">
        



<!-- Landing Content -->





  <button class="landing__sector-link visible" data-target="buildchain" style="--icon-color: #4676f0; transform: translateX(787.994px) translateY(472.697px) scale(1);" data-animation-offset="5" data-audio-play="button" data-message="Click here to enter numerals sector">
    <div class="landing__sector-link_content icon__hover-trigger" data-animation="icon">
      
      
      
      <h3 data-animation="text"><div style="position:relative;display:inline-block;" class="animation__text-word">
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">a</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">b</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">o</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">u</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">t</div></div></h3>
      <h2 data-animation="text"><div style="position:relative;display:inline-block;" class="animation__text-word">
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">n</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">u</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">m</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">e</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">r</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">a</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">l</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">s</div></div></h2>
      
      
      
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke" style="opacity: 1; visibility: inherit;"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content" data-svg-origin="20.050000190734863 20.000000476837158" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px; opacity: 1; visibility: inherit;">
    

  <path d="M31.3,19.8L31.3,19.8C31.3,19.7,31.3,19.7,31.3,19.8c0-0.1,0-0.1,0-0.1c0,0,0-0.1,0-0.1l0,0L20.1,8.4c0,0,0,0,0,0l0,0
	c0,0-0.1,0-0.1,0l0,0c0,0,0,0-0.1,0l0,0c0,0,0,0,0,0l0,0c0,0-0.1,0-0.1,0l0,0c0,0-0.1,0-0.1,0.1L8.3,19.6c0,0-0.1,0.1-0.1,0.1
	c0,0,0,0,0,0.1l0,0.1c0,0,0,0.1,0,0.1l0,0c0,0,0,0.1,0,0.1l0,0c0,0,0,0,0,0l0,0l11.2,11.2l0,0c0,0,0.1,0,0.1,0.1c0,0,0,0,0,0l0,0
	c0,0,0.1,0,0.1,0h0c0.1,0,0.2-0.1,0.3-0.1l11.1-11.1l0,0v0c0,0,0,0,0,0c0,0,0,0,0,0l0,0c0,0,0-0.1,0-0.1c0,0,0,0,0,0
	C31.3,19.9,31.3,19.8,31.3,19.8C31.3,19.8,31.3,19.8,31.3,19.8 M9.7,19.9l6.7-2.6l1,4.3L9.7,19.9z M19.1,29.7l-9.5-9.5l7.7,1.7
	L19.1,29.7z M10.3,18.7l8.4-8.4l-2.4,6L10.3,18.7z M21.7,18.2l1,4.5l-4.5-1l-1-4.5L21.7,18.2z M29.9,20.1l-6.8,2.7l-1-4.4L29.9,20.1
	z M21.9,17.4l-1.7-7.7l9.5,9.5L21.9,17.4z M17.2,16.4l2.6-6.7l1.7,7.6L17.2,16.4z M29.6,20.6l-9.1,9.1l2.6-6.6L29.6,20.6z
	 M22.7,23.2L20,30l-1.7-7.8L22.7,23.2z M19.7,8.4L19.7,8.4L19.7,8.4L19.7,8.4z M31.2,20L31.2,20L31.2,20L31.2,20z"/>

  <path d="M31.3,19.8L31.3,19.8C31.3,19.7,31.3,19.7,31.3,19.8c0-0.1,0-0.1,0-0.1c0,0,0-0.1,0-0.1l0,0L20.1,8.4c0,0,0,0,0,0l0,0
	c0,0-0.1,0-0.1,0l0,0c0,0,0,0-0.1,0l0,0c0,0,0,0,0,0l0,0c0,0-0.1,0-0.1,0l0,0c0,0-0.1,0-0.1,0.1L8.3,19.6c0,0-0.1,0.1-0.1,0.1
	c0,0,0,0,0,0.1l0,0.1c0,0,0,0.1,0,0.1l0,0c0,0,0,0.1,0,0.1l0,0c0,0,0,0,0,0l0,0l11.2,11.2l0,0c0,0,0.1,0,0.1,0.1c0,0,0,0,0,0l0,0
	c0,0,0.1,0,0.1,0h0c0.1,0,0.2-0.1,0.3-0.1l11.1-11.1l0,0v0c0,0,0,0,0,0c0,0,0,0,0,0l0,0c0,0,0-0.1,0-0.1c0,0,0,0,0,0
	C31.3,19.9,31.3,19.8,31.3,19.8C31.3,19.8,31.3,19.8,31.3,19.8 M9.7,19.9l6.7-2.6l1,4.3L9.7,19.9z M19.1,29.7l-9.5-9.5l7.7,1.7
	L19.1,29.7z M10.3,18.7l8.4-8.4l-2.4,6L10.3,18.7z M21.7,18.2l1,4.5l-4.5-1l-1-4.5L21.7,18.2z M29.9,20.1l-6.8,2.7l-1-4.4L29.9,20.1
	z M21.9,17.4l-1.7-7.7l9.5,9.5L21.9,17.4z M17.2,16.4l2.6-6.7l1.7,7.6L17.2,16.4z M29.6,20.6l-9.1,9.1l2.6-6.6L29.6,20.6z
	 M22.7,23.2L20,30l-1.7-7.8L22.7,23.2z M19.7,8.4L19.7,8.4L19.7,8.4L19.7,8.4z M31.2,20L31.2,20L31.2,20L31.2,20z"/>
  </g>

   
    <g class="icon__content icon__content-shine" data-svg-origin="20.050000190734863 20.000000476837158" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px; opacity: 1; visibility: inherit;">
      
      
 <path d="M31.3,19.8L31.3,19.8C31.3,19.7,31.3,19.7,31.3,19.8c0-0.1,0-0.1,0-0.1c0,0,0-0.1,0-0.1l0,0L20.1,8.4c0,0,0,0,0,0l0,0
	c0,0-0.1,0-0.1,0l0,0c0,0,0,0-0.1,0l0,0c0,0,0,0,0,0l0,0c0,0-0.1,0-0.1,0l0,0c0,0-0.1,0-0.1,0.1L8.3,19.6c0,0-0.1,0.1-0.1,0.1
	c0,0,0,0,0,0.1l0,0.1c0,0,0,0.1,0,0.1l0,0c0,0,0,0.1,0,0.1l0,0c0,0,0,0,0,0l0,0l11.2,11.2l0,0c0,0,0.1,0,0.1,0.1c0,0,0,0,0,0l0,0
	c0,0,0.1,0,0.1,0h0c0.1,0,0.2-0.1,0.3-0.1l11.1-11.1l0,0v0c0,0,0,0,0,0c0,0,0,0,0,0l0,0c0,0,0-0.1,0-0.1c0,0,0,0,0,0
	C31.3,19.9,31.3,19.8,31.3,19.8C31.3,19.8,31.3,19.8,31.3,19.8 M9.7,19.9l6.7-2.6l1,4.3L9.7,19.9z M19.1,29.7l-9.5-9.5l7.7,1.7
	L19.1,29.7z M10.3,18.7l8.4-8.4l-2.4,6L10.3,18.7z M21.7,18.2l1,4.5l-4.5-1l-1-4.5L21.7,18.2z M29.9,20.1l-6.8,2.7l-1-4.4L29.9,20.1
	z M21.9,17.4l-1.7-7.7l9.5,9.5L21.9,17.4z M17.2,16.4l2.6-6.7l1.7,7.6L17.2,16.4z M29.6,20.6l-9.1,9.1l2.6-6.6L29.6,20.6z
	 M22.7,23.2L20,30l-1.7-7.8L22.7,23.2z M19.7,8.4L19.7,8.4L19.7,8.4L19.7,8.4z M31.2,20L31.2,20L31.2,20L31.2,20z"/>
    </g>

    <g class="icon__content icon__content-shine-permanent" data-svg-origin="20.050000190734863 20.000000476837158" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px; opacity: 1; visibility: inherit;">
      



 <path d="M31.3,19.8L31.3,19.8C31.3,19.7,31.3,19.7,31.3,19.8c0-0.1,0-0.1,0-0.1c0,0,0-0.1,0-0.1l0,0L20.1,8.4c0,0,0,0,0,0l0,0
	c0,0-0.1,0-0.1,0l0,0c0,0,0,0-0.1,0l0,0c0,0,0,0,0,0l0,0c0,0-0.1,0-0.1,0l0,0c0,0-0.1,0-0.1,0.1L8.3,19.6c0,0-0.1,0.1-0.1,0.1
	c0,0,0,0,0,0.1l0,0.1c0,0,0,0.1,0,0.1l0,0c0,0,0,0.1,0,0.1l0,0c0,0,0,0,0,0l0,0l11.2,11.2l0,0c0,0,0.1,0,0.1,0.1c0,0,0,0,0,0l0,0
	c0,0,0.1,0,0.1,0h0c0.1,0,0.2-0.1,0.3-0.1l11.1-11.1l0,0v0c0,0,0,0,0,0c0,0,0,0,0,0l0,0c0,0,0-0.1,0-0.1c0,0,0,0,0,0
	C31.3,19.9,31.3,19.8,31.3,19.8C31.3,19.8,31.3,19.8,31.3,19.8 M9.7,19.9l6.7-2.6l1,4.3L9.7,19.9z M19.1,29.7l-9.5-9.5l7.7,1.7
	L19.1,29.7z M10.3,18.7l8.4-8.4l-2.4,6L10.3,18.7z M21.7,18.2l1,4.5l-4.5-1l-1-4.5L21.7,18.2z M29.9,20.1l-6.8,2.7l-1-4.4L29.9,20.1
	z M21.9,17.4l-1.7-7.7l9.5,9.5L21.9,17.4z M17.2,16.4l2.6-6.7l1.7,7.6L17.2,16.4z M29.6,20.6l-9.1,9.1l2.6-6.6L29.6,20.6z
	 M22.7,23.2L20,30l-1.7-7.8L22.7,23.2z M19.7,8.4L19.7,8.4L19.7,8.4L19.7,8.4z M31.2,20L31.2,20L31.2,20L31.2,20z"/>
    </g>
  
</svg>

    </div>
  </button> 

  

  <button class="landing__sector-link visible" data-target="crypto" style="--icon-color: #0064b9; transform: translateX(736.589px) translateY(246.562px) scale(1);" data-animation-offset="4" data-audio-play="button" data-message="Click here to enter crypto sector">
    <div class="landing__sector-link_content icon__hover-trigger" data-animation="icon">
      
      
      
      <h3 data-animation="text"><div style="position:relative;display:inline-block;" class="animation__text-word">
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">S</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">C</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">E</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">N</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">I</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">U</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">S</div></div></h3>
      <h2 data-animation="text"><div style="position:relative;display:inline-block;" class="animation__text-word">
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">W</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">E</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">B</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">3</div></div></h2>
      
      
      
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke" style="opacity: 1; visibility: inherit;"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content" data-svg-origin="20 20.09999942779541" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px; opacity: 1; visibility: inherit;">
    

<path d="M29.5,18.1v-3.8h-3.8v1.2l-3.8-3.2v-1.7h-3.8v1.7l-3.8,3.2v-1.1h-3.8v3.8H12v3.8h-1.5v3.8h3.8v-1l3.8,3.2v1.6h3.8v-1.6
l3.8-3.2v1h3.8v-3.8h-1.4v-3.8H29.5z M26.5,15.1h2.2v2.2h-2.2V15.1z M25.4,16.2l-3.5,2.9v-1.1h-1.5v-3.8h1.5v-1L25.4,16.2z
M18.9,21.1v-2.2h2.2v2.2H18.9z M18.9,11.3h2.2v2.2h-2.2V11.3z M19.6,14.3v3.8h-1.5v1.1l-3.6-3l3.6-3v1.1L19.6,14.3z M11.3,15.1
h2.2v2.2h-2.2V15.1z M12.8,18.1h1.5v-1l3.5,2.9l-3.5,2.9v-1h-1.5V18.1z M13.5,24.9h-2.2v-2.2h2.2V24.9z M14.5,23.8l3.6-3.1v1.1
h1.5v3.8h-1.5v1.2L14.5,23.8z M21.1,28.7h-2.2v-2.2h2.2L21.1,28.7z M20.4,25.7v-3.8h1.5v-1.1l3.6,3l-3.6,3v-1.2H20.4z M28.7,24.9
h-2.2v-2.2h2.2V24.9z M27.3,21.9h-1.6V23l-3.5-3l3.5-3v1.1h1.6V21.9z"></path>
  </g>

   
    <g class="icon__content icon__content-shine" data-svg-origin="20 20.09999942779541" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px; opacity: 1; visibility: inherit;">
      

<path d="M29.5,18.1v-3.8h-3.8v1.2l-3.8-3.2v-1.7h-3.8v1.7l-3.8,3.2v-1.1h-3.8v3.8H12v3.8h-1.5v3.8h3.8v-1l3.8,3.2v1.6h3.8v-1.6
l3.8-3.2v1h3.8v-3.8h-1.4v-3.8H29.5z M26.5,15.1h2.2v2.2h-2.2V15.1z M25.4,16.2l-3.5,2.9v-1.1h-1.5v-3.8h1.5v-1L25.4,16.2z
M18.9,21.1v-2.2h2.2v2.2H18.9z M18.9,11.3h2.2v2.2h-2.2V11.3z M19.6,14.3v3.8h-1.5v1.1l-3.6-3l3.6-3v1.1L19.6,14.3z M11.3,15.1
h2.2v2.2h-2.2V15.1z M12.8,18.1h1.5v-1l3.5,2.9l-3.5,2.9v-1h-1.5V18.1z M13.5,24.9h-2.2v-2.2h2.2V24.9z M14.5,23.8l3.6-3.1v1.1
h1.5v3.8h-1.5v1.2L14.5,23.8z M21.1,28.7h-2.2v-2.2h2.2L21.1,28.7z M20.4,25.7v-3.8h1.5v-1.1l3.6,3l-3.6,3v-1.2H20.4z M28.7,24.9
h-2.2v-2.2h2.2V24.9z M27.3,21.9h-1.6V23l-3.5-3l3.5-3v1.1h1.6V21.9z"></path>
    </g>

    <g class="icon__content icon__content-shine-permanent" data-svg-origin="20 20.09999942779541" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px; opacity: 1; visibility: inherit;">
      

<path d="M29.5,18.1v-3.8h-3.8v1.2l-3.8-3.2v-1.7h-3.8v1.7l-3.8,3.2v-1.1h-3.8v3.8H12v3.8h-1.5v3.8h3.8v-1l3.8,3.2v1.6h3.8v-1.6
l3.8-3.2v1h3.8v-3.8h-1.4v-3.8H29.5z M26.5,15.1h2.2v2.2h-2.2V15.1z M25.4,16.2l-3.5,2.9v-1.1h-1.5v-3.8h1.5v-1L25.4,16.2z
M18.9,21.1v-2.2h2.2v2.2H18.9z M18.9,11.3h2.2v2.2h-2.2V11.3z M19.6,14.3v3.8h-1.5v1.1l-3.6-3l3.6-3v1.1L19.6,14.3z M11.3,15.1
h2.2v2.2h-2.2V15.1z M12.8,18.1h1.5v-1l3.5,2.9l-3.5,2.9v-1h-1.5V18.1z M13.5,24.9h-2.2v-2.2h2.2V24.9z M14.5,23.8l3.6-3.1v1.1
h1.5v3.8h-1.5v1.2L14.5,23.8z M21.1,28.7h-2.2v-2.2h2.2L21.1,28.7z M20.4,25.7v-3.8h1.5v-1.1l3.6,3l-3.6,3v-1.2H20.4z M28.7,24.9
h-2.2v-2.2h2.2V24.9z M27.3,21.9h-1.6V23l-3.5-3l3.5-3v1.1h1.6V21.9z"></path>
    </g>
  
</svg>

    </div>
  </button> 

  

  <button class="landing__sector-link visible" data-target="biology" style="--icon-color: #d072f1; transform: translateX(459.671px) translateY(194.552px) scale(1);" data-animation-offset="3" data-audio-play="button" data-message="Click here to enter biology sector">
    <div class="landing__sector-link_content icon__hover-trigger" data-animation="icon">
      
      
      
      <h3 data-animation="text"><div style="position:relative;display:inline-block;" class="animation__text-word">
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">p</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">r</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">o</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">g</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">r</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">a</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">m</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">m</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">a</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">b</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">l</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">e</div>
          </div></h3>
      <h2 data-animation="text"><div style="position:relative;display:inline-block;" class="animation__text-word">
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">B</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">i</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">o</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">l</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">o</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">g</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">y</div></div></h2>
      
      
      
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke" style="opacity: 1; visibility: inherit;"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content" data-svg-origin="19.850003242492676 19.850001335144043" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px; opacity: 1; visibility: inherit;">
    

<path d="M23.8,12.5c0,0-0.1-0.1-0.1-0.1c-0.1-0.1-0.2-0.1-0.3-0.1c-0.2,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.1,0.2-0.1,0.4
c0,0.1,0,0.3,0.1,0.4c0.1,0.1,0.1,0.1,0.2,0.2l4.3,4.3c0,0,0.1,0.1,0.1,0.1l0.1,0.1L27.4,18c-0.3,0.2-0.5,0.4-0.8,0.6
c-0.3,0.2-0.6,0.3-0.9,0.5l-0.1,0l0,0c0,0-0.1-0.1-0.2-0.2l-2.6-2.7l-0.7-0.7c-0.1-0.1-0.3-0.2-0.4-0.2c-0.2,0-0.5,0.2-0.5,0.4
l0,0c0,0.1,0,0.1,0,0.2c0,0.2,0.1,0.3,0.2,0.4c0.2,0.2,0.3,0.3,0.5,0.5l2.4,2.4c0.1,0.1,0.1,0.1,0.2,0.2l0.1,0.1l-0.1,0
c-0.5,0.1-1.1,0.2-1.6,0.1c-0.7,0-1.4-0.1-2.1-0.2l-0.1,0l0-0.1c0-0.1,0-0.2,0-0.3c-0.1-0.6-0.1-1.3-0.1-1.9c0-0.1,0-0.3,0-0.4
c0-0.4,0.1-0.7,0.1-1.1c0.2-0.9,0.5-1.8,1-2.7c0.6-1,1.5-1.8,2.6-2.3c0.2-0.1,0.3-0.1,0.5-0.2c0.2-0.1,0.3-0.3,0.3-0.5
c0-0.2-0.1-0.3-0.2-0.4l0,0c-0.1-0.1-0.2-0.2-0.4-0.2c-0.1,0-0.2,0-0.2,0c-1.5,0.6-2.7,1.6-3.5,2.9c-0.7,1.2-1.2,2.5-1.3,3.8
c0,0.3,0,0.6,0,1c0,0.5,0,0.9,0.1,1.4c0,0.2,0,0.4,0.1,0.6l0,0.1h-0.1h-0.1H19c-0.4,0-0.9-0.1-1.3-0.1c-0.2,0-0.3,0-0.5,0
c-0.5,0-1.1,0-1.6,0.1c-1.2,0.2-2.4,0.7-3.4,1.5c-1.1,0.8-1.9,1.8-2.4,3.1c-0.1,0.1-0.1,0.3-0.2,0.4l0,0c0,0,0,0.1,0,0.1
c0,0.2,0.1,0.4,0.3,0.5c0.1,0,0.2,0.1,0.3,0.1c0.2,0,0.3-0.1,0.4-0.2c0.1-0.1,0.1-0.2,0.1-0.2c0.2-0.5,0.4-1,0.7-1.4
c0-0.1,0.1-0.1,0.1-0.2l0.1-0.1l0.1,0.1c0.1,0.1,0.1,0.2,0.2,0.2c1.4,1.4,2.8,2.9,4.2,4.3c0,0,0.1,0.1,0.1,0.1
c0.2,0.2,0.5,0.2,0.7,0c0.1-0.1,0.2-0.3,0.2-0.4c0-0.1,0-0.2-0.1-0.3c0-0.1-0.1-0.1-0.2-0.2l-4.3-4.3c0,0-0.1-0.1-0.1-0.2
l-0.1-0.1l0.1-0.1c0.5-0.4,1.1-0.8,1.7-1.1l0.1,0l0,0c0,0,0.1,0.1,0.1,0.1l2.9,3c0.2,0.2,0.4,0.4,0.6,0.6
c0.2,0.2,0.5,0.2,0.7,0.1c0.2-0.1,0.3-0.3,0.3-0.5c0-0.1,0-0.1,0-0.2c0-0.1-0.1-0.2-0.2-0.3c-0.9-1-1.9-1.9-2.8-2.9
c0,0-0.1-0.1-0.1-0.2l-0.1-0.1l0.1,0l0,0c0,0,0,0,0.1,0c0.5-0.1,0.9-0.1,1.4-0.1h0.1c0.7,0,1.4,0.1,2,0.2c0,0,0.1,0,0.1,0
c0,0,0,0,0.1,0.1c0,0,0.1,0.1,0.1,0.1c0.1,0.6,0.1,1.1,0.2,1.7c0,0.1,0,0.3,0,0.4c0,0.4,0,0.8-0.1,1.2c-0.2,1.2-0.6,2.3-1.3,3.3
c-0.7,0.9-1.6,1.7-2.7,2.1c-0.1,0-0.1,0.1-0.2,0.1c-0.2,0.1-0.3,0.3-0.3,0.5c0,0.1,0,0.2,0,0.2c0.1,0.2,0.3,0.3,0.5,0.3
c0.1,0,0.1,0,0.2,0c0.5-0.2,1-0.4,1.4-0.7c0.9-0.6,1.7-1.4,2.2-2.4c0.8-1.3,1.2-2.8,1.2-4.3l0,0c0,0,0-0.1,0-0.1
c0-0.2,0-0.5,0-0.7c0-0.3,0-0.6-0.1-0.8c0-0.2,0-0.4-0.1-0.6l0-0.1l0.1,0c0.2,0,0.4,0,0.6,0.1c0.5,0.1,0.9,0.1,1.4,0.1
c0.2,0,0.4,0,0.5,0c0.7,0,1.4-0.2,2-0.4c1.3-0.4,2.4-1.1,3.3-2c0.7-0.7,1.2-1.6,1.6-2.6l0,0l0,0c0-0.1,0-0.2,0.1-0.2
c0,0,0-0.1,0-0.1c0-0.1-0.1-0.2-0.2-0.3c-0.1-0.1-0.2-0.1-0.3-0.2c0,0-0.1,0-0.1,0c-0.1,0-0.2,0-0.3,0.1
c-0.1,0.1-0.2,0.2-0.2,0.3c0,0,0,0.1,0,0.1c-0.2,0.5-0.4,0.9-0.7,1.4c0,0-0.1,0.1-0.1,0.1l-0.1,0.1L28.2,17
c0-0.1-0.1-0.1-0.1-0.2c-0.3-0.3-0.5-0.5-0.8-0.8c-0.2-0.2-0.4-0.4-0.6-0.6c-0.2-0.2-0.3-0.3-0.5-0.5
C25.4,14.2,24.6,13.3,23.8,12.5z"></path>
  </g>

   
    <g class="icon__content icon__content-shine" data-svg-origin="19.850003242492676 19.850001335144043" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px; opacity: 1; visibility: inherit;">
      

<path d="M23.8,12.5c0,0-0.1-0.1-0.1-0.1c-0.1-0.1-0.2-0.1-0.3-0.1c-0.2,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.1,0.2-0.1,0.4
c0,0.1,0,0.3,0.1,0.4c0.1,0.1,0.1,0.1,0.2,0.2l4.3,4.3c0,0,0.1,0.1,0.1,0.1l0.1,0.1L27.4,18c-0.3,0.2-0.5,0.4-0.8,0.6
c-0.3,0.2-0.6,0.3-0.9,0.5l-0.1,0l0,0c0,0-0.1-0.1-0.2-0.2l-2.6-2.7l-0.7-0.7c-0.1-0.1-0.3-0.2-0.4-0.2c-0.2,0-0.5,0.2-0.5,0.4
l0,0c0,0.1,0,0.1,0,0.2c0,0.2,0.1,0.3,0.2,0.4c0.2,0.2,0.3,0.3,0.5,0.5l2.4,2.4c0.1,0.1,0.1,0.1,0.2,0.2l0.1,0.1l-0.1,0
c-0.5,0.1-1.1,0.2-1.6,0.1c-0.7,0-1.4-0.1-2.1-0.2l-0.1,0l0-0.1c0-0.1,0-0.2,0-0.3c-0.1-0.6-0.1-1.3-0.1-1.9c0-0.1,0-0.3,0-0.4
c0-0.4,0.1-0.7,0.1-1.1c0.2-0.9,0.5-1.8,1-2.7c0.6-1,1.5-1.8,2.6-2.3c0.2-0.1,0.3-0.1,0.5-0.2c0.2-0.1,0.3-0.3,0.3-0.5
c0-0.2-0.1-0.3-0.2-0.4l0,0c-0.1-0.1-0.2-0.2-0.4-0.2c-0.1,0-0.2,0-0.2,0c-1.5,0.6-2.7,1.6-3.5,2.9c-0.7,1.2-1.2,2.5-1.3,3.8
c0,0.3,0,0.6,0,1c0,0.5,0,0.9,0.1,1.4c0,0.2,0,0.4,0.1,0.6l0,0.1h-0.1h-0.1H19c-0.4,0-0.9-0.1-1.3-0.1c-0.2,0-0.3,0-0.5,0
c-0.5,0-1.1,0-1.6,0.1c-1.2,0.2-2.4,0.7-3.4,1.5c-1.1,0.8-1.9,1.8-2.4,3.1c-0.1,0.1-0.1,0.3-0.2,0.4l0,0c0,0,0,0.1,0,0.1
c0,0.2,0.1,0.4,0.3,0.5c0.1,0,0.2,0.1,0.3,0.1c0.2,0,0.3-0.1,0.4-0.2c0.1-0.1,0.1-0.2,0.1-0.2c0.2-0.5,0.4-1,0.7-1.4
c0-0.1,0.1-0.1,0.1-0.2l0.1-0.1l0.1,0.1c0.1,0.1,0.1,0.2,0.2,0.2c1.4,1.4,2.8,2.9,4.2,4.3c0,0,0.1,0.1,0.1,0.1
c0.2,0.2,0.5,0.2,0.7,0c0.1-0.1,0.2-0.3,0.2-0.4c0-0.1,0-0.2-0.1-0.3c0-0.1-0.1-0.1-0.2-0.2l-4.3-4.3c0,0-0.1-0.1-0.1-0.2
l-0.1-0.1l0.1-0.1c0.5-0.4,1.1-0.8,1.7-1.1l0.1,0l0,0c0,0,0.1,0.1,0.1,0.1l2.9,3c0.2,0.2,0.4,0.4,0.6,0.6
c0.2,0.2,0.5,0.2,0.7,0.1c0.2-0.1,0.3-0.3,0.3-0.5c0-0.1,0-0.1,0-0.2c0-0.1-0.1-0.2-0.2-0.3c-0.9-1-1.9-1.9-2.8-2.9
c0,0-0.1-0.1-0.1-0.2l-0.1-0.1l0.1,0l0,0c0,0,0,0,0.1,0c0.5-0.1,0.9-0.1,1.4-0.1h0.1c0.7,0,1.4,0.1,2,0.2c0,0,0.1,0,0.1,0
c0,0,0,0,0.1,0.1c0,0,0.1,0.1,0.1,0.1c0.1,0.6,0.1,1.1,0.2,1.7c0,0.1,0,0.3,0,0.4c0,0.4,0,0.8-0.1,1.2c-0.2,1.2-0.6,2.3-1.3,3.3
c-0.7,0.9-1.6,1.7-2.7,2.1c-0.1,0-0.1,0.1-0.2,0.1c-0.2,0.1-0.3,0.3-0.3,0.5c0,0.1,0,0.2,0,0.2c0.1,0.2,0.3,0.3,0.5,0.3
c0.1,0,0.1,0,0.2,0c0.5-0.2,1-0.4,1.4-0.7c0.9-0.6,1.7-1.4,2.2-2.4c0.8-1.3,1.2-2.8,1.2-4.3l0,0c0,0,0-0.1,0-0.1
c0-0.2,0-0.5,0-0.7c0-0.3,0-0.6-0.1-0.8c0-0.2,0-0.4-0.1-0.6l0-0.1l0.1,0c0.2,0,0.4,0,0.6,0.1c0.5,0.1,0.9,0.1,1.4,0.1
c0.2,0,0.4,0,0.5,0c0.7,0,1.4-0.2,2-0.4c1.3-0.4,2.4-1.1,3.3-2c0.7-0.7,1.2-1.6,1.6-2.6l0,0l0,0c0-0.1,0-0.2,0.1-0.2
c0,0,0-0.1,0-0.1c0-0.1-0.1-0.2-0.2-0.3c-0.1-0.1-0.2-0.1-0.3-0.2c0,0-0.1,0-0.1,0c-0.1,0-0.2,0-0.3,0.1
c-0.1,0.1-0.2,0.2-0.2,0.3c0,0,0,0.1,0,0.1c-0.2,0.5-0.4,0.9-0.7,1.4c0,0-0.1,0.1-0.1,0.1l-0.1,0.1L28.2,17
c0-0.1-0.1-0.1-0.1-0.2c-0.3-0.3-0.5-0.5-0.8-0.8c-0.2-0.2-0.4-0.4-0.6-0.6c-0.2-0.2-0.3-0.3-0.5-0.5
C25.4,14.2,24.6,13.3,23.8,12.5z"></path>
    </g>

    <g class="icon__content icon__content-shine-permanent" data-svg-origin="19.850003242492676 19.850001335144043" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px; opacity: 1; visibility: inherit;">
      

<path d="M23.8,12.5c0,0-0.1-0.1-0.1-0.1c-0.1-0.1-0.2-0.1-0.3-0.1c-0.2,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.1,0.2-0.1,0.4
c0,0.1,0,0.3,0.1,0.4c0.1,0.1,0.1,0.1,0.2,0.2l4.3,4.3c0,0,0.1,0.1,0.1,0.1l0.1,0.1L27.4,18c-0.3,0.2-0.5,0.4-0.8,0.6
c-0.3,0.2-0.6,0.3-0.9,0.5l-0.1,0l0,0c0,0-0.1-0.1-0.2-0.2l-2.6-2.7l-0.7-0.7c-0.1-0.1-0.3-0.2-0.4-0.2c-0.2,0-0.5,0.2-0.5,0.4
l0,0c0,0.1,0,0.1,0,0.2c0,0.2,0.1,0.3,0.2,0.4c0.2,0.2,0.3,0.3,0.5,0.5l2.4,2.4c0.1,0.1,0.1,0.1,0.2,0.2l0.1,0.1l-0.1,0
c-0.5,0.1-1.1,0.2-1.6,0.1c-0.7,0-1.4-0.1-2.1-0.2l-0.1,0l0-0.1c0-0.1,0-0.2,0-0.3c-0.1-0.6-0.1-1.3-0.1-1.9c0-0.1,0-0.3,0-0.4
c0-0.4,0.1-0.7,0.1-1.1c0.2-0.9,0.5-1.8,1-2.7c0.6-1,1.5-1.8,2.6-2.3c0.2-0.1,0.3-0.1,0.5-0.2c0.2-0.1,0.3-0.3,0.3-0.5
c0-0.2-0.1-0.3-0.2-0.4l0,0c-0.1-0.1-0.2-0.2-0.4-0.2c-0.1,0-0.2,0-0.2,0c-1.5,0.6-2.7,1.6-3.5,2.9c-0.7,1.2-1.2,2.5-1.3,3.8
c0,0.3,0,0.6,0,1c0,0.5,0,0.9,0.1,1.4c0,0.2,0,0.4,0.1,0.6l0,0.1h-0.1h-0.1H19c-0.4,0-0.9-0.1-1.3-0.1c-0.2,0-0.3,0-0.5,0
c-0.5,0-1.1,0-1.6,0.1c-1.2,0.2-2.4,0.7-3.4,1.5c-1.1,0.8-1.9,1.8-2.4,3.1c-0.1,0.1-0.1,0.3-0.2,0.4l0,0c0,0,0,0.1,0,0.1
c0,0.2,0.1,0.4,0.3,0.5c0.1,0,0.2,0.1,0.3,0.1c0.2,0,0.3-0.1,0.4-0.2c0.1-0.1,0.1-0.2,0.1-0.2c0.2-0.5,0.4-1,0.7-1.4
c0-0.1,0.1-0.1,0.1-0.2l0.1-0.1l0.1,0.1c0.1,0.1,0.1,0.2,0.2,0.2c1.4,1.4,2.8,2.9,4.2,4.3c0,0,0.1,0.1,0.1,0.1
c0.2,0.2,0.5,0.2,0.7,0c0.1-0.1,0.2-0.3,0.2-0.4c0-0.1,0-0.2-0.1-0.3c0-0.1-0.1-0.1-0.2-0.2l-4.3-4.3c0,0-0.1-0.1-0.1-0.2
l-0.1-0.1l0.1-0.1c0.5-0.4,1.1-0.8,1.7-1.1l0.1,0l0,0c0,0,0.1,0.1,0.1,0.1l2.9,3c0.2,0.2,0.4,0.4,0.6,0.6
c0.2,0.2,0.5,0.2,0.7,0.1c0.2-0.1,0.3-0.3,0.3-0.5c0-0.1,0-0.1,0-0.2c0-0.1-0.1-0.2-0.2-0.3c-0.9-1-1.9-1.9-2.8-2.9
c0,0-0.1-0.1-0.1-0.2l-0.1-0.1l0.1,0l0,0c0,0,0,0,0.1,0c0.5-0.1,0.9-0.1,1.4-0.1h0.1c0.7,0,1.4,0.1,2,0.2c0,0,0.1,0,0.1,0
c0,0,0,0,0.1,0.1c0,0,0.1,0.1,0.1,0.1c0.1,0.6,0.1,1.1,0.2,1.7c0,0.1,0,0.3,0,0.4c0,0.4,0,0.8-0.1,1.2c-0.2,1.2-0.6,2.3-1.3,3.3
c-0.7,0.9-1.6,1.7-2.7,2.1c-0.1,0-0.1,0.1-0.2,0.1c-0.2,0.1-0.3,0.3-0.3,0.5c0,0.1,0,0.2,0,0.2c0.1,0.2,0.3,0.3,0.5,0.3
c0.1,0,0.1,0,0.2,0c0.5-0.2,1-0.4,1.4-0.7c0.9-0.6,1.7-1.4,2.2-2.4c0.8-1.3,1.2-2.8,1.2-4.3l0,0c0,0,0-0.1,0-0.1
c0-0.2,0-0.5,0-0.7c0-0.3,0-0.6-0.1-0.8c0-0.2,0-0.4-0.1-0.6l0-0.1l0.1,0c0.2,0,0.4,0,0.6,0.1c0.5,0.1,0.9,0.1,1.4,0.1
c0.2,0,0.4,0,0.5,0c0.7,0,1.4-0.2,2-0.4c1.3-0.4,2.4-1.1,3.3-2c0.7-0.7,1.2-1.6,1.6-2.6l0,0l0,0c0-0.1,0-0.2,0.1-0.2
c0,0,0-0.1,0-0.1c0-0.1-0.1-0.2-0.2-0.3c-0.1-0.1-0.2-0.1-0.3-0.2c0,0-0.1,0-0.1,0c-0.1,0-0.2,0-0.3,0.1
c-0.1,0.1-0.2,0.2-0.2,0.3c0,0,0,0.1,0,0.1c-0.2,0.5-0.4,0.9-0.7,1.4c0,0-0.1,0.1-0.1,0.1l-0.1,0.1L28.2,17
c0-0.1-0.1-0.1-0.1-0.2c-0.3-0.3-0.5-0.5-0.8-0.8c-0.2-0.2-0.4-0.4-0.6-0.6c-0.2-0.2-0.3-0.3-0.5-0.5
C25.4,14.2,24.6,13.3,23.8,12.5z"></path>
    </g>
  
</svg>

    </div>
  </button> 

  

  <button class="landing__sector-link visible" data-target="engineering" style="--icon-color: #9f5ef1; transform: translateX(255.72px) translateY(349.821px) scale(1);" data-animation-offset="2" data-audio-play="button" data-message="Click here to enter engineering sector">
    <div class="landing__sector-link_content icon__hover-trigger" data-animation="icon">
      
      
      
      <h3 data-animation="text"><div style="position:relative;display:inline-block;" class="animation__text-word">
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">b</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">r</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">e</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">a</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">k</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">t</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">h</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">r</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">o</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">u</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">g</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">h</div></div></h3>
      <h2 data-animation="text"><div style="position:relative;display:inline-block;" class="animation__text-word">
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">c</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">o</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">m</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">p</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">u</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">t</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">a</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">t</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">i</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">o</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">n</div>
          </div> <div style="position:relative;display:inline-block;" class="animation__text-word"><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">&amp;</div></div> <div style="position:relative;display:inline-block;" class="animation__text-word"><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">e</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">n</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">g</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">i</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">n</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">e</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">e</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">r</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">i</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">n</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">g</div></div></h2>
      
      
      
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke" style="opacity: 1; visibility: inherit;"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content" data-svg-origin="20.037497520446777 20.149998664855957" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px; opacity: 1; visibility: inherit;">
    

<path d="M30.8,19.5c-0.1-0.3-0.3-0.5-0.5-0.7c-0.2-0.2-0.4-0.4-0.7-0.5c-0.5-0.3-1.1-0.5-1.7-0.7
  c-0.8-0.3-1.6-0.4-2.5-0.6l0.1-0.2c0.3-0.7,0.6-1.5,0.8-2.2c0.2-0.6,0.3-1.2,0.3-1.8c0-0.3,0-0.7-0.2-1c-0.1-0.2-0.1-0.3-0.2-0.4
  c-0.1-0.1-0.2-0.2-0.4-0.3c-0.1-0.1-0.3-0.1-0.4-0.2c-0.1,0-0.3-0.1-0.4-0.1c-0.3,0-0.6,0.1-0.8,0.2c-0.6,0.2-1.1,0.5-1.6,0.9
  c-0.8,0.6-1.7,1.5-2.7,2.6c-0.5-0.5-1-1-1.4-1.5c-0.6-0.6-1.3-1.1-2-1.6c-0.3-0.2-0.6-0.3-0.9-0.4c-0.3-0.1-0.6-0.2-0.8-0.2
  c-0.1,0-0.3,0-0.4,0.1c-0.1,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.3,0.2-0.4,0.3c-0.1,0.2-0.2,0.4-0.3,0.7c-0.1,0.3-0.1,0.5-0.1,0.8
  c0,0.6,0.1,1.2,0.3,1.8c0.2,0.9,0.5,1.7,0.9,2.5c-0.4,0.1-0.8,0.1-1.1,0.2c-0.5,0.1-1.1,0.3-1.6,0.5c-0.7,0.3-1.3,0.6-1.8,0.9
  c-0.2,0.2-0.4,0.4-0.5,0.6c-0.1,0.2-0.2,0.5-0.2,0.7c0,0.2,0,0.3,0.1,0.5c0.1,0.3,0.3,0.5,0.5,0.7c0.2,0.2,0.4,0.4,0.7,0.5
  c0.5,0.3,1.1,0.5,1.7,0.7c0.8,0.2,1.5,0.4,2.3,0.6c-0.1,0.1-0.1,0.3-0.2,0.4c-0.3,0.7-0.6,1.5-0.8,2.2c-0.2,0.6-0.3,1.2-0.3,1.8
  c0,0.3,0,0.7,0.2,1c0.1,0.2,0.1,0.3,0.2,0.4c0.1,0.1,0.2,0.2,0.4,0.3l0,0c0.1,0.1,0.3,0.1,0.4,0.2c0.1,0,0.3,0.1,0.4,0.1
  c0.3,0,0.6-0.1,0.8-0.2c0.6-0.2,1.1-0.5,1.6-0.9c0.8-0.6,1.7-1.5,2.7-2.6c0.5,0.5,1,1,1.4,1.5c0.6,0.6,1.3,1.1,2,1.6
  c0.3,0.2,0.6,0.3,0.9,0.4c0.3,0.1,0.6,0.2,0.8,0.2c0.1,0,0.3,0,0.4-0.1c0.1,0,0.3-0.1,0.4-0.2l-0.3-0.4l0.3,0.4
  c0.1-0.1,0.3-0.2,0.4-0.3c0.1-0.2,0.2-0.4,0.3-0.7c0.1-0.3,0.1-0.5,0.1-0.8c0-0.6-0.1-1.2-0.3-1.8c-0.2-0.9-0.5-1.7-0.9-2.6
  c0.5-0.1,0.9-0.2,1.3-0.3c0.5-0.1,1.1-0.3,1.6-0.5c0.7-0.3,1.3-0.6,1.8-0.9c0.2-0.2,0.4-0.4,0.5-0.6c0.1-0.2,0.2-0.5,0.2-0.8
  C30.9,19.8,30.9,19.6,30.8,19.5z M22,13.5c0.6-0.5,1.2-1,1.8-1.4c0.2-0.1,0.5-0.3,0.7-0.4c0.2-0.1,0.3-0.1,0.5-0.1
  c0.1,0,0.1,0,0.2,0c0,0,0.1,0,0.1,0.1c0,0,0.1,0.1,0.1,0.1c0.1,0.1,0.1,0.2,0.1,0.3c0,0.2,0.1,0.4,0.1,0.6c0,0.5-0.1,1.1-0.2,1.6
  c-0.2,0.9-0.5,1.7-0.9,2.6l-0.1,0c-0.8-0.1-1.8-0.2-2.7-0.2c-0.4-0.5-0.8-1.1-1.2-1.5C21,14.4,21.5,13.9,22,13.5z M22,21.4
  c-0.2,0.4-0.5,0.7-0.7,1.1c-0.4,0-0.8,0-1.3,0c-0.5,0-1,0-1.5,0c-0.2-0.3-0.5-0.7-0.7-1.1c-0.3-0.5-0.6-0.9-0.9-1.4
  c0.3-0.5,0.5-0.9,0.8-1.4c0.3-0.4,0.5-0.8,0.8-1.2c0.5,0,0.9,0,1.4,0c0.4,0,0.8,0,1.2,0c0.3,0.4,0.5,0.8,0.8,1.2
  c0.3,0.5,0.6,0.9,0.8,1.4C22.6,20.5,22.3,20.9,22,21.4L22,21.4z M23.4,20.9c0.2,0.4,0.5,0.9,0.7,1.3c-0.5,0.1-1,0.1-1.6,0.2
  c0.1-0.2,0.2-0.3,0.3-0.5C23,21.6,23.2,21.2,23.4,20.9L23.4,20.9z M20.6,23.4c-0.2,0.3-0.5,0.6-0.7,0.9c-0.2-0.3-0.5-0.6-0.7-0.9
  c0.3,0,0.5,0,0.8,0C20.2,23.4,20.4,23.4,20.6,23.4L20.6,23.4z M17.3,22.4c-0.5,0-0.9-0.1-1.3-0.1l-0.2,0c0.2-0.4,0.4-0.8,0.7-1.3
  c0.2,0.3,0.4,0.6,0.6,0.9C17.1,22,17.2,22.2,17.3,22.4z M16.4,19.1c-0.3-0.5-0.5-0.9-0.7-1.4h0c0.5-0.1,1.1-0.1,1.7-0.2
  c-0.1,0.2-0.3,0.4-0.4,0.6C16.8,18.4,16.6,18.8,16.4,19.1L16.4,19.1z M19.3,16.5c0.2-0.3,0.4-0.5,0.6-0.8
  c0.2,0.3,0.4,0.5,0.6,0.8c-0.2,0-0.3,0-0.5,0C19.8,16.5,19.5,16.5,19.3,16.5L19.3,16.5z M22.8,18.1c-0.1-0.2-0.3-0.4-0.4-0.6
  c0.6,0,1.1,0.1,1.6,0.2l0.1,0c-0.2,0.5-0.5,0.9-0.7,1.4C23.2,18.8,23,18.4,22.8,18.1L22.8,18.1z M15.1,16.3
  c-0.3-0.7-0.5-1.4-0.7-2.1c-0.1-0.5-0.2-1.1-0.2-1.6c0-0.2,0-0.5,0.1-0.7c0-0.1,0.1-0.1,0.1-0.2c0,0,0.1-0.1,0.1-0.1
  c0,0,0.1,0,0.1-0.1c0.1,0,0.1,0,0.2,0c0.2,0,0.4,0,0.5,0.1c0.5,0.2,0.9,0.5,1.4,0.8c0.8,0.6,1.7,1.4,2.6,2.5l0,0.1
  c-0.4,0.5-0.8,1-1.2,1.6c-0.8,0-1.5,0.1-2.2,0.2c-0.2,0-0.4,0-0.6,0.1C15.2,16.7,15.2,16.5,15.1,16.3z M13.5,21.8
  c-0.5-0.1-1-0.3-1.5-0.4c-0.7-0.2-1.2-0.5-1.5-0.8c-0.1-0.1-0.2-0.2-0.3-0.4C10.1,20.1,10,20,10,19.9c0-0.1,0-0.1,0-0.1
  c0.1-0.1,0.1-0.3,0.3-0.4c0.2-0.1,0.3-0.3,0.5-0.4c0.5-0.3,1-0.5,1.5-0.6c0.8-0.2,1.6-0.4,2.4-0.6l0,0.1c0.3,0.7,0.7,1.4,1.1,2.1
  c-0.4,0.7-0.8,1.4-1.1,2.1C14.3,22,13.9,21.9,13.5,21.8z M17.8,26.5c-0.6,0.5-1.2,1-1.8,1.4c-0.2,0.1-0.5,0.3-0.7,0.4
  c-0.2,0.1-0.3,0.1-0.5,0.1c-0.1,0-0.1,0-0.2,0c0,0-0.1,0-0.1-0.1l-0.3,0.4l0.3-0.4c0,0-0.1-0.1-0.1-0.1c-0.1-0.1-0.1-0.2-0.1-0.3
  c0-0.2-0.1-0.4-0.1-0.6c0-0.5,0.1-1.1,0.2-1.6c0.2-0.9,0.6-1.8,1-2.7l0.3,0c0.8,0.1,1.6,0.2,2.4,0.2c0.4,0.6,0.9,1.1,1.3,1.7
  C18.8,25.6,18.3,26.1,17.8,26.5z M24.7,23.7c0.3,0.7,0.5,1.4,0.7,2.1c0.1,0.5,0.2,1.1,0.2,1.6c0,0.2,0,0.5-0.1,0.7
  c0,0.1-0.1,0.1-0.1,0.2c0,0-0.1,0.1-0.1,0.1c0,0-0.1,0-0.1,0.1c-0.1,0-0.1,0-0.2,0c-0.2,0-0.4,0-0.5-0.1
  c-0.5-0.2-0.9-0.5-1.4-0.8c-0.8-0.6-1.7-1.4-2.6-2.5l0-0.1c0.4-0.5,0.9-1.1,1.3-1.7c0.8,0,1.6-0.1,2.3-0.2c0.1,0,0.2,0,0.3,0
  C24.5,23.3,24.6,23.5,24.7,23.7L24.7,23.7z M29.9,20.1c-0.1,0.1-0.1,0.3-0.3,0.4c-0.2,0.1-0.3,0.3-0.5,0.4
  c-0.5,0.3-1,0.5-1.5,0.6c-0.9,0.3-1.8,0.5-2.6,0.6c0,0,0,0,0,0c-0.3-0.7-0.7-1.4-1.1-2.1c0.4-0.8,0.8-1.5,1.1-2.2
  c0.5,0.1,1,0.2,1.5,0.3c0.5,0.1,1,0.3,1.5,0.4c0.7,0.2,1.2,0.5,1.5,0.8c0.1,0.1,0.2,0.2,0.3,0.4c0.1,0.1,0.1,0.2,0.1,0.3
  C30,20,30,20.1,29.9,20.1L29.9,20.1z"></path>
<circle cx="20" cy="19.9" r="1.3"></circle>
  </g>

   
    <g class="icon__content icon__content-shine" data-svg-origin="20.037497520446777 20.149998664855957" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px; opacity: 1; visibility: inherit;">
      

<path d="M30.8,19.5c-0.1-0.3-0.3-0.5-0.5-0.7c-0.2-0.2-0.4-0.4-0.7-0.5c-0.5-0.3-1.1-0.5-1.7-0.7
  c-0.8-0.3-1.6-0.4-2.5-0.6l0.1-0.2c0.3-0.7,0.6-1.5,0.8-2.2c0.2-0.6,0.3-1.2,0.3-1.8c0-0.3,0-0.7-0.2-1c-0.1-0.2-0.1-0.3-0.2-0.4
  c-0.1-0.1-0.2-0.2-0.4-0.3c-0.1-0.1-0.3-0.1-0.4-0.2c-0.1,0-0.3-0.1-0.4-0.1c-0.3,0-0.6,0.1-0.8,0.2c-0.6,0.2-1.1,0.5-1.6,0.9
  c-0.8,0.6-1.7,1.5-2.7,2.6c-0.5-0.5-1-1-1.4-1.5c-0.6-0.6-1.3-1.1-2-1.6c-0.3-0.2-0.6-0.3-0.9-0.4c-0.3-0.1-0.6-0.2-0.8-0.2
  c-0.1,0-0.3,0-0.4,0.1c-0.1,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.3,0.2-0.4,0.3c-0.1,0.2-0.2,0.4-0.3,0.7c-0.1,0.3-0.1,0.5-0.1,0.8
  c0,0.6,0.1,1.2,0.3,1.8c0.2,0.9,0.5,1.7,0.9,2.5c-0.4,0.1-0.8,0.1-1.1,0.2c-0.5,0.1-1.1,0.3-1.6,0.5c-0.7,0.3-1.3,0.6-1.8,0.9
  c-0.2,0.2-0.4,0.4-0.5,0.6c-0.1,0.2-0.2,0.5-0.2,0.7c0,0.2,0,0.3,0.1,0.5c0.1,0.3,0.3,0.5,0.5,0.7c0.2,0.2,0.4,0.4,0.7,0.5
  c0.5,0.3,1.1,0.5,1.7,0.7c0.8,0.2,1.5,0.4,2.3,0.6c-0.1,0.1-0.1,0.3-0.2,0.4c-0.3,0.7-0.6,1.5-0.8,2.2c-0.2,0.6-0.3,1.2-0.3,1.8
  c0,0.3,0,0.7,0.2,1c0.1,0.2,0.1,0.3,0.2,0.4c0.1,0.1,0.2,0.2,0.4,0.3l0,0c0.1,0.1,0.3,0.1,0.4,0.2c0.1,0,0.3,0.1,0.4,0.1
  c0.3,0,0.6-0.1,0.8-0.2c0.6-0.2,1.1-0.5,1.6-0.9c0.8-0.6,1.7-1.5,2.7-2.6c0.5,0.5,1,1,1.4,1.5c0.6,0.6,1.3,1.1,2,1.6
  c0.3,0.2,0.6,0.3,0.9,0.4c0.3,0.1,0.6,0.2,0.8,0.2c0.1,0,0.3,0,0.4-0.1c0.1,0,0.3-0.1,0.4-0.2l-0.3-0.4l0.3,0.4
  c0.1-0.1,0.3-0.2,0.4-0.3c0.1-0.2,0.2-0.4,0.3-0.7c0.1-0.3,0.1-0.5,0.1-0.8c0-0.6-0.1-1.2-0.3-1.8c-0.2-0.9-0.5-1.7-0.9-2.6
  c0.5-0.1,0.9-0.2,1.3-0.3c0.5-0.1,1.1-0.3,1.6-0.5c0.7-0.3,1.3-0.6,1.8-0.9c0.2-0.2,0.4-0.4,0.5-0.6c0.1-0.2,0.2-0.5,0.2-0.8
  C30.9,19.8,30.9,19.6,30.8,19.5z M22,13.5c0.6-0.5,1.2-1,1.8-1.4c0.2-0.1,0.5-0.3,0.7-0.4c0.2-0.1,0.3-0.1,0.5-0.1
  c0.1,0,0.1,0,0.2,0c0,0,0.1,0,0.1,0.1c0,0,0.1,0.1,0.1,0.1c0.1,0.1,0.1,0.2,0.1,0.3c0,0.2,0.1,0.4,0.1,0.6c0,0.5-0.1,1.1-0.2,1.6
  c-0.2,0.9-0.5,1.7-0.9,2.6l-0.1,0c-0.8-0.1-1.8-0.2-2.7-0.2c-0.4-0.5-0.8-1.1-1.2-1.5C21,14.4,21.5,13.9,22,13.5z M22,21.4
  c-0.2,0.4-0.5,0.7-0.7,1.1c-0.4,0-0.8,0-1.3,0c-0.5,0-1,0-1.5,0c-0.2-0.3-0.5-0.7-0.7-1.1c-0.3-0.5-0.6-0.9-0.9-1.4
  c0.3-0.5,0.5-0.9,0.8-1.4c0.3-0.4,0.5-0.8,0.8-1.2c0.5,0,0.9,0,1.4,0c0.4,0,0.8,0,1.2,0c0.3,0.4,0.5,0.8,0.8,1.2
  c0.3,0.5,0.6,0.9,0.8,1.4C22.6,20.5,22.3,20.9,22,21.4L22,21.4z M23.4,20.9c0.2,0.4,0.5,0.9,0.7,1.3c-0.5,0.1-1,0.1-1.6,0.2
  c0.1-0.2,0.2-0.3,0.3-0.5C23,21.6,23.2,21.2,23.4,20.9L23.4,20.9z M20.6,23.4c-0.2,0.3-0.5,0.6-0.7,0.9c-0.2-0.3-0.5-0.6-0.7-0.9
  c0.3,0,0.5,0,0.8,0C20.2,23.4,20.4,23.4,20.6,23.4L20.6,23.4z M17.3,22.4c-0.5,0-0.9-0.1-1.3-0.1l-0.2,0c0.2-0.4,0.4-0.8,0.7-1.3
  c0.2,0.3,0.4,0.6,0.6,0.9C17.1,22,17.2,22.2,17.3,22.4z M16.4,19.1c-0.3-0.5-0.5-0.9-0.7-1.4h0c0.5-0.1,1.1-0.1,1.7-0.2
  c-0.1,0.2-0.3,0.4-0.4,0.6C16.8,18.4,16.6,18.8,16.4,19.1L16.4,19.1z M19.3,16.5c0.2-0.3,0.4-0.5,0.6-0.8
  c0.2,0.3,0.4,0.5,0.6,0.8c-0.2,0-0.3,0-0.5,0C19.8,16.5,19.5,16.5,19.3,16.5L19.3,16.5z M22.8,18.1c-0.1-0.2-0.3-0.4-0.4-0.6
  c0.6,0,1.1,0.1,1.6,0.2l0.1,0c-0.2,0.5-0.5,0.9-0.7,1.4C23.2,18.8,23,18.4,22.8,18.1L22.8,18.1z M15.1,16.3
  c-0.3-0.7-0.5-1.4-0.7-2.1c-0.1-0.5-0.2-1.1-0.2-1.6c0-0.2,0-0.5,0.1-0.7c0-0.1,0.1-0.1,0.1-0.2c0,0,0.1-0.1,0.1-0.1
  c0,0,0.1,0,0.1-0.1c0.1,0,0.1,0,0.2,0c0.2,0,0.4,0,0.5,0.1c0.5,0.2,0.9,0.5,1.4,0.8c0.8,0.6,1.7,1.4,2.6,2.5l0,0.1
  c-0.4,0.5-0.8,1-1.2,1.6c-0.8,0-1.5,0.1-2.2,0.2c-0.2,0-0.4,0-0.6,0.1C15.2,16.7,15.2,16.5,15.1,16.3z M13.5,21.8
  c-0.5-0.1-1-0.3-1.5-0.4c-0.7-0.2-1.2-0.5-1.5-0.8c-0.1-0.1-0.2-0.2-0.3-0.4C10.1,20.1,10,20,10,19.9c0-0.1,0-0.1,0-0.1
  c0.1-0.1,0.1-0.3,0.3-0.4c0.2-0.1,0.3-0.3,0.5-0.4c0.5-0.3,1-0.5,1.5-0.6c0.8-0.2,1.6-0.4,2.4-0.6l0,0.1c0.3,0.7,0.7,1.4,1.1,2.1
  c-0.4,0.7-0.8,1.4-1.1,2.1C14.3,22,13.9,21.9,13.5,21.8z M17.8,26.5c-0.6,0.5-1.2,1-1.8,1.4c-0.2,0.1-0.5,0.3-0.7,0.4
  c-0.2,0.1-0.3,0.1-0.5,0.1c-0.1,0-0.1,0-0.2,0c0,0-0.1,0-0.1-0.1l-0.3,0.4l0.3-0.4c0,0-0.1-0.1-0.1-0.1c-0.1-0.1-0.1-0.2-0.1-0.3
  c0-0.2-0.1-0.4-0.1-0.6c0-0.5,0.1-1.1,0.2-1.6c0.2-0.9,0.6-1.8,1-2.7l0.3,0c0.8,0.1,1.6,0.2,2.4,0.2c0.4,0.6,0.9,1.1,1.3,1.7
  C18.8,25.6,18.3,26.1,17.8,26.5z M24.7,23.7c0.3,0.7,0.5,1.4,0.7,2.1c0.1,0.5,0.2,1.1,0.2,1.6c0,0.2,0,0.5-0.1,0.7
  c0,0.1-0.1,0.1-0.1,0.2c0,0-0.1,0.1-0.1,0.1c0,0-0.1,0-0.1,0.1c-0.1,0-0.1,0-0.2,0c-0.2,0-0.4,0-0.5-0.1
  c-0.5-0.2-0.9-0.5-1.4-0.8c-0.8-0.6-1.7-1.4-2.6-2.5l0-0.1c0.4-0.5,0.9-1.1,1.3-1.7c0.8,0,1.6-0.1,2.3-0.2c0.1,0,0.2,0,0.3,0
  C24.5,23.3,24.6,23.5,24.7,23.7L24.7,23.7z M29.9,20.1c-0.1,0.1-0.1,0.3-0.3,0.4c-0.2,0.1-0.3,0.3-0.5,0.4
  c-0.5,0.3-1,0.5-1.5,0.6c-0.9,0.3-1.8,0.5-2.6,0.6c0,0,0,0,0,0c-0.3-0.7-0.7-1.4-1.1-2.1c0.4-0.8,0.8-1.5,1.1-2.2
  c0.5,0.1,1,0.2,1.5,0.3c0.5,0.1,1,0.3,1.5,0.4c0.7,0.2,1.2,0.5,1.5,0.8c0.1,0.1,0.2,0.2,0.3,0.4c0.1,0.1,0.1,0.2,0.1,0.3
  C30,20,30,20.1,29.9,20.1L29.9,20.1z"></path>
<circle cx="20" cy="19.9" r="1.3"></circle>
    </g>

    <g class="icon__content icon__content-shine-permanent" data-svg-origin="20.037497520446777 20.149998664855957" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px; opacity: 1; visibility: inherit;">
      

<path d="M30.8,19.5c-0.1-0.3-0.3-0.5-0.5-0.7c-0.2-0.2-0.4-0.4-0.7-0.5c-0.5-0.3-1.1-0.5-1.7-0.7
  c-0.8-0.3-1.6-0.4-2.5-0.6l0.1-0.2c0.3-0.7,0.6-1.5,0.8-2.2c0.2-0.6,0.3-1.2,0.3-1.8c0-0.3,0-0.7-0.2-1c-0.1-0.2-0.1-0.3-0.2-0.4
  c-0.1-0.1-0.2-0.2-0.4-0.3c-0.1-0.1-0.3-0.1-0.4-0.2c-0.1,0-0.3-0.1-0.4-0.1c-0.3,0-0.6,0.1-0.8,0.2c-0.6,0.2-1.1,0.5-1.6,0.9
  c-0.8,0.6-1.7,1.5-2.7,2.6c-0.5-0.5-1-1-1.4-1.5c-0.6-0.6-1.3-1.1-2-1.6c-0.3-0.2-0.6-0.3-0.9-0.4c-0.3-0.1-0.6-0.2-0.8-0.2
  c-0.1,0-0.3,0-0.4,0.1c-0.1,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.3,0.2-0.4,0.3c-0.1,0.2-0.2,0.4-0.3,0.7c-0.1,0.3-0.1,0.5-0.1,0.8
  c0,0.6,0.1,1.2,0.3,1.8c0.2,0.9,0.5,1.7,0.9,2.5c-0.4,0.1-0.8,0.1-1.1,0.2c-0.5,0.1-1.1,0.3-1.6,0.5c-0.7,0.3-1.3,0.6-1.8,0.9
  c-0.2,0.2-0.4,0.4-0.5,0.6c-0.1,0.2-0.2,0.5-0.2,0.7c0,0.2,0,0.3,0.1,0.5c0.1,0.3,0.3,0.5,0.5,0.7c0.2,0.2,0.4,0.4,0.7,0.5
  c0.5,0.3,1.1,0.5,1.7,0.7c0.8,0.2,1.5,0.4,2.3,0.6c-0.1,0.1-0.1,0.3-0.2,0.4c-0.3,0.7-0.6,1.5-0.8,2.2c-0.2,0.6-0.3,1.2-0.3,1.8
  c0,0.3,0,0.7,0.2,1c0.1,0.2,0.1,0.3,0.2,0.4c0.1,0.1,0.2,0.2,0.4,0.3l0,0c0.1,0.1,0.3,0.1,0.4,0.2c0.1,0,0.3,0.1,0.4,0.1
  c0.3,0,0.6-0.1,0.8-0.2c0.6-0.2,1.1-0.5,1.6-0.9c0.8-0.6,1.7-1.5,2.7-2.6c0.5,0.5,1,1,1.4,1.5c0.6,0.6,1.3,1.1,2,1.6
  c0.3,0.2,0.6,0.3,0.9,0.4c0.3,0.1,0.6,0.2,0.8,0.2c0.1,0,0.3,0,0.4-0.1c0.1,0,0.3-0.1,0.4-0.2l-0.3-0.4l0.3,0.4
  c0.1-0.1,0.3-0.2,0.4-0.3c0.1-0.2,0.2-0.4,0.3-0.7c0.1-0.3,0.1-0.5,0.1-0.8c0-0.6-0.1-1.2-0.3-1.8c-0.2-0.9-0.5-1.7-0.9-2.6
  c0.5-0.1,0.9-0.2,1.3-0.3c0.5-0.1,1.1-0.3,1.6-0.5c0.7-0.3,1.3-0.6,1.8-0.9c0.2-0.2,0.4-0.4,0.5-0.6c0.1-0.2,0.2-0.5,0.2-0.8
  C30.9,19.8,30.9,19.6,30.8,19.5z M22,13.5c0.6-0.5,1.2-1,1.8-1.4c0.2-0.1,0.5-0.3,0.7-0.4c0.2-0.1,0.3-0.1,0.5-0.1
  c0.1,0,0.1,0,0.2,0c0,0,0.1,0,0.1,0.1c0,0,0.1,0.1,0.1,0.1c0.1,0.1,0.1,0.2,0.1,0.3c0,0.2,0.1,0.4,0.1,0.6c0,0.5-0.1,1.1-0.2,1.6
  c-0.2,0.9-0.5,1.7-0.9,2.6l-0.1,0c-0.8-0.1-1.8-0.2-2.7-0.2c-0.4-0.5-0.8-1.1-1.2-1.5C21,14.4,21.5,13.9,22,13.5z M22,21.4
  c-0.2,0.4-0.5,0.7-0.7,1.1c-0.4,0-0.8,0-1.3,0c-0.5,0-1,0-1.5,0c-0.2-0.3-0.5-0.7-0.7-1.1c-0.3-0.5-0.6-0.9-0.9-1.4
  c0.3-0.5,0.5-0.9,0.8-1.4c0.3-0.4,0.5-0.8,0.8-1.2c0.5,0,0.9,0,1.4,0c0.4,0,0.8,0,1.2,0c0.3,0.4,0.5,0.8,0.8,1.2
  c0.3,0.5,0.6,0.9,0.8,1.4C22.6,20.5,22.3,20.9,22,21.4L22,21.4z M23.4,20.9c0.2,0.4,0.5,0.9,0.7,1.3c-0.5,0.1-1,0.1-1.6,0.2
  c0.1-0.2,0.2-0.3,0.3-0.5C23,21.6,23.2,21.2,23.4,20.9L23.4,20.9z M20.6,23.4c-0.2,0.3-0.5,0.6-0.7,0.9c-0.2-0.3-0.5-0.6-0.7-0.9
  c0.3,0,0.5,0,0.8,0C20.2,23.4,20.4,23.4,20.6,23.4L20.6,23.4z M17.3,22.4c-0.5,0-0.9-0.1-1.3-0.1l-0.2,0c0.2-0.4,0.4-0.8,0.7-1.3
  c0.2,0.3,0.4,0.6,0.6,0.9C17.1,22,17.2,22.2,17.3,22.4z M16.4,19.1c-0.3-0.5-0.5-0.9-0.7-1.4h0c0.5-0.1,1.1-0.1,1.7-0.2
  c-0.1,0.2-0.3,0.4-0.4,0.6C16.8,18.4,16.6,18.8,16.4,19.1L16.4,19.1z M19.3,16.5c0.2-0.3,0.4-0.5,0.6-0.8
  c0.2,0.3,0.4,0.5,0.6,0.8c-0.2,0-0.3,0-0.5,0C19.8,16.5,19.5,16.5,19.3,16.5L19.3,16.5z M22.8,18.1c-0.1-0.2-0.3-0.4-0.4-0.6
  c0.6,0,1.1,0.1,1.6,0.2l0.1,0c-0.2,0.5-0.5,0.9-0.7,1.4C23.2,18.8,23,18.4,22.8,18.1L22.8,18.1z M15.1,16.3
  c-0.3-0.7-0.5-1.4-0.7-2.1c-0.1-0.5-0.2-1.1-0.2-1.6c0-0.2,0-0.5,0.1-0.7c0-0.1,0.1-0.1,0.1-0.2c0,0,0.1-0.1,0.1-0.1
  c0,0,0.1,0,0.1-0.1c0.1,0,0.1,0,0.2,0c0.2,0,0.4,0,0.5,0.1c0.5,0.2,0.9,0.5,1.4,0.8c0.8,0.6,1.7,1.4,2.6,2.5l0,0.1
  c-0.4,0.5-0.8,1-1.2,1.6c-0.8,0-1.5,0.1-2.2,0.2c-0.2,0-0.4,0-0.6,0.1C15.2,16.7,15.2,16.5,15.1,16.3z M13.5,21.8
  c-0.5-0.1-1-0.3-1.5-0.4c-0.7-0.2-1.2-0.5-1.5-0.8c-0.1-0.1-0.2-0.2-0.3-0.4C10.1,20.1,10,20,10,19.9c0-0.1,0-0.1,0-0.1
  c0.1-0.1,0.1-0.3,0.3-0.4c0.2-0.1,0.3-0.3,0.5-0.4c0.5-0.3,1-0.5,1.5-0.6c0.8-0.2,1.6-0.4,2.4-0.6l0,0.1c0.3,0.7,0.7,1.4,1.1,2.1
  c-0.4,0.7-0.8,1.4-1.1,2.1C14.3,22,13.9,21.9,13.5,21.8z M17.8,26.5c-0.6,0.5-1.2,1-1.8,1.4c-0.2,0.1-0.5,0.3-0.7,0.4
  c-0.2,0.1-0.3,0.1-0.5,0.1c-0.1,0-0.1,0-0.2,0c0,0-0.1,0-0.1-0.1l-0.3,0.4l0.3-0.4c0,0-0.1-0.1-0.1-0.1c-0.1-0.1-0.1-0.2-0.1-0.3
  c0-0.2-0.1-0.4-0.1-0.6c0-0.5,0.1-1.1,0.2-1.6c0.2-0.9,0.6-1.8,1-2.7l0.3,0c0.8,0.1,1.6,0.2,2.4,0.2c0.4,0.6,0.9,1.1,1.3,1.7
  C18.8,25.6,18.3,26.1,17.8,26.5z M24.7,23.7c0.3,0.7,0.5,1.4,0.7,2.1c0.1,0.5,0.2,1.1,0.2,1.6c0,0.2,0,0.5-0.1,0.7
  c0,0.1-0.1,0.1-0.1,0.2c0,0-0.1,0.1-0.1,0.1c0,0-0.1,0-0.1,0.1c-0.1,0-0.1,0-0.2,0c-0.2,0-0.4,0-0.5-0.1
  c-0.5-0.2-0.9-0.5-1.4-0.8c-0.8-0.6-1.7-1.4-2.6-2.5l0-0.1c0.4-0.5,0.9-1.1,1.3-1.7c0.8,0,1.6-0.1,2.3-0.2c0.1,0,0.2,0,0.3,0
  C24.5,23.3,24.6,23.5,24.7,23.7L24.7,23.7z M29.9,20.1c-0.1,0.1-0.1,0.3-0.3,0.4c-0.2,0.1-0.3,0.3-0.5,0.4
  c-0.5,0.3-1,0.5-1.5,0.6c-0.9,0.3-1.8,0.5-2.6,0.6c0,0,0,0,0,0c-0.3-0.7-0.7-1.4-1.1-2.1c0.4-0.8,0.8-1.5,1.1-2.2
  c0.5,0.1,1,0.2,1.5,0.3c0.5,0.1,1,0.3,1.5,0.4c0.7,0.2,1.2,0.5,1.5,0.8c0.1,0.1,0.2,0.2,0.3,0.4c0.1,0.1,0.1,0.2,0.1,0.3
  C30,20,30,20.1,29.9,20.1L29.9,20.1z"></path>
<circle cx="20" cy="19.9" r="1.3"></circle>
    </g>
  
</svg>

    </div>
  </button> 

  

  <button class="landing__sector-link visible" data-target="economics" style="--icon-color: #6d48ff; transform: translateX(432.422px) translateY(568.645px) scale(1);" data-animation-offset="1" data-audio-play="button" data-message="Click here to enter economics sector">
    <div class="landing__sector-link_content icon__hover-trigger" data-animation="icon">
      
      
      
      <h3 data-animation="text"><div style="position:relative;display:inline-block;" class="animation__text-word">
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">l</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">i</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">b</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">e</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">r</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">a</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">t</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">e</div>
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">d</div></div></h3>
      <h2 data-animation="text"><div style="position:relative;display:inline-block;" class="animation__text-word">
          <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">k</div>
      <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">n</div>
      <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">o</div>
      <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">w</div>
      <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">l</div>
      <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">e</div>
      <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">d</div>
      <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">g</div>
      <div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">e</div></div> 
      <div style="position:relative;display:inline-block;" class="animation__text-word"><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">&amp;</div></div> <div style="position:relative;display:inline-block;" class="animation__text-word"><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">d</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">a</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">t</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px);" class="animation__text-char">a</div></div></h2>
      
      
      
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke" style="opacity: 1; visibility: inherit;"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content" data-svg-origin="20.000000953674316 19.98054790496826" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px; opacity: 1; visibility: inherit;">
    


<polygon points="23.4,19.9 23.4,19.9 23.4,19.9 "></polygon>
<path d="M29.2,21.2c0-0.8-0.3-1.7-1-2.5l0.2-0.3c0.6-0.9,0.7-2.1,0.4-3.1c-0.2-0.8-0.6-1.5-1.1-2
  c-0.6-0.6-1.2-0.9-2-1.2c-0.1,0-0.2-0.1-0.3-0.1c-0.1-0.1-0.2-0.2-0.2-0.3c-0.6-1.3-1.9-2.1-3.4-2.1c-0.5,0-1.1,0.1-1.6,0.3
  C20.2,10,20.1,10,20,10c-0.1,0-0.2,0-0.2-0.1c-0.5-0.2-1-0.3-1.5-0.3c-0.3,0-0.5,0-0.8,0.1c-1.2,0.2-2.1,1-2.6,2.1
  c0,0.1-0.1,0.2-0.2,0.2c-0.1,0.1-0.2,0.1-0.3,0.1c-2.1,0.6-3.3,2.4-3.3,4.2c0,0.8,0.2,1.5,0.6,2.2c0,0.1,0.1,0.1,0.1,0.2
  c-0.6,0.7-1,1.5-1,2.5c0,0.2,0,0.4,0,0.5c0.2,1.1,0.8,2,1.7,2.6c0,0.1,0,0.2,0,0.3c0,0.1,0,0.1,0,0.2c0,0.2,0,0.3,0,0.5
  c0.1,0.7,0.4,1.3,0.8,1.8c0.5,0.5,1,0.9,1.7,1.1c0.2,0.1,0.3,0.2,0.4,0.3c0.8,1.5,2.6,2.2,4.2,1.7c0.1,0,0.2,0,0.2,0
  c0.1,0,0.2,0,0.3,0c1.6,0.5,3.3-0.2,4.1-1.6c0.1-0.2,0.3-0.4,0.6-0.5c0.6-0.2,1.2-0.6,1.6-1.1c0.4-0.5,0.7-1.1,0.8-1.8
  c0-0.3,0.1-0.6,0.1-1C28.5,23.7,29.2,22.5,29.2,21.2z M26.5,22.3c-0.1-0.1-0.1-0.2-0.2-0.2c-0.1-0.1-0.2-0.1-0.3-0.1
  c-0.1,0-0.2,0-0.3,0.1c-0.1,0.1-0.2,0.2-0.2,0.4c0,0.1,0,0.2,0.1,0.3c0.3,0.3,0.5,0.6,0.7,1c0.1,0.3,0.2,0.7,0.2,1.1
  c0,0.5-0.2,1-0.5,1.4c-0.4,0.5-1,0.9-1.6,1c-0.1,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.2,0.2-0.2,0.3c-0.5,1-1.4,1.6-2.5,1.6
  c-0.1,0-0.3,0-0.4,0c-0.1,0-0.2,0-0.3-0.1V11.2c0-0.1,0-0.2,0-0.2c0,0,0-0.1,0-0.1c0,0,0.1-0.1,0.1-0.1c0.1,0,0.2-0.1,0.3-0.1
  c0.3-0.1,0.6-0.2,0.9-0.2c1.1,0,2.2,0.7,2.6,1.7c0,0,0,0.1,0.1,0.1c0,0.2,0.1,0.3,0.2,0.4c0.1,0.1,0.3,0.1,0.4,0.2
  c1.6,0.3,2.9,1.7,2.9,3.3c0,0.1,0,0.1,0,0.2c-0.1,1.5-1.2,2.8-2.7,3c-0.2,0-0.3,0-0.5,0c-0.2,0-0.4,0-0.6,0h-0.1c0,0-0.1,0-0.1,0
  h-0.1c-0.1,0-0.3,0-0.4,0.1c-0.1,0.1-0.2,0.2-0.2,0.3c0,0,0,0,0,0.1c0,0.1,0,0.2,0.1,0.3c0.1,0.1,0.2,0.1,0.3,0.2
  c0.3,0,0.5,0.1,0.8,0.1c1,0,1.9-0.3,2.6-0.9c0.1-0.1,0.1-0.1,0.2-0.2c0,0,0,0,0,0c0.5,0.5,0.7,1.1,0.7,1.7c0,0.8-0.4,1.7-1.1,2.1
  C26.9,23,26.7,22.6,26.5,22.3z M16.9,28.3c0.6-0.1,1.2-0.4,1.7-0.8c0.1,0,0.1-0.1,0.2-0.2c0.1-0.1,0.1-0.2,0.1-0.3
  c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.2-0.4-0.2c-0.1,0-0.1,0-0.2,0c-0.1,0.1-0.2,0.1-0.3,0.2c-0.5,0.4-1.1,0.6-1.7,0.6
  c-1.3,0-2.5-0.9-2.7-2.2c0-0.1,0-0.2,0-0.3c0-0.2,0-0.3,0.1-0.5c0-0.1,0-0.2,0-0.3c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.2-0.3-0.2
  c-0.4-0.2-0.8-0.6-1.1-1c-0.3-0.4-0.4-0.9-0.4-1.4c0,0,0,0,0-0.1c0-0.6,0.2-1.2,0.6-1.7c0.4-0.5,0.9-0.8,1.6-1
  c0.2,0,0.4-0.1,0.6-0.1c0.3,0,0.5,0,0.8,0.1c0,0,0.1,0,0.1,0c0.1,0,0.3,0,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3c0-0.1,0-0.1,0-0.2
  c0-0.1-0.1-0.2-0.2-0.2c-0.1-0.1-0.2-0.1-0.3-0.1c-0.3-0.1-0.6-0.1-0.9-0.1c-0.5,0-1,0.1-1.5,0.3c-0.2,0.1-0.3,0.2-0.5,0.3
  C12.2,17.6,12,17,12,16.3c0-0.4,0.1-0.7,0.2-1.1c0.4-1.1,1.1-1.7,2.2-2.1v0.3l0,0v0c0,0.6,0.1,1.2,0.4,1.7
  c0.1,0.2,0.2,0.3,0.4,0.3c0,0,0,0,0.1,0c0.1,0,0.2-0.1,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3l0,0c0,0,0,0,0-0.1c0-0.1,0-0.2-0.1-0.3
  c-0.2-0.4-0.3-0.9-0.3-1.4c0,0,0-0.1,0-0.1c0-1.4,1.2-2.6,2.6-2.7c0.1,0,0.1,0,0.2,0c0.5,0,1,0.1,1.3,0.3v18.4
  c-0.2,0.1-0.5,0.1-0.7,0.1c-0.5,0-0.9-0.1-1.3-0.3c-0.3-0.2-0.6-0.4-0.8-0.7C16.7,28.4,16.8,28.3,16.9,28.3z"></path>
<path d="M18.2,20c-0.1-0.1-0.2-0.1-0.3-0.1h0c-0.1,0-0.2,0-0.3,0.1c-0.1,0.1-0.1,0.2-0.2,0.3c0,0.1,0,0.2,0,0.2
  c-0.1,1.2-1.1,2.2-2.3,2.2c-0.1,0-0.3,0-0.4,0.1c-0.1,0.1-0.1,0.2-0.1,0.3l0,0l0,0c0,0.1,0,0.3,0.1,0.3c0.1,0.1,0.2,0.1,0.4,0.1
  h0c0.2,0,0.5,0,0.7-0.1c1.4-0.3,2.6-1.7,2.6-3.1l0,0c0,0,0-0.1,0-0.1c0,0,0,0,0-0.1C18.3,20.2,18.3,20.1,18.2,20z"></path>
<polygon points="25.5,16.8 25.5,16.8 25.5,16.8      "></polygon>
<path d="M21.7,14.1c0.1,1.5,1.2,2.8,2.7,3.1c0.2,0,0.4,0.1,0.6,0.1H25c0.1,0,0.2,0,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3
  l0,0v0c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.1-0.3-0.2c-0.1,0-0.2,0-0.4,0c-1.1-0.1-2-1.1-2.1-2.2c0-0.2,0-0.3-0.1-0.4
  c-0.1-0.1-0.2-0.2-0.4-0.2h0c-0.1,0-0.3,0.1-0.3,0.2C21.7,13.7,21.7,13.9,21.7,14.1L21.7,14.1L21.7,14.1z"></path>
<path d="M24.7,23.8c-0.1-0.1-0.2-0.1-0.3-0.1c-0.1,0-0.1,0-0.2,0c-0.7,0.2-1.3,0.5-1.8,1.1c-0.5,0.5-0.8,1.2-0.8,1.9
  l0,0c0,0.1,0,0.2,0,0.2c0,0,0,0.1,0,0.1c0,0.2,0.2,0.4,0.5,0.4h0c0.2,0,0.4-0.2,0.5-0.4c0-0.1,0-0.2,0-0.2c0.1-0.8,0.4-1.4,1-1.8
  c0.3-0.2,0.6-0.3,0.9-0.4c0.1,0,0.2-0.1,0.3-0.2c0.1-0.1,0.1-0.2,0.1-0.3c0,0,0-0.1,0-0.1C24.9,23.9,24.8,23.9,24.7,23.8z"></path>
  </g>

   
    <g class="icon__content icon__content-shine" data-svg-origin="20.000000953674316 19.98054790496826" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px; opacity: 1; visibility: inherit;">
      


<polygon points="23.4,19.9 23.4,19.9 23.4,19.9 "></polygon>
<path d="M29.2,21.2c0-0.8-0.3-1.7-1-2.5l0.2-0.3c0.6-0.9,0.7-2.1,0.4-3.1c-0.2-0.8-0.6-1.5-1.1-2
  c-0.6-0.6-1.2-0.9-2-1.2c-0.1,0-0.2-0.1-0.3-0.1c-0.1-0.1-0.2-0.2-0.2-0.3c-0.6-1.3-1.9-2.1-3.4-2.1c-0.5,0-1.1,0.1-1.6,0.3
  C20.2,10,20.1,10,20,10c-0.1,0-0.2,0-0.2-0.1c-0.5-0.2-1-0.3-1.5-0.3c-0.3,0-0.5,0-0.8,0.1c-1.2,0.2-2.1,1-2.6,2.1
  c0,0.1-0.1,0.2-0.2,0.2c-0.1,0.1-0.2,0.1-0.3,0.1c-2.1,0.6-3.3,2.4-3.3,4.2c0,0.8,0.2,1.5,0.6,2.2c0,0.1,0.1,0.1,0.1,0.2
  c-0.6,0.7-1,1.5-1,2.5c0,0.2,0,0.4,0,0.5c0.2,1.1,0.8,2,1.7,2.6c0,0.1,0,0.2,0,0.3c0,0.1,0,0.1,0,0.2c0,0.2,0,0.3,0,0.5
  c0.1,0.7,0.4,1.3,0.8,1.8c0.5,0.5,1,0.9,1.7,1.1c0.2,0.1,0.3,0.2,0.4,0.3c0.8,1.5,2.6,2.2,4.2,1.7c0.1,0,0.2,0,0.2,0
  c0.1,0,0.2,0,0.3,0c1.6,0.5,3.3-0.2,4.1-1.6c0.1-0.2,0.3-0.4,0.6-0.5c0.6-0.2,1.2-0.6,1.6-1.1c0.4-0.5,0.7-1.1,0.8-1.8
  c0-0.3,0.1-0.6,0.1-1C28.5,23.7,29.2,22.5,29.2,21.2z M26.5,22.3c-0.1-0.1-0.1-0.2-0.2-0.2c-0.1-0.1-0.2-0.1-0.3-0.1
  c-0.1,0-0.2,0-0.3,0.1c-0.1,0.1-0.2,0.2-0.2,0.4c0,0.1,0,0.2,0.1,0.3c0.3,0.3,0.5,0.6,0.7,1c0.1,0.3,0.2,0.7,0.2,1.1
  c0,0.5-0.2,1-0.5,1.4c-0.4,0.5-1,0.9-1.6,1c-0.1,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.2,0.2-0.2,0.3c-0.5,1-1.4,1.6-2.5,1.6
  c-0.1,0-0.3,0-0.4,0c-0.1,0-0.2,0-0.3-0.1V11.2c0-0.1,0-0.2,0-0.2c0,0,0-0.1,0-0.1c0,0,0.1-0.1,0.1-0.1c0.1,0,0.2-0.1,0.3-0.1
  c0.3-0.1,0.6-0.2,0.9-0.2c1.1,0,2.2,0.7,2.6,1.7c0,0,0,0.1,0.1,0.1c0,0.2,0.1,0.3,0.2,0.4c0.1,0.1,0.3,0.1,0.4,0.2
  c1.6,0.3,2.9,1.7,2.9,3.3c0,0.1,0,0.1,0,0.2c-0.1,1.5-1.2,2.8-2.7,3c-0.2,0-0.3,0-0.5,0c-0.2,0-0.4,0-0.6,0h-0.1c0,0-0.1,0-0.1,0
  h-0.1c-0.1,0-0.3,0-0.4,0.1c-0.1,0.1-0.2,0.2-0.2,0.3c0,0,0,0,0,0.1c0,0.1,0,0.2,0.1,0.3c0.1,0.1,0.2,0.1,0.3,0.2
  c0.3,0,0.5,0.1,0.8,0.1c1,0,1.9-0.3,2.6-0.9c0.1-0.1,0.1-0.1,0.2-0.2c0,0,0,0,0,0c0.5,0.5,0.7,1.1,0.7,1.7c0,0.8-0.4,1.7-1.1,2.1
  C26.9,23,26.7,22.6,26.5,22.3z M16.9,28.3c0.6-0.1,1.2-0.4,1.7-0.8c0.1,0,0.1-0.1,0.2-0.2c0.1-0.1,0.1-0.2,0.1-0.3
  c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.2-0.4-0.2c-0.1,0-0.1,0-0.2,0c-0.1,0.1-0.2,0.1-0.3,0.2c-0.5,0.4-1.1,0.6-1.7,0.6
  c-1.3,0-2.5-0.9-2.7-2.2c0-0.1,0-0.2,0-0.3c0-0.2,0-0.3,0.1-0.5c0-0.1,0-0.2,0-0.3c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.2-0.3-0.2
  c-0.4-0.2-0.8-0.6-1.1-1c-0.3-0.4-0.4-0.9-0.4-1.4c0,0,0,0,0-0.1c0-0.6,0.2-1.2,0.6-1.7c0.4-0.5,0.9-0.8,1.6-1
  c0.2,0,0.4-0.1,0.6-0.1c0.3,0,0.5,0,0.8,0.1c0,0,0.1,0,0.1,0c0.1,0,0.3,0,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3c0-0.1,0-0.1,0-0.2
  c0-0.1-0.1-0.2-0.2-0.2c-0.1-0.1-0.2-0.1-0.3-0.1c-0.3-0.1-0.6-0.1-0.9-0.1c-0.5,0-1,0.1-1.5,0.3c-0.2,0.1-0.3,0.2-0.5,0.3
  C12.2,17.6,12,17,12,16.3c0-0.4,0.1-0.7,0.2-1.1c0.4-1.1,1.1-1.7,2.2-2.1v0.3l0,0v0c0,0.6,0.1,1.2,0.4,1.7
  c0.1,0.2,0.2,0.3,0.4,0.3c0,0,0,0,0.1,0c0.1,0,0.2-0.1,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3l0,0c0,0,0,0,0-0.1c0-0.1,0-0.2-0.1-0.3
  c-0.2-0.4-0.3-0.9-0.3-1.4c0,0,0-0.1,0-0.1c0-1.4,1.2-2.6,2.6-2.7c0.1,0,0.1,0,0.2,0c0.5,0,1,0.1,1.3,0.3v18.4
  c-0.2,0.1-0.5,0.1-0.7,0.1c-0.5,0-0.9-0.1-1.3-0.3c-0.3-0.2-0.6-0.4-0.8-0.7C16.7,28.4,16.8,28.3,16.9,28.3z"></path>
<path d="M18.2,20c-0.1-0.1-0.2-0.1-0.3-0.1h0c-0.1,0-0.2,0-0.3,0.1c-0.1,0.1-0.1,0.2-0.2,0.3c0,0.1,0,0.2,0,0.2
  c-0.1,1.2-1.1,2.2-2.3,2.2c-0.1,0-0.3,0-0.4,0.1c-0.1,0.1-0.1,0.2-0.1,0.3l0,0l0,0c0,0.1,0,0.3,0.1,0.3c0.1,0.1,0.2,0.1,0.4,0.1
  h0c0.2,0,0.5,0,0.7-0.1c1.4-0.3,2.6-1.7,2.6-3.1l0,0c0,0,0-0.1,0-0.1c0,0,0,0,0-0.1C18.3,20.2,18.3,20.1,18.2,20z"></path>
<polygon points="25.5,16.8 25.5,16.8 25.5,16.8      "></polygon>
<path d="M21.7,14.1c0.1,1.5,1.2,2.8,2.7,3.1c0.2,0,0.4,0.1,0.6,0.1H25c0.1,0,0.2,0,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3
  l0,0v0c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.1-0.3-0.2c-0.1,0-0.2,0-0.4,0c-1.1-0.1-2-1.1-2.1-2.2c0-0.2,0-0.3-0.1-0.4
  c-0.1-0.1-0.2-0.2-0.4-0.2h0c-0.1,0-0.3,0.1-0.3,0.2C21.7,13.7,21.7,13.9,21.7,14.1L21.7,14.1L21.7,14.1z"></path>
<path d="M24.7,23.8c-0.1-0.1-0.2-0.1-0.3-0.1c-0.1,0-0.1,0-0.2,0c-0.7,0.2-1.3,0.5-1.8,1.1c-0.5,0.5-0.8,1.2-0.8,1.9
  l0,0c0,0.1,0,0.2,0,0.2c0,0,0,0.1,0,0.1c0,0.2,0.2,0.4,0.5,0.4h0c0.2,0,0.4-0.2,0.5-0.4c0-0.1,0-0.2,0-0.2c0.1-0.8,0.4-1.4,1-1.8
  c0.3-0.2,0.6-0.3,0.9-0.4c0.1,0,0.2-0.1,0.3-0.2c0.1-0.1,0.1-0.2,0.1-0.3c0,0,0-0.1,0-0.1C24.9,23.9,24.8,23.9,24.7,23.8z"></path>
    </g>

    <g class="icon__content icon__content-shine-permanent" data-svg-origin="20.000000953674316 19.98054790496826" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px; opacity: 1; visibility: inherit;">
      


<polygon points="23.4,19.9 23.4,19.9 23.4,19.9 "></polygon>
<path d="M29.2,21.2c0-0.8-0.3-1.7-1-2.5l0.2-0.3c0.6-0.9,0.7-2.1,0.4-3.1c-0.2-0.8-0.6-1.5-1.1-2
  c-0.6-0.6-1.2-0.9-2-1.2c-0.1,0-0.2-0.1-0.3-0.1c-0.1-0.1-0.2-0.2-0.2-0.3c-0.6-1.3-1.9-2.1-3.4-2.1c-0.5,0-1.1,0.1-1.6,0.3
  C20.2,10,20.1,10,20,10c-0.1,0-0.2,0-0.2-0.1c-0.5-0.2-1-0.3-1.5-0.3c-0.3,0-0.5,0-0.8,0.1c-1.2,0.2-2.1,1-2.6,2.1
  c0,0.1-0.1,0.2-0.2,0.2c-0.1,0.1-0.2,0.1-0.3,0.1c-2.1,0.6-3.3,2.4-3.3,4.2c0,0.8,0.2,1.5,0.6,2.2c0,0.1,0.1,0.1,0.1,0.2
  c-0.6,0.7-1,1.5-1,2.5c0,0.2,0,0.4,0,0.5c0.2,1.1,0.8,2,1.7,2.6c0,0.1,0,0.2,0,0.3c0,0.1,0,0.1,0,0.2c0,0.2,0,0.3,0,0.5
  c0.1,0.7,0.4,1.3,0.8,1.8c0.5,0.5,1,0.9,1.7,1.1c0.2,0.1,0.3,0.2,0.4,0.3c0.8,1.5,2.6,2.2,4.2,1.7c0.1,0,0.2,0,0.2,0
  c0.1,0,0.2,0,0.3,0c1.6,0.5,3.3-0.2,4.1-1.6c0.1-0.2,0.3-0.4,0.6-0.5c0.6-0.2,1.2-0.6,1.6-1.1c0.4-0.5,0.7-1.1,0.8-1.8
  c0-0.3,0.1-0.6,0.1-1C28.5,23.7,29.2,22.5,29.2,21.2z M26.5,22.3c-0.1-0.1-0.1-0.2-0.2-0.2c-0.1-0.1-0.2-0.1-0.3-0.1
  c-0.1,0-0.2,0-0.3,0.1c-0.1,0.1-0.2,0.2-0.2,0.4c0,0.1,0,0.2,0.1,0.3c0.3,0.3,0.5,0.6,0.7,1c0.1,0.3,0.2,0.7,0.2,1.1
  c0,0.5-0.2,1-0.5,1.4c-0.4,0.5-1,0.9-1.6,1c-0.1,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.2,0.2-0.2,0.3c-0.5,1-1.4,1.6-2.5,1.6
  c-0.1,0-0.3,0-0.4,0c-0.1,0-0.2,0-0.3-0.1V11.2c0-0.1,0-0.2,0-0.2c0,0,0-0.1,0-0.1c0,0,0.1-0.1,0.1-0.1c0.1,0,0.2-0.1,0.3-0.1
  c0.3-0.1,0.6-0.2,0.9-0.2c1.1,0,2.2,0.7,2.6,1.7c0,0,0,0.1,0.1,0.1c0,0.2,0.1,0.3,0.2,0.4c0.1,0.1,0.3,0.1,0.4,0.2
  c1.6,0.3,2.9,1.7,2.9,3.3c0,0.1,0,0.1,0,0.2c-0.1,1.5-1.2,2.8-2.7,3c-0.2,0-0.3,0-0.5,0c-0.2,0-0.4,0-0.6,0h-0.1c0,0-0.1,0-0.1,0
  h-0.1c-0.1,0-0.3,0-0.4,0.1c-0.1,0.1-0.2,0.2-0.2,0.3c0,0,0,0,0,0.1c0,0.1,0,0.2,0.1,0.3c0.1,0.1,0.2,0.1,0.3,0.2
  c0.3,0,0.5,0.1,0.8,0.1c1,0,1.9-0.3,2.6-0.9c0.1-0.1,0.1-0.1,0.2-0.2c0,0,0,0,0,0c0.5,0.5,0.7,1.1,0.7,1.7c0,0.8-0.4,1.7-1.1,2.1
  C26.9,23,26.7,22.6,26.5,22.3z M16.9,28.3c0.6-0.1,1.2-0.4,1.7-0.8c0.1,0,0.1-0.1,0.2-0.2c0.1-0.1,0.1-0.2,0.1-0.3
  c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.2-0.4-0.2c-0.1,0-0.1,0-0.2,0c-0.1,0.1-0.2,0.1-0.3,0.2c-0.5,0.4-1.1,0.6-1.7,0.6
  c-1.3,0-2.5-0.9-2.7-2.2c0-0.1,0-0.2,0-0.3c0-0.2,0-0.3,0.1-0.5c0-0.1,0-0.2,0-0.3c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.2-0.3-0.2
  c-0.4-0.2-0.8-0.6-1.1-1c-0.3-0.4-0.4-0.9-0.4-1.4c0,0,0,0,0-0.1c0-0.6,0.2-1.2,0.6-1.7c0.4-0.5,0.9-0.8,1.6-1
  c0.2,0,0.4-0.1,0.6-0.1c0.3,0,0.5,0,0.8,0.1c0,0,0.1,0,0.1,0c0.1,0,0.3,0,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3c0-0.1,0-0.1,0-0.2
  c0-0.1-0.1-0.2-0.2-0.2c-0.1-0.1-0.2-0.1-0.3-0.1c-0.3-0.1-0.6-0.1-0.9-0.1c-0.5,0-1,0.1-1.5,0.3c-0.2,0.1-0.3,0.2-0.5,0.3
  C12.2,17.6,12,17,12,16.3c0-0.4,0.1-0.7,0.2-1.1c0.4-1.1,1.1-1.7,2.2-2.1v0.3l0,0v0c0,0.6,0.1,1.2,0.4,1.7
  c0.1,0.2,0.2,0.3,0.4,0.3c0,0,0,0,0.1,0c0.1,0,0.2-0.1,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3l0,0c0,0,0,0,0-0.1c0-0.1,0-0.2-0.1-0.3
  c-0.2-0.4-0.3-0.9-0.3-1.4c0,0,0-0.1,0-0.1c0-1.4,1.2-2.6,2.6-2.7c0.1,0,0.1,0,0.2,0c0.5,0,1,0.1,1.3,0.3v18.4
  c-0.2,0.1-0.5,0.1-0.7,0.1c-0.5,0-0.9-0.1-1.3-0.3c-0.3-0.2-0.6-0.4-0.8-0.7C16.7,28.4,16.8,28.3,16.9,28.3z"></path>
<path d="M18.2,20c-0.1-0.1-0.2-0.1-0.3-0.1h0c-0.1,0-0.2,0-0.3,0.1c-0.1,0.1-0.1,0.2-0.2,0.3c0,0.1,0,0.2,0,0.2
  c-0.1,1.2-1.1,2.2-2.3,2.2c-0.1,0-0.3,0-0.4,0.1c-0.1,0.1-0.1,0.2-0.1,0.3l0,0l0,0c0,0.1,0,0.3,0.1,0.3c0.1,0.1,0.2,0.1,0.4,0.1
  h0c0.2,0,0.5,0,0.7-0.1c1.4-0.3,2.6-1.7,2.6-3.1l0,0c0,0,0-0.1,0-0.1c0,0,0,0,0-0.1C18.3,20.2,18.3,20.1,18.2,20z"></path>
<polygon points="25.5,16.8 25.5,16.8 25.5,16.8      "></polygon>
<path d="M21.7,14.1c0.1,1.5,1.2,2.8,2.7,3.1c0.2,0,0.4,0.1,0.6,0.1H25c0.1,0,0.2,0,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3
  l0,0v0c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.1-0.3-0.2c-0.1,0-0.2,0-0.4,0c-1.1-0.1-2-1.1-2.1-2.2c0-0.2,0-0.3-0.1-0.4
  c-0.1-0.1-0.2-0.2-0.4-0.2h0c-0.1,0-0.3,0.1-0.3,0.2C21.7,13.7,21.7,13.9,21.7,14.1L21.7,14.1L21.7,14.1z"></path>
<path d="M24.7,23.8c-0.1-0.1-0.2-0.1-0.3-0.1c-0.1,0-0.1,0-0.2,0c-0.7,0.2-1.3,0.5-1.8,1.1c-0.5,0.5-0.8,1.2-0.8,1.9
  l0,0c0,0.1,0,0.2,0,0.2c0,0,0,0.1,0,0.1c0,0.2,0.2,0.4,0.5,0.4h0c0.2,0,0.4-0.2,0.5-0.4c0-0.1,0-0.2,0-0.2c0.1-0.8,0.4-1.4,1-1.8
  c0.3-0.2,0.6-0.3,0.9-0.4c0.1,0,0.2-0.1,0.3-0.2c0.1-0.1,0.1-0.2,0.1-0.3c0,0,0-0.1,0-0.1C24.9,23.9,24.8,23.9,24.7,23.8z"></path>
    </g>
  
</svg>

    </div>
  </button> 

  







  <!-- Buildchain Reference Sector Content -->
  

  <div class="sector__main-content sector__main-content-reference" data-sector="buildchain">

    <h3>Token Numerals</h3>
    <h2>Investimos hoje, nas startups mais inovadoras de amanhã. Investimos em um ecossistema dedicado em viabilizar, apoiar e potencializar ideias inovadoras em negócios bem sucedidos.</h2>

    
      <div class="sector__main-content_links">
        <button class="legal__link icon__hover-trigger" data-popup-open="legal" data-message="Open legal page" onclick="gtag('event', 'conversion', {'send_to': 'AW-18020484617/QksSCKfO2YscEImM65BD'});">Whitepaper
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</button>
<a class="icon__hover-trigger"></a>
        <!--a class="icon__hover-trigger" data-target="landing" target="_blank" href="https://api.whatsapp.com/send/?phone=5511944920944&text=Pode+me+ajudar+Buildchain%3F&type=phone_number&app_absent=0 " onclick="gtag('event', 'conversion', {'send_to': 'AW-18020484617/QksSCKfO2YscEImM65BD'});">WhatsApp
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
        <a class="icon__hover-trigger" target="_blank" href="https://token.numerals.com.br/register">Cadastro
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a--><a class="icon__hover-trigger"></a>
        <a class="icon__hover-trigger" data-target="landing" target="_blank" href="https://token.numerals.com.br/login" onclick="gtag('event', 'conversion', {'send_to': 'AW-33/2323'});">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>

      </div>
    

  </div>



  



  <!-- Crypto Reference Sector Content -->
  

  <div class="sector__main-content sector__main-content-reference" data-sector="crypto">

    <h3>Scenius Web3</h3>
    <h2>Em nossos investimentos, nos concentramos na inovação e aceleração dos projetos.</h2>

    
      <button class="sector__logos-overview-opener" data-open-logos="crypto">Veja nosso portfolio</button>
    

    

  </div>



  
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    

    <!-- Mobile logos -->
    <div class="company__items-overview" data-logos-sector="crypto">
      
        
          <button data-logo="0">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/40176997d97e53980a673040e43bc4634348a304-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Building the next generation of the internet">
          </button>
        
      
        
          <button data-logo="1">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/8909ad3c1093534ad8e6c991bbaa9b5e6d89d28c-850x263.svg?w=400&amp;auto=format" alt="Company Logo - A safe and resilient storage network for humanity's data">
          </button>
        
      
        
          <button data-logo="2">
            <img src="assets/svg/pequi.svg?w=400&amp;auto=format" alt="Company Logo - Your Ultimate LegalTec AI Platform">
          </button>
        
      
        
          <button data-logo="3">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/e2a205f6d0f5f755ee488c89f7de9e752b155ff2-850x263.svg?w=400&amp;auto=format" alt="Company Logo - A decentralized backbone for the world's code base">
          </button>
        
      
        
          <button data-logo="4">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/2b86aa33045b7d8eff2877cbc74ddbe52720208f-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Interconnected tools for the decentralized web">
          </button>
        
      
        
          <button data-logo="5">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/bd96d0031ebed38e988484fc856e1516a2c8b3e0-850x263.svg?w=400&amp;auto=format" alt="Company Logo - p2p financial liberty platform">
          </button>
        
      
        
          <button data-logo="6">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/f5dfd031b254e27dc5a1eb09921f8c2537ac27d8-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Bringing real world assets to DeFi">
          </button>
        
      
        
          <button data-logo="7">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/5feaa3caddb83a006cd3b4280d97303bdec9ae58-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Crypto currency with strong governance">
          </button>
        
      
        
          <button data-logo="8">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/8040b4aca1579ac84e1e9aadb1232d52b1e5cdc8-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Layer 2 solution for identity">
          </button>
        
      
        
          <button data-logo="9">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/cc21eea2c23b18adc16a3bcb1ff988728a01a983-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Democratizing crypto investment strategies for users, empowering individuals to become asset managers.">
          </button>
        
      
        
          <button data-logo="10">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/960d8fbb702a252f8d25f561ec33fb37827a1ed4-850x263.svg?w=400&amp;auto=format" alt="Company Logo - A new L1 setting new benchmarks for both decentralization and scalability">
          </button>
        
      
        
          <button data-logo="11">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/74b348dc96b6ee6d23ef2c6b2a454ab284fee7a3-5094x1578.png?w=400&amp;auto=format" alt="Company Logo - Buildchain supports selected DAOs and invests in a portfolio of NFTs">
          </button>
        
      
        
          <button data-logo="12">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/d77ab756dd798e16b67c68f668a9ae332505a5f8-405x232.svg?w=400&amp;auto=format" alt="Company Logo - Buildchain invests in selected public challenger networks with live tokens, in addition to SAFT(E)s">
          </button>
        
      
    </div>
    <!-- Companies UI crypto -->
    
  <div class="navigation__companies hidden" data-companies-sector="crypto">

    <button class="navigation__companies-back-to-sector icon__hover-trigger" data-message="Back to sector" data-audio-play="button2">
      <p>Close</p>
      
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M17.6,16.6l5.8,5.8l-1,1l-5.8-5.8L17.6,16.6z"></path>
<path d="M16.6,22.4l5.8-5.8l1,1l-5.8,5.8L16.6,22.4z"></path>
  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M17.6,16.6l5.8,5.8l-1,1l-5.8-5.8L17.6,16.6z"></path>
<path d="M16.6,22.4l5.8-5.8l1,1l-5.8,5.8L16.6,22.4z"></path>
    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M17.6,16.6l5.8,5.8l-1,1l-5.8-5.8L17.6,16.6z"></path>
<path d="M16.6,22.4l5.8-5.8l1,1l-5.8,5.8L16.6,22.4z"></path>
    </g>
  
</svg>

    </button>

    <div class="navigation__companies-buttons">
      <div class="navigation__companies-item navigation__companies-left icon__hover-trigger" data-animation="arrow-icon" data-audio-play="button2" style="pointer-events: all;">
        
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke" style="opacity: 0; visibility: hidden;"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <g mask="url(#arrow-mask)">
  <g class="arrow__animation-wrapper" direction="left" data-svg-origin="15.5 16.399999618530273" transform="matrix(1,0,0,1,-22.5,0)" style="transform-origin: 0px 0px;">
    <path vector-effect="non-scaling-stroke" d="M15.5,20.1l3.4,3.4l0.8-0.9l-1.9-2h6.7v-1.2h-6.7l1.9-2.1l-0.8-0.9L15.5,20.1z" data-svg-origin="15.5 16.399999618530273" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px;"></path>
    <path vector-effect="non-scaling-stroke" d="M15.5,20.1l3.4,3.4l0.8-0.9l-1.9-2h6.7v-1.2h-6.7l1.9-2.1l-0.8-0.9L15.5,20.1z" data-svg-origin="15.5 16.399999618530273" transform="matrix(1,0,0,1,13.5,0)" style="transform-origin: 0px 0px;"></path>
  </g>
</g>
  </g>

  
</svg>

      </div>
      <div class="navigation__companies-item navigation__companies-right icon__hover-trigger" data-animation="arrow-icon" data-audio-play="button2" style="pointer-events: all;">
        
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke" style="opacity: 0; visibility: hidden;"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <g mask="url(#arrow-mask)">
  <g class="arrow__animation-wrapper" direction="right" data-svg-origin="15.500000953674316 16.5" transform="matrix(1,0,0,1,22.5,0)" style="transform-origin: 0px 0px;">
    <path vector-effect="non-scaling-stroke" d="M24.5,19.9l-3.4-3.4l-0.8,0.9l1.9,2h-6.7v1.2h6.7l-1.9,2.1l0.8,0.9L24.5,19.9z" data-svg-origin="15.500000953674316 16.5" transform="matrix(1,0,0,1,-13.5,0)" style="transform-origin: 0px 0px;"></path>
    <path vector-effect="non-scaling-stroke" d="M24.5,19.9l-3.4-3.4l-0.8,0.9l1.9,2h-6.7v1.2h6.7l-1.9,2.1l0.8,0.9L24.5,19.9z"></path>
  </g>
</g>
  </g>

  
</svg>

      </div>
    </div>
  </div>

  

  <!-- Biology Reference Sector Content -->
  

  <div class="sector__main-content sector__main-content-reference" data-sector="biology">

    <h3>Programmable Biology</h3>
    <h2>Investimos em soluções, que agregam idéias ao estilo de vida dos consumidores.</h2>

    
      <button class="sector__logos-overview-opener" data-open-logos="biology">Veja nosso portfolio</button>
    

    

  </div>



  
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    

    <!-- Mobile logos -->
    <div class="company__items-overview" data-logos-sector="biology">
      
        
          <button data-logo="0">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/cc266e22770dae30ff3425db9b66c7669afd4a2d-851x263.svg?w=400&amp;auto=format" alt="Company Logo - Novel therapies through programmable stem-cells">
          </button>
        
      
        
          <button data-logo="1">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/a978906a33548ae4025bf6cdddfb26cb4dc51c3d-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Enabling an animal free economy">
          </button>
        
      
        
          <button data-logo="2">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/f64e374e1843232c9deac6240b1155ea5b9969f1-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Re-thinking convenience food for health and sustainability">
          </button>
        
      
        
          <button data-logo="3">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/b67bd6007de4afd761059b6e3ba64fa5a665fb0e-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Democratizing accurate and affordable cancer diagnostics">
          </button>
        
      
        
          <button data-logo="4">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/509d8f56ec035526a12a4e0a997937c7674a7aeb-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Enabling rare disease therapy breakthroughs">
          </button>
        
      
        
          <button data-logo="5">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/a28a1da3913565ddaca8215585588be8554d397c-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Re-inventing how goods and materials are produced  ">
          </button>
        
      
    </div>
    <!-- Companies UI biology -->
    
  <div class="navigation__companies hidden" data-companies-sector="biology">

    <button class="navigation__companies-back-to-sector icon__hover-trigger" data-message="Back to sector" data-audio-play="button2">
      <p>Close</p>
      
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M17.6,16.6l5.8,5.8l-1,1l-5.8-5.8L17.6,16.6z"></path>
<path d="M16.6,22.4l5.8-5.8l1,1l-5.8,5.8L16.6,22.4z"></path>
  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M17.6,16.6l5.8,5.8l-1,1l-5.8-5.8L17.6,16.6z"></path>
<path d="M16.6,22.4l5.8-5.8l1,1l-5.8,5.8L16.6,22.4z"></path>
    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M17.6,16.6l5.8,5.8l-1,1l-5.8-5.8L17.6,16.6z"></path>
<path d="M16.6,22.4l5.8-5.8l1,1l-5.8,5.8L16.6,22.4z"></path>
    </g>
  
</svg>

    </button>

    <div class="navigation__companies-buttons">
      <div class="navigation__companies-item navigation__companies-left icon__hover-trigger" data-animation="arrow-icon" data-audio-play="button2" style="pointer-events: none;">
        
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke" style="opacity: 0; visibility: hidden;"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <g mask="url(#arrow-mask)">
  <g class="arrow__animation-wrapper" direction="left" data-svg-origin="15.5 16.399999618530273" transform="matrix(1,0,0,1,9,0)" style="transform-origin: 0px 0px;">
    <path vector-effect="non-scaling-stroke" d="M15.5,20.1l3.4,3.4l0.8-0.9l-1.9-2h6.7v-1.2h-6.7l1.9-2.1l-0.8-0.9L15.5,20.1z"></path>
    <path vector-effect="non-scaling-stroke" d="M15.5,20.1l3.4,3.4l0.8-0.9l-1.9-2h6.7v-1.2h-6.7l1.9-2.1l-0.8-0.9L15.5,20.1z" data-svg-origin="15.5 16.399999618530273" transform="matrix(1,0,0,1,13.5,0)" style="transform-origin: 0px 0px;"></path>
  </g>
</g>
  </g>

  
</svg>

      </div>
      <div class="navigation__companies-item navigation__companies-right icon__hover-trigger" data-animation="arrow-icon" data-audio-play="button2" style="pointer-events: none;">
        
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke" style="opacity: 0; visibility: hidden;"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <g mask="url(#arrow-mask)">
  <g class="arrow__animation-wrapper" direction="right" data-svg-origin="15.500000953674316 16.5" transform="matrix(1,0,0,1,-9,0)" style="transform-origin: 0px 0px;">
    <path vector-effect="non-scaling-stroke" d="M24.5,19.9l-3.4-3.4l-0.8,0.9l1.9,2h-6.7v1.2h6.7l-1.9,2.1l0.8,0.9L24.5,19.9z" data-svg-origin="15.500000953674316 16.5" transform="matrix(1,0,0,1,-13.5,0)" style="transform-origin: 0px 0px;"></path>
    <path vector-effect="non-scaling-stroke" d="M24.5,19.9l-3.4-3.4l-0.8,0.9l1.9,2h-6.7v1.2h6.7l-1.9,2.1l0.8,0.9L24.5,19.9z"></path>
  </g>
</g>
  </g>

  
</svg>

      </div>
    </div>
  </div>

  



  <!-- Engineering Reference Sector Content -->
  

  <div class="sector__main-content sector__main-content-reference" data-sector="engineering">

    <h3>computation &amp; engineering</h3>
    <h2>Somos especialistas em resolver desafios estratégicos de inovação e transformação digital.</h2>

    
      <button class="sector__logos-overview-opener" data-open-logos="engineering">Veja nosso portfolio</button>
    

    

  </div>



  
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    

    <!-- Mobile logos -->
    <div class="company__items-overview" data-logos-sector="engineering">
      
        
          <button data-logo="0">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/00a9700e3039f9e303a0c04467162a86b842ef3c-849x263.svg?w=400&amp;auto=format" alt="Company Logo - Making quantum computing a reality">
          </button>
        
      
        
          <button data-logo="1">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/38234377529f3eb847f5c22b3a7199885cf3d597-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Abundant, safe energy through laser-induced fusion">
          </button>
        
      
        
          <button data-logo="2">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/21e24580348af3ef7b29346da1db9d51a2c86b97-850x263.svg?w=400&amp;auto=format" alt="Company Logo - E-bike based clean urban transportation movement">
          </button>
        
      
        
          <button data-logo="3">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/85b0f08a25e7151f3ee444f249655ea05148ffd4-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Unlocking the capabilities of nanoparticles">
          </button>
        
      
    </div>
    <!-- Companies UI engineering -->
    
  <div class="navigation__companies hidden" data-companies-sector="engineering">

    <button class="navigation__companies-back-to-sector icon__hover-trigger" data-message="Back to sector" data-audio-play="button2">
      <p>Close</p>
      
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M17.6,16.6l5.8,5.8l-1,1l-5.8-5.8L17.6,16.6z"></path>
<path d="M16.6,22.4l5.8-5.8l1,1l-5.8,5.8L16.6,22.4z"></path>
  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M17.6,16.6l5.8,5.8l-1,1l-5.8-5.8L17.6,16.6z"></path>
<path d="M16.6,22.4l5.8-5.8l1,1l-5.8,5.8L16.6,22.4z"></path>
    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M17.6,16.6l5.8,5.8l-1,1l-5.8-5.8L17.6,16.6z"></path>
<path d="M16.6,22.4l5.8-5.8l1,1l-5.8,5.8L16.6,22.4z"></path>
    </g>
  
</svg>

    </button>

    <div class="navigation__companies-buttons">
      <div class="navigation__companies-item navigation__companies-left icon__hover-trigger" data-animation="arrow-icon" data-audio-play="button2" style="pointer-events: none;">
        
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke" style="opacity: 0; visibility: hidden;"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <g mask="url(#arrow-mask)">
  <g class="arrow__animation-wrapper" direction="left" data-svg-origin="15.5 16.399999618530273" transform="matrix(1,0,0,1,9,0)" style="transform-origin: 0px 0px;">
    <path vector-effect="non-scaling-stroke" d="M15.5,20.1l3.4,3.4l0.8-0.9l-1.9-2h6.7v-1.2h-6.7l1.9-2.1l-0.8-0.9L15.5,20.1z"></path>
    <path vector-effect="non-scaling-stroke" d="M15.5,20.1l3.4,3.4l0.8-0.9l-1.9-2h6.7v-1.2h-6.7l1.9-2.1l-0.8-0.9L15.5,20.1z" data-svg-origin="15.5 16.399999618530273" transform="matrix(1,0,0,1,13.5,0)" style="transform-origin: 0px 0px;"></path>
  </g>
</g>
  </g>

  
</svg>

      </div>
      <div class="navigation__companies-item navigation__companies-right icon__hover-trigger" data-animation="arrow-icon" data-audio-play="button2" style="pointer-events: none;">
        
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke" style="opacity: 0; visibility: hidden;"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <g mask="url(#arrow-mask)">
  <g class="arrow__animation-wrapper" direction="right" data-svg-origin="15.500000953674316 16.5" transform="matrix(1,0,0,1,-9,0)" style="transform-origin: 0px 0px;">
    <path vector-effect="non-scaling-stroke" d="M24.5,19.9l-3.4-3.4l-0.8,0.9l1.9,2h-6.7v1.2h6.7l-1.9,2.1l0.8,0.9L24.5,19.9z" data-svg-origin="15.500000953674316 16.5" transform="matrix(1,0,0,1,-13.5,0)" style="transform-origin: 0px 0px;"></path>
    <path vector-effect="non-scaling-stroke" d="M24.5,19.9l-3.4-3.4l-0.8,0.9l1.9,2h-6.7v1.2h6.7l-1.9,2.1l0.8,0.9L24.5,19.9z"></path>
  </g>
</g>
  </g>

  
</svg>

      </div>
    </div>
  </div>

  



  <!-- Liberated Knowledge &amp; Data Reference Sector Content -->
  

  <div class="sector__main-content sector__main-content-reference" data-sector="economics">

    <h3>Knowledge & Data</h3>
    <h2>Uma equipe dedicada em potencializa negócios através de soluções tecnológicas.</h2>

    
      <button class="sector__logos-overview-opener" data-open-logos="economics">Veja nosso portfolio</button>
    

    

  </div>



  
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    
      
        
    

      
    

    <!-- Mobile logos -->
    <div class="company__items-overview" data-logos-sector="economics">
      
        
          <button data-logo="0">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/26fd5458d061d13a3c826bb3ff20d5fe04bd7420-850x263.svg?w=400&amp;auto=format" alt="Company Logo - A platform for creating and sharing ideas">
          </button>
        
      
        
          <button data-logo="1">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/33884540b187180aaa14cc5d83906c1199aae0a4-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Empowering the next million developers">
          </button>
        
      
        
          <button data-logo="2">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/20aa52138189a876fb67cba7f973f2bed6b84a7d-850x263.svg?w=400&amp;auto=format" alt="Company Logo - The all-in-one platform for operations">
          </button>
        
      
        
          <button data-logo="3">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/53197560536f6809a2139419bb492f832d1c47c5-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Unleashing data hidden in spreadsheets">
          </button>
        
      
        
          <button data-logo="4">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/432a19cd065204a518bcef674a8b067067ff88ce-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Powering the 3D web">
          </button>
        
      
        
          <button data-logo="5">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/feda7c5b7245a09f92c2e4903f51b5e7ad7622df-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Where large groups meet online">
          </button>
        
      
        
          <button data-logo="6">
            <img src="https://cdn.sanity.io/images/vug3yiyj/production/7f8d072f0d84609bbeaa02b71d3b3655fa15e784-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Reimagining a child’s first digital steps">
          </button>
        
      
    </div>
    <!-- Companies UI economics -->
    
  <div class="navigation__companies hidden" data-companies-sector="economics">

    <button class="navigation__companies-back-to-sector icon__hover-trigger" data-message="Back to sector" data-audio-play="button2">
      <p>Close</p>
      
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M17.6,16.6l5.8,5.8l-1,1l-5.8-5.8L17.6,16.6z"></path>
<path d="M16.6,22.4l5.8-5.8l1,1l-5.8,5.8L16.6,22.4z"></path>
  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M17.6,16.6l5.8,5.8l-1,1l-5.8-5.8L17.6,16.6z"></path>
<path d="M16.6,22.4l5.8-5.8l1,1l-5.8,5.8L16.6,22.4z"></path>
    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M17.6,16.6l5.8,5.8l-1,1l-5.8-5.8L17.6,16.6z"></path>
<path d="M16.6,22.4l5.8-5.8l1,1l-5.8,5.8L16.6,22.4z"></path>
    </g>
  
</svg>

    </button>

    <div class="navigation__companies-buttons">
      <div class="navigation__companies-item navigation__companies-left icon__hover-trigger" data-animation="arrow-icon" data-audio-play="button2" style="pointer-events: none;">
        
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke" style="opacity: 0; visibility: hidden;"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <g mask="url(#arrow-mask)">
  <g class="arrow__animation-wrapper" direction="left" data-svg-origin="15.5 16.399999618530273" transform="matrix(1,0,0,1,9,0)" style="transform-origin: 0px 0px;">
    <path vector-effect="non-scaling-stroke" d="M15.5,20.1l3.4,3.4l0.8-0.9l-1.9-2h6.7v-1.2h-6.7l1.9-2.1l-0.8-0.9L15.5,20.1z"></path>
    <path vector-effect="non-scaling-stroke" d="M15.5,20.1l3.4,3.4l0.8-0.9l-1.9-2h6.7v-1.2h-6.7l1.9-2.1l-0.8-0.9L15.5,20.1z" data-svg-origin="15.5 16.399999618530273" transform="matrix(1,0,0,1,13.5,0)" style="transform-origin: 0px 0px;"></path>
  </g>
</g>
  </g>

  
</svg>

      </div>
      <div class="navigation__companies-item navigation__companies-right icon__hover-trigger" data-animation="arrow-icon" data-audio-play="button2" style="pointer-events: none;">
        
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke" style="opacity: 0; visibility: hidden;"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <g mask="url(#arrow-mask)">
  <g class="arrow__animation-wrapper" direction="right" data-svg-origin="15.500000953674316 16.5" transform="matrix(1,0,0,1,-9,0)" style="transform-origin: 0px 0px;">
    <path vector-effect="non-scaling-stroke" d="M24.5,19.9l-3.4-3.4l-0.8,0.9l1.9,2h-6.7v1.2h6.7l-1.9,2.1l0.8,0.9L24.5,19.9z" data-svg-origin="15.500000953674316 16.5" transform="matrix(1,0,0,1,-13.5,0)" style="transform-origin: 0px 0px;"></path>
    <path vector-effect="non-scaling-stroke" d="M24.5,19.9l-3.4-3.4l-0.8,0.9l1.9,2h-6.7v1.2h6.7l-1.9,2.1l0.8,0.9L24.5,19.9z"></path>
  </g>
</g>
  </g>

  
</svg>

      </div>
    </div>
  </div>

  





      </main>
    

    <div class="loader">

  <button class="loader__item" data-target-loader="landing" data-allow-audio="true" data-audio-play="background" data-message="Click here to enter with audio">

    <svg class="loader__svg" viewbox="0 0 306.5 306.5" xmlns="http://www.w3.org/2000/svg">
      
      <g class="loader__loaded">

        <g class="loaded__dots-g">
          <path class="loaded__dots" d="M289.1,83.9c-4.9-9.7-10.9-18.7-17.7-27.1c-2.7-3.3-5.6-6.6-8.6-9.7 M44.5,260.2c13.6,13.9,29.9,25.1,48,33c18.6,8.1,39.1,12.6,60.7,12.6c10.9,0,21.5-1.1,31.7-3.3c7.5-1.6,14.8-3.7,21.8-6.3c2.5-0.9,4.9-1.9,7.3-2.9c9.3-4.1,18.2-9,26.4-14.8c22.3-15.5,40.2-36.9,51.6-61.8c2.2-4.7,4.1-9.6,5.8-14.5c1-3,2-6.1,2.8-9.2 M70.7,25c-8.3,5.3-16,11.5-23.1,18.3 M40.2,50.9c-9,9.9-16.7,21-22.8,33C6.7,104.7,0.8,128.3,0.8,153.2c0,27.6,7.4,53.6,20.2,75.9 M120.2,4.3c10.6-2.3,21.7-3.6,33-3.6c23.9,0,46.5,5.5,66.7,15.3c7.2,3.5,14,7.5,20.5,12" vector-effect="non-scaling-stroke"/>
        </g>

        <g class="loaded__circles">
          <circle class="loaded__circle" cx="153.2" cy="153.2" r="152.5" vector-effect="non-scaling-stroke"/>
          <circle class="loaded__circle" cx="153.2" cy="153.2" r="152.5" vector-effect="non-scaling-stroke"/>
          <circle class="loaded__circle" cx="153.2" cy="153.2" r="152.5" vector-effect="non-scaling-stroke"/>
          <circle class="loaded__circle" cx="153.2" cy="153.2" r="152.5" vector-effect="non-scaling-stroke"/>
          <circle class="loaded__circle" cx="153.2" cy="153.2" r="152.5" vector-effect="non-scaling-stroke"/>
        </g>
      </g>

      <g class="loader__loading">
        <circle class="loader__svg-static" cx="153.2" cy="153.2" r="152.5" vector-effect="non-scaling-stroke"/>
        <circle class="loader__svg-percent" cx="153.2" cy="153.2" r="152.5" vector-effect="non-scaling-stroke"/>
      </g>
    </svg>

    <div class="loader__center">
      <p class="loader__percent"><span>0</span>%</p>
      <p class="loader__start" data-animation="text">iniciar</p>
    </div>


  </button>

  <div class="loader__info">
    <p class="loader__audio-warning" data-animation="text">este site usa áudio para melhorar sua experiência.</p>
    <button data-message="Click here to enter without audio" data-target-loader="landing"><p class="loader__audio-disable" data-allow-audio="false" data-animation="text">continue sem áudio</p></button>
  </div>

</div>

    

    <!-- Intro -->
    

<div class="intro">

 <div class="intro__content" data-animation="y">

    <h3 class="intro__not-mobile" data-animation="text" data-animation-queue="0">A inovação de hoje é o legado de amanhã</h3>
    <h3 class="intro__only-mobile" data-animation="text" data-animation-queue="0">ICO</h3>
    <h2 data-animation="text" data-animation-queue="1">Numerals<br/>Token</h2>
    <p class="intro__not-mobile intro__paragraph" data-animation="paragraph" data-animation-queue="1">Investimento direto em startups e iniciativas de tecnologia criteriosamente selecionadas. Investimos em um ecossistema dedicado em viabilizar, apoiar e potencializar ideias inovadoras em negócios bem sucedidos.
</p>
    <p class="intro__only-mobile intro__paragraph">A inovação de hoje é o legado de amanhã.</p>
    
    <button class="intro__ui icon__hover-trigger" data-target-landing="overview" data-animation="arrow-icon" data-message="Click here to continue" data-audio-play="button2">
      <p data-animation="text" data-animation-queue="3">CRIAMOS O FUTURO</p>
      
<svg class="icon icon__round icon__size-big" viewbox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"/>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"/>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"/>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"/>

  <g class="icon__content">
    <g mask="url(#arrow-mask)">
  <g class="arrow__animation-wrapper" direction="right">
    <path vector-effect="non-scaling-stroke" d="M24.5,19.9l-3.4-3.4l-0.8,0.9l1.9,2h-6.7v1.2h6.7l-1.9,2.1l0.8,0.9L24.5,19.9z"/>
    <path vector-effect="non-scaling-stroke" d="M24.5,19.9l-3.4-3.4l-0.8,0.9l1.9,2h-6.7v1.2h6.7l-1.9,2.1l0.8,0.9L24.5,19.9z"/>
  </g>
</g>
  </g>

  
</svg>

    </button>
  </div>

</div>
    <!-- Lightbox -->
    <div class="lightbox-overlay"></div>
    <!-- Sectors UI -->
    

<div class="hidden navigation__sectors">

  <!-- Drag Icon -->
  <div class="drag__icon">
    
    <div><p data-animation="text"><div style="position:relative;display:inline-block;" class="animation__text-word"><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">d</div><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">r</div><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">a</div><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">g</div></div> <div style="position:relative;display:inline-block;" class="animation__text-word"><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">t</div><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">o</div></div> <div style="position:relative;display:inline-block;" class="animation__text-word"><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">e</div><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">x</div><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">p</div><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">l</div><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">o</div><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">r</div><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">e</div></div></p></div>
  </div>


  <button class="navigation__sectors-back-to-landing icon__hover-trigger navigation__not-device" data-target="overview" data-animation="arrow-icon" data-message="Move back to landing overview" data-audio-play="button2" style="pointer-events: all;">
    
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke" style="opacity: 0; visibility: hidden;"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <g mask="url(#arrow-mask)">
  <g class="arrow__animation-wrapper" direction="left" data-svg-origin="15.5 16.399999618530273" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px;">
    <path vector-effect="non-scaling-stroke" d="M15.5,20.1l3.4,3.4l0.8-0.9l-1.9-2h6.7v-1.2h-6.7l1.9-2.1l-0.8-0.9L15.5,20.1z" data-svg-origin="15.5 16.399999618530273" transform="matrix(1,0,0,1,0,0)" style="transform-origin: 0px 0px;"></path>
    <path vector-effect="non-scaling-stroke" d="M15.5,20.1l3.4,3.4l0.8-0.9l-1.9-2h6.7v-1.2h-6.7l1.9-2.1l-0.8-0.9L15.5,20.1z" data-svg-origin="15.5 16.399999618530273" transform="matrix(1,0,0,1,13.5,0)" style="transform-origin: 0px 0px;"></path>
  </g>
</g>
  </g>

  
</svg>

    <p data-animation="text"><div style="position:relative;display:inline-block;" class="animation__text-word"><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">V</div><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">i</div><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">e</div><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">w</div></div> <div style="position:relative;display:inline-block;" class="animation__text-word"><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">A</div><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">l</div><div style="position: relative; display: inline-block; transform: translate(0%, -150%);" class="animation__text-char">l</div></div></p>
  </button>


  
    <button data-audio-play="button" class="navigation__sectors-item icon__hover-trigger navigation__not-device" data-sector="buildchain" style="--icon-color: #4676f0" data-message="Move to blueyard sector">
      
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

 <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    
<path d="M31.3,19.8L31.3,19.8C31.3,19.7,31.3,19.7,31.3,19.8c0-0.1,0-0.1,0-0.1c0,0,0-0.1,0-0.1l0,0L20.1,8.4c0,0,0,0,0,0l0,0
	c0,0-0.1,0-0.1,0l0,0c0,0,0,0-0.1,0l0,0c0,0,0,0,0,0l0,0c0,0-0.1,0-0.1,0l0,0c0,0-0.1,0-0.1,0.1L8.3,19.6c0,0-0.1,0.1-0.1,0.1
	c0,0,0,0,0,0.1l0,0.1c0,0,0,0.1,0,0.1l0,0c0,0,0,0.1,0,0.1l0,0c0,0,0,0,0,0l0,0l11.2,11.2l0,0c0,0,0.1,0,0.1,0.1c0,0,0,0,0,0l0,0
	c0,0,0.1,0,0.1,0h0c0.1,0,0.2-0.1,0.3-0.1l11.1-11.1l0,0v0c0,0,0,0,0,0c0,0,0,0,0,0l0,0c0,0,0-0.1,0-0.1c0,0,0,0,0,0
	C31.3,19.9,31.3,19.8,31.3,19.8C31.3,19.8,31.3,19.8,31.3,19.8 M9.7,19.9l6.7-2.6l1,4.3L9.7,19.9z M19.1,29.7l-9.5-9.5l7.7,1.7
	L19.1,29.7z M10.3,18.7l8.4-8.4l-2.4,6L10.3,18.7z M21.7,18.2l1,4.5l-4.5-1l-1-4.5L21.7,18.2z M29.9,20.1l-6.8,2.7l-1-4.4L29.9,20.1
	z M21.9,17.4l-1.7-7.7l9.5,9.5L21.9,17.4z M17.2,16.4l2.6-6.7l1.7,7.6L17.2,16.4z M29.6,20.6l-9.1,9.1l2.6-6.6L29.6,20.6z
	 M22.7,23.2L20,30l-1.7-7.8L22.7,23.2z M19.7,8.4L19.7,8.4L19.7,8.4L19.7,8.4z M31.2,20L31.2,20L31.2,20L31.2,20z"/>

  </g>

   
    <g class="icon__content icon__content-shine">
      


<path d="M31.3,19.8L31.3,19.8C31.3,19.7,31.3,19.7,31.3,19.8c0-0.1,0-0.1,0-0.1c0,0,0-0.1,0-0.1l0,0L20.1,8.4c0,0,0,0,0,0l0,0
	c0,0-0.1,0-0.1,0l0,0c0,0,0,0-0.1,0l0,0c0,0,0,0,0,0l0,0c0,0-0.1,0-0.1,0l0,0c0,0-0.1,0-0.1,0.1L8.3,19.6c0,0-0.1,0.1-0.1,0.1
	c0,0,0,0,0,0.1l0,0.1c0,0,0,0.1,0,0.1l0,0c0,0,0,0.1,0,0.1l0,0c0,0,0,0,0,0l0,0l11.2,11.2l0,0c0,0,0.1,0,0.1,0.1c0,0,0,0,0,0l0,0
	c0,0,0.1,0,0.1,0h0c0.1,0,0.2-0.1,0.3-0.1l11.1-11.1l0,0v0c0,0,0,0,0,0c0,0,0,0,0,0l0,0c0,0,0-0.1,0-0.1c0,0,0,0,0,0
	C31.3,19.9,31.3,19.8,31.3,19.8C31.3,19.8,31.3,19.8,31.3,19.8 M9.7,19.9l6.7-2.6l1,4.3L9.7,19.9z M19.1,29.7l-9.5-9.5l7.7,1.7
	L19.1,29.7z M10.3,18.7l8.4-8.4l-2.4,6L10.3,18.7z M21.7,18.2l1,4.5l-4.5-1l-1-4.5L21.7,18.2z M29.9,20.1l-6.8,2.7l-1-4.4L29.9,20.1
	z M21.9,17.4l-1.7-7.7l9.5,9.5L21.9,17.4z M17.2,16.4l2.6-6.7l1.7,7.6L17.2,16.4z M29.6,20.6l-9.1,9.1l2.6-6.6L29.6,20.6z
	 M22.7,23.2L20,30l-1.7-7.8L22.7,23.2z M19.7,8.4L19.7,8.4L19.7,8.4L19.7,8.4z M31.2,20L31.2,20L31.2,20L31.2,20z"/>

    </g>

    <g class="icon__content icon__content-shine-permanent">
      



  <path d="M31.3,19.8L31.3,19.8C31.3,19.7,31.3,19.7,31.3,19.8c0-0.1,0-0.1,0-0.1c0,0,0-0.1,0-0.1l0,0L20.1,8.4c0,0,0,0,0,0l0,0
	c0,0-0.1,0-0.1,0l0,0c0,0,0,0-0.1,0l0,0c0,0,0,0,0,0l0,0c0,0-0.1,0-0.1,0l0,0c0,0-0.1,0-0.1,0.1L8.3,19.6c0,0-0.1,0.1-0.1,0.1
	c0,0,0,0,0,0.1l0,0.1c0,0,0,0.1,0,0.1l0,0c0,0,0,0.1,0,0.1l0,0c0,0,0,0,0,0l0,0l11.2,11.2l0,0c0,0,0.1,0,0.1,0.1c0,0,0,0,0,0l0,0
	c0,0,0.1,0,0.1,0h0c0.1,0,0.2-0.1,0.3-0.1l11.1-11.1l0,0v0c0,0,0,0,0,0c0,0,0,0,0,0l0,0c0,0,0-0.1,0-0.1c0,0,0,0,0,0
	C31.3,19.9,31.3,19.8,31.3,19.8C31.3,19.8,31.3,19.8,31.3,19.8 M9.7,19.9l6.7-2.6l1,4.3L9.7,19.9z M19.1,29.7l-9.5-9.5l7.7,1.7
	L19.1,29.7z M10.3,18.7l8.4-8.4l-2.4,6L10.3,18.7z M21.7,18.2l1,4.5l-4.5-1l-1-4.5L21.7,18.2z M29.9,20.1l-6.8,2.7l-1-4.4L29.9,20.1
	z M21.9,17.4l-1.7-7.7l9.5,9.5L21.9,17.4z M17.2,16.4l2.6-6.7l1.7,7.6L17.2,16.4z M29.6,20.6l-9.1,9.1l2.6-6.6L29.6,20.6z
	 M22.7,23.2L20,30l-1.7-7.8L22.7,23.2z M19.7,8.4L19.7,8.4L19.7,8.4L19.7,8.4z M31.2,20L31.2,20L31.2,20L31.2,20z"/>

    </g>
  
</svg>

      <div class="dot" style="--dot: #4676f0;" aria-hidden="true"></div>
    </button>
  
    <button data-audio-play="button" class="navigation__sectors-item icon__hover-trigger navigation__not-device sector__level-2" data-sector="crypto" style="--icon-color: #0064b9" data-message="Move to crypto sector">
      
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    

<path d="M29.5,18.1v-3.8h-3.8v1.2l-3.8-3.2v-1.7h-3.8v1.7l-3.8,3.2v-1.1h-3.8v3.8H12v3.8h-1.5v3.8h3.8v-1l3.8,3.2v1.6h3.8v-1.6
l3.8-3.2v1h3.8v-3.8h-1.4v-3.8H29.5z M26.5,15.1h2.2v2.2h-2.2V15.1z M25.4,16.2l-3.5,2.9v-1.1h-1.5v-3.8h1.5v-1L25.4,16.2z
M18.9,21.1v-2.2h2.2v2.2H18.9z M18.9,11.3h2.2v2.2h-2.2V11.3z M19.6,14.3v3.8h-1.5v1.1l-3.6-3l3.6-3v1.1L19.6,14.3z M11.3,15.1
h2.2v2.2h-2.2V15.1z M12.8,18.1h1.5v-1l3.5,2.9l-3.5,2.9v-1h-1.5V18.1z M13.5,24.9h-2.2v-2.2h2.2V24.9z M14.5,23.8l3.6-3.1v1.1
h1.5v3.8h-1.5v1.2L14.5,23.8z M21.1,28.7h-2.2v-2.2h2.2L21.1,28.7z M20.4,25.7v-3.8h1.5v-1.1l3.6,3l-3.6,3v-1.2H20.4z M28.7,24.9
h-2.2v-2.2h2.2V24.9z M27.3,21.9h-1.6V23l-3.5-3l3.5-3v1.1h1.6V21.9z"></path>
  </g>

   
    <g class="icon__content icon__content-shine">
      

<path d="M29.5,18.1v-3.8h-3.8v1.2l-3.8-3.2v-1.7h-3.8v1.7l-3.8,3.2v-1.1h-3.8v3.8H12v3.8h-1.5v3.8h3.8v-1l3.8,3.2v1.6h3.8v-1.6
l3.8-3.2v1h3.8v-3.8h-1.4v-3.8H29.5z M26.5,15.1h2.2v2.2h-2.2V15.1z M25.4,16.2l-3.5,2.9v-1.1h-1.5v-3.8h1.5v-1L25.4,16.2z
M18.9,21.1v-2.2h2.2v2.2H18.9z M18.9,11.3h2.2v2.2h-2.2V11.3z M19.6,14.3v3.8h-1.5v1.1l-3.6-3l3.6-3v1.1L19.6,14.3z M11.3,15.1
h2.2v2.2h-2.2V15.1z M12.8,18.1h1.5v-1l3.5,2.9l-3.5,2.9v-1h-1.5V18.1z M13.5,24.9h-2.2v-2.2h2.2V24.9z M14.5,23.8l3.6-3.1v1.1
h1.5v3.8h-1.5v1.2L14.5,23.8z M21.1,28.7h-2.2v-2.2h2.2L21.1,28.7z M20.4,25.7v-3.8h1.5v-1.1l3.6,3l-3.6,3v-1.2H20.4z M28.7,24.9
h-2.2v-2.2h2.2V24.9z M27.3,21.9h-1.6V23l-3.5-3l3.5-3v1.1h1.6V21.9z"></path>
    </g>

    <g class="icon__content icon__content-shine-permanent">
      

<path d="M29.5,18.1v-3.8h-3.8v1.2l-3.8-3.2v-1.7h-3.8v1.7l-3.8,3.2v-1.1h-3.8v3.8H12v3.8h-1.5v3.8h3.8v-1l3.8,3.2v1.6h3.8v-1.6
l3.8-3.2v1h3.8v-3.8h-1.4v-3.8H29.5z M26.5,15.1h2.2v2.2h-2.2V15.1z M25.4,16.2l-3.5,2.9v-1.1h-1.5v-3.8h1.5v-1L25.4,16.2z
M18.9,21.1v-2.2h2.2v2.2H18.9z M18.9,11.3h2.2v2.2h-2.2V11.3z M19.6,14.3v3.8h-1.5v1.1l-3.6-3l3.6-3v1.1L19.6,14.3z M11.3,15.1
h2.2v2.2h-2.2V15.1z M12.8,18.1h1.5v-1l3.5,2.9l-3.5,2.9v-1h-1.5V18.1z M13.5,24.9h-2.2v-2.2h2.2V24.9z M14.5,23.8l3.6-3.1v1.1
h1.5v3.8h-1.5v1.2L14.5,23.8z M21.1,28.7h-2.2v-2.2h2.2L21.1,28.7z M20.4,25.7v-3.8h1.5v-1.1l3.6,3l-3.6,3v-1.2H20.4z M28.7,24.9
h-2.2v-2.2h2.2V24.9z M27.3,21.9h-1.6V23l-3.5-3l3.5-3v1.1h1.6V21.9z"></path>
    </g>
  
</svg>

      <div class="dot" style="--dot: #0064b9;" aria-hidden="true"></div>
    </button>
  
    <button data-audio-play="button" class="navigation__sectors-item icon__hover-trigger navigation__not-device sector__level-3" data-sector="biology" style="--icon-color: #d072f1" data-message="Move to biology sector">
      
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    

<path d="M23.8,12.5c0,0-0.1-0.1-0.1-0.1c-0.1-0.1-0.2-0.1-0.3-0.1c-0.2,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.1,0.2-0.1,0.4
c0,0.1,0,0.3,0.1,0.4c0.1,0.1,0.1,0.1,0.2,0.2l4.3,4.3c0,0,0.1,0.1,0.1,0.1l0.1,0.1L27.4,18c-0.3,0.2-0.5,0.4-0.8,0.6
c-0.3,0.2-0.6,0.3-0.9,0.5l-0.1,0l0,0c0,0-0.1-0.1-0.2-0.2l-2.6-2.7l-0.7-0.7c-0.1-0.1-0.3-0.2-0.4-0.2c-0.2,0-0.5,0.2-0.5,0.4
l0,0c0,0.1,0,0.1,0,0.2c0,0.2,0.1,0.3,0.2,0.4c0.2,0.2,0.3,0.3,0.5,0.5l2.4,2.4c0.1,0.1,0.1,0.1,0.2,0.2l0.1,0.1l-0.1,0
c-0.5,0.1-1.1,0.2-1.6,0.1c-0.7,0-1.4-0.1-2.1-0.2l-0.1,0l0-0.1c0-0.1,0-0.2,0-0.3c-0.1-0.6-0.1-1.3-0.1-1.9c0-0.1,0-0.3,0-0.4
c0-0.4,0.1-0.7,0.1-1.1c0.2-0.9,0.5-1.8,1-2.7c0.6-1,1.5-1.8,2.6-2.3c0.2-0.1,0.3-0.1,0.5-0.2c0.2-0.1,0.3-0.3,0.3-0.5
c0-0.2-0.1-0.3-0.2-0.4l0,0c-0.1-0.1-0.2-0.2-0.4-0.2c-0.1,0-0.2,0-0.2,0c-1.5,0.6-2.7,1.6-3.5,2.9c-0.7,1.2-1.2,2.5-1.3,3.8
c0,0.3,0,0.6,0,1c0,0.5,0,0.9,0.1,1.4c0,0.2,0,0.4,0.1,0.6l0,0.1h-0.1h-0.1H19c-0.4,0-0.9-0.1-1.3-0.1c-0.2,0-0.3,0-0.5,0
c-0.5,0-1.1,0-1.6,0.1c-1.2,0.2-2.4,0.7-3.4,1.5c-1.1,0.8-1.9,1.8-2.4,3.1c-0.1,0.1-0.1,0.3-0.2,0.4l0,0c0,0,0,0.1,0,0.1
c0,0.2,0.1,0.4,0.3,0.5c0.1,0,0.2,0.1,0.3,0.1c0.2,0,0.3-0.1,0.4-0.2c0.1-0.1,0.1-0.2,0.1-0.2c0.2-0.5,0.4-1,0.7-1.4
c0-0.1,0.1-0.1,0.1-0.2l0.1-0.1l0.1,0.1c0.1,0.1,0.1,0.2,0.2,0.2c1.4,1.4,2.8,2.9,4.2,4.3c0,0,0.1,0.1,0.1,0.1
c0.2,0.2,0.5,0.2,0.7,0c0.1-0.1,0.2-0.3,0.2-0.4c0-0.1,0-0.2-0.1-0.3c0-0.1-0.1-0.1-0.2-0.2l-4.3-4.3c0,0-0.1-0.1-0.1-0.2
l-0.1-0.1l0.1-0.1c0.5-0.4,1.1-0.8,1.7-1.1l0.1,0l0,0c0,0,0.1,0.1,0.1,0.1l2.9,3c0.2,0.2,0.4,0.4,0.6,0.6
c0.2,0.2,0.5,0.2,0.7,0.1c0.2-0.1,0.3-0.3,0.3-0.5c0-0.1,0-0.1,0-0.2c0-0.1-0.1-0.2-0.2-0.3c-0.9-1-1.9-1.9-2.8-2.9
c0,0-0.1-0.1-0.1-0.2l-0.1-0.1l0.1,0l0,0c0,0,0,0,0.1,0c0.5-0.1,0.9-0.1,1.4-0.1h0.1c0.7,0,1.4,0.1,2,0.2c0,0,0.1,0,0.1,0
c0,0,0,0,0.1,0.1c0,0,0.1,0.1,0.1,0.1c0.1,0.6,0.1,1.1,0.2,1.7c0,0.1,0,0.3,0,0.4c0,0.4,0,0.8-0.1,1.2c-0.2,1.2-0.6,2.3-1.3,3.3
c-0.7,0.9-1.6,1.7-2.7,2.1c-0.1,0-0.1,0.1-0.2,0.1c-0.2,0.1-0.3,0.3-0.3,0.5c0,0.1,0,0.2,0,0.2c0.1,0.2,0.3,0.3,0.5,0.3
c0.1,0,0.1,0,0.2,0c0.5-0.2,1-0.4,1.4-0.7c0.9-0.6,1.7-1.4,2.2-2.4c0.8-1.3,1.2-2.8,1.2-4.3l0,0c0,0,0-0.1,0-0.1
c0-0.2,0-0.5,0-0.7c0-0.3,0-0.6-0.1-0.8c0-0.2,0-0.4-0.1-0.6l0-0.1l0.1,0c0.2,0,0.4,0,0.6,0.1c0.5,0.1,0.9,0.1,1.4,0.1
c0.2,0,0.4,0,0.5,0c0.7,0,1.4-0.2,2-0.4c1.3-0.4,2.4-1.1,3.3-2c0.7-0.7,1.2-1.6,1.6-2.6l0,0l0,0c0-0.1,0-0.2,0.1-0.2
c0,0,0-0.1,0-0.1c0-0.1-0.1-0.2-0.2-0.3c-0.1-0.1-0.2-0.1-0.3-0.2c0,0-0.1,0-0.1,0c-0.1,0-0.2,0-0.3,0.1
c-0.1,0.1-0.2,0.2-0.2,0.3c0,0,0,0.1,0,0.1c-0.2,0.5-0.4,0.9-0.7,1.4c0,0-0.1,0.1-0.1,0.1l-0.1,0.1L28.2,17
c0-0.1-0.1-0.1-0.1-0.2c-0.3-0.3-0.5-0.5-0.8-0.8c-0.2-0.2-0.4-0.4-0.6-0.6c-0.2-0.2-0.3-0.3-0.5-0.5
C25.4,14.2,24.6,13.3,23.8,12.5z"></path>
  </g>

   
    <g class="icon__content icon__content-shine">
      

<path d="M23.8,12.5c0,0-0.1-0.1-0.1-0.1c-0.1-0.1-0.2-0.1-0.3-0.1c-0.2,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.1,0.2-0.1,0.4
c0,0.1,0,0.3,0.1,0.4c0.1,0.1,0.1,0.1,0.2,0.2l4.3,4.3c0,0,0.1,0.1,0.1,0.1l0.1,0.1L27.4,18c-0.3,0.2-0.5,0.4-0.8,0.6
c-0.3,0.2-0.6,0.3-0.9,0.5l-0.1,0l0,0c0,0-0.1-0.1-0.2-0.2l-2.6-2.7l-0.7-0.7c-0.1-0.1-0.3-0.2-0.4-0.2c-0.2,0-0.5,0.2-0.5,0.4
l0,0c0,0.1,0,0.1,0,0.2c0,0.2,0.1,0.3,0.2,0.4c0.2,0.2,0.3,0.3,0.5,0.5l2.4,2.4c0.1,0.1,0.1,0.1,0.2,0.2l0.1,0.1l-0.1,0
c-0.5,0.1-1.1,0.2-1.6,0.1c-0.7,0-1.4-0.1-2.1-0.2l-0.1,0l0-0.1c0-0.1,0-0.2,0-0.3c-0.1-0.6-0.1-1.3-0.1-1.9c0-0.1,0-0.3,0-0.4
c0-0.4,0.1-0.7,0.1-1.1c0.2-0.9,0.5-1.8,1-2.7c0.6-1,1.5-1.8,2.6-2.3c0.2-0.1,0.3-0.1,0.5-0.2c0.2-0.1,0.3-0.3,0.3-0.5
c0-0.2-0.1-0.3-0.2-0.4l0,0c-0.1-0.1-0.2-0.2-0.4-0.2c-0.1,0-0.2,0-0.2,0c-1.5,0.6-2.7,1.6-3.5,2.9c-0.7,1.2-1.2,2.5-1.3,3.8
c0,0.3,0,0.6,0,1c0,0.5,0,0.9,0.1,1.4c0,0.2,0,0.4,0.1,0.6l0,0.1h-0.1h-0.1H19c-0.4,0-0.9-0.1-1.3-0.1c-0.2,0-0.3,0-0.5,0
c-0.5,0-1.1,0-1.6,0.1c-1.2,0.2-2.4,0.7-3.4,1.5c-1.1,0.8-1.9,1.8-2.4,3.1c-0.1,0.1-0.1,0.3-0.2,0.4l0,0c0,0,0,0.1,0,0.1
c0,0.2,0.1,0.4,0.3,0.5c0.1,0,0.2,0.1,0.3,0.1c0.2,0,0.3-0.1,0.4-0.2c0.1-0.1,0.1-0.2,0.1-0.2c0.2-0.5,0.4-1,0.7-1.4
c0-0.1,0.1-0.1,0.1-0.2l0.1-0.1l0.1,0.1c0.1,0.1,0.1,0.2,0.2,0.2c1.4,1.4,2.8,2.9,4.2,4.3c0,0,0.1,0.1,0.1,0.1
c0.2,0.2,0.5,0.2,0.7,0c0.1-0.1,0.2-0.3,0.2-0.4c0-0.1,0-0.2-0.1-0.3c0-0.1-0.1-0.1-0.2-0.2l-4.3-4.3c0,0-0.1-0.1-0.1-0.2
l-0.1-0.1l0.1-0.1c0.5-0.4,1.1-0.8,1.7-1.1l0.1,0l0,0c0,0,0.1,0.1,0.1,0.1l2.9,3c0.2,0.2,0.4,0.4,0.6,0.6
c0.2,0.2,0.5,0.2,0.7,0.1c0.2-0.1,0.3-0.3,0.3-0.5c0-0.1,0-0.1,0-0.2c0-0.1-0.1-0.2-0.2-0.3c-0.9-1-1.9-1.9-2.8-2.9
c0,0-0.1-0.1-0.1-0.2l-0.1-0.1l0.1,0l0,0c0,0,0,0,0.1,0c0.5-0.1,0.9-0.1,1.4-0.1h0.1c0.7,0,1.4,0.1,2,0.2c0,0,0.1,0,0.1,0
c0,0,0,0,0.1,0.1c0,0,0.1,0.1,0.1,0.1c0.1,0.6,0.1,1.1,0.2,1.7c0,0.1,0,0.3,0,0.4c0,0.4,0,0.8-0.1,1.2c-0.2,1.2-0.6,2.3-1.3,3.3
c-0.7,0.9-1.6,1.7-2.7,2.1c-0.1,0-0.1,0.1-0.2,0.1c-0.2,0.1-0.3,0.3-0.3,0.5c0,0.1,0,0.2,0,0.2c0.1,0.2,0.3,0.3,0.5,0.3
c0.1,0,0.1,0,0.2,0c0.5-0.2,1-0.4,1.4-0.7c0.9-0.6,1.7-1.4,2.2-2.4c0.8-1.3,1.2-2.8,1.2-4.3l0,0c0,0,0-0.1,0-0.1
c0-0.2,0-0.5,0-0.7c0-0.3,0-0.6-0.1-0.8c0-0.2,0-0.4-0.1-0.6l0-0.1l0.1,0c0.2,0,0.4,0,0.6,0.1c0.5,0.1,0.9,0.1,1.4,0.1
c0.2,0,0.4,0,0.5,0c0.7,0,1.4-0.2,2-0.4c1.3-0.4,2.4-1.1,3.3-2c0.7-0.7,1.2-1.6,1.6-2.6l0,0l0,0c0-0.1,0-0.2,0.1-0.2
c0,0,0-0.1,0-0.1c0-0.1-0.1-0.2-0.2-0.3c-0.1-0.1-0.2-0.1-0.3-0.2c0,0-0.1,0-0.1,0c-0.1,0-0.2,0-0.3,0.1
c-0.1,0.1-0.2,0.2-0.2,0.3c0,0,0,0.1,0,0.1c-0.2,0.5-0.4,0.9-0.7,1.4c0,0-0.1,0.1-0.1,0.1l-0.1,0.1L28.2,17
c0-0.1-0.1-0.1-0.1-0.2c-0.3-0.3-0.5-0.5-0.8-0.8c-0.2-0.2-0.4-0.4-0.6-0.6c-0.2-0.2-0.3-0.3-0.5-0.5
C25.4,14.2,24.6,13.3,23.8,12.5z"></path>
    </g>

    <g class="icon__content icon__content-shine-permanent">
      

<path d="M23.8,12.5c0,0-0.1-0.1-0.1-0.1c-0.1-0.1-0.2-0.1-0.3-0.1c-0.2,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.1,0.2-0.1,0.4
c0,0.1,0,0.3,0.1,0.4c0.1,0.1,0.1,0.1,0.2,0.2l4.3,4.3c0,0,0.1,0.1,0.1,0.1l0.1,0.1L27.4,18c-0.3,0.2-0.5,0.4-0.8,0.6
c-0.3,0.2-0.6,0.3-0.9,0.5l-0.1,0l0,0c0,0-0.1-0.1-0.2-0.2l-2.6-2.7l-0.7-0.7c-0.1-0.1-0.3-0.2-0.4-0.2c-0.2,0-0.5,0.2-0.5,0.4
l0,0c0,0.1,0,0.1,0,0.2c0,0.2,0.1,0.3,0.2,0.4c0.2,0.2,0.3,0.3,0.5,0.5l2.4,2.4c0.1,0.1,0.1,0.1,0.2,0.2l0.1,0.1l-0.1,0
c-0.5,0.1-1.1,0.2-1.6,0.1c-0.7,0-1.4-0.1-2.1-0.2l-0.1,0l0-0.1c0-0.1,0-0.2,0-0.3c-0.1-0.6-0.1-1.3-0.1-1.9c0-0.1,0-0.3,0-0.4
c0-0.4,0.1-0.7,0.1-1.1c0.2-0.9,0.5-1.8,1-2.7c0.6-1,1.5-1.8,2.6-2.3c0.2-0.1,0.3-0.1,0.5-0.2c0.2-0.1,0.3-0.3,0.3-0.5
c0-0.2-0.1-0.3-0.2-0.4l0,0c-0.1-0.1-0.2-0.2-0.4-0.2c-0.1,0-0.2,0-0.2,0c-1.5,0.6-2.7,1.6-3.5,2.9c-0.7,1.2-1.2,2.5-1.3,3.8
c0,0.3,0,0.6,0,1c0,0.5,0,0.9,0.1,1.4c0,0.2,0,0.4,0.1,0.6l0,0.1h-0.1h-0.1H19c-0.4,0-0.9-0.1-1.3-0.1c-0.2,0-0.3,0-0.5,0
c-0.5,0-1.1,0-1.6,0.1c-1.2,0.2-2.4,0.7-3.4,1.5c-1.1,0.8-1.9,1.8-2.4,3.1c-0.1,0.1-0.1,0.3-0.2,0.4l0,0c0,0,0,0.1,0,0.1
c0,0.2,0.1,0.4,0.3,0.5c0.1,0,0.2,0.1,0.3,0.1c0.2,0,0.3-0.1,0.4-0.2c0.1-0.1,0.1-0.2,0.1-0.2c0.2-0.5,0.4-1,0.7-1.4
c0-0.1,0.1-0.1,0.1-0.2l0.1-0.1l0.1,0.1c0.1,0.1,0.1,0.2,0.2,0.2c1.4,1.4,2.8,2.9,4.2,4.3c0,0,0.1,0.1,0.1,0.1
c0.2,0.2,0.5,0.2,0.7,0c0.1-0.1,0.2-0.3,0.2-0.4c0-0.1,0-0.2-0.1-0.3c0-0.1-0.1-0.1-0.2-0.2l-4.3-4.3c0,0-0.1-0.1-0.1-0.2
l-0.1-0.1l0.1-0.1c0.5-0.4,1.1-0.8,1.7-1.1l0.1,0l0,0c0,0,0.1,0.1,0.1,0.1l2.9,3c0.2,0.2,0.4,0.4,0.6,0.6
c0.2,0.2,0.5,0.2,0.7,0.1c0.2-0.1,0.3-0.3,0.3-0.5c0-0.1,0-0.1,0-0.2c0-0.1-0.1-0.2-0.2-0.3c-0.9-1-1.9-1.9-2.8-2.9
c0,0-0.1-0.1-0.1-0.2l-0.1-0.1l0.1,0l0,0c0,0,0,0,0.1,0c0.5-0.1,0.9-0.1,1.4-0.1h0.1c0.7,0,1.4,0.1,2,0.2c0,0,0.1,0,0.1,0
c0,0,0,0,0.1,0.1c0,0,0.1,0.1,0.1,0.1c0.1,0.6,0.1,1.1,0.2,1.7c0,0.1,0,0.3,0,0.4c0,0.4,0,0.8-0.1,1.2c-0.2,1.2-0.6,2.3-1.3,3.3
c-0.7,0.9-1.6,1.7-2.7,2.1c-0.1,0-0.1,0.1-0.2,0.1c-0.2,0.1-0.3,0.3-0.3,0.5c0,0.1,0,0.2,0,0.2c0.1,0.2,0.3,0.3,0.5,0.3
c0.1,0,0.1,0,0.2,0c0.5-0.2,1-0.4,1.4-0.7c0.9-0.6,1.7-1.4,2.2-2.4c0.8-1.3,1.2-2.8,1.2-4.3l0,0c0,0,0-0.1,0-0.1
c0-0.2,0-0.5,0-0.7c0-0.3,0-0.6-0.1-0.8c0-0.2,0-0.4-0.1-0.6l0-0.1l0.1,0c0.2,0,0.4,0,0.6,0.1c0.5,0.1,0.9,0.1,1.4,0.1
c0.2,0,0.4,0,0.5,0c0.7,0,1.4-0.2,2-0.4c1.3-0.4,2.4-1.1,3.3-2c0.7-0.7,1.2-1.6,1.6-2.6l0,0l0,0c0-0.1,0-0.2,0.1-0.2
c0,0,0-0.1,0-0.1c0-0.1-0.1-0.2-0.2-0.3c-0.1-0.1-0.2-0.1-0.3-0.2c0,0-0.1,0-0.1,0c-0.1,0-0.2,0-0.3,0.1
c-0.1,0.1-0.2,0.2-0.2,0.3c0,0,0,0.1,0,0.1c-0.2,0.5-0.4,0.9-0.7,1.4c0,0-0.1,0.1-0.1,0.1l-0.1,0.1L28.2,17
c0-0.1-0.1-0.1-0.1-0.2c-0.3-0.3-0.5-0.5-0.8-0.8c-0.2-0.2-0.4-0.4-0.6-0.6c-0.2-0.2-0.3-0.3-0.5-0.5
C25.4,14.2,24.6,13.3,23.8,12.5z"></path>
    </g>
  
</svg>

      <div class="dot" style="--dot: #d072f1;" aria-hidden="true"></div>
    </button>
  
    <button data-audio-play="button" class="navigation__sectors-item icon__hover-trigger navigation__not-device sector__level-3" data-sector="engineering" style="--icon-color: #9f5ef1" data-message="Move to engineering sector">
      
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    

<path d="M30.8,19.5c-0.1-0.3-0.3-0.5-0.5-0.7c-0.2-0.2-0.4-0.4-0.7-0.5c-0.5-0.3-1.1-0.5-1.7-0.7
  c-0.8-0.3-1.6-0.4-2.5-0.6l0.1-0.2c0.3-0.7,0.6-1.5,0.8-2.2c0.2-0.6,0.3-1.2,0.3-1.8c0-0.3,0-0.7-0.2-1c-0.1-0.2-0.1-0.3-0.2-0.4
  c-0.1-0.1-0.2-0.2-0.4-0.3c-0.1-0.1-0.3-0.1-0.4-0.2c-0.1,0-0.3-0.1-0.4-0.1c-0.3,0-0.6,0.1-0.8,0.2c-0.6,0.2-1.1,0.5-1.6,0.9
  c-0.8,0.6-1.7,1.5-2.7,2.6c-0.5-0.5-1-1-1.4-1.5c-0.6-0.6-1.3-1.1-2-1.6c-0.3-0.2-0.6-0.3-0.9-0.4c-0.3-0.1-0.6-0.2-0.8-0.2
  c-0.1,0-0.3,0-0.4,0.1c-0.1,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.3,0.2-0.4,0.3c-0.1,0.2-0.2,0.4-0.3,0.7c-0.1,0.3-0.1,0.5-0.1,0.8
  c0,0.6,0.1,1.2,0.3,1.8c0.2,0.9,0.5,1.7,0.9,2.5c-0.4,0.1-0.8,0.1-1.1,0.2c-0.5,0.1-1.1,0.3-1.6,0.5c-0.7,0.3-1.3,0.6-1.8,0.9
  c-0.2,0.2-0.4,0.4-0.5,0.6c-0.1,0.2-0.2,0.5-0.2,0.7c0,0.2,0,0.3,0.1,0.5c0.1,0.3,0.3,0.5,0.5,0.7c0.2,0.2,0.4,0.4,0.7,0.5
  c0.5,0.3,1.1,0.5,1.7,0.7c0.8,0.2,1.5,0.4,2.3,0.6c-0.1,0.1-0.1,0.3-0.2,0.4c-0.3,0.7-0.6,1.5-0.8,2.2c-0.2,0.6-0.3,1.2-0.3,1.8
  c0,0.3,0,0.7,0.2,1c0.1,0.2,0.1,0.3,0.2,0.4c0.1,0.1,0.2,0.2,0.4,0.3l0,0c0.1,0.1,0.3,0.1,0.4,0.2c0.1,0,0.3,0.1,0.4,0.1
  c0.3,0,0.6-0.1,0.8-0.2c0.6-0.2,1.1-0.5,1.6-0.9c0.8-0.6,1.7-1.5,2.7-2.6c0.5,0.5,1,1,1.4,1.5c0.6,0.6,1.3,1.1,2,1.6
  c0.3,0.2,0.6,0.3,0.9,0.4c0.3,0.1,0.6,0.2,0.8,0.2c0.1,0,0.3,0,0.4-0.1c0.1,0,0.3-0.1,0.4-0.2l-0.3-0.4l0.3,0.4
  c0.1-0.1,0.3-0.2,0.4-0.3c0.1-0.2,0.2-0.4,0.3-0.7c0.1-0.3,0.1-0.5,0.1-0.8c0-0.6-0.1-1.2-0.3-1.8c-0.2-0.9-0.5-1.7-0.9-2.6
  c0.5-0.1,0.9-0.2,1.3-0.3c0.5-0.1,1.1-0.3,1.6-0.5c0.7-0.3,1.3-0.6,1.8-0.9c0.2-0.2,0.4-0.4,0.5-0.6c0.1-0.2,0.2-0.5,0.2-0.8
  C30.9,19.8,30.9,19.6,30.8,19.5z M22,13.5c0.6-0.5,1.2-1,1.8-1.4c0.2-0.1,0.5-0.3,0.7-0.4c0.2-0.1,0.3-0.1,0.5-0.1
  c0.1,0,0.1,0,0.2,0c0,0,0.1,0,0.1,0.1c0,0,0.1,0.1,0.1,0.1c0.1,0.1,0.1,0.2,0.1,0.3c0,0.2,0.1,0.4,0.1,0.6c0,0.5-0.1,1.1-0.2,1.6
  c-0.2,0.9-0.5,1.7-0.9,2.6l-0.1,0c-0.8-0.1-1.8-0.2-2.7-0.2c-0.4-0.5-0.8-1.1-1.2-1.5C21,14.4,21.5,13.9,22,13.5z M22,21.4
  c-0.2,0.4-0.5,0.7-0.7,1.1c-0.4,0-0.8,0-1.3,0c-0.5,0-1,0-1.5,0c-0.2-0.3-0.5-0.7-0.7-1.1c-0.3-0.5-0.6-0.9-0.9-1.4
  c0.3-0.5,0.5-0.9,0.8-1.4c0.3-0.4,0.5-0.8,0.8-1.2c0.5,0,0.9,0,1.4,0c0.4,0,0.8,0,1.2,0c0.3,0.4,0.5,0.8,0.8,1.2
  c0.3,0.5,0.6,0.9,0.8,1.4C22.6,20.5,22.3,20.9,22,21.4L22,21.4z M23.4,20.9c0.2,0.4,0.5,0.9,0.7,1.3c-0.5,0.1-1,0.1-1.6,0.2
  c0.1-0.2,0.2-0.3,0.3-0.5C23,21.6,23.2,21.2,23.4,20.9L23.4,20.9z M20.6,23.4c-0.2,0.3-0.5,0.6-0.7,0.9c-0.2-0.3-0.5-0.6-0.7-0.9
  c0.3,0,0.5,0,0.8,0C20.2,23.4,20.4,23.4,20.6,23.4L20.6,23.4z M17.3,22.4c-0.5,0-0.9-0.1-1.3-0.1l-0.2,0c0.2-0.4,0.4-0.8,0.7-1.3
  c0.2,0.3,0.4,0.6,0.6,0.9C17.1,22,17.2,22.2,17.3,22.4z M16.4,19.1c-0.3-0.5-0.5-0.9-0.7-1.4h0c0.5-0.1,1.1-0.1,1.7-0.2
  c-0.1,0.2-0.3,0.4-0.4,0.6C16.8,18.4,16.6,18.8,16.4,19.1L16.4,19.1z M19.3,16.5c0.2-0.3,0.4-0.5,0.6-0.8
  c0.2,0.3,0.4,0.5,0.6,0.8c-0.2,0-0.3,0-0.5,0C19.8,16.5,19.5,16.5,19.3,16.5L19.3,16.5z M22.8,18.1c-0.1-0.2-0.3-0.4-0.4-0.6
  c0.6,0,1.1,0.1,1.6,0.2l0.1,0c-0.2,0.5-0.5,0.9-0.7,1.4C23.2,18.8,23,18.4,22.8,18.1L22.8,18.1z M15.1,16.3
  c-0.3-0.7-0.5-1.4-0.7-2.1c-0.1-0.5-0.2-1.1-0.2-1.6c0-0.2,0-0.5,0.1-0.7c0-0.1,0.1-0.1,0.1-0.2c0,0,0.1-0.1,0.1-0.1
  c0,0,0.1,0,0.1-0.1c0.1,0,0.1,0,0.2,0c0.2,0,0.4,0,0.5,0.1c0.5,0.2,0.9,0.5,1.4,0.8c0.8,0.6,1.7,1.4,2.6,2.5l0,0.1
  c-0.4,0.5-0.8,1-1.2,1.6c-0.8,0-1.5,0.1-2.2,0.2c-0.2,0-0.4,0-0.6,0.1C15.2,16.7,15.2,16.5,15.1,16.3z M13.5,21.8
  c-0.5-0.1-1-0.3-1.5-0.4c-0.7-0.2-1.2-0.5-1.5-0.8c-0.1-0.1-0.2-0.2-0.3-0.4C10.1,20.1,10,20,10,19.9c0-0.1,0-0.1,0-0.1
  c0.1-0.1,0.1-0.3,0.3-0.4c0.2-0.1,0.3-0.3,0.5-0.4c0.5-0.3,1-0.5,1.5-0.6c0.8-0.2,1.6-0.4,2.4-0.6l0,0.1c0.3,0.7,0.7,1.4,1.1,2.1
  c-0.4,0.7-0.8,1.4-1.1,2.1C14.3,22,13.9,21.9,13.5,21.8z M17.8,26.5c-0.6,0.5-1.2,1-1.8,1.4c-0.2,0.1-0.5,0.3-0.7,0.4
  c-0.2,0.1-0.3,0.1-0.5,0.1c-0.1,0-0.1,0-0.2,0c0,0-0.1,0-0.1-0.1l-0.3,0.4l0.3-0.4c0,0-0.1-0.1-0.1-0.1c-0.1-0.1-0.1-0.2-0.1-0.3
  c0-0.2-0.1-0.4-0.1-0.6c0-0.5,0.1-1.1,0.2-1.6c0.2-0.9,0.6-1.8,1-2.7l0.3,0c0.8,0.1,1.6,0.2,2.4,0.2c0.4,0.6,0.9,1.1,1.3,1.7
  C18.8,25.6,18.3,26.1,17.8,26.5z M24.7,23.7c0.3,0.7,0.5,1.4,0.7,2.1c0.1,0.5,0.2,1.1,0.2,1.6c0,0.2,0,0.5-0.1,0.7
  c0,0.1-0.1,0.1-0.1,0.2c0,0-0.1,0.1-0.1,0.1c0,0-0.1,0-0.1,0.1c-0.1,0-0.1,0-0.2,0c-0.2,0-0.4,0-0.5-0.1
  c-0.5-0.2-0.9-0.5-1.4-0.8c-0.8-0.6-1.7-1.4-2.6-2.5l0-0.1c0.4-0.5,0.9-1.1,1.3-1.7c0.8,0,1.6-0.1,2.3-0.2c0.1,0,0.2,0,0.3,0
  C24.5,23.3,24.6,23.5,24.7,23.7L24.7,23.7z M29.9,20.1c-0.1,0.1-0.1,0.3-0.3,0.4c-0.2,0.1-0.3,0.3-0.5,0.4
  c-0.5,0.3-1,0.5-1.5,0.6c-0.9,0.3-1.8,0.5-2.6,0.6c0,0,0,0,0,0c-0.3-0.7-0.7-1.4-1.1-2.1c0.4-0.8,0.8-1.5,1.1-2.2
  c0.5,0.1,1,0.2,1.5,0.3c0.5,0.1,1,0.3,1.5,0.4c0.7,0.2,1.2,0.5,1.5,0.8c0.1,0.1,0.2,0.2,0.3,0.4c0.1,0.1,0.1,0.2,0.1,0.3
  C30,20,30,20.1,29.9,20.1L29.9,20.1z"></path>
<circle cx="20" cy="19.9" r="1.3"></circle>
  </g>

   
    <g class="icon__content icon__content-shine">
      

<path d="M30.8,19.5c-0.1-0.3-0.3-0.5-0.5-0.7c-0.2-0.2-0.4-0.4-0.7-0.5c-0.5-0.3-1.1-0.5-1.7-0.7
  c-0.8-0.3-1.6-0.4-2.5-0.6l0.1-0.2c0.3-0.7,0.6-1.5,0.8-2.2c0.2-0.6,0.3-1.2,0.3-1.8c0-0.3,0-0.7-0.2-1c-0.1-0.2-0.1-0.3-0.2-0.4
  c-0.1-0.1-0.2-0.2-0.4-0.3c-0.1-0.1-0.3-0.1-0.4-0.2c-0.1,0-0.3-0.1-0.4-0.1c-0.3,0-0.6,0.1-0.8,0.2c-0.6,0.2-1.1,0.5-1.6,0.9
  c-0.8,0.6-1.7,1.5-2.7,2.6c-0.5-0.5-1-1-1.4-1.5c-0.6-0.6-1.3-1.1-2-1.6c-0.3-0.2-0.6-0.3-0.9-0.4c-0.3-0.1-0.6-0.2-0.8-0.2
  c-0.1,0-0.3,0-0.4,0.1c-0.1,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.3,0.2-0.4,0.3c-0.1,0.2-0.2,0.4-0.3,0.7c-0.1,0.3-0.1,0.5-0.1,0.8
  c0,0.6,0.1,1.2,0.3,1.8c0.2,0.9,0.5,1.7,0.9,2.5c-0.4,0.1-0.8,0.1-1.1,0.2c-0.5,0.1-1.1,0.3-1.6,0.5c-0.7,0.3-1.3,0.6-1.8,0.9
  c-0.2,0.2-0.4,0.4-0.5,0.6c-0.1,0.2-0.2,0.5-0.2,0.7c0,0.2,0,0.3,0.1,0.5c0.1,0.3,0.3,0.5,0.5,0.7c0.2,0.2,0.4,0.4,0.7,0.5
  c0.5,0.3,1.1,0.5,1.7,0.7c0.8,0.2,1.5,0.4,2.3,0.6c-0.1,0.1-0.1,0.3-0.2,0.4c-0.3,0.7-0.6,1.5-0.8,2.2c-0.2,0.6-0.3,1.2-0.3,1.8
  c0,0.3,0,0.7,0.2,1c0.1,0.2,0.1,0.3,0.2,0.4c0.1,0.1,0.2,0.2,0.4,0.3l0,0c0.1,0.1,0.3,0.1,0.4,0.2c0.1,0,0.3,0.1,0.4,0.1
  c0.3,0,0.6-0.1,0.8-0.2c0.6-0.2,1.1-0.5,1.6-0.9c0.8-0.6,1.7-1.5,2.7-2.6c0.5,0.5,1,1,1.4,1.5c0.6,0.6,1.3,1.1,2,1.6
  c0.3,0.2,0.6,0.3,0.9,0.4c0.3,0.1,0.6,0.2,0.8,0.2c0.1,0,0.3,0,0.4-0.1c0.1,0,0.3-0.1,0.4-0.2l-0.3-0.4l0.3,0.4
  c0.1-0.1,0.3-0.2,0.4-0.3c0.1-0.2,0.2-0.4,0.3-0.7c0.1-0.3,0.1-0.5,0.1-0.8c0-0.6-0.1-1.2-0.3-1.8c-0.2-0.9-0.5-1.7-0.9-2.6
  c0.5-0.1,0.9-0.2,1.3-0.3c0.5-0.1,1.1-0.3,1.6-0.5c0.7-0.3,1.3-0.6,1.8-0.9c0.2-0.2,0.4-0.4,0.5-0.6c0.1-0.2,0.2-0.5,0.2-0.8
  C30.9,19.8,30.9,19.6,30.8,19.5z M22,13.5c0.6-0.5,1.2-1,1.8-1.4c0.2-0.1,0.5-0.3,0.7-0.4c0.2-0.1,0.3-0.1,0.5-0.1
  c0.1,0,0.1,0,0.2,0c0,0,0.1,0,0.1,0.1c0,0,0.1,0.1,0.1,0.1c0.1,0.1,0.1,0.2,0.1,0.3c0,0.2,0.1,0.4,0.1,0.6c0,0.5-0.1,1.1-0.2,1.6
  c-0.2,0.9-0.5,1.7-0.9,2.6l-0.1,0c-0.8-0.1-1.8-0.2-2.7-0.2c-0.4-0.5-0.8-1.1-1.2-1.5C21,14.4,21.5,13.9,22,13.5z M22,21.4
  c-0.2,0.4-0.5,0.7-0.7,1.1c-0.4,0-0.8,0-1.3,0c-0.5,0-1,0-1.5,0c-0.2-0.3-0.5-0.7-0.7-1.1c-0.3-0.5-0.6-0.9-0.9-1.4
  c0.3-0.5,0.5-0.9,0.8-1.4c0.3-0.4,0.5-0.8,0.8-1.2c0.5,0,0.9,0,1.4,0c0.4,0,0.8,0,1.2,0c0.3,0.4,0.5,0.8,0.8,1.2
  c0.3,0.5,0.6,0.9,0.8,1.4C22.6,20.5,22.3,20.9,22,21.4L22,21.4z M23.4,20.9c0.2,0.4,0.5,0.9,0.7,1.3c-0.5,0.1-1,0.1-1.6,0.2
  c0.1-0.2,0.2-0.3,0.3-0.5C23,21.6,23.2,21.2,23.4,20.9L23.4,20.9z M20.6,23.4c-0.2,0.3-0.5,0.6-0.7,0.9c-0.2-0.3-0.5-0.6-0.7-0.9
  c0.3,0,0.5,0,0.8,0C20.2,23.4,20.4,23.4,20.6,23.4L20.6,23.4z M17.3,22.4c-0.5,0-0.9-0.1-1.3-0.1l-0.2,0c0.2-0.4,0.4-0.8,0.7-1.3
  c0.2,0.3,0.4,0.6,0.6,0.9C17.1,22,17.2,22.2,17.3,22.4z M16.4,19.1c-0.3-0.5-0.5-0.9-0.7-1.4h0c0.5-0.1,1.1-0.1,1.7-0.2
  c-0.1,0.2-0.3,0.4-0.4,0.6C16.8,18.4,16.6,18.8,16.4,19.1L16.4,19.1z M19.3,16.5c0.2-0.3,0.4-0.5,0.6-0.8
  c0.2,0.3,0.4,0.5,0.6,0.8c-0.2,0-0.3,0-0.5,0C19.8,16.5,19.5,16.5,19.3,16.5L19.3,16.5z M22.8,18.1c-0.1-0.2-0.3-0.4-0.4-0.6
  c0.6,0,1.1,0.1,1.6,0.2l0.1,0c-0.2,0.5-0.5,0.9-0.7,1.4C23.2,18.8,23,18.4,22.8,18.1L22.8,18.1z M15.1,16.3
  c-0.3-0.7-0.5-1.4-0.7-2.1c-0.1-0.5-0.2-1.1-0.2-1.6c0-0.2,0-0.5,0.1-0.7c0-0.1,0.1-0.1,0.1-0.2c0,0,0.1-0.1,0.1-0.1
  c0,0,0.1,0,0.1-0.1c0.1,0,0.1,0,0.2,0c0.2,0,0.4,0,0.5,0.1c0.5,0.2,0.9,0.5,1.4,0.8c0.8,0.6,1.7,1.4,2.6,2.5l0,0.1
  c-0.4,0.5-0.8,1-1.2,1.6c-0.8,0-1.5,0.1-2.2,0.2c-0.2,0-0.4,0-0.6,0.1C15.2,16.7,15.2,16.5,15.1,16.3z M13.5,21.8
  c-0.5-0.1-1-0.3-1.5-0.4c-0.7-0.2-1.2-0.5-1.5-0.8c-0.1-0.1-0.2-0.2-0.3-0.4C10.1,20.1,10,20,10,19.9c0-0.1,0-0.1,0-0.1
  c0.1-0.1,0.1-0.3,0.3-0.4c0.2-0.1,0.3-0.3,0.5-0.4c0.5-0.3,1-0.5,1.5-0.6c0.8-0.2,1.6-0.4,2.4-0.6l0,0.1c0.3,0.7,0.7,1.4,1.1,2.1
  c-0.4,0.7-0.8,1.4-1.1,2.1C14.3,22,13.9,21.9,13.5,21.8z M17.8,26.5c-0.6,0.5-1.2,1-1.8,1.4c-0.2,0.1-0.5,0.3-0.7,0.4
  c-0.2,0.1-0.3,0.1-0.5,0.1c-0.1,0-0.1,0-0.2,0c0,0-0.1,0-0.1-0.1l-0.3,0.4l0.3-0.4c0,0-0.1-0.1-0.1-0.1c-0.1-0.1-0.1-0.2-0.1-0.3
  c0-0.2-0.1-0.4-0.1-0.6c0-0.5,0.1-1.1,0.2-1.6c0.2-0.9,0.6-1.8,1-2.7l0.3,0c0.8,0.1,1.6,0.2,2.4,0.2c0.4,0.6,0.9,1.1,1.3,1.7
  C18.8,25.6,18.3,26.1,17.8,26.5z M24.7,23.7c0.3,0.7,0.5,1.4,0.7,2.1c0.1,0.5,0.2,1.1,0.2,1.6c0,0.2,0,0.5-0.1,0.7
  c0,0.1-0.1,0.1-0.1,0.2c0,0-0.1,0.1-0.1,0.1c0,0-0.1,0-0.1,0.1c-0.1,0-0.1,0-0.2,0c-0.2,0-0.4,0-0.5-0.1
  c-0.5-0.2-0.9-0.5-1.4-0.8c-0.8-0.6-1.7-1.4-2.6-2.5l0-0.1c0.4-0.5,0.9-1.1,1.3-1.7c0.8,0,1.6-0.1,2.3-0.2c0.1,0,0.2,0,0.3,0
  C24.5,23.3,24.6,23.5,24.7,23.7L24.7,23.7z M29.9,20.1c-0.1,0.1-0.1,0.3-0.3,0.4c-0.2,0.1-0.3,0.3-0.5,0.4
  c-0.5,0.3-1,0.5-1.5,0.6c-0.9,0.3-1.8,0.5-2.6,0.6c0,0,0,0,0,0c-0.3-0.7-0.7-1.4-1.1-2.1c0.4-0.8,0.8-1.5,1.1-2.2
  c0.5,0.1,1,0.2,1.5,0.3c0.5,0.1,1,0.3,1.5,0.4c0.7,0.2,1.2,0.5,1.5,0.8c0.1,0.1,0.2,0.2,0.3,0.4c0.1,0.1,0.1,0.2,0.1,0.3
  C30,20,30,20.1,29.9,20.1L29.9,20.1z"></path>
<circle cx="20" cy="19.9" r="1.3"></circle>
    </g>

    <g class="icon__content icon__content-shine-permanent">
      

<path d="M30.8,19.5c-0.1-0.3-0.3-0.5-0.5-0.7c-0.2-0.2-0.4-0.4-0.7-0.5c-0.5-0.3-1.1-0.5-1.7-0.7
  c-0.8-0.3-1.6-0.4-2.5-0.6l0.1-0.2c0.3-0.7,0.6-1.5,0.8-2.2c0.2-0.6,0.3-1.2,0.3-1.8c0-0.3,0-0.7-0.2-1c-0.1-0.2-0.1-0.3-0.2-0.4
  c-0.1-0.1-0.2-0.2-0.4-0.3c-0.1-0.1-0.3-0.1-0.4-0.2c-0.1,0-0.3-0.1-0.4-0.1c-0.3,0-0.6,0.1-0.8,0.2c-0.6,0.2-1.1,0.5-1.6,0.9
  c-0.8,0.6-1.7,1.5-2.7,2.6c-0.5-0.5-1-1-1.4-1.5c-0.6-0.6-1.3-1.1-2-1.6c-0.3-0.2-0.6-0.3-0.9-0.4c-0.3-0.1-0.6-0.2-0.8-0.2
  c-0.1,0-0.3,0-0.4,0.1c-0.1,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.3,0.2-0.4,0.3c-0.1,0.2-0.2,0.4-0.3,0.7c-0.1,0.3-0.1,0.5-0.1,0.8
  c0,0.6,0.1,1.2,0.3,1.8c0.2,0.9,0.5,1.7,0.9,2.5c-0.4,0.1-0.8,0.1-1.1,0.2c-0.5,0.1-1.1,0.3-1.6,0.5c-0.7,0.3-1.3,0.6-1.8,0.9
  c-0.2,0.2-0.4,0.4-0.5,0.6c-0.1,0.2-0.2,0.5-0.2,0.7c0,0.2,0,0.3,0.1,0.5c0.1,0.3,0.3,0.5,0.5,0.7c0.2,0.2,0.4,0.4,0.7,0.5
  c0.5,0.3,1.1,0.5,1.7,0.7c0.8,0.2,1.5,0.4,2.3,0.6c-0.1,0.1-0.1,0.3-0.2,0.4c-0.3,0.7-0.6,1.5-0.8,2.2c-0.2,0.6-0.3,1.2-0.3,1.8
  c0,0.3,0,0.7,0.2,1c0.1,0.2,0.1,0.3,0.2,0.4c0.1,0.1,0.2,0.2,0.4,0.3l0,0c0.1,0.1,0.3,0.1,0.4,0.2c0.1,0,0.3,0.1,0.4,0.1
  c0.3,0,0.6-0.1,0.8-0.2c0.6-0.2,1.1-0.5,1.6-0.9c0.8-0.6,1.7-1.5,2.7-2.6c0.5,0.5,1,1,1.4,1.5c0.6,0.6,1.3,1.1,2,1.6
  c0.3,0.2,0.6,0.3,0.9,0.4c0.3,0.1,0.6,0.2,0.8,0.2c0.1,0,0.3,0,0.4-0.1c0.1,0,0.3-0.1,0.4-0.2l-0.3-0.4l0.3,0.4
  c0.1-0.1,0.3-0.2,0.4-0.3c0.1-0.2,0.2-0.4,0.3-0.7c0.1-0.3,0.1-0.5,0.1-0.8c0-0.6-0.1-1.2-0.3-1.8c-0.2-0.9-0.5-1.7-0.9-2.6
  c0.5-0.1,0.9-0.2,1.3-0.3c0.5-0.1,1.1-0.3,1.6-0.5c0.7-0.3,1.3-0.6,1.8-0.9c0.2-0.2,0.4-0.4,0.5-0.6c0.1-0.2,0.2-0.5,0.2-0.8
  C30.9,19.8,30.9,19.6,30.8,19.5z M22,13.5c0.6-0.5,1.2-1,1.8-1.4c0.2-0.1,0.5-0.3,0.7-0.4c0.2-0.1,0.3-0.1,0.5-0.1
  c0.1,0,0.1,0,0.2,0c0,0,0.1,0,0.1,0.1c0,0,0.1,0.1,0.1,0.1c0.1,0.1,0.1,0.2,0.1,0.3c0,0.2,0.1,0.4,0.1,0.6c0,0.5-0.1,1.1-0.2,1.6
  c-0.2,0.9-0.5,1.7-0.9,2.6l-0.1,0c-0.8-0.1-1.8-0.2-2.7-0.2c-0.4-0.5-0.8-1.1-1.2-1.5C21,14.4,21.5,13.9,22,13.5z M22,21.4
  c-0.2,0.4-0.5,0.7-0.7,1.1c-0.4,0-0.8,0-1.3,0c-0.5,0-1,0-1.5,0c-0.2-0.3-0.5-0.7-0.7-1.1c-0.3-0.5-0.6-0.9-0.9-1.4
  c0.3-0.5,0.5-0.9,0.8-1.4c0.3-0.4,0.5-0.8,0.8-1.2c0.5,0,0.9,0,1.4,0c0.4,0,0.8,0,1.2,0c0.3,0.4,0.5,0.8,0.8,1.2
  c0.3,0.5,0.6,0.9,0.8,1.4C22.6,20.5,22.3,20.9,22,21.4L22,21.4z M23.4,20.9c0.2,0.4,0.5,0.9,0.7,1.3c-0.5,0.1-1,0.1-1.6,0.2
  c0.1-0.2,0.2-0.3,0.3-0.5C23,21.6,23.2,21.2,23.4,20.9L23.4,20.9z M20.6,23.4c-0.2,0.3-0.5,0.6-0.7,0.9c-0.2-0.3-0.5-0.6-0.7-0.9
  c0.3,0,0.5,0,0.8,0C20.2,23.4,20.4,23.4,20.6,23.4L20.6,23.4z M17.3,22.4c-0.5,0-0.9-0.1-1.3-0.1l-0.2,0c0.2-0.4,0.4-0.8,0.7-1.3
  c0.2,0.3,0.4,0.6,0.6,0.9C17.1,22,17.2,22.2,17.3,22.4z M16.4,19.1c-0.3-0.5-0.5-0.9-0.7-1.4h0c0.5-0.1,1.1-0.1,1.7-0.2
  c-0.1,0.2-0.3,0.4-0.4,0.6C16.8,18.4,16.6,18.8,16.4,19.1L16.4,19.1z M19.3,16.5c0.2-0.3,0.4-0.5,0.6-0.8
  c0.2,0.3,0.4,0.5,0.6,0.8c-0.2,0-0.3,0-0.5,0C19.8,16.5,19.5,16.5,19.3,16.5L19.3,16.5z M22.8,18.1c-0.1-0.2-0.3-0.4-0.4-0.6
  c0.6,0,1.1,0.1,1.6,0.2l0.1,0c-0.2,0.5-0.5,0.9-0.7,1.4C23.2,18.8,23,18.4,22.8,18.1L22.8,18.1z M15.1,16.3
  c-0.3-0.7-0.5-1.4-0.7-2.1c-0.1-0.5-0.2-1.1-0.2-1.6c0-0.2,0-0.5,0.1-0.7c0-0.1,0.1-0.1,0.1-0.2c0,0,0.1-0.1,0.1-0.1
  c0,0,0.1,0,0.1-0.1c0.1,0,0.1,0,0.2,0c0.2,0,0.4,0,0.5,0.1c0.5,0.2,0.9,0.5,1.4,0.8c0.8,0.6,1.7,1.4,2.6,2.5l0,0.1
  c-0.4,0.5-0.8,1-1.2,1.6c-0.8,0-1.5,0.1-2.2,0.2c-0.2,0-0.4,0-0.6,0.1C15.2,16.7,15.2,16.5,15.1,16.3z M13.5,21.8
  c-0.5-0.1-1-0.3-1.5-0.4c-0.7-0.2-1.2-0.5-1.5-0.8c-0.1-0.1-0.2-0.2-0.3-0.4C10.1,20.1,10,20,10,19.9c0-0.1,0-0.1,0-0.1
  c0.1-0.1,0.1-0.3,0.3-0.4c0.2-0.1,0.3-0.3,0.5-0.4c0.5-0.3,1-0.5,1.5-0.6c0.8-0.2,1.6-0.4,2.4-0.6l0,0.1c0.3,0.7,0.7,1.4,1.1,2.1
  c-0.4,0.7-0.8,1.4-1.1,2.1C14.3,22,13.9,21.9,13.5,21.8z M17.8,26.5c-0.6,0.5-1.2,1-1.8,1.4c-0.2,0.1-0.5,0.3-0.7,0.4
  c-0.2,0.1-0.3,0.1-0.5,0.1c-0.1,0-0.1,0-0.2,0c0,0-0.1,0-0.1-0.1l-0.3,0.4l0.3-0.4c0,0-0.1-0.1-0.1-0.1c-0.1-0.1-0.1-0.2-0.1-0.3
  c0-0.2-0.1-0.4-0.1-0.6c0-0.5,0.1-1.1,0.2-1.6c0.2-0.9,0.6-1.8,1-2.7l0.3,0c0.8,0.1,1.6,0.2,2.4,0.2c0.4,0.6,0.9,1.1,1.3,1.7
  C18.8,25.6,18.3,26.1,17.8,26.5z M24.7,23.7c0.3,0.7,0.5,1.4,0.7,2.1c0.1,0.5,0.2,1.1,0.2,1.6c0,0.2,0,0.5-0.1,0.7
  c0,0.1-0.1,0.1-0.1,0.2c0,0-0.1,0.1-0.1,0.1c0,0-0.1,0-0.1,0.1c-0.1,0-0.1,0-0.2,0c-0.2,0-0.4,0-0.5-0.1
  c-0.5-0.2-0.9-0.5-1.4-0.8c-0.8-0.6-1.7-1.4-2.6-2.5l0-0.1c0.4-0.5,0.9-1.1,1.3-1.7c0.8,0,1.6-0.1,2.3-0.2c0.1,0,0.2,0,0.3,0
  C24.5,23.3,24.6,23.5,24.7,23.7L24.7,23.7z M29.9,20.1c-0.1,0.1-0.1,0.3-0.3,0.4c-0.2,0.1-0.3,0.3-0.5,0.4
  c-0.5,0.3-1,0.5-1.5,0.6c-0.9,0.3-1.8,0.5-2.6,0.6c0,0,0,0,0,0c-0.3-0.7-0.7-1.4-1.1-2.1c0.4-0.8,0.8-1.5,1.1-2.2
  c0.5,0.1,1,0.2,1.5,0.3c0.5,0.1,1,0.3,1.5,0.4c0.7,0.2,1.2,0.5,1.5,0.8c0.1,0.1,0.2,0.2,0.3,0.4c0.1,0.1,0.1,0.2,0.1,0.3
  C30,20,30,20.1,29.9,20.1L29.9,20.1z"></path>
<circle cx="20" cy="19.9" r="1.3"></circle>
    </g>
  
</svg>

      <div class="dot" style="--dot: #9f5ef1;" aria-hidden="true"></div>
    </button>
  
    <button data-audio-play="button" class="navigation__sectors-item icon__hover-trigger navigation__not-device sector__level-3" data-sector="economics" style="--icon-color: #6d48ff" data-message="Move to economics sector">
      
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    


<polygon points="23.4,19.9 23.4,19.9 23.4,19.9 "></polygon>
<path d="M29.2,21.2c0-0.8-0.3-1.7-1-2.5l0.2-0.3c0.6-0.9,0.7-2.1,0.4-3.1c-0.2-0.8-0.6-1.5-1.1-2
  c-0.6-0.6-1.2-0.9-2-1.2c-0.1,0-0.2-0.1-0.3-0.1c-0.1-0.1-0.2-0.2-0.2-0.3c-0.6-1.3-1.9-2.1-3.4-2.1c-0.5,0-1.1,0.1-1.6,0.3
  C20.2,10,20.1,10,20,10c-0.1,0-0.2,0-0.2-0.1c-0.5-0.2-1-0.3-1.5-0.3c-0.3,0-0.5,0-0.8,0.1c-1.2,0.2-2.1,1-2.6,2.1
  c0,0.1-0.1,0.2-0.2,0.2c-0.1,0.1-0.2,0.1-0.3,0.1c-2.1,0.6-3.3,2.4-3.3,4.2c0,0.8,0.2,1.5,0.6,2.2c0,0.1,0.1,0.1,0.1,0.2
  c-0.6,0.7-1,1.5-1,2.5c0,0.2,0,0.4,0,0.5c0.2,1.1,0.8,2,1.7,2.6c0,0.1,0,0.2,0,0.3c0,0.1,0,0.1,0,0.2c0,0.2,0,0.3,0,0.5
  c0.1,0.7,0.4,1.3,0.8,1.8c0.5,0.5,1,0.9,1.7,1.1c0.2,0.1,0.3,0.2,0.4,0.3c0.8,1.5,2.6,2.2,4.2,1.7c0.1,0,0.2,0,0.2,0
  c0.1,0,0.2,0,0.3,0c1.6,0.5,3.3-0.2,4.1-1.6c0.1-0.2,0.3-0.4,0.6-0.5c0.6-0.2,1.2-0.6,1.6-1.1c0.4-0.5,0.7-1.1,0.8-1.8
  c0-0.3,0.1-0.6,0.1-1C28.5,23.7,29.2,22.5,29.2,21.2z M26.5,22.3c-0.1-0.1-0.1-0.2-0.2-0.2c-0.1-0.1-0.2-0.1-0.3-0.1
  c-0.1,0-0.2,0-0.3,0.1c-0.1,0.1-0.2,0.2-0.2,0.4c0,0.1,0,0.2,0.1,0.3c0.3,0.3,0.5,0.6,0.7,1c0.1,0.3,0.2,0.7,0.2,1.1
  c0,0.5-0.2,1-0.5,1.4c-0.4,0.5-1,0.9-1.6,1c-0.1,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.2,0.2-0.2,0.3c-0.5,1-1.4,1.6-2.5,1.6
  c-0.1,0-0.3,0-0.4,0c-0.1,0-0.2,0-0.3-0.1V11.2c0-0.1,0-0.2,0-0.2c0,0,0-0.1,0-0.1c0,0,0.1-0.1,0.1-0.1c0.1,0,0.2-0.1,0.3-0.1
  c0.3-0.1,0.6-0.2,0.9-0.2c1.1,0,2.2,0.7,2.6,1.7c0,0,0,0.1,0.1,0.1c0,0.2,0.1,0.3,0.2,0.4c0.1,0.1,0.3,0.1,0.4,0.2
  c1.6,0.3,2.9,1.7,2.9,3.3c0,0.1,0,0.1,0,0.2c-0.1,1.5-1.2,2.8-2.7,3c-0.2,0-0.3,0-0.5,0c-0.2,0-0.4,0-0.6,0h-0.1c0,0-0.1,0-0.1,0
  h-0.1c-0.1,0-0.3,0-0.4,0.1c-0.1,0.1-0.2,0.2-0.2,0.3c0,0,0,0,0,0.1c0,0.1,0,0.2,0.1,0.3c0.1,0.1,0.2,0.1,0.3,0.2
  c0.3,0,0.5,0.1,0.8,0.1c1,0,1.9-0.3,2.6-0.9c0.1-0.1,0.1-0.1,0.2-0.2c0,0,0,0,0,0c0.5,0.5,0.7,1.1,0.7,1.7c0,0.8-0.4,1.7-1.1,2.1
  C26.9,23,26.7,22.6,26.5,22.3z M16.9,28.3c0.6-0.1,1.2-0.4,1.7-0.8c0.1,0,0.1-0.1,0.2-0.2c0.1-0.1,0.1-0.2,0.1-0.3
  c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.2-0.4-0.2c-0.1,0-0.1,0-0.2,0c-0.1,0.1-0.2,0.1-0.3,0.2c-0.5,0.4-1.1,0.6-1.7,0.6
  c-1.3,0-2.5-0.9-2.7-2.2c0-0.1,0-0.2,0-0.3c0-0.2,0-0.3,0.1-0.5c0-0.1,0-0.2,0-0.3c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.2-0.3-0.2
  c-0.4-0.2-0.8-0.6-1.1-1c-0.3-0.4-0.4-0.9-0.4-1.4c0,0,0,0,0-0.1c0-0.6,0.2-1.2,0.6-1.7c0.4-0.5,0.9-0.8,1.6-1
  c0.2,0,0.4-0.1,0.6-0.1c0.3,0,0.5,0,0.8,0.1c0,0,0.1,0,0.1,0c0.1,0,0.3,0,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3c0-0.1,0-0.1,0-0.2
  c0-0.1-0.1-0.2-0.2-0.2c-0.1-0.1-0.2-0.1-0.3-0.1c-0.3-0.1-0.6-0.1-0.9-0.1c-0.5,0-1,0.1-1.5,0.3c-0.2,0.1-0.3,0.2-0.5,0.3
  C12.2,17.6,12,17,12,16.3c0-0.4,0.1-0.7,0.2-1.1c0.4-1.1,1.1-1.7,2.2-2.1v0.3l0,0v0c0,0.6,0.1,1.2,0.4,1.7
  c0.1,0.2,0.2,0.3,0.4,0.3c0,0,0,0,0.1,0c0.1,0,0.2-0.1,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3l0,0c0,0,0,0,0-0.1c0-0.1,0-0.2-0.1-0.3
  c-0.2-0.4-0.3-0.9-0.3-1.4c0,0,0-0.1,0-0.1c0-1.4,1.2-2.6,2.6-2.7c0.1,0,0.1,0,0.2,0c0.5,0,1,0.1,1.3,0.3v18.4
  c-0.2,0.1-0.5,0.1-0.7,0.1c-0.5,0-0.9-0.1-1.3-0.3c-0.3-0.2-0.6-0.4-0.8-0.7C16.7,28.4,16.8,28.3,16.9,28.3z"></path>
<path d="M18.2,20c-0.1-0.1-0.2-0.1-0.3-0.1h0c-0.1,0-0.2,0-0.3,0.1c-0.1,0.1-0.1,0.2-0.2,0.3c0,0.1,0,0.2,0,0.2
  c-0.1,1.2-1.1,2.2-2.3,2.2c-0.1,0-0.3,0-0.4,0.1c-0.1,0.1-0.1,0.2-0.1,0.3l0,0l0,0c0,0.1,0,0.3,0.1,0.3c0.1,0.1,0.2,0.1,0.4,0.1
  h0c0.2,0,0.5,0,0.7-0.1c1.4-0.3,2.6-1.7,2.6-3.1l0,0c0,0,0-0.1,0-0.1c0,0,0,0,0-0.1C18.3,20.2,18.3,20.1,18.2,20z"></path>
<polygon points="25.5,16.8 25.5,16.8 25.5,16.8      "></polygon>
<path d="M21.7,14.1c0.1,1.5,1.2,2.8,2.7,3.1c0.2,0,0.4,0.1,0.6,0.1H25c0.1,0,0.2,0,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3
  l0,0v0c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.1-0.3-0.2c-0.1,0-0.2,0-0.4,0c-1.1-0.1-2-1.1-2.1-2.2c0-0.2,0-0.3-0.1-0.4
  c-0.1-0.1-0.2-0.2-0.4-0.2h0c-0.1,0-0.3,0.1-0.3,0.2C21.7,13.7,21.7,13.9,21.7,14.1L21.7,14.1L21.7,14.1z"></path>
<path d="M24.7,23.8c-0.1-0.1-0.2-0.1-0.3-0.1c-0.1,0-0.1,0-0.2,0c-0.7,0.2-1.3,0.5-1.8,1.1c-0.5,0.5-0.8,1.2-0.8,1.9
  l0,0c0,0.1,0,0.2,0,0.2c0,0,0,0.1,0,0.1c0,0.2,0.2,0.4,0.5,0.4h0c0.2,0,0.4-0.2,0.5-0.4c0-0.1,0-0.2,0-0.2c0.1-0.8,0.4-1.4,1-1.8
  c0.3-0.2,0.6-0.3,0.9-0.4c0.1,0,0.2-0.1,0.3-0.2c0.1-0.1,0.1-0.2,0.1-0.3c0,0,0-0.1,0-0.1C24.9,23.9,24.8,23.9,24.7,23.8z"></path>
  </g>

   
    <g class="icon__content icon__content-shine">
      


<polygon points="23.4,19.9 23.4,19.9 23.4,19.9 "></polygon>
<path d="M29.2,21.2c0-0.8-0.3-1.7-1-2.5l0.2-0.3c0.6-0.9,0.7-2.1,0.4-3.1c-0.2-0.8-0.6-1.5-1.1-2
  c-0.6-0.6-1.2-0.9-2-1.2c-0.1,0-0.2-0.1-0.3-0.1c-0.1-0.1-0.2-0.2-0.2-0.3c-0.6-1.3-1.9-2.1-3.4-2.1c-0.5,0-1.1,0.1-1.6,0.3
  C20.2,10,20.1,10,20,10c-0.1,0-0.2,0-0.2-0.1c-0.5-0.2-1-0.3-1.5-0.3c-0.3,0-0.5,0-0.8,0.1c-1.2,0.2-2.1,1-2.6,2.1
  c0,0.1-0.1,0.2-0.2,0.2c-0.1,0.1-0.2,0.1-0.3,0.1c-2.1,0.6-3.3,2.4-3.3,4.2c0,0.8,0.2,1.5,0.6,2.2c0,0.1,0.1,0.1,0.1,0.2
  c-0.6,0.7-1,1.5-1,2.5c0,0.2,0,0.4,0,0.5c0.2,1.1,0.8,2,1.7,2.6c0,0.1,0,0.2,0,0.3c0,0.1,0,0.1,0,0.2c0,0.2,0,0.3,0,0.5
  c0.1,0.7,0.4,1.3,0.8,1.8c0.5,0.5,1,0.9,1.7,1.1c0.2,0.1,0.3,0.2,0.4,0.3c0.8,1.5,2.6,2.2,4.2,1.7c0.1,0,0.2,0,0.2,0
  c0.1,0,0.2,0,0.3,0c1.6,0.5,3.3-0.2,4.1-1.6c0.1-0.2,0.3-0.4,0.6-0.5c0.6-0.2,1.2-0.6,1.6-1.1c0.4-0.5,0.7-1.1,0.8-1.8
  c0-0.3,0.1-0.6,0.1-1C28.5,23.7,29.2,22.5,29.2,21.2z M26.5,22.3c-0.1-0.1-0.1-0.2-0.2-0.2c-0.1-0.1-0.2-0.1-0.3-0.1
  c-0.1,0-0.2,0-0.3,0.1c-0.1,0.1-0.2,0.2-0.2,0.4c0,0.1,0,0.2,0.1,0.3c0.3,0.3,0.5,0.6,0.7,1c0.1,0.3,0.2,0.7,0.2,1.1
  c0,0.5-0.2,1-0.5,1.4c-0.4,0.5-1,0.9-1.6,1c-0.1,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.2,0.2-0.2,0.3c-0.5,1-1.4,1.6-2.5,1.6
  c-0.1,0-0.3,0-0.4,0c-0.1,0-0.2,0-0.3-0.1V11.2c0-0.1,0-0.2,0-0.2c0,0,0-0.1,0-0.1c0,0,0.1-0.1,0.1-0.1c0.1,0,0.2-0.1,0.3-0.1
  c0.3-0.1,0.6-0.2,0.9-0.2c1.1,0,2.2,0.7,2.6,1.7c0,0,0,0.1,0.1,0.1c0,0.2,0.1,0.3,0.2,0.4c0.1,0.1,0.3,0.1,0.4,0.2
  c1.6,0.3,2.9,1.7,2.9,3.3c0,0.1,0,0.1,0,0.2c-0.1,1.5-1.2,2.8-2.7,3c-0.2,0-0.3,0-0.5,0c-0.2,0-0.4,0-0.6,0h-0.1c0,0-0.1,0-0.1,0
  h-0.1c-0.1,0-0.3,0-0.4,0.1c-0.1,0.1-0.2,0.2-0.2,0.3c0,0,0,0,0,0.1c0,0.1,0,0.2,0.1,0.3c0.1,0.1,0.2,0.1,0.3,0.2
  c0.3,0,0.5,0.1,0.8,0.1c1,0,1.9-0.3,2.6-0.9c0.1-0.1,0.1-0.1,0.2-0.2c0,0,0,0,0,0c0.5,0.5,0.7,1.1,0.7,1.7c0,0.8-0.4,1.7-1.1,2.1
  C26.9,23,26.7,22.6,26.5,22.3z M16.9,28.3c0.6-0.1,1.2-0.4,1.7-0.8c0.1,0,0.1-0.1,0.2-0.2c0.1-0.1,0.1-0.2,0.1-0.3
  c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.2-0.4-0.2c-0.1,0-0.1,0-0.2,0c-0.1,0.1-0.2,0.1-0.3,0.2c-0.5,0.4-1.1,0.6-1.7,0.6
  c-1.3,0-2.5-0.9-2.7-2.2c0-0.1,0-0.2,0-0.3c0-0.2,0-0.3,0.1-0.5c0-0.1,0-0.2,0-0.3c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.2-0.3-0.2
  c-0.4-0.2-0.8-0.6-1.1-1c-0.3-0.4-0.4-0.9-0.4-1.4c0,0,0,0,0-0.1c0-0.6,0.2-1.2,0.6-1.7c0.4-0.5,0.9-0.8,1.6-1
  c0.2,0,0.4-0.1,0.6-0.1c0.3,0,0.5,0,0.8,0.1c0,0,0.1,0,0.1,0c0.1,0,0.3,0,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3c0-0.1,0-0.1,0-0.2
  c0-0.1-0.1-0.2-0.2-0.2c-0.1-0.1-0.2-0.1-0.3-0.1c-0.3-0.1-0.6-0.1-0.9-0.1c-0.5,0-1,0.1-1.5,0.3c-0.2,0.1-0.3,0.2-0.5,0.3
  C12.2,17.6,12,17,12,16.3c0-0.4,0.1-0.7,0.2-1.1c0.4-1.1,1.1-1.7,2.2-2.1v0.3l0,0v0c0,0.6,0.1,1.2,0.4,1.7
  c0.1,0.2,0.2,0.3,0.4,0.3c0,0,0,0,0.1,0c0.1,0,0.2-0.1,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3l0,0c0,0,0,0,0-0.1c0-0.1,0-0.2-0.1-0.3
  c-0.2-0.4-0.3-0.9-0.3-1.4c0,0,0-0.1,0-0.1c0-1.4,1.2-2.6,2.6-2.7c0.1,0,0.1,0,0.2,0c0.5,0,1,0.1,1.3,0.3v18.4
  c-0.2,0.1-0.5,0.1-0.7,0.1c-0.5,0-0.9-0.1-1.3-0.3c-0.3-0.2-0.6-0.4-0.8-0.7C16.7,28.4,16.8,28.3,16.9,28.3z"></path>
<path d="M18.2,20c-0.1-0.1-0.2-0.1-0.3-0.1h0c-0.1,0-0.2,0-0.3,0.1c-0.1,0.1-0.1,0.2-0.2,0.3c0,0.1,0,0.2,0,0.2
  c-0.1,1.2-1.1,2.2-2.3,2.2c-0.1,0-0.3,0-0.4,0.1c-0.1,0.1-0.1,0.2-0.1,0.3l0,0l0,0c0,0.1,0,0.3,0.1,0.3c0.1,0.1,0.2,0.1,0.4,0.1
  h0c0.2,0,0.5,0,0.7-0.1c1.4-0.3,2.6-1.7,2.6-3.1l0,0c0,0,0-0.1,0-0.1c0,0,0,0,0-0.1C18.3,20.2,18.3,20.1,18.2,20z"></path>
<polygon points="25.5,16.8 25.5,16.8 25.5,16.8      "></polygon>
<path d="M21.7,14.1c0.1,1.5,1.2,2.8,2.7,3.1c0.2,0,0.4,0.1,0.6,0.1H25c0.1,0,0.2,0,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3
  l0,0v0c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.1-0.3-0.2c-0.1,0-0.2,0-0.4,0c-1.1-0.1-2-1.1-2.1-2.2c0-0.2,0-0.3-0.1-0.4
  c-0.1-0.1-0.2-0.2-0.4-0.2h0c-0.1,0-0.3,0.1-0.3,0.2C21.7,13.7,21.7,13.9,21.7,14.1L21.7,14.1L21.7,14.1z"></path>
<path d="M24.7,23.8c-0.1-0.1-0.2-0.1-0.3-0.1c-0.1,0-0.1,0-0.2,0c-0.7,0.2-1.3,0.5-1.8,1.1c-0.5,0.5-0.8,1.2-0.8,1.9
  l0,0c0,0.1,0,0.2,0,0.2c0,0,0,0.1,0,0.1c0,0.2,0.2,0.4,0.5,0.4h0c0.2,0,0.4-0.2,0.5-0.4c0-0.1,0-0.2,0-0.2c0.1-0.8,0.4-1.4,1-1.8
  c0.3-0.2,0.6-0.3,0.9-0.4c0.1,0,0.2-0.1,0.3-0.2c0.1-0.1,0.1-0.2,0.1-0.3c0,0,0-0.1,0-0.1C24.9,23.9,24.8,23.9,24.7,23.8z"></path>
    </g>

    <g class="icon__content icon__content-shine-permanent">
      


<polygon points="23.4,19.9 23.4,19.9 23.4,19.9 "></polygon>
<path d="M29.2,21.2c0-0.8-0.3-1.7-1-2.5l0.2-0.3c0.6-0.9,0.7-2.1,0.4-3.1c-0.2-0.8-0.6-1.5-1.1-2
  c-0.6-0.6-1.2-0.9-2-1.2c-0.1,0-0.2-0.1-0.3-0.1c-0.1-0.1-0.2-0.2-0.2-0.3c-0.6-1.3-1.9-2.1-3.4-2.1c-0.5,0-1.1,0.1-1.6,0.3
  C20.2,10,20.1,10,20,10c-0.1,0-0.2,0-0.2-0.1c-0.5-0.2-1-0.3-1.5-0.3c-0.3,0-0.5,0-0.8,0.1c-1.2,0.2-2.1,1-2.6,2.1
  c0,0.1-0.1,0.2-0.2,0.2c-0.1,0.1-0.2,0.1-0.3,0.1c-2.1,0.6-3.3,2.4-3.3,4.2c0,0.8,0.2,1.5,0.6,2.2c0,0.1,0.1,0.1,0.1,0.2
  c-0.6,0.7-1,1.5-1,2.5c0,0.2,0,0.4,0,0.5c0.2,1.1,0.8,2,1.7,2.6c0,0.1,0,0.2,0,0.3c0,0.1,0,0.1,0,0.2c0,0.2,0,0.3,0,0.5
  c0.1,0.7,0.4,1.3,0.8,1.8c0.5,0.5,1,0.9,1.7,1.1c0.2,0.1,0.3,0.2,0.4,0.3c0.8,1.5,2.6,2.2,4.2,1.7c0.1,0,0.2,0,0.2,0
  c0.1,0,0.2,0,0.3,0c1.6,0.5,3.3-0.2,4.1-1.6c0.1-0.2,0.3-0.4,0.6-0.5c0.6-0.2,1.2-0.6,1.6-1.1c0.4-0.5,0.7-1.1,0.8-1.8
  c0-0.3,0.1-0.6,0.1-1C28.5,23.7,29.2,22.5,29.2,21.2z M26.5,22.3c-0.1-0.1-0.1-0.2-0.2-0.2c-0.1-0.1-0.2-0.1-0.3-0.1
  c-0.1,0-0.2,0-0.3,0.1c-0.1,0.1-0.2,0.2-0.2,0.4c0,0.1,0,0.2,0.1,0.3c0.3,0.3,0.5,0.6,0.7,1c0.1,0.3,0.2,0.7,0.2,1.1
  c0,0.5-0.2,1-0.5,1.4c-0.4,0.5-1,0.9-1.6,1c-0.1,0-0.3,0.1-0.4,0.2c-0.1,0.1-0.2,0.2-0.2,0.3c-0.5,1-1.4,1.6-2.5,1.6
  c-0.1,0-0.3,0-0.4,0c-0.1,0-0.2,0-0.3-0.1V11.2c0-0.1,0-0.2,0-0.2c0,0,0-0.1,0-0.1c0,0,0.1-0.1,0.1-0.1c0.1,0,0.2-0.1,0.3-0.1
  c0.3-0.1,0.6-0.2,0.9-0.2c1.1,0,2.2,0.7,2.6,1.7c0,0,0,0.1,0.1,0.1c0,0.2,0.1,0.3,0.2,0.4c0.1,0.1,0.3,0.1,0.4,0.2
  c1.6,0.3,2.9,1.7,2.9,3.3c0,0.1,0,0.1,0,0.2c-0.1,1.5-1.2,2.8-2.7,3c-0.2,0-0.3,0-0.5,0c-0.2,0-0.4,0-0.6,0h-0.1c0,0-0.1,0-0.1,0
  h-0.1c-0.1,0-0.3,0-0.4,0.1c-0.1,0.1-0.2,0.2-0.2,0.3c0,0,0,0,0,0.1c0,0.1,0,0.2,0.1,0.3c0.1,0.1,0.2,0.1,0.3,0.2
  c0.3,0,0.5,0.1,0.8,0.1c1,0,1.9-0.3,2.6-0.9c0.1-0.1,0.1-0.1,0.2-0.2c0,0,0,0,0,0c0.5,0.5,0.7,1.1,0.7,1.7c0,0.8-0.4,1.7-1.1,2.1
  C26.9,23,26.7,22.6,26.5,22.3z M16.9,28.3c0.6-0.1,1.2-0.4,1.7-0.8c0.1,0,0.1-0.1,0.2-0.2c0.1-0.1,0.1-0.2,0.1-0.3
  c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.2-0.4-0.2c-0.1,0-0.1,0-0.2,0c-0.1,0.1-0.2,0.1-0.3,0.2c-0.5,0.4-1.1,0.6-1.7,0.6
  c-1.3,0-2.5-0.9-2.7-2.2c0-0.1,0-0.2,0-0.3c0-0.2,0-0.3,0.1-0.5c0-0.1,0-0.2,0-0.3c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.2-0.3-0.2
  c-0.4-0.2-0.8-0.6-1.1-1c-0.3-0.4-0.4-0.9-0.4-1.4c0,0,0,0,0-0.1c0-0.6,0.2-1.2,0.6-1.7c0.4-0.5,0.9-0.8,1.6-1
  c0.2,0,0.4-0.1,0.6-0.1c0.3,0,0.5,0,0.8,0.1c0,0,0.1,0,0.1,0c0.1,0,0.3,0,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3c0-0.1,0-0.1,0-0.2
  c0-0.1-0.1-0.2-0.2-0.2c-0.1-0.1-0.2-0.1-0.3-0.1c-0.3-0.1-0.6-0.1-0.9-0.1c-0.5,0-1,0.1-1.5,0.3c-0.2,0.1-0.3,0.2-0.5,0.3
  C12.2,17.6,12,17,12,16.3c0-0.4,0.1-0.7,0.2-1.1c0.4-1.1,1.1-1.7,2.2-2.1v0.3l0,0v0c0,0.6,0.1,1.2,0.4,1.7
  c0.1,0.2,0.2,0.3,0.4,0.3c0,0,0,0,0.1,0c0.1,0,0.2-0.1,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3l0,0c0,0,0,0,0-0.1c0-0.1,0-0.2-0.1-0.3
  c-0.2-0.4-0.3-0.9-0.3-1.4c0,0,0-0.1,0-0.1c0-1.4,1.2-2.6,2.6-2.7c0.1,0,0.1,0,0.2,0c0.5,0,1,0.1,1.3,0.3v18.4
  c-0.2,0.1-0.5,0.1-0.7,0.1c-0.5,0-0.9-0.1-1.3-0.3c-0.3-0.2-0.6-0.4-0.8-0.7C16.7,28.4,16.8,28.3,16.9,28.3z"></path>
<path d="M18.2,20c-0.1-0.1-0.2-0.1-0.3-0.1h0c-0.1,0-0.2,0-0.3,0.1c-0.1,0.1-0.1,0.2-0.2,0.3c0,0.1,0,0.2,0,0.2
  c-0.1,1.2-1.1,2.2-2.3,2.2c-0.1,0-0.3,0-0.4,0.1c-0.1,0.1-0.1,0.2-0.1,0.3l0,0l0,0c0,0.1,0,0.3,0.1,0.3c0.1,0.1,0.2,0.1,0.4,0.1
  h0c0.2,0,0.5,0,0.7-0.1c1.4-0.3,2.6-1.7,2.6-3.1l0,0c0,0,0-0.1,0-0.1c0,0,0,0,0-0.1C18.3,20.2,18.3,20.1,18.2,20z"></path>
<polygon points="25.5,16.8 25.5,16.8 25.5,16.8      "></polygon>
<path d="M21.7,14.1c0.1,1.5,1.2,2.8,2.7,3.1c0.2,0,0.4,0.1,0.6,0.1H25c0.1,0,0.2,0,0.3-0.1c0.1-0.1,0.1-0.2,0.1-0.3
  l0,0v0c0-0.1,0-0.2-0.1-0.3c-0.1-0.1-0.2-0.1-0.3-0.2c-0.1,0-0.2,0-0.4,0c-1.1-0.1-2-1.1-2.1-2.2c0-0.2,0-0.3-0.1-0.4
  c-0.1-0.1-0.2-0.2-0.4-0.2h0c-0.1,0-0.3,0.1-0.3,0.2C21.7,13.7,21.7,13.9,21.7,14.1L21.7,14.1L21.7,14.1z"></path>
<path d="M24.7,23.8c-0.1-0.1-0.2-0.1-0.3-0.1c-0.1,0-0.1,0-0.2,0c-0.7,0.2-1.3,0.5-1.8,1.1c-0.5,0.5-0.8,1.2-0.8,1.9
  l0,0c0,0.1,0,0.2,0,0.2c0,0,0,0.1,0,0.1c0,0.2,0.2,0.4,0.5,0.4h0c0.2,0,0.4-0.2,0.5-0.4c0-0.1,0-0.2,0-0.2c0.1-0.8,0.4-1.4,1-1.8
  c0.3-0.2,0.6-0.3,0.9-0.4c0.1,0,0.2-0.1,0.3-0.2c0.1-0.1,0.1-0.2,0.1-0.3c0,0,0-0.1,0-0.1C24.9,23.9,24.8,23.9,24.7,23.8z"></path>
    </g>
  
</svg>

      <div class="dot" style="--dot: #6d48ff;" aria-hidden="true"></div>
    </button>
  

  <button class="navigation__sectors-prev icon__hover-trigger navigation__only-device" data-sector-nav="prev" data-message="Move to previous sector" data-audio-play="button2">
    
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <g mask="url(#arrow-mask)">
  <g class="arrow__animation-wrapper" direction="left">
    <path vector-effect="non-scaling-stroke" d="M15.5,20.1l3.4,3.4l0.8-0.9l-1.9-2h6.7v-1.2h-6.7l1.9-2.1l-0.8-0.9L15.5,20.1z"></path>
    <path vector-effect="non-scaling-stroke" d="M15.5,20.1l3.4,3.4l0.8-0.9l-1.9-2h6.7v-1.2h-6.7l1.9-2.1l-0.8-0.9L15.5,20.1z"></path>
  </g>
</g>
  </g>

  
</svg>

  </button>
  <button class="navigation__sectors-view-all icon__hover-trigger navigation__only-device" data-target="overview" data-message="Move back to landing overview" data-audio-play="button2">
    <p>Home</p>
    
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
      <path d="M21.4,12.9c-0.8,0.8-2,0.8-2.8,0c-0.8-0.8-0.8-2,0-2.8c0.8-0.8,2-0.8,2.8,0C22.2,10.9,22.2,12.1,21.4,12.9z"></path>
  <path d="M12.9,21.4c-0.8,0.8-2,0.8-2.8,0c-0.8-0.8-0.8-2,0-2.8c0.8-0.8,2-0.8,2.8,0C13.7,19.4,13.7,20.6,12.9,21.4z"></path>
  <path d="M29.9,21.4c-0.8,0.8-2,0.8-2.8,0c-0.8-0.8-0.8-2,0-2.8c0.8-0.8,2-0.8,2.8,0C30.7,19.4,30.7,20.6,29.9,21.4z"></path>
  <path d="M21.4,29.9c-0.8,0.8-2,0.8-2.8,0c-0.8-0.8-0.8-2,0-2.8c0.8-0.8,2-0.8,2.8,0C22.2,27.9,22.2,29.1,21.4,29.9z"></path>
  </g>

   
    <g class="icon__content icon__content-shine">
        <path d="M21.4,12.9c-0.8,0.8-2,0.8-2.8,0c-0.8-0.8-0.8-2,0-2.8c0.8-0.8,2-0.8,2.8,0C22.2,10.9,22.2,12.1,21.4,12.9z"></path>
  <path d="M12.9,21.4c-0.8,0.8-2,0.8-2.8,0c-0.8-0.8-0.8-2,0-2.8c0.8-0.8,2-0.8,2.8,0C13.7,19.4,13.7,20.6,12.9,21.4z"></path>
  <path d="M29.9,21.4c-0.8,0.8-2,0.8-2.8,0c-0.8-0.8-0.8-2,0-2.8c0.8-0.8,2-0.8,2.8,0C30.7,19.4,30.7,20.6,29.9,21.4z"></path>
  <path d="M21.4,29.9c-0.8,0.8-2,0.8-2.8,0c-0.8-0.8-0.8-2,0-2.8c0.8-0.8,2-0.8,2.8,0C22.2,27.9,22.2,29.1,21.4,29.9z"></path>
    </g>

    <g class="icon__content icon__content-shine-permanent">
        <path d="M21.4,12.9c-0.8,0.8-2,0.8-2.8,0c-0.8-0.8-0.8-2,0-2.8c0.8-0.8,2-0.8,2.8,0C22.2,10.9,22.2,12.1,21.4,12.9z"></path>
  <path d="M12.9,21.4c-0.8,0.8-2,0.8-2.8,0c-0.8-0.8-0.8-2,0-2.8c0.8-0.8,2-0.8,2.8,0C13.7,19.4,13.7,20.6,12.9,21.4z"></path>
  <path d="M29.9,21.4c-0.8,0.8-2,0.8-2.8,0c-0.8-0.8-0.8-2,0-2.8c0.8-0.8,2-0.8,2.8,0C30.7,19.4,30.7,20.6,29.9,21.4z"></path>
  <path d="M21.4,29.9c-0.8,0.8-2,0.8-2.8,0c-0.8-0.8-0.8-2,0-2.8c0.8-0.8,2-0.8,2.8,0C22.2,27.9,22.2,29.1,21.4,29.9z"></path>
    </g>
  
</svg>

  </button>
  <button class="navigation__sectors-next icon__hover-trigger navigation__only-device" data-sector-nav="next" data-message="Move to next sector" data-audio-play="button2">
    
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <g mask="url(#arrow-mask)">
  <g class="arrow__animation-wrapper" direction="right">
    <path vector-effect="non-scaling-stroke" d="M24.5,19.9l-3.4-3.4l-0.8,0.9l1.9,2h-6.7v1.2h6.7l-1.9,2.1l0.8,0.9L24.5,19.9z"></path>
    <path vector-effect="non-scaling-stroke" d="M24.5,19.9l-3.4-3.4l-0.8,0.9l1.9,2h-6.7v1.2h6.7l-1.9,2.1l0.8,0.9L24.5,19.9z"></path>
  </g>
</g>
  </g>

  
</svg>

  </button>

</div>
    <!-- Popups -->
    




<div class="popup popup__legal" data-popup="legal">
  <h2>Whitepaper</h2>
  <div class="popup__content">

    
      <div class="popup__legal-item">
        <h3>Campinas-SP</h3>
        <p>Rua Gustavo Ambrust, 36,<br>Cambuí</p>
      </div>
    
      <div class="popup__legal-item">
        <h3>CHAIRMAN</h3>
        <p>Marcio Rosa</p>
      </div>
    
      <div class="popup__legal-item">
        <h3>Contato!</h3>
        <p>Whatsapp:<br>+55 11.94492-0944</p>
      </div>
    
      <div class="popup__legal-item">
        <h3>São Paulo-SP</h3>
        <div><p>Rua Tenerife, 31</p><p>Vila Olimpia</p></div>
      </div>
    
      <div class="popup__legal-item">
        <h3>© 2026 M&C Ltda.</h3>
        <p> <br><a href="https://token.numerals.com.br/white-paper" target="_blank">Whitepaper</a>
             <br><a href="https://token.numerals.com.br/terms-and-condition" target="_blank">Termos de Uso</a>
        <br><a href="https://token.numerals.com.br/privacy-policy" target="_blank">Política de Privacidade</a></p>
      </div>
    
      <div class="popup__legal-item">
        <h3>Email contato</h3>
        <p><a href="mailto:contato@numerals.com.br">contato@numerals.com.br</a></p>
      </div>
    

  </div>
  <button class="popup__ui icon__hover-trigger" data-popup-close="true" data-animation="arrow-icon" data-message="Close legal page, back to sector" data-audio-play="button2" style="pointer-events: none;">
    <p>Voltar</p>
    
<svg class="icon icon__round icon__size-normal" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke" style="opacity: 0; visibility: hidden;"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <g mask="url(#arrow-mask)">
  <g class="arrow__animation-wrapper" direction="left" data-svg-origin="15.5 16.399999618530273" transform="matrix(1,0,0,1,9,0)" style="transform-origin: 0px 0px;">
    <path vector-effect="non-scaling-stroke" d="M15.5,20.1l3.4,3.4l0.8-0.9l-1.9-2h6.7v-1.2h-6.7l1.9-2.1l-0.8-0.9L15.5,20.1z"></path>
    <path vector-effect="non-scaling-stroke" d="M15.5,20.1l3.4,3.4l0.8-0.9l-1.9-2h6.7v-1.2h-6.7l1.9-2.1l-0.8-0.9L15.5,20.1z" data-svg-origin="15.5 16.399999618530273" transform="matrix(1,0,0,1,13.5,0)" style="transform-origin: 0px 0px;"></path>
  </g>
</g>
  </g>

  
</svg>

  </button>
</div>

    <!-- Footer -->
    <footer class="footer__wrapper">

  <div class="footer__zone">
    <p class="footer__not-mobile"></p>
    <!-- Links para o Google e agentes de IA: ficam no HTML, mas não aparecem na tela -->
    <nav aria-label="Institucional" style="position:absolute;width:1px;height:1px;margin:-1px;padding:0;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;border:0;"><a href="/sobre">Sobre</a> · <a href="mailto:contato@numerals.com.br">Contato</a> · <a href="https://token.numerals.com.br/terms-and-condition" target="_blank" rel="noopener">Termos de Uso</a> · <a href="https://token.numerals.com.br/privacy-policy" target="_blank" rel="noopener">Privacidade</a></nav>
    
  </div>

  <div class="footer__zone"> 
    <div class="footer__audio-toggle active-audio" data-toggle-audio="true">
      <svg viewBox="0 0 99 36" xmlns="http://www.w3.org/2000/svg" width="99" height="36" class="audio__icon-text-wrapper">  
  <g class="audio__icon-fixed">
    <path vector-effect="non-scaling-stroke" class="audio__icon-text" d="M19.3,20.5h-1l2.8-6.4h0.8l2.7,6.4h-1L23,18.9h-3L19.3,20.5z M20.3,18.2h2.4l-1.2-3L20.3,18.2z
      M30.5,20.7c-0.4,0-0.8-0.1-1.1-0.2c-0.3-0.1-0.6-0.3-0.8-0.6c-0.2-0.2-0.4-0.5-0.5-0.8c-0.1-0.3-0.1-0.6-0.1-0.9v-4h0.9v4
      c0,0.2,0,0.4,0.1,0.6c0.1,0.2,0.1,0.4,0.3,0.6c0.1,0.2,0.3,0.3,0.5,0.4c0.2,0.1,0.5,0.2,0.8,0.2c0.3,0,0.5-0.1,0.7-0.2
      c0.2-0.1,0.4-0.2,0.5-0.4c0.1-0.2,0.2-0.4,0.3-0.6c0.1-0.2,0.1-0.4,0.1-0.6v-4H33v4c0,0.3-0.1,0.6-0.2,0.9
      c-0.1,0.3-0.2,0.6-0.4,0.8c-0.2,0.2-0.5,0.4-0.8,0.6C31.3,20.6,30.9,20.7,30.5,20.7z M37.2,14.1h2.2c0.4,0,0.8,0.1,1.2,0.2
      c0.4,0.1,0.8,0.3,1.1,0.6c0.3,0.3,0.6,0.6,0.8,1c0.2,0.4,0.3,0.9,0.3,1.4c0,0.5-0.1,1-0.3,1.4c-0.2,0.4-0.5,0.7-0.8,1
      c-0.3,0.3-0.7,0.5-1.1,0.6c-0.4,0.1-0.8,0.2-1.2,0.2h-2.2V14.1z M38,19.7h1.1c0.4,0,0.7-0.1,1.1-0.2c0.3-0.1,0.6-0.3,0.8-0.5
      c0.2-0.2,0.4-0.5,0.6-0.8c0.1-0.3,0.2-0.6,0.2-1c0-0.4-0.1-0.7-0.2-1c-0.1-0.3-0.3-0.5-0.6-0.7c-0.2-0.2-0.5-0.4-0.8-0.5
      c-0.3-0.1-0.7-0.2-1.1-0.2H38V19.7z M47.6,20.5h-0.9v-6.4h0.9V20.5z M58.3,17.3c0,0.5-0.1,0.9-0.3,1.4c-0.2,0.4-0.4,0.8-0.7,1.1
      c-0.3,0.3-0.7,0.5-1.1,0.7c-0.4,0.2-0.9,0.2-1.3,0.2s-0.9-0.1-1.4-0.2c-0.4-0.2-0.8-0.4-1.1-0.7c-0.3-0.3-0.5-0.7-0.7-1.1
      c-0.2-0.4-0.3-0.9-0.3-1.4c0-0.5,0.1-1,0.3-1.4c0.2-0.4,0.4-0.8,0.7-1.1c0.3-0.3,0.7-0.5,1.1-0.7C54,14,54.4,14,54.9,14
      s0.9,0.1,1.3,0.2c0.4,0.2,0.8,0.4,1.1,0.7c0.3,0.3,0.5,0.6,0.7,1.1C58.2,16.4,58.3,16.8,58.3,17.3z M57.3,17.3c0-0.3-0.1-0.7-0.2-1
      c-0.1-0.3-0.3-0.6-0.5-0.8c-0.2-0.2-0.5-0.4-0.8-0.5c-0.3-0.1-0.6-0.2-1-0.2c-0.4,0-0.7,0.1-1,0.2c-0.3,0.1-0.5,0.3-0.8,0.5
      c-0.2,0.2-0.4,0.5-0.5,0.8c-0.1,0.3-0.2,0.6-0.2,1c0,0.4,0.1,0.7,0.2,1c0.1,0.3,0.3,0.6,0.5,0.8c0.2,0.2,0.5,0.4,0.8,0.5
      s0.6,0.2,1,0.2c0.4,0,0.7-0.1,1-0.2c0.3-0.1,0.6-0.3,0.8-0.5c0.2-0.2,0.4-0.5,0.5-0.8C57.3,18,57.3,17.7,57.3,17.3z"></path>

    <path vector-effect="non-scaling-stroke" class="audio__icon-border" d="M20,35.3C9.6,35.3,1.1,27.5,1.1,18S9.6,0.7,20,0.7h59c10.4,0,18.9,7.7,18.9,17.3S89.4,35.3,79,35.3H20z"></path>

  </g>
</svg>

<svg class="audio__circles" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">

  <g>
    <circle class="audio__icon-circle" cx="50" cy="50" r="35" vector-effect="non-scaling-stroke" fill="none"></circle>
    <circle class="audio__icon-circle" cx="50" cy="50" r="35" vector-effect="non-scaling-stroke" fill="none"></circle>
    <circle class="audio__icon-circle" cx="50" cy="50" r="35" vector-effect="non-scaling-stroke" fill="none"></circle>
    <circle class="audio__icon-circle" cx="50" cy="50" r="35" vector-effect="non-scaling-stroke" fill="none"></circle>
  </g>

  <circle class="audio__icon-circle-first" cx="50" cy="50" r="35" vector-effect="non-scaling-stroke"></circle>
  <circle class="audio__icon-center" cx="50" cy="50" r="5" vector-effect="non-scaling-stroke"></circle>
</svg>


    </div>
  </div>

</footer>
    
    <!-- Icon arrows mask -->
    
    
  <svg viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" style="position: absolute; height: 0; width: 0;" aria-hidden="true">
    <defs>
      <mask id="arrow-mask">
        <rect x="0" y="0" style="fill:#000;" width="40" height="40"></rect>
        <rect x="15" y="15" style="fill:#FFFFFF;" width="10" height="10"></rect>
      </mask>
    </defs>
  </svg>



    <!-- Canvas - scripts -->

    <script src="bundle/main.js?v=16"></script>
    <script>
      // Tela "iniciar": aparece só na primeira visita à home. Nos links diretos de seção (/crypto, /sobre...)
      // e em quem já entrou antes, o site entra sozinho sem áudio, como o clique em "continue sem áudio".
      // (O navegador só deixa tocar som depois de um clique; o botão "audio" do rodapé liga o som.)
      (function () {
        var CHAVE = 'numerals_entrou';
        var jaEntrou = false;
        try { jaEntrou = localStorage.getItem(CHAVE) === '1'; } catch (e) {}
        document.querySelectorAll('.loader [data-target-loader]').forEach(function (b) {
          b.addEventListener('click', function () { try { localStorage.setItem(CHAVE, '1'); } catch (e) {} });
        });
        var caminho = location.pathname.replace(/\/+$/, '');
        if (!jaEntrou && (caminho === '' || caminho === '/index.php')) return;
        var entrar = function () {
          var b = document.querySelector('.loader .loader__audio-disable');
          if (b) b.click();
        };
        if (document.body.classList.contains('loader__ready')) return entrar();
        var obs = new MutationObserver(function () {
          if (document.body.classList.contains('loader__ready')) { obs.disconnect(); entrar(); }
        });
        obs.observe(document.body, { attributes: true, attributeFilter: ['class'] });
      })();
    </script><canvas width="1069" height="697" style="display: block; width: 1069px; height: 697px;" class="canvas__view"></canvas>
  

<div style="overflow: hidden; pointer-events: none; width: 1069px; height: 697px; perspective: 1105.3px;" class="renderer__domElement"><div style="transform-style: preserve-3d; pointer-events: none; width: 1069px; height: 697px; transform: translateZ(1105.3px) matrix3d(0.953174, 0.206935, 0.220539, 0, 0, -0.72924, 0.684258, 0, -0.302423, 0.652217, 0.695092, 0, 0, 0, -396.973, 1) translate(534.5px, 348.5px);"><div draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(0.0269995, 0, 0.000164948, 0, 0, -0.027, 0, 0, -0.000164948, 0, 0.0269995, 0, 0, 0, 100, 1);"></div><div class="sector__main-content" reference-data-sector="economics" draggable="false" style="position: absolute; pointer-events: none; user-select: none; opacity: 3.95253e-323; transform: translate(-50%, -50%) matrix3d(0.0269995, 0, 0.000164948, 0, 0, -0.027, 0, 0, -0.000164948, 0, 0.0269995, 0, -0.0274914, 3.24, 104.5, 1);">

    <h3>Knowledge &amp; Data</h3>
    <h2>What if we could untangle software monopolies and liberate knowledge and data?</h2>

    
      <button class="sector__logos-overview-opener" data-open-logos="economics">Veja nosso portfolio</button>
    

    

  </div><button class="company__item" data-sector="economics" data-logo="0" data-message="Open Pitch company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(0.0265661, 0, 0.00482118, 0, 0, -0.027, 0, 0, -0.00482118, 0, 0.0265661, 0, -9.93581, -5.607, 99.9393, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #6d48ff;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/26fd5458d061d13a3c826bb3ff20d5fe04bd7420-850x263.svg?w=400&amp;auto=format" alt="Company Logo - A platform for creating and sharing ideas" style="display: none;">

      <div class="company__item-content">
        <p>A platform for creating and sharing ideas</p>
        <div class="company__item-links">
          
            <a href="https://pitch.com/" target="_blank" class="icon__hover-trigger">pitch site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="economics" data-logo="1" data-message="Open Autocode company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(0.0269449, 0, 0.00172452, 0, 0, -0.027, 0, 0, -0.00172452, 0, 0.0269449, 0, -3.31194, -5.607, 99.9798, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #6d48ff;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/33884540b187180aaa14cc5d83906c1199aae0a4-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Empowering the next million developers" style="display: none;">

      <div class="company__item-content">
        <p>Empowering the next million developers</p>
        <div class="company__item-links">
          
            <a href="https://autocode.com/" target="_blank" class="icon__hover-trigger">autocode
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="economics" data-logo="2" data-message="Open Next Matter company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(0.0269639, 0, -0.00139517, 0, 0, -0.027, 0, 0, 0.00139517, 0, 0.0269639, 0, 3.31194, -5.607, 100.02, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #6d48ff;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/20aa52138189a876fb67cba7f973f2bed6b84a7d-850x263.svg?w=400&amp;auto=format" alt="Company Logo - The all-in-one platform for operations" style="display: none;">

      <div class="company__item-content">
        <p>The all-in-one platform for operations</p>
        <div class="company__item-links">
          
            <a href="https://www.nextmatter.com/" target="_blank" class="icon__hover-trigger">next matter site 
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="economics" data-logo="3" data-message="Open GRID company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(0.026623, 0, -0.00449624, 0, 0, -0.027, 0, 0, 0.00449624, 0, 0.026623, 0, 9.93581, -5.607, 100.061, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #6d48ff;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/53197560536f6809a2139419bb492f832d1c47c5-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Unleashing data hidden in spreadsheets" style="display: none;">

      <div class="company__item-content">
        <p>Unleashing data hidden in spreadsheets</p>
        <div class="company__item-links">
          
            <a href="https://grid.is/" target="_blank" class="icon__hover-trigger">grid site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="economics" data-logo="4" data-message="Open Vectary company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(0.0265661, 0, 0.00482118, 0, 0, -0.027, 0, 0, -0.00482118, 0, 0.0265661, 0, -9.93581, -8.82, 99.9393, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #6d48ff;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/432a19cd065204a518bcef674a8b067067ff88ce-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Powering the 3D web" style="display: none;">

      <div class="company__item-content">
        <p>Powering the 3D web</p>
        <div class="company__item-links">
          
            <a href="https://www.vectary.com/" target="_blank" class="icon__hover-trigger">vectary site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="economics" data-logo="5" data-message="Open Wonder company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(0.0269449, 0, 0.00172452, 0, 0, -0.027, 0, 0, -0.00172452, 0, 0.0269449, 0, -3.31194, -8.82, 99.9798, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #6d48ff;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/feda7c5b7245a09f92c2e4903f51b5e7ad7622df-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Where large groups meet online" style="display: none;">

      <div class="company__item-content">
        <p>Where large groups meet online</p>
        <div class="company__item-links">
          
            <a href="https://www.wonder.me/" target="_blank" class="icon__hover-trigger">wonder site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="economics" data-logo="6" data-message="Open Lottie company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(0.0269639, 0, -0.00139517, 0, 0, -0.027, 0, 0, 0.00139517, 0, 0.0269639, 0, 3.31194, -8.82, 100.02, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #6d48ff;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/7f8d072f0d84609bbeaa02b71d3b3655fa15e784-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Reimagining a child’s first digital steps" style="display: none;">

      <div class="company__item-content">
        <p>Reimagining a child’s first digital steps</p>
        <div class="company__item-links">
          
            <a href="https://golottie.com/" target="_blank" class="icon__hover-trigger">lottie site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><div draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(0.00818643, 0, 0.025729, 0, 0, -0.027, 0, 0, -0.025729, 0, 0.00818643, 0, -95.1057, 0, 30.9017, 1);"></div><div class="sector__main-content" reference-data-sector="engineering" draggable="false" style="position: absolute; pointer-events: none; user-select: none; opacity: 3.95253e-323; transform: translate(-50%, -50%) matrix3d(0.00818643, 0, 0.025729, 0, 0, -0.027, 0, 0, -0.025729, 0, 0.00818643, 0, -99.3938, 3.24, 32.2661, 1);">

    <h3>computation &amp; engineering</h3>
    <h2>What if we could solve our largest planetary challenges?</h2>

    
      <button class="sector__logos-overview-opener" data-open-logos="engineering">Veja nosso portfolio</button>
    

    

  </div><button class="company__item" data-sector="engineering" data-logo="0" data-message="Open SeeQC company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(0.00362415, 0, 0.0267557, 0, 0, -0.027, 0, 0, -0.0267557, 0, 0.00362415, 0, -98.1183, -5.607, 21.4334, 1); opacity: 0;">

      <div class="dot" style="--dot: #9f5ef1;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/00a9700e3039f9e303a0c04467162a86b842ef3c-849x263.svg?w=400&amp;auto=format" alt="Company Logo - Making quantum computing a reality" style="display: none;">

      <div class="company__item-content">
        <p>Making quantum computing a reality</p>
        <div class="company__item-links">
          
            <a href="https://seeqc.com/" target="_blank" class="icon__hover-trigger">seeqc site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="451" height="140"></canvas></button><button class="company__item" data-sector="engineering" data-logo="1" data-message="Open Marvel Fusion company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(0.00668631, 0, 0.026159, 0, 0, -0.027, 0, 0, -0.026159, 0, 0.00668631, 0, -96.1099, -5.607, 27.7456, 1); opacity: 0;">

      <div class="dot" style="--dot: #9f5ef1;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/38234377529f3eb847f5c22b3a7199885cf3d597-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Abundant, safe energy through laser-induced fusion" style="display: none;">

      <div class="company__item-content">
        <p>Abundant, safe energy through laser-induced fusion</p>
        <div class="company__item-links">
          
            <a href="https://marvelfusion.com/" target="_blank" class="icon__hover-trigger">marvel fusion
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="engineering" data-logo="2" data-message="Open Dance company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(0.0096592, 0, 0.0252131, 0, 0, -0.027, 0, 0, -0.0252131, 0, 0.0096592, 0, -94.1014, -5.607, 34.0578, 1); opacity: 0;">

      <div class="dot" style="--dot: #9f5ef1;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/21e24580348af3ef7b29346da1db9d51a2c86b97-850x263.svg?w=400&amp;auto=format" alt="Company Logo - E-bike based clean urban transportation movement" style="display: none;">

      <div class="company__item-content">
        <p>E-bike based clean urban transportation movement</p>
        <div class="company__item-links">
          
            <a href="https://dance.co/" target="_blank" class="icon__hover-trigger">dance site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="engineering" data-logo="3" data-message="Open VSPARTICLE company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(0.0125031, 0, 0.0239306, 0, 0, -0.027, 0, 0, -0.0239306, 0, 0.0125031, 0, -92.093, -5.607, 40.37, 1); opacity: 0;">

      <div class="dot" style="--dot: #9f5ef1;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/85b0f08a25e7151f3ee444f249655ea05148ffd4-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Unlocking the capabilities of nanoparticles" style="display: none;">

      <div class="company__item-content">
        <p>Unlocking the capabilities of nanoparticles</p>
        <div class="company__item-links">
          
            <a href="https://vsparticle.com/" target="_blank" class="icon__hover-trigger">vsparticle
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><div draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.02194, 0, 0.0157365, 0, 0, -0.027, 0, 0, -0.0157365, 0, -0.02194, 0, -58.7785, 0, -80.9017, 1);"></div><div class="sector__main-content" reference-data-sector="biology" draggable="false" style="position: absolute; pointer-events: none; user-select: none; opacity: 3.95253e-323; transform: translate(-50%, -50%) matrix3d(-0.02194, 0, 0.0157365, 0, 0, -0.027, 0, 0, -0.0157365, 0, -0.02194, 0, -61.4013, 3.24, -84.5584, 1);">

    <h3>Biology</h3>
    <h2>What if we could live long and prosper with nature as our most powerful technology?</h2>

    
      <button class="sector__logos-overview-opener" data-open-logos="biology">Veja nosso portfolio</button>
    

    

  </div><button class="company__item" data-sector="biology" data-logo="0" data-message="Open Bit bio company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0243262, 0, 0.0117147, 0, 0, -0.027, 0, 0, -0.0117147, 0, -0.0243262, 0, -50.7046, -5.607, -86.6927, 1); opacity: 0;">

      <div class="dot" style="--dot: #d072f1;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/cc266e22770dae30ff3425db9b66c7669afd4a2d-851x263.svg?w=400&amp;auto=format" alt="Company Logo - Novel therapies through programmable stem-cells" style="display: none;">

      <div class="company__item-content">
        <p>Novel therapies through programmable stem-cells</p>
        <div class="company__item-links">
          
            <a href="http://www.bit.bio/" target="_blank" class="icon__hover-trigger">bit bio site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="453" height="140"></canvas></button><button class="company__item" data-sector="biology" data-logo="1" data-message="Open Meatable company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0228125, 0, 0.0144426, 0, 0, -0.027, 0, 0, -0.0144426, 0, -0.0228125, 0, -56.0872, -5.607, -82.832, 1); opacity: 0;">

      <div class="dot" style="--dot: #d072f1;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/a978906a33548ae4025bf6cdddfb26cb4dc51c3d-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Enabling an animal free economy" style="display: none;">

      <div class="company__item-content">
        <p>Enabling an animal free economy</p>
        <div class="company__item-links">
          
            <a href="https://www.meatable.com/" target="_blank" class="icon__hover-trigger">meatable site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="biology" data-logo="2" data-message="Open Positive Food Co. company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0209942, 0, 0.0169777, 0, 0, -0.027, 0, 0, -0.0169777, 0, -0.0209942, 0, -61.4698, -5.607, -78.9714, 1); opacity: 0;">

      <div class="dot" style="--dot: #d072f1;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/f64e374e1843232c9deac6240b1155ea5b9969f1-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Re-thinking convenience food for health and sustainability" style="display: none;">

      <div class="company__item-content">
        <p>Re-thinking convenience food for health and sustainability</p>
        <div class="company__item-links">
          
            <a href="https://www.positive.co/" target="_blank" class="icon__hover-trigger">positive site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="biology" data-logo="3" data-message="Open Biofidelity company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0188956, 0, 0.0192861, 0, 0, -0.027, 0, 0, -0.0192861, 0, -0.0188956, 0, -66.8524, -5.607, -75.1107, 1); opacity: 0;">

      <div class="dot" style="--dot: #d072f1;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/b67bd6007de4afd761059b6e3ba64fa5a665fb0e-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Democratizing accurate and affordable cancer diagnostics" style="display: none;">

      <div class="company__item-content">
        <p>Democratizing accurate and affordable cancer diagnostics</p>
        <div class="company__item-links">
          
            <a href="https://biofidelity.com/" target="_blank" class="icon__hover-trigger">biofidelity site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="biology" data-logo="4" data-message="Open Rarebase company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0243262, 0, 0.0117147, 0, 0, -0.027, 0, 0, -0.0117147, 0, -0.0243262, 0, -50.7046, -8.82, -86.6927, 1); opacity: 0;">

      <div class="dot" style="--dot: #d072f1;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/509d8f56ec035526a12a4e0a997937c7674a7aeb-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Enabling rare disease therapy breakthroughs" style="display: none;">

      <div class="company__item-content">
        <p>Enabling rare disease therapy breakthroughs</p>
        <div class="company__item-links">
          
            <a href="https://www.rarebase.org/" target="_blank" class="icon__hover-trigger">rarebase site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="biology" data-logo="5" data-message="Open Origin.bio company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0228125, 0, 0.0144426, 0, 0, -0.027, 0, 0, -0.0144426, 0, -0.0228125, 0, -56.0872, -8.82, -82.832, 1); opacity: 0;">

      <div class="dot" style="--dot: #d072f1;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/a28a1da3913565ddaca8215585588be8554d397c-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Re-inventing how goods and materials are produced  " style="display: none;">

      <div class="company__item-content">
        <p>Re-inventing how goods and materials are produced  </p>
        <div class="company__item-links">
          
            <a href="https://origin.bio/" target="_blank" class="icon__hover-trigger">origin.bio site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><div draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0217461, 0, -0.0160034, 0, 0, -0.027, 0, 0, 0.0160034, 0, -0.0217461, 0, 58.7785, 0, -80.9017, 1);"></div><div class="sector__main-content" reference-data-sector="crypto" draggable="false" style="position: absolute; pointer-events: none; user-select: none; opacity: 3.95253e-323; transform: translate(-50%, -50%) matrix3d(-0.0217461, 0, -0.0160034, 0, 0, -0.027, 0, 0, 0.0160034, 0, -0.0217461, 0, 61.4458, 3.24, -84.526, 1);">

    <h3>WEB3</h3>
    <h2>What if we could reinvent the internet for permissionless innovation and enable the separation of state, money and institutions?</h2>

    
      <button class="sector__logos-overview-opener" data-open-logos="crypto">Veja nosso portfolio</button>
    

    

  </div><button class="company__item" data-sector="crypto" data-logo="0" data-message="Open Protocol Labs company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0186586, 0, -0.0195156, 0, 0, -0.027, 0, 0, 0.0195156, 0, -0.0186586, 0, 66.7811, -5.607, -75.0125, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #0064b9;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/40176997d97e53980a673040e43bc4634348a304-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Building the next generation of the internet" style="display: none;">

      <div class="company__item-content">
        <p>Building the next generation of the internet</p>
        <div class="company__item-links">
          
            <a href="https://protocol.ai/" target="_blank" class="icon__hover-trigger">Protocol Labs site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="crypto" data-logo="1" data-message="Open Filecoin company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0207852, 0, -0.017233, 0, 0, -0.027, 0, 0, 0.017233, 0, -0.0207852, 0, 61.446, -5.607, -78.9386, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #0064b9;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/8909ad3c1093534ad8e6c991bbaa9b5e6d89d28c-850x263.svg?w=400&amp;auto=format" alt="Company Logo - A safe and resilient storage network for humanity's data" style="display: none;">

      <div class="company__item-content">
        <p>A safe and resilient storage network for humanity's data</p>
        <div class="company__item-links">
          
            <a href="https://filecoin.io/" target="_blank" class="icon__hover-trigger">Filecoin
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="crypto" data-logo="2" data-message="Open Pequi / M&C company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0226343, 0, -0.0147203, 0, 0, -0.027, 0, 0, 0.0147203, 0, -0.0226343, 0, 56.111, -5.607, -82.8648, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #0064b9;" aria-hidden="true"></div>
      
      <img src="assets/svg/pequi.svg?w=400&amp;auto=format" alt="Company Logo - Your Ultimate LegalTec AI Platform" style="display: none;">

      <div class="company__item-content">
        <p>Your Ultimate LegalTec AI Platform</p>
        <div class="company__item-links">
          
            <a href="https://pequi.me/" target="_blank" class="icon__hover-trigger">Pequi
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="crypto" data-logo="3" data-message="Open Radicle company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0241813, 0, -0.0120111, 0, 0, -0.027, 0, 0, 0.0120111, 0, -0.0241813, 0, 50.776, -5.607, -86.7909, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #0064b9;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/e2a205f6d0f5f755ee488c89f7de9e752b155ff2-850x263.svg?w=400&amp;auto=format" alt="Company Logo - A decentralized backbone for the world's code base" style="display: none;">

      <div class="company__item-content">
        <p>A decentralized backbone for the world's code base</p>
        <div class="company__item-links">
          
            <a href="https://radicle.xyz/" target="_blank" class="icon__hover-trigger">radicle site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="crypto" data-logo="4" data-message="Open Lucia company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0186586, 0, -0.0195156, 0, 0, -0.027, 0, 0, 0.0195156, 0, -0.0186586, 0, 66.7811, -8.82, -75.0125, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #0064b9;" aria-hidden="true"></div>
      
      <img src="assets/svg/lucia.svg?w=400&amp;auto=format" alt="Company Logo - Mais tempo. Menos chamadas perdidas." style="display: none;">

      <div class="company__item-content">
        <p>Mais tempo. Menos chamadas perdidas.</p>
        <div class="company__item-links">
          
            <a href="https://lucia.social/" target="_blank" class="icon__hover-trigger">Lucia site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="crypto" data-logo="5" data-message="Open airtm company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0207852, 0, -0.017233, 0, 0, -0.027, 0, 0, 0.017233, 0, -0.0207852, 0, 61.446, -8.82, -78.9386, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #0064b9;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/bd96d0031ebed38e988484fc856e1516a2c8b3e0-850x263.svg?w=400&amp;auto=format" alt="Company Logo - p2p financial liberty platform" style="display: none;">

      <div class="company__item-content">
        <p>p2p financial liberty platform</p>
        <div class="company__item-links">
          
            <a href="https://www.airtm.com/en/" target="_blank" class="icon__hover-trigger">AirTM site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="crypto" data-logo="6" data-message="Open Centrifuge company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0226343, 0, -0.0147203, 0, 0, -0.027, 0, 0, 0.0147203, 0, -0.0226343, 0, 56.111, -8.82, -82.8648, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #0064b9;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/f5dfd031b254e27dc5a1eb09921f8c2537ac27d8-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Bringing real world assets to DeFi" style="display: none;">

      <div class="company__item-content">
        <p>Bringing real world assets to DeFi</p>
        <div class="company__item-links">
          
            <a href="https://centrifuge.io/" target="_blank" class="icon__hover-trigger">Centrifuge site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="crypto" data-logo="7" data-message="Open Decred company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0241813, 0, -0.0120111, 0, 0, -0.027, 0, 0, 0.0120111, 0, -0.0241813, 0, 50.776, -8.82, -86.7909, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #0064b9;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/5feaa3caddb83a006cd3b4280d97303bdec9ae58-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Crypto currency with strong governance" style="display: none;">

      <div class="company__item-content">
        <p>Crypto currency with strong governance</p>
        <div class="company__item-links">
          
            <a href="https://decred.org/" target="_blank" class="icon__hover-trigger">Decred site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="crypto" data-logo="8" data-message="Open Violet company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0162862, 0, -0.0215351, 0, 0, -0.027, 0, 0, 0.0215351, 0, -0.0162862, 0, 72.1089, -8.82, -71.0916, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #0064b9;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/8040b4aca1579ac84e1e9aadb1232d52b1e5cdc8-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Layer 2 solution for identity" style="display: none;">

      <div class="company__item-content">
        <p>Layer 2 solution for identity</p>
        <div class="company__item-links">
          
            <a href="https://violet.co/" target="_blank" class="icon__hover-trigger">Violet site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
            <!--a href="https://ico.blockchainventures.com.br/login" target="_blank" class="icon__hover-trigger">Login
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a-->
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="crypto" data-logo="9" data-message="Open Housecat company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0254039, 0, -0.0091455, 0, 0, -0.027, 0, 0, 0.0091455, 0, -0.0254039, 0, 45.4482, -8.82, -90.7118, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #0064b9;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/cc21eea2c23b18adc16a3bcb1ff988728a01a983-850x263.svg?w=400&amp;auto=format" alt="Company Logo - Democratizing crypto investment strategies for users, empowering individuals to become asset managers." style="display: none;">

      <div class="company__item-content">
        <p>Democratizing crypto investment strategies for users, empowering individuals to become asset managers.</p>
        <div class="company__item-links">
          
            <a href="https://housecat.com/" target="_blank" class="icon__hover-trigger">Housecat site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="crypto" data-logo="10" data-message="Open Conta Fluxo company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0162862, 0, -0.0215351, 0, 0, -0.027, 0, 0, 0.0215351, 0, -0.0162862, 0, 72.1089, -5.607, -71.0916, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #0064b9;" aria-hidden="true"></div>
      
      <img src="assets/svg/contafluxo.svg?w=400&amp;auto=format" alt="Company Logo - Your Multi-Asset Digital Bank and Account" style="display: none;">

      <div class="company__item-content">
        <p>Your Multi-Asset Digital Bank and Account</p>
        <div class="company__item-links">
          
            <a href="https://contafluxo.com.br/" target="_blank" class="icon__hover-trigger">Conta Fluxo site
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
          
        </div>
      </div>

    <canvas width="452" height="140"></canvas></button><button class="company__item" data-sector="crypto" data-logo="11" data-message="Open DAOs and NFTs company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0254039, 0, -0.0091455, 0, 0, -0.027, 0, 0, 0.0091455, 0, -0.0254039, 0, 45.4482, -5.607, -90.7118, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #0064b9;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/74b348dc96b6ee6d23ef2c6b2a454ab284fee7a3-5094x1578.png?w=400&amp;auto=format" alt="Company Logo - Buildchain supports selected DAOs and invests in a portfolio of NFTs" style="display: none;">

      <div class="company__item-content">
        <p>Numerals supports selected DAOs and invests in a portfolio of NFTs</p>
        <div class="company__item-links">
          
        </div>
      </div>

    <canvas width="451" height="140"></canvas></button><button class="company__item" data-sector="crypto" data-logo="12" data-message="Open Public markets crypto company info" draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(-0.0136934, 0, -0.02327, 0, 0, -0.027, 0, 0, 0.02327, 0, -0.0136934, 0, 77.4439, -8.82, -67.1655, 1); opacity: 0; display: none;">

      <div class="dot" style="--dot: #0064b9;" aria-hidden="true"></div>
      
      <img src="https://cdn.sanity.io/images/vug3yiyj/production/d77ab756dd798e16b67c68f668a9ae332505a5f8-405x232.svg?w=400&amp;auto=format" alt="Company Logo - Buildchain invests in selected public challenger networks with live tokens, in addition to SAFT(E)s" style="display: none;">

      <div class="company__item-content">
        <p>Numerals invests in selected public challenger networks with live tokens, in addition to SAFT(E)s</p>
        <div class="company__item-links">
          
        </div>
      </div>

    <canvas width="244" height="140"></canvas></button><div draggable="false" style="position: absolute; pointer-events: auto; user-select: none; transform: translate(-50%, -50%) matrix3d(0.00850018, 0, -0.0256271, 0, 0, -0.027, 0, 0, 0.0256271, 0, 0.00850018, 0, 95.1057, 0, 30.9017, 1);"></div><div class="sector__main-content" reference-data-sector="buildchain" draggable="false" style="position: absolute; pointer-events: none; user-select: none; opacity: 3.95253e-323; transform: translate(-50%, -50%) matrix3d(0.00850018, 0, -0.0256271, 0, 0, -0.027, 0, 0, 0.0256271, 0, 0.00850018, 0, 99.3768, 0, 32.3184, 1);">

    <h3>Numerals</h3>
    <h2>Projetamos, criamos e desenvolvemos software financeiros com foco na experiência do usuário e na segurança das transações. Junte-se à maior e mais confiável rede de blockchain com a Numerals.</h2>


      <div class="sector__main-content_links">
        <button class="legal__link icon__hover-trigger" data-popup-open="legal" data-message="Open legal page">Investidor
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</button>
        <a class="icon__hover-trigger" target="_blank" href="https://www.linkedin.com/company/numerals">Updates
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
        <a class="icon__hover-trigger" target="_blank" href="https://twitter.com/buildinbrazil?lang=en">twitter
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
        <a class="icon__hover-trigger" target="_blank" href="mailto:jobs@numerals.com.br">jobs
<svg class="icon icon__round icon__size-small" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

  <circle class="icon__default-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__second-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__third-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>
<circle class="icon__background-circle" cx="20" cy="20" r="19.5" vector-effect="non-scaling-stroke"></circle>

  <g class="icon__content">
    <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


  </g>

   
    <g class="icon__content icon__content-shine">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>

    <g class="icon__content icon__content-shine-permanent">
      <path d="M16.5,15.3l1.2-1.2l5.8,5.8l-5.8,5.8l-1.2-1.2l4.6-4.7L16.5,15.3z"></path>


    </g>
  
</svg>
</a>
      </div>
    

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-J19YEWYYS0"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-J19YEWYYS0');
</script>

  </div></div></div></body></html>