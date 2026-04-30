-- Seed régions Niger
INSERT INTO regions (code, nom, chef_lieu, tgi) VALUES
    ('NIA', 'Niamey',    'Niamey',    'TGI de Niamey'),
    ('ZDR', 'Zinder',    'Zinder',    'TGI de Zinder'),
    ('MAR', 'Maradi',    'Maradi',    'TGI de Maradi'),
    ('TAH', 'Tahoua',    'Tahoua',    'TGI de Tahoua'),
    ('AGZ', 'Agadez',    'Agadez',    'TGI d''Agadez'),
    ('DOS', 'Dosso',     'Dosso',     'TGI de Dosso'),
    ('TLW', 'Tillabéri', 'Tillabéri', 'TGI de Tillabéri'),
    ('DIL', 'Diffa',     'Diffa',     'TGI de Diffa')
ON CONFLICT DO NOTHING;
