<?php

/**
 * Description of NastaveniaRepository
 *
 * @author Lukacenko
 */

namespace AdminModule\Todo;
use Nette;

class UploadRepository extends Repository {

    public function saveNewPage($values, $url) {
        if (is_object($values)) {
            $values = (array) $values;
        }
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
        return $this->connection->select('*')
            ->from('gallery_photos')
            ->Join('gallery_category')->on('gallery_photos.photo_category = gallery_category.category_id')
            ->groupBy('photo_category')
            ->orderBy('id', 'DESC')
            ->fetchAll();
    }

    // zobrazi informacie pre upravu galerie (zoradené podľa uloženej pozície)
    public function upravaGalerie($values) {
        return $this->connection->select('*')
            ->from('gallery_photos')
            ->where('photo_category=%i', $values)
            ->orderBy('pozicia', 'ASC')
            ->orderBy('id', 'DESC')
            ->fetchAll();
    }

    // ulozi nove poradie fotiek pri presuvani mysou
    public function zmenPoradieFotiek(array $poradie): void {
        $this->connection->begin();
        foreach ($poradie as $pozicia => $id) {
            $this->connection->update('gallery_photos', ['pozicia' => (int) $pozicia])
                ->where('id=%i', (int) $id)
                ->execute();
        }
        $this->connection->commit();
    }

    // zobrazi kategorie galerii
    public function zobrazKategorie() {
        return $this->connection->select('category_name, category_id')
            ->from('gallery_category')
            ->fetchPairs('category_id', 'category_name');
    }

    // ulozi popisy jednotlivych fotiek
    public function upravaPopisov($values) {
        foreach ($values as $h => $k) {
            $galeria_values = array(
                'photo_caption' => $k
            );
            $this->connection->update('gallery_photos', $galeria_values)
                ->where('id=%i', $h)
                ->execute();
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

    // odstrani galeriu z databazy 
    public function odstranGaleriu($id) {
        $this->connection->begin();
        $this->connection->query("DELETE FROM gallery_photos WHERE photo_category = %i", $id);
        $this->connection->commit();
        return true;
    }

    // odstrani jednu fotku z databazy
    public function odstranFotku($id) {
        $this->connection->query("DELETE FROM gallery_photos WHERE id = %i", $id);
        return true;
    }

}
