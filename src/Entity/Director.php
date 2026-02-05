<?php

namespace App\Entity;

use App\Repository\DirectorRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use \Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: DirectorRepository::class)]
class Director
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(['director:read', 'movie:read', 'movie:detail'])]
    #[ORM\Column(length: 50)]
    private ?string $nameDirector = null;

    #[Groups(['director:read', 'movie:read', 'movie:detail'])]
    #[ORM\Column(length: 50)]
    private ?string $firstNameDirector = null;

    #[Groups(['director:read', 'movie:read', 'movie:detail'])]
    #[ORM\Column]
    private ?\DateTimeImmutable $dayOfBirth = null;

    #[Groups(['director:read', 'movie:read', 'movie:detail'])]
    #[ORM\Column(length: 50)]
    private ?string $countryDirector = null;

    /**
     * @var Collection<int, Movie>
     */
    #[ORM\OneToMany(targetEntity: Movie::class, mappedBy: 'director')]
    private Collection $movies;

    public function __construct()
    {
        $this->movies = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNameDirector(): ?string
    {
        return $this->nameDirector;
    }

    public function setNameDirector(string $nameDirector): static
    {
        $this->nameDirector = $nameDirector;

        return $this;
    }

    public function getFirstNameDirector(): ?string
    {
        return $this->firstNameDirector;
    }

    public function setFirstNameDirector(string $firstNameDirector): static
    {
        $this->firstNameDirector = $firstNameDirector;

        return $this;
    }

    public function getDayOfBirth(): ?\DateTimeImmutable
    {
        return $this->dayOfBirth;
    }

    public function setDayOfBirth(\DateTimeImmutable $dayOfBirth): static
    {
        $this->dayOfBirth = $dayOfBirth;

        return $this;
    }

    public function getCountryDirector(): ?string
    {
        return $this->countryDirector;
    }

    public function setCountryDirector(string $countryDirector): static
    {
        $this->countryDirector = $countryDirector;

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
            $movie->setDirector($this);
        }

        return $this;
    }

    public function removeMovie(Movie $movie): static
    {
        if ($this->movies->removeElement($movie)) {
            if ($movie->getDirector() === $this) {
                $movie->setDirector(null);
            }
        }

        return $this;
    }
}
