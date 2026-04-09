-- Database: hospital_opd
CREATE DATABASE IF NOT EXISTS hospital_opd;
USE hospital_opd;

-- Table: patients
CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100),
    blood_group VARCHAR(5),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: doctors
CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100),
    available_days VARCHAR(100), -- e.g., "Mon, Wed, Fri"
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: appointments
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status ENUM('Pending', 'Completed', 'Cancelled') DEFAULT 'Pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

-- Table: prescriptions
CREATE TABLE IF NOT EXISTS prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    medicines TEXT NOT NULL,
    diagnosis TEXT NOT NULL,
    instructions TEXT,
    prescribed_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

-- Sample Data: patients
INSERT INTO patients (name, age, gender, phone, email, blood_group, address) VALUES
('Rahul Sharma', 30, 'Male', '9876543210', 'rahul@example.com', 'O+', '123, Green Park, Delhi'),
('Priya Singh', 25, 'Female', '8765432109', 'priya@example.com', 'A+', '456, Model Town, Mumbai'),
('Amit Verma', 45, 'Male', '7654321098', 'amit@example.com', 'B+', '789, Salt Lake, Kolkata'),
('Sneha Reddy', 22, 'Female', '6543210987', 'sneha@example.com', 'AB+', '321, Banjara Hills, Hyderabad'),
('Vikram Joshi', 55, 'Male', '5432109876', 'vikram@example.com', 'O-', '654, MG Road, Bangalore');

-- Sample Data: doctors
INSERT INTO doctors (name, specialization, phone, email, available_days) VALUES
('Dr. Alok Mehta', 'Cardiology', '9998887776', 'alok@hospital.com', 'Mon, Wed, Fri'),
('Dr. Shweta Kapoor', 'Pediatrics', '8887776665', 'shweta@hospital.com', 'Tue, Thu, Sat'),
('Dr. Karan Malhotra', 'Orthopedics', '7776665554', 'karan@hospital.com', 'Mon, Tue, Wed, Thu, Fri, Sat');

-- Sample Data: appointments
INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status, notes) VALUES
(1, 1, '2026-04-09', '10:00:00', 'Pending', 'Routine cardiac checkup'),
(2, 2, '2026-04-09', '11:30:00', 'Pending', 'Flu symptoms'),
(3, 3, '2026-04-10', '09:00:00', 'Pending', 'Knee pain follow-up'),
(4, 1, '2026-04-10', '12:00:00', 'Pending', 'High blood pressure'),
(5, 2, '2026-04-11', '10:30:00', 'Pending', 'Childhood immunization');

-- Sample Data: prescriptions
INSERT INTO prescriptions (appointment_id, patient_id, doctor_id, medicines, diagnosis, instructions, prescribed_date) VALUES
(1, 1, 1, 'Aspirin 75mg (1-0-1), Atorvastatin 20mg (0-0-1)', 'Hypertension and high cholesterol', 'Take tablets after meals. Avoid spicy food.', '2026-04-09'),
(2, 2, 2, 'Paracetamol 500mg, Cetirizine 10mg', 'Common Cold', 'Rest well and drink plenty of fluids.', '2026-04-09'),
(3, 3, 3, 'Ibuprofen 400mg, Calcium 500mg', 'Arthritis Pain', 'Daily morning walk and gentle stretching.', '2026-04-10'),
(4, 4, 1, 'Enalapril 5mg', 'Newly diagnosed Hypertension', 'Monitor BP daily for a week.', '2026-04-10'),
(5, 5, 2, 'Vitamin D3 drops', 'Vitamins Deficiency', 'One drop daily.', '2026-04-11');
