# Room Allocation System

A clean, modern, and professional Room Allocation System built with PHP, HTML, CSS, JavaScript, and Supabase.

## Setup Instructions

### 1. Supabase Database Configuration
1. Create a new project in [Supabase](https://supabase.com/).
2. Navigate to the SQL Editor and run the following queries to create the necessary tables:

```sql
-- Create students table
CREATE TABLE students (
    id UUID DEFAULT uuid_generate_v4() PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    matric_number VARCHAR(50) UNIQUE NOT NULL,
    gender VARCHAR(10) CHECK (gender IN ('Male', 'Female')),
    level VARCHAR(50) NOT NULL,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Create rooms table
CREATE TABLE rooms (
    id UUID DEFAULT uuid_generate_v4() PRIMARY KEY,
    room_number VARCHAR(50) UNIQUE NOT NULL,
    capacity INT NOT NULL,
    gender VARCHAR(10) CHECK (gender IN ('Male', 'Female', 'Any')),
    occupied_space INT DEFAULT 0,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Create allocations table
CREATE TABLE allocations (
    id UUID DEFAULT uuid_generate_v4() PRIMARY KEY,
    student_id UUID REFERENCES students(id) ON DELETE CASCADE,
    room_id UUID REFERENCES rooms(id) ON DELETE CASCADE,
    date_allocated TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(student_id) -- Prevent duplicate allocation for a student
);
```

3. Go to **Settings > API** in your Supabase dashboard.
4. Copy the **Project URL** and **anon `public` API Key**.

### 2. Application Configuration
1. Open `config/config.php`.
2. Replace `YOUR_SUPABASE_URL_HERE` with your Supabase Project URL.
3. Replace `YOUR_SUPABASE_API_KEY_HERE` with your Supabase anon public API Key.

### 3. Running Locally
You can run this project using PHP's built-in server:
```bash
php -S localhost:8000
```
Then navigate to `http://localhost:8000` in your browser.

### Admin Login
For demonstration and security simplicity in this initial iteration, the admin credentials are hardcoded.
- **Username**: `admin`
- **Password**: `password`
