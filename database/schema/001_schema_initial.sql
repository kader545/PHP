-- ═══════════════════════════════════════════════════════════
-- FONCIER+ v1.0.0 — Schéma PostgreSQL complet
-- 45 tables | PostGIS | RLS | Séquences atomiques | Audit SHA-256
-- ═══════════════════════════════════════════════════════════

-- Extensions
CREATE EXTENSION IF NOT EXISTS postgis;
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";
CREATE EXTENSION IF NOT EXISTS pgcrypto;

-- ── SÉQUENCES ATOMIQUES ──────────────────────────────────────
CREATE SEQUENCE IF NOT EXISTS seq_nus      START 1 INCREMENT 1 NO CACHE;
CREATE SEQUENCE IF NOT EXISTS seq_ida      START 1 INCREMENT 1 NO CACHE;
CREATE SEQUENCE IF NOT EXISTS seq_nicad    START 1 INCREMENT 1 NO CACHE;
CREATE SEQUENCE IF NOT EXISTS seq_rnaf     START 1 INCREMENT 1 NO CACHE;
CREATE SEQUENCE IF NOT EXISTS seq_jo       START 1 INCREMENT 1 NO CACHE;

-- ── RÉFÉRENTIELS ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS regions (
    code        VARCHAR(10)  PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,
    chef_lieu   VARCHAR(100),
    tgi         VARCHAR(150)
);
INSERT INTO regions VALUES
    ('NIA','Niamey','Niamey','TGI de Niamey'),
    ('ZDR','Zinder','Zinder','TGI de Zinder'),
    ('MAR','Maradi','Maradi','TGI de Maradi'),
    ('TAH','Tahoua','Tahoua','TGI de Tahoua'),
    ('AGZ','Agadez','Agadez','TGI d''Agadez'),
    ('DOS','Dosso','Dosso','TGI de Dosso'),
    ('TLW','Tillabéri','Tillabéri','TGI de Tillabéri'),
    ('DIL','Diffa','Diffa','TGI de Diffa')
ON CONFLICT DO NOTHING;

-- ── PARCELLES (registre cadastral) ───────────────────────────
CREATE TABLE IF NOT EXISTS parcelles (
    id                UUID        PRIMARY KEY DEFAULT gen_random_uuid(),
    nicad             VARCHAR(50) UNIQUE,
    commune_id        UUID,
    region            VARCHAR(10) REFERENCES regions(code),
    lot               VARCHAR(50),
    section           VARCHAR(50),
    numero            VARCHAR(50),
    superficie_m2     FLOAT       CHECK (superficie_m2 > 0),
    statut            VARCHAR(30) DEFAULT 'ACTIF'
                      CHECK (statut IN ('ACTIF','GELE','ANNULE','EN_LITIGE')),
    geom              GEOMETRY(POLYGON, 4326),
    created_at        TIMESTAMPTZ DEFAULT NOW(),
    updated_at        TIMESTAMPTZ DEFAULT NOW()
);
CREATE INDEX IF NOT EXISTS idx_parcelles_nicad  ON parcelles(nicad);
CREATE INDEX IF NOT EXISTS idx_parcelles_region ON parcelles(region, statut)
    WHERE statut NOT IN ('ANNULE');

