<?php

namespace AdminModule\Todo;

use Dibi\Connection;
use Nette\SmartObject;

/*
 * Provadi operacie nad databazovou tabulkou
 */
abstract class Repository
{
    use SmartObject;

    // spojenie s databazou
    protected $connection;

    public function __construct(Connection $db)
    {
        $this->connection = $db;
    }

    // zobrazi najnavstevovanejsie clanky
    public function navstevnost_clanky()
    {
        return $this->connection->select('*')->from('clanky')->orderBy('pocitadlo', 'DESC')->limit(7)->fetchAll();
    }
}
