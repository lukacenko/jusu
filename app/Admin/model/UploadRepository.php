<?php

/**
 * Description of NastaveniaRepository
 *
 * @author Lukacenko
 */

namespace AdminModule\Todo;
use Nette;

class UploadRepository extends Repository {

    // ulozi novo vytvorenu stranku
    public function saveNewPage($values, $url) {
        $values = get_object_vars($values);
        $stranky = array(
            'gallery_nazov' => $values['gallery_nazov'],
            'photo_category' => $values['photo_category'],
            'url' => $url
        );
        $this->connection->begin();
        $this->connection->insert('gallery_photos', $stranky)->execute();
        $this->connection->commit();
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
        return $this->connection->select('*')->from('gallery_photos')->Join('gallery_category')->on('gallery_photos.photo_category = gallery_category.category_id')->groupBy('photo_category')->orderBy('id', 'DESC')->fetchAll();
    }

    // zobrazi informacie pre upravu galerie
    public function upravaGalerie($values) {
        return $this->connection->select('*')->from('gallery_photos')->where('photo_category=%i', $values)->orderBy('id', 'DESC')->fetchAll();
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
            $this->connection->update('gallery_photos', $galeria_values)->where('id=%i', $h)->execute();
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
        $this->connection->query("DELETE FROM gallery_photos WHERE photo_category = %i", $id);
        $this->connection->commit();
        return true;
    }

    // odstrani jednu fotku s databazi
    public function odstranFotku($id) {
        $this->connection->query("DELETE FROM gallery_photos WHERE id = %i", $id);
        return true;
    }

}
