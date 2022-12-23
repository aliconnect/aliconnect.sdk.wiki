<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $from = $_POST['from'];
  $to = $_POST['to'];
  $pathinfo = pathinfo($from);
  $from_filename = pathinfo($from, PATHINFO_FILENAME);
  $to_filename = pathinfo($to, PATHINFO_FILENAME);
  $dir = '../';
  rename($dir.$from,$dir.$to);
  foreach (scandir($dir) as $filename) {
    $pathinfo = pathinfo($filename);
    if ($pathinfo['basename'][0] === '.') continue;
    $content = file_get_contents($dir.$filename);
    if (strpos($content, $from_filename) !== false) {
      file_put_contents($dir.$filename, str_replace($from_filename, $to_filename, $content));
      // die($content);
    }
  }
  die($from.'>'.$to);
}
?><script src="https://aliconnect.nl/aliconnect/aliconnect.sdk/src/public/js/aim.js"></script>
<style>
img{
  max-width:300px;
  max-height:300px;
  border: solid 1px gray;
}
input{width:400px;}
</style>
<script>function change(e){
  $().url('files.php').post({ from: e.id, to: e.id = e.id.replace(e.name, e.name = e.value) }).then(console.log);
  console.log(e)
}</script>
<?php
$dir = '../';
foreach (scandir($dir) as $filename) {
  $pathinfo = pathinfo($filename);
  if ($pathinfo['basename'][0] === '.') continue;
  if (!$pathinfo['extension']) continue;
  echo "<div><input name='$pathinfo[filename]' id='$pathinfo[basename]' value='$pathinfo[filename]' onchange=change(this)></div>";
}
die();
