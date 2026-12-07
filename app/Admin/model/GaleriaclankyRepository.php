<?php

declare(strict_types=1);

namespace AdminModule\Todo;

class GaleriaclankyRepository extends Repository
{
    // Uloží novú fotografiu do galérie článku
    public function saveNewPage($values, string $url): void
    {
        $stranky = [
            'gallery_nazov' => $values['gallery_nazov'],
            'id_clanku_galeria' => $values['id_clanku_galeria'],
            'url' => $url,
        ];
        $this->connection->begin();
        $this->connection->insert('gallery_clanky', $stranky)->execute();
        $this->connection->commit();
    }

    public function ziskajdata2(): array
    {
        return $this->connection->select('id, nazov')
            ->from('clanky')
            ->fetchPairs('id', 'nazov');
    }

    // Uloží novú kategóriu galérie
    public function ulozGaleriu($values): void
    {
        $hodnoty = [
            'category_name' => $values['nazov_kategorie'],
            'poznamka' => $values['poznamka'],
        ];
        $this->connection->begin();
        $this->connection->insert('gallery_category', $hodnoty)->execute();
        $this->connection->commit();
    }

    // Zobrazí všetky existujúce galérie článkov
    public function zobrazGalerie(): array
    {
        return $this->connection->select('*')
            ->from('gallery_clanky')
            ->join('clanky')->on('gallery_clanky.id_clanku_galeria = clanky.id')
            ->groupBy('gallery_nazov')
            ->fetchAll();
    }

    // Zobrazí fotografie pre úpravu galérie článku
    public function upravaGalerie($values): array
    {
        return $this->connection->select('*')
            ->from('gallery_clanky')
            ->where('id_clanku_galeria=%i', $values)
            ->orderBy('pozicia', 'ASC')
            ->orderBy('id', 'DESC')
            ->fetchAll();
    }

    // Uloží nové poradie fotiek pri presúvaní myšou
    public function zmenPoradieFotiek(array $poradie): void
    {
        $this->connection->begin();
        foreach ($poradie as $pozicia => $id) {
            $this->connection->update('gallery_clanky', ['pozicia' => (int) $pozicia])
                ->where('id=%i', (int) $id)
                ->execute();
        }
        $this->connection->commit();
    }

    // Zobrazí kategórie galérií
    public function zobrazKategorie(): array
    {
        return $this->connection->select('category_name, category_id')
            ->from('gallery_category')
            ->fetchPairs('category_id', 'category_name');
    }

    // Uloží popisy jednotlivých fotiek
    public function upravaPopisov($values): void
    {
        foreach ($values as $h => $k) {
            $galeria_values = [
                'photo_caption' => $k,
            ];
            $this->connection->update('gallery_clanky', $galeria_values)
                ->where('id=%i', (int) $h)
                ->execute();
        }
    }

    // Uloženie novej kategórie pre galérie
    public function ulozenienovejkategorie($values): void
    {
        $zaznamy_kategorie = [
            'category_name' => $values['category_name'],
            'poznamka' => $values['poznamka'],
        ];
        $this->connection->begin();
        $this->connection->insert('gallery_category', $zaznamy_kategorie)->execute();
        $this->connection->commit();
    }

    // Odstráni celú galériu článku z databázy
    public function odstranGaleriu($id): bool
    {
        $this->connection->begin();
        $this->connection->query('DELETE FROM gallery_clanky WHERE id_clanku_galeria = %i', $id);
        $this->connection->commit();
        return true;
    }

    // Odstráni jednu fotku z databázy
    public function odstranFotku($id): bool
    {
        $this->connection->query('DELETE FROM gallery_clanky WHERE id = %i', $id);
        return true;
    }
}
