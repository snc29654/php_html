<?php
  header('Content-Type: text/plain; charset=UTF-8');
  $dbname = $_POST['dbname'];
  $db = new SQLite3($dbname);


  $result = $db->query('SELECT * FROM entries');
  while ($row = $result->fetchArray()) {
    print_r($row['id']);
    print_r("   ");
    print_r($row['datex']);
    print_r("   ");
    print_r($row['titley']);
    print_r("   ");
    //print_r($row['htmls']);
    //print_r("   ");
    //print_r(mb_substr($row['body'],0, 30, "UTF-8"));

    $kai="\n";
    print_r($kai);
  }


