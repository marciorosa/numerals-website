<?php
    include('inc/register_globals.php');
    include("inc/config.php");
    include("inc/conect.php");    
    include ("inc/header.php");
?>

<main class="main-content ajax-wrapper">

   <video id="background-video" autoplay loop muted playsinline preload="auto" poster="<?php echo $upload_url;?>home_main.jpg?v=6"><source src="<?php echo $upload_url;?>home-100.mp4" type="video/mp4"></video> 
   
<section
class="section--hero theme--dark layout--fullpage" style="background: transparent"><div
class="wrapper"><h1>Inteligência Artificial</h1><p target="_parent" onclick="window.location='<?php echo $url;?>solutions';" style="cursor: pointer;" class="button--more"><span
class="label">saiba mais</span></a></div></section><section
class="section--introduction" id="details"><div
class="bg-helper wrapper"><div
class="block theme--white"><div
class="field" data-field="#000000"></div></div><div
class="block theme--brand"><div
class="field" data-field="#000000"></div></div></div><div
class="wrapper"><article
class="block introduction theme--white"><header
class="section-header"><h2 class="headline" data-inview="bottom">Consultoria em Inteligência Artificial com Blockchain (Numerals)</h2></header><div
class="content"><p
class="lead" data-inview="bottom"></p><h1 data-inview="bottom">Saiba como estamos ajudando a aproveitar as oportunidades da IA​generativa.</h1><p class="button--more" data-inview="bottom" target="_parent" onclick="window.location='<?php echo $url;?>process';" style="cursor: pointer;"><span
class="label">saiba mais</span></a></div></article><article
class="block theme--brand"><header
class="section-header"><h2 class="headline" data-inview="bottom">alianças tecnológicas:</h2></header>

<div
class="content">


<style type="text/css">
	.logotypes{display:-webkit-box;display:-webkit-flex;display:-ms-flexbox;display:flex;-webkit-box-pack:start;-webkit-justify-content:flex-start;-ms-flex-pack:start;justify-content:flex-start}.logotypes .wrapper-technologies-logos{height:60px;display:-webkit-box;display:-webkit-flex;display:-ms-flexbox;display:flex;-webkit-box-align:center;-webkit-align-items:center;-ms-flex-align:center;align-items:center}
