<?php

declare(strict_types=1);

namespace App\Model;
use Nette;

class HomepageRepository extends Repository {

    public function dajClanky($id,$off,$limit) {
        $zobraz = 1;
        return $this->connection->select('*')->from('clanky')->orderBy('id', 'DESC')->where('viditelnost=%i', $zobraz)->limit($limit)->offset($off)->fetchAll();
    }

    public function zobraz_kategorie(): array {
        return $this->connection->select('*')->from('hash')->orderBy('hash_id', 'DESC')->fetchAll();
    }
	

	    public function findIncomplete($id)
    {
        $zobraz = 1;
        return $this->connection->select('*')->from('clanky')->where('viditelnost=%i', $zobraz)->fetchAll();
    }



}