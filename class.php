<?php
abstract class Categoria{
    abstract public function getMyCategory();
}

class Attualita extends Categoria{
    public function getMyCategory(){
        echo "Attualita' \n";
    }
}

class Sport extends Categoria{
    public function getMyCategory(){
        echo "Sport \n";
    }
}
class Gossip extends Categoria{
    public function getMyCategory(){
        echo "Gossip \n";
    }
}
class Storia extends Categoria{
    public function getMyCategory(){
        echo "Storia \n";
    }
}

$storia = new Storia();
$storia->getMyCategory();