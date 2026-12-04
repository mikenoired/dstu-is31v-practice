USE vetkal_web;

ALTER TABLE posts
    ADD CONSTRAINT fk_posts_author FOREIGN KEY (user_id)
    REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE CASCADE;
