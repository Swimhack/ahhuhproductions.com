-- Ahhuh Productions - Database Schema
-- Tech Stack: PostgreSQL

-- Leads table to capture bookings and inquiries
CREATE TABLE IF NOT EXISTS leads (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    event_date DATE NOT NULL,
    event_type VARCHAR(100),
    guest_count INT,
    message TEXT,
    status VARCHAR(50) DEFAULT 'new', -- new, contacted, booked, cancelled
    created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Index for searching by date
CREATE INDEX idx_event_date ON leads(event_date);

-- Future: Merch interest table
CREATE TABLE IF NOT EXISTS merch_interest (
    id SERIAL PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    notified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);
