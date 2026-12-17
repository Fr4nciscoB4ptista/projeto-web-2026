<?php
$ficheiro = __DIR__ . '/cinestream.sqlite';
$bd = new PDO('sqlite:' . $ficheiro);
$bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$bd->exec('PRAGMA foreign_keys = ON');
