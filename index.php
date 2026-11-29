<?php
require_once 'class.php';
class Post {
    public $titolo;
    public $categoria;
    public $tag;
    public function __construct($_titolo, Categoria $_categoria, $_tag){
        $this->titolo = $_titolo;
        $this->categoria = $_categoria;
        $this->tag = $_tag;
    }
    public function showPost(){
        echo "Titolo: $this->titolo, categoria: ";
        $this->categoria->getMyCategory();
        echo "Tag: $this->tag.\n";
    }
}

$post1 = new Post('Gatti', new Sport, 'Gatti sportivi');
$post1->showPost();
