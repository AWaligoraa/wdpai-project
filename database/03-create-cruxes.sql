CREATE TABLE cruxes (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    trail_id BIGINT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NULL,
    description_en TEXT NULL,
    sort_order INTEGER NOT NULL DEFAULT 1,
    image_path VARCHAR(255) NULL,
    video_path VARCHAR(255) NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT cruxes_trail_id_fkey
        FOREIGN KEY (trail_id) REFERENCES trails (id) ON DELETE CASCADE,
    CONSTRAINT cruxes_sort_order_check
        CHECK (sort_order >= 1)
);

CREATE INDEX cruxes_trail_id_idx ON cruxes (trail_id);
CREATE INDEX cruxes_trail_id_sort_order_idx ON cruxes (trail_id, sort_order);
