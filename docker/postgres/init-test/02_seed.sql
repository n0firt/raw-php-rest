-- Test data for database
-- Add your test data inserts here

INSERT INTO users (email, name) VALUES
    ('test1@example.com', 'Test User 1'),
    ('test2@example.com', 'Test User 2');

INSERT INTO posts (user_id, title, content) VALUES
    (1, 'First Post', 'Content of the first post'),
    (1, 'Second Post', 'Content of the second post'),
    (2, 'Third Post', 'Content of the third post');
