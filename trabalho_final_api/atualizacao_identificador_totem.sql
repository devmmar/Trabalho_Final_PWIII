USE trabalho_final;

ALTER TABLE pedidos
    ADD COLUMN identificador_totem VARCHAR(50) NOT NULL DEFAULT 'TOTEM-01' AFTER id;
