<?php
declare(strict_types=1);

namespace Foncier\Validators;

class NotaireValidator
{
    private array $errors = [];

    public function validateMutation(array $data): bool
    {
        $this->errors = [];

        foreach (['parcelle_id','vendeur_id','acheteur_id','nus_ccfm'] as $field) {
            if (empty($data[$field])) {
                $this->errors[] = "Le champ '$field' est obligatoire";
            }
        }

        if (!empty($data['montant_fcfa']) && (float)$data['montant_fcfa'] < 0) {
            $this->errors[] = "montant_fcfa doit être >= 0";
        }

        // Vérification format NUS
        if (!empty($data['nus_ccfm']) &&
            !preg_match('/^NUS-\d{4}-\d{5}$/', $data['nus_ccfm'])) {
            $this->errors[] = "Format NUS invalide (attendu: NUS-AAAA-NNNNN)";
        }

        return empty($this->errors);
    }

    public function validateSuccession(array $data): bool
    {
        $this->errors = [];

        foreach (['parcelle_id','defunt_id','nus_ccfm'] as $f) {
            if (empty($data[$f])) $this->errors[] = "$f est obligatoire";
        }

        if (empty($data['heritiers']) || !is_array($data['heritiers'])) {
            $this->errors[] = "Au moins un héritier est requis";
        }

        // Vérifier somme des parts = 100
        if (!empty($data['heritiers'])) {
            $sum = array_sum(array_column($data['heritiers'], 'part_pct'));
            if (abs($sum - 100) > 0.01) {
                $this->errors[] = "La somme des parts héritiers doit être 100% (actuel: {$sum}%)";
            }
        }

        return empty($this->errors);
    }

    public function getErrors(): array { return $this->errors; }
}
