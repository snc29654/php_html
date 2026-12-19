<?php
  header('Content-Type: text/plain; charset=UTF-8');
  $dbname = $_POST['dbname'];
  $db = new SQLite3($dbname);


  $srch = $_POST['srch'];
  $string_srch = (string)$srch;

  //$string_srch="大雨";
$keyword = 'テスト';
//$stmt = $db->prepare('SELECT * FROM entries WHERE titley LIKE :string_srch');
$stmt = $db->prepare('SELECT * FROM entries WHERE htmls LIKE :string_srch');
$stmt->bindValue(':string_srch', '%' . $string_srch . '%', SQLITE3_TEXT);
$result = $stmt->execute();

//  while ($row = $result->fetchArray()) {
//    print_r($row['id']);
//    print_r("   ");
//    print_r($row['titley']);
//    print_r("   ");
//
//    $kai="\n";
//    print_r($kai);
//  }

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
    //print_r($row['htmls']);
    //print_r("   ");
    //print_r(mb_substr($row['body'],0, 30, "UTF-8"));

    $kai="\n";
    print_r($kai);
  }


//while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
//    echo $row['id'] . ': ' . htmlspecialchars($row['body'], ENT_QUOTES, 'UTF-8') . PHP_EOL;
//}

