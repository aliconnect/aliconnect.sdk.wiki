<?php
$config = yaml_parse_file($_SERVER['DOCUMENT_ROOT'].'/../config/aliconnect.nl.secret.yaml');
if ($config['password'] !== $_GET['password']) die('{}');
echo json_encode($config);
