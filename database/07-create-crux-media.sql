CREATE TABLE IF NOT EXISTS crux_media (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    crux_id BIGINT NOT NULL,
    kind VARCHAR(20) NOT NULL,
    path VARCHAR(255) NOT NULL,
    alt VARCHAR(255) NULL,
    sort_order INTEGER NOT NULL DEFAULT 1,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT crux_media_crux_id_fkey
        FOREIGN KEY (crux_id) REFERENCES cruxes (id) ON DELETE CASCADE,
    CONSTRAINT crux_media_kind_check
        CHECK (kind IN ('main_image', 'gallery_image', 'video')),
    CONSTRAINT crux_media_sort_order_check
        CHECK (sort_order >= 1)
);

CREATE INDEX IF NOT EXISTS crux_media_crux_id_idx ON crux_media (crux_id);
CREATE INDEX IF NOT EXISTS crux_media_crux_id_kind_idx ON crux_media (crux_id, kind, sort_order);

CREATE UNIQUE INDEX IF NOT EXISTS crux_media_one_main_image_idx
    ON crux_media (crux_id)
    WHERE kind = 'main_image';
