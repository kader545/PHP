<?php
declare(strict_types=1);

namespace Foncier\DTOs\CcfmV3;

/** DTO FONCIER+ — FicheConstatV3In (module: ccfm_v3) */
final class FicheConstatV3In
{
    public function __construct(
    public readonly float $superficie_mesuree_m2,
    public readonly ?mixed $gps_mesure_latitude = null,
    public readonly ?mixed $gps_mesure_longitude = null,
    public readonly ?mixed $concordance_gps = null,
    public readonly ?bool $jo_publie = null,
    public readonly ?mixed $arrete_numero = null,
    public readonly ?mixed $arrete_autorite = null,
    public readonly ?mixed $titre_foncier_numero = null,
    public readonly ?mixed $titre_authentique = null,
    public readonly string $decision,
    public readonly ?mixed $motif_refus = null,
    public readonly ?mixed $observations = null,
    public readonly string $topographe_nom,
    public readonly ?array $photos_urls = null,
    ) {
        if ($this->superficie_mesuree_m2 !== null && $this->superficie_mesuree_m2 <= 0) throw new \InvalidArgumentException('superficie_mesuree_m2 > 0 requis');
        if (strlen((string)$this->decision) < 1) throw new \InvalidArgumentException('decision min 1 car');
        if (strlen((string)$this->topographe_nom) < 3) throw new \InvalidArgumentException('topographe_nom min 3 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            superficie_mesuree_m2: $data['superficie_mesuree_m2'] ?? null,
            gps_mesure_latitude: $data['gps_mesure_latitude'] ?? null,
            gps_mesure_longitude: $data['gps_mesure_longitude'] ?? null,
            concordance_gps: $data['concordance_gps'] ?? null,
            jo_publie: $data['jo_publie'] ?? null,
            arrete_numero: $data['arrete_numero'] ?? null,
            arrete_autorite: $data['arrete_autorite'] ?? null,
            titre_foncier_numero: $data['titre_foncier_numero'] ?? null,
            titre_authentique: $data['titre_authentique'] ?? null,
            decision: $data['decision'] ?? null,
            motif_refus: $data['motif_refus'] ?? null,
            observations: $data['observations'] ?? null,
            topographe_nom: $data['topographe_nom'] ?? null,
            photos_urls: $data['photos_urls'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
