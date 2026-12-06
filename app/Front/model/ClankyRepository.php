<?php

declare(strict_types=1);

namespace App\Model;
use Nette;


class ClankyRepository extends Repository{

    public function dajClanky($id,$off,$limit) {
        $zobraz = 1;
        
        return $this->connection->select('*')->from('clanky')->orderBy('id', 'DESC')->where('id_kat=%i', $id)->where('viditelnost=%i', $zobraz)->limit($limit)->offset($off)->fetchAll();
    }
    public function zobrazclanokdetail($id) {
    	
    	$pocitadlo = $this->connection->select('pocitadlo')->from('clanky')->where('id=%i', $id)->fetch();
		if($pocitadlo['pocitadlo'] > 0){
    	$pridaj = $pocitadlo['pocitadlo'] + 1;
		}else{
			$pridaj = 1;
		}
    	$values = array(
    			'pocitadlo' => $pridaj 
    			);
		$this->connection->update('clanky', $values)->where('id=%i', $id)->execute();
    	return $this->connection->select('*')->from('clanky')->where('id=%i', $id)->fetchAll();
    }
    
    public function zobraz_meta_key(): array{
        return $this->connection->select('meta_autor_kluce')->from('meta_tag')->fetchAll();
    }

	
    public function zobraz_hash($id) {
        return $this->connection->select('*')->from('clanky')->where('hash_id=%i', $id)->fetchAll();
    }

    public function getStranka($id) {
        return $this->connection->select('text')->from('stranky')->where('id_kat=%i', $id)->fetchSingle();
    }


    public function getStrankanazov($id) {
        return $this->connection->select('nazov')->from('stranky')->where('id_kat=%i', $id)->fetchAll();
    }

    public function test($id) {
        return $this->connection->select('*')->from('clanky')->where('id_kat=%i', $id)->fetchAll();
    }
    public function upravaGalerie($values) {
        return $this->connection->select('*')->from('gallery_clanky')->where('id_clanku_galeria=%i', $values)->orderBy('pozicia', 'ASC')->fetchAll();
    }
    
    
    public function findIncomplete($id)
    {
        $zobraz = 1;
        return $this->connection->select('*')->from('clanky')->where('id_kat=%i', $id)->where('viditelnost=%i', $zobraz)->fetchAll();
    }

}