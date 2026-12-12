DROP DATABASE IF EXISTS `CityWatch`;
CREATE DATABASE `CityWatch`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `CityWatch`;

CREATE TABLE `USER` (
  `UserID`       INT AUTO_INCREMENT PRIMARY KEY,
  `Email`        VARCHAR(255) NOT NULL UNIQUE,
  `FirstName`    VARCHAR(50)  NOT NULL,
  `LastName`     VARCHAR(50)  NOT NULL,
  `PasswordHash` VARCHAR(255) NOT NULL,
  `Phone`        VARCHAR(20),
  `JoinDate`     DATE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE `ORGANIZATION` (
  `OrgID`        INT AUTO_INCREMENT PRIMARY KEY,
  `Name`         VARCHAR(150) NOT NULL,
  `Type`         VARCHAR(50)  NOT NULL,
  `ContactEmail` VARCHAR(255),
  `ContactPhone` VARCHAR(20)
) ENGINE=InnoDB;

CREATE TABLE `CATEGORY` (
  `CategoryID`  INT AUTO_INCREMENT PRIMARY KEY,
  `Name`        VARCHAR(100) NOT NULL,
  `Description` TEXT,
  `MapColor`    VARCHAR(7),
  `IsOther`     TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE `CITIZEN` (
  `UserID`     INT PRIMARY KEY,
  `TrustScore` DECIMAL(5,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (`UserID`) REFERENCES `USER`(`UserID`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `AUTHORITY_REP` (
  `UserID`        INT PRIMARY KEY,
  `IsVerifiedRep` TINYINT(1) NOT NULL DEFAULT 0,
  `OrgID`         INT NOT NULL,
  FOREIGN KEY (`UserID`) REFERENCES `USER`(`UserID`) ON DELETE CASCADE,
  FOREIGN KEY (`OrgID`)  REFERENCES `ORGANIZATION`(`OrgID`)
) ENGINE=InnoDB;

CREATE TABLE `MODERATOR` (
  `UserID`     INT PRIMARY KEY,
  `AdminLevel` TINYINT NOT NULL DEFAULT 1,
  FOREIGN KEY (`UserID`) REFERENCES `USER`(`UserID`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `AREA` (
  `AreaID`          INT AUTO_INCREMENT PRIMARY KEY,
  `Name`            VARCHAR(100) NOT NULL,
  `CenterLatitude`  DECIMAL(9,6) NOT NULL,
  `CenterLongitude` DECIMAL(9,6) NOT NULL,
  `LeadModeratorID` INT,
  `AssignedSince`   DATE,
  FOREIGN KEY (`LeadModeratorID`) REFERENCES `MODERATOR`(`UserID`)
    ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `AREA_EMERGENCY_CONTACT` (
  `AreaID`      INT NOT NULL,
  `ServiceName` VARCHAR(100) NOT NULL,
  `PhoneNumber` VARCHAR(20)  NOT NULL,
  PRIMARY KEY (`AreaID`, `ServiceName`, `PhoneNumber`),
  FOREIGN KEY (`AreaID`) REFERENCES `AREA`(`AreaID`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `ISSUE_CATEGORY` (
  `CategoryID`               INT PRIMARY KEY,
  `ResponsibleDepartmentType` VARCHAR(100) NOT NULL,
  FOREIGN KEY (`CategoryID`) REFERENCES `CATEGORY`(`CategoryID`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `CRIME_CATEGORY` (
  `CategoryID`    INT PRIMARY KEY,
  `SeverityLevel` TINYINT NOT NULL,
  FOREIGN KEY (`CategoryID`) REFERENCES `CATEGORY`(`CategoryID`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `REPORT` (
  `ReportID`            INT AUTO_INCREMENT PRIMARY KEY,
  `Title`               VARCHAR(200) NOT NULL,
  `Description`         TEXT,
  `IncidentDateTime`    DATETIME NOT NULL,
  `SubmittedAt`         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Latitude`            DECIMAL(9,6) NOT NULL,
  `Longitude`           DECIMAL(9,6) NOT NULL,
  `AddressText`         VARCHAR(255),
  `Status`              VARCHAR(30) NOT NULL DEFAULT 'Submitted',
  `IsAnonymous`         TINYINT(1) NOT NULL DEFAULT 0,
  `CustomCategoryLabel` VARCHAR(100),
  `ReporterID`          INT NOT NULL,
  `AreaID`              INT NOT NULL,
  `OrgID`               INT,
  `AssignedAt`          DATETIME,
  `OriginalReportID`    INT,
  `DetectedAt`          DATETIME,
  FOREIGN KEY (`ReporterID`)       REFERENCES `USER`(`UserID`),
  FOREIGN KEY (`AreaID`)           REFERENCES `AREA`(`AreaID`),
  FOREIGN KEY (`OrgID`)            REFERENCES `ORGANIZATION`(`OrgID`) ON DELETE SET NULL,
  FOREIGN KEY (`OriginalReportID`) REFERENCES `REPORT`(`ReportID`)    ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `CITY_ISSUE` (
  `ReportID`   INT PRIMARY KEY,
  `Severity`   ENUM('Low','Medium','High') NOT NULL,
  `CategoryID` INT NOT NULL,
  FOREIGN KEY (`ReportID`)   REFERENCES `REPORT`(`ReportID`) ON DELETE CASCADE,
  FOREIGN KEY (`CategoryID`) REFERENCES `ISSUE_CATEGORY`(`CategoryID`)
) ENGINE=InnoDB;

CREATE TABLE `CRIME_REPORT` (
  `ReportID`            INT PRIMARY KEY,
  `PoliceReferenceNo`   VARCHAR(50),
  `InvestigationStatus` VARCHAR(30) NOT NULL DEFAULT 'Open',
  `CategoryID`          INT NOT NULL,
  FOREIGN KEY (`ReportID`)   REFERENCES `REPORT`(`ReportID`) ON DELETE CASCADE,
  FOREIGN KEY (`CategoryID`) REFERENCES `CRIME_CATEGORY`(`CategoryID`)
) ENGINE=InnoDB;

CREATE TABLE `STATUS_HISTORY` (
  `ReportID`    INT NOT NULL,
  `HistoryNo`   INT NOT NULL,
  `OldStatus`   VARCHAR(30),
  `NewStatus`   VARCHAR(30) NOT NULL,
  `ChangedAt`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Note`        VARCHAR(500),
  `ChangedByID` INT NOT NULL,
  PRIMARY KEY (`ReportID`, `HistoryNo`),
  FOREIGN KEY (`ReportID`)    REFERENCES `REPORT`(`ReportID`) ON DELETE CASCADE,
  FOREIGN KEY (`ChangedByID`) REFERENCES `USER`(`UserID`)
) ENGINE=InnoDB;

CREATE TABLE `COMMENT` (
  `CommentID`       INT AUTO_INCREMENT PRIMARY KEY,
  `Text`            TEXT NOT NULL,
  `CreatedAt`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `IsHidden`        TINYINT(1) NOT NULL DEFAULT 0,
  `AuthorID`        INT NOT NULL,
  `ReportID`        INT NOT NULL,
  `ParentCommentID` INT,
  FOREIGN KEY (`AuthorID`)        REFERENCES `USER`(`UserID`),
  FOREIGN KEY (`ReportID`)        REFERENCES `REPORT`(`ReportID`)   ON DELETE CASCADE,
  FOREIGN KEY (`ParentCommentID`) REFERENCES `COMMENT`(`CommentID`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `FLAG` (
  `FlagID`           INT AUTO_INCREMENT PRIMARY KEY,
  `Reason`           VARCHAR(500) NOT NULL,
  `CreatedAt`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ResolutionStatus` VARCHAR(30) NOT NULL DEFAULT 'Pending',
  `ResolvedAt`       DATETIME,
  `FiledByID`        INT NOT NULL,
  `ReportID`         INT NOT NULL,
  `ResolvedByID`     INT,
  FOREIGN KEY (`FiledByID`)    REFERENCES `USER`(`UserID`),
  FOREIGN KEY (`ReportID`)     REFERENCES `REPORT`(`ReportID`) ON DELETE CASCADE,
  FOREIGN KEY (`ResolvedByID`) REFERENCES `MODERATOR`(`UserID`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `CONFIRMS` (
  `UserID`           INT NOT NULL,
  `ReportID`         INT NOT NULL,
  `ConfirmedAt`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ConfirmationType` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`UserID`, `ReportID`),
  FOREIGN KEY (`UserID`)   REFERENCES `USER`(`UserID`)     ON DELETE CASCADE,
  FOREIGN KEY (`ReportID`) REFERENCES `REPORT`(`ReportID`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `OFFICIAL_NOTICE` (
  `NoticeID`    INT AUTO_INCREMENT PRIMARY KEY,
  `Title`       VARCHAR(200) NOT NULL,
  `Body`        TEXT NOT NULL,
  `PublishedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `OrgID`       INT NOT NULL,
  `AreaID`      INT NOT NULL,
  FOREIGN KEY (`OrgID`)  REFERENCES `ORGANIZATION`(`OrgID`),
  FOREIGN KEY (`AreaID`) REFERENCES `AREA`(`AreaID`)
) ENGINE=InnoDB;

CREATE TABLE `SUBSCRIBES_TO` (
  `UserID`     INT NOT NULL,
  `AreaID`     INT NOT NULL,
  `CategoryID` INT NOT NULL,
  `CreatedAt`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`UserID`, `AreaID`, `CategoryID`),
  FOREIGN KEY (`UserID`)     REFERENCES `USER`(`UserID`)         ON DELETE CASCADE,
  FOREIGN KEY (`AreaID`)     REFERENCES `AREA`(`AreaID`)         ON DELETE CASCADE,
  FOREIGN KEY (`CategoryID`) REFERENCES `CATEGORY`(`CategoryID`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `NOTIFICATION` (
  `UserID`         INT NOT NULL,
  `NotificationNo` INT NOT NULL,
  `Reason`         VARCHAR(255) NOT NULL,
  `CreatedAt`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `IsRead`         TINYINT(1) NOT NULL DEFAULT 0,
  `ActorID`        INT,
  `ReportID`       INT,
  `NoticeID`       INT,
  PRIMARY KEY (`UserID`, `NotificationNo`),
  FOREIGN KEY (`UserID`)   REFERENCES `USER`(`UserID`)                  ON DELETE CASCADE,
  FOREIGN KEY (`ActorID`)  REFERENCES `USER`(`UserID`)                  ON DELETE SET NULL,
  FOREIGN KEY (`ReportID`) REFERENCES `REPORT`(`ReportID`)              ON DELETE CASCADE,
  FOREIGN KEY (`NoticeID`) REFERENCES `OFFICIAL_NOTICE`(`NoticeID`)     ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO `USER` (`Email`,`FirstName`,`LastName`,`PasswordHash`,`Phone`,`JoinDate`) VALUES
('ali@example.com',  'Ali',   'Khan',    'hash1', '01711111111', '2026-01-10'),
('nadia@example.com','Nadia', 'Rahman',  'hash2', '01722222222', '2026-02-05'),
('rahim@dcc.gov.bd', 'Rahim', 'Uddin',   'hash3', '01733333333', '2026-01-15'),
('sara@example.com', 'Sara',  'Ahmed',   'hash4', '01744444444', '2026-01-01');

INSERT INTO `ORGANIZATION` (`Name`,`Type`,`ContactEmail`,`ContactPhone`) VALUES
('Dhaka City Corporation','Roads & Transport','info@dcc.gov.bd','0255555555');

INSERT INTO `CITIZEN` VALUES (1, 72.50), (2, 40.00);
INSERT INTO `AUTHORITY_REP` VALUES (3, 1, 1);
INSERT INTO `MODERATOR` VALUES (4, 2);

INSERT INTO `AREA` (`Name`,`CenterLatitude`,`CenterLongitude`,`LeadModeratorID`,`AssignedSince`) VALUES
('Mohakhali', 23.777176, 90.399452, 4, '2026-01-20');

INSERT INTO `AREA_EMERGENCY_CONTACT` VALUES
(1,'Police','999'), (1,'Fire Service','199');

INSERT INTO `CATEGORY` (`Name`,`Description`,`MapColor`,`IsOther`) VALUES
('Road Damage','Potholes and broken roads','#E67E22',0),
('Theft','Theft and burglary','#C0392B',0);

INSERT INTO `ISSUE_CATEGORY` VALUES (1,'Roads & Transport');
INSERT INTO `CRIME_CATEGORY` VALUES (2,3);

INSERT INTO `REPORT`
(`Title`,`Description`,`IncidentDateTime`,`SubmittedAt`,`Latitude`,`Longitude`,`AddressText`,`Status`,`IsAnonymous`,`ReporterID`,`AreaID`,`OrgID`,`AssignedAt`) VALUES
('Large pothole on main road','Deep pothole near the bus stop.','2026-03-01 08:30:00','2026-03-01 09:00:00',23.7780,90.4000,'Mohakhali Bus Stand','Under Review',0,1,1,1,'2026-03-02 10:00:00'),
('Phone snatching','Phone snatched near the market.','2026-03-05 19:15:00','2026-03-05 20:00:00',23.7770,90.3990,'Mohakhali Market','Submitted',1,2,1,NULL,NULL);

INSERT INTO `CITY_ISSUE` VALUES (1,'Medium',1);
INSERT INTO `CRIME_REPORT` VALUES (2,'DMP-2026-001','Open',2);

INSERT INTO `STATUS_HISTORY` (`ReportID`,`HistoryNo`,`OldStatus`,`NewStatus`,`ChangedAt`,`Note`,`ChangedByID`) VALUES
(1,1,'Submitted','Under Review','2026-03-02 10:00:00','Assigned to DCC',4);

INSERT INTO `COMMENT` (`Text`,`CreatedAt`,`AuthorID`,`ReportID`,`ParentCommentID`) VALUES
('I saw this too, it is getting worse.','2026-03-02 12:00:00',2,1,NULL),
('Repair team has been notified.','2026-03-03 09:30:00',3,1,1);

INSERT INTO `CONFIRMS` VALUES (2,1,'2026-03-02 12:05:00','Still present');

INSERT INTO `FLAG` (`Reason`,`CreatedAt`,`ResolutionStatus`,`FiledByID`,`ReportID`) VALUES
('Possible duplicate report','2026-03-06 08:00:00','Pending',1,2);

INSERT INTO `OFFICIAL_NOTICE` (`Title`,`Body`,`PublishedAt`,`OrgID`,`AreaID`) VALUES
('Road repair schedule','Repairs on the main road start next week.','2026-03-04 09:00:00',1,1);

INSERT INTO `SUBSCRIBES_TO` VALUES (1,1,1,'2026-02-01 10:00:00');

INSERT INTO `NOTIFICATION` (`UserID`,`NotificationNo`,`Reason`,`CreatedAt`,`IsRead`,`ActorID`,`ReportID`,`NoticeID`) VALUES
(1,1,'Your report status changed','2026-03-02 10:01:00',0,4,1,NULL),
(1,2,'New official notice in your area','2026-03-04 09:01:00',0,NULL,NULL,1);

INSERT INTO `USER` (`UserID`,`Email`,`FirstName`,`LastName`,`PasswordHash`,`Phone`,`JoinDate`) VALUES
(5, 'citizen1', 'citizen1', '', '$2y$10$jofLjsL.qnF1vw9bmRoepOEsNREHgpnZSkS2YSlheMwuHlgFKN5ze', '01755555555', '2026-01-10'),
(6, 'authority1', 'authority1', '', '$2y$10$k/DSgm/Z5jRRXSnyyqn3qelVipxzP7k7xVbckJ5NCkIFQd9r99vou', '01766666666', '2026-01-10');

INSERT INTO `ORGANIZATION` (`OrgID`,`Name`,`Type`,`ContactEmail`,`ContactPhone`) VALUES
(2, 'Merul Fire Station', 'Fire Service', '', '0299999999');

INSERT INTO `CITIZEN` VALUES (5, 0);
INSERT INTO `AUTHORITY_REP` VALUES (6, 1, 2);

INSERT INTO `AREA` (`AreaID`,`Name`,`CenterLatitude`,`CenterLongitude`) VALUES
(2, 'Merul Badda', 23.780600, 90.426700),
(3, 'Malibagh', 23.751600, 90.414300),
(4, 'Rampura', 23.761900, 90.421300),
(5, 'Badda', 23.784000, 90.425000),
(6, 'Khilgaon', 23.750000, 90.425000);

INSERT INTO `CATEGORY` (`CategoryID`,`Name`,`Description`,`MapColor`,`IsOther`) VALUES
(3, 'Fire', 'Fire', '#C0392B', 0);

INSERT INTO `ISSUE_CATEGORY` VALUES (3, 'Fire Service');
