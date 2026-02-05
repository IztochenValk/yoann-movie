<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use \Symfony\Component\Serializer\Attribute\Groups;

#[UniqueEntity(fields: ['emailUser'], message: 'Cet email est déjà utilisé.')]
#[ORM\Entity(repositoryClass: UserRepository::class)]
class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(['user:read', 'movie:detail'])]
    #[ORM\Column(length: 50)]
    private string $nameUser;

    #[Groups(['user:read', 'movie:detail'])]
    #[ORM\Column(length: 50)]
    private string $firstNameUser;

    #[Groups(['user:read', 'movie:detail'])]
    #[ORM\Column(length: 180, unique: true)]
    private string $emailUser;

    #[ORM\Column(length: 255)]
    private string $passwordUser;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    /**
     * @var Collection<int, Movie>
     */
    #[ORM\ManyToMany(targetEntity: Movie::class, inversedBy: 'users')]
    #[ORM\JoinTable(name: 'movie_user')]
    private Collection $movies;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->movies = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNameUser(): string
    {
        return $this->nameUser;
    }

    public function setNameUser(string $nameUser): static
    {
        $this->nameUser = $nameUser;
        return $this;
    }

    public function getFirstNameUser(): string
    {
        return $this->firstNameUser;
    }

    public function setFirstNameUser(string $firstNameUser): static
    {
        $this->firstNameUser = $firstNameUser;
        return $this;
    }

    public function getEmailUser(): string
    {
        return $this->emailUser;
    }

    public function setEmailUser(string $emailUser): static
    {
        $this->emailUser = $emailUser;
        return $this;
    }

    public function getPasswordUser(): string
    {
        return $this->passwordUser;
    }

    public function setPasswordUser(string $passwordUser): static
    {
        $this->passwordUser = $passwordUser;
        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    /**
     * @return Collection<int, Movie>
     */
    public function getMovies(): Collection
    {
        return $this->movies;
    }

    public function addMovie(Movie $movie): static
    {
        if (!$this->movies->contains($movie)) {
            $this->movies->add($movie);
        }

        return $this;
    }

    public function removeMovie(Movie $movie): static
    {
        $this->movies->removeElement($movie);

        return $this;
    }

    public function addMovies(iterable $movies): static
    {
        foreach ($movies as $movie) {
            $this->addMovie($movie);
        }

        return $this;
    }
}
