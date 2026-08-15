<?php

header("Content-Type: application/json");
require_once 'modelo/persona.php';

$resp = [];

$p1= new Persona;
$p1-> Id= '1';
$p1-> Nombre= 'Juan';
$p1-> Apellido= 'Perez';
$p1-> Edad= '25';

$p2= new Persona;
$p2-> Id= '2';
$p2-> Nombre= 'Ana';
$p2-> Apellido= 'Gomez';
$p2-> Edad= '31';

$p3= new Persona;
$p3-> Id= '3';
$p3-> Nombre= 'Pedro';
$p3-> Apellido= 'Lopez';
$p3-> Edad= '19';

$resp[]=$p1;
$resp[]=$p2;
$resp[]=$p3;

echo json_encode($resp);