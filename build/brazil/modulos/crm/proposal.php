<?php
declare(strict_types=1);

/*
 * Gera a proposta em formato Word (HTML) — antigo modulos/crm/proposal.php.
 * Textos do modelo mantidos; dados agora escapados e consulta com prepared statement.
 * Arquivo .doc (HTML do Word): o antigo usava extensão .docx, que o Word recusa para este formato.
 */

require dirname(__DIR__, 3) . '/app/bootstrap.php';

use Build\Auth;
use Build\Db;

Auth::requireModule('modulos/crm/dashboard.php');

$id = req_int('pro', 0);
$pro = $id > 0 ? Db::one('SELECT * FROM crm_propostas WHERE cco_codigo = ?', [$id]) : null;
if ($pro === null) {
    Build\Session::flash('error', 'Proposta não encontrada.');
    redirect(url('brazil/modulos/crm/dashboard.php'));
}
$cli = Db::one('SELECT * FROM crm_cliente WHERE cli_codigo = ?', [(int) $pro['cli_codigo']]) ?? [];
$dataExtenso = date('d') . ' de ' . month_name_pt((int) date('n')) . ' de ' . date('Y');

header('Content-Type: application/msword; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $id . '-' . date('dmY') . '-Proposta.doc"');
header('Cache-Control: private, no-store');
?>
<html xmlns:v="urn:schemas-microsoft-com:vml"
xmlns:o="urn:schemas-microsoft-com:office:office"
xmlns:w="urn:schemas-microsoft-com:office:word"
xmlns:dt="uuid:C2F41010-65B3-11d1-A29F-00AA00C14882"
xmlns:m="http://schemas.microsoft.com/office/2004/12/omml"
xmlns:css="http://macVmlSchemaUri" xmlns="http://www.w3.org/TR/REC-html40">

<head>
<meta name=Title content="São Paulo, 11 de junho de 2003">
<meta name=Keywords content="">
<meta http-equiv=Content-Type content="text/html; charset=UTF-8">
<meta name=ProgId content=Word.Document>
<meta name=Generator content="Microsoft Word 14">
<meta name=Originator content="Microsoft Word 14">
<!--[if !mso]>
<style>
v\:* {behavior:url(#default#VML);}
o\:* {behavior:url(#default#VML);}
w\:* {behavior:url(#default#VML);}
.shape {behavior:url(#default#VML);}
</style>
<![endif]-->
<title>Proposta Website</title>
<!--[if gte mso 9]><xml>
 <o:DocumentProperties>
  <o:Author>UNKNOW</o:Author>
  <o:LastAuthor>Marcio Rosa</o:LastAuthor>
  <o:Revision>2</o:Revision>
  <o:TotalTime>21</o:TotalTime>
  <o:LastPrinted>2004-04-26T20:34:00Z</o:LastPrinted>
  <o:Created>2014-11-17T20:40:00Z</o:Created>
  <o:LastSaved>2014-11-17T20:40:00Z</o:LastSaved>
  <o:Pages>2</o:Pages>
  <o:Words>912</o:Words>
  <o:Characters>5205</o:Characters>
  <o:Company>UNKNOW</o:Company>
  <o:Lines>43</o:Lines>
  <o:Paragraphs>12</o:Paragraphs>
  <o:CharactersWithSpaces>6105</o:CharactersWithSpaces>
  <o:Version>14.0</o:Version>
 </o:DocumentProperties>
 <o:CustomDocumentProperties>
  <o:_AdHocReviewCycleID dt:dt="float">1710414352</o:_AdHocReviewCycleID>
  <o:_EmailSubject dt:dt="string">Proposta Comercial Site C&amp;A: Área &quot;Oportunidades&quot;</o:_EmailSubject>
  <o:_AuthorEmail dt:dt="string">daniela@tendadigital.com.br</o:_AuthorEmail>
  <o:_AuthorEmailDisplayName dt:dt="string">Daniela</o:_AuthorEmailDisplayName>
  <o:_PreviousAdHocReviewCycleID dt:dt="float">1322223477</o:_PreviousAdHocReviewCycleID>
  <o:_ReviewingToolsShownOnce dt:dt="string"></o:_ReviewingToolsShownOnce>
 </o:CustomDocumentProperties>
 <o:OfficeDocumentSettings>
  <o:PixelsPerInch>96</o:PixelsPerInch>
  <o:TargetScreenSize>800x600</o:TargetScreenSize>
 </o:OfficeDocumentSettings>
</xml><![endif]-->
<!--[if gte mso 9]><xml>
 <w:WordDocument>
  <w:ActiveWritingStyle Lang="EN-US" VendorID="5" DLLVersion="2" NLCheck="0">1</w:ActiveWritingStyle>
  <w:ActiveWritingStyle Lang="PT-BR" VendorID="1" DLLVersion="513" NLCheck="0">1</w:ActiveWritingStyle>
  <w:GrammarState>Clean</w:GrammarState>
  <w:TrackMoves>false</w:TrackMoves>
  <w:TrackFormatting/>
  <w:ValidateAgainstSchemas/>
  <w:SaveIfXMLInvalid>false</w:SaveIfXMLInvalid>
  <w:IgnoreMixedContent>false</w:IgnoreMixedContent>
  <w:AlwaysShowPlaceholderText>false</w:AlwaysShowPlaceholderText>
  <w:DoNotPromoteQF/>
  <w:LidThemeOther>EN-US</w:LidThemeOther>
  <w:LidThemeAsian>JA</w:LidThemeAsian>
  <w:LidThemeComplexScript>X-NONE</w:LidThemeComplexScript>
  <w:StyleSortMethod>0</w:StyleSortMethod>
  <w:Compatibility>
   <w:SelectEntireFieldWithStartOrEnd/>
   <w:UseWord2002TableStyleRules/>
   <w:DontUseIndentAsNumberingTabStop/>
   <w:FELineBreak11/>
   <w:WW11IndentRules/>
   <w:DontAutofitConstrainedTables/>
   <w:AutofitLikeWW11/>
   <w:HangulWidthLikeWW11/>
   <w:UseNormalStyleForList/>
   <w:DontVertAlignCellWithSp/>
   <w:DontBreakConstrainedForcedTables/>
   <w:DontVertAlignInTxbx/>
   <w:Word11KerningPairs/>
   <w:CachedColBalance/>
  </w:Compatibility>
  <m:mathPr>
   <m:mathFont m:val="Cambria Math"/>
   <m:brkBin m:val="before"/>
   <m:brkBinSub m:val="&#45;-"/>
   <m:smallFrac m:val="off"/>
   <m:dispDef m:val="off"/>
   <m:lMargin m:val="0"/>
   <m:rMargin m:val="0"/>
   <m:wrapRight/>
   <m:intLim m:val="subSup"/>
   <m:naryLim m:val="subSup"/>
  </m:mathPr></w:WordDocument>
</xml><![endif]--><!--[if gte mso 9]><xml>
 <w:LatentStyles DefLockedState="false" DefUnhideWhenUsed="false"
  DefSemiHidden="false" DefQFormat="false" LatentStyleCount="276">
  <w:LsdException Locked="false" QFormat="true" Name="Normal"/>
  <w:LsdException Locked="false" QFormat="true" Name="heading 1"/>
  <w:LsdException Locked="false" QFormat="true" Name="heading 2"/>
  <w:LsdException Locked="false" SemiHidden="true" UnhideWhenUsed="true"
   QFormat="true" Name="heading 3"/>
  <w:LsdException Locked="false" SemiHidden="true" UnhideWhenUsed="true"
   QFormat="true" Name="heading 4"/>
  <w:LsdException Locked="false" QFormat="true" Name="heading 5"/>
  <w:LsdException Locked="false" QFormat="true" Name="heading 6"/>
  <w:LsdException Locked="false" QFormat="true" Name="heading 7"/>
  <w:LsdException Locked="false" QFormat="true" Name="heading 8"/>
  <w:LsdException Locked="false" SemiHidden="true" UnhideWhenUsed="true"
   QFormat="true" Name="heading 9"/>
  <w:LsdException Locked="false" SemiHidden="true" UnhideWhenUsed="true"
   QFormat="true" Name="caption"/>
  <w:LsdException Locked="false" QFormat="true" Name="Title"/>
  <w:LsdException Locked="false" QFormat="true" Name="Subtitle"/>
  <w:LsdException Locked="false" QFormat="true" Name="Strong"/>
  <w:LsdException Locked="false" QFormat="true" Name="Emphasis"/>
  <w:LsdException Locked="false" Priority="99" SemiHidden="true"
   UnhideWhenUsed="true" Name="Note Level 1"/>
  <w:LsdException Locked="false" Priority="99" SemiHidden="true"
   UnhideWhenUsed="true" Name="Note Level 2"/>
  <w:LsdException Locked="false" Priority="99" SemiHidden="true"
   UnhideWhenUsed="true" Name="Note Level 3"/>
  <w:LsdException Locked="false" Priority="99" SemiHidden="true"
   UnhideWhenUsed="true" Name="Note Level 4"/>
  <w:LsdException Locked="false" Priority="99" SemiHidden="true"
   UnhideWhenUsed="true" Name="Note Level 5"/>
  <w:LsdException Locked="false" Priority="99" SemiHidden="true"
   UnhideWhenUsed="true" Name="Note Level 6"/>
  <w:LsdException Locked="false" Priority="99" SemiHidden="true"
   UnhideWhenUsed="true" Name="Note Level 7"/>
  <w:LsdException Locked="false" Priority="99" SemiHidden="true"
   UnhideWhenUsed="true" Name="Note Level 8"/>
  <w:LsdException Locked="false" Priority="99" SemiHidden="true"
   UnhideWhenUsed="true" Name="Note Level 9"/>
  <w:LsdException Locked="false" Priority="99" SemiHidden="true"
   Name="Placeholder Text"/>
  <w:LsdException Locked="false" Priority="1" QFormat="true" Name="No Spacing"/>
  <w:LsdException Locked="false" Priority="60" Name="Light Shading"/>
  <w:LsdException Locked="false" Priority="61" Name="Light List"/>
  <w:LsdException Locked="false" Priority="62" Name="Light Grid"/>
  <w:LsdException Locked="false" Priority="63" Name="Medium Shading 1"/>
  <w:LsdException Locked="false" Priority="64" Name="Medium Shading 2"/>
  <w:LsdException Locked="false" Priority="65" Name="Medium List 1"/>
  <w:LsdException Locked="false" Priority="66" Name="Medium List 2"/>
  <w:LsdException Locked="false" Priority="67" Name="Medium Grid 1"/>
  <w:LsdException Locked="false" Priority="68" Name="Medium Grid 2"/>
  <w:LsdException Locked="false" Priority="69" Name="Medium Grid 3"/>
  <w:LsdException Locked="false" Priority="70" Name="Dark List"/>
  <w:LsdException Locked="false" Priority="71" Name="Colorful Shading"/>
  <w:LsdException Locked="false" Priority="72" Name="Colorful List"/>
  <w:LsdException Locked="false" Priority="73" Name="Colorful Grid"/>
  <w:LsdException Locked="false" Priority="60" Name="Light Shading Accent 1"/>
  <w:LsdException Locked="false" Priority="61" Name="Light List Accent 1"/>
  <w:LsdException Locked="false" Priority="62" Name="Light Grid Accent 1"/>
  <w:LsdException Locked="false" Priority="63" Name="Medium Shading 1 Accent 1"/>
  <w:LsdException Locked="false" Priority="64" Name="Medium Shading 2 Accent 1"/>
  <w:LsdException Locked="false" Priority="65" Name="Medium List 1 Accent 1"/>
  <w:LsdException Locked="false" Priority="99" SemiHidden="true" Name="Revision"/>
  <w:LsdException Locked="false" Priority="34" QFormat="true"
   Name="List Paragraph"/>
  <w:LsdException Locked="false" Priority="29" QFormat="true" Name="Quote"/>
  <w:LsdException Locked="false" Priority="30" QFormat="true"
   Name="Intense Quote"/>
  <w:LsdException Locked="false" Priority="66" Name="Medium List 2 Accent 1"/>
  <w:LsdException Locked="false" Priority="67" Name="Medium Grid 1 Accent 1"/>
  <w:LsdException Locked="false" Priority="68" Name="Medium Grid 2 Accent 1"/>
  <w:LsdException Locked="false" Priority="69" Name="Medium Grid 3 Accent 1"/>
  <w:LsdException Locked="false" Priority="70" Name="Dark List Accent 1"/>
  <w:LsdException Locked="false" Priority="71" Name="Colorful Shading Accent 1"/>
  <w:LsdException Locked="false" Priority="72" Name="Colorful List Accent 1"/>
  <w:LsdException Locked="false" Priority="73" Name="Colorful Grid Accent 1"/>
  <w:LsdException Locked="false" Priority="60" Name="Light Shading Accent 2"/>
  <w:LsdException Locked="false" Priority="61" Name="Light List Accent 2"/>
  <w:LsdException Locked="false" Priority="62" Name="Light Grid Accent 2"/>
  <w:LsdException Locked="false" Priority="63" Name="Medium Shading 1 Accent 2"/>
  <w:LsdException Locked="false" Priority="64" Name="Medium Shading 2 Accent 2"/>
  <w:LsdException Locked="false" Priority="65" Name="Medium List 1 Accent 2"/>
  <w:LsdException Locked="false" Priority="66" Name="Medium List 2 Accent 2"/>
  <w:LsdException Locked="false" Priority="67" Name="Medium Grid 1 Accent 2"/>
  <w:LsdException Locked="false" Priority="68" Name="Medium Grid 2 Accent 2"/>
  <w:LsdException Locked="false" Priority="69" Name="Medium Grid 3 Accent 2"/>
  <w:LsdException Locked="false" Priority="70" Name="Dark List Accent 2"/>
  <w:LsdException Locked="false" Priority="71" Name="Colorful Shading Accent 2"/>
  <w:LsdException Locked="false" Priority="72" Name="Colorful List Accent 2"/>
  <w:LsdException Locked="false" Priority="73" Name="Colorful Grid Accent 2"/>
  <w:LsdException Locked="false" Priority="60" Name="Light Shading Accent 3"/>
  <w:LsdException Locked="false" Priority="61" Name="Light List Accent 3"/>
  <w:LsdException Locked="false" Priority="62" Name="Light Grid Accent 3"/>
  <w:LsdException Locked="false" Priority="63" Name="Medium Shading 1 Accent 3"/>
  <w:LsdException Locked="false" Priority="64" Name="Medium Shading 2 Accent 3"/>
  <w:LsdException Locked="false" Priority="65" Name="Medium List 1 Accent 3"/>
  <w:LsdException Locked="false" Priority="66" Name="Medium List 2 Accent 3"/>
  <w:LsdException Locked="false" Priority="67" Name="Medium Grid 1 Accent 3"/>
  <w:LsdException Locked="false" Priority="68" Name="Medium Grid 2 Accent 3"/>
  <w:LsdException Locked="false" Priority="69" Name="Medium Grid 3 Accent 3"/>
  <w:LsdException Locked="false" Priority="70" Name="Dark List Accent 3"/>
  <w:LsdException Locked="false" Priority="71" Name="Colorful Shading Accent 3"/>
  <w:LsdException Locked="false" Priority="72" Name="Colorful List Accent 3"/>
  <w:LsdException Locked="false" Priority="73" Name="Colorful Grid Accent 3"/>
  <w:LsdException Locked="false" Priority="60" Name="Light Shading Accent 4"/>
  <w:LsdException Locked="false" Priority="61" Name="Light List Accent 4"/>
  <w:LsdException Locked="false" Priority="62" Name="Light Grid Accent 4"/>
  <w:LsdException Locked="false" Priority="63" Name="Medium Shading 1 Accent 4"/>
  <w:LsdException Locked="false" Priority="64" Name="Medium Shading 2 Accent 4"/>
  <w:LsdException Locked="false" Priority="65" Name="Medium List 1 Accent 4"/>
  <w:LsdException Locked="false" Priority="66" Name="Medium List 2 Accent 4"/>
  <w:LsdException Locked="false" Priority="67" Name="Medium Grid 1 Accent 4"/>
  <w:LsdException Locked="false" Priority="68" Name="Medium Grid 2 Accent 4"/>
  <w:LsdException Locked="false" Priority="69" Name="Medium Grid 3 Accent 4"/>
  <w:LsdException Locked="false" Priority="70" Name="Dark List Accent 4"/>
  <w:LsdException Locked="false" Priority="71" Name="Colorful Shading Accent 4"/>
  <w:LsdException Locked="false" Priority="72" Name="Colorful List Accent 4"/>
  <w:LsdException Locked="false" Priority="73" Name="Colorful Grid Accent 4"/>
  <w:LsdException Locked="false" Priority="60" Name="Light Shading Accent 5"/>
  <w:LsdException Locked="false" Priority="61" Name="Light List Accent 5"/>
  <w:LsdException Locked="false" Priority="62" Name="Light Grid Accent 5"/>
  <w:LsdException Locked="false" Priority="63" Name="Medium Shading 1 Accent 5"/>
  <w:LsdException Locked="false" Priority="64" Name="Medium Shading 2 Accent 5"/>
  <w:LsdException Locked="false" Priority="65" Name="Medium List 1 Accent 5"/>
  <w:LsdException Locked="false" Priority="66" Name="Medium List 2 Accent 5"/>
  <w:LsdException Locked="false" Priority="67" Name="Medium Grid 1 Accent 5"/>
  <w:LsdException Locked="false" Priority="68" Name="Medium Grid 2 Accent 5"/>
  <w:LsdException Locked="false" Priority="69" Name="Medium Grid 3 Accent 5"/>
  <w:LsdException Locked="false" Priority="70" Name="Dark List Accent 5"/>
  <w:LsdException Locked="false" Priority="71" Name="Colorful Shading Accent 5"/>
  <w:LsdException Locked="false" Priority="72" Name="Colorful List Accent 5"/>
  <w:LsdException Locked="false" Priority="73" Name="Colorful Grid Accent 5"/>
  <w:LsdException Locked="false" Priority="60" Name="Light Shading Accent 6"/>
  <w:LsdException Locked="false" Priority="61" Name="Light List Accent 6"/>
  <w:LsdException Locked="false" Priority="62" Name="Light Grid Accent 6"/>
  <w:LsdException Locked="false" Priority="63" Name="Medium Shading 1 Accent 6"/>
  <w:LsdException Locked="false" Priority="64" Name="Medium Shading 2 Accent 6"/>
  <w:LsdException Locked="false" Priority="65" Name="Medium List 1 Accent 6"/>
  <w:LsdException Locked="false" Priority="66" Name="Medium List 2 Accent 6"/>
  <w:LsdException Locked="false" Priority="67" Name="Medium Grid 1 Accent 6"/>
  <w:LsdException Locked="false" Priority="68" Name="Medium Grid 2 Accent 6"/>
  <w:LsdException Locked="false" Priority="69" Name="Medium Grid 3 Accent 6"/>
  <w:LsdException Locked="false" Priority="70" Name="Dark List Accent 6"/>
  <w:LsdException Locked="false" Priority="71" Name="Colorful Shading Accent 6"/>
  <w:LsdException Locked="false" Priority="72" Name="Colorful List Accent 6"/>
  <w:LsdException Locked="false" Priority="73" Name="Colorful Grid Accent 6"/>
  <w:LsdException Locked="false" Priority="19" QFormat="true"
   Name="Subtle Emphasis"/>
  <w:LsdException Locked="false" Priority="21" QFormat="true"
   Name="Intense Emphasis"/>
  <w:LsdException Locked="false" Priority="31" QFormat="true"
   Name="Subtle Reference"/>
  <w:LsdException Locked="false" Priority="32" QFormat="true"
   Name="Intense Reference"/>
  <w:LsdException Locked="false" Priority="33" QFormat="true" Name="Book Title"/>
  <w:LsdException Locked="false" Priority="37" SemiHidden="true"
   UnhideWhenUsed="true" Name="Bibliography"/>
  <w:LsdException Locked="false" Priority="39" SemiHidden="true"
   UnhideWhenUsed="true" QFormat="true" Name="TOC Heading"/>
 </w:LatentStyles>
</xml><![endif]-->
<style>
<!--
 /* Font Definitions */
@font-face
	{font-family:Arial;
	panose-1:2 11 6 4 2 2 2 2 2 4;
	mso-font-charset:0;
	mso-generic-font-family:auto;
	mso-font-pitch:variable;
	mso-font-signature:3 0 0 0 1 0;}
@font-face
	{font-family:"Courier New";
	panose-1:2 7 3 9 2 2 5 2 4 4;
	mso-font-charset:0;
	mso-generic-font-family:auto;
	mso-font-pitch:variable;
	mso-font-signature:3 0 0 0 1 0;}
@font-face
	{font-family:Times;
	panose-1:2 0 5 0 0 0 0 0 0 0;
	mso-font-charset:0;
	mso-generic-font-family:auto;
	mso-font-pitch:variable;
	mso-font-signature:3 0 0 0 1 0;}
@font-face
	{font-family:Geneva;
	panose-1:2 11 5 3 3 4 4 4 2 4;
	mso-font-charset:0;
	mso-generic-font-family:auto;
	mso-font-pitch:variable;
	mso-font-signature:3 0 0 0 1 0;}
@font-face
	{font-family:Wingdings;
	panose-1:5 0 0 0 0 0 0 0 0 0;
	mso-font-charset:2;
	mso-generic-font-family:auto;
	mso-font-pitch:variable;
	mso-font-signature:0 268435456 0 0 -2147483648 0;}
@font-face
	{font-family:Verdana;
	panose-1:2 11 6 4 3 5 4 4 2 4;
	mso-font-charset:0;
	mso-generic-font-family:auto;
	mso-font-pitch:variable;
	mso-font-signature:3 0 0 0 1 0;}
@font-face
	{font-family:Verdana;
	panose-1:2 11 6 4 3 5 4 4 2 4;
	mso-font-charset:0;
	mso-generic-font-family:auto;
	mso-font-pitch:variable;
	mso-font-signature:3 0 0 0 1 0;}
@font-face
	{font-family:"Arial Narrow";
	panose-1:2 11 5 6 2 2 2 3 2 4;
	mso-font-charset:0;
	mso-generic-font-family:auto;
	mso-font-pitch:variable;
	mso-font-signature:3 0 0 0 1 0;}
@font-face
	{font-family:Tahoma;
	panose-1:2 11 6 4 3 5 4 4 2 4;
	mso-font-charset:0;
	mso-generic-font-family:auto;
	mso-font-pitch:variable;
	mso-font-signature:3 0 0 0 1 0;}
 /* Style Definitions */
p.MsoNormal, li.MsoNormal, div.MsoNormal
	{mso-style-unhide:no;
	mso-style-qformat:yes;
	mso-style-parent:"";
	margin:0cm;
	margin-bottom:.0001pt;
	mso-pagination:widow-orphan;
	font-size:12.0pt;
	font-family:"Times New Roman";
	mso-fareast-font-family:"Times New Roman";
	mso-bidi-font-family:"Times New Roman";}
h1
	{
	mso-style-unhide: no;
	mso-style-qformat: yes;
	mso-style-next: Normal;
	margin: 0cm;
	margin-bottom: .0001pt;
	mso-pagination: widow-orphan;
	page-break-after: avoid;
	mso-outline-level: 1;
	font-size: 12pt;
	font-family: Verdana;
	mso-fareast-font-family: "Times New Roman";
	mso-font-kerning: 0pt;
	font-weight: bold;
	mso-bidi-font-weight: normal;
}
h2
	{
	mso-style-unhide: no;
	mso-style-qformat: yes;
	mso-style-next: Normal;
	margin-top: 12.0pt;
	margin-right: 0cm;
	margin-bottom: 3.0pt;
	margin-left: 0cm;
	mso-pagination: widow-orphan;
	page-break-after: avoid;
	mso-outline-level: 2;
	font-size: 14pt;
	font-family: Arial;
	mso-fareast-font-family: "Times New Roman";
	mso-bidi-font-family: Arial;
	font-weight: bold;
	font-style: italic;
}
h5
	{
	mso-style-unhide: no;
	mso-style-qformat: yes;
	mso-style-next: Normal;
	margin-top: 12.0pt;
	margin-right: 0cm;
	margin-bottom: 3.0pt;
	margin-left: 0cm;
	mso-pagination: widow-orphan;
	mso-outline-level: 5;
	font-size: 13pt;
	font-family: "Times New Roman";
	mso-fareast-font-family: "Times New Roman";
	font-weight: bold;
	font-style: italic;
}
h6
	{
	mso-style-unhide: no;
	mso-style-qformat: yes;
	mso-style-next: Normal;
	margin-top: 12.0pt;
	margin-right: 0cm;
	margin-bottom: 3.0pt;
	margin-left: 0cm;
	mso-pagination: widow-orphan;
	mso-outline-level: 6;
	font-size: 11pt;
	font-family: "Times New Roman";
	mso-fareast-font-family: "Times New Roman";
	mso-ansi-language: PT-BR;
	mso-fareast-language: PT-BR;
	font-weight: bold;
}
p.MsoHeading7, li.MsoHeading7, div.MsoHeading7
	{mso-style-unhide:no;
	mso-style-qformat:yes;
	mso-style-next:Normal;
	margin:0cm;
	margin-bottom:.0001pt;
	text-align:center;
	mso-pagination:widow-orphan;
	page-break-after:avoid;
	mso-outline-level:7;
	font-size:12.0pt;
	font-family:"Arial Narrow";
	mso-fareast-font-family:"Times New Roman";
	mso-bidi-font-family:"Times New Roman";
	mso-ansi-language:PT-BR;
	font-weight:bold;
	mso-bidi-font-weight:normal;}
p.MsoHeading8, li.MsoHeading8, div.MsoHeading8
	{mso-style-unhide:no;
	mso-style-qformat:yes;
	mso-style-next:Normal;
	margin-top:12.0pt;
	margin-right:0cm;
	margin-bottom:3.0pt;
	margin-left:0cm;
	mso-pagination:widow-orphan;
	mso-outline-level:8;
	font-size:12.0pt;
	font-family:"Times New Roman";
	mso-fareast-font-family:"Times New Roman";
	mso-bidi-font-family:"Times New Roman";
	font-style:italic;}
p.MsoHeader, li.MsoHeader, div.MsoHeader
	{mso-style-unhide:no;
	margin:0cm;
	margin-bottom:.0001pt;
	mso-pagination:widow-orphan;
	tab-stops:center 216.0pt right 432.0pt;
	font-size:12.0pt;
	font-family:"Times New Roman";
	mso-fareast-font-family:"Times New Roman";
	mso-bidi-font-family:"Times New Roman";}
p.MsoFooter, li.MsoFooter, div.MsoFooter
	{mso-style-unhide:no;
	margin:0cm;
	margin-bottom:.0001pt;
	mso-pagination:widow-orphan;
	tab-stops:center 216.0pt right 432.0pt;
	font-size:12.0pt;
	font-family:"Times New Roman";
	mso-fareast-font-family:"Times New Roman";
	mso-bidi-font-family:"Times New Roman";}
p.MsoTitle, li.MsoTitle, div.MsoTitle
	{mso-style-unhide:no;
	mso-style-qformat:yes;
	margin:0cm;
	margin-bottom:.0001pt;
	text-align:center;
	mso-pagination:widow-orphan;
	font-size:18.0pt;
	font-family:Arial;
	mso-fareast-font-family:"Times New Roman";
	mso-bidi-font-family:Arial;
	color:black;
	mso-ansi-language:PT-BR;
	font-weight:bold;}
p.MsoBodyText, li.MsoBodyText, div.MsoBodyText
	{mso-style-unhide:no;
	margin:0cm;
	margin-bottom:.0001pt;
	text-align:justify;
	mso-pagination:widow-orphan;
	font-size:12.0pt;
	mso-bidi-font-size:10.0pt;
	font-family:"Times New Roman";
	mso-fareast-font-family:"Times New Roman";
	mso-bidi-font-family:"Times New Roman";
	mso-fareast-language:PT-BR;}
p.MsoBodyTextIndent, li.MsoBodyTextIndent, div.MsoBodyTextIndent
	{mso-style-unhide:no;
	margin-top:0cm;
	margin-right:0cm;
	margin-bottom:6.0pt;
	margin-left:14.15pt;
	mso-pagination:widow-orphan;
	font-size:12.0pt;
	font-family:"Times New Roman";
	mso-fareast-font-family:"Times New Roman";
	mso-bidi-font-family:"Times New Roman";}
a:link, span.MsoHyperlink
	{mso-style-unhide:no;
	color:blue;
	text-decoration:underline;
	text-underline:single;}
a:visited, span.MsoHyperlinkFollowed
	{mso-style-unhide:no;
	color:purple;
	mso-themecolor:followedhyperlink;
	text-decoration:underline;
	text-underline:single;}
p
	{mso-style-unhide:no;
	mso-margin-top-alt:auto;
	margin-right:0cm;
	mso-margin-bottom-alt:auto;
	margin-left:0cm;
	mso-pagination:widow-orphan;
	font-size:10.0pt;
	mso-bidi-font-size:12.0pt;
	font-family:Times;
	mso-fareast-font-family:Times;
	mso-bidi-font-family:"Times New Roman";}
p.MsoAcetate, li.MsoAcetate, div.MsoAcetate
	{mso-style-noshow:yes;
	mso-style-unhide:no;
	margin:0cm;
	margin-bottom:.0001pt;
	mso-pagination:widow-orphan;
	font-size:8.0pt;
	font-family:Tahoma;
	mso-fareast-font-family:"Times New Roman";
	mso-bidi-font-family:Verdana;}
span.go
	{mso-style-name:go;
	mso-style-unhide:no;}
span.msoIns
	{mso-style-type:export-only;
	mso-style-name:"";
	text-decoration:underline;
	text-underline:single;
	color:teal;}
 /* Page Definitions */
@page
  {mso-footnote-separator:url(":comercial_files:header.htm") fs;
  mso-footnote-continuation-separator:url(":comercial_files:header.htm") fcs;
  mso-endnote-separator:url(":comercial_files:header.htm") es;
  mso-endnote-continuation-separator:url(":comercial_files:header.htm") ecs;}
@page WordSection1
  {size:21.0cm 842.0pt;
  margin:72.0pt 10.35pt 72.0pt 54.0pt;
  mso-header-margin:18.0pt;
  mso-footer-margin:22.25pt;
  mso-header:url(":comercial_files:header.htm") h1;
  mso-even-footer:url(":comercial_files:header.htm") ef1;
  mso-footer:url(":comercial_files:header.htm") f1;
  mso-paper-source:0;}
div.WordSection1
	{page:WordSection1;}
@page WordSection2
	{size:21.0cm 842.0pt;
	margin:72.0pt 10.35pt 72.0pt 54.0pt;
	mso-header-margin:18.0pt;
	mso-footer-margin:22.25pt;
	mso-paper-source:0;}
div.WordSection2
	{page:WordSection2;}
@page WordSection3
	{size:21.0cm 842.0pt;
	margin:72.0pt 10.35pt 72.0pt 54.0pt;
	mso-header-margin:18.0pt;
	mso-footer-margin:22.25pt;
	mso-paper-source:0;}
div.WordSection3
	{page:WordSection3;}
 /* List Definitions */
@list l0
	{mso-list-id:2;
	mso-list-type:simple;
	mso-list-template-ids:2;
	mso-list-name:WW8Num11;}
@list l0:level1
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:36.0pt;
	mso-level-number-position:left;
	text-indent:-18.15pt;
	mso-ascii-font-family:Symbol;
	mso-hansi-font-family:Symbol;}
@list l1
	{mso-list-id:30887446;
	mso-list-type:simple;
	mso-list-template-ids:-1350167496;}
@list l1:level1
	{mso-level-start-at:5;
	mso-level-number-format:bullet;
	mso-level-text:-;
	mso-level-tab-stop:90.0pt;
	mso-level-number-position:left;
	margin-left:90.0pt;
	text-indent:-18.0pt;
	font-family:"Times New Roman";}
@list l2
	{mso-list-id:72824029;
	mso-list-type:hybrid;
	mso-list-template-ids:-2004961902 -1 68550659 68550661 68550657 68550659 68550661 68550657 68550659 68550661;}
@list l2:level1
	{mso-level-start-at:0;
	mso-level-number-format:bullet;
	mso-level-text:-;
	mso-level-tab-stop:36.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Times New Roman";
	mso-fareast-font-family:"Times New Roman";}
@list l2:level2
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l2:level3
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:108.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l2:level4
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:144.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l2:level5
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:180.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l2:level6
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:216.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l2:level7
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:252.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l2:level8
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:288.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l2:level9
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:324.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l3
	{mso-list-id:149761125;
	mso-list-type:simple;
	mso-list-template-ids:-1375600576;}
@list l3:level1
	{mso-level-start-at:5;
	mso-level-number-format:bullet;
	mso-level-text:-;
	mso-level-tab-stop:90.0pt;
	mso-level-number-position:left;
	margin-left:90.0pt;
	text-indent:-18.0pt;
	font-family:"Times New Roman";}
@list l4
	{mso-list-id:373502527;
	mso-list-type:simple;
	mso-list-template-ids:-1785015870;}
@list l4:level1
	{mso-level-text:%1-;
	mso-level-tab-stop:54.0pt;
	mso-level-number-position:left;
	margin-left:54.0pt;
	text-indent:-18.0pt;}
@list l5
	{mso-list-id:390538995;
	mso-list-type:hybrid;
	mso-list-template-ids:-229215674 -1 68550659 68550661 68550657 68550659 68550661 68550657 68550659 68550661;}
@list l5:level1
	{mso-level-start-at:0;
	mso-level-number-format:bullet;
	mso-level-text:-;
	mso-level-tab-stop:36.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Times New Roman";
	mso-fareast-font-family:"Times New Roman";}
@list l5:level2
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l5:level3
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:108.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l5:level4
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:144.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l5:level5
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:180.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l5:level6
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:216.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l5:level7
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:252.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l5:level8
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:288.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l5:level9
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:324.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l6
	{mso-list-id:398139800;
	mso-list-type:hybrid;
	mso-list-template-ids:-374834184 -1 68550659 68550661 68550657 68550659 68550661 68550657 68550659 68550661;}
@list l6:level1
	{mso-level-start-at:0;
	mso-level-number-format:bullet;
	mso-level-text:-;
	mso-level-tab-stop:36.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Times New Roman";
	mso-fareast-font-family:"Times New Roman";}
@list l6:level2
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l6:level3
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:108.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l6:level4
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:144.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l6:level5
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:180.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l6:level6
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:216.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l6:level7
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:252.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l6:level8
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:288.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l6:level9
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:324.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l7
	{mso-list-id:412288572;
	mso-list-type:hybrid;
	mso-list-template-ids:-1853078714 1064217236 68550659 68550661 68550657 68550659 68550661 68550657 68550659 68550661;}
@list l7:level1
	{mso-level-start-at:162;
	mso-level-number-format:bullet;
	mso-level-text:\F0D8;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	margin-left:72.0pt;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l7:level2
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l7:level3
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:108.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l7:level4
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:144.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l7:level5
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:180.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l7:level6
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:216.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l7:level7
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:252.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l7:level8
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:288.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l7:level9
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:324.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l8
	{mso-list-id:522519848;
	mso-list-type:hybrid;
	mso-list-template-ids:-630687172 -1 68550659 68550661 68550657 68550659 68550661 68550657 68550659 68550661;}
@list l8:level1
	{mso-level-start-at:0;
	mso-level-number-format:bullet;
	mso-level-text:-;
	mso-level-tab-stop:108.0pt;
	mso-level-number-position:left;
	margin-left:108.0pt;
	text-indent:-18.0pt;
	font-family:"Times New Roman";
	mso-fareast-font-family:"Times New Roman";}
@list l8:level2
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:144.0pt;
	mso-level-number-position:left;
	margin-left:144.0pt;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l8:level3
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:180.0pt;
	mso-level-number-position:left;
	margin-left:180.0pt;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l8:level4
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:216.0pt;
	mso-level-number-position:left;
	margin-left:216.0pt;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l8:level5
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:252.0pt;
	mso-level-number-position:left;
	margin-left:252.0pt;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l8:level6
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:288.0pt;
	mso-level-number-position:left;
	margin-left:288.0pt;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l8:level7
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:324.0pt;
	mso-level-number-position:left;
	margin-left:324.0pt;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l8:level8
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:360.0pt;
	mso-level-number-position:left;
	margin-left:360.0pt;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l8:level9
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:396.0pt;
	mso-level-number-position:left;
	margin-left:396.0pt;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l9
	{mso-list-id:595329107;
	mso-list-type:hybrid;
	mso-list-template-ids:1900950794 -1 -1 -1 -1 -1 -1 -1 -1 -1;}
@list l9:level1
	{mso-level-start-at:0;
	mso-level-number-format:bullet;
	mso-level-text:-;
	mso-level-tab-stop:36.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Times New Roman";
	mso-fareast-font-family:"Times New Roman";}
@list l9:level2
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";}
@list l9:level3
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:108.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l9:level4
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:144.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l9:level5
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:180.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";}
@list l9:level6
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:216.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l9:level7
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:252.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l9:level8
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:288.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";}
@list l9:level9
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:324.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l10
	{mso-list-id:598684519;
	mso-list-type:hybrid;
	mso-list-template-ids:1387545732 1064217236 68550659 68550661 68550657 68550659 68550661 68550657 68550659 68550661;}
@list l10:level1
	{mso-level-start-at:162;
	mso-level-number-format:bullet;
	mso-level-text:\F0D8;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	margin-left:72.0pt;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l10:level2
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l10:level3
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:108.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l10:level4
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:144.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l10:level5
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:180.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l10:level6
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:216.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l10:level7
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:252.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l10:level8
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:288.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l10:level9
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:324.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l11
	{mso-list-id:844055124;
	mso-list-type:simple;
	mso-list-template-ids:67698695;}
@list l11:level1
	{mso-level-number-format:bullet;
	mso-level-text:\F071;
	mso-level-tab-stop:18.0pt;
	mso-level-number-position:left;
	margin-left:18.0pt;
	text-indent:-18.0pt;
	mso-ansi-font-size:8.0pt;
	font-family:Wingdings;}
@list l12
	{mso-list-id:908463523;
	mso-list-type:hybrid;
	mso-list-template-ids:-1903501238 328347222 612023110 552752790 731282828 36722762 -1525383020 829332196 -2028074910 -250866816;}
@list l12:level1
	{mso-level-number-format:bullet;
	mso-level-text:\F0D8;
	mso-level-tab-stop:36.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l12:level2
	{mso-level-number-format:bullet;
	mso-level-text:\F0D8;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l12:level3
	{mso-level-number-format:bullet;
	mso-level-text:\F0D8;
	mso-level-tab-stop:108.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l12:level4
	{mso-level-number-format:bullet;
	mso-level-text:\F0D8;
	mso-level-tab-stop:144.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l12:level5
	{mso-level-number-format:bullet;
	mso-level-text:\F0D8;
	mso-level-tab-stop:180.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l12:level6
	{mso-level-number-format:bullet;
	mso-level-text:\F0D8;
	mso-level-tab-stop:216.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l12:level7
	{mso-level-number-format:bullet;
	mso-level-text:\F0D8;
	mso-level-tab-stop:252.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l12:level8
	{mso-level-number-format:bullet;
	mso-level-text:\F0D8;
	mso-level-tab-stop:288.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l12:level9
	{mso-level-number-format:bullet;
	mso-level-text:\F0D8;
	mso-level-tab-stop:324.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l13
	{mso-list-id:1091122430;
	mso-list-type:hybrid;
	mso-list-template-ids:1925229216 1064217236 68550659 68550661 68550657 68550659 68550661 68550657 68550659 68550661;}
@list l13:level1
	{mso-level-start-at:162;
	mso-level-number-format:bullet;
	mso-level-text:\F0D8;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	margin-left:72.0pt;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l13:level2
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l13:level3
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:108.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l13:level4
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:144.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l13:level5
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:180.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l13:level6
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:216.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l13:level7
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:252.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l13:level8
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:288.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l13:level9
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:324.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l14
	{mso-list-id:1162698786;
	mso-list-type:simple;
	mso-list-template-ids:67698699;}
@list l14:level1
	{mso-level-number-format:bullet;
	mso-level-text:\F0D8;
	mso-level-tab-stop:18.0pt;
	mso-level-number-position:left;
	margin-left:18.0pt;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l15
	{mso-list-id:1305745029;
	mso-list-type:hybrid;
	mso-list-template-ids:1558989878 -1 68550659 68550661 68550657 68550659 68550661 68550657 68550659 68550661;}
@list l15:level1
	{mso-level-start-at:0;
	mso-level-number-format:bullet;
	mso-level-text:-;
	mso-level-tab-stop:36.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Times New Roman";
	mso-fareast-font-family:"Times New Roman";}
@list l15:level2
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l15:level3
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:108.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l15:level4
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:144.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l15:level5
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:180.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l15:level6
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:216.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l15:level7
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:252.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l15:level8
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:288.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l15:level9
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:324.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l16
	{mso-list-id:1447307842;
	mso-list-type:hybrid;
	mso-list-template-ids:1344201474 -721419194 68550681 68550683 68550671 68550681 68550683 68550671 68550681 68550683;}
@list l16:level1
	{mso-level-start-at:3;
	mso-level-text:%1-;
	mso-level-tab-stop:54.0pt;
	mso-level-number-position:left;
	margin-left:54.0pt;
	text-indent:-18.0pt;}
@list l16:level2
	{mso-level-number-format:alpha-lower;
	mso-level-tab-stop:90.0pt;
	mso-level-number-position:left;
	margin-left:90.0pt;
	text-indent:-18.0pt;}
@list l16:level3
	{mso-level-number-format:roman-lower;
	mso-level-tab-stop:126.0pt;
	mso-level-number-position:right;
	margin-left:126.0pt;
	text-indent:-9.0pt;}
@list l16:level4
	{mso-level-tab-stop:162.0pt;
	mso-level-number-position:left;
	margin-left:162.0pt;
	text-indent:-18.0pt;}
@list l16:level5
	{mso-level-number-format:alpha-lower;
	mso-level-tab-stop:198.0pt;
	mso-level-number-position:left;
	margin-left:198.0pt;
	text-indent:-18.0pt;}
@list l16:level6
	{mso-level-number-format:roman-lower;
	mso-level-tab-stop:234.0pt;
	mso-level-number-position:right;
	margin-left:234.0pt;
	text-indent:-9.0pt;}
@list l16:level7
	{mso-level-tab-stop:270.0pt;
	mso-level-number-position:left;
	margin-left:270.0pt;
	text-indent:-18.0pt;}
@list l16:level8
	{mso-level-number-format:alpha-lower;
	mso-level-tab-stop:306.0pt;
	mso-level-number-position:left;
	margin-left:306.0pt;
	text-indent:-18.0pt;}
@list l16:level9
	{mso-level-number-format:roman-lower;
	mso-level-tab-stop:342.0pt;
	mso-level-number-position:right;
	margin-left:342.0pt;
	text-indent:-9.0pt;}
@list l17
	{mso-list-id:1455978217;
	mso-list-type:simple;
	mso-list-template-ids:67698695;}
@list l17:level1
	{mso-level-number-format:bullet;
	mso-level-text:\F071;
	mso-level-tab-stop:18.0pt;
	mso-level-number-position:left;
	margin-left:18.0pt;
	text-indent:-18.0pt;
	mso-ansi-font-size:8.0pt;
	font-family:Wingdings;}
@list l18
	{mso-list-id:1561818696;
	mso-list-type:simple;
	mso-list-template-ids:68550671;}
@list l18:level1
	{mso-level-tab-stop:18.0pt;
	mso-level-number-position:left;
	margin-left:18.0pt;
	text-indent:-18.0pt;}
@list l19
	{mso-list-id:1582791948;
	mso-list-template-ids:848314552;}
@list l19:level1
	{mso-level-start-at:2;
	mso-level-text:%1;
	mso-level-tab-stop:18.0pt;
	mso-level-number-position:left;
	margin-left:18.0pt;
	text-indent:-18.0pt;
	mso-ansi-font-style:normal;}
@list l19:level2
	{mso-level-text:"%1\.%2";
	mso-level-tab-stop:18.0pt;
	mso-level-number-position:left;
	margin-left:18.0pt;
	text-indent:-18.0pt;
	mso-ansi-font-style:normal;}
@list l19:level3
	{mso-level-text:"%1\.%2\.%3";
	mso-level-tab-stop:36.0pt;
	mso-level-number-position:left;
	margin-left:36.0pt;
	text-indent:-36.0pt;
	mso-ansi-font-style:normal;}
@list l19:level4
	{mso-level-text:"%1\.%2\.%3\.%4";
	mso-level-tab-stop:36.0pt;
	mso-level-number-position:left;
	margin-left:36.0pt;
	text-indent:-36.0pt;
	mso-ansi-font-style:normal;}
@list l19:level5
	{mso-level-text:"%1\.%2\.%3\.%4\.%5";
	mso-level-tab-stop:54.0pt;
	mso-level-number-position:left;
	margin-left:54.0pt;
	text-indent:-54.0pt;
	mso-ansi-font-style:normal;}
@list l19:level6
	{mso-level-text:"%1\.%2\.%3\.%4\.%5\.%6";
	mso-level-tab-stop:54.0pt;
	mso-level-number-position:left;
	margin-left:54.0pt;
	text-indent:-54.0pt;
	mso-ansi-font-style:normal;}
@list l19:level7
	{mso-level-text:"%1\.%2\.%3\.%4\.%5\.%6\.%7";
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	margin-left:72.0pt;
	text-indent:-72.0pt;
	mso-ansi-font-style:normal;}
@list l19:level8
	{mso-level-text:"%1\.%2\.%3\.%4\.%5\.%6\.%7\.%8";
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	margin-left:72.0pt;
	text-indent:-72.0pt;
	mso-ansi-font-style:normal;}
@list l19:level9
	{mso-level-text:"%1\.%2\.%3\.%4\.%5\.%6\.%7\.%8\.%9";
	mso-level-tab-stop:90.0pt;
	mso-level-number-position:left;
	margin-left:90.0pt;
	text-indent:-90.0pt;
	mso-ansi-font-style:normal;}
@list l20
	{mso-list-id:1675306246;
	mso-list-type:hybrid;
	mso-list-template-ids:706381338 -1 68550659 68550661 68550657 68550659 68550661 68550657 68550659 68550661;}
@list l20:level1
	{mso-level-start-at:0;
	mso-level-number-format:bullet;
	mso-level-text:-;
	mso-level-tab-stop:36.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Times New Roman";
	mso-fareast-font-family:"Times New Roman";}
@list l20:level2
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l20:level3
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:108.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l20:level4
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:144.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l20:level5
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:180.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l20:level6
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:216.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l20:level7
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:252.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l20:level8
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:288.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l20:level9
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:324.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l21
	{mso-list-id:1769420158;
	mso-list-type:hybrid;
	mso-list-template-ids:1744225414 68550671 68550681 68550683 68550671 68550681 68550683 68550671 68550681 68550683;}
@list l21:level1
	{mso-level-tab-stop:36.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;}
@list l21:level2
	{mso-level-number-format:alpha-lower;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;}
@list l21:level3
	{mso-level-number-format:roman-lower;
	mso-level-tab-stop:108.0pt;
	mso-level-number-position:right;
	text-indent:-9.0pt;}
@list l21:level4
	{mso-level-tab-stop:144.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;}
@list l21:level5
	{mso-level-number-format:alpha-lower;
	mso-level-tab-stop:180.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;}
@list l21:level6
	{mso-level-number-format:roman-lower;
	mso-level-tab-stop:216.0pt;
	mso-level-number-position:right;
	text-indent:-9.0pt;}
@list l21:level7
	{mso-level-tab-stop:252.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;}
@list l21:level8
	{mso-level-number-format:alpha-lower;
	mso-level-tab-stop:288.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;}
@list l21:level9
	{mso-level-number-format:roman-lower;
	mso-level-tab-stop:324.0pt;
	mso-level-number-position:right;
	text-indent:-9.0pt;}
@list l22
	{mso-list-id:1897079662;
	mso-list-type:hybrid;
	mso-list-template-ids:112348312;}
@list l22:level1
	{mso-level-start-at:0;
	mso-level-number-format:bullet;
	mso-level-text:-;
	mso-level-tab-stop:36.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Times New Roman";
	mso-fareast-font-family:"Times New Roman";}
@list l22:level2
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";}
@list l22:level3
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:108.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l22:level4
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:144.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l22:level5
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:180.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";}
@list l22:level6
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:216.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l22:level7
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:252.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l22:level8
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:288.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";}
@list l22:level9
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:324.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l23
	{mso-list-id:1937447061;
	mso-list-type:simple;
	mso-list-template-ids:67698695;}
@list l23:level1
	{mso-level-number-format:bullet;
	mso-level-text:\F071;
	mso-level-tab-stop:18.0pt;
	mso-level-number-position:left;
	margin-left:18.0pt;
	text-indent:-18.0pt;
	mso-ansi-font-size:8.0pt;
	font-family:Wingdings;}
@list l24
	{mso-list-id:2038659378;
	mso-list-type:hybrid;
	mso-list-template-ids:2009791386 -1 68550659 68550661 68550657 68550659 68550661 68550657 68550659 68550661;}
@list l24:level1
	{mso-level-start-at:0;
	mso-level-number-format:bullet;
	mso-level-text:-;
	mso-level-tab-stop:36.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Times New Roman";
	mso-fareast-font-family:"Times New Roman";}
@list l24:level2
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l24:level3
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:108.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l24:level4
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:144.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l24:level5
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:180.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l24:level6
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:216.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l24:level7
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:252.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l24:level8
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:288.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l24:level9
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:324.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l25
	{mso-list-id:2066374340;
	mso-list-type:hybrid;
	mso-list-template-ids:776473140 68550671 68550681 68550683 68550671 68550681 68550683 68550671 68550681 68550683;}
@list l25:level1
	{mso-level-start-at:2;
	mso-level-tab-stop:36.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;}
@list l25:level2
	{mso-level-number-format:alpha-lower;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;}
@list l25:level3
	{mso-level-number-format:roman-lower;
	mso-level-tab-stop:108.0pt;
	mso-level-number-position:right;
	text-indent:-9.0pt;}
@list l25:level4
	{mso-level-tab-stop:144.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;}
@list l25:level5
	{mso-level-number-format:alpha-lower;
	mso-level-tab-stop:180.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;}
@list l25:level6
	{mso-level-number-format:roman-lower;
	mso-level-tab-stop:216.0pt;
	mso-level-number-position:right;
	text-indent:-9.0pt;}
@list l25:level7
	{mso-level-tab-stop:252.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;}
@list l25:level8
	{mso-level-number-format:alpha-lower;
	mso-level-tab-stop:288.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;}
@list l25:level9
	{mso-level-number-format:roman-lower;
	mso-level-tab-stop:324.0pt;
	mso-level-number-position:right;
	text-indent:-9.0pt;}
@list l26
	{mso-list-id:2084981701;
	mso-list-type:hybrid;
	mso-list-template-ids:573237968 -1 68550659 68550661 68550657 68550659 68550661 68550657 68550659 68550661;}
@list l26:level1
	{mso-level-start-at:0;
	mso-level-number-format:bullet;
	mso-level-text:-;
	mso-level-tab-stop:36.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Times New Roman";
	mso-fareast-font-family:"Times New Roman";}
@list l26:level2
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:72.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l26:level3
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:108.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l26:level4
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:144.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l26:level5
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:180.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l26:level6
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:216.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
@list l26:level7
	{mso-level-number-format:bullet;
	mso-level-text:\F0B7;
	mso-level-tab-stop:252.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Symbol;}
@list l26:level8
	{mso-level-number-format:bullet;
	mso-level-text:o;
	mso-level-tab-stop:288.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:"Courier New";
	mso-bidi-font-family:Arial;}
@list l26:level9
	{mso-level-number-format:bullet;
	mso-level-text:\F0A7;
	mso-level-tab-stop:324.0pt;
	mso-level-number-position:left;
	text-indent:-18.0pt;
	font-family:Wingdings;}
ol
	{margin-bottom:0cm;}
ul
	{margin-bottom:0cm;}
-->
</style>
<!--[if gte mso 10]>
<style>
 /* Style Definitions */
table.MsoNormalTable
	{mso-style-name:"Table Normal";
	mso-tstyle-rowband-size:0;
	mso-tstyle-colband-size:0;
	mso-style-noshow:yes;
	mso-style-unhide:no;
	mso-style-parent:"";
	mso-padding-alt:0cm 5.4pt 0cm 5.4pt;
	mso-para-margin:0cm;
	mso-para-margin-bottom:.0001pt;
	mso-pagination:widow-orphan;
	font-size:10.0pt;
	font-family:"Times New Roman";}
</style>
<![endif]--><!--[if gte mso 9]><xml>
 <o:shapedefaults v:ext="edit" spidmax="3074"/>
</xml><![endif]--><!--[if gte mso 9]><xml>
 <o:shapelayout v:ext="edit">
  <o:idmap v:ext="edit" data="1"/>
 </o:shapelayout></xml><![endif]-->
</head>

<body lang=EN-US link=blue vlink=purple style='tab-interval:36.0pt'>

<div class=WordSection1>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal align=right style='margin-right:27.0pt;text-align:right'><span
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal align=right style='margin-right:27.0pt;text-align:right'><span
lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'>Campinas, <?= e($dataExtenso) ?>.<o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<p class=MsoHeader style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'>À<o:p></o:p></span></p>

<p class=MsoHeader style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
color:black;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<h1 style='margin-right:27.0pt'><span lang=PT-BR style='font-size:11.0pt;
font-family:Arial;mso-bidi-font-family:Arial;text-transform:uppercase;
mso-ansi-language:PT-BR'><?= e($cli['cli_Nome'] ?? '') ?><o:p></o:p></span></h1>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<h6 style='margin-top:0cm;margin-right:27.0pt;margin-bottom:0cm;margin-left:
0cm;margin-bottom:.0001pt'><span lang=PT-BR style='mso-bidi-font-size:10.5pt;
font-family:Arial;mso-bidi-font-family:Arial;mso-fareast-language:EN-US'>At.:
<?= e($cli['cli_Responsavel'] ?? '') ?><o:p></o:p></span></h6>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-bidi-font-weight:bold'><?= e($cli['cli_Email'] ?? '') ?><o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoHeader style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-bidi-font-weight:bold'>Segue proposta comercial com
o objetivo de desenvolver através de uma parceria estreita e duradoura <?= e($pro['cco_Resumo'] ?? '') ?><br>
</span><span lang=PT-BR style='mso-ansi-language:PT-BR'><br style='mso-special-character:
line-break'>
<![if !supportLineBreakNewLine]><br style='mso-special-character:line-break'>
<![endif]></span><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-bidi-font-weight:bold'><o:p></o:p></span></p>

<p class=MsoHeader style='margin-right:27.0pt;text-align:justify'><span
lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-bidi-font-weight:bold'>BUILD, pensando e desenvolvendo soluções com diferencial tecnológico, atuando no mercado há seis anos apresentando soluções inovadoras e novas tecnologias. Exemplificamos aqui alguns de nossos cases de sucesso contribuindo com nossos clientes e parceiros agregando grande diferencial junto ao relacionamento com consumidores, constante pró-atividade competitiva e atualização continuada.</span></p>

<p class=MsoHeader style='margin-right:27.0pt;text-align:justify'><span
lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-bidi-font-weight:bold'><o:p>&nbsp;</o:p></span></p>

<p class=MsoHeader style='margin-right:27.0pt;text-align:justify'><span
lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-bidi-font-weight:bold'>Entendemos que este projeto
é uma referência no mercado e agradecemos imensamente a oportunidade de
participarmos deste importante processo seletivo. <o:p></o:p></span></p>

<p class=MsoHeader style='margin-right:27.0pt;text-align:justify'><span
lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-bidi-font-weight:bold'><o:p>&nbsp;</o:p></span></p>

<p class=MsoHeader style='margin-right:27.0pt;text-align:justify'><span
lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-bidi-font-weight:bold'>Não mediremos esforços para
nos adequarmos às condições comerciais com todo um time de profissionais de
elite dedicados, motivados e preparados para bem atendê-los.<o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt;text-align:justify;tab-stops:
313.5pt'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><span style='mso-tab-count:1'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span><o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt;text-align:justify'><span
lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'>Permanecemos à inteira disposição para demais
esclarecimentos que se façam necessários.<o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'>Atenciosamente,<o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'>Marcio Rosa<span style='mso-tab-count:7'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span><o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
color:red;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
color:red;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
color:red;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<h1 style='margin-right:27.0pt;line-height:150%'><span lang=PT-BR
style='font-size:11.0pt;line-height:150%;font-family:Arial;mso-bidi-font-family:
Arial;color:red;mso-ansi-language:PT-BR;font-weight:normal;mso-bidi-font-style:
italic'><o:p>&nbsp;</o:p></span></h1>

<p class=MsoNormal><span lang=PT-BR style='mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal><span lang=PT-BR style='mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<p class=MsoHeader style='margin-right:27.0pt'><span lang=PT-BR
style='font-family:Arial;mso-bidi-font-family:Arial;mso-ansi-language:PT-BR'><span
style="mso-spacerun:yes">&nbsp;</span><o:p></o:p></span></p>

<p class=MsoHeader><b style='mso-bidi-font-weight:normal'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'>Objetivo do projeto</span></b><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'><br style='mso-special-character:line-break'>
<![if !supportLineBreakNewLine]><br style='mso-special-character:line-break'>
<![endif]><o:p></o:p></span></p>

<p class=MsoHeader style='text-align:justify'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-bidi-font-weight:bold'>Este site tem como objetivo
<?= e($pro['cco_Objetivo'] ?? '') ?></span><span lang=PT-BR style='mso-ansi-language:PT-BR'><o:p></o:p></span></p>

<p class=MsoHeader style='text-align:justify'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-bidi-font-weight:bold'><o:p>&nbsp;</o:p></span></p>

<p class=MsoHeader><b style='mso-bidi-font-weight:normal'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'>Características do projeto<o:p></o:p></span></b></p>

<p class=MsoHeader style='text-align:justify'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-bidi-font-weight:bold'><o:p>&nbsp;</o:p></span></p>

<p class=MsoHeader style='text-align:justify'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-bidi-font-weight:bold'>Para garantir uma
comunicação efetiva com resultados, a linguagem visual será definida de forma a
integrar todas as áreas do site com seus respectivos guidelines, adequando
imagem visual, conteúdo e fácil navegabilidade. <o:p></o:p></span></p>

<p class=MsoHeader style='text-align:justify'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-bidi-font-weight:bold'><o:p>&nbsp;</o:p></span></p>

<p class=MsoHeader style='text-align:justify'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-bidi-font-weight:bold'>Pensando em um futuro
crescimento, as ações serão modulares, facilitando a inclusão de novos módulos,
adequação de idiomas e novos mecanismos de serviços e informação, os módulos
serão desenvolvimentos em duas categorias: Front-end e Back-end utilizando PHP5
com banco de dados Mysql.<o:p></o:p></span></p>

<p class=MsoTitle style='text-align:justify'><span lang=PT-BR style='font-size:
11.0pt'><o:p>&nbsp;</o:p></span></p>

<p class=MsoHeader><b style='mso-bidi-font-weight:normal'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'>Metodologia para desenvolvimento;<o:p></o:p></span></b></p>

<?php if ((string) ($pro['cpr_codigo'] ?? '') === '2'): ?>


<p class=MsoHeader><b style='mso-bidi-font-weight:normal'><u><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'><o:p><span style='text-decoration:none'>&nbsp;</span></o:p></span></u></b></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Etapa 1 &#8211; Conceitualização<o:p></o:p></span></b></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'><span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>1.
Conceitualização<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'><span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>1.1.
Processo de investigação do mercado e Brainstorming<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'><span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>1.2.
Análise funcional Simples<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'><span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>1.3.
Potencial detalhado<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt'><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Etapa 2 &#8211; Design, análise e protótipo<o:p></o:p></span></b></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'><span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>2.1.
Interface de wireframes e mockups<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'><span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>2.2.
Protótipo Interativo<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'><span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>2.3.
Análise funcional (Detalhado) <o:p></o:p></span></p>

<p class=MsoNormal style='tab-stops:36.0pt'><span lang=PT-BR style='font-size:
11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Etapa 3 -
Implementação<o:p></o:p></span></b></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'><span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>3.
Implementação<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'><span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>3.1.
Inicio do desenvolvimento<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'><span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>3.2.
Testes de QA da solução<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA;mso-bidi-font-weight:bold'><span
style='mso-list:Ignore'><span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span lang=PT-BR style='font-size:11.0pt;
mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>3.3. Ambiente de
Homologação<b><o:p></o:p></b></span></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Etapa 4 &#8211;
Arquitetura de Informação e Otimização<o:p></o:p></span></b></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'><span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>4.
Entrega<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'><span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>4.1.
Análise e Revisão da solução<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'><span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>4.2.
Ambiente de Produção e Integração a Webservices<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA;mso-bidi-font-weight:bold'><span
style='mso-list:Ignore'><span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span lang=PT-BR style='font-size:11.0pt;
mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>4.3. Documentação do projeto<b><o:p></o:p></b></span></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></b></p>

<?php endif; if ((string) ($pro['cpr_codigo'] ?? '') === '1'): ?>


<p class=MsoHeader><b style='mso-bidi-font-weight:normal'><u><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'><o:p><span style='text-decoration:none'>&nbsp;</span></o:p></span></u></b></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Etapa 1 &#8211;
Planejamento estratégico<o:p></o:p></span></b></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Processo
estratégico<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Briefing<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Performance
&amp; capacidade interna de Servidores<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Análise
para marketing Online<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:17.85pt'><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt'><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Etapa 2 &#8211;
Planejamento de Interface design e Usabilidade<o:p></o:p></span></b></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Layout
(Wireframes &amp; Templates)<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Cores
e personalização<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Tipografia<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Web
2.0 Designs<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Técnicas
de usabilidade web<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Testes
de usabilidade<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Estudo
de audiência<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Alvos
<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>User
interface design<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Estudos
de comportamento<span style="mso-spacerun:yes">&nbsp; </span><o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:17.85pt'><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>
<o:p></o:p></span></p>

<p class=MsoNormal style='tab-stops:36.0pt'><span lang=PT-BR style='font-size:
11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Etapa 3 -
Acessibilidade &amp; web standards<o:p></o:p></span></b></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Estudo
de Acessibilidade<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Desenvolvimento
de guideline<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Acessibilidade
para páginas de ajuda<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Acessibilidade
para plataformas (mobile, palm)<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Testes
de resolução para browsers<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-fareast-language:
AR-SA'><span style='mso-list:Ignore'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span style='font-size:11.0pt;mso-bidi-font-size:
12.0pt;font-family:Arial;mso-bidi-font-family:Arial;mso-fareast-language:AR-SA'>Screen
resolution<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-fareast-language:
AR-SA'><span style='mso-list:Ignore'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span style='font-size:11.0pt;mso-bidi-font-size:
12.0pt;font-family:Arial;mso-bidi-font-family:Arial;mso-fareast-language:AR-SA'>Liquid
layouts<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Suporte
a IE, Firefox, Safari e Linux<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Webstandards<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Estudo
de benefícios<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Programação
CSS<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Scripting<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Programação
HTML &amp; XML<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:54.15pt'><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Etapa 4 &#8211;
Arquitetura de Informação e Otimização<o:p></o:p></span></b></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Informação
e Análise<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Menu
&amp; Sub-menu <o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Estruturta
de Footer <o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Práticas
de busca<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Sitemaps
&amp; site indexes<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-fareast-language:
AR-SA'><span style='mso-list:Ignore'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span style='font-size:11.0pt;mso-bidi-font-size:
12.0pt;font-family:Arial;mso-bidi-font-family:Arial;mso-fareast-language:AR-SA'>On-site
search<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-fareast-language:
AR-SA'><span style='mso-list:Ignore'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span style='font-size:11.0pt;mso-bidi-font-size:
12.0pt;font-family:Arial;mso-bidi-font-family:Arial;mso-fareast-language:AR-SA'>Search
engine optimisation (SEO) <o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt'><span style='font-size:11.0pt;
mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Etapa 5 &#8211;
Animações &amp; Copywriting<o:p></o:p></span></b></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Elementos
de página<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-fareast-language:
AR-SA'><span style='mso-list:Ignore'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span style='font-size:11.0pt;mso-bidi-font-size:
12.0pt;font-family:Arial;mso-bidi-font-family:Arial;mso-fareast-language:AR-SA'>Home
Page<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-fareast-language:
AR-SA'><span style='mso-list:Ignore'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span style='font-size:11.0pt;mso-bidi-font-size:
12.0pt;font-family:Arial;mso-bidi-font-family:Arial;mso-fareast-language:AR-SA'>Run-of-site<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-fareast-language:
AR-SA'><span style='mso-list:Ignore'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span style='font-size:11.0pt;mso-bidi-font-size:
12.0pt;font-family:Arial;mso-bidi-font-family:Arial;mso-fareast-language:AR-SA'>Calls-to-action<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-fareast-language:
AR-SA'><span style='mso-list:Ignore'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span style='font-size:11.0pt;mso-bidi-font-size:
12.0pt;font-family:Arial;mso-bidi-font-family:Arial;mso-fareast-language:AR-SA'>Headers
&amp; Footers<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Copywriting<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Web
analytics<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Seleção
de ferramenta<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Configuração
de ferramenta<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Testing
QA<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR;mso-fareast-language:AR-SA'><span style='mso-list:Ignore'>·<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><![endif]><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Relatórios<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;tab-stops:36.0pt'><span
lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Etapa 6 &#8211;
Implementação e Gestão<o:p></o:p></span></b></p>

<p class=MsoNormal style='margin-left:17.85pt'><b><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR'><span style='mso-list:Ignore'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span lang=PT-BR style='font-size:11.0pt;
mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'>Requerimentos técnicos <o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR'><span style='mso-list:Ignore'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span lang=PT-BR style='font-size:11.0pt;
mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'>Performance e instalação em servidor web<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;mso-bidi-font-size:12.0pt;font-family:Symbol;
mso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol;mso-ansi-language:
PT-BR'><span style='mso-list:Ignore'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span lang=PT-BR style='font-size:11.0pt;
mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'>Implementação CMS<o:p></o:p></span></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;font-family:Symbol;mso-fareast-font-family:Symbol;
mso-bidi-font-family:Symbol;mso-ansi-language:PT-BR'><span style='mso-list:
Ignore'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span lang=PT-BR style='font-size:11.0pt;
mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'>Notas legais e Política de Privacidade</span><b
style='mso-bidi-font-weight:normal'><u><span lang=PT-BR style='font-size:11.0pt;
font-family:Arial;mso-bidi-font-family:Arial;mso-ansi-language:PT-BR'><o:p></o:p></span></u></b></p>

<p class=MsoNormal style='margin-left:36.0pt;text-indent:-18.15pt;mso-list:
l0 level1 lfo27;tab-stops:list 36.0pt'><![if !supportLists]><span lang=PT-BR
style='font-size:11.0pt;font-family:Symbol;mso-fareast-font-family:Symbol;
mso-bidi-font-family:Symbol;mso-ansi-language:PT-BR'><span style='mso-list:
Ignore'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span lang=PT-BR style='font-size:11.0pt;
mso-bidi-font-size:12.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'>Contrato de manutenção</span><b style='mso-bidi-font-weight:
normal'><u><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;
mso-bidi-font-family:Arial;mso-ansi-language:PT-BR'><o:p></o:p></span></u></b></p>

<?php endif; ?>
<p class=MsoHeader><b style='mso-bidi-font-weight:normal'><u><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'><o:p><span style='text-decoration:none'>&nbsp;</span></o:p></span></u></b></p>

<p><b><span lang=PT-BR style='font-size:11.0pt;mso-bidi-font-size:12.0pt;
font-family:Arial;mso-fareast-font-family:"Times New Roman";mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR;mso-fareast-language:AR-SA'>Premissas<o:p></o:p></span></b></p>

<p class=MsoNormal style='margin-top:0cm;margin-right:27.0pt;margin-bottom:
0cm;margin-left:36.0pt;margin-bottom:.0001pt;text-align:justify;text-indent:
-18.0pt;mso-list:l26 level1 lfo3;tab-stops:list 36.0pt'><![if !supportLists]><span
lang=PT-BR style='font-size:11.0pt;mso-ansi-language:PT-BR;layout-grid-mode:
line'><span style='mso-list:Ignore'>-<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span lang=PT-BR style='font-size:11.0pt;
font-family:Arial;color:black;mso-ansi-language:PT-BR'>O prazo de entrega de
cada etapa está vinculado a aprovação da proposta comercial e da </span><span
lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-ansi-language:PT-BR;
layout-grid-mode:line'>das informações necessárias fornecido pelo cliente;<o:p></o:p></span></p>

<p class=MsoNormal style='margin-top:0cm;margin-right:27.0pt;margin-bottom:
0cm;margin-left:36.0pt;margin-bottom:.0001pt;text-align:justify;text-indent:
-18.0pt;mso-list:l26 level1 lfo3;tab-stops:list 36.0pt'><![if !supportLists]><span
lang=PT-BR style='font-size:11.0pt;mso-ansi-language:PT-BR;layout-grid-mode:
line'><span style='mso-list:Ignore'>-<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span></span><![endif]><span lang=PT-BR style='font-size:11.0pt;
font-family:Arial;mso-ansi-language:PT-BR;layout-grid-mode:line'>Deverá ser designado
um profissional responsável no(a) <span style="font-size:11.0pt;
font-family:Arial;mso-bidi-font-family:Arial;text-transform:uppercase;
mso-ansi-language:PT-BR"><?= e($cli['cli_Nome'] ?? '') ?></span> para o acompanhamento e aprovação das
sprints de preferência alguém habituado ao método Ágile;
<o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;color:black;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p><b style='mso-bidi-font-weight:normal'><span lang=PT-BR style='font-size:
11.0pt;font-family:Arial;mso-bidi-font-family:Arial;mso-ansi-language:PT-BR'>Investimento
de Produção<o:p></o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><u><span style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;color:black'><o:p><span style='text-decoration:none'>&nbsp;</span></o:p></span></u></b></p>

<table class=MsoNormalTable border=1 cellspacing=0 cellpadding=0 width=510
 style='margin-left:5.4pt;border-collapse:collapse;mso-table-layout-alt:fixed;
 border:none;mso-border-alt:solid windowtext .5pt;mso-padding-alt:0cm 5.4pt 0cm 5.4pt;
 mso-border-insideh:.5pt solid windowtext;mso-border-insidev:.5pt solid windowtext'>
 <tr style='mso-yfti-irow:0;mso-yfti-firstrow:yes'>
  <td width=45 valign=top style='width:45.0pt;border:solid windowtext 1.0pt;
  mso-border-alt:solid windowtext .5pt;background:#CCCCCC;mso-shading:white;
  mso-pattern:gray-20 black;padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial'><o:p>&nbsp;</o:p></span></p>
  </td>
  <td width=369 valign=top style='width:369.0pt;border:solid windowtext 1.0pt;
  border-left:none;mso-border-left-alt:solid windowtext .5pt;mso-border-alt:
  solid windowtext .5pt;background:#CCCCCC;mso-shading:white;mso-pattern:gray-20 black;
  padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial'>Descrição*<o:p></o:p></span></p>
  </td>
  <td width=96 valign=top style='width:96.3pt;border:solid windowtext 1.0pt;
  border-left:none;mso-border-left-alt:solid windowtext .5pt;mso-border-alt:
  solid windowtext .5pt;background:#CCCCCC;mso-shading:white;mso-pattern:gray-20 black;
  padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial'>Preço
  (R$)<o:p></o:p></span></p>
  </td>
 </tr>
 <tr style='mso-yfti-irow:1'>
  <td width=45 valign=top style='width:45.0pt;border:solid windowtext 1.0pt;
  border-top:none;mso-border-top-alt:solid windowtext .5pt;mso-border-alt:solid windowtext .5pt;
  padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial'><o:p>&nbsp;</o:p></span></p>
  </td>
  <td width=369 valign=top style='width:369.0pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  mso-border-top-alt:solid windowtext .5pt;mso-border-left-alt:solid windowtext .5pt;
  mso-border-alt:solid windowtext .5pt;padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'>Etapa 1 – Conceitualização<o:p></o:p></span></p>
  </td>
  <td width=96 valign=top style='width:96.3pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  mso-border-top-alt:solid windowtext .5pt;mso-border-left-alt:solid windowtext .5pt;
  mso-border-alt:solid windowtext .5pt;padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'><o:p></o:p></span></p>
  </td>
 </tr>
 <tr style='mso-yfti-irow:2'>
  <td width=45 valign=top style='width:45.0pt;border:solid windowtext 1.0pt;
  border-top:none;mso-border-top-alt:solid windowtext .5pt;mso-border-alt:solid windowtext .5pt;
  padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>
  </td>
  <td width=369 valign=top style='width:369.0pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  mso-border-top-alt:solid windowtext .5pt;mso-border-left-alt:solid windowtext .5pt;
  mso-border-alt:solid windowtext .5pt;padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'>Etapa 2 – Design, análise e protótipo<o:p></o:p></span></p>
  </td>
  <td width=96 valign=top style='width:96.3pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  mso-border-top-alt:solid windowtext .5pt;mso-border-left-alt:solid windowtext .5pt;
  mso-border-alt:solid windowtext .5pt;padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'><o:p></o:p></span></p>
  </td>
 </tr>
 <tr style='mso-yfti-irow:3'>
  <td width=45 valign=top style='width:45.0pt;border:solid windowtext 1.0pt;
  border-top:none;mso-border-top-alt:solid windowtext .5pt;mso-border-alt:solid windowtext .5pt;
  padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>
  </td>
  <td width=369 valign=top style='width:369.0pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  mso-border-top-alt:solid windowtext .5pt;mso-border-left-alt:solid windowtext .5pt;
  mso-border-alt:solid windowtext .5pt;padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'>Etapa 3 - Implementação<o:p></o:p></span></p>
  </td>
  <td width=96 valign=top style='width:96.3pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  mso-border-top-alt:solid windowtext .5pt;mso-border-left-alt:solid windowtext .5pt;
  mso-border-alt:solid windowtext .5pt;padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'><o:p></o:p></span></p>
  </td>
 </tr>
 <tr style='mso-yfti-irow:4'>
  <td width=45 valign=top style='width:45.0pt;border:solid windowtext 1.0pt;
  border-top:none;mso-border-top-alt:solid windowtext .5pt;mso-border-alt:solid windowtext .5pt;
  padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>
  </td>
  <td width=369 valign=top style='width:369.0pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  mso-border-top-alt:solid windowtext .5pt;mso-border-left-alt:solid windowtext .5pt;
  mso-border-alt:solid windowtext .5pt;padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'>Etapa 4 – Entrega<o:p></o:p></span></p>
  </td>
  <td width=96 valign=top style='width:96.3pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  mso-border-top-alt:solid windowtext .5pt;mso-border-left-alt:solid windowtext .5pt;
  mso-border-alt:solid windowtext .5pt;padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'><o:p></o:p></span></p>
  </td>
 </tr>
 <tr style='mso-yfti-irow:5'>
  <td width=45 valign=top style='width:45.0pt;border:solid windowtext 1.0pt;
  border-top:none;mso-border-top-alt:solid windowtext .5pt;mso-border-alt:solid windowtext .5pt;
  padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>
  </td>
  <td width=369 valign=top style='width:369.0pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  mso-border-top-alt:solid windowtext .5pt;mso-border-left-alt:solid windowtext .5pt;
  mso-border-alt:solid windowtext .5pt;padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'><o:p></o:p></span></p>
  </td>
  <td width=96 valign=top style='width:96.3pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  mso-border-top-alt:solid windowtext .5pt;mso-border-left-alt:solid windowtext .5pt;
  mso-border-alt:solid windowtext .5pt;padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'><o:p></o:p></span></p>
  </td>
 </tr>
 <tr style='mso-yfti-irow:6'>
  <td width=45 valign=top style='width:45.0pt;border:solid windowtext 1.0pt;
  border-top:none;mso-border-top-alt:solid windowtext .5pt;mso-border-alt:solid windowtext .5pt;
  padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>
  </td>
  <td width=369 valign=top style='width:369.0pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  mso-border-top-alt:solid windowtext .5pt;mso-border-left-alt:solid windowtext .5pt;
  mso-border-alt:solid windowtext .5pt;padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'><o:p></o:p></span></p>
  </td>
  <td width=96 valign=top style='width:96.3pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  mso-border-top-alt:solid windowtext .5pt;mso-border-left-alt:solid windowtext .5pt;
  mso-border-alt:solid windowtext .5pt;padding:0cm 5.4pt 0cm 5.4pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><span
  lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
  Arial;mso-ansi-language:PT-BR'><o:p></o:p></span></p>
  </td>
 </tr>
 <tr style='mso-yfti-irow:7;mso-yfti-lastrow:yes;height:8.0pt'>
  <td width=45 valign=top style='width:45.0pt;border:solid windowtext 1.0pt;
  border-top:none;mso-border-top-alt:solid windowtext .5pt;mso-border-alt:solid windowtext .5pt;
  padding:0cm 5.4pt 0cm 5.4pt;height:8.0pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><b
  style='mso-bidi-font-weight:normal'><span lang=PT-BR style='font-size:11.0pt;
  font-family:Arial;mso-bidi-font-family:Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>
  </td>
  <td width=369 valign=top style='width:369.0pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  mso-border-top-alt:solid windowtext .5pt;mso-border-left-alt:solid windowtext .5pt;
  mso-border-alt:solid windowtext .5pt;padding:0cm 5.4pt 0cm 5.4pt;height:8.0pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><b
  style='mso-bidi-font-weight:normal'><span style='font-size:11.0pt;font-family:
  Arial;mso-bidi-font-family:Arial'>Total <o:p></o:p></span></b></p>
  </td>
  <td width=96 valign=top style='width:96.3pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  mso-border-top-alt:solid windowtext .5pt;mso-border-left-alt:solid windowtext .5pt;
  mso-border-alt:solid windowtext .5pt;padding:0cm 5.4pt 0cm 5.4pt;height:8.0pt'>
  <p class=MsoNormal align=center style='margin-right:27.0pt;text-align:center'><b
  style='mso-bidi-font-weight:normal'><span style='font-size:11.0pt;font-family:
  Arial;mso-bidi-font-family:Arial'><span style="font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;font-weight:bold"><?= e($pro['cco_valor'] ?? '') ?></span>
    <o:p></o:p></span></b></p>
  </td>
 </tr>
</table>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:9.0pt;font-family:Arial;mso-ansi-language:
PT-BR'>* Impostos não incluso nesta proposta. <o:p></o:p></span></b></p>

</div>

<b style='mso-bidi-font-weight:normal'><span lang=PT-BR style='font-size:11.0pt;
font-family:Arial;mso-fareast-font-family:Times;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;mso-fareast-language:EN-US;mso-bidi-language:AR-SA'><br
clear=all style='page-break-before:auto;mso-break-type:section-break'>
</span></b>

<div class=WordSection2>

<p><b style='mso-bidi-font-weight:normal'><span lang=PT-BR style='font-size:
11.0pt;font-family:Arial;mso-bidi-font-family:Arial;mso-ansi-language:PT-BR'>Forma
de Pagamento<o:p></o:p></span></b></p>

<p class=MsoHeading7 style='margin-right:27.0pt'><span lang=PT-BR
style='color:navy'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-ansi-language:PT-BR'>Start-up: 2 parcelas sendo uma no valor de R$ <?= e(money_fmt(money_parse($pro['cco_valor'] ?? '') / 2)) ?> no fechamento da proposta e restante 
de R$ <?= e(money_fmt(money_parse($pro['cco_valor'] ?? '') / 2)) ?> após aprovação
final.<o:p></o:p></span></p>



<span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-fareast-font-family:
"Times New Roman";mso-bidi-font-family:"Times New Roman";mso-ansi-language:
PT-BR;mso-fareast-language:EN-US;mso-bidi-language:AR-SA'><br clear=all
style='page-break-before:auto;mso-break-type:section-break'>
</span>

<div class=WordSection3>

<p class=MsoNormal style='margin-right:27.0pt;text-align:justify'><span
lang=PT-BR style='font-family:Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<p><b style='mso-bidi-font-weight:normal'><span lang=PT-BR style='font-size:
11.0pt;font-family:Arial;mso-bidi-font-family:Arial;mso-ansi-language:PT-BR'>Data
de entrega do Projeto<o:p></o:p></span></b></p>

<h1 style='margin-right:27.0pt;text-align:justify'><span lang=PT-BR
style='font-size:10.0pt;mso-bidi-font-size:12.0pt;color:navy;mso-ansi-language:
PT-BR;font-weight:normal'><o:p>&nbsp;</o:p></span></h1>

<h1 style='margin-right:27.0pt;text-align:justify'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR;font-weight:normal'><?= e($pro['cco_Prazo'] ?? '') ?> a partir da aprovação da
proposta comercial, recebimento de informações necessárias, aprovação da
arquitetura da informação (planejamento do projeto) e aprovação de interface. <o:p></o:p></span></h1>

<span
 style='text-decoration:none'>&nbsp;</span></o:p></span></u></b></p>

<p><b style='mso-bidi-font-weight:normal'><span lang=PT-BR style='font-size:
11.0pt;font-family:Arial;mso-bidi-font-family:Arial;mso-ansi-language:PT-BR'>Direitos
Autorais<o:p></o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt;text-align:justify'><span
lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-ansi-language:PT-BR'>Os
direitos autorais de todo o código criado e desenvolvido serão cedidos
integralmente sem custo extra após a realização dos serviços para a empresa
contratante, ficando livre para uso em qualquer tempo na forma digital e
impressa ou em qualquer nova mídia que venha surgir, sem restrição territorial.
<o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><u><span lang=PT-BR style='font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'><o:p><span style='text-decoration:none'><br/></span></o:p></span></u></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><u><span lang=PT-BR style='font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'><o:p><br/></o:p></span></u></b></p>

<p><b style='mso-bidi-font-weight:normal'><span lang=PT-BR style='font-size:
11.0pt;font-family:Arial;mso-bidi-font-family:Arial;mso-ansi-language:PT-BR'>Validade
da proposta<o:p></o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><b style='mso-bidi-font-weight:
normal'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:
Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'>Esta proposta é válida por 05 dias.<o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt;text-align:justify'><span
lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
color:black;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt;text-align:justify'><span
lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
color:black;mso-ansi-language:PT-BR'>Temos absoluta certeza que a M&amp;C, Marketing &amp; Consultoria proporcionou grande diferencial aos
importantes clientes já atendidos, esperamos agora prover a melhor solução para
suas necessidades. <o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt'><span lang=PT-BR
style='font-size:11.0pt;font-family:Arial;mso-bidi-font-family:Arial;
mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></p>

<p><b style='mso-bidi-font-weight:normal'><span lang=PT-BR style='font-size:
11.0pt;font-family:Arial;mso-bidi-font-family:Arial;mso-ansi-language:PT-BR'>Proposta<?= date('dmY') ?>-<?= e($pro['cco_codigo'] ?? '') ?><span style="font-size:11.0pt;
font-family:Arial;mso-bidi-font-family:Arial;text-transform:uppercase;
mso-ansi-language:PT-BR"><?= e($cli['cli_Nome'] ?? '') ?></span>
<o:p></o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt;text-align:justify;mso-outline-level:
1'><b style='mso-bidi-font-weight:normal'><span lang=PT-BR style='font-size:
11.0pt;font-family:Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt;text-align:justify;mso-outline-level:
1'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-ansi-language:
PT-BR'>De acordo: _______________________________________<o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt;text-align:justify;mso-outline-level:
1'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-ansi-language:
PT-BR'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt;text-align:justify;mso-outline-level:
1'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-ansi-language:
PT-BR'>Nome por extenso: _________________________________ Data:
__________________<o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt;text-align:justify;mso-outline-level:
1'><span lang=PT-BR style='font-size:11.0pt;font-family:Arial;mso-ansi-language:
PT-BR'><o:p>&nbsp;</o:p></span></p>

<p><b style='mso-bidi-font-weight:normal'><span lang=PT-BR style='font-size:
11.0pt;font-family:Arial;mso-bidi-font-family:Arial;mso-ansi-language:PT-BR'>Dados
da empresa para faturamento<o:p></o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt;text-align:justify;mso-outline-level:
1'><b style='mso-bidi-font-weight:normal'><span lang=PT-BR style='font-size:
11.0pt;font-family:Arial;mso-ansi-language:PT-BR'><o:p>&nbsp;</o:p></span></b></p>

<p class=MsoNormal style='margin-right:27.0pt;line-height:150%;mso-outline-level:
1'><span lang=PT-BR style='font-size:11.0pt;line-height:150%;font-family:Arial;
mso-ansi-language:PT-BR'>Razão Social:
_____________________________________________________________<o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt;line-height:150%;mso-outline-level:
1'><span lang=PT-BR style='font-size:11.0pt;line-height:150%;font-family:Arial;
mso-ansi-language:PT-BR'>Endereço:
________________________________________________________________<o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:27.0pt;text-align:justify;line-height:
150%;mso-outline-level:1'><span lang=PT-BR style='font-size:11.0pt;line-height:
150%;font-family:Arial;mso-ansi-language:PT-BR'>CNPJ:
________________________________Inscrição Estadual:____________________</span><span
lang=PT-BR style='mso-ansi-language:PT-BR'><o:p></o:p></span></p>

<p class=MsoNormal><o:p>&nbsp;</o:p></p>

</div>

</body>

</html>
