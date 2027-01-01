CREATE TABLE trails (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    region VARCHAR(100) NULL,
    description TEXT NULL,
    description_en TEXT NULL,
    length_km NUMERIC(6, 1) NOT NULL,
    elevation_m INTEGER NOT NULL,
    duration_hours NUMERIC(4, 1) NULL,
    exposure VARCHAR(20) NOT NULL,
    technical SMALLINT NOT NULL,
    fitness SMALLINT NOT NULL,
    has_hut BOOLEAN NOT NULL DEFAULT FALSE,
    image_path VARCHAR(255) NULL,
    image_alt VARCHAR(255) NULL,
    gpx_path VARCHAR(255) NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT trails_exposure_check
        CHECK (exposure IN ('niska', 'srednia', 'wysoka', 'skrajna')),
    CONSTRAINT trails_technical_check
        CHECK (technical BETWEEN 1 AND 5),
    CONSTRAINT trails_fitness_check
        CHECK (fitness BETWEEN 1 AND 5),
    CONSTRAINT trails_length_check
        CHECK (length_km >= 0),
    CONSTRAINT trails_elevation_check
        CHECK (elevation_m >= 0)
);

CREATE INDEX trails_exposure_idx ON trails (exposure);
CREATE INDEX trails_technical_idx ON trails (technical);
CREATE INDEX trails_fitness_idx ON trails (fitness);
CREATE INDEX trails_length_km_idx ON trails (length_km);
CREATE INDEX trails_elevation_m_idx ON trails (elevation_m);
CREATE INDEX trails_has_hut_idx ON trails (has_hut);
CREATE INDEX trails_created_at_idx ON trails (created_at DESC);
