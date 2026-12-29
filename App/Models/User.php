<?php

namespace App\Models;

use Framework\Core\IIdentity;
use Framework\Core\Model;

class User extends Model implements IIdentity
{
    protected ?int $id = null;
    protected ?string $login = null;
    protected ?string $email = null;
    protected ?string $password = null;
    protected ?string $role = 'user';
    protected ?string $full_name = null;
    protected ?string $phone = null;
    protected ?string $street = null;
    protected ?string $city = null;
    protected ?string $zip = null;
    protected ?string $country = 'Slovensko';
    protected ?string $company_info = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->login;
    }

    public function setLogin(?string $login): void
    {
        $this->login = $login;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): void
    {
        $this->password = $password;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(?string $role): void
    {
        $this->role = $role;
    }

    public function getFullName(): ?string
    {
        return $this->full_name;
    }

    public function setFullName(?string $fullName): self
    {
        $fullName = $fullName === null ? null : trim($fullName);
        $this->full_name = $fullName === '' ? null : $fullName;
        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): self
    {
        $phone = $phone === null ? null : trim($phone);
        $this->phone = $phone === '' ? null : $phone;
        return $this;
    }

    public function getStreet(): ?string
    {
        return $this->street;
    }

    public function setStreet(?string $street): self
    {
        $street = $street === null ? null : trim($street);
        $this->street = $street === '' ? null : $street;
        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): self
    {
        $city = $city === null ? null : trim($city);
        $this->city = $city === '' ? null : $city;
        return $this;
    }

    public function getZip(): ?string
    {
        return $this->zip;
    }

    public function setZip(?string $zip): self
    {
        $zip = $zip === null ? null : trim($zip);
        $this->zip = $zip === '' ? null : $zip;
        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): self
    {
        $country = $country === null ? null : trim($country);
        $this->country = $country === '' ? null : $country;
        return $this;
    }

    public function getCompanyInfo(): ?string
    {
        return $this->company_info;
    }

    public function setCompanyInfo(?string $companyInfo): self
    {
        $companyInfo = $companyInfo === null ? null : trim($companyInfo);
        $this->company_info = $companyInfo === '' ? null : $companyInfo;
        return $this;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    
    public function getName(): string
    {
        if ($this->full_name !== null && trim($this->full_name) !== '') {
            return $this->full_name;
        }

        return $this->login ?? '';
    }
}