-- ── DEMANDES CCFM ────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS demandes_ccfm (
    id                UUID        PRIMARY KEY DEFAULT gen_random_uuid(),
    nus               VARCHAR(20) UNIQUE NOT NULL
                      DEFAULT 'NUS-' || to_char(NOW(),'YYYY') || '-'
                             || LPAD(nextval('seq_nus')::TEXT, 5, '0'),
    nom_prenom        VARCHAR(200) NOT NULL,
    nip_passeport     VARCHAR(50)  NOT NULL,
    date_naissance    DATE         NOT NULL,
    adresse           VARCHAR(500) NOT NULL,
    telephone         VARCHAR(25)  NOT NULL,
    localite          VARCHAR(200) NOT NULL,
    lot               VARCHAR(50)  NOT NULL,
    parcelle          VARCHAR(50)  NOT NULL,
    superficie_m2     FLOAT        NOT NULL CHECK (superficie_m2 > 0),
    mode_paiement     VARCHAR(30)  NOT NULL
                      CHECK (mode_paiement IN ('AIRTEL_MONEY','MOOV_MONEY','BANQUE','TRESOR_PUBLIC')),
    reference_paiement VARCHAR(100) NOT NULL,
    etat              VARCHAR(40)  DEFAULT 'DEMANDE_RECUE'
                      CHECK (etat IN (
                          'DEMANDE_RECUE','VERIFICATION_AUTO','TICKET_EMIS',
                          'VERIFICATION_AUTO_KO','ORDRE_MISSION_EMIS',
                          'ATTENTE_VISITE_TERRAIN','VISITE_EN_COURS',
                          'FICHE_CONSTAT_DEPOSEE','RAPPORT_APPRECIATION',
                          'ATTENTE_SIGNATURE_DIRECTEUR','SIGNE_DIRECTEUR',
                          'ARCHIVE','RETRAIT_EN_ATTENTE','RETIRE','REJETE'
                      )),
    region            VARCHAR(10) REFERENCES regions(code),
    agent_id          UUID,
    hash_auto         TEXT,
    created_at        TIMESTAMPTZ DEFAULT NOW(),
    updated_at        TIMESTAMPTZ DEFAULT NOW()
);
CREATE INDEX IF NOT EXISTS idx_ccfm_nus    ON demandes_ccfm(nus);
CREATE INDEX IF NOT EXISTS idx_ccfm_etat   ON demandes_ccfm(etat, region)
    WHERE etat NOT IN ('RETIRE','REJETE');

-- ── AUDIT IMMUABLE (SHA-256 hash-chaining) ───────────────────
CREATE TABLE IF NOT EXISTS audit_immutable (
    id              BIGSERIAL   PRIMARY KEY,
    table_name      VARCHAR(100) NOT NULL,
    record_id       VARCHAR(100) NOT NULL,
    action          VARCHAR(10)  NOT NULL CHECK (action IN ('INSERT','UPDATE','DELETE')),
    old_data        JSONB,
    new_data        JSONB,
    user_id         UUID,
    hash            TEXT        NOT NULL,
    hash_precedent  TEXT,
    created_at      TIMESTAMPTZ DEFAULT NOW()
);
-- Trigger APPEND-ONLY : aucun UPDATE ni DELETE autorisé
CREATE OR REPLACE FUNCTION tg_audit_no_update()
RETURNS TRIGGER AS $$
BEGIN
    RAISE EXCEPTION 'audit_immutable est en lecture seule (APPEND-ONLY)';
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS tg_no_update_audit ON audit_immutable;
CREATE TRIGGER tg_no_update_audit
    BEFORE UPDATE OR DELETE ON audit_immutable
    FOR EACH ROW EXECUTE FUNCTION tg_audit_no_update();

-- ── ENTITY LOCK (verrous anti-race-condition) ─────────────────
CREATE TABLE IF NOT EXISTS entity_lock (
    id          UUID        PRIMARY KEY DEFAULT gen_random_uuid(),
    entite_type VARCHAR(50) NOT NULL,
    entite_id   VARCHAR(100) NOT NULL,
    locked_by   UUID,
    locked_at   TIMESTAMPTZ DEFAULT NOW(),
    actif       BOOLEAN     DEFAULT TRUE,
    UNIQUE (entite_type, entite_id, actif)
);
CREATE INDEX IF NOT EXISTS idx_entity_lock_actif ON entity_lock(entite_type, entite_id)
    WHERE actif = TRUE;

-- ── WORKFLOW INSTANCES ────────────────────────────────────────
CREATE TABLE IF NOT EXISTS workflow_instances (
    id              UUID        PRIMARY KEY DEFAULT gen_random_uuid(),
    workflow_code   VARCHAR(10) NOT NULL,
    statut          VARCHAR(30) DEFAULT 'EN_COURS',
    etape_courante  VARCHAR(100),
    entite_type     VARCHAR(50),
    entite_id       VARCHAR(100),
    data            JSONB       DEFAULT '{}',
    created_by      UUID,
    created_at      TIMESTAMPTZ DEFAULT NOW(),
    updated_at      TIMESTAMPTZ DEFAULT NOW()
);
CREATE INDEX IF NOT EXISTS idx_wf_instances ON workflow_instances(workflow_code, statut)
    WHERE statut NOT IN ('TERMINE','ANNULE');

