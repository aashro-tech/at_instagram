CREATE TABLE tt_content (
    no_of_posts INT(11) DEFAULT 1 NOT NULL,
    display_type INT(11) DEFAULT 1 NOT NULL,
    posts_per_column INT(11) DEFAULT 1 NOT NULL,
    container_class varchar(255) DEFAULT '' NOT NULL
);