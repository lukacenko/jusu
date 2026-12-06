<?php

declare(strict_types=1);

namespace AdminModule\Todo;

use Dibi\Fluent;

class SpravaRepository extends Repository
{
    /**
     * Vráti Dibi\Fluent pre Contributte DataGrid (stránkuje a filtruje priamo v SQL)
     */
    public function zobrazUzivatelov(): Fluent
    {
        return $this->connection->select('*')->from('user');
    }

    public function zistenieDuplicity($input): bool
    {
        $username = is_object($input) ? $input->getValue() : $input;
        return (bool) $this->connection->select('id')
            ->from('user')
            ->where(['username' => $username])
            ->fetch();
    }

    public function ulozUzivatela($values): bool
    {
        $this->connection->insert('user', (array) $values)->execute();
        return true;
    }

    public function ziskajData($id)
    {
        if (!$id) {
            return null;
        }
        return $this->connection->select('*')
            ->from('user')
            ->where('id = %i', $id)
            ->fetch();
    }

    public function uluzEditovaneData($values): bool
    {
        $data = (array) $values;
        $id = $data['id'];
        unset($data['id']);

        $this->connection->update('user', $data)
            ->where('id = %i', $id)
            ->execute();

        return true;
    }

    public function deleteUser($id): bool
    {
        $this->connection->begin();
        try {
            $this->connection->query('DELETE FROM task WHERE user_id = %i', $id);
            $this->connection->query('DELETE FROM user WHERE id = %i', $id);
            $this->connection->commit();
            return true;
        } catch (\Throwable $e) {
            $this->connection->rollback();
            throw $e;
        }
    }
}
