<?php

namespace AdminModule\Todo;

use Nette\Utils\Paginator;
use Nette;

class ClankyRepository extends Repository {

    // zobrazi clanky - podmienky admin vidi vsetky, uzivatel len svoje
    public function zobraz_clanky($id, $name) {
        $podm_opravnenie = $this->connection->select('opravnenie')->from('user')->where('id=%i', $id)->fetchAll();
        $test = (string) ($podm_opravnenie[0]['opravnenie']);
        if ($test == 'sefredaktor' || $test == 'admin') {
            return $this->connection->select('id,nazov,cas,autor,hash_nazov,viditelnost,text,sekcia,kategoria')->from('clanky')
                            ->Join('kategoria')->on('clanky.id_kat=kategoria.id_kat')->orderBy('id', 'DESC')
							->Join('hash')->on('clanky.hash_id=hash.hash_id')->orderBy('id', 'DESC')->fetchAll();
        } else {
            return $this->connection->select('id,nazov,cas,autor,hash_nazov,viditelnost,text,sekcia,kategoria')->from('clanky')->where("autor='$name'")
                            ->Join('kategoria')->on('clanky.id_kat=kategoria.id_kat')->orderBy('id', 'DESC')
							->Join('hash')->on('clanky.hash_id=hash.hash_id')->orderBy('id', 'DESC')->fetchAll();
        }
    }
	// ziskaj galerie konkretnej stranky
    public function zobrazGalerie($id) {
        return $this->connection->select('*')->from('gallery_clanky')->Join('clanky')->on('gallery_clanky.id_clanku_galeria = clanky.id')->where('id_clanku_galeria=%i', $id)->groupBy('gallery_nazov')->fetchAll();
    }

    // ziska data pre konkretny clanok
    public function ziskajdata1($id) {
        return $this->connection->select('*')->from('clanky')->where('id=%i', $id)->fetch(FALSE);
    }

    
    // odstrani clanok
    public function deleteClanok($id) {
        $this->connection->begin();
        $this->connection->query("DELETE FROM clanky WHERE id = %i", $id);
        $this->connection->commit();
        return true;
    }

    // ulozi editovany clanok
    public function editsave($data) {
        $values = get_object_vars($data);
        $id = $values['id'];
        unset($values['id']);
        $this->connection->update('clanky', $values)->where('id=%i', $id)->execute();
        return true;
    }

    // ulozi novy clanok
    public function saveNewPage($values) {
        $this->connection->insert('clanky', get_object_vars($values))->execute();
        return true;
    }

	// ziska dapa pre pridanie noveho clanku, kategorie kam bude clanok patrit
    public function ziskajdata2() {
        return $this->connection->select('id_kat, kategoria')->from('kategoria')->fetchPairs('id_kat', 'kategoria');
    }


	// ziska dapa pre pridanie noveho clanku, hash kam bude clanok patrit
    public function ziskajdata_hash() {

        return $this->connection->select('hash_id, hash_nazov')->from('hash')->fetchPairs('hash_id', 'hash_nazov');

    }

}