.logotypes .technologies-logos{max-width:50px;max-height:60px}.logotypes li{display:-webkit-box;display:-webkit-flex;display:-ms-flexbox;display:flex;max-width:50%;-webkit-box-align:center;-webkit-align-items:center;-ms-flex-align:center;align-items:center;-webkit-box-pack:center;-webkit-justify-content:center;-ms-flex-pack:center;justify-content:center;-webkit-box-flex:1;-webkit-flex:1;-ms-flex:1;flex:1;height:180px;height:18rem;padding:0 35px;padding:0 3.5rem}.logotypes.layout--2col{-webkit-flex-wrap:wrap;-ms-flex-wrap:wrap;flex-wrap:wrap}
.logotypes.layout--2col li{width:50%;height:115px;height:11.5rem;-webkit-box-flex:1;-webkit-flex:auto;-ms-flex:auto;flex:auto;padding:0}.logotypes.layout--2col li svg{width:100%;height:100%;max-width:60px;max-width:6rem;max-height:50px;max-height:5rem}.logotypes.layout--4col{-webkit-flex-wrap:wrap;-ms-flex-wrap:wrap;flex-wrap:wrap}.logotypes.layout--4col li{width:25%;height:115px;height:11.5rem;-webkit-box-flex:1;-webkit-flex:auto;-ms-flex:auto;flex:auto;padding:0;-webkit-box-orient:vertical;-webkit-box-direction:normal;-webkit-flex-direction:column;-ms-flex-direction:column;flex-direction:column}
.logotypes.layout--4col li .label{color:#fff;font-size:16px;font-size:1.6rem;margin-top:10px;margin-top:1rem}.logotypes.layout--4col li svg{width:100%;height:100%;max-width:60px;max-width:6rem;max-height:50px;max-height:5rem}.share h5,.share .h5{margin-bottom:6px;margin-bottom:.6rem;font-size:18px;font-size:1.8rem;letter-spacing:.025em;line-height:1.4444444444;color:inherit;font-family:inherit}.share ul{display:-webkit-box;display:-webkit-flex;display:-ms-flexbox;display:flex}.share li{margin-right:20px;margin-right:2rem;max-width:20px;max-width:2rem}
.share li a .label{display:none}.share li a svg{width:auto;height:15px;height:1.5rem}.share li a svg path{fill:#a5a5a5;-webkit-transition:all 300ms ease;transition:all 300ms ease}.share li a:hover svg path{fill:#ff5e00}.sidebar .search-form{position:relative;border-bottom:1px solid #ff5e00}.sidebar .search-form .input-group,.sidebar .search-form .input-group--placeholder{margin:0}.sidebar .search-form label{display:none}.sidebar .search-form input[type=search]{width:-webkit-calc(100% - 4.5rem);width:calc(100% - 4.5rem);height:45px;height:4.5rem;padding-left:0;padding-right:0;margin:0;border:0;background:#fff;color:#ff5e00;font-size:18px;font-size:1.8rem;letter-spacing:.025em}
</style>


<ul class="logotypes layout--2col">
											<li data-inview="bottom" class="inview-applied inview-visible">
							<div class="wrapper-technologies-logos">
																<img class="technologies-logos" src="<?php echo $url;?>/wp-content/themes/numerals/_/img/hyperledger-1.png" alt="Java">
															</div>
							
						</li>
											<li data-inview="bottom" class="inview-applied inview-visible">
							<div class="wrapper-technologies-logos">
																<img class="technologies-logos" src="<?php echo $url;?>/wp-content/themes/numerals/_/img/scala-1.png" alt="Scala">
															</div>
						
						</li>
											<li data-inview="bottom" class="inview-applied inview-visible">
							<div class="wrapper-technologies-logos">
																<img class="technologies-logos" src="<?php echo $url;?>/wp-content/themes/numerals/_/img/kafka_logo.png" alt="Kafka">
															</div>
							
						</li>
											<li data-inview="bottom" class="inview-applied inview-visible">
							<div class="wrapper-technologies-logos">
																<img class="technologies-logos" src="<?php echo $url;?>/wp-content/themes/numerals/_/img/kubernetes_logo.png" alt="Kubernetes">
															</div>
						
						</li>
											<li data-inview="bottom" class="inview-applied inview-visible">
							<div class="wrapper-technologies-logos">
																<img class="technologies-logos" src="<?php echo $url;?>/wp-content/themes/numerals/_/img/cassandra_logo-1.png" alt="Cassandra">
															</div>
						
						</li>
											<li data-inview="bottom" class="inview-applied inview-visible">
							<div class="wrapper-technologies-logos">
																<img class="technologies-logos" src="<?php echo $url;?>/wp-content/themes/numerals/_/img/kotlin_logo.png" alt="Kotlin">
															</div>
							
						</li>
											<li data-inview="bottom" class="inview-applied inview-visible">
							<div class="wrapper-technologies-logos">
																<img class="technologies-logos" src="<?php echo $url;?>/wp-content/themes/numerals/_/img/ethereum_logo.png" alt="Ethereum">
															</div>
							
						</li>
											<li data-inview="bottom" class="inview-applied inview-visible">
							<div class="wrapper-technologies-logos">
																<img class="technologies-logos" src="<?php echo $url;?>/wp-content/themes/numerals/_/img/ng-1.png" alt="Angular">
															</div>
							
						</li>
						
									</ul>




</div></article></div></section><section
class="section--features"><div
class="wrapper"><header
class="section-header"><h2 class="headline">blockchain services:</h2></header><article
class="features slider" data-slider data-slides-per-view="4"><figure
class="features-item slide" data-inview="bottom"><div
class="icon">
<svg
id="381ef0da-eae1-47f0-8942-3277defccee8" data-name="Warstwa 1"
	xmlns="http://www.w3.org/2000/svg" width="88.45" height="55.67" viewBox="0 0 88.45 55.67">
	<defs>
		<style>.\38 c0d7497-861c-4cda-97b2-8bfcdad12fd9{fill:#000000;}.\38 1d367a6-aaee-4852-988d-68fb927278b6,.ed45aefc-3c36-4dd8-89f2-80f5f0630a76{fill:none;stroke:#000000;stroke-linecap:round;}.\38 1d367a6-aaee-4852-988d-68fb927278b6{stroke-miterlimit:10;}.ed45aefc-3c36-4dd8-89f2-80f5f0630a76{stroke-linejoin:round;}</style>
	</defs>
	<title>Buildin_ikonkiPopr_MC_20160615</title>
	<path
class="8c0d7497-861c-4cda-97b2-8bfcdad12fd9" d="M497.16,389.87a2.59,2.59,0,0,0,2.68-2.24,0.27,0.27,0,0,1,.29-0.26h1.06a0.24,0.24,0,0,1,.24.26,1.37,1.37,0,0,1,0,.26,4.21,4.21,0,0,1-4.25,3.45c-2.53,0-4.49-1.8-4.49-4.88v-1.67c0-3.08,1.94-4.88,4.49-4.88a4.24,4.24,0,0,1,4.27,3.61,0.76,0.76,0,0,0,0,.13,0.25,0.25,0,0,1-.24.26h-1.06a0.31,0.31,0,0,1-.31-0.29,2.59,2.59,0,0,0-2.68-2.24c-1.65,0-2.86,1.19-2.86,3.3v1.89C494.3,388.7,495.53,389.87,497.16,389.87Z" transform="translate(-471.05 -347.34)"/>
	<path
class="8c0d7497-861c-4cda-97b2-8bfcdad12fd9" d="M508.71,379.9c2.53,0,4.49,1.8,4.49,4.88v1.67c0,3.08-2,4.88-4.49,4.88s-4.49-1.8-4.49-4.88v-1.67C504.22,381.71,506.15,379.9,508.71,379.9Zm0,10c1.65,0,2.84-1.17,2.84-3.3v-1.89c0-2.13-1.19-3.3-2.84-3.3s-2.82,1.17-2.82,3.3v1.89C505.89,388.7,507.08,389.87,508.71,389.87Z" transform="translate(-471.05 -347.34)"/>
	<path
class="8c0d7497-861c-4cda-97b2-8bfcdad12fd9" d="M523.32,390.75v-1a3.51,3.51,0,0,1-3.15,1.63c-2.42,0-4.18-1.72-4.18-4.93v-1.63c0-3.17,1.72-4.88,4.18-4.88a3.49,3.49,0,0,1,3.15,1.63v-5.43a0.37,0.37,0,0,1,.37-0.37h0.92a0.37,0.37,0,0,1,.37.37v14.65a0.36,0.36,0,0,1-.37.37h-0.92A0.36,0.36,0,0,1,523.32,390.75Zm0-4.18v-2c0-2-1.14-3.19-2.84-3.19s-2.82,1.28-2.82,3.32v1.87c0,2,1.08,3.3,2.82,3.3S523.32,388.59,523.32,386.57Z" transform="translate(-471.05 -347.34)"/>
	<path
class="8c0d7497-861c-4cda-97b2-8bfcdad12fd9" d="M532.76,389.87a2.61,2.61,0,0,0,2.68-1.87,0.37,0.37,0,0,1,.35-0.26h1a0.25,0.25,0,0,1,.26.26,1.5,1.5,0,0,1-.09.33,4.27,4.27,0,0,1-4.22,3c-2.55,0-4.53-1.8-4.53-4.88v-1.67c0-3.08,2-4.88,4.51-4.88s4.49,1.85,4.49,4.86v1.1a0.36,0.36,0,0,1-.4.35H529.9v0.48A2.88,2.88,0,0,0,532.76,389.87Zm2.82-5.28c0-2-1.19-3.21-2.84-3.21s-2.84,1.17-2.84,3.21v0.31h5.68v-0.31Z" transform="translate(-471.05 -347.34)"/>
	<polyline
class="81d367a6-aaee-4852-988d-68fb927278b6" points="73.89 31.13 84.63 37.72 73.89 43.78"/>
	<polyline
class="81d367a6-aaee-4852-988d-68fb927278b6" points="16.76 31.13 6.01 37.72 10.59 40.3"/>
	<path
class="81d367a6-aaee-4852-988d-68fb927278b6" d="M552,365.3a7,7,0,0,1,7-7" transform="translate(-471.05 -347.34)"/>
	<path
class="81d367a6-aaee-4852-988d-68fb927278b6" d="M552,365.3a7,7,0,0,0-7-7" transform="translate(-471.05 -347.34)"/>
	<path
class="81d367a6-aaee-4852-988d-68fb927278b6" d="M552,351.3a7,7,0,0,0,7,7" transform="translate(-471.05 -347.34)"/>
	<path
class="81d367a6-aaee-4852-988d-68fb927278b6" d="M552,351.3a7,7,0,0,1-7,7" transform="translate(-471.05 -347.34)"/>
	<path
class="81d367a6-aaee-4852-988d-68fb927278b6" d="M539.22,372.8a5.5,5.5,0,0,1,5.5-5.5" transform="translate(-471.05 -347.34)"/>
	<path
class="81d367a6-aaee-4852-988d-68fb927278b6" d="M539.23,372.8a5.49,5.49,0,0,0-5.48-5.5" transform="translate(-471.05 -347.34)"/>
	<path
class="81d367a6-aaee-4852-988d-68fb927278b6" d="M539.22,361.8a5.5,5.5,0,0,0,5.5,5.5" transform="translate(-471.05 -347.34)"/>
	<path
class="81d367a6-aaee-4852-988d-68fb927278b6" d="M539.23,361.8a5.49,5.49,0,0,1-5.48,5.5" transform="translate(-471.05 -347.34)"/>
	<path
class="ed45aefc-3c36-4dd8-89f2-80f5f0630a76" d="M477,390.29a5.49,5.49,0,0,0,5.48-5.5h0a5.5,5.5,0,0,0,5.5,5.5,5.5,5.5,0,0,0-5.5,5.5h0A5.49,5.49,0,0,0,477,390.29Z" transform="translate(-471.05 -347.34)"/>
	<path
class="81d367a6-aaee-4852-988d-68fb927278b6" d="M528,354.78a3.47,3.47,0,0,1,3.47-3.47" transform="translate(-471.05 -347.34)"/>
	<path
class="81d367a6-aaee-4852-988d-68fb927278b6" d="M528,354.78a3.46,3.46,0,0,0-3.46-3.47" transform="translate(-471.05 -347.34)"/>
	<path
class="81d367a6-aaee-4852-988d-68fb927278b6" d="M528,347.84a3.47,3.47,0,0,0,3.47,3.47" transform="translate(-471.05 -347.34)"/>
	<path
class="81d367a6-aaee-4852-988d-68fb927278b6" d="M528,347.84a3.46,3.46,0,0,1-3.46,3.47" transform="translate(-471.05 -347.34)"/>
	<path
class="81d367a6-aaee-4852-988d-68fb927278b6" d="M475,402.51a3.47,3.47,0,0,1,3.47-3.47" transform="translate(-471.05 -347.34)"/>
	<path
class="81d367a6-aaee-4852-988d-68fb927278b6" d="M475,402.51a3.46,3.46,0,0,0-3.46-3.47" transform="translate(-471.05 -347.34)"/>
	<path
class="81d367a6-aaee-4852-988d-68fb927278b6" d="M475,395.57a3.47,3.47,0,0,0,3.47,3.47" transform="translate(-471.05 -347.34)"/>
	<path
class="81d367a6-aaee-4852-988d-68fb927278b6" d="M475,395.57a3.46,3.46,0,0,1-3.46,3.47" transform="translate(-471.05 -347.34)"/>
</svg></div><figcaption>blockchain application development</figcaption></figure>
<figure
class="features-item slide" data-inview="bottom"><div
class="icon">
<svg
id="88686d92-443c-48ce-a314-347f1cf0a69c" data-name="Warstwa 1"
	xmlns="http://www.w3.org/2000/svg" width="108.24" height="59.38" viewBox="0 0 108.24 59.38">
	<defs>
		<style>.e45ee043-6ad4-4a67-994b-f82c256615d1{fill:#000000;}</style>
	</defs>
	<title>Buildin_home+about+join_MC_20160525</title>
	<path
class="e45ee043-6ad4-4a67-994b-f82c256615d1" d="M3581.24,2702.57h-24.89a0.5,0.5,0,0,1-.5-0.5v-3.24a0.5,0.5,0,0,1,.5-0.5h5.55a0.5,0.5,0,0,1,0,1h-5.05v2.24h23.89v-2.24h-5.05a0.5,0.5,0,1,1,0-1h5.55a0.5,0.5,0,0,1,.5.5v3.24A0.5,0.5,0,0,1,3581.24,2702.57Z" transform="translate(-3496.06 -2643.19)"/>
	<path
class="e45ee043-6ad4-4a67-994b-f82c256615d1" d="M3575.69,2699.34a0.5,0.5,0,0,1-.5-0.5v-7.67H3562.4v7.67a0.5,0.5,0,0,1-1,0v-8.17a0.5,0.5,0,0,1,.5-0.5h13.79a0.5,0.5,0,0,1,.5.5v8.17A0.5,0.5,0,0,1,3575.69,2699.34Z" transform="translate(-3496.06 -2643.19)"/>
	<path
class="e45ee043-6ad4-4a67-994b-f82c256615d1" d="M3543.36,2702.57h-26.64a3.16,3.16,0,0,1-3.15-3.15v-38.35a3.16,3.16,0,0,1,3.15-3.15h26.64a3.16,3.16,0,0,1,3.15,3.15v38.35A3.16,3.16,0,0,1,3543.36,2702.57Zm-26.64-43.65a2.15,2.15,0,0,0-2.15,2.15v38.35a2.15,2.15,0,0,0,2.15,2.15h26.64a2.15,2.15,0,0,0,2.15-2.15v-38.35a2.15,2.15,0,0,0-2.15-2.15h-26.64Z" transform="translate(-3496.06 -2643.19)"/>
	<path
class="e45ee043-6ad4-4a67-994b-f82c256615d1" d="M3599,2686.69h-53a0.5,0.5,0,0,1-.5-0.5v-25.11a2.15,2.15,0,0,0-2.15-2.15h-5.19a0.5,0.5,0,0,1-.5-0.5v-10.26a0.5,0.5,0,0,1,.5-0.5H3599a0.5,0.5,0,0,1,.5.5v38A0.5,0.5,0,0,1,3599,2686.69Zm-52.46-1h52v-37h-59.8v9.26h4.69a3.16,3.16,0,0,1,3.15,3.15v24.61Z" transform="translate(-3496.06 -2643.19)"/>
	<path
class="e45ee043-6ad4-4a67-994b-f82c256615d1" d="M3508.89,2680.52h-12.33a0.5,0.5,0,0,1-.5-0.5v-19a0.5,0.5,0,0,1,.5-0.5h12.33a0.5,0.5,0,0,1,.5.5v19A0.5,0.5,0,0,1,3508.89,2680.52Zm-11.83-1h11.33v-18h-11.33v18Z" transform="translate(-3496.06 -2643.19)"/>
	<path
class="e45ee043-6ad4-4a67-994b-f82c256615d1" d="M3503.87,2663.88h-2.28a0.5,0.5,0,1,1,0-1h2.28A0.5,0.5,0,0,1,3503.87,2663.88Z" transform="translate(-3496.06 -2643.19)"/>
	<path
class="e45ee043-6ad4-4a67-994b-f82c256615d1" d="M3531.18,2661.51h-2.28a0.5,0.5,0,0,1,0-1h2.28A0.5,0.5,0,0,1,3531.18,2661.51Z" transform="translate(-3496.06 -2643.19)"/>
	<circle
class="e45ee043-6ad4-4a67-994b-f82c256615d1" cx="6.67" cy="33.94" r="1.14"/>
	<circle
class="e45ee043-6ad4-4a67-994b-f82c256615d1" cx="33.98" cy="54.81" r="1.14"/>
	<path
class="e45ee043-6ad4-4a67-994b-f82c256615d1" d="M3603.8,2691.16H3546a0.5,0.5,0,0,1-.5-0.5v-29.59a2.15,2.15,0,0,0-2.15-2.15h-10a0.5,0.5,0,0,1-.5-0.5v-14.73a0.5,0.5,0,0,1,.5-0.5h70.46a0.5,0.5,0,0,1,.5.5v47A0.5,0.5,0,0,1,3603.8,2691.16Zm-57.29-1h56.79v-46h-69.46v13.73h9.52a3.16,3.16,0,0,1,3.15,3.15v29.09Z" transform="translate(-3496.06 -2643.19)"/>
	<path
class="e45ee043-6ad4-4a67-994b-f82c256615d1" d="M3541.41,2694.47h-23.18a0.5,0.5,0,0,1-.5-0.5v-29.83a0.5,0.5,0,0,1,.5-0.5h23.18a0.5,0.5,0,0,1,.5.5V2694A0.5,0.5,0,0,1,3541.41,2694.47Zm-22.68-1h22.18v-28.83h-22.18v28.83Z" transform="translate(-3496.06 -2643.19)"/>
</svg></div><figcaption>crypto exchanges development</figcaption></figure>
<figure
class="features-item slide" data-inview="bottom"><div
class="icon">
<svg
id="7fb54dee-ca0d-4341-8879-35f867a2490c" data-name="Warstwa 1"
	xmlns="http://www.w3.org/2000/svg" width="82.97" height="60.25" viewBox="0 0 82.97 60.25">
	<defs>
		<style>.\30 bda36ae-c5b3-4b71-ac75-e7f604077ab3{fill:none;stroke:#000000;stroke-linecap:round;stroke-linejoin:round;}</style>
	</defs>
	<title>Buildin_home+about+join_MC_20160525</title>
	<path
class="0bda36ae-c5b3-4b71-ac75-e7f604077ab3" d="M2894.7,2678.92a31,31,0,0,1-6.53.69c-13.94,0-25.24-9.12-25.24-20.37s11.3-20.37,25.24-20.37,25.24,9.12,25.24,20.37c0,6.2-3.44,11.76-8.86,15.49" transform="translate(-2830.95 -2638.38)"/>
	<polyline
class="0bda36ae-c5b3-4b71-ac75-e7f604077ab3" points="73.61 36.36 77.63 47.29 63.76 40.54"/>
	<path
class="0bda36ae-c5b3-4b71-ac75-e7f604077ab3" d="M2850.16,2691.39a31,31,0,0,0,6.53.69c13.94,0,25.24-9.12,25.24-20.37s-11.3-20.37-25.24-20.37-25.24,9.12-25.24,20.37c0,6.2,3.44,11.76,8.86,15.49" transform="translate(-2830.95 -2638.38)"/>
	<polyline
class="0bda36ae-c5b3-4b71-ac75-e7f604077ab3" points="9.36 48.82 5.34 59.75 19.21 53.01"/>
</svg></div><figcaption>smart contracts development</figcaption></figure><figure
class="features-item slide" data-inview="bottom"><div
class="icon">
<svg
id="71e8a625-38ef-41a7-8a0d-2f724ca0c67e" data-name="Warstwa 1"
	xmlns="http://www.w3.org/2000/svg" width="46.51" height="41.3" viewBox="0 0 46.51 41.3">
	<defs>
		<style>.\36 c7e7ad2-dbc5-4314-bc87-314b9b6b81d8{fill:none;stroke:#000000;stroke-linecap:round;stroke-linejoin:round;}</style>
	</defs>
	<title>Buildin_home+about+join_MC_20160525</title>
	<polyline
class="6c7e7ad2-dbc5-4314-bc87-314b9b6b81d8" points="40.8 18.5 40.8 40.8 0.5 40.8 0.5 0.5 36.39 0.5"/>
	<polyline
class="6c7e7ad2-dbc5-4314-bc87-314b9b6b81d8" points="46.01 0.5 21.64 30.83 10.16 17"/>
</svg></div><figcaption>crypto wallets development</figcaption></figure></article></div></section><section
class="section--spread theme--dimmed"><div
class="bg-helper wrapper layout--home"><div
class="block theme--dark"><div
class="field" data-field="#000000"></div></div></div><div
class="wrapper"><header
class="section-header"><h2 class="headline" data-inview="bottom">blog:</h2></header><div
class="projects-spread layout--home">
<?php
     $queryselpro="SELECT blo_codigo, blo_Nome, blo_imagem, blog_categorias.blc_Nome FROM blog INNER JOIN blog_categorias ON blog_categorias.blc_codigo = blog.blc_codigo ORDER BY blo_codigo DESC LIMIT 3";
     
       $selpro = $conexao->query($queryselpro);
         
             while ($row_selpro = $selpro->fetch_object()) { 
                 
      $link = numerals_slug($row_selpro->blo_Nome);
?>  
<article
class="projects-spread-item" style="background-image: url(<?php echo $upload_url;?><?php echo $row_selpro->blo_imagem ?>); background-position: right;"><a target="_parent" onclick="window.location='<?php echo $url?>blog/post/<?php echo $link; ?>';" style="cursor: pointer;" data-inview="bottom">
<h3 class="h2"><?php echo $row_selpro->blo_Nome ?></h3>
<p
class="scope"> <?php echo $row_selpro->blc_Nome ?></p></a></article>
<?php } ?>


</div></div></section><section
class="section--testimonials" style="background-image:url(<?php echo $upload_url;?>home02.jpg)">
<div
class="bg-helper wrapper">
	<div
class="block theme--dark">
		<div
class="field" data-field="#000000"></div>
	</div>
</div>
<div
class="wrapper">
	<header
class="section-header">
		<h2 class="headline">o que falam de nós:</h2>
	</header>
	<article
class="testimonials slider theme--brand" data-slider>
		<blockquote
class="testimonial slide" cite="">
			<div
class="testimonial-content">A Numeras, ajuda a aproveitar o poder da inteligência híbrida para criar oportunidades inimagináveis em um mundo em constante transformação.</div>
			<!--cite>
				<span
class="label">Marcio Rosa</span>
				<span
class="author">Clube de Valores.</span>
			</cite-->
		</blockquote>
		<blockquote
class="testimonial slide" cite="">
			<div
class="testimonial-content">Quando a tecnologia e as pessoas trabalham juntas, podemos enxergar mais longe e gerar um impacto duradouro que molda o nosso futuro.</div>
			<!--cite>
				<span
class="label">Flávia Rosa</span>
				<span
class="author">Numerals.</span>
			</cite-->
		</blockquote>
	</article>
</div></section><section
class="section--cta theme--brand">
<div
class="wrapper">
	<article
class="cta" data-inview="bottom">
		<h2>Nossos desafios são os desafios de nossos clientes e nossas glórias são suas conquistas.</h2>
		<p target="_parent" onclick="window.location='<?php echo $url;?>solutions';" style="cursor: pointer;" class="button--more">
			<span
class="label">saiba mais</span>
		</a>
	</article>
</div></section></main>
<?php
include ("inc/footer.php")
?>