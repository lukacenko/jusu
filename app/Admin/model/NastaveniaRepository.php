<?php

declare(strict_types=1);

namespace AdminModule\Todo;

class NastaveniaRepository extends Repository
{
    // Zobrazí meta údaje pre hlavnú šablónu
    public function ziskajData1()
    {
        return $this->connection->select('*')
            ->from('meta_tag')
            ->where('meta_is_hlavna=%i', 1)
            ->fetch();
    }

    // Uloží meta údaje (ak riadok ešte neexistuje, vytvorí ho)
    public function ulozmeta($values): bool
    {
        $data = [
            'meta_autor_kluce' => $values['meta_autor_kluce'],
            'meta_autor'       => $values['meta_autor'],
            'meta_description' => $values['meta_description'],
            'meta_is_hlavna'   => 1,
        ];

        $existuje = $this->ziskajData1();

        if ($existuje) {
            $this->connection->update('meta_tag', $data)
                ->where('meta_is_hlavna=%i', 1)
                ->execute();
        } else {
            $this->connection->insert('meta_tag', $data)
                ->execute();
        }

        return true;
    }
}
