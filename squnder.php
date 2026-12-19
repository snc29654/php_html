<?php
  $dbname = $_POST['dbname'];
  header('Content-Type: text/plain; charset=UTF-8');

  $db = new SQLite3($dbname);

  $result = $db->query('SELECT * FROM entries');
  while ($row = $result->fetchArray()) {
//print_r("<p><input id=\"select1\" value=\"選択\" type=\"submit\" />");
//print_r("<textarea name=\"delno\" id=\"delno\" cols=\"10\" rows=\"1\">".$row['id']."</textarea></p>");

print_r("<input type=\"button\" value=\"id選択\" onclick=\"deleteText(".$row['id'].");\">");




    print_r($row['id']);
    print_r("   ");
    print_r($row['datex']);
    print_r("   ");
    print_r($row['titley']);
    print_r("   ");
    print_r($row['url']);
    print_r("   ");
    print_r("<br>");
    print_r("<br>");
    //print_r($row['htmls']);
    //print_r("   ");
    //print_r(mb_substr($row['body'],0, 30, "UTF-8"));

    $kai="\n";
    print_r($kai);
  }


