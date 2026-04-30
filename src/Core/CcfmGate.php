<?php
declare(strict_types=1);

namespace Foncier\Core;

/**
 * CCFM Gate PHP
 *
 * Vérification préalable de la validité du CCFM avant toute transaction.
 * Miroir du CCFM Gate implémenté dans le backend FastAPI.
 *
 * Usage :
 *   $gate = new CcfmGate($apiClient);
 *   $gate->verifier($nus);  // lève ApiException si invalide
 */
class CcfmGate
{
    public function __construct(private readonly ApiClient $api) {}

    /**
     * Vérifier la validité d'un CCFM avant une transaction.
     *
     * @param string $nus      NUS-AAAA-NNNNN
     * @param string $nicad    (alternative) NICAD de la parcelle
     *
     * @throws ApiException HTTP 422 CCFM_GATE_FAILED si invalide/expiré/absent
     */
    public function verifier(string $nus = '', string $nicad = ''): array
    {
        if (empty($nus) && empty($nicad)) {
            throw new ApiException(
                'NUS ou NICAD requis pour la vérification CCFM',
                422,
                ['code' => 'CCFM_GATE_FAILED']
            );
        }

        $params = array_filter(['nus' => $nus, 'nicad' => $nicad]);
        $result = $this->api->get('/api/v3/ccfm/verifier', $params);

        if (empty($result['valide'])) {
            $reason = $result['motif'] ?? 'CCFM absent, expiré ou rejeté';
            throw new ApiException(
                "CCFM Gate : $reason. Le propriétaire doit renouveler son CCFM.",
                422,
                ['code' => 'CCFM_GATE_FAILED', 'detail' => $result]
            );
        }

        // Vérifier l'expiration
        if (!empty($result['expire_le'])) {
            $expireDate = new \DateTime($result['expire_le']);
            if ($expireDate < new \DateTime()) {
                throw new ApiException(
                    'CCFM Gate : certificat expiré le ' .
                    $expireDate->format('d/m/Y') . '. Renouvellement requis.',
                    422,
                    ['code' => 'CCFM_GATE_FAILED', 'detail' => $result]
                );
            }
        }

        return $result;
    }

    /**
     * Vérification silencieuse (retourne bool sans exception)
     */
    public function estValide(string $nus = '', string $nicad = ''): bool
    {
        try {
            $this->verifier($nus, $nicad);
            return true;
        } catch (ApiException) {
            return false;
        }
    }
}
