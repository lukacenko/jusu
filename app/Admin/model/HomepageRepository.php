<?php

namespace AdminModule\Todo;
use Nette;

/**
 * Description of HomepageRepository
 *
 * @author Lukacenko
 */
class HomepageRepository extends Repository {

    // zobrazi 5 najnovsich clankov   
    public function zobraz_najnovsie_clanky() {
        return $this->connection->select('*')->from('clanky')->orderBy('id', 'DESC')->limit(5)->fetchAll();
    }

    // zobrazi 5 najnovsich straniek   
    public function zobraz_najnovsie_stranky() {
        return $this->connection->select('*')->from('stranky')->orderBy('id', 'DESC')->limit(5)->fetchAll();
    }

    // zobrazi 5 najnovsich clankov   
    public function zobraz_autorov() {
        return $this->connection->select('*')->from('user')->orderBy('id', 'DESC')->limit(5)->fetchAll();
    }

    
}
