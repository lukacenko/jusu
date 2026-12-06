<?php

/**
 * Description of NastaveniaRepository
 *
 * @author Lukacenko
 */

namespace AdminModule\Todo;
use Nette;

class GaleriaclankyRepository extends Repository {

    // ulozi novo vytvorenu stranku
    public function saveNewPage($values, $url) {
        $values = get_object_vars($values);
        $stranky = array(
            'gallery_nazov' => $values['gallery_nazov'],
            'id_clanku_galeria' => $values['id_clanku_galeria'],
            'url' => $url
        );
        $this->connection->begin();
        $this->connection->insert('gallery_clanky', $stranky)->execute();
        $this->connection->commit();
    }
	
	public function ziskajdata2() {
        return $this->connection->select('id, nazov')->from('clanky')->fetchPairs('id', 'nazov');
    }


    // ulozi novu galeriu 
    public function ulozGaleriu($values) {
        $values = get_object_vars($values);
        $hodnoty = array(
            'category_name' => $values['nazov_kategorie'],
            'poznamka' => $values['poznamka']
        );
        $this->connection->begin();
        $this->connection->insert('gallery_category', $hodnoty)->execute();
        $this->connection->commit();
    }

    // zobrazi vsetky existujuce galerie  
    public function zobrazGalerie() {
        return $this->connection->select('*')->from('gallery_clanky')->Join('clanky')->on('gallery_clanky.id_clanku_galeria = clanky.id')->groupBy('gallery_nazov')->fetchAll();
    }

    // zobrazi informacie pre upravu galerie
	    public function upravaGalerie($values) {
        return $this->connection->select('*')->from('gallery_clanky')->where('id_clanku_galeria=%i', $values)->orderBy('id', 'DESC')->fetchAll();
    }

    // zobrazi kategorie galerii
    public function zobrazKategorie() {
        return $this->connection->select('category_name, category_id')->from('gallery_category')->fetchPairs('category_id', 'category_name');
    }

    // ulozi popisi jednotlivych fotiek
    public function upravaPopisov($values) {
        foreach ($values as $h => $k) {
            $galeria_values = array(
                'photo_caption' => $k
            );
            $this->connection->update('gallery_clanky', $galeria_values)->where('id=%i', $h)->execute();
        }
    }

    // ulozenie novej kategorie pre galerie
    public function ulozenienovejkategorie($values) {
        $zaznamy_kategorie = array(
            'category_name' => $values['category_name'],
            'poznamka' => $values['poznamka']
        );
        $this->connection->begin();
        $this->connection->insert('gallery_category', $zaznamy_kategorie)->execute();
        $this->connection->commit();
    }

    // odstrani galeriu s databazi 
    public function odstranGaleriu($id) {
        $this->connection->begin();
        $this->connection->query("DELETE FROM gallery_clanky WHERE id_clanku_galeria = %i", $id);
        $this->connection->commit();
        return true;
    }

    // odstrani jednu fotku s databazi
    public function odstranFotku($id) {
        $this->connection->query("DELETE FROM gallery_clanky WHERE id = %i", $id);
        return true;
    }

}
