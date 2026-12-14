CREATE TABLE IF NOT EXISTS employees (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(50)    NOT NULL,
    email      VARCHAR(100)   NOT NULL UNIQUE,
    position   VARCHAR(50)    NOT NULL,
    salary     DECIMAL(10,2)  NOT NULL,
    created_at TIMESTAMP      DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO employees (name, email, position, salary) VALUES
('Ali Khan',    'ali.khan@example.com',    'Software Engineer', 120000.00),
('Sara Ahmed',  'sara.ahmed@example.com',  'Project Manager',   150000.00),
('Bilal Iqbal', 'bilal.iqbal@example.com', 'QA Tester',          90000.00);
