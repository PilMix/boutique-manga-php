<?php

namespace App\Manga\Modele\DataObject;

class Utilisateur extends AbstractDataObject {
    private string $login;
    private string $nom;
    private string $prenom;
    private string $email;
    private string $mdpHache;
    private bool $emailAValider;
    private ?string $nonce;
    private bool $estAdmin;

    public function __construct(
        string $login,
        string $nom,
        string $prenom,
        string $email,
        string $mdpHache,
        bool $emailAValider,
        ?string $nonce,
        bool $estAdmin
    ) {
        $this->login = $login;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->mdpHache = $mdpHache;
        $this->emailAValider = $emailAValider;
        $this->nonce = $nonce;
        $this->estAdmin = $estAdmin;
    }

    public function getLogin(): string { return $this->login; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): string { return $this->prenom; }
    public function getEmail(): string { return $this->email; }
    public function getMdpHache(): string { return $this->mdpHache; }
    public function getEmailAValider(): bool { return $this->emailAValider; }
    public function getNonce(): ?string { return $this->nonce; }
    public function getEstAdmin(): bool { return $this->estAdmin; }

    public function setEstAdmin(bool $estAdmin): void { $this->estAdmin = $estAdmin; }
    public function setEmailAValider(bool $emailAValider): void { $this->emailAValider = $emailAValider; }
    public function setNonce(?string $nonce): void { $this->nonce = $nonce; }
}