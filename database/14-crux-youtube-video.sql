ALTER TABLE crux_media
    ADD COLUMN IF NOT EXISTS start_seconds INTEGER NULL,
    ADD COLUMN IF NOT EXISTS end_seconds INTEGER NULL;

ALTER TABLE crux_media
    DROP CONSTRAINT IF EXISTS crux_media_start_seconds_check,
    DROP CONSTRAINT IF EXISTS crux_media_end_seconds_check,
    DROP CONSTRAINT IF EXISTS crux_media_video_range_check;

ALTER TABLE crux_media
    ADD CONSTRAINT crux_media_start_seconds_check
        CHECK (start_seconds IS NULL OR start_seconds >= 0),
    ADD CONSTRAINT crux_media_end_seconds_check
        CHECK (end_seconds IS NULL OR end_seconds >= 0),
    ADD CONSTRAINT crux_media_video_range_check
        CHECK (
            start_seconds IS NULL
            OR end_seconds IS NULL
            OR end_seconds > start_seconds
        );

CREATE UNIQUE INDEX IF NOT EXISTS crux_media_one_video_idx
    ON crux_media (crux_id)
    WHERE kind = 'video';
