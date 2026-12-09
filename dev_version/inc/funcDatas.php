<?php
/* CÃ³digo Original/ Original Code by Woodys 
* http://www.zend.com/codex.php?id=176 
* 
* adaptaÃ§Ã£o/traduÃ§Ã£o para o portuguÃªs e formato brasileiro das datas 
* 
* Alguns exclarecimentos 
* - O que Ã© TIMESTAMP do Unix? 
* - Ã‰ a contagem, em segundos, desde o dia 1 de janeiro de 1970 00:00:00 GMT 
*     ,i.e., os segundos que se passaram atÃ© momento desde as ZERO horas do dia 1 de janeiro de 1970 
*     exemplo: 
*     timestamp = 1042752929  => passaram-se 1042752929 segundos desde 1/jan/1970 00horas 00min 00 seg 
* 
*  TraduÃ§Ã£o e AdaptaÃ§Ã£o by Calvin 
*/ 

/**
 * descricao: Converte formato DATA Brasil para o do MySQL 30/12/2003 -> 2003-12-30
 *
 * @param string $dt string contendo uma data no formato 30/12/2003
 * @since desconhecido
 * @author desconhecido
 * @return string
 */
 
 // Variavel recebendo a string a ser tratada
setlocale(LC_ALL, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
date_default_timezone_set('America/Sao_Paulo');
//setlocale(LC_ALL, 'en_US.UTF8');
function friendlyURL($str, $replace=array(), $delimiter='-') {
    if( !empty($replace) ) {
        $str = str_replace((array)$replace, ' ', $str);
    }

    $clean = iconv('UTF-8', 'ASCII//TRANSLIT', $str);
    //$clean = preg_replace("/[^a-zA-Z0-9\/_|+ -]/", '', $clean);
    $clean = strtolower(trim($clean, '-'));
    $clean = preg_replace("/[\/_|+ -]+/", $delimiter, $clean);

    return $clean;
}

function DataBrasilMySQL($dt) { 
    if ($dt=="  /  /    ") return NILL; 
    $ano=strval(substr($dt,6,4)); 
    $mes=strval(substr($dt,3,2)); 
    $dia=strval(substr($dt,0,2)); 
    return date("Y-m-d", mktime((int)0, (int)0, (int)0, (int)$mes, (int)$dia, (int)$ano)); 
} 
/**
 * descricao: Converte formato DATE do MySQL para Brasil  2003-12-30 -> 30/12/2003
 *
 * @param string $dt string contendo uma data no formato 000-00-00
 * @since desconhecido
 * @author desconhecido
 * @return string
 */
function DataMySQLBrasil($dt) { 
    if ($dt=="0000-00-00") return ''; 
    $ano=strval(substr($dt,0,4)); 
    $mes=strval(substr($dt,5,2)); 
    $dia=strval(substr($dt,8,2));
    
    return date("d/n/Y", mktime((int)0, (int)0, (int)0, (int)$mes, (int)$dia, (int)$ano)); 
} 
/**
 * descricao: Verifica se Data no formato Brasileiro Ã© vÃ¡lida 
 *
 * @param string $dt string contendo uma data no formato 00/00/0000
 * @since desconhecido
 * @author desconhecido
 * @return boolean
 */
function DataValida($dt) 
{ 
 $ano=strval(substr($dt,6,4)); 
 $mes=strval(substr($dt,3,2)); 
 $dia=strval(substr($dt,0,2)); 
 return checkdate($mes,$dia,$ano); 
} 
/**
 * descricao: Verifica se Data1 Ã© menor que Data2, alÃ©m de validÃ¡-las. Entrada no formato Brasileiro
 *
 * @param string $dt string contendo uma data no formato 00/00/0000
 * @since desconhecido
 * @author desconhecido
 * @return boolean
 */
function ChecaVarData($data1,$data2) 
{ 
 if (DataValida($data1) and DataValida($data1)) 
 { 
  $data1=DataBrasilMySQL($data1); 
  $data2=DataBrasilMySQL($data2); 
  Return($data1<=$data2); 
 } 
 else 
 { 
  Return(false); 
 } 

} 
/**
 * descricao: Converte formato do DATETIME do MySQL para um compreensÃ­vel para os homens 003-12-30 23:30:59 -> 30/12/2003 23:30:59
 *
 * @param string $dt string contendo uma data no formato 00/00/0000 00:00:00
 * @since desconhecido
 * @author desconhecido
 * @return string
 */
function mysql_datetime_para_humano($dt) { 
    $yr=strval(substr($dt,0,4)); 
    $mo=strval(substr($dt,5,2)); 
    $da=strval(substr($dt,8,2)); 
    $hr=strval(substr($dt,11,2)); 
    $mi=strval(substr($dt,14,2)); 
    $se=strval(substr($dt,17,2)); 
    return date("d/m/Y H:i:s", mktime((int)$hr, (int)$mi, (int)$se, (int)$mo, (int)$da, (int)$yr)); 
}
/**
 * descricao:  Converte formato TIMESTAMP do MySQL para o humano 20031230233029 -> 30/12/2003 23:30:59
 *
 * @param string $dt string contendo uma data no formato 00/00/0000 00:00:00
 * @since desconhecido
 * @author desconhecido
 * @return string
 */
function mysql_timestamp_para_humano($dt) { 
    $yr=strval(substr($dt,0,4)); 
    $mo=strval(substr($dt,4,2)); 
    $da=strval(substr($dt,6,2)); 
    $hr=strval(substr($dt,8,2)); 
    $mi=strval(substr($dt,10,2)); 
    $se=strval(substr($dt,12,2)); 
    return date("d/m/Y H:i:s", mktime((int)$hr, (int)$mi, (int)$se, (int)$mo, (int)$da, (int)$yr)); 
}
/**
 * descricao:  Converte formato TIMESTAMP do Unix para o humano  1072834230 -> 30/12/2003 23:30:59
 *
 * @param string $dt string contendo uma data no formato 00/00/0000 00:00:00
 * @since desconhecido
 * @author desconhecido
 * @return string
 */
function timestamp_para_humano($ts) { 
    $d=getdate($ts); 
    $yr=$d["year"]; 
    $mo=$d["mon"]; 
    $da=$d["mday"]; 
    $hr=$d["hours"]; 
    $mi=$d["minutes"]; 
    $se=$d["seconds"]; 
    return date("d/m/Y H:i:s", mktime((int)$hr, (int)$mi, (int)$se, (int)$mo, (int)$da, (int)$yr)); 
} 
/**
 * descricao:  Converte o TIMESTAMP do Unix para o TIMESTAMP do MySQL   1072834230 -> 20031230233029
 *
 * @param string $ts string contendo uma data no formato 20031230233029
 * @since desconhecido
 * @author desconhecido
 * @return string
 */
function timestamp_para_mysql_timestamp($ts) { 
    $d=getdate($ts); 
    $yr=$d["year"]; 
    $mo=$d["mon"]; 
    $da=$d["mday"]; 
    $hr=$d["hours"]; 
    $mi=$d["minutes"]; 
    $se=$d["seconds"]; 
    return sprintf("%04d%02d%02d%02d%02d%02d",$yr,$mo,$da,$hr,$mi,$se); 
} 
/**
 * descricao: Converte o TIMESTAMP do Unix para o DATE do MySQL 1072834230 -> 2003-12-23
 *
 * @param string $ts string contendo uma data no formato 1072834230
 * @since desconhecido
 * @author desconhecido
 * @return string
 */
function timestamp_para_mysql_date($ts) { 
    $d=getdate($ts); 
    $yr=$d["year"]; 
    $mo=$d["mon"]; 
    $da=$d["mday"]; 
    return sprintf("%04d-%02d-%02d",$yr,$mo,$da); 
} 
/**
 * descricao: Converte o TIMESTAMP do Unix para o DATETIME do MySQL 1072834230 -> 2003-12-23 23:30:59
 *
 * @param string $ts string contendo uma data no formato 1072834230
 * @since desconhecido
 * @author desconhecido
 * @return string
 */
function timestamp_para_mysql_datetime($ts) { 
    $d=getdate($ts); 
    $yr=$d["year"]; 
    $mo=$d["mon"]; 
    $da=$d["mday"]; 
    $hr=$d["hours"]; 
    $mi=$d["minutes"]; 
    $se=$d["seconds"]; 
    return sprintf("%04d-%02d-%02d %02d:%02d:%02d",$yr,$mo,$da,$hr,$mi,$se); 
} 
/**
 * descricao: Converte formato TIMESTAMP do MySQL para o TIMESTAMP do Unix 20031230233029 -> 1072834230
 *
 * @param string $dt string contendo uma data no formato 20031230233029
 * @since desconhecido
 * @author desconhecido
 * @return string
 */
function mysql_timestamp_para_timestamp($dt) { 
    $yr=strval(substr($dt,0,4)); 
    $mo=strval(substr($dt,4,2)); 
    $da=strval(substr($dt,6,2)); 
    $hr=strval(substr($dt,8,2)); 
    $mi=strval(substr($dt,10,2)); 
    $se=strval(substr($dt,10,2)); 
    return mktime((int)$hr, (int)$mi, (int)$se, (int)$mo, (int)$da, (int)$yr); 
} 
/**
 * descricao: Converte formato DATETIME do MySQL para o TIMESTAMP do Unix 2003-12-30 23:30:59 -> 1072834230
 *
 * @param string $dt string contendo uma data no formato 20031230233029
 * @since desconhecido
 * @author desconhecido
 * @return string
 */
function mysql_datetime_para_timestamp($dt) { 
    $yr=strval(substr($dt,0,4)); 
    $mo=strval(substr($dt,5,2)); 
    $da=strval(substr($dt,8,2)); 
    $hr=strval(substr($dt,11,2)); 
    $mi=strval(substr($dt,14,2)); 
    $se=strval(substr($dt,17,2)); 
    return mktime((int)$hr, (int)$mi, (int)$se, (int)$mo, (int)$da, (int)$yr); 
} 
/**
 * descricao: pegar um valor de data (em um formato qualquer) enviado por um usuÃ¡rio e transformar no formato DATE do MySQL
 *
 * @param string $dt string contendo uma data no formato 20031230233029
 * @since desconhecido
 * @author desconhecido
 * @return string
 */
function mysql_cvdate($s) { 
    return timestamp_para_mysql_date(cvdate($s)); 
} 
/**
 * descricao: Calcula a diferenÃ§a de tempo entre os valores $comeco e $fim e retorno em portuguÃªs literal a quantidade  de tempo da diferenÃ§a entre os valores.  nota: ambos os valores de entrada devem estar no formato timstamp UNIX:
 *
 * @param integer $comeco inteiro no formato UNIX
 * @param integer $fim inteiro no formato UNIX
 * @since desconhecido
 * @author desconhecido
 * @return string
 */
function timeleft($comeco,$fim) { 
    $dif=$fim-$comeco; 
    $years=intval($dif/(60*60*24*365)); 
    $dif=$dif-($years*(60*60*24*365)); 
    $months=intval($dif/(60*60*24*30)); 
    $dif=$dif-($months*(60*60*24*30)); 
    $weeks=intval($dif/(60*60*24*7)); 
    $dif=$dif-($weeks*(60*60*24*7)); 
    $days=intval($dif/(60*60*24)); 
    $dif=$dif-($days*(60*60*24)); 
    $hours=intval($dif/(60*60)); 
    $dif=$dif-($hours*(60*60)); 
    $minutes=intval($dif/(60)); 
    $seconds=$dif-($minutes*60); 
    $s=''; 
    if ($years<>0) $s.= $years." anos "; 
    if ($months<>0) $s.= $months." meses "; 
    if ($weeks<>0) $s.= $weeks.' semanas '; 
    if ($days<>0) $s.= $days.' dias '; 
    if ($hours<>0) $s.= $hours.' horas '; 
    if ($minutes<>0) $s.= $minutes.' minutos '; 
    if ($seconds<>0) $s.= $seconds.' segundos '; 
    return $s; 
} 
/**
 * descricao: Converte uma data humana para o formato TIMESTAMP do Unix, retorna zero se houver erro. 
   Suporta delimitadores de datas como traÃ§o, ponto, barra e espaÃ§o; nomes de mÃªs, ano com apenas 2 digitos
   Exemplo de entradas que a funÃ§Ã£o aceita: 
   30-12-2003 23:30:59 
   30-12-2003 
   30 12 2003 
   30.12.03 
   30/dez/2003 
   30 dezembro 03 
   30 de dezembro de 03 
   30 de dezembro de 2003 
   30, dezembro de 2003 
 *
 * @param string $s data formatada conforme descricao acima
 * @since desconhecido
 * @author desconhecido
 * @return string
 */
function cvdate($s) { 
    $delimiter=''; 
    $s = str_replace(' de ','/',strtolower($s)); 
    if (strpos($s,'-')>0) $delimiter='-'; 
    elseif (strpos($s,'/')>0) $delimiter='/'; 
    elseif (strpos($s,' ')>0) $delimiter=' '; 
    elseif (strpos($s,'.')>0) $delimiter='.'; 
    $s = str_replace(', ',$delimiter,$s); 
    if (empty($delimiter)) return 0; 
    $p1=strpos($s,$delimiter); 
    $p2=strpos($s,$delimiter,$p1+1); 
    $a=substr($s,$p2+1); 
    $m=substr($s,$p1+1,$p2-($p1+1)); 
    $d=substr($s,0,$p1); 
    if (intval($a)<100) 
    { 
        $a=(intval($a)>69)? strval(1900+intval($a)) : strval(2000+intval($a)); 
    } 
    if (intval($m)==0) // contÃ©m mÃªs em extenso 
    { 
        return cvdate_portugues($d,$m,$a); 
    }else{ 
        return cvdate_numerico($d,$m,$a); 
    } 
} 
/**
 * descricao: funÃ§Ã£o auxiliar do cvdate
 *
 * @param integer $d dia
 * @param integer $m mes
 * @param integer $y ano
 * @since desconhecido
 * @author desconhecido
 * @return string
 */

function cvdate_portugues($d,$m,$y) { 
    $d2=0; $m2=0; $y2=0; 
    $d2=intval($d); 
    $m=strtolower($m); 
    switch(substr($m,0,3)) { 
        case 'jan': $m2=1; break; 
        case 'fev': $m2=2; break; 
        case 'mar': $m2=3; break; 
        case 'abr': $m2=4; break; 
        case 'mai': $m2=5; break; 
        case 'jun': $m2=6; break; 
        case 'jul': $m2=7; break; 
        case 'ago': $m2=8; break; 
        case 'set': $m2=9; break; 
        case 'out': $m2=10; break; 
        case 'nov': $m2=11; break; 
        case 'dez': $m2=12; break; 
    } 
    $y2=intval($y); 
    if (($d2==0)||($m2==0)||($y2==0)) return 0; 
    return mktime((int)0, (int)0, (int)0, (int)$m2, (int)$d2, (int)$y2); 
} 
/**
 * descricao:  funÃ§Ã£o auxiliar do cvdate
 *
 * @param integer $d dia
 * @param integer $m mes
 * @param integer $y ano
 * @since desconhecido
 * @author desconhecido
 * @return string
 */
function cvdate_numerico($d,$m,$y) { 
    $d2=0; $m2=0; $y2=0; 
    $d2=intval($d); 
    $m2=intval($m); 
    $y2=intval($y); 
    if (($d2==0)||($m2==0)||($y2==0)) return 0; 
    return mktime((int)0, (int)0, (int)0, (int)$m2, (int)$d2, (int)$y2); 
} 

Class Data 
{
        private $dia;
        private $diaSemana;
        private $mes;
        private $ano;
        
        /*
         * construtor 
         */
        public function Data( $day='' )
        {
                if( $day == '' )
                {
                        $this->diaSemana = date('w');
                        $this->dia = date('d');
                        $this->mes = date('n');
                        $this->ano = date('Y');
                }
                else
                {
                        $p = explode('/', $day);
                        $this->dia = $p[0];
                        $this->mes = $p[1];
                        $this->ano = $p[2];

                        $this->diaSemana = date("w", mktime((int)0, (int)0, (int)0, (int)$this->mes, (int)$this->dia, (int)$this->ano));
                }
        }
        public function getData( $string = '' )
        {       
                $mes = self::Mes();
                $diaSemana = self::Dia();
                $data = $mes . ' ' . $this->dia.', '.$this->ano;

                return $data;
        }

        private function Mes()
        {
                $Mes = array(
                1=>'Janeiro',
                2=>'Fevereiro',
                3=>'Março',
                4=>'Abril',
                5=>'Maio',
                6=>'Junho',
                7=>'Julho',
                8=>'Agosto',
                9=>'Setembro',
                10=>'Outubro',
                11=>'Novembro',
                12=>'Dezembro'
                );
                
                return $Mes[$this->mes];
                
            
        }

        private function Dia()
        {       
                $Dia = array(
                0=>'Domingo',
                1=>'Segunda',
                2=>'Terça',
                3=>'Quarta',
                4=>'Quinta',
                5=>'Sexta',
                6=>'Sábado'
                );
                
                return $Dia[$this->diaSemana];
        }
}

function limitstring($frase, $qtde_letras = 90)
{
   $p = explode(' ', $frase);
   $c = 0;
   $cortada = '';
 
   foreach($p as $p1){
      if ($c<$qtde_letras && ($c+strlen($p1) <= $qtde_letras)){
         $cortada .= ' '.$p1;
         $c += strlen($p1)+1;
      }else{
         break;
      }
   }
 
   return strlen($cortada) < $qtde_letras ? $cortada.'...' : $cortada;
}

function stringParaBusca($str) {
  //Transformando tudo em minúsculas
  $str = trim(strtolower($str));

  //Tirando espaços extras da string... "tarcila  almeida" ou "tarcila   almeida" viram "tarcila almeida"
  while ( strpos($str,"  ") )
    $str = str_replace("  "," ",$str);
  
  //Agora, vamos trocar os caracteres perigosos "ã,á..." por coisas limpas "a"
  $caracteresPerigosos = array ("Ã","ã","Õ","õ","á","Á","é","É","í","Í","ó","Ó","ú","Ú","ç","Ç","à","À","è","È","ì","Ì","ò","Ò","ù","Ù","ä","Ä","ë","Ë","ï","Ï","ö","Ö","ü","Ü","Â","Ê","Î","Ô","Û","â","ê","î","ô","û","!","?",",","“","”","-","\"","\\","/");
  $caracteresLimpos    = array ("a","a","o","o","a","a","e","e","i","i","o","o","u","u","c","c","a","a","e","e","i","i","o","o","u","u","a","a","e","e","i","i","o","o","u","u","A","E","I","O","U","a","e","i","o","u",".",".",".",".",".",".","." ,"." ,".");
  $str = str_replace($caracteresPerigosos,$caracteresLimpos,$str);
  
  //Agora que não temos mais nenhum acento em nossa string, e estamos com ela toda em "lower",
  //vamos montar a expressão regular para o MySQL
  $caractresSimples = array("a","e","i","o","u","c");
  $caractresEnvelopados = array("[a]","[e]","[i]","[o]","[u]","[c]");
  $str = str_replace($caractresSimples,$caractresEnvelopados,$str);
  $caracteresParaRegExp = array(
    "(a|ã|á|à|ä|â|&atilde;|&aacute;|&agrave;|&auml;|&acirc;|Ã|Á|À|Ä|Â|&Atilde;|&Aacute;|&Agrave;|&Auml;|&Acirc;)",
    "(e|é|è|ë|ê|&eacute;|&egrave;|&euml;|&ecirc;|É|È|Ë|Ê|&Eacute;|&Egrave;|&Euml;|&Ecirc;)",
    "(i|í|ì|ï|î|&iacute;|&igrave;|&iuml;|&icirc;|Í|Ì|Ï|Î|&Iacute;|&Igrave;|&Iuml;|&Icirc;)",
    "(o|õ|ó|ò|ö|ô|&otilde;|&oacute;|&ograve;|&ouml;|&ocirc;|Õ|Ó|Ò|Ö|Ô|&Otilde;|&Oacute;|&Ograve;|&Ouml;|&Ocirc;)",
    "(u|ú|ù|ü|û|&uacute;|&ugrave;|&uuml;|&ucirc;|Ú|Ù|Ü|Û|&Uacute;|&Ugrave;|&Uuml;|&Ucirc;)",
    "(c|ç|Ç|&ccedil;|&Ccedil;)" );
  $str = str_replace($caractresEnvelopados,$caracteresParaRegExp,$str);
  
  //Trocando espaços por .*
  $str = str_replace(" ",".*",$str);
  
  //Retornando a String finalizada!
  return $str;
}


?>