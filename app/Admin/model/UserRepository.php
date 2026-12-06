<?php

namespace AdminModule\Todo;
use Nette;

class UserRepository extends Repository {

    // zista udaje o uzivatelovy
    public function findByName($username) {
        return $this->connection->select('*')->from('user')->where('username = %s', $username)->fetch();
    }

}
