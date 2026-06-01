CREATE DATABASE CicekYapiDB;
GO

USE CicekYapiDB;

CREATE TABLE AdminUsers (
    UserID INT PRIMARY KEY IDENTITY(1,1),
    Username NVARCHAR(50) NOT NULL,
    Password NVARCHAR(255) NOT NULL, -- Güvenlik için hash'lenmiþ tutulmalý
    LastLogin DATETIME DEFAULT GETDATE()
);

CREATE TABLE Properties (
    PropertyID INT PRIMARY KEY IDENTITY(1,1),
    Title NVARCHAR(150) NOT NULL,
    Price DECIMAL(18, 2) NOT NULL,
    SquareMeters INT NOT NULL,
    RoomCount NVARCHAR(20), -- Örn: 3+1
    Location NVARCHAR(100),
    Description NVARCHAR(MAX),
    MainImage NVARCHAR(MAX), -- Ana kapak fotoðrafý yolu
    Status NVARCHAR(20) DEFAULT 'Satýlýk', -- Satýlýk / Kiralýk
    CreatedAt DATETIME DEFAULT GETDATE()
);

CREATE TABLE Messages (
    MessageID INT PRIMARY KEY IDENTITY(1,1),
    FullName NVARCHAR(100) NOT NULL,
    Email NVARCHAR(100) NOT NULL,
    Subject NVARCHAR(150),
    MessageBody NVARCHAR(MAX) NOT NULL,
    IsRead BIT DEFAULT 0,
    SentDate DATETIME DEFAULT GETDATE()
);

CREATE TABLE Listings (
    id INT PRIMARY KEY IDENTITY(1,1),
    title NVARCHAR(255),
    price NVARCHAR(100),
    location NVARCHAR(255),
    image_url NVARCHAR(MAX),
    type NVARCHAR(50),
    area INT,
    created_at DATETIME DEFAULT GETDATE()
);