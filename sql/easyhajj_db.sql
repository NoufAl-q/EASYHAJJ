CREATE DATABASE easyhajj_db;

CREATE TABLE campaigns (
    campaignID INT AUTO_INCREMENT PRIMARY KEY,
    campaignName VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    price INT NOT NULL
);

CREATE TABLE bookings (
    customerID INT AUTO_INCREMENT PRIMARY KEY,
    customerName VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    campaign_id INT NOT NULL,
    notes TEXT,
    FOREIGN KEY (campaign_id) REFERENCES campaigns(campaignID)
);


INSERT INTO campaigns (campaignID, campaignName, description, price) VALUES 
(1, 'Package (1)', 'Upgraded camps in Mina, designed to provide high-quality service and a comfortable shared accommodation experience for pilgrims.', 10366), 
(2, 'Package (2)', 'Al-Diyafah Camps in Mina, offering shared accommodation.', 8095), 
(3, 'Package (3)', 'The six towers in Mina, distinguished by their prime location near the Jamarat Bridge, providing shared accommodation.', 13150), 
(4, 'Package Kidana Al-Wadi Towers', 'This package offers luxurious accommodation in modern towers equipped with advanced facilities, along with meals and shared accommodation options to ensure a comfortable and distinguished Hajj experience.', 12537);



INSERT INTO bookings (customerID, customerName, phone, campaign_id, notes) VALUES 
 (1111111111, 'Nouf Ibrahim ALqurashi', '0501111111', 3, 'I have severe allergies to nuts, if I take them by mistake, I need to run over to the nearest hospital.'),
 (1222222222, 'Rahaf Mohsen Alsulami ', '0502222222', 1, ' '),
 (1333333333, 'Layan Majed Almoqati', '0503333311', 1, 'Vegetarian meals preferred');
 