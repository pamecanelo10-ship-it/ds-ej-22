<?php
require_once 'modelo/alumno.php';
require_once 'modelo/curso.php';

$a= new Alumno ();
$a-> Nombre= 'Pamela';
$a-> Apellido= 'Canelo';
$a-> Documento= '41057338';

$a1= new Alumno ();
$a1-> Nombre= 'Franco';
$a1-> Apellido= 'perez';
$a1-> Documento= '41057555';


$a2= new Alumno ();
$a2-> Nombre= 'Carlos';
$a2-> Apellido= 'Ordoñez';
$a2-> Documento= '42057338';


$c= new Curso ();

$c-> NombreCurso ='Desarrollo';
$c-> Horas ='2hs';
$c->Alumnos []=$a;
$c->Alumnos []=$a1;
$c->Alumnos []=$a2;

$c-> MostrarCurso();


