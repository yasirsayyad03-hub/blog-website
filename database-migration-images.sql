USE blog_website;

-- Run this once on an existing BlogSpace database to enable featured images.
ALTER TABLE posts ADD COLUMN featured_image VARCHAR(255) NULL AFTER content;
