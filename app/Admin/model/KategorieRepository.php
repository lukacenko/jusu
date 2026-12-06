<?php

namespace AdminModule\Todo;

use Nette\Utils\Paginator;
use Nette;

class KategorieRepository extends Repository {

    // zobrazi clanky - podmienky admin vidi vsetky, uzivatel len svoje
    public function zobraz_clanky() {
            return $this->connection->select('hash_id,hash_nazov')->from('hash')->orderBy('hash_id', 'DESC')->fetchAll();
    }
    // ziska data pre konkretny clanok
    public function ziskajdata1($id) {
        return $this->connection->select('*')->from('hash')->where('hash_id=%i', $id)->fetch(FALSE);
    }

    // odstrani clanok
    public function deleteKategoria($id) {
        $this->connection->begin();
        $this->connection->query("DELETE FROM hash WHERE hash_id = %i", $id);
        $this->connection->commit();
        return true;
    }

    // ulozi editovany clanok
    public function editsave($data) {
        $values = get_object_vars($data);
        $id = $values['hash_id'];
        $this->connection->update('hash', $values)->where('hash_id=%i', $id)->execute();
        return true;
    }

    // ulozi novy clanok
    public function saveKategoria($values) {
        $this->connection->insert('hash', get_object_vars($values))->execute();
        return true;
    }

}
