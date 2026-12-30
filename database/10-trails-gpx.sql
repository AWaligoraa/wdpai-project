ALTER TABLE trails
    ADD COLUMN IF NOT EXISTS gpx_path VARCHAR(255) NULL;

CREATE TABLE IF NOT EXISTS trail_waypoints (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    trail_id BIGINT NOT NULL,
    name VARCHAR(150) NOT NULL,
    latitude DOUBLE PRECISION NOT NULL,
    longitude DOUBLE PRECISION NOT NULL,
    elevation_m INTEGER NULL,
    sort_order INTEGER NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT trail_waypoints_trail_id_fkey
        FOREIGN KEY (trail_id) REFERENCES trails (id) ON DELETE CASCADE,
    CONSTRAINT trail_waypoints_sort_order_check
        CHECK (sort_order >= 1),
    CONSTRAINT trail_waypoints_latitude_check
        CHECK (latitude BETWEEN -90 AND 90),
    CONSTRAINT trail_waypoints_longitude_check
        CHECK (longitude BETWEEN -180 AND 180)
);

CREATE INDEX IF NOT EXISTS trail_waypoints_trail_id_idx
    ON trail_waypoints (trail_id, sort_order);
