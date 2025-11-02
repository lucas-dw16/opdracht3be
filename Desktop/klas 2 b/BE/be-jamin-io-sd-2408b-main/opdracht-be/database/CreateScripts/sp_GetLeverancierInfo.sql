DROP PROCEDURE IF EXISTS sp_GetLeverancierInfo;

DELIMITER //

CREATE PROCEDURE sp_GetLeverancierInfo(IN p_productId BIGINT)
BEGIN
    SELECT PROD.Naam,
           PPLE.DatumLevering,
           PPLE.Aantal,
           PPLE.DatumEerstVolgendeLevering,
           MAGA.AantalAanwezig
    FROM productperleverancier PPLE
    JOIN product PROD ON PPLE.ProductId = PROD.Id
    LEFT JOIN magazijn MAGA ON PROD.Id = MAGA.ProductId
    WHERE PPLE.ProductId = p_productId;
END //

DELIMITER ;
