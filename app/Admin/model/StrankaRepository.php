<?php

declare(strict_types=1);

namespace AdminModule\Todo;

/**
 * Description of StrankaRepository
 *
 * @author Lukacenko
 */
class StrankaRepository extends Repository
{
    // Zobrazí stránky vrátane názvu kategórie (cez JOIN pre Dibi)
    public function zobrazStranky(): array
    {
        return $this->connection->select('stranky.*, kategoria.kategoria AS kategoria_nazov')
            ->from('stranky')
            ->leftJoin('kategoria')->on('stranky.id_kat = kategoria.id_kat')
            ->orderBy('stranky.menu_order', 'DESC')
            ->limit(20)
            ->fetchAll();
    }

    // Načíta zoznam kategórií pre select box vo formáte [id_kat => nazov]
    public function ziskajKategorie(): array
    {
        return $this->connection->select('id_kat, kategoria')
            ->from('kategoria')
            ->orderBy('kategoria', 'ASC')
            ->fetchPairs('id_kat', 'kategoria');
    }

    // Pridá novú stránku s vybraným ID kategórie zo selectu
    public function pridajStranku(object $values): bool
    {
        $data = get_object_vars($values);

        $stranky = [
            'nazov' => $data['nazov'],
            'text' => $data['text'],
            'autor' => $data['autor'],
            'viditelnost' => (int) $data['viditelnost'],
            'id_kat' => (int) $data['id_kat'],
        ];
        $this->connection->insert('stranky', $stranky)->execute();
        return true;
    }

    // Získa dáta pre editáciu stránky
    public function ziskaj_data(int $id)
    {
        return $this->connection->select('*')
            ->from('stranky')
            ->where('id = %i', $id)
            ->fetch();
    }

    // Uloží editovanú stránku
    public function editsave(object $values): bool
    {
        $data = get_object_vars($values);
        $id = (int) $data['id'];
        $data['id_kat'] = (int) $data['id_kat'];
        $data['viditelnost'] = (int) $data['viditelnost'];
        unset($data['id']);

        $this->connection->update('stranky', $data)
            ->where('id = %i', $id)
            ->execute();
        return true;
    }

    // Odstráni zvolenú stránku
    public function deleteStranka(int $id): bool
    {
        $this->connection->query('DELETE FROM stranky WHERE id = %i', $id);
        return true;
    }

    // Zobrazí stránky pre sekciu menu
    public function zobraz_menu_usporiadane(): array
    {
        return $this->connection->select('*')->from('stranky')->orderBy('menu_order', 'DESC')->fetchAll();
    }
}
