<?php

declare(strict_types=1);

namespace App\Model;
use Nette;


class GaleriaRepository extends Repository {

   
    public function upravaGalerie($values) {
        return $this->connection->select('*')->from('gallery_photos')->where('photo_category=%i', $values)->orderBy('pozicia', 'ASC')->fetchAll();
    }

    public function zobrazGalerie() {
        return  $this->connection->select('*')->from('gallery_photos')->Join('gallery_category')->on('gallery_photos.photo_category = gallery_category.category_id')->groupBy('photo_category')->orderBy('id', 'DESC')->fetchAll();
        }
}