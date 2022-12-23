<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $from = $_POST['from'];
  $to = $_POST['to'];
  rename($from,$to);
  $dir = '../';
  foreach (scandir($dir) as $filename) {
    $pathinfo = pathinfo($filename);
    if ($pathinfo['basename'][0] === '.') continue;
    $content = file_get_contents($dir.$filename);
    if (strpos($content, $from) !== false) {
      file_put_contents($dir.$filename, str_replace($from, $to, $content));
    }
  }
  die($from.'>'.$to);
}
?><script src="https://aliconnect.nl/aliconnect/aliconnect.sdk/src/public/js/aim.js"></script>
<style>
img{
  max-width:600px;
  max-height:600px;
  border: solid 1px gray;
}
td{vertical-align: top;}
</style>
<script>function change(e){
  $().url('img.php').post({ from: e.id, to: e.id = e.id.replace(e.name, e.name = e.value) }).then(console.log);
  console.log(e)
}</script>
<table>
<?php
$di = new RecursiveDirectoryIterator('.');
foreach (new RecursiveIteratorIterator($di) as $filename => $file) {
  $pathinfo = pathinfo($filename);
  // $basename = str_replace('.\\','',$filename);
  // echo $basename;
  if (!$pathinfo['extension']) continue;
  // $destname = preg_replace('/^src/','dist', $filename);
  // if (preg_match('/__/', $filename)) {
  //   continue;
  // }
  // if (preg_match('/\.js$/', $filename)) {
  //   $no_space_chars = ';|>|<|\*|\?|\+|\-|\&|:|,|!|=|\)|\(|\{|\}|\|';
  //   $content = file_get_contents($filename);
  //   $MTime = date('Y-m-d H:i:s', $file->getMTime());
  //   file_put_contents($destname, "/**\n  Last modified $MTime \n*/\n" . compress_js($content));
  //   echo "$filename $destname" . ' - ' . $file->getSize() . ' bytes' . date('Y-m-d H:i:s', $file->getMTime()) . PHP_EOL;
  // }
  // if (preg_match('/\.css$/', $filename)) {
  //   $no_space_chars = '\{|\}';
  //   $content = file_get_contents($filename);
  //   file_put_contents($destname, compress_css($content));
  // }
  // echo "$filename $destname" . ' - ' . $file->getSize() . ' bytes <br/>' . PHP_EOL;
  // $md .= "- ![$filename]($filename)".PHP_EOL;
  echo "<tr><td><input name='$pathinfo[filename]' id='$pathinfo[basename]' value='$pathinfo[filename]' onchange=change(this)>$pathinfo[extension]</td><td><img src='$filename'></td></tr>";
}
// file_put_contents('Images.md', $md);
die();
