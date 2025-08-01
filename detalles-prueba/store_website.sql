DROP TABLE IF EXISTS `store_website`;
CREATE TABLE IF NOT EXISTS `store_website` (
  `website_id` smallint unsigned NOT NULL AUTO_INCREMENT COMMENT 'Website ID',
  `code` varchar(32) DEFAULT NULL COMMENT 'Code',
  `name` varchar(64) DEFAULT NULL COMMENT 'Website Name',  
  PRIMARY KEY (`website_id`),
  UNIQUE KEY `STORE_WEBSITE_CODE` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb3 COMMENT='Websites';

DELETE FROM `store_website`;

INSERT INTO `store_website` (`website_id`, `code`, `name`) VALUES
	(0, 'admin', 'Admin'),
	(1, 'es', 'Península y Baleares'),
	(2, 'pt', 'Portugal'),
	(3, 'it', 'Italia'),
	(4, 'fr', 'Francia'),
	(5, 'ea', 'Ceuta y Melilla'),
	(6, 'ic', 'Islas Canarias');
	
