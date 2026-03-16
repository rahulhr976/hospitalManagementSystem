-- Part 1: INSERT Logic to populate the provided data
-- Note: 'pat_dob' is not provided in the input, so we default to NULL or a placeholder.
-- 'pat_date_joined' is handled by the DB default (CURRENT_TIMESTAMP).

INSERT INTO `his_patients` (`pat_fname`, `pat_lname`, `pat_number`, `pat_addr`, `pat_phone`, `pat_age`, `pat_type`) VALUES
('Raki', 'L B', '2U5XQ', 'rakesh s/o lokeshappa ,gunjanur (v),', '8431371481', '22', 'InPatient'),
('Rakesh', 'LB', 'QH9OD', 'rakesh s/o lokeshappa ,gunjanur (v),', '07411136437', '38', 'InPatient'),
('Sanju', 'c', 'FGVS9', 'hdhhd', '693825647', '22', 'InPatient'),
('Sudhakar', 'reddy', 'Z957H', 'Raichur', '9142575836', '21', 'InPatient'),
('Abhi', 'G H', 'GFSHR', 'Haveri', '8755235686', '24', 'InPatient'),
('Raju', 'shetty', '5Z349', 'Krpete', '8473839292', '20', 'InPatient');

-- Part 2: "Logic in all fields" - A Universal Search Stored Procedure
-- This procedure takes a search term and finds matches in ANY field (Name, ID, Phone, Age, Address, Type).
-- It handles "any age" by treating age as a searchable string.

DELIMITER //

CREATE PROCEDURE `SearchPatientsUniversal`(IN searchTerm VARCHAR(255))
BEGIN
    SELECT * 
    FROM `his_patients`
    WHERE 
        `pat_fname` LIKE CONCAT('%', searchTerm, '%') OR
        `pat_lname` LIKE CONCAT('%', searchTerm, '%') OR
        `pat_number` LIKE CONCAT('%', searchTerm, '%') OR
        `pat_addr` LIKE CONCAT('%', searchTerm, '%') OR
        `pat_phone` LIKE CONCAT('%', searchTerm, '%') OR
        `pat_age` LIKE CONCAT('%', searchTerm, '%') OR
        `pat_type` LIKE CONCAT('%', searchTerm, '%');
END //

DELIMITER ;

-- Example Usage:
-- CALL SearchPatientsUniversal('22'); -- Logic filtering by Age "22"
-- CALL SearchPatientsUniversal('Raki'); -- Logic filtering by Name
-- CALL SearchPatientsUniversal('InPatient'); -- Logic filtering by Type
