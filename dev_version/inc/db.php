<?php function _query($p_db, $p_query)
{
 return mysql_query($p_query);

 # return mysql_db_query($p_db, $p_query);
}
function _num_fields($p_result)
{
  return mysql_num_fields($p_result);
}
function _num_rows($p_result)
{
  return mysql_num_rows($p_result);
}
function _fetch_object($p_result)
{
  return mysql_fetch_object($p_result);
}
function _field_name($p_result, $p_index)
{
  return mysql_field_name($p_result, $p_index);
}
function _field_len($p_result, $p_index)
{
  return mysql_field_len($p_result, $p_index);
}
function _field_type($p_result, $p_index)
{
  return mysql_field_type($p_result, $p_index);
}
function _data_seek($p_result, $p_index)
{
  return mysql_data_seek($p_result, $p_index);
}
function _close($p_conexao)
{
  return mysql_close($p_conexao);
}
function _incr_date($p_incr, $p_date)
{
  $p_date = _format_date("d/m/Y", $p_date);
  $p_date = date($p_date);
  list($day, $month, $year) = explode("/", $p_date);
  $timestamp = mktime(0, 0, 0, $month, $day+$p_incr, $year);
  $i_array_date = getdate($timestamp);
  return $i_array_date['mday']."/".$i_array_date['mon']."/".$i_array_date['year'];
}

function _format_date($p_format, $p_date)
{
  $hour = 0;
  $minute = 0;
  $second = 0;
  $month = 0;
  $day = 0;
  $year = 0;

  list($i_date, $i_time) = explode(" " ,$p_date);
  if (empty($i_time))
  {
    if (strpos($i_date,":") > 0)
    {
      $i_time = $i_date;
      list($hour, $minute, $second) =  explode(":" ,$i_time);
      list($year, $month, $day) = explode("-" ,date("Y-m-d"));
    }
    else
    {
      if (strpos($i_date,"-") > 0)
      {
        list($year, $month, $day) = explode("-" ,$i_date);
      }
      else
      {
        list($day, $month, $year) =  explode("/" ,$i_date);
      }
    }
  }
  else
  {
    if (strpos($i_date,"-") > 0)
    {
      list($year, $month, $day) = explode("-" ,$i_date);
    }
    else
    {
      list($day, $month, $year) =  explode("/" ,$i_date);
    }
    list($hour, $minute, $second) =  explode(":" ,$i_time);
  }
  $i_mkdatetime = mktime($hour, $minute, $second, $month, $day, $year);
  return date($p_format, $i_mkdatetime);
}

function _semana($p_index)
{
  switch ($p_index)
  {
    case 0:
      $semana = "Domingo";
      break;
    case 1:
      $semana = "Segunda";
      break;
    case 2:
      $semana = "Terça";
      break;
    case 3:
      $semana = "Quarta";
      break;
    case 4:
      $semana = "Quinta";
      break;
    case 5:
      $semana = "Sexta";
      break;
    case 6:
      $semana = "Sabado";
      break;
  }
  return $semana;
}

?>