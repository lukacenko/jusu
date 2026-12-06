<?php

namespace AdminModule\Todo;


use Nette\SmartObject;
use Nette\Security\Authenticator as SecurityAuthenticator;
use Nette\Security\IIdentity;
use Nette\Security\SimpleIdentity;
use Nette\Security\AuthenticationException;
use Nette\Utils\Strings;
use Nette\Utils\Random;

class Authenticator implements SecurityAuthenticator
{
    use SmartObject;

    private $users;

    public function __construct(UserRepository $users)
    {
        $this->users = $users;
    }

    public function authenticate(string $username, string $password): IIdentity
    {
        $row = $this->users->findByName($username);

        if (!$row) {
            throw new AuthenticationException('Meno je nesprávne.', self::IDENTITY_NOT_FOUND);
        }

        if ($row->password !== $this->calculateHash($password, $row->password)) {
            throw new AuthenticationException('Heslo je nesprávne.', self::INVALID_CREDENTIAL);
        }

        unset($row->password);
        return new SimpleIdentity($row->id, null, $row->toArray());
    }

    public function setPassword($id, $password): void
    {
        $this->users->findBy(['id' => $id])->update([
            'password' => $this->calculateHash($password),
        ]);
    }

    public static function calculateHash(string $password, ?string $salt = null): string
    {
        if ($password === Strings::upper($password)) {
            $password = Strings::lower($password);
        }
        return crypt($password, $salt ?: '$2a$07$' . Random::generate(22));
    }
}