<?php

/**
 * Description of NastaveniaRepository
 *
 * @author Lukacenko
 */
namespace AdminModule\Todo;
use Nette;

class NastaveniaRepository extends Repository {

    // zobrazi meta udaje 
     public function ziskajdata1(){
        // aktualizuje len meta tagy na hlavnej sablone   
        $len_hlavna = true;
        return $this->connection->select('*')->from('meta_tag')->where('meta_is_hlavna=%i', $len_hlavna)->fetch(FALSE);
    }
    // ulozi meta udaje
    public function ulozmeta($values){
        $this->connection->update('meta_tag', get_object_vars($values))->execute();
        return true;
    }
}