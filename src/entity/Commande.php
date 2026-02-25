<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity]
class Commande
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $date = null;

    #[ORM\OneToMany(mappedBy: 'commande', targetEntity: Achat::class, cascade: ['persist'])]
    private Collection $achats;

    public function __construct()
    {
        $this->achats = new ArrayCollection();
        $this->date = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getDate(): ?\DateTimeImmutable { return $this->date; }

    public function getAchats(): Collection { return $this->achats; }

    public function addAchat(Achat $achat): self
    {
        $this->achats[] = $achat;
        $achat->setCommande($this);
        return $this;
    }
}