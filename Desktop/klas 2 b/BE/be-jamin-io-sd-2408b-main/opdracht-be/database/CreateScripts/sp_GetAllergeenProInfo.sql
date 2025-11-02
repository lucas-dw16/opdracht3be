DELIMITER $$

DROP PROCEDURE IF EXISTS sp_GetAllergeenInfo$$

CREATE PROCEDURE sp_GetAllergeenInfo(IN p_ProductId BIGINT)
BEGIN
    SELECT 
        a.Naam,
        a.Omschrijving
    FROM productperallergeen pa
    JOIN allergeen a ON pa.AllergeenId = a.Id
    WHERE pa.ProductId = p_ProductId;
END$$

DELIMITER ;
