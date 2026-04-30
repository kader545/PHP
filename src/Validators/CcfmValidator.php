<?php
declare(strict_types=1);

namespace Foncier\Validators;

/**
 * Validateur CCFM — Miroir des contraintes Pydantic Python
 */
class CcfmValidator
{
    private array $errors = [];

    public function validateDemande(array $data): bool
    {
        $this->errors = [];

        // Champs obligatoires
        foreach (['nom_prenom','nip_passeport','date_naissance','adresse',
                  'telephone','localite','lot','parcelle',
                  'superficie_m2','mode_paiement','reference_paiement'] as $field) {
            if (empty($data[$field])) {
                $this->errors[] = "Le champ '$field' est obligatoire";
            }
        }

        // Longueurs minimales
        if (!empty($data['nom_prenom']) && mb_strlen($data['nom_prenom']) < 3) {
            $this->errors[] = "nom_prenom doit faire au moins 3 caractères";
        }
        if (!empty($data['nip_passeport']) && mb_strlen($data['nip_passeport']) < 5) {
            $this->errors[] = "nip_passeport doit faire au moins 5 caractères";
        }
        if (!empty($data['adresse']) && mb_strlen($data['adresse']) < 10) {
            $this->errors[] = "adresse doit faire au moins 10 caractères";
        }

        // Téléphone (8-20 chiffres)
        if (!empty($data['telephone'])) {
            $tel = preg_replace('/[^0-9+]/', '', $data['telephone']);
            if (strlen($tel) < 8 || strlen($tel) > 20) {
                $this->errors[] = "telephone doit avoir entre 8 et 20 chiffres";
            }
        }

        // Superficie > 0
        if (!empty($data['superficie_m2']) && (float)$data['superficie_m2'] <= 0) {
            $this->errors[] = "superficie_m2 doit être > 0";
        }

        // Date de naissance valide
        if (!empty($data['date_naissance'])) {
            $d = \DateTime::createFromFormat('Y-m-d', $data['date_naissance']);
            if (!$d) {
                $this->errors[] = "date_naissance doit être au format YYYY-MM-DD";
            }
        }

        // Mode de paiement
        $modes_valides = ['AIRTEL_MONEY','MOOV_MONEY','BANQUE','TRESOR_PUBLIC'];
        if (!empty($data['mode_paiement']) &&
            !in_array($data['mode_paiement'], $modes_valides, true)) {
            $this->errors[] = "mode_paiement invalide (attendu: " . implode(', ', $modes_valides) . ")";
        }

        return empty($this->errors);
    }

    public function validateFicheConstat(array $data): bool
    {
        $this->errors = [];

        if (empty($data['superficie_mesuree_m2']) || (float)$data['superficie_mesuree_m2'] <= 0) {
            $this->errors[] = "superficie_mesuree_m2 doit être > 0";
        }

        foreach (['gps_mesure_latitude','gps_mesure_longitude'] as $gps) {
            if (!isset($data[$gps]) || $data[$gps] === '') {
                $this->errors[] = "$gps est obligatoire";
            }
        }

        if (!empty($data['gps_mesure_latitude'])) {
            $lat = (float)$data['gps_mesure_latitude'];
            if ($lat < -90 || $lat > 90) {
                $this->errors[] = "gps_mesure_latitude doit être entre -90 et 90";
            }
        }

        if (!empty($data['gps_mesure_longitude'])) {
            $lon = (float)$data['gps_mesure_longitude'];
            if ($lon < -180 || $lon > 180) {
                $this->errors[] = "gps_mesure_longitude doit être entre -180 et 180";
            }
        }

        if (empty($data['decision'])) {
            $this->errors[] = "decision est obligatoire (AUTORISATION ou REFUS)";
        } elseif (!in_array($data['decision'], ['AUTORISATION','REFUS'], true)) {
            $this->errors[] = "decision doit être AUTORISATION ou REFUS";
        }

        if (($data['decision'] ?? '') === 'REFUS' && empty($data['motif_refus'])) {
            $this->errors[] = "motif_refus est obligatoire si décision = REFUS";
        }

        return empty($this->errors);
    }

    public function getErrors(): array { return $this->errors; }
    public function hasErrors(): bool  { return !empty($this->errors); }
}
