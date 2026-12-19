<?php
  header('Content-Type: text/plain; charset=UTF-8');
  $url = $_POST['request'];
  $dbname = $_POST['dbname'];


  $dom = new DOMDocument('1.0', 'UTF-8');
  $html = file_get_contents($url);
  $htmls = file_get_contents($url);
  $html = mb_convert_encoding($html, "HTML-ENTITIES", 'auto');
  @$dom->loadHTML($html);
  $xpath = new DOMXpath($dom);
  $titley = $xpath->query("//title")->item(0)->nodeValue;
  echo $titley;



  $datex = date('Y年m月d日 H時i分s秒');
  $url = $_POST['request'];

//  $db = new SQLite3('db.sqlite3');
  $db = new SQLite3($dbname);

  $db->exec('CREATE TABLE IF NOT EXISTS entries(id INTEGER PRIMARY KEY AUTOINCREMENT, datex TEXT, url TEXT,titley TEXT,htmls TEXT)');

  $stmt = $db->prepare('INSERT INTO entries VALUES(NULL, :datex, :url, :titley, :htmls)');
  $stmt->bindValue(':datex', $datex, SQLITE3_TEXT);
  $stmt->bindValue(':url', "<a href=\"".$url."\" target=\"_blank\">"."元ネタ==>"."</a>", SQLITE3_TEXT);
  $stmt->bindValue(':titley', $titley, SQLITE3_TEXT);
  $stmt->bindValue(':htmls', $htmls, SQLITE3_TEXT);
  $stmt->execute();

  $msg="DBに書き込みました";
  echo  $msg;
