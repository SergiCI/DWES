<?php
class Libro{
    public string $titulo;
    public string $autor;
    public int $ISBN;
    public string $genero;
    public string $precio;

    function setTitulo($titulo){
        $this->titulo=$titulo;
    }
    function seAutor($autor){
        $this->autor=$autor;
    }
    function setISBN($ISBN){
        $this->ISBN=$ISBN;
    }
    function setGenero($genero){
        $this->genero=$genero;
    }
    function setPrecio($precio){
        $this->precio=$precio;
    }

    function getTitulo(){
    echo $this->$titulo;
    }
    function getAutor(){
    echo $this->$autor;
    }
    function getISBN(){
    echo $this->$ISBN;
    }
    function getGenero(){
    echo $this->$genero;
    }
    function getPrecio(){
    echo $this->$precio;
    }
    public function __construct($titulo, $autor, $ISBN, $genero, $precio) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->ISBN = $ISBN;
        $this->genero = $genero;
        $this->precio= $precio;
    }

    public function __destruct() {}

    function saludar(){
        echo "Hola";
    }    
}
$libro = new Libro("Jurassic Park", "Steven Spielberg", 12324455, "Ficción", 20);
?>