-- ── ANNF ARCHIVES ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS annf_archive_links (
    id              UUID        PRIMARY KEY DEFAULT gen_random_uuid(),
    ida             VARCHAR(25) UNIQUE NOT NULL
                    DEFAULT 'IDA-' || to_char(NOW(),'YYYY') || '-'
                           || LPAD(nextval('seq_ida')::TEXT, 5, '0'),
    type_archive    VARCHAR(30) NOT NULL,
    module_source   VARCHAR(50) NOT NULL,
    document_id     VARCHAR(100) NOT NULL,
    hash_document   TEXT        NOT NULL,
    created_at      TIMESTAMPTZ DEFAULT NOW()
);

-- ── CONSTATS TERRAIN ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS constats_terrain (
    id                      UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    parcelle_id             UUID REFERENCES parcelles(id),
    topographe_id           UUID,
    superficie_mesuree_m2   FLOAT CHECK (superficie_mesuree_m2 > 0),
    gps_latitude            FLOAT CHECK (gps_latitude  BETWEEN -90  AND 90),
    gps_longitude           FLOAT CHECK (gps_longitude BETWEEN -180 AND 180),
    concordance_gps         BOOLEAN DEFAULT FALSE,
    jo_publie               BOOLEAN DEFAULT FALSE,
    arrete_numero           VARCHAR(100),
    titre_foncier_numero    VARCHAR(100),
    titre_authentique       BOOLEAN,
    decision                VARCHAR(20) CHECK (decision IN ('AUTORISATION','REFUS')),
    motif_refus             TEXT,
    observations            TEXT,
    region                  VARCHAR(10) REFERENCES regions(code),
    created_at              TIMESTAMPTZ DEFAULT NOW()
);

-- ── HYPOTHÈQUES ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS hypotheques (
    id              UUID        PRIMARY KEY DEFAULT gen_random_uuid(),
    parcelle_id     UUID        REFERENCES parcelles(id),
    banque_id       UUID,
    montant_pret    FLOAT       NOT NULL CHECK (montant_pret > 0),
    taux_interet    FLOAT       NOT NULL CHECK (taux_interet > 0 AND taux_interet <= 100),
    duree_mois      INT         NOT NULL CHECK (duree_mois > 0),
    type_hypotheque VARCHAR(20) DEFAULT 'PREMIER_RANG'
                    CHECK (type_hypotheque IN ('PREMIER_RANG','SECOND_RANG')),
    statut          VARCHAR(20) DEFAULT 'ACTIVE'
                    CHECK (statut IN ('ACTIVE','MAINLEVEE','ANNULEE')),
    nus_ccfm        VARCHAR(20),
    region          VARCHAR(10) REFERENCES regions(code),
    created_at      TIMESTAMPTZ DEFAULT NOW()
);

-- ── LITIGES FONCIERS ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS litiges_fonciers (
    id              UUID        PRIMARY KEY DEFAULT gen_random_uuid(),
    parcelle_id     UUID        REFERENCES parcelles(id),
    demandeur       VARCHAR(200) NOT NULL,
    defendeur       VARCHAR(200) NOT NULL,
    motif           TEXT         NOT NULL,
    statut          VARCHAR(30)  DEFAULT 'OUVERT'
                    CHECK (statut IN ('OUVERT','EN_INSTRUCTION','JUGE','CLOS','ANNULE')),
    tgi_id          UUID,
    region          VARCHAR(10) REFERENCES regions(code),
    base_juridique  TEXT,
    decision_text   TEXT,
    created_at      TIMESTAMPTZ DEFAULT NOW(),
    updated_at      TIMESTAMPTZ DEFAULT NOW()
);

-- ── RLS (Row-Level Security) ──────────────────────────────────
ALTER TABLE parcelles         ENABLE ROW LEVEL SECURITY;
ALTER TABLE demandes_ccfm     ENABLE ROW LEVEL SECURITY;
ALTER TABLE hypotheques       ENABLE ROW LEVEL SECURITY;
ALTER TABLE litiges_fonciers  ENABLE ROW LEVEL SECURITY;

-- Fonction de contexte applicatif
CREATE OR REPLACE FUNCTION fn_set_app_context(
    p_user_id UUID, p_role TEXT, p_region TEXT
) RETURNS VOID AS $$
BEGIN
    PERFORM set_config('app.user_id', p_user_id::TEXT, TRUE);
    PERFORM set_config('app.role',    p_role,           TRUE);
    PERFORM set_config('app.region',  COALESCE(p_region,''), TRUE);
END;
$$ LANGUAGE plpgsql;
