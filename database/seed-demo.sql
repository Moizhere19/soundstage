-- Optional fictional catalogue for a new, empty demo database only.
START TRANSACTION;
INSERT INTO artists (id,name,genre,bio) VALUES (1,'Paper Signals','Ambient','A fictional project made for the SoundStage demo.');
INSERT INTO genres (id,name) VALUES (1,'Ambient');
INSERT INTO languages (id,name) VALUES (1,'Instrumental');
INSERT INTO albums (id,title,artist_id,genre_id,language_id,release_year) VALUES (1,'Late Light',1,1,1,2026);
INSERT INTO media (id,media_type,title,artist_id,album_id,genre_id,language_id,release_year,duration_sec,file_path,description,is_featured) VALUES
(1,'music','Paper Glow',1,1,1,1,2026,8,'assets/uploads/music/demo-paper-glow.wav','An original synthesized demo tone.',1);
COMMIT;
