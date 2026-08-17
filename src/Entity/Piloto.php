<?php

namespace App\Entity;

use App\Repository\PilotoRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PilotoRepository::class)]
class Piloto
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'O nome é obrigatório.')]
    private ?string $nome = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'A nacionalidade é obrigatória.')]
    private ?string $nacionalidade = null;

    #[ORM\Column(nullable: true)]
    #[Assert\Positive(message: 'A idade deve ser maior que 0.')]
    private ?int $idade = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $foto = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'O número do carro é obrigatório.')]
    #[Assert\Positive(message: 'O número do carro deve ser maior que 0.')]
    private ?int $numeroCarro = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'A categoria é obrigatória.')]
    private ?string $categoria = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'A equipa é obrigatória.')]
    private ?string $equipa = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Os pontos são obrigatórios.')]
    #[Assert\PositiveOrZero(message: 'Os pontos não podem ser negativos.')]
    private ?int $pontos = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'O estado (ativo/inativo) é obrigatório.')]
    private ?bool $ativo = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNome(): ?string
    {
        return $this->nome;
    }

    public function setNome(string $nome): static
    {
        $this->nome = $nome;

        return $this;
    }

    public function getNacionalidade(): ?string
    {
        return $this->nacionalidade;
    }

    public function setNacionalidade(string $nacionalidade): static
    {
        $this->nacionalidade = $nacionalidade;

        return $this;
    }

    public function getIdade(): ?int
    {
        return $this->idade;
    }

    public function setIdade(?int $idade): static
    {
        $this->idade = $idade;

        return $this;
    }

    public function getFoto(): ?string
    {
        return $this->foto;
    }

    public function setFoto(?string $foto): static
    {
        $this->foto = $foto;

        return $this;
    }

    public function getNumeroCarro(): ?int
    {
        return $this->numeroCarro;
    }

    public function setNumeroCarro(int $numeroCarro): static
    {
        $this->numeroCarro = $numeroCarro;

        return $this;
    }

    public function getCategoria(): ?string
    {
        return $this->categoria;
    }

    public function setCategoria(string $categoria): static
    {
        $this->categoria = $categoria;

        return $this;
    }

    public function getEquipa(): ?string
    {
        return $this->equipa;
    }

    public function setEquipa(string $equipa): static
    {
        $this->equipa = $equipa;

        return $this;
    }

    public function getPontos(): ?int
    {
        return $this->pontos;
    }

    public function setPontos(int $pontos): static
    {
        $this->pontos = $pontos;

        return $this;
    }

    public function isAtivo(): ?bool
    {
        return $this->ativo;
    }

    public function setAtivo(bool $ativo): static
    {
        $this->ativo = $ativo;

        return $this;
    }
}
