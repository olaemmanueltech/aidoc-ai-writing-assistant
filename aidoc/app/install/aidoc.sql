/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

CREATE TABLE IF NOT EXISTS `aamarpay_settings` (
  `aamarpay_id` int NOT NULL AUTO_INCREMENT,
  `aamarpay_status` int DEFAULT NULL,
  `aamarpay_url` varchar(255) DEFAULT NULL,
  `aamarpay_verification_url` varchar(255) DEFAULT NULL,
  `aamarpay_store_id` varchar(255) DEFAULT NULL,
  `aamarpay_signature_key` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`aamarpay_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `aamarpay_settings` DISABLE KEYS */;
INSERT INTO `aamarpay_settings` (`aamarpay_id`, `aamarpay_status`, `aamarpay_url`, `aamarpay_verification_url`, `aamarpay_store_id`, `aamarpay_signature_key`) VALUES
	(1, 1, 'https://secure.aamarpay.com/request.php', 'https://secure.aamarpay.com/api/v1/trxcheck/request.php', NULL, NULL),
	(2, 0, 'https://sandbox.aamarpay.com/request.php', 'https://sandbox.aamarpay.com/api/v1/trxcheck/request.php', NULL, NULL);
/*!40000 ALTER TABLE `aamarpay_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `affiliates` (
  `affiliate_id` int NOT NULL AUTO_INCREMENT,
  `affiliate_uid` varchar(50) NOT NULL,
  `user_id` int NOT NULL,
  `affiliate_rule_id` int NOT NULL,
  `affiliate_commission_rate` int NOT NULL,
  `subscription_id` int NOT NULL,
  `affiliate_date_added` datetime NOT NULL,
  PRIMARY KEY (`affiliate_id`) USING BTREE,
  UNIQUE KEY `subscription_id` (`subscription_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `affiliates` DISABLE KEYS */;
/*!40000 ALTER TABLE `affiliates` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `affiliate_rules` (
  `affiliate_rule_id` int NOT NULL AUTO_INCREMENT,
  `affiliate_rule` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`affiliate_rule_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `affiliate_rules` DISABLE KEYS */;
INSERT INTO `affiliate_rules` (`affiliate_rule_id`, `affiliate_rule`) VALUES
	(1, 'First Purchase Only'),
	(2, 'All Purchases');
/*!40000 ALTER TABLE `affiliate_rules` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `authorize_net_settings` (
  `authorize_net_id` int NOT NULL AUTO_INCREMENT,
  `authorize_net_status` int NOT NULL,
  `authorize_net_login_id` varchar(200) NOT NULL,
  `authorize_net_transaction_key` varchar(200) NOT NULL,
  PRIMARY KEY (`authorize_net_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `authorize_net_settings` DISABLE KEYS */;
INSERT INTO `authorize_net_settings` (`authorize_net_id`, `authorize_net_status`, `authorize_net_login_id`, `authorize_net_transaction_key`) VALUES
	(1, 1, '', ''),
	(2, 0, '', '');
/*!40000 ALTER TABLE `authorize_net_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `coinbase_settings` (
  `coinbase_id` int NOT NULL AUTO_INCREMENT,
  `coinbase_status` int DEFAULT NULL,
  `coinbase_url` varchar(255) DEFAULT NULL,
  `coinbase_api_key` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`coinbase_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `coinbase_settings` DISABLE KEYS */;
/*!40000 ALTER TABLE `coinbase_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `company` (
  `company_id` int NOT NULL AUTO_INCREMENT,
  `company_name` varchar(100) DEFAULT NULL,
  `company_street` longtext,
  `company_city` varchar(255) DEFAULT NULL,
  `company_state` varchar(255) DEFAULT NULL,
  `company_zip` varchar(255) DEFAULT NULL,
  `company_country_id` int DEFAULT NULL,
  `company_tax` int DEFAULT NULL,
  `company_phone` varchar(20) DEFAULT NULL,
  `company_email` varchar(200) DEFAULT NULL,
  `company_website` varchar(200) DEFAULT NULL,
  `company_website_title` varchar(200) DEFAULT NULL,
  `company_website_logo` varchar(200) DEFAULT 'default_logo.png',
  `company_website_description` longtext,
  `company_website_keywords` longtext,
  `company_website_favicon` varchar(200) DEFAULT NULL,
  `company_primary_colour` varchar(200) DEFAULT NULL,
  `company_primary_colour_rgb` varchar(200) DEFAULT NULL,
  `company_theme_selector` int DEFAULT '1',
  `company_banner` varchar(200) DEFAULT 'default_logo.png',
  `company_title` varchar(255) DEFAULT NULL,
  `company_subtitle` longtext,
  `company_features_heading` varchar(255) DEFAULT NULL,
  `company_features_subheading` varchar(255) DEFAULT NULL,
  `company_testimonials_heading` varchar(255) DEFAULT NULL,
  `company_testimonials_subheading` varchar(255) DEFAULT NULL,
  `company_team_members_heading` varchar(255) DEFAULT NULL,
  `company_team_members_subheading` varchar(255) DEFAULT NULL,
  `company_tawk_to_script` longtext,
  `company_passkey` varchar(200) DEFAULT NULL,
  `company_status` int DEFAULT NULL,
  `company_date_added` datetime DEFAULT NULL,
  `company_logo` varchar(200) DEFAULT 'default_company.png',
  `company_post_status` int DEFAULT '0',
  PRIMARY KEY (`company_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `company` DISABLE KEYS */;
INSERT INTO `company` (`company_id`, `company_name`, `company_street`, `company_city`, `company_state`, `company_zip`, `company_country_id`, `company_tax`, `company_phone`, `company_email`, `company_website`, `company_website_title`, `company_website_logo`, `company_website_description`, `company_website_keywords`, `company_website_favicon`, `company_primary_colour`, `company_primary_colour_rgb`, `company_theme_selector`, `company_banner`, `company_title`, `company_subtitle`, `company_features_heading`, `company_features_subheading`, `company_testimonials_heading`, `company_testimonials_subheading`, `company_team_members_heading`, `company_team_members_subheading`, `company_tawk_to_script`, `company_passkey`, `company_status`, `company_date_added`, `company_logo`, `company_post_status`) VALUES
	(1, 'Aidoc', '', '', '', '', 1, 0, '', '', '', '', '', '', '', '', NULL, NULL, 0, '', NULL, NULL, '', '', '', '', '', '', '', '', 1, '2023-03-08 09:13:08', '', 1);
/*!40000 ALTER TABLE `company` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `countries` (
  `country_id` int NOT NULL AUTO_INCREMENT,
  `iso2` char(2) DEFAULT NULL,
  `short_name` varchar(80) NOT NULL DEFAULT '',
  `long_name` varchar(80) NOT NULL DEFAULT '',
  `iso3` char(3) DEFAULT NULL,
  `numcode` varchar(6) DEFAULT NULL,
  `un_member` varchar(12) DEFAULT NULL,
  `calling_code` varchar(8) DEFAULT NULL,
  `cctld` varchar(5) DEFAULT NULL,
  PRIMARY KEY (`country_id`)
) ENGINE=MyISAM AUTO_INCREMENT=251 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `countries` DISABLE KEYS */;
INSERT INTO `countries` (`country_id`, `iso2`, `short_name`, `long_name`, `iso3`, `numcode`, `un_member`, `calling_code`, `cctld`) VALUES
	(1, 'AF', 'Afghanistan', 'Islamic Republic of Afghanistan', 'AFG', '004', 'yes', '93', '.af'),
	(2, 'AX', 'Aland Islands', '&Aring;land Islands', 'ALA', '248', 'no', '358', '.ax'),
	(3, 'AL', 'Albania', 'Republic of Albania', 'ALB', '008', 'yes', '355', '.al'),
	(4, 'DZ', 'Algeria', 'People\'s Democratic Republic of Algeria', 'DZA', '012', 'yes', '213', '.dz'),
	(5, 'AS', 'American Samoa', 'American Samoa', 'ASM', '016', 'no', '1+684', '.as'),
	(6, 'AD', 'Andorra', 'Principality of Andorra', 'AND', '020', 'yes', '376', '.ad'),
	(7, 'AO', 'Angola', 'Republic of Angola', 'AGO', '024', 'yes', '244', '.ao'),
	(8, 'AI', 'Anguilla', 'Anguilla', 'AIA', '660', 'no', '1+264', '.ai'),
	(9, 'AQ', 'Antarctica', 'Antarctica', 'ATA', '010', 'no', '672', '.aq'),
	(10, 'AG', 'Antigua and Barbuda', 'Antigua and Barbuda', 'ATG', '028', 'yes', '1+268', '.ag'),
	(11, 'AR', 'Argentina', 'Argentine Republic', 'ARG', '032', 'yes', '54', '.ar'),
	(12, 'AM', 'Armenia', 'Republic of Armenia', 'ARM', '051', 'yes', '374', '.am'),
	(13, 'AW', 'Aruba', 'Aruba', 'ABW', '533', 'no', '297', '.aw'),
	(14, 'AU', 'Australia', 'Commonwealth of Australia', 'AUS', '036', 'yes', '61', '.au'),
	(15, 'AT', 'Austria', 'Republic of Austria', 'AUT', '040', 'yes', '43', '.at'),
	(16, 'AZ', 'Azerbaijan', 'Republic of Azerbaijan', 'AZE', '031', 'yes', '994', '.az'),
	(17, 'BS', 'Bahamas', 'Commonwealth of The Bahamas', 'BHS', '044', 'yes', '1+242', '.bs'),
	(18, 'BH', 'Bahrain', 'Kingdom of Bahrain', 'BHR', '048', 'yes', '973', '.bh'),
	(19, 'BD', 'Bangladesh', 'People\'s Republic of Bangladesh', 'BGD', '050', 'yes', '880', '.bd'),
	(20, 'BB', 'Barbados', 'Barbados', 'BRB', '052', 'yes', '1+246', '.bb'),
	(21, 'BY', 'Belarus', 'Republic of Belarus', 'BLR', '112', 'yes', '375', '.by'),
	(22, 'BE', 'Belgium', 'Kingdom of Belgium', 'BEL', '056', 'yes', '32', '.be'),
	(23, 'BZ', 'Belize', 'Belize', 'BLZ', '084', 'yes', '501', '.bz'),
	(24, 'BJ', 'Benin', 'Republic of Benin', 'BEN', '204', 'yes', '229', '.bj'),
	(25, 'BM', 'Bermuda', 'Bermuda Islands', 'BMU', '060', 'no', '1+441', '.bm'),
	(26, 'BT', 'Bhutan', 'Kingdom of Bhutan', 'BTN', '064', 'yes', '975', '.bt'),
	(27, 'BO', 'Bolivia', 'Plurinational State of Bolivia', 'BOL', '068', 'yes', '591', '.bo'),
	(28, 'BQ', 'Bonaire, Sint Eustatius and Saba', 'Bonaire, Sint Eustatius and Saba', 'BES', '535', 'no', '599', '.bq'),
	(29, 'BA', 'Bosnia and Herzegovina', 'Bosnia and Herzegovina', 'BIH', '070', 'yes', '387', '.ba'),
	(30, 'BW', 'Botswana', 'Republic of Botswana', 'BWA', '072', 'yes', '267', '.bw'),
	(31, 'BV', 'Bouvet Island', 'Bouvet Island', 'BVT', '074', 'no', 'NONE', '.bv'),
	(32, 'BR', 'Brazil', 'Federative Republic of Brazil', 'BRA', '076', 'yes', '55', '.br'),
	(33, 'IO', 'British Indian Ocean Territory', 'British Indian Ocean Territory', 'IOT', '086', 'no', '246', '.io'),
	(34, 'BN', 'Brunei', 'Brunei Darussalam', 'BRN', '096', 'yes', '673', '.bn'),
	(35, 'BG', 'Bulgaria', 'Republic of Bulgaria', 'BGR', '100', 'yes', '359', '.bg'),
	(36, 'BF', 'Burkina Faso', 'Burkina Faso', 'BFA', '854', 'yes', '226', '.bf'),
	(37, 'BI', 'Burundi', 'Republic of Burundi', 'BDI', '108', 'yes', '257', '.bi'),
	(38, 'KH', 'Cambodia', 'Kingdom of Cambodia', 'KHM', '116', 'yes', '855', '.kh'),
	(39, 'CM', 'Cameroon', 'Republic of Cameroon', 'CMR', '120', 'yes', '237', '.cm'),
	(40, 'CA', 'Canada', 'Canada', 'CAN', '124', 'yes', '1', '.ca'),
	(41, 'CV', 'Cape Verde', 'Republic of Cape Verde', 'CPV', '132', 'yes', '238', '.cv'),
	(42, 'KY', 'Cayman Islands', 'The Cayman Islands', 'CYM', '136', 'no', '1+345', '.ky'),
	(43, 'CF', 'Central African Republic', 'Central African Republic', 'CAF', '140', 'yes', '236', '.cf'),
	(44, 'TD', 'Chad', 'Republic of Chad', 'TCD', '148', 'yes', '235', '.td'),
	(45, 'CL', 'Chile', 'Republic of Chile', 'CHL', '152', 'yes', '56', '.cl'),
	(46, 'CN', 'China', 'People\'s Republic of China', 'CHN', '156', 'yes', '86', '.cn'),
	(47, 'CX', 'Christmas Island', 'Christmas Island', 'CXR', '162', 'no', '61', '.cx'),
	(48, 'CC', 'Cocos (Keeling) Islands', 'Cocos (Keeling) Islands', 'CCK', '166', 'no', '61', '.cc'),
	(49, 'CO', 'Colombia', 'Republic of Colombia', 'COL', '170', 'yes', '57', '.co'),
	(50, 'KM', 'Comoros', 'Union of the Comoros', 'COM', '174', 'yes', '269', '.km'),
	(51, 'CG', 'Congo', 'Republic of the Congo', 'COG', '178', 'yes', '242', '.cg'),
	(52, 'CK', 'Cook Islands', 'Cook Islands', 'COK', '184', 'some', '682', '.ck'),
	(53, 'CR', 'Costa Rica', 'Republic of Costa Rica', 'CRI', '188', 'yes', '506', '.cr'),
	(54, 'CI', 'Cote d\'ivoire (Ivory Coast)', 'Republic of C&ocirc;te D\'Ivoire (Ivory Coast)', 'CIV', '384', 'yes', '225', '.ci'),
	(55, 'HR', 'Croatia', 'Republic of Croatia', 'HRV', '191', 'yes', '385', '.hr'),
	(56, 'CU', 'Cuba', 'Republic of Cuba', 'CUB', '192', 'yes', '53', '.cu'),
	(57, 'CW', 'Curacao', 'Cura&ccedil;ao', 'CUW', '531', 'no', '599', '.cw'),
	(58, 'CY', 'Cyprus', 'Republic of Cyprus', 'CYP', '196', 'yes', '357', '.cy'),
	(59, 'CZ', 'Czech Republic', 'Czech Republic', 'CZE', '203', 'yes', '420', '.cz'),
	(60, 'CD', 'Democratic Republic of the Congo', 'Democratic Republic of the Congo', 'COD', '180', 'yes', '243', '.cd'),
	(61, 'DK', 'Denmark', 'Kingdom of Denmark', 'DNK', '208', 'yes', '45', '.dk'),
	(62, 'DJ', 'Djibouti', 'Republic of Djibouti', 'DJI', '262', 'yes', '253', '.dj'),
	(63, 'DM', 'Dominica', 'Commonwealth of Dominica', 'DMA', '212', 'yes', '1+767', '.dm'),
	(64, 'DO', 'Dominican Republic', 'Dominican Republic', 'DOM', '214', 'yes', '1+809, 8', '.do'),
	(65, 'EC', 'Ecuador', 'Republic of Ecuador', 'ECU', '218', 'yes', '593', '.ec'),
	(66, 'EG', 'Egypt', 'Arab Republic of Egypt', 'EGY', '818', 'yes', '20', '.eg'),
	(67, 'SV', 'El Salvador', 'Republic of El Salvador', 'SLV', '222', 'yes', '503', '.sv'),
	(68, 'GQ', 'Equatorial Guinea', 'Republic of Equatorial Guinea', 'GNQ', '226', 'yes', '240', '.gq'),
	(69, 'ER', 'Eritrea', 'State of Eritrea', 'ERI', '232', 'yes', '291', '.er'),
	(70, 'EE', 'Estonia', 'Republic of Estonia', 'EST', '233', 'yes', '372', '.ee'),
	(71, 'ET', 'Ethiopia', 'Federal Democratic Republic of Ethiopia', 'ETH', '231', 'yes', '251', '.et'),
	(72, 'FK', 'Falkland Islands (Malvinas)', 'The Falkland Islands (Malvinas)', 'FLK', '238', 'no', '500', '.fk'),
	(73, 'FO', 'Faroe Islands', 'The Faroe Islands', 'FRO', '234', 'no', '298', '.fo'),
	(74, 'FJ', 'Fiji', 'Republic of Fiji', 'FJI', '242', 'yes', '679', '.fj'),
	(75, 'FI', 'Finland', 'Republic of Finland', 'FIN', '246', 'yes', '358', '.fi'),
	(76, 'FR', 'France', 'French Republic', 'FRA', '250', 'yes', '33', '.fr'),
	(77, 'GF', 'French Guiana', 'French Guiana', 'GUF', '254', 'no', '594', '.gf'),
	(78, 'PF', 'French Polynesia', 'French Polynesia', 'PYF', '258', 'no', '689', '.pf'),
	(79, 'TF', 'French Southern Territories', 'French Southern Territories', 'ATF', '260', 'no', NULL, '.tf'),
	(80, 'GA', 'Gabon', 'Gabonese Republic', 'GAB', '266', 'yes', '241', '.ga'),
	(81, 'GM', 'Gambia', 'Republic of The Gambia', 'GMB', '270', 'yes', '220', '.gm'),
	(82, 'GE', 'Georgia', 'Georgia', 'GEO', '268', 'yes', '995', '.ge'),
	(83, 'DE', 'Germany', 'Federal Republic of Germany', 'DEU', '276', 'yes', '49', '.de'),
	(84, 'GH', 'Ghana', 'Republic of Ghana', 'GHA', '288', 'yes', '233', '.gh'),
	(85, 'GI', 'Gibraltar', 'Gibraltar', 'GIB', '292', 'no', '350', '.gi'),
	(86, 'GR', 'Greece', 'Hellenic Republic', 'GRC', '300', 'yes', '30', '.gr'),
	(87, 'GL', 'Greenland', 'Greenland', 'GRL', '304', 'no', '299', '.gl'),
	(88, 'GD', 'Grenada', 'Grenada', 'GRD', '308', 'yes', '1+473', '.gd'),
	(89, 'GP', 'Guadaloupe', 'Guadeloupe', 'GLP', '312', 'no', '590', '.gp'),
	(90, 'GU', 'Guam', 'Guam', 'GUM', '316', 'no', '1+671', '.gu'),
	(91, 'GT', 'Guatemala', 'Republic of Guatemala', 'GTM', '320', 'yes', '502', '.gt'),
	(92, 'GG', 'Guernsey', 'Guernsey', 'GGY', '831', 'no', '44', '.gg'),
	(93, 'GN', 'Guinea', 'Republic of Guinea', 'GIN', '324', 'yes', '224', '.gn'),
	(94, 'GW', 'Guinea-Bissau', 'Republic of Guinea-Bissau', 'GNB', '624', 'yes', '245', '.gw'),
	(95, 'GY', 'Guyana', 'Co-operative Republic of Guyana', 'GUY', '328', 'yes', '592', '.gy'),
	(96, 'HT', 'Haiti', 'Republic of Haiti', 'HTI', '332', 'yes', '509', '.ht'),
	(97, 'HM', 'Heard Island and McDonald Islands', 'Heard Island and McDonald Islands', 'HMD', '334', 'no', 'NONE', '.hm'),
	(98, 'HN', 'Honduras', 'Republic of Honduras', 'HND', '340', 'yes', '504', '.hn'),
	(99, 'HK', 'Hong Kong', 'Hong Kong', 'HKG', '344', 'no', '852', '.hk'),
	(100, 'HU', 'Hungary', 'Hungary', 'HUN', '348', 'yes', '36', '.hu'),
	(101, 'IS', 'Iceland', 'Republic of Iceland', 'ISL', '352', 'yes', '354', '.is'),
	(102, 'IN', 'India', 'Republic of India', 'IND', '356', 'yes', '91', '.in'),
	(103, 'ID', 'Indonesia', 'Republic of Indonesia', 'IDN', '360', 'yes', '62', '.id'),
	(104, 'IR', 'Iran', 'Islamic Republic of Iran', 'IRN', '364', 'yes', '98', '.ir'),
	(105, 'IQ', 'Iraq', 'Republic of Iraq', 'IRQ', '368', 'yes', '964', '.iq'),
	(106, 'IE', 'Ireland', 'Ireland', 'IRL', '372', 'yes', '353', '.ie'),
	(107, 'IM', 'Isle of Man', 'Isle of Man', 'IMN', '833', 'no', '44', '.im'),
	(108, 'IL', 'Israel', 'State of Israel', 'ISR', '376', 'yes', '972', '.il'),
	(109, 'IT', 'Italy', 'Italian Republic', 'ITA', '380', 'yes', '39', '.jm'),
	(110, 'JM', 'Jamaica', 'Jamaica', 'JAM', '388', 'yes', '1+876', '.jm'),
	(111, 'JP', 'Japan', 'Japan', 'JPN', '392', 'yes', '81', '.jp'),
	(112, 'JE', 'Jersey', 'The Bailiwick of Jersey', 'JEY', '832', 'no', '44', '.je'),
	(113, 'JO', 'Jordan', 'Hashemite Kingdom of Jordan', 'JOR', '400', 'yes', '962', '.jo'),
	(114, 'KZ', 'Kazakhstan', 'Republic of Kazakhstan', 'KAZ', '398', 'yes', '7', '.kz'),
	(115, 'KE', 'Kenya', 'Republic of Kenya', 'KEN', '404', 'yes', '254', '.ke'),
	(116, 'KI', 'Kiribati', 'Republic of Kiribati', 'KIR', '296', 'yes', '686', '.ki'),
	(117, 'XK', 'Kosovo', 'Republic of Kosovo', '---', '---', 'some', '381', ''),
	(118, 'KW', 'Kuwait', 'State of Kuwait', 'KWT', '414', 'yes', '965', '.kw'),
	(119, 'KG', 'Kyrgyzstan', 'Kyrgyz Republic', 'KGZ', '417', 'yes', '996', '.kg'),
	(120, 'LA', 'Laos', 'Lao People\'s Democratic Republic', 'LAO', '418', 'yes', '856', '.la'),
	(121, 'LV', 'Latvia', 'Republic of Latvia', 'LVA', '428', 'yes', '371', '.lv'),
	(122, 'LB', 'Lebanon', 'Republic of Lebanon', 'LBN', '422', 'yes', '961', '.lb'),
	(123, 'LS', 'Lesotho', 'Kingdom of Lesotho', 'LSO', '426', 'yes', '266', '.ls'),
	(124, 'LR', 'Liberia', 'Republic of Liberia', 'LBR', '430', 'yes', '231', '.lr'),
	(125, 'LY', 'Libya', 'Libya', 'LBY', '434', 'yes', '218', '.ly'),
	(126, 'LI', 'Liechtenstein', 'Principality of Liechtenstein', 'LIE', '438', 'yes', '423', '.li'),
	(127, 'LT', 'Lithuania', 'Republic of Lithuania', 'LTU', '440', 'yes', '370', '.lt'),
	(128, 'LU', 'Luxembourg', 'Grand Duchy of Luxembourg', 'LUX', '442', 'yes', '352', '.lu'),
	(129, 'MO', 'Macao', 'The Macao Special Administrative Region', 'MAC', '446', 'no', '853', '.mo'),
	(130, 'MK', 'Macedonia', 'The Former Yugoslav Republic of Macedonia', 'MKD', '807', 'yes', '389', '.mk'),
	(131, 'MG', 'Madagascar', 'Republic of Madagascar', 'MDG', '450', 'yes', '261', '.mg'),
	(132, 'MW', 'Malawi', 'Republic of Malawi', 'MWI', '454', 'yes', '265', '.mw'),
	(133, 'MY', 'Malaysia', 'Malaysia', 'MYS', '458', 'yes', '60', '.my'),
	(134, 'MV', 'Maldives', 'Republic of Maldives', 'MDV', '462', 'yes', '960', '.mv'),
	(135, 'ML', 'Mali', 'Republic of Mali', 'MLI', '466', 'yes', '223', '.ml'),
	(136, 'MT', 'Malta', 'Republic of Malta', 'MLT', '470', 'yes', '356', '.mt'),
	(137, 'MH', 'Marshall Islands', 'Republic of the Marshall Islands', 'MHL', '584', 'yes', '692', '.mh'),
	(138, 'MQ', 'Martinique', 'Martinique', 'MTQ', '474', 'no', '596', '.mq'),
	(139, 'MR', 'Mauritania', 'Islamic Republic of Mauritania', 'MRT', '478', 'yes', '222', '.mr'),
	(140, 'MU', 'Mauritius', 'Republic of Mauritius', 'MUS', '480', 'yes', '230', '.mu'),
	(141, 'YT', 'Mayotte', 'Mayotte', 'MYT', '175', 'no', '262', '.yt'),
	(142, 'MX', 'Mexico', 'United Mexican States', 'MEX', '484', 'yes', '52', '.mx'),
	(143, 'FM', 'Micronesia', 'Federated States of Micronesia', 'FSM', '583', 'yes', '691', '.fm'),
	(144, 'MD', 'Moldava', 'Republic of Moldova', 'MDA', '498', 'yes', '373', '.md'),
	(145, 'MC', 'Monaco', 'Principality of Monaco', 'MCO', '492', 'yes', '377', '.mc'),
	(146, 'MN', 'Mongolia', 'Mongolia', 'MNG', '496', 'yes', '976', '.mn'),
	(147, 'ME', 'Montenegro', 'Montenegro', 'MNE', '499', 'yes', '382', '.me'),
	(148, 'MS', 'Montserrat', 'Montserrat', 'MSR', '500', 'no', '1+664', '.ms'),
	(149, 'MA', 'Morocco', 'Kingdom of Morocco', 'MAR', '504', 'yes', '212', '.ma'),
	(150, 'MZ', 'Mozambique', 'Republic of Mozambique', 'MOZ', '508', 'yes', '258', '.mz'),
	(151, 'MM', 'Myanmar (Burma)', 'Republic of the Union of Myanmar', 'MMR', '104', 'yes', '95', '.mm'),
	(152, 'NA', 'Namibia', 'Republic of Namibia', 'NAM', '516', 'yes', '264', '.na'),
	(153, 'NR', 'Nauru', 'Republic of Nauru', 'NRU', '520', 'yes', '674', '.nr'),
	(154, 'NP', 'Nepal', 'Federal Democratic Republic of Nepal', 'NPL', '524', 'yes', '977', '.np'),
	(155, 'NL', 'Netherlands', 'Kingdom of the Netherlands', 'NLD', '528', 'yes', '31', '.nl'),
	(156, 'NC', 'New Caledonia', 'New Caledonia', 'NCL', '540', 'no', '687', '.nc'),
	(157, 'NZ', 'New Zealand', 'New Zealand', 'NZL', '554', 'yes', '64', '.nz'),
	(158, 'NI', 'Nicaragua', 'Republic of Nicaragua', 'NIC', '558', 'yes', '505', '.ni'),
	(159, 'NE', 'Niger', 'Republic of Niger', 'NER', '562', 'yes', '227', '.ne'),
	(160, 'NG', 'Nigeria', 'Federal Republic of Nigeria', 'NGA', '566', 'yes', '234', '.ng'),
	(161, 'NU', 'Niue', 'Niue', 'NIU', '570', 'some', '683', '.nu'),
	(162, 'NF', 'Norfolk Island', 'Norfolk Island', 'NFK', '574', 'no', '672', '.nf'),
	(163, 'KP', 'North Korea', 'Democratic People\'s Republic of Korea', 'PRK', '408', 'yes', '850', '.kp'),
	(164, 'MP', 'Northern Mariana Islands', 'Northern Mariana Islands', 'MNP', '580', 'no', '1+670', '.mp'),
	(165, 'NO', 'Norway', 'Kingdom of Norway', 'NOR', '578', 'yes', '47', '.no'),
	(166, 'OM', 'Oman', 'Sultanate of Oman', 'OMN', '512', 'yes', '968', '.om'),
	(167, 'PK', 'Pakistan', 'Islamic Republic of Pakistan', 'PAK', '586', 'yes', '92', '.pk'),
	(168, 'PW', 'Palau', 'Republic of Palau', 'PLW', '585', 'yes', '680', '.pw'),
	(169, 'PS', 'Palestine', 'State of Palestine (or Occupied Palestinian Territory)', 'PSE', '275', 'some', '970', '.ps'),
	(170, 'PA', 'Panama', 'Republic of Panama', 'PAN', '591', 'yes', '507', '.pa'),
	(171, 'PG', 'Papua New Guinea', 'Independent State of Papua New Guinea', 'PNG', '598', 'yes', '675', '.pg'),
	(172, 'PY', 'Paraguay', 'Republic of Paraguay', 'PRY', '600', 'yes', '595', '.py'),
	(173, 'PE', 'Peru', 'Republic of Peru', 'PER', '604', 'yes', '51', '.pe'),
	(174, 'PH', 'Phillipines', 'Republic of the Philippines', 'PHL', '608', 'yes', '63', '.ph'),
	(175, 'PN', 'Pitcairn', 'Pitcairn', 'PCN', '612', 'no', 'NONE', '.pn'),
	(176, 'PL', 'Poland', 'Republic of Poland', 'POL', '616', 'yes', '48', '.pl'),
	(177, 'PT', 'Portugal', 'Portuguese Republic', 'PRT', '620', 'yes', '351', '.pt'),
	(178, 'PR', 'Puerto Rico', 'Commonwealth of Puerto Rico', 'PRI', '630', 'no', '1+939', '.pr'),
	(179, 'QA', 'Qatar', 'State of Qatar', 'QAT', '634', 'yes', '974', '.qa'),
	(180, 'RE', 'Reunion', 'R&eacute;union', 'REU', '638', 'no', '262', '.re'),
	(181, 'RO', 'Romania', 'Romania', 'ROU', '642', 'yes', '40', '.ro'),
	(182, 'RU', 'Russia', 'Russian Federation', 'RUS', '643', 'yes', '7', '.ru'),
	(183, 'RW', 'Rwanda', 'Republic of Rwanda', 'RWA', '646', 'yes', '250', '.rw'),
	(184, 'BL', 'Saint Barthelemy', 'Saint Barth&eacute;lemy', 'BLM', '652', 'no', '590', '.bl'),
	(185, 'SH', 'Saint Helena', 'Saint Helena, Ascension and Tristan da Cunha', 'SHN', '654', 'no', '290', '.sh'),
	(186, 'KN', 'Saint Kitts and Nevis', 'Federation of Saint Christopher and Nevis', 'KNA', '659', 'yes', '1+869', '.kn'),
	(187, 'LC', 'Saint Lucia', 'Saint Lucia', 'LCA', '662', 'yes', '1+758', '.lc'),
	(188, 'MF', 'Saint Martin', 'Saint Martin', 'MAF', '663', 'no', '590', '.mf'),
	(189, 'PM', 'Saint Pierre and Miquelon', 'Saint Pierre and Miquelon', 'SPM', '666', 'no', '508', '.pm'),
	(190, 'VC', 'Saint Vincent and the Grenadines', 'Saint Vincent and the Grenadines', 'VCT', '670', 'yes', '1+784', '.vc'),
	(191, 'WS', 'Samoa', 'Independent State of Samoa', 'WSM', '882', 'yes', '685', '.ws'),
	(192, 'SM', 'San Marino', 'Republic of San Marino', 'SMR', '674', 'yes', '378', '.sm'),
	(193, 'ST', 'Sao Tome and Principe', 'Democratic Republic of S&atilde;o Tom&eacute; and Pr&iacute;ncipe', 'STP', '678', 'yes', '239', '.st'),
	(194, 'SA', 'Saudi Arabia', 'Kingdom of Saudi Arabia', 'SAU', '682', 'yes', '966', '.sa'),
	(195, 'SN', 'Senegal', 'Republic of Senegal', 'SEN', '686', 'yes', '221', '.sn'),
	(196, 'RS', 'Serbia', 'Republic of Serbia', 'SRB', '688', 'yes', '381', '.rs'),
	(197, 'SC', 'Seychelles', 'Republic of Seychelles', 'SYC', '690', 'yes', '248', '.sc'),
	(198, 'SL', 'Sierra Leone', 'Republic of Sierra Leone', 'SLE', '694', 'yes', '232', '.sl'),
	(199, 'SG', 'Singapore', 'Republic of Singapore', 'SGP', '702', 'yes', '65', '.sg'),
	(200, 'SX', 'Sint Maarten', 'Sint Maarten', 'SXM', '534', 'no', '1+721', '.sx'),
	(201, 'SK', 'Slovakia', 'Slovak Republic', 'SVK', '703', 'yes', '421', '.sk'),
	(202, 'SI', 'Slovenia', 'Republic of Slovenia', 'SVN', '705', 'yes', '386', '.si'),
	(203, 'SB', 'Solomon Islands', 'Solomon Islands', 'SLB', '090', 'yes', '677', '.sb'),
	(204, 'SO', 'Somalia', 'Somali Republic', 'SOM', '706', 'yes', '252', '.so'),
	(205, 'ZA', 'South Africa', 'Republic of South Africa', 'ZAF', '710', 'yes', '27', '.za'),
	(206, 'GS', 'South Georgia and the South Sandwich Islands', 'South Georgia and the South Sandwich Islands', 'SGS', '239', 'no', '500', '.gs'),
	(207, 'KR', 'South Korea', 'Republic of Korea', 'KOR', '410', 'yes', '82', '.kr'),
	(208, 'SS', 'South Sudan', 'Republic of South Sudan', 'SSD', '728', 'yes', '211', '.ss'),
	(209, 'ES', 'Spain', 'Kingdom of Spain', 'ESP', '724', 'yes', '34', '.es'),
	(210, 'LK', 'Sri Lanka', 'Democratic Socialist Republic of Sri Lanka', 'LKA', '144', 'yes', '94', '.lk'),
	(211, 'SD', 'Sudan', 'Republic of the Sudan', 'SDN', '729', 'yes', '249', '.sd'),
	(212, 'SR', 'Suriname', 'Republic of Suriname', 'SUR', '740', 'yes', '597', '.sr'),
	(213, 'SJ', 'Svalbard and Jan Mayen', 'Svalbard and Jan Mayen', 'SJM', '744', 'no', '47', '.sj'),
	(214, 'SZ', 'Swaziland', 'Kingdom of Swaziland', 'SWZ', '748', 'yes', '268', '.sz'),
	(215, 'SE', 'Sweden', 'Kingdom of Sweden', 'SWE', '752', 'yes', '46', '.se'),
	(216, 'CH', 'Switzerland', 'Swiss Confederation', 'CHE', '756', 'yes', '41', '.ch'),
	(217, 'SY', 'Syria', 'Syrian Arab Republic', 'SYR', '760', 'yes', '963', '.sy'),
	(218, 'TW', 'Taiwan', 'Republic of China (Taiwan)', 'TWN', '158', 'former', '886', '.tw'),
	(219, 'TJ', 'Tajikistan', 'Republic of Tajikistan', 'TJK', '762', 'yes', '992', '.tj'),
	(220, 'TZ', 'Tanzania', 'United Republic of Tanzania', 'TZA', '834', 'yes', '255', '.tz'),
	(221, 'TH', 'Thailand', 'Kingdom of Thailand', 'THA', '764', 'yes', '66', '.th'),
	(222, 'TL', 'Timor-Leste (East Timor)', 'Democratic Republic of Timor-Leste', 'TLS', '626', 'yes', '670', '.tl'),
	(223, 'TG', 'Togo', 'Togolese Republic', 'TGO', '768', 'yes', '228', '.tg'),
	(224, 'TK', 'Tokelau', 'Tokelau', 'TKL', '772', 'no', '690', '.tk'),
	(225, 'TO', 'Tonga', 'Kingdom of Tonga', 'TON', '776', 'yes', '676', '.to'),
	(226, 'TT', 'Trinidad and Tobago', 'Republic of Trinidad and Tobago', 'TTO', '780', 'yes', '1+868', '.tt'),
	(227, 'TN', 'Tunisia', 'Republic of Tunisia', 'TUN', '788', 'yes', '216', '.tn'),
	(228, 'TR', 'Turkey', 'Republic of Turkey', 'TUR', '792', 'yes', '90', '.tr'),
	(229, 'TM', 'Turkmenistan', 'Turkmenistan', 'TKM', '795', 'yes', '993', '.tm'),
	(230, 'TC', 'Turks and Caicos Islands', 'Turks and Caicos Islands', 'TCA', '796', 'no', '1+649', '.tc'),
	(231, 'TV', 'Tuvalu', 'Tuvalu', 'TUV', '798', 'yes', '688', '.tv'),
	(232, 'UG', 'Uganda', 'Republic of Uganda', 'UGA', '800', 'yes', '256', '.ug'),
	(233, 'UA', 'Ukraine', 'Ukraine', 'UKR', '804', 'yes', '380', '.ua'),
	(234, 'AE', 'United Arab Emirates', 'United Arab Emirates', 'ARE', '784', 'yes', '971', '.ae'),
	(235, 'GB', 'United Kingdom', 'United Kingdom of Great Britain and Nothern Ireland', 'GBR', '826', 'yes', '44', '.uk'),
	(236, 'US', 'United States', 'United States of America', 'USA', '840', 'yes', '1', '.us'),
	(237, 'UM', 'United States Minor Outlying Islands', 'United States Minor Outlying Islands', 'UMI', '581', 'no', 'NONE', 'NONE'),
	(238, 'UY', 'Uruguay', 'Eastern Republic of Uruguay', 'URY', '858', 'yes', '598', '.uy'),
	(239, 'UZ', 'Uzbekistan', 'Republic of Uzbekistan', 'UZB', '860', 'yes', '998', '.uz'),
	(240, 'VU', 'Vanuatu', 'Republic of Vanuatu', 'VUT', '548', 'yes', '678', '.vu'),
	(241, 'VA', 'Vatican City', 'State of the Vatican City', 'VAT', '336', 'no', '39', '.va'),
	(242, 'VE', 'Venezuela', 'Bolivarian Republic of Venezuela', 'VEN', '862', 'yes', '58', '.ve'),
	(243, 'VN', 'Vietnam', 'Socialist Republic of Vietnam', 'VNM', '704', 'yes', '84', '.vn'),
	(244, 'VG', 'Virgin Islands, British', 'British Virgin Islands', 'VGB', '092', 'no', '1+284', '.vg'),
	(245, 'VI', 'Virgin Islands, US', 'Virgin Islands of the United States', 'VIR', '850', 'no', '1+340', '.vi'),
	(246, 'WF', 'Wallis and Futuna', 'Wallis and Futuna', 'WLF', '876', 'no', '681', '.wf'),
	(247, 'EH', 'Western Sahara', 'Western Sahara', 'ESH', '732', 'no', '212', '.eh'),
	(248, 'YE', 'Yemen', 'Republic of Yemen', 'YEM', '887', 'yes', '967', '.ye'),
	(249, 'ZM', 'Zambia', 'Republic of Zambia', 'ZMB', '894', 'yes', '260', '.zm'),
	(250, 'ZW', 'Zimbabwe', 'Republic of Zimbabwe', 'ZWE', '716', 'yes', '263', '.zw');
/*!40000 ALTER TABLE `countries` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `credit_card_types` (
  `credit_card_type_id` int NOT NULL AUTO_INCREMENT,
  `credit_card_type_short_name` varchar(255) NOT NULL,
  `credit_card_type_name` varchar(255) NOT NULL,
  PRIMARY KEY (`credit_card_type_id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `credit_card_types` DISABLE KEYS */;
INSERT INTO `credit_card_types` (`credit_card_type_id`, `credit_card_type_short_name`, `credit_card_type_name`) VALUES
	(1, 'Visa', 'Visa'),
	(2, 'Visa_Installments_BR', 'Visa Installments - Brazil'),
	(3, 'Visa_Installments_MX', 'Visa Installments - Mexico'),
	(4, 'MasterCard', 'MasterCard'),
	(5, 'MasterCard_Installments_BR', 'MasterCard Installments - Brazil'),
	(6, 'MasterCard_Installments_MX', 'MasterCard Installments - Mexico'),
	(7, 'Amex', 'American Express'),
	(8, 'Amex_Installments_MX', 'American Express Installments - Mexico'),
	(9, 'Discover', 'Discover'),
	(10, 'Maestro', 'Maestro'),
	(11, 'JCB', 'JCB'),
	(12, 'ELO_Installments_BR', 'ELO Installments - Brazil');
/*!40000 ALTER TABLE `credit_card_types` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `currencies` (
  `currency_id` int NOT NULL AUTO_INCREMENT,
  `currency_iso` char(3) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT '',
  `currency_name` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  PRIMARY KEY (`currency_id`)
) ENGINE=MyISAM AUTO_INCREMENT=156 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

/*!40000 ALTER TABLE `currencies` DISABLE KEYS */;
INSERT INTO `currencies` (`currency_id`, `currency_iso`, `currency_name`) VALUES
	(1, 'KRW', '(South) Korean Won'),
	(2, 'AFA', 'Afghanistan Afghani'),
	(3, 'ALL', 'Albanian Lek'),
	(4, 'DZD', 'Algerian Dinar'),
	(5, 'ADP', 'Andorran Peseta'),
	(6, 'AOK', 'Angolan Kwanza'),
	(7, 'ARS', 'Argentine Peso'),
	(8, 'AMD', 'Armenian Dram'),
	(9, 'AWG', 'Aruban Florin'),
	(10, 'AUD', 'Australian Dollar'),
	(11, 'BSD', 'Bahamian Dollar'),
	(12, 'BHD', 'Bahraini Dinar'),
	(13, 'BDT', 'Bangladeshi Taka'),
	(14, 'BBD', 'Barbados Dollar'),
	(15, 'BZD', 'Belize Dollar'),
	(16, 'BMD', 'Bermudian Dollar'),
	(17, 'BTN', 'Bhutan Ngultrum'),
	(18, 'BOB', 'Bolivian Boliviano'),
	(19, 'BWP', 'Botswanian Pula'),
	(20, 'BRL', 'Brazilian Real'),
	(21, 'GBP', 'British Pound'),
	(22, 'BND', 'Brunei Dollar'),
	(23, 'BGN', 'Bulgarian Lev'),
	(24, 'BUK', 'Burma Kyat'),
	(25, 'BIF', 'Burundi Franc'),
	(26, 'CAD', 'Canadian Dollar'),
	(27, 'CVE', 'Cape Verde Escudo'),
	(28, 'KYD', 'Cayman Islands Dollar'),
	(29, 'CLP', 'Chilean Peso'),
	(30, 'CLF', 'Chilean Unidades de Fomento'),
	(31, 'COP', 'Colombian Peso'),
	(32, 'XOF', 'Communaut? Financi?re Africaine BCEAO - Francs'),
	(33, 'XAF', 'Communaut? Financi?re Africaine BEAC, Francs'),
	(34, 'KMF', 'Comoros Franc'),
	(35, 'XPF', 'Comptoirs Fran?ais du Pacifique Francs'),
	(36, 'CRC', 'Costa Rican Colon'),
	(37, 'CUP', 'Cuban Peso'),
	(38, 'CYP', 'Cyprus Pound'),
	(39, 'CZK', 'Czech Republic Koruna'),
	(40, 'DKK', 'Danish Krone'),
	(41, 'YDD', 'Democratic Yemeni Dinar'),
	(42, 'DOP', 'Dominican Peso'),
	(43, 'XCD', 'East Caribbean Dollar'),
	(44, 'TPE', 'East Timor Escudo'),
	(45, 'ECS', 'Ecuador Sucre'),
	(46, 'EGP', 'Egyptian Pound'),
	(47, 'SVC', 'El Salvador Colon'),
	(48, 'EEK', 'Estonian Kroon (EEK)'),
	(49, 'ETB', 'Ethiopian Birr'),
	(50, 'EUR', 'Euro'),
	(51, 'FKP', 'Falkland Islands Pound'),
	(52, 'FJD', 'Fiji Dollar'),
	(53, 'GMD', 'Gambian Dalasi'),
	(54, 'GHC', 'Ghanaian Cedi'),
	(55, 'GIP', 'Gibraltar Pound'),
	(56, 'XAU', 'Gold, Ounces'),
	(57, 'GTQ', 'Guatemalan Quetzal'),
	(58, 'GNF', 'Guinea Franc'),
	(59, 'GWP', 'Guinea-Bissau Peso'),
	(60, 'GYD', 'Guyanan Dollar'),
	(61, 'HTG', 'Haitian Gourde'),
	(62, 'HNL', 'Honduran Lempira'),
	(63, 'HKD', 'Hong Kong Dollar'),
	(64, 'HUF', 'Hungarian Forint'),
	(65, 'INR', 'Indian Rupee'),
	(66, 'IDR', 'Indonesian Rupiah'),
	(67, 'XDR', 'International Monetary Fund (IMF) Special Drawing Rights'),
	(68, 'IRR', 'Iranian Rial'),
	(69, 'IQD', 'Iraqi Dinar'),
	(70, 'IEP', 'Irish Punt'),
	(71, 'ILS', 'Israeli Shekel'),
	(72, 'JMD', 'Jamaican Dollar'),
	(73, 'JPY', 'Japanese Yen'),
	(74, 'JOD', 'Jordanian Dinar'),
	(75, 'KHR', 'Kampuchean (Cambodian) Riel'),
	(76, 'KES', 'Kenyan Shilling'),
	(77, 'KWD', 'Kuwaiti Dinar'),
	(78, 'LAK', 'Lao Kip'),
	(79, 'LBP', 'Lebanese Pound'),
	(80, 'LSL', 'Lesotho Loti'),
	(81, 'LRD', 'Liberian Dollar'),
	(82, 'LYD', 'Libyan Dinar'),
	(83, 'MOP', 'Macau Pataca'),
	(84, 'MGF', 'Malagasy Franc'),
	(85, 'MWK', 'Malawi Kwacha'),
	(86, 'MYR', 'Malaysian Ringgit'),
	(87, 'MVR', 'Maldive Rufiyaa'),
	(88, 'MTL', 'Maltese Lira'),
	(89, 'MRO', 'Mauritanian Ouguiya'),
	(90, 'MUR', 'Mauritius Rupee'),
	(91, 'MXP', 'Mexican Peso'),
	(92, 'MNT', 'Mongolian Tugrik'),
	(93, 'MAD', 'Moroccan Dirham'),
	(94, 'MZM', 'Mozambique Metical'),
	(95, 'NAD', 'Namibian Dollar'),
	(96, 'NPR', 'Nepalese Rupee'),
	(97, 'ANG', 'Netherlands Antillian Guilder'),
	(98, 'YUD', 'New Yugoslavia Dinar'),
	(99, 'NZD', 'New Zealand Dollar'),
	(100, 'NIO', 'Nicaraguan Cordoba'),
	(101, 'NGN', 'Nigerian Naira'),
	(102, 'KPW', 'North Korean Won'),
	(103, 'NOK', 'Norwegian Kroner'),
	(104, 'OMR', 'Omani Rial'),
	(105, 'PKR', 'Pakistan Rupee'),
	(106, 'XPD', 'Palladium Ounces'),
	(107, 'PAB', 'Panamanian Balboa'),
	(108, 'PGK', 'Papua New Guinea Kina'),
	(109, 'PYG', 'Paraguay Guarani'),
	(110, 'PEN', 'Peruvian Nuevo Sol'),
	(111, 'PHP', 'Philippine Peso'),
	(112, 'XPT', 'Platinum, Ounces'),
	(113, 'PLN', 'Polish Zloty'),
	(114, 'QAR', 'Qatari Rial'),
	(115, 'RON', 'Romanian Leu'),
	(116, 'RUB', 'Russian Ruble'),
	(117, 'RWF', 'Rwanda Franc'),
	(118, 'WST', 'Samoan Tala'),
	(119, 'STD', 'Sao Tome and Principe Dobra'),
	(120, 'SAR', 'Saudi Arabian Riyal'),
	(121, 'SCR', 'Seychelles Rupee'),
	(122, 'SLL', 'Sierra Leone Leone'),
	(123, 'XAG', 'Silver, Ounces'),
	(124, 'SGD', 'Singapore Dollar'),
	(125, 'SKK', 'Slovak Koruna'),
	(126, 'SBD', 'Solomon Islands Dollar'),
	(127, 'SOS', 'Somali Schilling'),
	(128, 'ZAR', 'South African Rand'),
	(129, 'LKR', 'Sri Lanka Rupee'),
	(130, 'SHP', 'St. Helena Pound'),
	(131, 'SDP', 'Sudanese Pound'),
	(132, 'SRG', 'Suriname Guilder'),
	(133, 'SZL', 'Swaziland Lilangeni'),
	(134, 'SEK', 'Swedish Krona'),
	(135, 'CHF', 'Swiss Franc'),
	(136, 'SYP', 'Syrian Potmd'),
	(137, 'TWD', 'Taiwan Dollar'),
	(138, 'TZS', 'Tanzanian Shilling'),
	(139, 'THB', 'Thai Baht'),
	(140, 'TOP', 'Tongan Paanga'),
	(141, 'TTD', 'Trinidad and Tobago Dollar'),
	(142, 'TND', 'Tunisian Dinar'),
	(143, 'TRY', 'Turkish Lira'),
	(144, 'UGX', 'Uganda Shilling'),
	(145, 'AED', 'United Arab Emirates Dirham'),
	(146, 'UYU', 'Uruguayan Peso'),
	(147, 'USD', 'US Dollar'),
	(148, 'VUV', 'Vanuatu Vatu'),
	(149, 'VEF', 'Venezualan Bolivar'),
	(150, 'VND', 'Vietnamese Dong'),
	(151, 'YER', 'Yemeni Rial'),
	(152, 'CNY', 'Yuan (Chinese) Renminbi'),
	(153, 'ZRZ', 'Zaire Zaire'),
	(154, 'ZMK', 'Zambian Kwacha'),
	(155, 'ZWD', 'Zimbabwe Dollar');
/*!40000 ALTER TABLE `currencies` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `documents` (
  `document_id` int NOT NULL AUTO_INCREMENT,
  `document_language` varchar(200) NOT NULL,
  `document_subject` varchar(200) NOT NULL,
  `document_added_by` int DEFAULT NULL,
  `document_description` longtext,
  `document_date_added` datetime NOT NULL,
  PRIMARY KEY (`document_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `documents` DISABLE KEYS */;
/*!40000 ALTER TABLE `documents` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `duration_types` (
  `duration_type_id` int NOT NULL AUTO_INCREMENT,
  `duration_type_name` varchar(100) NOT NULL,
  PRIMARY KEY (`duration_type_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `duration_types` DISABLE KEYS */;
INSERT INTO `duration_types` (`duration_type_id`, `duration_type_name`) VALUES
	(1, 'hours'),
	(2, 'days'),
	(3, 'weeks'),
	(4, 'months'),
	(5, 'years');
/*!40000 ALTER TABLE `duration_types` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `email_templates` (
  `email_template_id` int NOT NULL AUTO_INCREMENT,
  `item` varchar(200) NOT NULL,
  `email_type` varchar(200) NOT NULL,
  `email_subject` varchar(200) NOT NULL,
  `email_message` longtext NOT NULL,
  `email_template_status` int NOT NULL,
  `sms_message` longtext NOT NULL,
  `sms_template_status` int NOT NULL,
  PRIMARY KEY (`email_template_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `email_templates` DISABLE KEYS */;
INSERT INTO `email_templates` (`email_template_id`, `item`, `email_type`, `email_subject`, `email_message`, `email_template_status`, `sms_message`, `sms_template_status`) VALUES
	(1, 'users', 'ForgotPassword', 'Forgot/Reset Password Request', '<p>Dear {firstname} {lastname},</p>\n\n\n\n<p>We received a forgot/reset password request for your account. To reset your password, please follow this link:</p>\n\n\n\n<p><a href="{reset_link}">{reset_link}</a></p>\n\n\n\n<p>If you did not authorize this request and you do not know why you received this email DO NOT CLICK on the link and contact us immediately.</p>\n\n\n\n<p>e: {company_email}</p>\n\n\n\n<p>w: {company_website}</p>\n\n\n\n<p>t: {company_phone}</p>', 1, 'Reset password request received', 0),
	(2, 'users', 'PasswordChanged', 'Password Changed', '&lt;p&gt;Dear {firstname} {lastname},&lt;/p&gt;\n\n\n\n&lt;p&gt;Your password was successfully changed.&lt;/p&gt;\n\n\n\n&lt;p&gt;If you did not authorize this request and you do not know why you received this email contact us immediately.&lt;/p&gt;\n\n\n\n&lt;p&gt;e: {company_email}&lt;/p&gt;\n\n\n\n&lt;p&gt;w: {company_website}&lt;/p&gt;\n\n\n\n&lt;p&gt;t: {company_phone}&lt;/p&gt;', 1, 'Your password changed', 0),
	(3, 'users', 'CreateAccount', 'Your User Account Created', '<p>Dear {firstname} {lastname},</p>\n\n\n\n<p>Welcome to {company_name} CRM System.</p>\n\n\n\n<p>Your account has been created successfully at {now}.</p>\n\n\n\n<p>Your login details are as follows:</p>\n\n\n\n<p>Username - {username}</p>\n\n\n\n<p>Login Page - <a href="{login_url}">{login_url}</a></p>\n\n\n\n<p>Your user profile is <a href="{user_profile}">{user_profile}</a>.</p>\n\n\n\n<p>If you don&#39;t know your password, reset by using this link:</p>\n\n\n\n<p><a href="{reset_link}">{reset_link}</a></p>\n\n\n\n<p>Thank you, we are happy to have you on board.</p>\n\n\n\n<p>Kind Regards.</p>\n\n\n\n<p>e: {company_email}</p>\n\n\n\n<p>w: {company_website}</p>\n\n\n\n<p>t: {company_phone}</p>', 1, 'Your account has been created', 0),
	(4, 'users', 'WelcomeMessage', 'Welcome Message', '<p>Dear {firstname}&nbsp;{lastname},</p>\n\n\n\n<p>Thank you for registering on the {company_name} CRM System.</p>\n\n\n\n<p>We just wanted to say welcome.</p>\n\n\n\n<p>Click here to login: <a href="{login_url}">{login_url}</a></p>\n\n\n\n<p>Please contact us if you need any help.</p>\n\n\n\n<p>Kind regards,</p>\n\n\n\n<p>e: {company_email}</p>\n\n\n\n<p>w: {company_website}</p>\n\n\n\n<p>t: {company_phone}</p>\n\n\n\n<p>(This is an automated email, so please don&#39;t reply to this email address)</p>\n\n', 1, 'Welcome to {company_name}', 0),
	(5, 'subscriptions', 'SubscriptionPaid', 'Subscription Payment Received', '<p>Dear {firstname} {lastname},</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>We have received payment for subscription</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>Thank you for doing business with us.</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>Please click on the link below to view the invoice: <a href="{subscription_link}">{subscription_link}</a></p>\r\n\n\r\n\n\r\n\n\r\n\n<p>Kind regards,</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>e: {company_email}</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>w: {company_website}</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>t: {company_phone}</p>\r\n\n\r\n\n', 1, '', 0),
	(6, 'subscriptions', 'SubscriptionCancelled', 'Subscription Cancelled', '<p>Dear {firstname} {lastname},</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>Your subscription has been cancelled.</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>View the subscription on the following link <a href="{subscription_link}">{subscription_link}</a>.</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>Kind regards,</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>e: {company_email}</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>w: {company_website}</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>t: {company_phone}</p>\r\n\n\r\n\n', 1, '', 0),
	(7, 'subscriptions', 'SubscriptionApproved', 'Subscription Approved', '<p>Dear {firstname} {lastname},</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>Your subscription has been approved.</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>View the subscription on the following link <a href="{subscription_link}">{subscription_link}</a>.</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>Kind regards,</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>e: {company_email}</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>w: {company_website}</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>t: {company_phone}</p>\r\n\n\r\n\n', 1, '', 0),
	(8, 'topups', 'TopupPaid', 'Topup Payment Received', '<p>Dear {firstname} {lastname},</p>\r\n\r\n<p>We have received payment for topup</p>\r\n\r\n<p>Thank you for doing business with us.</p>\r\n\r\n<p>Please click on the link below to view the invoice: <a href="{topup_link}">{topup_link}</a></p>\r\n\r\n<p>Kind regards,</p>\r\n\r\n<p>e: {company_email}</p>\r\n\r\n<p>w: {company_website}</p>\r\n\r\n<p>t: {company_phone}</p>', 1, '', 0),
	(9, 'topups', 'TopupCancelled', 'Topup Cancelled', '<p>Dear {firstname} {lastname},</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>Your topup has been cancelled.</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>View the topup on the following link <a href="{topup_link}">{topup_link}</a>.</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>Kind regards,</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>e: {company_email}</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>w: {company_website}</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>t: {company_phone}</p>\r\n\n\r\n\n', 1, '', 0),
	(10, 'topups', 'TopupApproved', 'Topup Approved', '<p>Dear {firstname} {lastname},</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>Your topup has been approved.</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>View the topup on the following link <a href="{topup_link}">{topup_link}</a>.</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>Kind regards,</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>e: {company_email}</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>w: {company_website}</p>\r\n\n\r\n\n\r\n\n\r\n\n<p>t: {company_phone}</p>\r\n\n\r\n\n', 1, '', 0),
	(11, 'users', 'OTP', 'One-Time Password', '<p>Dear {firstname}&nbsp;{lastname},</p> Your OTP is {otp}', 1, 'Your OTP is {otp}', 0);
/*!40000 ALTER TABLE `email_templates` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `esewa_settings` (
  `esewa_id` int NOT NULL AUTO_INCREMENT,
  `esewa_status` int DEFAULT NULL,
  `esewa_url` varchar(255) DEFAULT NULL,
  `esewa_verification_url` varchar(255) DEFAULT NULL,
  `esewa_merchant_code` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`esewa_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `esewa_settings` DISABLE KEYS */;
INSERT INTO `esewa_settings` (`esewa_id`, `esewa_status`, `esewa_url`, `esewa_verification_url`, `esewa_merchant_code`) VALUES
	(1, 1, 'https://esewa.com.np/epay/main', 'https://esewa.com.np/epay/transrec', NULL),
	(2, 0, 'https://uat.esewa.com.np/epay/main', 'https://uat.esewa.com.np/epay/transrec', NULL);
/*!40000 ALTER TABLE `esewa_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `faqs` (
  `faq_id` int NOT NULL AUTO_INCREMENT,
  `faq_added_by` int DEFAULT NULL,
  `faq_title` varchar(255) NOT NULL,
  `faq_slug` varchar(255) NOT NULL,
  `faq_content` text NOT NULL,
  `faq_status_id` int NOT NULL DEFAULT '0',
  `faq_date_added` datetime DEFAULT NULL,
  PRIMARY KEY (`faq_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `favourites` (
  `favourite_id` int NOT NULL AUTO_INCREMENT,
  `openai_template_id` int DEFAULT NULL,
  `favourite_added_by` int DEFAULT NULL,
  `favourite_date_added` datetime DEFAULT NULL,
  `favourite_order` int unsigned DEFAULT NULL,
  PRIMARY KEY (`favourite_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `favourites` DISABLE KEYS */;
/*!40000 ALTER TABLE `favourites` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `flutterwave_settings` (
  `flutterwave_id` int NOT NULL AUTO_INCREMENT,
  `flutterwave_status` int NOT NULL,
  `flutterwave_public_key` varchar(255) DEFAULT NULL,
  `flutterwave_secret_key` varchar(255) DEFAULT NULL,
  `flutterwave_encryption_key` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`flutterwave_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `flutterwave_settings` DISABLE KEYS */;
INSERT INTO `flutterwave_settings` (`flutterwave_id`, `flutterwave_status`, `flutterwave_public_key`, `flutterwave_secret_key`, `flutterwave_encryption_key`) VALUES
	(1, 1, NULL, NULL, NULL),
	(2, 0, NULL, NULL, NULL);
/*!40000 ALTER TABLE `flutterwave_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `google_recaptcha_settings` (
  `google_recaptcha_id` int NOT NULL AUTO_INCREMENT,
  `google_recaptcha_status` int DEFAULT NULL,
  `google_recaptcha_site_key` varchar(255) DEFAULT NULL,
  `google_recaptcha_secret_key` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`google_recaptcha_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `google_recaptcha_settings` DISABLE KEYS */;
INSERT INTO `google_recaptcha_settings` (`google_recaptcha_id`, `google_recaptcha_status`, `google_recaptcha_site_key`, `google_recaptcha_secret_key`) VALUES
	(1, 1, '', '');
/*!40000 ALTER TABLE `google_recaptcha_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `homepage_contactus` (
  `homepage_contactus_id` int NOT NULL AUTO_INCREMENT,
  `homepage_contactus_heading` varchar(255) DEFAULT NULL,
  `homepage_contactus_title` varchar(255) DEFAULT NULL,
  `homepage_contactus_description` longtext,
  `homepage_contactus_email` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`homepage_contactus_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `homepage_contactus` DISABLE KEYS */;
INSERT INTO `homepage_contactus` (`homepage_contactus_id`, `homepage_contactus_heading`, `homepage_contactus_title`, `homepage_contactus_description`, `homepage_contactus_email`) VALUES
	(1, 'Contact us', 'contact_details', '<p>We would love_to_hear_from_you. With our simple and friendly plans, supercharge your content writing to helps your business growth.</p>', 'email@example.com');
/*!40000 ALTER TABLE `homepage_contactus` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `homepage_features` (
  `homepage_feature_id` int NOT NULL AUTO_INCREMENT,
  `homepage_feature_heading` varchar(255) DEFAULT NULL,
  `homepage_feature_title` varchar(255) DEFAULT NULL,
  `homepage_feature_description` longtext NOT NULL,
  `homepage_feature_order` int DEFAULT '1',
  PRIMARY KEY (`homepage_feature_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `homepage_features` DISABLE KEYS */;
INSERT INTO `homepage_features` (`homepage_feature_id`, `homepage_feature_heading`, `homepage_feature_title`, `homepage_feature_description`, `homepage_feature_order`) VALUES
	(1, 'Get started with our built-in templates', 'Unlimited AI Content Writing templates', 'Our innovative AI solution empowers you to effortlessly generate high-quality content. Simply provide us with a brief set of descriptions and in mere seconds, we\'ll produce articulate blog articles, compelling product descriptions, and so much more. Experience the convenience of automation without any compromise on professionalism. Give our AI a try today!', 2);
/*!40000 ALTER TABLE `homepage_features` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `homepage_footer_block` (
  `homepage_footer_block_id` int NOT NULL AUTO_INCREMENT,
  `homepage_footer_block_heading` longtext,
  `homepage_footer_block_title` longtext,
  `homepage_footer_block_description` longtext,
  `homepage_footer_block_link` longtext,
  `homepage_footer_block_link_description` longtext,
  `homepage_footer_block_link_icon` longtext,
  PRIMARY KEY (`homepage_footer_block_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `homepage_footer_block` DISABLE KEYS */;
INSERT INTO `homepage_footer_block` (`homepage_footer_block_id`, `homepage_footer_block_heading`, `homepage_footer_block_title`, `homepage_footer_block_description`, `homepage_footer_block_link`, `homepage_footer_block_link_description`, `homepage_footer_block_link_icon`) VALUES
	(1, 'Improve your writing productivity', 'Create your content now!', 'Gain unparalleled access to a team of copyrighting geniuses who can concoct compelling copy for you with just one click. It\'s a game-changing tool that amplifies your content\'s impact in ways you never thought possible. Experience the power of professional copywriting at your fingertips; elevate your brand\'s messaging today!', 'https://example.com/#pricing', 'Start your free trial today', '<i class="fa-solid fa-angle-right fa-2x"></i>');
/*!40000 ALTER TABLE `homepage_footer_block` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `homepage_footer_block_features` (
  `homepage_footer_block_feature_id` int NOT NULL AUTO_INCREMENT,
  `homepage_footer_block_feature_description` longtext,
  `homepage_footer_block_feature_order` int DEFAULT NULL,
  PRIMARY KEY (`homepage_footer_block_feature_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `homepage_footer_block_features` DISABLE KEYS */;
INSERT INTO `homepage_footer_block_features` (`homepage_footer_block_feature_id`, `homepage_footer_block_feature_description`, `homepage_footer_block_feature_order`) VALUES
	(1, 'No credit card required', NULL),
	(2, 'Cancel anytime', NULL),
	(3, '58+ templates to explore', NULL);
/*!40000 ALTER TABLE `homepage_footer_block_features` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `homepage_howitworks` (
  `homepage_howitworks_id` int NOT NULL AUTO_INCREMENT,
  `homepage_howitworks_heading` longtext,
  `homepage_howitworks_title` longtext,
  `homepage_howitworks_description` longtext,
  `homepage_howitworks_link` longtext,
  `homepage_howitworks_link_description` longtext,
  `homepage_howitworks_video_link` longtext,
  `homepage_howitworks_video_link_description` longtext,
  PRIMARY KEY (`homepage_howitworks_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `homepage_howitworks` DISABLE KEYS */;
INSERT INTO `homepage_howitworks` (`homepage_howitworks_id`, `homepage_howitworks_heading`, `homepage_howitworks_title`, `homepage_howitworks_description`, `homepage_howitworks_link`, `homepage_howitworks_link_description`, `homepage_howitworks_video_link`, `homepage_howitworks_video_link_description`) VALUES
	(1, 'How it works', 'Instruct our AI and get your content generated', 'Give our AI a few descriptions and GPT will automatically create blog articles, product descriptions, facebook, twitter, instagram contents and more for you within just few seconds.', 'https://example.com/#pricing', 'Start your free trial today', 'https://youtube.com', 'See action in video');
/*!40000 ALTER TABLE `homepage_howitworks` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `homepage_howitworks_steps` (
  `homepage_howitworks_step_id` int NOT NULL AUTO_INCREMENT,
  `homepage_howitworks_step_icon` longtext,
  `homepage_howitworks_step_title` longtext,
  `homepage_howitworks_step_description` longtext,
  `homepage_howitworks_step_order` int DEFAULT NULL,
  PRIMARY KEY (`homepage_howitworks_step_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `homepage_howitworks_steps` DISABLE KEYS */;
INSERT INTO `homepage_howitworks_steps` (`homepage_howitworks_step_id`, `homepage_howitworks_step_icon`, `homepage_howitworks_step_title`, `homepage_howitworks_step_description`, `homepage_howitworks_step_order`) VALUES
	(1, '<i class="fa-solid fa-1"></i>', 'Select writing template.', 'Simply choose a template from available list to write content for blog posts, landing page, website content etc.', NULL),
	(2, '<i class="fa-solid fa-2"></i>', 'Describe your topic.', 'Provide our AI content writer with few sentences on what you want to write, and it will start writing for you.', NULL),
	(3, '<i class="fa-solid fa-3"></i>', 'Generate quality content.', 'Our powerful AI tools will generate content in few second, then you can export it to wherever you need.', NULL);
/*!40000 ALTER TABLE `homepage_howitworks_steps` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `homepage_pricing` (
  `homepage_pricing_id` int NOT NULL AUTO_INCREMENT,
  `homepage_pricing_heading` varchar(255) DEFAULT NULL,
  `homepage_pricing_title` varchar(255) DEFAULT NULL,
  `homepage_pricing_description` longtext NOT NULL,
  PRIMARY KEY (`homepage_pricing_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `homepage_pricing` DISABLE KEYS */;
INSERT INTO `homepage_pricing` (`homepage_pricing_id`, `homepage_pricing_heading`, `homepage_pricing_title`, `homepage_pricing_description`) VALUES
	(1, 'Pricing', 'Start your content writing with GPT', 'With our simple and friendly plans, supercharge your content writing to helps your business growth.');
/*!40000 ALTER TABLE `homepage_pricing` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `homepage_start` (
  `homepage_start_id` int NOT NULL AUTO_INCREMENT,
  `homepage_start_title` varchar(255) DEFAULT NULL,
  `homepage_start_description` longtext,
  `homepage_start_image` varchar(255) DEFAULT NULL,
  `homepage_start_link` longtext,
  `homepage_start_link_description` longtext,
  PRIMARY KEY (`homepage_start_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `homepage_start` DISABLE KEYS */;
INSERT INTO `homepage_start` (`homepage_start_id`, `homepage_start_title`, `homepage_start_description`, `homepage_start_image`, `homepage_start_link`, `homepage_start_link_description`) VALUES
	(1, 'Unlock the power of AI Writing Assistant and create content faster', 'AI Writing is revolutionizing the way content is created. AI can create content for ecommerce, blogs, articles, websites, social media and more.', 'Screenshot_2023-05-25_at_12-17-31_GPT_-_AI_Writing_Assistant_and_Content_Creator.png', 'https://example.com/#pricing', 'Start writing for free');
/*!40000 ALTER TABLE `homepage_start` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `homepage_testimonials` (
  `homepage_testimonial_id` int NOT NULL AUTO_INCREMENT,
  `homepage_testimonial_title` varchar(255) DEFAULT NULL,
  `homepage_testimonial_position` varchar(255) DEFAULT NULL,
  `homepage_testimonial_image` varchar(255) DEFAULT NULL,
  `homepage_testimonial_rating` float(11,1) DEFAULT NULL,
  `homepage_testimonial_description` longtext,
  `homepage_testimonial_order` int DEFAULT '1',
  PRIMARY KEY (`homepage_testimonial_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `homepage_testimonials` DISABLE KEYS */;
INSERT INTO `homepage_testimonials` (`homepage_testimonial_id`, `homepage_testimonial_title`, `homepage_testimonial_position`, `homepage_testimonial_image`, `homepage_testimonial_rating`, `homepage_testimonial_description`, `homepage_testimonial_order`) VALUES
	(1, '', '', '', 1.0, 'Donec dapibus libero ligula, eu imperdiet leo sodales sit amet. Nam efficitur consequat vehicula. Donec.', NULL),
	(2, '', '', '', 1.0, 'Etiam in nunc vel lorem pulvinar placerat. Suspendisse bibendum lorem eget urna scelerisque pellentesque. Proin.', NULL),
	(3, '', '', '', 1.0, 'Curabitur ut porttitor lectus. Suspendisse congue dolor nunc, vitae dignissim lacus consectetur sed. Pellentesque eget.', NULL);
/*!40000 ALTER TABLE `homepage_testimonials` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `hyperpay_settings` (
  `hyperpay_id` int NOT NULL AUTO_INCREMENT,
  `hyperpay_status` int DEFAULT NULL,
  `hyperpay_url` varchar(255) DEFAULT NULL,
  `hyperpay_access_token` varchar(255) DEFAULT NULL,
  `hyperpay_entity_id` varchar(255) DEFAULT NULL,
  `hyperpay_brands` longtext,
  PRIMARY KEY (`hyperpay_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `hyperpay_settings` DISABLE KEYS */;
INSERT INTO `hyperpay_settings` (`hyperpay_id`, `hyperpay_status`, `hyperpay_url`, `hyperpay_access_token`, `hyperpay_entity_id`, `hyperpay_brands`) VALUES
	(1, 1, 'https://eu-prod.oppwa.com/', NULL, NULL, NULL),
	(2, 0, 'https://eu-test.oppwa.com/', NULL, NULL, NULL);
/*!40000 ALTER TABLE `hyperpay_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `images` (
  `image_id` int NOT NULL AUTO_INCREMENT,
  `image` varchar(255) NOT NULL,
  `image_title` varchar(255) DEFAULT NULL,
  `image_description` longtext,
  `image_resolution` varchar(100) DEFAULT NULL,
  `image_added_by` int DEFAULT NULL,
  `image_date_added` datetime DEFAULT NULL,
  PRIMARY KEY (`image_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `images` DISABLE KEYS */;
/*!40000 ALTER TABLE `images` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `image_types` (
  `image_type_id` int NOT NULL AUTO_INCREMENT,
  `image_type` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`image_type_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `image_types` DISABLE KEYS */;
INSERT INTO `image_types` (`image_type_id`, `image_type`) VALUES
	(1, 'png'),
	(2, 'jpeg'),
	(3, 'tiff'),
	(4, 'gif'),
	(5, 'webp'),
	(6, 'heif'),
	(7, 'bmp'),
	(8, 'avif');
/*!40000 ALTER TABLE `image_types` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `instamojo_settings` (
  `instamojo_id` int NOT NULL AUTO_INCREMENT,
  `instamojo_status` int DEFAULT NULL,
  `instamojo_url` varchar(255) DEFAULT NULL,
  `instamojo_api_key` varchar(255) DEFAULT NULL,
  `instamojo_auth_token` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`instamojo_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `instamojo_settings` DISABLE KEYS */;
INSERT INTO `instamojo_settings` (`instamojo_id`, `instamojo_status`, `instamojo_url`, `instamojo_api_key`, `instamojo_auth_token`) VALUES
	(1, 1, 'https://instamojo.com/api/1.1/', NULL, NULL),
	(2, 0, 'https://test.instamojo.com/api/1.1/', NULL, NULL);
/*!40000 ALTER TABLE `instamojo_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `item_status` (
  `item_status_id` int NOT NULL AUTO_INCREMENT,
  `item_status_name` varchar(50) NOT NULL,
  `item_status_colour` varchar(7) DEFAULT NULL,
  `item_status_colour_code` varchar(7) DEFAULT NULL,
  PRIMARY KEY (`item_status_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `item_status` DISABLE KEYS */;
INSERT INTO `item_status` (`item_status_id`, `item_status_name`, `item_status_colour`, `item_status_colour_code`) VALUES
	(1, 'pending', 'primary', '#ff2d42'),
	(2, 'published', 'success', '#0000ff'),
	(3, 'deleted', 'danger', '#ff0000');
/*!40000 ALTER TABLE `item_status` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `languages` (
  `language_id` int NOT NULL AUTO_INCREMENT,
  `language_iso` varchar(5) NOT NULL,
  `language` varchar(255) NOT NULL,
  `is_active` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`language_id`)
) ENGINE=MyISAM AUTO_INCREMENT=105 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `languages` DISABLE KEYS */;
INSERT INTO `languages` (`language_id`, `language_iso`, `language`, `is_active`) VALUES
	(1, 'af', 'Afrikaans', 0),
	(2, 'sq', 'Albanian', 0),
	(3, 'am', 'Amharic', 0),
	(4, 'ar', 'Arabic', 0),
	(5, 'hy', 'Armenian', 0),
	(6, 'az', 'Azerbaijani', 0),
	(7, 'eu', 'Basque', 0),
	(8, 'be', 'Belarusian', 0),
	(9, 'bn', 'Bengali', 0),
	(10, 'bs', 'Bosnian', 0),
	(11, 'bg', 'Bulgarian', 0),
	(12, 'ca', 'Catalan', 0),
	(13, 'ceb', 'Cebuano', 0),
	(14, 'ny', 'Chichewa', 0),
	(15, 'zh-CN', 'Chinese (Simplified)', 0),
	(16, 'zh-TW', 'Chinese (Traditional)', 0),
	(17, 'co', 'Corsican', 0),
	(18, 'hr', 'Croatian', 0),
	(19, 'cs', 'Czech', 0),
	(20, 'da', 'Danish', 0),
	(21, 'nl', 'Dutch', 0),
	(22, 'en', 'English', 0),
	(23, 'eo', 'Esperanto', 0),
	(24, 'et', 'Estonian', 0),
	(25, 'tl', 'Filipino', 0),
	(26, 'fi', 'Finnish', 0),
	(27, 'fr', 'French', 0),
	(28, 'fy', 'Frisian', 0),
	(29, 'gl', 'Galician', 0),
	(30, 'ka', 'Georgian', 0),
	(31, 'de', 'German', 0),
	(32, 'el', 'Greek', 0),
	(33, 'gu', 'Gujarati', 0),
	(34, 'ht', 'Haitian Creole', 0),
	(35, 'ha', 'Hausa', 0),
	(36, 'haw', 'Hawaiian', 0),
	(37, 'iw', 'Hebrew', 0),
	(38, 'hi', 'Hindi', 0),
	(39, 'hmn', 'Hmong', 0),
	(40, 'hu', 'Hungarian', 0),
	(41, 'is', 'Icelandic', 0),
	(42, 'ig', 'Igbo', 0),
	(43, 'id', 'Indonesian', 0),
	(44, 'ga', 'Irish', 0),
	(45, 'it', 'Italian', 0),
	(46, 'ja', 'Japanese', 0),
	(47, 'jw', 'Javanese', 0),
	(48, 'kn', 'Kannada', 0),
	(49, 'kk', 'Kazakh', 0),
	(50, 'km', 'Khmer', 0),
	(51, 'ko', 'Korean', 0),
	(52, 'ku', 'Kurdish (Kurmanji)', 0),
	(53, 'ky', 'Kyrgyz', 0),
	(54, 'lo', 'Lao', 0),
	(55, 'la', 'Latin', 0),
	(56, 'lv', 'Latvian', 0),
	(57, 'lt', 'Lithuanian', 0),
	(58, 'lb', 'Luxembourgish', 0),
	(59, 'mk', 'Macedonian', 0),
	(60, 'mg', 'Malagasy', 0),
	(61, 'ms', 'Malay', 0),
	(62, 'ml', 'Malayalam', 0),
	(63, 'mt', 'Maltese', 0),
	(64, 'mi', 'Maori', 0),
	(65, 'mr', 'Marathi', 0),
	(66, 'mn', 'Mongolian', 0),
	(67, 'my', 'Myanmar (Burmese)', 0),
	(68, 'ne', 'Nepali', 0),
	(69, 'no', 'Norwegian', 0),
	(70, 'ps', 'Pashto', 0),
	(71, 'fa', 'Persian', 0),
	(72, 'pl', 'Polish', 0),
	(73, 'pt', 'Portuguese', 0),
	(74, 'pa', 'Punjabi', 0),
	(75, 'ro', 'Romanian', 0),
	(76, 'ru', 'Russian', 0),
	(77, 'sm', 'Samoan', 0),
	(78, 'gd', 'Scots Gaelic', 0),
	(79, 'sr', 'Serbian', 0),
	(80, 'st', 'Sesotho', 0),
	(81, 'sn', 'Shona', 0),
	(82, 'sd', 'Sindhi', 0),
	(83, 'si', 'Sinhala', 0),
	(84, 'sk', 'Slovak', 0),
	(85, 'sl', 'Slovenian', 0),
	(86, 'so', 'Somali', 0),
	(87, 'es', 'Spanish', 0),
	(88, 'su', 'Sundanese', 0),
	(89, 'sw', 'Swahili', 0),
	(90, 'sv', 'Swedish', 0),
	(91, 'tg', 'Tajik', 0),
	(92, 'ta', 'Tamil', 0),
	(93, 'te', 'Telugu', 0),
	(94, 'th', 'Thai', 0),
	(95, 'tr', 'Turkish', 0),
	(96, 'uk', 'Ukrainian', 0),
	(97, 'ur', 'Urdu', 0),
	(98, 'uz', 'Uzbek', 0),
	(99, 'vi', 'Vietnamese', 0),
	(100, 'cy', 'Welsh', 0),
	(101, 'xh', 'Xhosa', 0),
	(102, 'yi', 'Yiddish', 0),
	(103, 'yo', 'Yoruba', 0),
	(104, 'zu', 'Zulu', 0);
/*!40000 ALTER TABLE `languages` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `mailchimp_settings` (
  `mailchimp_id` int NOT NULL AUTO_INCREMENT,
  `mailchimp_api_key` varchar(255) NOT NULL,
  `mailchimp_list_id` varchar(255) NOT NULL,
  PRIMARY KEY (`mailchimp_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `mailchimp_settings` DISABLE KEYS */;
INSERT INTO `mailchimp_settings` (`mailchimp_id`, `mailchimp_api_key`, `mailchimp_list_id`) VALUES
	(1, '', '');
/*!40000 ALTER TABLE `mailchimp_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `mpesa_settings` (
  `mpesa_id` int NOT NULL AUTO_INCREMENT,
  `mpesa_status` int NOT NULL,
  `mpesa_authentication_url` varchar(255) NOT NULL,
  `mpesa_register_url` varchar(255) NOT NULL,
  `mpesa_short_code` varchar(255) NOT NULL,
  `mpesa_consumer_key` varchar(255) NOT NULL,
  `mpesa_consumer_secret` varchar(255) NOT NULL,
  `mpesa_secret_token` varchar(255) NOT NULL,
  PRIMARY KEY (`mpesa_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `mpesa_settings` DISABLE KEYS */;
INSERT INTO `mpesa_settings` (`mpesa_id`, `mpesa_status`, `mpesa_authentication_url`, `mpesa_register_url`, `mpesa_short_code`, `mpesa_consumer_key`, `mpesa_consumer_secret`, `mpesa_secret_token`) VALUES
	(1, 1, 'https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials', 'https://api.safaricom.co.ke/mpesa/c2b/v1/registerurl', '', '', '', ''),
	(2, 0, 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials', 'https://sandbox.safaricom.co.ke/mpesa/c2b/v1/registerurl', '', '', 'KlKRCZT1N6bO4abU', 'tHrEeSiXtYsEcReTtOkEnWiThSaFaRiCoMtWoFiVeFoUr');
/*!40000 ALTER TABLE `mpesa_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `navigation` (
  `navigation_id` int NOT NULL AUTO_INCREMENT,
  `navigation_name` varchar(255) NOT NULL,
  `navigation_icon` varchar(255) NOT NULL DEFAULT '<i class="fa-solid fa-font-awesome"></i>',
  `navigation_order` int DEFAULT NULL,
  `navigation_date_added` datetime NOT NULL,
  PRIMARY KEY (`navigation_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=28 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `navigation` DISABLE KEYS */;
INSERT INTO `navigation` (`navigation_id`, `navigation_name`, `navigation_icon`, `navigation_order`, `navigation_date_added`) VALUES
	(1, 'dashboards', '<i class="fa-solid fa-home"></i>', NULL, '2022-10-21 16:31:43'),
	(2, 'documents', '<i class="fa-solid fa-building"></i>', NULL, '2022-10-21 16:31:43'),
	(3, 'users', '<i class="fa-solid fa-users"></i>', NULL, '2022-10-21 16:31:43'),
	(4, 'packages', '<i class="fa-solid fa-filter"></i>', NULL, '2022-10-21 16:31:43'),
	(5, 'subscriptions', '<i class="fa-solid fa-money-bill-1"></i>', NULL, '2022-10-21 16:31:43'),
	(6, 'payouts', '<i class="fa-solid fa-wallet"></i>', NULL, '2022-10-21 16:31:43'),
	(7, 'pages', '<i class="fa-solid fa-book-bookmark"></i>', NULL, '2022-10-21 16:31:43'),
	(8, 'reports', '<i class="fa-solid fa-briefcase"></i>', NULL, '2022-10-21 16:31:43'),
	(9, 'settings', '<i class="fa-solid fa-gears"></i>', NULL, '2022-10-21 16:31:43'),
	(10, 'utilities', '<i class="fa-solid fa-bars"></i>', NULL, '2022-10-21 16:31:43'),
	(11, 'templates', '<i class="fa-solid fa-list"></i>', NULL, '2022-10-21 16:31:43'),
	(12, 'orders', '<i class="fa-solid fa-shopping-cart"></i>', NULL, '2022-10-21 16:31:43'),
	(13, 'invoices', '<i class="fa-solid fa-file-invoice"></i>', NULL, '2022-10-21 16:31:43'),
	(14, 'payments', '<i class="fa-solid fa-dollar"></i>', NULL, '2022-10-21 16:31:43'),
	(15, 'expenses', '<i class="fa-solid fa-money-bill"></i>', NULL, '2022-10-21 16:31:43'),
	(16, 'products', '<i class="fa-solid fa-gift"></i>', NULL, '2022-10-21 16:31:43'),
	(17, 'customers', '<i class="fa-solid fa-people-group"></i>', NULL, '2022-10-21 16:31:43'),
	(18, 'marketings', '<i class="fa-solid fa-bullhorn"></i>', NULL, '2022-10-21 16:31:43'),
	(19, 'notifications', '<i class="fa-solid fa-bell"></i>', NULL, '2022-10-21 16:31:43'),
	(20, 'media', '<i class="fa-solid fa-file-image"></i>', NULL, '2022-10-21 16:31:43'),
	(21, 'contacts', '<i class="fa-solid fa-phone"></i>', NULL, '2022-10-21 16:31:43'),
	(22, 'subscribers', '<i class="fa-solid fa-user-group"></i>', NULL, '2022-10-21 16:31:43'),
	(23, 'faqs', '<i class="fa-solid fa-question"></i>', NULL, '2022-10-21 16:31:43'),
	(24, 'taxes', '<i class="fa-solid fa-minus"></i>', NULL, '2022-10-21 16:31:43'),
	(25, 'affiliates', '<i class="fa-solid fa-gift"></i>', NULL, '2022-10-21 16:31:43'),
	(26, 'blog', '<i class="fa-solid fa-blog"></i>', NULL, '2023-06-12 11:03:05'),
	(27, 'images', '<i class="fa-solid fa-file-image"></i>', NULL, '2023-06-30 11:37:40');
/*!40000 ALTER TABLE `navigation` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `notifications` (
  `notification_id` int NOT NULL AUTO_INCREMENT,
  `notification_uid` varchar(200) NOT NULL,
  `is_notification_read` int NOT NULL DEFAULT '0',
  `notification_date_added` datetime NOT NULL,
  `notification_description` varchar(200) NOT NULL,
  `notification_added_by` int DEFAULT NULL,
  `to_user_id` int DEFAULT NULL,
  `to_customer_id` int DEFAULT NULL,
  `link` mediumtext,
  PRIMARY KEY (`notification_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `openai_models` (
  `openai_model_id` int NOT NULL AUTO_INCREMENT,
  `openai_model_vendor` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `openai_model_type` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `openai_model_usage_type` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `openai_model` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `openai_model_endpoint` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `openai_model_description` longtext CHARACTER SET latin1 COLLATE latin1_swedish_ci,
  `openai_model_tokens` int DEFAULT NULL,
  `openai_model_status_id` int DEFAULT NULL,
  PRIMARY KEY (`openai_model_id`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*!40000 ALTER TABLE `openai_models` DISABLE KEYS */;
INSERT INTO `openai_models` (`openai_model_id`, `openai_model_vendor`, `openai_model_type`, `openai_model_usage_type`, `openai_model`, `openai_model_endpoint`, `openai_model_description`, `openai_model_tokens`, `openai_model_status_id`) VALUES
	(1, 'openai', 'GPT-3.5', 'chat', 'gpt-3.5-turbo', '/v1/chat/completions', 'The latest GPT-3.5 Turbo model with higher accuracy at responding in requested formats and a fix for a bug which caused a text encoding issue for non-English language function calls.', 4096, 1),
	(2, 'openai', 'GPT-4', 'chat', 'gpt-4', '/v1/chat/completions', 'More capable than any GPT-3.5 model, able to do more complex tasks, and optimized for chat. Will be updated with our latest model iteration.', 8192, 1),
	(3, 'openai', 'GPT-4', 'chat', 'gpt-4-turbo', '/v1/chat/completions', 'The latest GPT-4 Turbo model with vision capabilities. Vision requests can now use JSON mode and function calling. Currently points to gpt-4-turbo-2024-04-09', 32768, 1),
	(4, 'openai', 'DALL·E', 'images', 'dall-e', '/v1/images/generations', 'A model that can generate and edit images given a natural language prompt', NULL, 1),
	(5, 'openai', 'DALL·E 2', 'images', 'dall-e-2', '/v1/images/generations', 'The previous DALL·E model released in Nov 2022. The 2nd iteration of DALL·E with more realistic, accurate, and 4x greater resolution images than the original model.', NULL, 1),
	(6, 'openai', 'DALL·E 3', 'images', 'dall-e-3', '/v1/images/generations', 'The latest DALL·E model released in Nov 2023.', NULL, 1),
	(7, 'openai', 'GPT-4o', 'chat', 'gpt-4o', '/v1/chat/completions', 'Our high-intelligence flagship model for complex, multi-step tasks. GPT-4o is cheaper and faster than GPT-4 Turbo.', 128000, 1),
	(8, 'openai', 'GPT-4o-mini', 'chat', 'gpt-4o-mini', '/v1/chat/completions', 'Our affordable and intelligent small model for fast, lightweight tasks. GPT-4o mini is cheaper and more capable than GPT-3.5 Turbo. Currently points to gpt-4o-mini-2024-07-18.', 128000, 1),
	(9, 'deepseek', 'DeepSeek Chat', 'chat', 'deepseek-chat', 'https://api.deepseek.com/chat/completions', NULL, 8000, 1),
	(10, 'deepseek', 'DeepSeek Reasoner', 'chat', 'deepseek-reasoner', 'https://api.deepseek.com/chat/completions', NULL, 8000, 1),
	(11, 'gemini', 'Gemini 2.0 flash', 'chat', 'gemini-2.0-flash', 'https://generativelanguage.googleapis.com/v1beta/models', NULL, 8000, 1),
	(12, 'gemini', 'Gemini 2.0 flash exp image generation', 'images', 'gemini-2.0-flash-exp-image-generation', 'https://generativelanguage.googleapis.com/v1beta/models', NULL, 8000, 1),
	(13, 'xai', 'Grok 2', 'chat', 'grok-2-1212', 'https://api.x.ai', NULL, 8000, 1),
	(14, 'anthropic', 'Claude 3.7 Sonnet', 'chat', 'claude-3-7-sonnet-latest', 'https://api.anthropic.com', NULL, 8000, 1),
	(15, 'anthropic', 'Claude 3.5 Haiku', 'chat', 'claude-3-5-haiku-latest', 'https://api.anthropic.com', NULL, 8000, 1),
	(16, 'gemini_imagen', 'Imagen 3.0', 'images', 'imagen-3.0-generate-002', 'https://generativelanguage.googleapis.com/v1beta/models', NULL, 8000, 1),
	(17, 'xai', 'Grok 2 Image', 'images', 'grok-2-image', 'https://api.x.ai/v1/images/generations', NULL, 8000, 1);
/*!40000 ALTER TABLE `openai_models` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `openai_templates` (
  `openai_template_id` int NOT NULL AUTO_INCREMENT,
  `openai_template_added_by` int DEFAULT NULL,
  `openai_template_type` int DEFAULT NULL,
  `openai_template_icon` longtext,
  `openai_template_slug` varchar(255) DEFAULT NULL,
  `openai_template_title` varchar(255) DEFAULT NULL,
  `openai_template_description` longtext,
  `is_custom` int DEFAULT NULL,
  `openai_template_prompt` longtext,
  `openai_template_status_id` int NOT NULL DEFAULT '1',
  `openai_template_date_added` datetime DEFAULT NULL,
  PRIMARY KEY (`openai_template_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=62 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `openai_templates` DISABLE KEYS */;
INSERT INTO `openai_templates` (`openai_template_id`, `openai_template_added_by`, `openai_template_type`, `openai_template_icon`, `openai_template_slug`, `openai_template_title`, `openai_template_description`, `is_custom`, `openai_template_prompt`, `openai_template_status_id`, `openai_template_date_added`) VALUES
	(1, 1, 1, '<i class="fa-solid fa-envelope"></i>', 'emails', 'Emails', 'Professional-looking emails that help you engage leads and customers.', 0, 'Write an engaging email about:\\n\\n {description} \\n\\n Recipient:\\n {recipient} \\n\\n Recipient Position:\\n {recipient_position} \\n\\nTone of generated text must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(2, 1, 1, '<i class="fa-solid fa-envelope"></i>', 'emails_v2', 'Emails V2', 'Personalized email outreach to your target prospects that get better results.', 0, 'Write an engaging email about:\\n\\n {description} \\n\\n From:\\n {from} \\n\\n To:\\n {to} \\n\\n Main Goal of this email:\\n {goal} \\n\\nTone of generated text must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(3, 1, 1, '<i class="fa-solid fa-envelope"></i>', 'email_subject_lines', 'Email Subject Lines', 'Powerful email subject lines that increase open rates.', 0, 'Write 10 catchy email subject lines for this product:\\n\\n {product_name} \\n\\nProduct Description:\\n {product_description} \\n\\nTone of generated text must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(4, 1, 1, '<i class="fa-solid fa-blog"></i>', 'blog_sections', 'Blog Sections', 'Write a full blog section (few paragraphs) about a subheading of your article', 0, 'Write a full blog section with at least 5 large paragraphs about:\\n\\n $title \\n\\nSplit by subheadings:\\n $subheadings \\n\\nTone of voice of the paragraphs must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(5, 1, 1, '<i class="fa-solid fa-language"></i>', 'translator', 'Translator', 'Translate your content into any language you want.', 0, 'Translate:\\n {enter_your_content} \\n\\nTone of generated text must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(6, 1, 1, '<i class="fa-solid fa-user-doctor"></i>', 'job_description', 'Job Description', 'Create engaging job descriptions for any position to attract the best candidates', 0, 'Write a long long job description for: {job_title} \\n\\nUse this description: {job_description} \\n\\nTone of generated text must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(7, 1, 1, '<i class="fa-solid fa-microphone"></i>', 'tone_changer', 'Tone Changer', 'Change the tone of your writing to match your audience and copy.', 0, 'Change the tone of voice of this text: {enter_your_content}\\n\\nTone of generated text must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(8, 1, 1, '<i class="fa-solid fa-comment-dots"></i>', 'testimonial_review', 'Testimonial & Review', 'Quickly write candid testimonials and reviews for people and services', 0, 'Create 5 creative customer reviews for a product Product name:\\n\\n {product_name} \\n\\n Product description:\\n {product_description} \\n\\nTone of generated text must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(9, 1, 1, '<i class="fa-solid fa-message"></i>', 'app_and_sms_notifications', 'App and SMS Notifications', 'Notification messages for your apps, websites, and mobile devices that keep users coming back for more.', 0, 'Generate 10 eye catching notification messages about: {product_name} \\n\\nTarget audience is: {audience} \\n\\nUse this description: {product_description} \\n\\nTone of generated text must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(10, 1, 1, '<i class="fa-solid fa-music"></i>', 'song_lyrics', 'Song Lyrics', 'Unique song lyrics that will be perfect for your next hit song.', 0, 'Write unique song lyrics about:\\n {song_title} \\n\\nGenre of the song must be:\\n {genre} \\n\\nTone of voice of the song must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(11, 1, 1, '<i class="fa-solid fa-microscope"></i>', 'keywords_generator', 'Keywords Generator', 'Come up with related keywords, keyphrases, and questions using AI writing assistant', 0, 'Generate atleast 10 keywords for description:\\n\\n {topic} \\n\\nTone of voice of the keywords must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(12, 1, 1, '<i class="fa-brands fa-linkedin"></i>', 'linkedIn_posts', 'LinkedIn Posts', 'Inspiring LinkedIn posts that will help you build trust and authority in your industry.', 0, 'Write inspiring posts for LinkedIn about:\\n\\n {product_name} \\n\\nUse this description:\\n\\n {product_description} \\n\\nTarget audience is: {audience} \\n\\nTone of voice of the essay must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(13, 1, 1, '<i class="fa-brands fa-linkedin"></i>', 'linkedIn_ads_headlines', 'LinkedIn Ads Headlines', 'Attention-grabbing, click-inducing, and high-converting ad headlines for Linkedin.', 0, 'Write 10 catchy headlines for the LinkedIn ads of the following product aimed at:\\n\\n {audience} \\n\\n Product name:\\n {product_name} \\n\\n Product description:\\n {product_description} \\n\\nTone of voice of the essay must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(14, 1, 1, '<i class="fa-brands fa-linkedin"></i>', 'linkedin_ads_description', 'Linkedin Ads Description', 'Professional and eye-catching Linkedin ad descriptions that will make your product shine.', 0, 'Write a professional and eye-catching description for the LinkedIn ads of the following product aimed at:\\n\\n {audience} \\n\\n Product name:\\n {product_name} \\n\\n Product description:\\n {product_description} \\n\\nTone of voice of the essay must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(15, 1, 1, '<i class="fa-solid fa-d"></i>', 'definition', 'Definition', 'A definition for a word, phrase, or acronym.', 0, 'What is the meaning of:\\n\\n {keyword} \\n\\nTone of voice of the essay must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(16, 1, 1, '<i class="fa-solid fa-gift"></i>', 'product_benefits', 'Product Benefits', 'Create a bullet point list of your product benefits that appeal to your customers to purchase.', 0, 'Generate a bullet point list of benefits of product:\\n\\n {product_name} \\n\\nUse this description:\\n {product_description} \\n\\nTone of voice of the essay must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(17, 1, 1, '<i class="fa-brands fa-quora"></i>', 'quora_answers', 'Quora Answers', 'Answers to Quora questions that will position you as an authority.', 0, 'Write a detailed answer for Quora of this question:\\n\\n {what_is_your_question} \\n\\nUse this content for more information:\\n {suggest_guiding_information} \\n\\nTone of voice of the essay must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(18, 1, 1, '<i class="fa-solid fa-t"></i>', 'text_extender', 'Text Extender', 'Extend short sentences into more descriptive and interesting ones.', 0, 'Improve and extend this content:\\n\\n {enter_your_text} \\n\\nUse following keywords in the content:\\n {focus_keywords} \\n\\nTone of voice of the essay must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(19, 1, 1, '<i class="fa-solid fa-school"></i>', 'academic_essay', 'Academic Essay', 'Create creative academic essays for various subjects just in a second', 0, 'Write an academic essay about:\\n\\n {essay_title} \\n\\nUse following keywords in the essay:\\n {focus_keywords} \\n\\nTone of voice of the essay must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(20, 1, 1, '<i class="fa-brands fa-amazon"></i>', 'amazon_product_description', 'Amazon Product Description', 'Create attention grabbing amazon product description', 0, 'Write attention grabbing Amazon marketplace product description for:\\n\\n {product_name} \\n\\nUse following keywords in the product description:\\n {focus_keywords} \\n\\n', 1, '2023-03-23 16:16:09'),
	(21, 1, 1, '<i class="fa-solid fa-newspaper"></i>', 'article_generator', 'Article Generator', 'Turn a title and outline text into a fully complete high quality article within seconds', 0, 'Write a complete article on this topic:\\n\\n {article_title} \\n\\nUse following keywords in the article:\\n {focus_keywords} \\n\\nTone of voice of the article must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(22, 1, 1, '<i class="fa-solid fa-blog"></i>', 'blog_conclusion', 'Blog Conclusion', 'End your blog articles with an engaging conclusion paragraph', 0, 'Write a blog article conclusion for:\\n\\n {what_is_your_blog_post_about} \\n\\n Blog article title:\\n {blog_post_title} \\n\\nTone of voice of the conclusion must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(23, 1, 1, '<i class="fa-solid fa-blog"></i>', 'blog_ideas', 'Blog Ideas', 'The perfect tool to start writing great articles. Generate creative ideas for your next post', 0, 'Write interesting blog ideas and outline about:\\n\\n {blog_post_title} \\n\\n Tone of voice of the ideas must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(24, 1, 1, '<i class="fa-solid fa-blog"></i>', 'blog_intros', 'Blog Intros', 'Write an intro that will entice your visitors to read more about your article', 0, 'Write an interesting blog post intro about:\\n\\n {what_is_your_blog_post_about} \\n\\n Blog post title:\\n {blog_post_title} \\n\\nTone of voice of the blog intro must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(25, 1, 1, '<i class="fa-solid fa-blog"></i>', 'blog_titles', 'Blog Titles', 'Nobody wants to read boring blog titles, generate catchy blog titles with this tool', 0, 'Generate 10 catchy blog titles for:\\n\\n {what_is_your_blog_post_about} \\n\\n', 1, '2023-03-23 16:16:09'),
	(26, 1, 1, '<i class="fa-solid fa-envelope"></i>', 'cold_email', 'Cold Email', 'Create professional cold emails with the help of AI', 0, 'Write a cold email about:\\n\\n {describe_your_company_or_product} \\n\\nOur company or product name is:\\n {your_company_or_product_name} \\n\\nContext to include in the cold email:\\n {context_to_include_in_the_email} \\n\\nTone of voice of the cold email must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(27, 1, 1, '<i class="fa-solid fa-newspaper"></i>', 'content_rewriter', 'Content Rewriter', 'Take a piece of content and rewrite it to make it more interesting, creative, and engaging', 0, 'Improve and rewrite the text in a creative and smart way:\\n\\n {what_would_you_like_to_rewrite} \\n\\n Tone of voice of the result must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(28, 1, 1, '<i class="fa-solid fa-newspaper"></i>', 'creative_stories', 'Creative Stories', 'Allow AI to generate creative stories for you based on input text', 0, 'Write a creative story about:\\n\\n {what_is_your_story_about} \\n\\nTone of voice of the story must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(29, 1, 1, '<i class="fa-brands fa-facebook"></i>', 'facebook_ads', 'Facebook Ads', 'Write Facebook ads that engage your audience and deliver a high conversion rate', 0, 'Write a creative ad for the following product to run on Facebook aimed at:\\n\\n {audience} \\n\\n Product name:\\n {product_name} \\n\\n Product description:\\n {product_description} \\n\\n Tone of voice of the ad must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(30, 1, 1, '<i class="fa-brands fa-facebook"></i>', 'facebook_headlines', 'Facebook Headlines', 'Write catchy and convincing headlines to make your Facebook Ads stand out', 0, 'Write a long creative headline for the following product to run on Facebook aimed at:\\n\\n {audience} \\n\\n Product name:\\n {product_name} \\n\\n Product description:\\n {product_description} \\n\\n Tone of voice of the headline must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(31, 1, 1, '<i class="fa-solid fa-info"></i>', 'faq_answers', 'FAQ Answers', 'Generate creative answers to questions (FAQs) about your business or website', 0, 'Generate creative 5 answers to question:\\n\\n {what_is_the_question_you_are_generating_answers_for} \\n\\n Product name:\\n {product_name} \\n\\n Product description:\\n {product_description} \\n\\n Tone of voice of the answers must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(32, 1, 1, '<i class="fa-solid fa-question"></i>', 'faqs', 'FAQs', 'Generate frequently asked questions based on your product description', 0, 'Generate list of 10 frequently asked questions based on description:\\n\\n {product_description} \\n\\n Product name:\\n {product_name} \\n\\n Tone of voice of the questions must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(33, 1, 1, '<i class="fa-solid fa-envelope"></i>', 'follow_up_email', 'Follow Up Email', 'Create professional email follow up with just few clicks', 0, 'Write a follow up email about:\\n\\n {describe_your_company_or_product} \\n\\nOur company or product name is:\\n {your_company_or_product_name} \\n\\nFollowing up after:\\n {follow_up_after} \\n\\nTarget audience is:\\n {audience} \\n\\nTone of voice of the follow up email must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(34, 1, 1, '<i class="fa-brands fa-google"></i>', 'google_ads_description', 'Google Ads Description', 'Write a Google Ads description that makes your ad stand out and generates leads', 0, 'Write a Google Ads description that makes your ad stand out and generates leadsTarget audience:\\n\\n {audience} \\n\\n Product name:\\n {product_name} \\n\\n Product description:\\n {product_description} \\n\\n Tone of voice of the ad must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(35, 1, 1, '<i class="fa-brands fa-google"></i>', 'google_ads_headlines', 'Google Ads Headlines', 'Write catchy 30-character headlines to promote your product with Google Ads', 0, 'Write catchy 30-character headlines to promote your product with Google AdsProduct name:\\n\\n {product_name} \\n\\nProduct description:\\n {product_description} \\n\\nTarget audience for ad:\\n {audience} .\\n\\nTone of voice of the headline must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(36, 1, 1, '<i class="fa-solid fa-check"></i>', 'grammar_checker', 'Grammar Checker', 'Make sure that there are no errors in your content', 0, 'Check and correct grammar of this text:\\n\\n {include_your_text_here_to_check} \\n\\n', 1, '2023-03-23 16:16:09'),
	(37, 1, 1, '<i class="fa-brands fa-instagram"></i>', 'instagram_captions', 'Instagram Captions', 'Grab attention with catchy captions for your Instagram posts', 0, 'Grab attention with catchy captions for this Instagram post:\\n\\n {what_is_your_instragram_post_about} \\n\\nTone of voice of the captions must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(38, 1, 1, '<i class="fa-brands fa-instagram"></i>', 'instagram_hashtags_generator', 'Instagram Hashtags Generator', 'Find the best hashtags to use for your Instagram posts', 0, 'Find the best hashtags to use for this Instagram keyword:\\n\\n {enter_a_keyword} \\n\\n', 1, '2023-03-23 16:16:09'),
	(39, 1, 1, '<i class="fa-brands fa-searchengin"></i>', 'seo_meta_description', 'SEO Meta Description', 'Write SEO-optimized meta description based on a description', 0, 'Write SEO meta description for:\\n\\n {website_description} \\n\\nWebsite name is:\\n {website_name} \\n\\nSeed words:\\n {keywords} \\n\\n', 1, '2023-03-23 16:16:09'),
	(40, 1, 1, '<i class="fa-solid fa-book"></i>', 'paragraph_generator', 'Paragraph Generator', 'Generate paragraphs about any topic including a keyword and in a specific tone of voice', 0, 'Write a large and meaningful paragraph on this topic:\\n\\n {paragraph_description} \\n\\nUse following keywords in the paragraph:\\n {focus_keywords} \\n\\nTone of voice of the paragraph must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(41, 1, 1, '<i class="fa-solid fa-book"></i>', 'problem_agitate_solution', 'Problem-Agitate-Solution', 'Generate one of most effective copywriting formula for your business', 0, 'Write problem-agitate-solution for the following product description:\\n\\n {product_description} \\n\\nProduct name:\\n {product_name} \\n\\nTarget audience:\\n {audience} \\n\\n', 1, '2023-03-23 16:16:09'),
	(42, 1, 1, '<i class="fa-solid fa-gift"></i>', 'product_description', 'Product Description', 'Write the description about your product and why it worth it', 0, 'Write a long creative product description for: {product_name} \\n\\nTarget audience is: {audience} \\n\\nUse this description: {product_description} \\n\\nTone of generated text must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(43, 1, 1, '<i class="fa-solid fa-gift"></i>', 'product_name_generator', 'Product Name Generator', 'Create creative product names from examples words', 0, 'Create creative product names:  {product_description} \\n\\nSeed words:  {seed_words} \\n\\n', 1, '2023-03-23 16:16:09'),
	(44, 1, 1, '<i class="fa-solid fa-plus-minus"></i>', 'pros_cons', 'Pros & Cons', 'Write the pros and cons of a product, service or website for your blog article', 0, 'Write pros and cons of these products:\\n\\n {product_name} \\n\\nUse following product description:\\n {product_description} \\n\\nTone of voice of the pros and cons must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(45, 1, 1, '<i class="fa-solid fa-hashtag"></i>', 'social_media_post_business', 'Social Media Post (Business)', 'Write a post for your business to be published on any social media platform', 0, 'Create a large professional social media post for my companyPost description:\\n\\n $post \\n\\nCompany description:\\n {describe_your_company} \\n\\nCompany name:\\n {your_company} \\n\\n', 1, '2023-03-23 16:16:09'),
	(46, 1, 1, '<i class="fa-solid fa-hashtag"></i>', 'social_media_post_personal', 'Social Media Post (Personal)', 'Write a social media post for yourself to be published on any platform', 0, 'Write a personal social media post about:\\n\\n {what_is_this_post_about} \\n\\nTone of voice of the post must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(47, 1, 1, '<i class="fa-solid fa-home"></i>', 'startup_name_generator', 'Startup Name Generator', 'Generate cool, creative, and catchy names for your startup in seconds', 0, 'Generate cool, creative, and catchy names for startup description: {startup_description} \\n\\nSeed words:  {seed_words} \\n\\n', 1, '2023-03-23 16:16:09'),
	(48, 1, 1, '<i class="fa-solid fa-note-sticky"></i>', 'summarize_for_2nd_grader', 'Summarize for 2nd Grader', 'Summarize any complex content for a 2nd grader child', 0, 'Summarize this text for 2nd grader:\\n\\n {what_would_you_like_to_summarize} \\n\\n', 1, '2023-03-23 16:16:09'),
	(49, 1, 1, '<i class="fa-solid fa-note-sticky"></i>', 'summarize_text', 'Summarize Text', 'Summmarize any text in a short and easy to understand concise way', 0, 'Summarize this text in a short concise way:\\n\\n {what_would_you_like_to_summarize} \\n\\nTone of summary must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(50, 1, 1, '<i class="fa-solid fa-comments"></i>', 'talking_points', 'Talking Points', 'Write short, simple and informative points for the subheadings of your article', 0, 'Write short, simple and informative talking points for:\\n\\n {article} \\n\\nAnd also similar talking points for subheadings:\\n {sub_title_description} \\n\\nTone of voice of the paragraph must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(51, 1, 1, '<i class="fa-solid fa-comment-dots"></i>', 'testimonials_reviews', 'Testimonials / Reviews', 'Add social proof to your website by generating user testimonials', 0, 'Create 5 creative customer reviews for a product Product name:\\n\\n {your_product} \\n\\n Product description:\\n {your_product_description} \\n\\n Tone of voice of the customer review must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(52, 1, 1, '<i class="fa-solid fa-video"></i>', 'video_descriptions', 'Video Descriptions', 'Write compelling YouTube descriptions to get people interested in your video', 0, 'Write compelling YouTube description to get people interested in watching.\\n\\nVideo description:\\n {what_is_the_title_of_your_video} \\n\\nTone of voice of the video description must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(53, 1, 1, '<i class="fa-solid fa-video"></i>', 'video_scripts', 'Video Scripts', 'Quickly create scripts for your videos and start shooting', 0, 'Write an interesting video script about:\\n\\n {what_is_your_video_about}  \\n\\nTone of voice of the video script must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(54, 1, 1, '<i class="fa-solid fa-video"></i>', 'video_titles', 'Video Titles', 'Write a compelling YouTube video title to catch everyones attention', 0, 'Write compelling YouTube video title for the provided video description to get people interested in watching:\\n\\nVideo description:\\n {what_is_your_video_about} \\n\\n', 1, '2023-03-23 16:16:09'),
	(55, 1, 1, '<i class="fa-solid fa-envelope"></i>', 'welcome_email', 'Welcome Email', 'Create welcome emails for your customers', 0, 'Write a welcome email about:\\n\\n {describe_your_company} \\n\\nOur company or product name is:\\n {your_company} \\n\\nTarget audience is:\\n {audience}\\n\\nTone of voice of the welcome email must be:\\n {language} \\n\\n', 1, '2023-03-23 16:16:09'),
	(56, 1, 1, '<i class="fa-brands fa-youtube"></i>', 'youtube_tags_generator', 'Youtube Tags Generator', 'Generate SEO-optimized YouTube tags / keywords for your video', 0, 'Generate SEO-optimized YouTube tags and keywords for:\\n\\n {enter_your_video_title_or_keyword} \\n\\n', 1, '2023-03-23 16:16:09'),
	(57, 1, 1, '<i class="fa-solid fa-music"></i>', 'poem', 'Poem', 'Write a simple poem', 0, 'Write a simple poem about {poem_title}. Focus on the following keywords: {poem_keywords}', 1, '2023-04-15 11:33:51'),
	(58, 1, 1, '<i class="fa-solid fa-envelope"></i>', 'cover_letter', 'Cover Letter', 'Write a proffesional job cover letter', 0, 'Write a cover letter for job offer titled: {job_title}. Focus on skills: {your_skills}. My education level is {your_education}', 1, '2023-04-15 11:46:52');
/*!40000 ALTER TABLE `openai_templates` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `openai_template_fields` (
  `openai_template_field_id` int NOT NULL AUTO_INCREMENT,
  `openai_template_field_added_by` int DEFAULT NULL,
  `openai_template_id` int DEFAULT NULL,
  `openai_template_field_name` varchar(255) DEFAULT NULL,
  `openai_template_field_label` varchar(255) DEFAULT NULL,
  `openai_template_field_type` varchar(255) DEFAULT NULL,
  `openai_template_field_placeholder` varchar(255) DEFAULT NULL,
  `openai_template_field_required` int DEFAULT NULL,
  `openai_template_field_status_id` int NOT NULL DEFAULT '1',
  `openai_template_field_date_added` datetime DEFAULT NULL,
  PRIMARY KEY (`openai_template_field_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=120 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `openai_template_fields` DISABLE KEYS */;
INSERT INTO `openai_template_fields` (`openai_template_field_id`, `openai_template_field_added_by`, `openai_template_id`, `openai_template_field_name`, `openai_template_field_label`, `openai_template_field_type`, `openai_template_field_placeholder`, `openai_template_field_required`, `openai_template_field_status_id`, `openai_template_field_date_added`) VALUES
	(1, 1, 1, 'recipient', 'Recipient', 'textbox', 'e.g. user@example.com', 1, 1, NULL),
	(2, 1, 1, 'recipient_position', 'Recipient position', 'textbox', 'e.g. Manager', 1, 1, NULL),
	(3, 1, 1, 'description', 'Description', 'textarea', 'Write your description', 1, 1, NULL),
	(4, 1, 2, 'from', 'From', 'textbox', 'e.g. admin@example.com', 1, 1, NULL),
	(5, 1, 2, 'to', 'To', 'textbox', 'e.g. user@example.com', 1, 1, NULL),
	(6, 1, 2, 'goal', 'Goal', 'textbox', NULL, 1, 1, NULL),
	(7, 1, 2, 'description', 'Description', 'textarea', 'Describe your product', 1, 1, NULL),
	(8, 1, 3, 'product_name', 'Product name', 'textbox', 'e.g. Amazon, Google', 1, 1, NULL),
	(9, 1, 3, 'product_description', 'Product description', 'textarea', 'e.g. VR is an innovative device that can allow you to be part of virtual world', 1, 1, NULL),
	(10, 1, 4, 'blog_post_title', 'Blog post title', 'textbox', 'e.g. 5 best places to visit in Spain', 1, 1, NULL),
	(11, 1, 4, 'what_is_your_blog_post_about', 'What is your blog post about?', 'textarea', 'Describe your blog article', 1, 1, NULL),
	(12, 1, 5, 'enter_your_content', 'Enter your content', 'textarea', 'e.g. VR is an innovative device that can allow you to be part of virtual world', 1, 1, NULL),
	(13, 1, 6, 'job_title', 'Job title', 'textbox', 'e.g Senior backend developer', 1, 1, NULL),
	(14, 1, 6, 'job_description', 'Job description', 'textarea', NULL, 1, 1, NULL),
	(15, 1, 7, 'enter_your_content', 'Enter your content', 'textarea', NULL, 1, 1, NULL),
	(16, 1, 8, 'product_name', 'Product name', 'textbox', 'e.g. Amazon, Google', 1, 1, NULL),
	(17, 1, 8, 'product_description', 'Product description', 'textarea', 'e.g. VR is an innovative device that can allow you to be part of virtual world', 1, 1, NULL),
	(18, 1, 9, 'product_name', 'Product name', 'textbox', 'e.g. Amazon, Google', 1, 1, NULL),
	(19, 1, 9, 'audience', 'Audience', 'textbox', 'e.g. Women, Aliens', 1, 1, NULL),
	(20, 1, 9, 'product_description', 'Product description', 'textarea', 'e.g. VR is an innovative device that can allow you to be part of virtual world', 1, 1, NULL),
	(21, 1, 10, 'song_title', 'Song title', 'textbox', NULL, 1, 1, NULL),
	(22, 1, 10, 'genre', 'Genre', 'textarea', NULL, 1, 1, NULL),
	(23, 1, 11, 'topic', 'Topic', 'textarea', NULL, 1, 1, NULL),
	(24, 1, 12, 'product_name', 'Product name', 'textbox', 'e.g. Amazon, Google', 1, 1, NULL),
	(25, 1, 12, 'audience', 'Audience', 'textbox', 'e.g. Women, Aliens', 1, 1, NULL),
	(26, 1, 12, 'product_description', 'Product description', 'textarea', 'e.g. VR is an innovative device that can allow you to be part of virtual world', 1, 1, NULL),
	(27, 1, 13, 'product_name', 'Product name', 'textbox', 'e.g. Amazon, Google', 1, 1, NULL),
	(28, 1, 13, 'audience', 'Audience', 'textbox', 'e.g. Women, Aliens', 1, 1, NULL),
	(29, 1, 13, 'product_description', 'Product description', 'textarea', 'e.g. VR is an innovative device that can allow you to be part of virtual world', 1, 1, NULL),
	(30, 1, 14, 'product_name', 'Product name', 'textbox', 'e.g. Amazon, Google', 1, 1, NULL),
	(31, 1, 14, 'audience', 'Audience', 'textbox', 'e.g. Women, Aliens', 1, 1, NULL),
	(32, 1, 14, 'product_description', 'Product description', 'textarea', 'e.g. VR is an innovative device that can allow you to be part of virtual world', 1, 1, NULL),
	(33, 1, 15, 'keyword', 'Keyword', 'textbox', 'e.g. Internet', 1, 1, NULL),
	(34, 1, 16, 'product_name', 'Product name', 'textbox', 'e.g. Amazon, Google', 1, 1, NULL),
	(35, 1, 16, 'product_description', 'Product description', 'textarea', 'e.g. VR is an innovative device that can allow you to be part of virtual world', 1, 1, NULL),
	(36, 1, 17, 'what_is_your_question', 'What is your question?', 'textbox', NULL, 1, 1, NULL),
	(37, 1, 17, 'suggest_guiding_information', 'Suggest guiding information', 'textarea', NULL, 1, 1, NULL),
	(38, 1, 18, 'enter_your_text', 'Enter your text', 'textarea', 'e.g. XYZ is a leading toy making company', 1, 1, NULL),
	(39, 1, 18, 'focus_keywords', 'Focus keywords', 'textbox', NULL, 1, 1, NULL),
	(40, 1, 19, 'essay_title', 'Essay title', 'textbox', 'e.g. Amazing cuisine culture of Mexico', 1, 1, NULL),
	(41, 1, 19, 'focus_keywords', 'Focus keywords', 'textarea', 'e.g. taco, sangria, paella', 1, 1, NULL),
	(42, 1, 20, 'product_name', 'Product name', 'textbox', 'e.g. Amazing cuisine culture of Mexico', 1, 1, NULL),
	(43, 1, 20, 'focus_keywords', 'Focus keywords', 'textarea', 'e.g. taco, sangria, paella', 1, 1, NULL),
	(44, 1, 21, 'article_title', 'Article title', 'textbox', 'e.g. Amazing cuisine culture of Mexico', 1, 1, NULL),
	(45, 1, 21, 'focus_keywords', 'Focus keywords', 'textarea', 'e.g. taco, sangria, paella', 1, 1, NULL),
	(46, 1, 22, 'blog_post_title', 'Blog post title', 'textbox', 'e.g. 5 best places to visit in Spain', 1, 1, NULL),
	(47, 1, 22, 'what_is_your_blog_post_about', 'What is your blog post about?', 'textarea', 'Describe your blog article', 1, 1, NULL),
	(48, 1, 23, 'what_is_your_blog_post_about', 'What is your blog post about?', 'textarea', 'Describe your blog article', 1, 1, NULL),
	(49, 1, 24, 'blog_post_title', 'Blog post title', 'textbox', 'e.g. 5 best places to visit in Spain', 1, 1, NULL),
	(50, 1, 24, 'what_is_your_blog_post_about', 'What is your blog post about?', 'textarea', 'Describe your blog article', 1, 1, NULL),
	(51, 1, 25, 'what_is_your_blog_post_about', 'What is your blog post about?', 'textarea', 'Describe your blog post', 1, 1, NULL),
	(52, 1, 26, 'your_company_or_product_name', 'Your company or product name', 'textbox', 'e.g Creative minds', 1, 1, NULL),
	(53, 1, 26, 'describe_your_company_or_product', 'Describe your company or product', 'textarea', 'e.g. XYZ is a leading toy making company', 1, 1, NULL),
	(54, 1, 26, 'context_to_include_in_the_email', 'Context to include in the email', 'textarea', NULL, 1, 1, NULL),
	(55, 1, 27, 'what_would_you_like_to_rewrite', 'What would you like to rewrite?', 'textarea', 'e.g. Enter your text to rewrite', 1, 1, NULL),
	(56, 1, 28, 'what_is_your_story_about', 'What is your story about?', 'textarea', 'Provide as much details as possible for creating a story tale', 1, 1, NULL),
	(57, 1, 29, 'product_name', 'Product name', 'textbox', 'e.g. Amazon, Google', 1, 1, NULL),
	(58, 1, 29, 'audience', 'Audience', 'textbox', 'e.g. Women, Aliens', 1, 1, NULL),
	(59, 1, 29, 'product_description', 'Product description', 'textarea', 'e.g. VR is an innovative device that can allow you to be part of virtual world', 1, 1, NULL),
	(60, 1, 30, 'product_name', 'Product name', 'textbox', 'e.g. Amazon, Google', 1, 1, NULL),
	(61, 1, 30, 'audience', 'Audience', 'textbox', 'e.g. Women, Aliens', 1, 1, NULL),
	(62, 1, 30, 'product_description', 'Product description', 'textarea', 'e.g. VR is an innovative device that can allow you to be part of virtual world', 1, 1, NULL),
	(63, 1, 31, 'product_name', 'Product name', 'textbox', 'e.g. Amazon, Google', 1, 1, NULL),
	(64, 1, 31, 'what_is_the_question_you_are_generating_answers_for', 'What is the question you are generating answers for?', 'textbox', 'e.g. How to use this product?', 1, 1, NULL),
	(65, 1, 31, 'product_description', 'Product description', 'textarea', 'e.g. Provide product details', 1, 1, NULL),
	(66, 1, 32, 'product_name', 'Product name', 'textbox', 'e.g. VR, Honda', 1, 1, NULL),
	(67, 1, 32, 'product_description', 'Product description', 'textarea', 'e.g. Provide product details', 1, 1, NULL),
	(68, 1, 33, 'your_company_or_product_name', 'Your company or product name', 'textbox', 'e.g. Creative minds', 1, 1, NULL),
	(69, 1, 33, 'describe_your_company_or_product', 'Describe your company or product', 'textarea', 'e.g. XYZ is a leading toy making company', 1, 1, NULL),
	(70, 1, 33, 'follow_up_after', 'Follow up after', 'textbox', NULL, 1, 1, NULL),
	(71, 1, 33, 'audience', 'Audience', 'textbox', 'e.g. Women, Aliens', 1, 1, NULL),
	(72, 1, 34, 'product_name', 'Product name', 'textbox', 'e.g. VR, Honda', 1, 1, NULL),
	(73, 1, 34, 'audience', 'Audience', 'textbox', 'e.g. Women, Aliens', 1, 1, NULL),
	(74, 1, 34, 'product_description', 'Product description', 'textarea', 'e.g. Provide product details', 1, 1, NULL),
	(75, 1, 35, 'product_name', 'Product name', 'textbox', 'e.g. VR, Honda', 1, 1, NULL),
	(76, 1, 35, 'audience', 'Audience', 'textbox', 'e.g. Women, Aliens', 1, 1, NULL),
	(77, 1, 35, 'product_description', 'Product description', 'textarea', 'e.g. Provide product details', 1, 1, NULL),
	(78, 1, 36, 'include_your_text_here_to_check', 'Include your text here to check', 'textarea', NULL, 1, 1, NULL),
	(79, 1, 37, 'what_is_your_instragram_post_about', 'What is your instragram post about?', 'textarea', 'e.g. start earning money online', 1, 1, NULL),
	(80, 1, 38, 'enter_a_keyword', 'Enter a keyword', 'textbox', 'e.g.  makeup', 1, 1, NULL),
	(81, 1, 39, 'website_name', 'Website name', 'textbox', 'e.g. Amazon, Google', 1, 1, NULL),
	(82, 1, 39, 'website_description', 'Website description', 'textarea', 'e.g. Describe what your website or business do', 1, 1, NULL),
	(83, 1, 39, 'keywords', 'Keywords', 'textbox', 'e.g.  cloud services, databases', 1, 1, NULL),
	(84, 1, 40, 'paragraph_description', 'Paragraph description', 'textarea', 'e.g. Lime or lemon what is better?', 1, 1, NULL),
	(85, 1, 40, 'focus_keywords', 'Focus keywords', 'textbox', 'e.g. fruit, lime', 1, 1, NULL),
	(86, 1, 41, 'product_name', 'Product name', 'textbox', 'e.g. VR, Honda', 1, 1, NULL),
	(87, 1, 41, 'audience', 'Audience', 'textbox', 'e.g. Women, Aliens', 1, 1, NULL),
	(88, 1, 41, 'product_description', 'Product description', 'textarea', 'e.g. Provide product details', 1, 1, NULL),
	(89, 1, 42, 'product_name', 'Product name', 'textbox', 'e.g. VR, Honda', 1, 1, NULL),
	(90, 1, 42, 'audience', 'Audience', 'textbox', 'e.g. Women, Aliens', 1, 1, NULL),
	(91, 1, 42, 'product_description', 'Product description', 'textarea', 'e.g. Provide product details', 1, 1, NULL),
	(92, 1, 43, 'seed_words', 'Seed words', 'textbox', 'e.g. flow, app, tech', 1, 1, NULL),
	(93, 1, 43, 'product_description', 'Product description', 'textarea', 'e.g. Provide product details', 1, 1, NULL),
	(94, 1, 44, 'product_name', 'Product name', 'textbox', 'e.g. iPhone, Samsung', 1, 1, NULL),
	(95, 1, 44, 'product_description', 'Product description', 'textarea', 'e.g. Explain what kind of cell phone you can to compare', 1, 1, NULL),
	(96, 1, 45, 'your_company', 'Your company', 'textbox', 'AIwrite', 1, 1, NULL),
	(97, 1, 45, 'describe_your_company', 'Describe your company', 'textarea', 'e.g. XYZ is a leading toy making company', 1, 1, NULL),
	(98, 1, 46, 'what_is_this_post_about', 'What is this post about?', 'textarea', 'e.g. I got fluent in Spanish in 1 week', 1, 1, NULL),
	(99, 1, 47, 'seed_words', 'Seed words', 'textbox', 'e.g. flow, app, tech', 1, 1, NULL),
	(100, 1, 47, 'startup_description', 'Startup description', 'textarea', 'e.g. Explain what your statrup idea is about', 1, 1, NULL),
	(101, 1, 48, 'what_would_you_like_to_summarize', 'What would you like to summarize?', 'textarea', 'e.g. Enter your text to summarize', 1, 1, NULL),
	(102, 1, 49, 'what_would_you_like_to_summarize', 'What would you like to summarize?', 'textarea', 'e.g. Enter your text to summarize', 1, 1, NULL),
	(103, 1, 50, 'article', 'Article', 'textbox', 'e.g 10 ways to create a website', 1, 1, NULL),
	(104, 1, 50, 'sub_title_description', 'Sub title description', 'textarea', 'e.g Why you should create a website', 1, 1, NULL),
	(105, 1, 51, 'your_product', 'Your product', 'textbox', NULL, 1, 1, NULL),
	(106, 1, 51, 'your_product_description', 'Your product description', 'textarea', NULL, 1, 1, NULL),
	(107, 1, 52, 'what_is_the_title_of_your_video', 'What is the title of your video?', 'textarea', NULL, 1, 1, NULL),
	(108, 1, 53, 'what_is_your_video_about', 'What is your video about?', 'textarea', NULL, 1, 1, NULL),
	(109, 1, 54, 'what_is_your_video_about', 'What is your video about?', 'textarea', NULL, 1, 1, NULL),
	(110, 1, 55, 'your_company', 'Your company', 'textbox', 'AIwrite', 1, 1, NULL),
	(111, 1, 55, 'describe_your_company', 'Describe your company', 'textarea', NULL, 1, 1, NULL),
	(112, 1, 55, 'audience', 'Audience', 'textbox', NULL, 1, 1, NULL),
	(113, 1, 56, 'enter_your_video_title_or_keyword', 'Enter your video title or keyword', 'textarea', 'Software', 1, 1, NULL),
	(114, 1, 57, 'poem_title', 'poem title', 'textbox', 'e.g. I love Nairobi', 1, 1, '2023-04-15 11:33:51'),
	(115, 1, 57, 'poem_keywords', 'poem keywords', 'textarea', 'e.g. National park', 1, 1, '2023-04-15 11:33:51'),
	(116, 1, 58, 'job_title', 'Job title', 'textbox', 'e.g. Software developer', 1, 1, '2023-04-15 11:46:52'),
	(117, 1, 58, 'your_skills', 'Your skills', 'textarea', 'e.g. PHP, HTML, CSS', 1, 1, '2023-04-15 11:46:52'),
	(118, 1, 58, 'your_education', 'Your education', 'textbox', 'e.g. Degree', 1, 1, '2023-04-16 09:28:47');
/*!40000 ALTER TABLE `openai_template_fields` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `openai_tones` (
  `openai_tone_id` int NOT NULL AUTO_INCREMENT,
  `openai_tone` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`openai_tone_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=38 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `openai_tones` DISABLE KEYS */;
INSERT INTO `openai_tones` (`openai_tone_id`, `openai_tone`) VALUES
	(1, 'Authoritative'),
	(2, 'Caring'),
	(3, 'Cheerful'),
	(4, 'Coarse'),
	(5, 'Conservative'),
	(6, 'Conversational'),
	(7, 'Casual'),
	(8, 'Dry'),
	(9, 'Edgy'),
	(10, 'Enthusiastic'),
	(11, 'Formal'),
	(12, 'Frank'),
	(13, 'Friendly'),
	(14, 'Fun'),
	(15, 'Funny'),
	(16, 'Humorous'),
	(17, 'Informative'),
	(18, 'Irreverent'),
	(19, 'Matter-of-fact'),
	(20, 'Nostalgic'),
	(21, 'Passionate'),
	(22, 'Playful'),
	(23, 'Professional'),
	(24, 'Provocative'),
	(25, 'Quirky'),
	(26, 'Respectful'),
	(27, 'Romantic'),
	(28, 'Sarcastic'),
	(29, 'Serious'),
	(30, 'Smart'),
	(31, 'Snarky'),
	(32, 'Sympathetic'),
	(33, 'Trendy'),
	(34, 'Trustworthy'),
	(35, 'Unapologetic'),
	(36, 'Upbeat'),
	(37, 'Witty');
/*!40000 ALTER TABLE `openai_tones` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `options` (
  `option_id` int NOT NULL AUTO_INCREMENT,
  `option_name` varchar(60) NOT NULL,
  `option_value` longtext NOT NULL,
  `option_autoload` tinyint NOT NULL DEFAULT '1',
  PRIMARY KEY (`option_id`),
  UNIQUE KEY `option_name` (`option_name`)
) ENGINE=MyISAM AUTO_INCREMENT=163 DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

/*!40000 ALTER TABLE `options` DISABLE KEYS */;
INSERT INTO `options` (`option_id`, `option_name`, `option_value`, `option_autoload`) VALUES
	(1, 'system_version', '2.1 build 20250517', 1),
	(2, 'database_version', '2.1 build 20250517', 1),
	(3, 'paypal_pro_live_enabled', '0', 1),
	(4, 'paypal_pro_label', 'Pay with PayPal Pro', 1),
	(5, 'stripe_live_enabled', '0', 1),
	(6, 'stripe_label', 'Pay with Stripe', 1),
	(7, 'authorize_net_live_enabled', '0', 1),
	(8, 'authorize_net_label', 'Pay using Authorize.Net', 1),
	(9, 'paypal_standard_live_enabled', '0', 1),
	(10, 'paypal_standard_label', 'Pay with PayPal Standard', 1),
	(11, 'twocheckout_live_enabled', '0', 1),
	(12, 'twocheckout_label', 'Pay with 2Checkout', 1),
	(13, 'confirm_order_automatically', '1', 1),
	(14, 'default_discount', '0', 1),
	(15, 'default_tax', '0', 1),
	(16, 'allowed_file_types', 'gif,png,jpeg,jpg,pdf,doc,docx,xls,zip,rar,xlsx,sql', 1),
	(17, 'assign_ticket_randomly', '1', 1),
	(18, 'assign_ticket_randomly_to', '', 1),
	(19, 'backup_database_automatically', '1', 1),
	(20, 'default_currency', 'USD', 1),
	(21, 'new_orders_by', '', 1),
	(22, 'default_system_logo', 'default_logo.png', 1),
	(23, 'default_system_favicon', 'default_favicon.png', 1),
	(25, 'invoice_due_after', '2', 1),
	(26, 'currency_symbol', '$', 1),
	(27, 'invoice_prefix', 'INV', 1),
	(28, 'commission_rate', '10', 1),
	(29, 'invoice_thank_you_note', 'Thank you for doing business with us.', 1),
	(30, 'create_accounts', '0', 1),
	(31, 'use_currency_symbol', '1', 1),
	(32, 'delete_database_backups_older_than', '7', 1),
	(33, 'notify_department_members', '1', 1),
	(34, 'records_per_page', '12', 1),
	(35, 'allow_customer_to_modify_the_amount_to_pay', '1', 1),
	(37, 'order_prefix', 'ORD', 1),
	(38, 'entry_prefix', 'ENT', 1),
	(42, 'use_email', 'do-not-reply@mybizcms.com', 1),
	(43, 'default_date_format', 'j M Y', 1),
	(44, 'default_datetime_format', 'j F Y g:i a', 1),
	(45, 'website_title', 'AIdoc', 1),
	(46, 'website_description', '', 1),
	(47, 'website_keywords', '', 1),
	(48, 'htmlentities_decode_enabled', '1', 1),
	(51, 'allow_customer_place_orders', '1', 1),
	(52, 'clients_addon_urlroot', ' ', 1),
	(53, 'tcpdf_font', 'times', 1),
	(54, 'tcpdf_font_size', '12', 1),
	(55, 'tcpdf_orientation', 'P', 1),
	(56, 'tcpdf_layout_size', 'A4', 1),
	(57, 'include_invoice_thank_you_note', '1', 1),
	(58, 'include_invoice_terms', '1', 1),
	(59, 'include_invoice_admin_note', '1', 1),
	(60, 'include_invoice_client_note', '1', 1),
	(61, 'tcpdf_header_colour', '#ffffff', 1),
	(49, 'order_lead', '1', 1),
	(50, 'order_stage', '2', 1),
	(62, 'doitx_secret_key', ' ', 1),
	(63, 'pesapal_live_enabled', '1', 1),
	(64, 'pesapal_label', 'Pay with Pesapal', 0),
	(65, 'paytm_live_enabled', '0', 1),
	(66, 'paytm_label', 'Pay with PayTM', 0),
	(67, 'payu_money_live_enabled', '0', 1),
	(68, 'payu_money_label', 'Pay with payU Money', 1),
	(69, 'mpesa_live_enabled', '0', 1),
	(70, 'mpesa_label', 'Pay with mPesa', 1),
	(71, 'default_language', 'en', 1),
	(72, 'twilio_live_enabled', '0', 0),
	(73, 'clickatell_live_enabled', '1', 1),
	(74, 'movesms_live_enabled', '0', 0),
	(75, 'msg91_live_enabled', '0', 0),
	(76, 'bulksms_live_enabled', '0', 0),
	(77, 'plivo_live_enabled', '0', 0),
	(78, 'smscluster_live_enabled', '0', 0),
	(79, 'celcom_live_enabled', '0', 0),
	(80, 'smsgatewayhub_live_enabled', '0', 0),
	(81, 'infobip_live_enabled', '0', 0),
	(82, 'smsglobal_live_enabled', '0', 0),
	(83, 'sendgrid_live_enabled', '1', 1),
	(84, 'mailchimp_live_enabled', '1', 1),
	(85, 'smtp_live_enabled', '1', 1),
	(86, 'hubtel_live_enabled', '0', 0),
	(87, 'delete_read_notifications_older_than', '4', 1),
	(88, 'delete_unread_notifications_older_than', '7', 1),
	(89, 'minimum_payment_acceptable', '0.10', 1),
	(90, 'sslcommerz_live_enabled', '0', 1),
	(91, 'sslcommerz_label', 'Pay with sslcommerz', 1),
	(92, 'voguepay_live_enabled', '0', 1),
	(93, 'voguepay_label', 'Pay with Voguepay', 1),
	(94, 'paystack_live_enabled', '0', 1),
	(95, 'paystack_label', 'Pay with Paystack', 1),
	(96, 'mercadopago_live_enabled', '0', 1),
	(97, 'mercadopago_label', 'Pay with Mercadopago', 1),
	(98, 'razorpay_live_enabled', '0', 1),
	(99, 'razorpay_label', 'Pay with Razorpay', 1),
	(100, 'instamojo_live_enabled', '0', 1),
	(101, 'instamojo_label', 'Pay with Instamojo', 1),
	(102, 'esewa_live_enabled', '0', 1),
	(103, 'esewa_label', 'Pay with Esewa Epay', 1),
	(104, 'cashfree_live_enabled', '0', 1),
	(105, 'cashfree_label', 'Pay with Cashfree', 1),
	(106, 'toyyibpay_live_enabled', '0', 1),
	(107, 'toyyibpay_label', 'Pay with Toyyibpay', 1),
	(108, 'aamarpay_live_enabled', '0', 1),
	(109, 'aamarpay_label', 'Pay with Aamarpay', 1),
	(110, 'payfast_live_enabled', '0', 1),
	(111, 'payfast_label', 'Pay with payfast', 1),
	(112, 'payhere_live_enabled', '0', 1),
	(113, 'payhere_label', 'Pay with payhere', 1),
	(114, 'iyzico_live_enabled', '0', 1),
	(115, 'iyzico_label', 'Pay with iyzico', 1),
	(116, 'bkash_live_enabled', '0', 1),
	(117, 'bkash_label', 'Pay with bkash', 1),
	(118, 'payku_live_enabled', '0', 1),
	(119, 'payku_label', 'Pay with payku', 1),
	(120, 'ngenius_live_enabled', '0', 1),
	(121, 'ngenius_label', 'Pay with ngenius', 1),
	(122, 'nagad_live_enabled', '0', 1),
	(123, 'nagad_label', 'Pay with nagad', 1),
	(124, 'paykun_live_enabled', '0', 1),
	(125, 'paykun_label', 'Pay with paykun', 1),
	(126, 'hyperpay_live_enabled', '0', 1),
	(127, 'hyperpay_label', 'Pay with Hyperpay', 1),
	(128, 'paygate_live_enabled', '0', 1),
	(129, 'paygate_label', 'Pay with Paygate', 1),
	(130, 'flutterwave_live_enabled', '0', 1),
	(131, 'flutterwave_label', 'Pay with Flutterwave', 1),
	(132, 'approve_subscription_automatically', '0', 1),
	(133, 'subscription_prefix', 'SUB', 1),
	(134, 'enable_google_recaptcha', '0', 1),
	(135, 'privacy_policy_page', '', 1),
	(136, 'terms_and_conditions_page', '', 1),
	(137, 'last_cronjob', '2023-04-14 08:49:40', 1),
	(138, 'default_timezone', 'Africa/Nairobi', 1),
	(139, 'openai_api_key', '', 1),
	(153, 'payout_prefix', 'PYT', 1),
	(140, 'google_font_link', '<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Krub:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">', 1),
	(141, 'google_font_css_rules', 'font-family: \'Krub\', sans-serif;\r\n\r\nfont-family: \'Open Sans\', sans-serif;\r\n\r\nfont-family: \'Poppins\', sans-serif;', 1),
	(155, 'stable_diffusion_api_key', 'API KEY', 1),
	(156, 'coinbase_live_enabled', '0', 1),
	(157, 'coinbase_label', 'Pay with Coinbase', 1),
	(143, 'custom_script_in_header', 'header', 1),
	(144, 'custom_script_in_footer', 'footer', 1),
	(154, 'stable_diffusion_engine_slug', 'stable-diffusion-xl-1024-v1-0', 1),
	(146, 'topup_prefix', 'TOP', 1),
	(147, 'enable_affiliate', '0', 1),
	(148, 'affiliate_rule_id', '1', 1),
	(149, 'affiliate_commission_rate', '49', 1),
	(150, 'affiliate_minimum_payout', '31', 1),
	(151, 'affiliate_action_phrase', 'Invite your friends, and when they subscribe, you can get 50% commission of their purchase(s).', 1),
	(152, 'affiliate_guidelines', '1. Share your referral link with your friends to\r\n2. For their subscription, you will receive a commissions\r\n3. Include your Bank Requisites or Paypal email in My Gateway tab to receive your commissions\r\n4. Request payouts under My Payouts tab\r\n5. Checkout all your referrals under My Referrals tab', 1),
	(158, 'gemini_api_key', 'gemini', 1),
	(159, 'deepseek_api_key', 'sk-deepseek', 1),
	(160, 'xai_api_key', 'grokKey', 1),
	(161, 'anthropic_api_key', 'anthropic', 1),
	(162, 'anthropic_version', '2023-06-01', 1);
/*!40000 ALTER TABLE `options` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `packages` (
  `package_id` int NOT NULL AUTO_INCREMENT,
  `package_name` varchar(100) DEFAULT NULL,
  `openai_model` varchar(100) DEFAULT NULL,
  `openai_images_model` varchar(100) DEFAULT NULL,
  `package_maximum_result_length` int DEFAULT NULL,
  `package_words` int DEFAULT NULL,
  `package_images` int DEFAULT NULL,
  `accept_words_topup` int DEFAULT NULL,
  `accept_images_topup` int DEFAULT NULL,
  `accept_words_model_selection` int DEFAULT NULL,
  `accept_images_model_selection` int DEFAULT NULL,
  `package_duration` int DEFAULT NULL,
  `package_duration_type` varchar(100) DEFAULT NULL,
  `package_cost` float(11,2) DEFAULT NULL,
  `package_description` longtext,
  `package_featured` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`package_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `packages` DISABLE KEYS */;
/*!40000 ALTER TABLE `packages` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `package_features` (
  `package_feature_id` int NOT NULL AUTO_INCREMENT,
  `package_feature_description` longtext,
  `package_feature_order` int DEFAULT NULL,
  PRIMARY KEY (`package_feature_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `package_features` DISABLE KEYS */;
/*!40000 ALTER TABLE `package_features` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `package_items` (
  `package_item_id` int NOT NULL AUTO_INCREMENT,
  `package_id` int DEFAULT NULL,
  `package_feature_id` int DEFAULT NULL,
  `package_item_order` int unsigned DEFAULT NULL,
  PRIMARY KEY (`package_item_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `package_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `package_items` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `package_languages` (
  `package_language_id` int NOT NULL AUTO_INCREMENT,
  `package_id` int DEFAULT NULL,
  `openai_language_id` int DEFAULT NULL,
  `package_language_order` int unsigned DEFAULT NULL,
  PRIMARY KEY (`package_language_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `package_languages` DISABLE KEYS */;
/*!40000 ALTER TABLE `package_languages` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `package_templates` (
  `package_template_id` int NOT NULL AUTO_INCREMENT,
  `package_id` int DEFAULT NULL,
  `openai_template_id` int DEFAULT NULL,
  `package_template_order` int unsigned DEFAULT NULL,
  PRIMARY KEY (`package_template_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `package_templates` DISABLE KEYS */;
/*!40000 ALTER TABLE `package_templates` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `pages` (
  `page_id` int NOT NULL AUTO_INCREMENT,
  `page_added_by` int NOT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `page_slug` varchar(255) DEFAULT NULL,
  `page_background` varchar(255) DEFAULT NULL,
  `page_short_description` longtext,
  `page_description` mediumtext,
  `show_in_header` int NOT NULL DEFAULT '0',
  `show_in_footer` int NOT NULL DEFAULT '0',
  `page_status_id` int NOT NULL,
  `page_date_added` datetime DEFAULT NULL,
  PRIMARY KEY (`page_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `paiementpro_settings` (
  `paiementpro_id` int NOT NULL AUTO_INCREMENT,
  `paiementpro_status` int NOT NULL,
  `paiementpro_url` varchar(200) NOT NULL,
  `paiementpro_merchantid` varchar(255) DEFAULT NULL,
  `paiementpro_apicredid` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`paiementpro_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `paiementpro_settings` DISABLE KEYS */;
INSERT INTO `paiementpro_settings` (`paiementpro_id`, `paiementpro_status`, `paiementpro_url`, `paiementpro_merchantid`, `paiementpro_apicredid`) VALUES
	(1, 1, 'https://www.paiementpro.net/webservice/', NULL, NULL),
	(2, 0, 'https://www.paiementpro.net/webservice/', NULL, NULL);
/*!40000 ALTER TABLE `paiementpro_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `payfast_settings` (
  `payfast_id` int NOT NULL AUTO_INCREMENT,
  `payfast_status` int DEFAULT NULL,
  `payfast_url` varchar(255) DEFAULT NULL,
  `payfast_merchant_id` varchar(255) DEFAULT NULL,
  `payfast_merchant_key` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`payfast_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `payfast_settings` DISABLE KEYS */;
INSERT INTO `payfast_settings` (`payfast_id`, `payfast_status`, `payfast_url`, `payfast_merchant_id`, `payfast_merchant_key`) VALUES
	(1, 1, 'https://toyyibpay.com', NULL, NULL),
	(2, 0, 'https://dev.toyyibpay.com', NULL, NULL);
/*!40000 ALTER TABLE `payfast_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `paygate_settings` (
  `paygate_id` int NOT NULL AUTO_INCREMENT,
  `paygate_status` int DEFAULT NULL,
  `paygate_url` varchar(255) DEFAULT NULL,
  `paygate_redirection_url` varchar(255) DEFAULT NULL,
  `paygate_verification_url` varchar(255) DEFAULT NULL,
  `paygate_paygate_id` varchar(255) DEFAULT NULL,
  `paygate_encryption_key` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`paygate_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `paygate_settings` DISABLE KEYS */;
INSERT INTO `paygate_settings` (`paygate_id`, `paygate_status`, `paygate_url`, `paygate_redirection_url`, `paygate_verification_url`, `paygate_paygate_id`, `paygate_encryption_key`) VALUES
	(1, 1, 'https://secure.paygate.co.za/payweb3/initiate.trans', 'https://secure.paygate.co.za/payweb3/process.trans', 'https://secure.paygate.co.za/payweb3/query.trans', NULL, NULL),
	(2, 0, 'https://secure.paygate.co.za/payweb3/initiate.trans', 'https://secure.paygate.co.za/payweb3/process.trans', 'https://secure.paygate.co.za/payweb3/query.trans', NULL, NULL);
/*!40000 ALTER TABLE `paygate_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `payhere_settings` (
  `payhere_id` int NOT NULL AUTO_INCREMENT,
  `payhere_status` int DEFAULT NULL,
  `payhere_url` varchar(255) DEFAULT NULL,
  `payhere_merchant_id` varchar(255) DEFAULT NULL,
  `payhere_secret` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`payhere_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `payhere_settings` DISABLE KEYS */;
INSERT INTO `payhere_settings` (`payhere_id`, `payhere_status`, `payhere_url`, `payhere_merchant_id`, `payhere_secret`) VALUES
	(1, 1, 'https://www.payhere.lk/pay/checkout', NULL, NULL),
	(2, 0, 'https://sandbox.payhere.lk/pay/checkout', NULL, NULL);
/*!40000 ALTER TABLE `payhere_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `paykun_settings` (
  `paykun_id` int NOT NULL AUTO_INCREMENT,
  `paykun_status` int DEFAULT NULL,
  `paykun_url` varchar(255) DEFAULT NULL,
  `paykun_store_id` varchar(255) DEFAULT NULL,
  `paykun_signature_key` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`paykun_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `paykun_settings` DISABLE KEYS */;
INSERT INTO `paykun_settings` (`paykun_id`, `paykun_status`, `paykun_url`, `paykun_store_id`, `paykun_signature_key`) VALUES
	(1, 1, 'https://toyyibpay.com', NULL, NULL),
	(2, 0, 'https://dev.toyyibpay.com', NULL, NULL);
/*!40000 ALTER TABLE `paykun_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `payku_settings` (
  `payku_id` int NOT NULL AUTO_INCREMENT,
  `payku_status` int DEFAULT NULL,
  `payku_url` varchar(255) DEFAULT NULL,
  `payku_public_token` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`payku_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `payku_settings` DISABLE KEYS */;
INSERT INTO `payku_settings` (`payku_id`, `payku_status`, `payku_url`, `payku_public_token`) VALUES
	(1, 1, 'https://app.payku.cl/api', NULL),
	(2, 0, 'https://des.payku.cl/api', NULL);
/*!40000 ALTER TABLE `payku_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `payments` (
  `payment_id` int NOT NULL AUTO_INCREMENT,
  `payment_uid` varchar(200) NOT NULL,
  `payment_added_by` int NOT NULL,
  `is_customer` int DEFAULT NULL,
  `invoice_id` int DEFAULT NULL,
  `payment_option_id` varchar(200) DEFAULT NULL,
  `transaction_id` varchar(200) NOT NULL,
  `transaction_reference` varchar(255) DEFAULT NULL,
  `amount_paid` float(11,2) NOT NULL,
  `payment_date_added` datetime NOT NULL,
  `payment_post_status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`payment_id`),
  UNIQUE KEY `transaction_id` (`transaction_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `payment_options` (
  `payment_option_id` int NOT NULL AUTO_INCREMENT,
  `payment_option` varchar(255) NOT NULL,
  `payment_option_name` varchar(255) NOT NULL,
  `payment_option_description` longtext,
  `payment_option_currencies` longtext,
  `payment_option_zero_decimal_currencies` longtext,
  `payment_option_online` int DEFAULT NULL,
  `payment_option_added_by` int DEFAULT NULL,
  `payment_option_status_id` int NOT NULL DEFAULT '1',
  `payment_option_date_added` datetime DEFAULT NULL,
  PRIMARY KEY (`payment_option_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=24 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `payment_options` DISABLE KEYS */;
INSERT INTO `payment_options` (`payment_option_id`, `payment_option`, `payment_option_name`, `payment_option_description`, `payment_option_currencies`, `payment_option_zero_decimal_currencies`, `payment_option_online`, `payment_option_added_by`, `payment_option_status_id`, `payment_option_date_added`) VALUES
	(1, 'paypal_standard', 'PayPal Standard', NULL, 'AUD, GBP, CAD, CZK, DKK, EUR, HKD, HUF, ILS, JPY, MXN, TWD, NZD, NOK, PHP, PLN, RUB, SGD, SEK, CHF, THB, USD', NULL, 1, 1, 1, '2023-02-25 13:21:19'),
	(2, 'paypal_pro', 'PayPal Pro', NULL, 'AUD, GBP, CAD, CZK, DKK, EUR, HKD, HUF, ILS, JPY, MXN, TWD, NZD, NOK, PHP, PLN, RUB, SGD, SEK, CHF, THB, USD', NULL, 1, 1, 1, '2023-02-25 13:21:19'),
	(3, 'payu_money', 'PAYU Money', NULL, 'INR', NULL, 1, 1, 1, '2023-02-25 13:21:20'),
	(4, 'paytm', 'PayTM', NULL, 'INR', NULL, 1, 1, 1, '2023-02-25 13:21:21'),
	(5, 'stripe', 'Stripe', NULL, 'USD, AED, AFN, ALL, AMD, ANG, AOA, ARS, AUD, AWG, AZN, BAM, BBD, BDT, BGN, BMD, BND, BOB, BRL, BSD, BWP, BZD, CAD, CDF, CHF, CNY, COP, CRC, CVE, CZK, DKK, DOP, DZD, EGP, ETB, EUR, FJD, FKP, GBP, GEL, GIP, GMD, GTQ, GYD, HKD, HNL, HRK, HTG, HUF, IDR, ILS, INR, ISK, JMD, KES, KGS, KHR, KYD, KZT, LAK, LBP, LKR, LRD, LSL, MAD, MDL, MKD, MMK, MNT, MOP, MRO, MUR, MVR, MWK, MXN, MYR, MZN, NAD, NGN, NIO, NOK, NPR, NZD, PAB, PEN, PGK, PHP, PKR, PLN, QAR, RON, RSD, RUB, SAR, SBD, SCR, SEK, SGD, SHP, SLL, SOS, SRD, STD, SZL, THB, TJS, TOP, TRY, TTD, TWD, TZS, UAH, UYU, UZS, WST, XCD, YER, ZAR, ZMW', 'BIF, CLP, DJF, GNF, JPY, KMF, KRW, MGA, PYG, RWF, UGX, VND, VUV, XAF, XOF, XPF', 1, 1, 1, '2023-02-25 13:21:21'),
	(6, 'authorize_net', 'Authorize.Net', NULL, 'AUD, CAD, CHF, DKK, EUR, NOK, NZD, PLN, SEK, USD', NULL, 1, 1, 1, '2023-02-25 13:21:22'),
	(7, 'twocheckout', '2Checkout', NULL, 'AFN, ALL, DZD, ARS, AUD, AZN, BSD, BDT, BBD, BZD, BMD, BOB, BWP, BRL, GBP, BND, BGN, CAD, CLP, CNY, COP, CRC, HRK, CZK, DKK, DOP, XCD, EGP, EUR, FJD, GTQ, HKD, HNL, HUF, INR, IDR, ILS, JMD, JPY, KZT, KES, LAK, MMK, LBP, LRD, MOP, MYR, MVR, MRO, MUR, MXN, MAD, NPR, TWD, NZD, NIO, NOK, PKR, PGK, PEN, PHP, PLN, QAR, RON, RUB, WST, SAR, SCR, SGD, SBD, ZAR, KRW, LKR, SEK, CHF, SYP, THB, TOP, TTD, TRY, UAH, AED, USD, VUV, VND, XOF, YER', NULL, 1, 1, 1, '2023-02-25 13:21:22'),
	(8, 'pesapal', 'PesaPal', NULL, 'USD, KES, UGX, TZS, RWF', NULL, 1, 1, 1, '2023-02-25 11:39:49'),
	(9, 'free-trial', 'Free Trial', NULL, NULL, NULL, 0, 1, 1, '2023-02-25 11:39:49'),
	(10, 'flutterwave', 'Flutterwave', NULL, 'ARS,BRL,GBP,CAD,CVE,CLP,COP,CDF,EGP,EUR,GMD,GHS,GNF,KES,LRD,MWK,MXN,MAD,MZN,NGN,SOL,RWF,SLL,STD,ZAR,TZS,UGX,USD,XAF,XOF,ZMK,ZMW', NULL, 1, 1, 1, '2023-02-25 11:39:49'),
	(11, 'sslcommerz', 'SSLCOMMERZ', NULL, 'BDT', NULL, 1, 1, 1, '2023-02-25 11:39:49'),
	(12, 'voguepay', 'Voguepay', NULL, 'GHS,NGN,USD,ZAR', NULL, 1, 1, 1, '2023-02-25 11:39:49'),
	(13, 'esewa', 'Esewa', NULL, 'NPR', NULL, 1, 1, 1, '2023-02-25 11:39:49'),
	(14, 'instamojo', 'Instamojo', NULL, 'INR', NULL, 1, 1, 1, '2023-02-25 11:39:49'),
	(15, 'paystack', 'Paystack', NULL, 'GHS,NGN,USD,ZAR', NULL, 1, 1, 1, '2023-02-25 11:39:49'),
	(16, 'toyyibpay', 'ToyyibPay', NULL, 'MYR', NULL, 1, 1, 1, '2023-02-25 11:39:49'),
	(17, 'aamarpay', 'AamarPay', NULL, 'BDT', NULL, 1, 1, 1, '2023-02-25 11:39:49'),
	(18, 'hyperpay', 'Hyperpay', NULL, 'EUR', NULL, 1, 1, 1, '2023-02-25 11:39:49'),
	(19, 'payhere', 'Payhere', NULL, 'LKR', NULL, 1, 1, 1, '2022-05-25 11:39:49'),
	(20, 'paygate', 'Paygate', NULL, 'ZAR,EUR,USD', NULL, 1, 1, 1, '2022-05-25 11:39:49'),
	(21, 'payhere', 'Payhere', NULL, 'LKR', NULL, 1, 1, 1, '2022-05-25 11:39:49'),
	(22, 'paygate', 'Paygate', NULL, 'ZAR,EUR,USD', NULL, 1, 1, 1, '2022-05-25 11:39:49'),
	(23, 'coinbase', 'Coinbase', NULL, 'USD', NULL, 1, 1, 1, '2022-05-25 11:39:49');
/*!40000 ALTER TABLE `payment_options` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `payouts` (
  `payout_id` int NOT NULL AUTO_INCREMENT,
  `payout_uid` varchar(50) NOT NULL,
  `payout_name` varchar(255) NOT NULL,
  `user_id` int NOT NULL,
  `payout_mode` varchar(100) NOT NULL,
  `payout_address` longtext NOT NULL,
  `payout_transaction_id` varchar(255) DEFAULT NULL,
  `payout_amount` float(11,2) NOT NULL,
  `payout_status_id` int NOT NULL DEFAULT '1',
  `commission_rate` float(11,2) DEFAULT '1.00',
  `payout_note` longtext,
  `payout_date_paid` datetime DEFAULT NULL,
  `payout_date_added` datetime NOT NULL,
  PRIMARY KEY (`payout_id`) USING BTREE,
  UNIQUE KEY `payout_name` (`payout_name`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `payouts` DISABLE KEYS */;
/*!40000 ALTER TABLE `payouts` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `payout_modes` (
  `payout_mode_id` int NOT NULL AUTO_INCREMENT,
  `payout_mode_name` varchar(255) NOT NULL,
  `payout_mode_minimum` float(11,2) DEFAULT '0.00',
  `payout_mode_status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`payout_mode_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `payout_modes` DISABLE KEYS */;
/*!40000 ALTER TABLE `payout_modes` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `payout_status` (
  `payout_status_id` int NOT NULL AUTO_INCREMENT,
  `payout_status` varchar(200) NOT NULL,
  `payout_status_colour` varchar(200) NOT NULL,
  `payout_status_color_code` varchar(200) NOT NULL,
  `payout_status_fa` varchar(200) NOT NULL,
  PRIMARY KEY (`payout_status_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `payout_status` DISABLE KEYS */;
INSERT INTO `payout_status` (`payout_status_id`, `payout_status`, `payout_status_colour`, `payout_status_color_code`, `payout_status_fa`) VALUES
	(1, 'pending', 'info', '#007AFF', 'clock-o'),
	(2, 'paid', 'success', '#1C841B', 'check'),
	(3, 'declined', 'danger', '#DE1D30', 'calendar'),
	(4, 'cancelled', 'dark', '#555555', 'close');
/*!40000 ALTER TABLE `payout_status` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `paypal_pro_settings` (
  `paypal_pro_id` int NOT NULL AUTO_INCREMENT,
  `paypal_pro_status` int NOT NULL,
  `paypal_pro_username` varchar(200) NOT NULL,
  `paypal_pro_password` varchar(255) NOT NULL,
  `paypal_pro_signature` varchar(200) NOT NULL,
  `paypal_pro_endpoint` varchar(255) NOT NULL,
  `paypal_pro_url` varchar(255) NOT NULL,
  PRIMARY KEY (`paypal_pro_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

/*!40000 ALTER TABLE `paypal_pro_settings` DISABLE KEYS */;
INSERT INTO `paypal_pro_settings` (`paypal_pro_id`, `paypal_pro_status`, `paypal_pro_username`, `paypal_pro_password`, `paypal_pro_signature`, `paypal_pro_endpoint`, `paypal_pro_url`) VALUES
	(1, 1, '', '', '', 'https://api-3t.paypal.com/nvp', 'https://www.paypal.com/webscr&cmd=_express-checkout&token='),
	(2, 0, '', '', '', 'https://api-3t.sandbox.paypal.com/nvp', 'https://www.sandbox.paypal.com/webscr&cmd=_express-checkout&token=');
/*!40000 ALTER TABLE `paypal_pro_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `paypal_standard_settings` (
  `paypal_standard_id` int NOT NULL AUTO_INCREMENT,
  `paypal_standard_status` int NOT NULL,
  `paypal_standard_url` varchar(255) NOT NULL,
  `paypal_standard_email` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`paypal_standard_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `paypal_standard_settings` DISABLE KEYS */;
INSERT INTO `paypal_standard_settings` (`paypal_standard_id`, `paypal_standard_status`, `paypal_standard_url`, `paypal_standard_email`) VALUES
	(1, 1, 'https://www.paypal.com/cgi-bin/webscr', ''),
	(2, 0, 'https://www.sandbox.paypal.com/cgi-bin/webscr', '');
/*!40000 ALTER TABLE `paypal_standard_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `paystack_settings` (
  `paystack_id` int NOT NULL AUTO_INCREMENT,
  `paystack_status` int DEFAULT NULL,
  `paystack_url` varchar(255) DEFAULT NULL,
  `paystack_verification_url` varchar(255) DEFAULT NULL,
  `paystack_secret_key` varchar(255) DEFAULT NULL,
  `paystack_public_key` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`paystack_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `paystack_settings` DISABLE KEYS */;
INSERT INTO `paystack_settings` (`paystack_id`, `paystack_status`, `paystack_url`, `paystack_verification_url`, `paystack_secret_key`, `paystack_public_key`) VALUES
	(1, 1, 'https://api.paystack.co/transaction/initialize', 'https://api.paystack.co/transaction/verify/', NULL, NULL),
	(2, 0, 'https://api.paystack.co/transaction/initialize', 'https://api.paystack.co/transaction/verify/', NULL, NULL);
/*!40000 ALTER TABLE `paystack_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `paytm_settings` (
  `paytm_id` int NOT NULL AUTO_INCREMENT,
  `paytm_status` int NOT NULL,
  `paytm_status_url` varchar(255) NOT NULL,
  `paytm_transaction_url` varchar(255) NOT NULL,
  `paytm_merchant_key` varchar(255) DEFAULT NULL,
  `paytm_merchant_mid` varchar(255) DEFAULT NULL,
  `paytm_merchant_website` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`paytm_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `paytm_settings` DISABLE KEYS */;
INSERT INTO `paytm_settings` (`paytm_id`, `paytm_status`, `paytm_status_url`, `paytm_transaction_url`, `paytm_merchant_key`, `paytm_merchant_mid`, `paytm_merchant_website`) VALUES
	(1, 1, 'https://securegw.paytm.in/merchant-status/getTxnStatus', 'https://securegw.paytm.in/theia/processTransaction', '', '', ''),
	(2, 0, 'https://securegw-stage.paytm.in/merchant-status/getTxnStatus', 'https://securegw-stage.paytm.in/theia/processTransaction', '', '', 'web');
/*!40000 ALTER TABLE `paytm_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `payu_money_settings` (
  `payu_money_id` int NOT NULL AUTO_INCREMENT,
  `payu_money_status` int NOT NULL,
  `payu_money_url` varchar(255) NOT NULL,
  `payu_money_merchant_id` varchar(255) NOT NULL,
  `payu_money_merchant_key` varchar(255) NOT NULL,
  `payu_money_merchant_salt` varchar(255) NOT NULL,
  PRIMARY KEY (`payu_money_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `payu_money_settings` DISABLE KEYS */;
INSERT INTO `payu_money_settings` (`payu_money_id`, `payu_money_status`, `payu_money_url`, `payu_money_merchant_id`, `payu_money_merchant_key`, `payu_money_merchant_salt`) VALUES
	(1, 1, 'https://secure.payu.in/_payment', '', '', ''),
	(2, 0, 'https://test.payu.in/_payment', '', '', '');
/*!40000 ALTER TABLE `payu_money_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `permissions` (
  `permission_id` int NOT NULL AUTO_INCREMENT,
  `permission_name` mediumtext NOT NULL,
  `permission_shortname` mediumtext NOT NULL,
  PRIMARY KEY (`permission_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `pesapal_settings` (
  `pesapal_id` int NOT NULL,
  `pesapal_status` int DEFAULT NULL,
  `pesapal_authentication_url` varchar(255) DEFAULT NULL,
  `pesapal_order_request_url` varchar(255) DEFAULT NULL,
  `pesapal_transaction_status_url` varchar(255) DEFAULT NULL,
  `pesapal_notification_id` varchar(255) DEFAULT NULL,
  `pesapal_consumer_key` varchar(255) DEFAULT NULL,
  `pesapal_consumer_secret` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `pesapal_settings` DISABLE KEYS */;
INSERT INTO `pesapal_settings` (`pesapal_id`, `pesapal_status`, `pesapal_authentication_url`, `pesapal_order_request_url`, `pesapal_transaction_status_url`, `pesapal_notification_id`, `pesapal_consumer_key`, `pesapal_consumer_secret`) VALUES
	(1, 1, 'https://pay.pesapal.com/v3/api/Auth/RequestToken', 'https://pay.pesapal.com/v3/api/Transactions/SubmitOrderRequest', 'https://pay.pesapal.com/v3/api/Transactions/GetTransactionStatus', NULL, NULL, NULL),
	(2, 0, 'https://cybqa.pesapal.com/pesapalv3/api/Auth/RequestToken', 'https://cybqa.pesapal.com/pesapalv3/api/Transactions/SubmitOrderRequest', 'https://cybqa.pesapal.com/pesapalv3/api/Transactions/GetTransactionStatus', NULL, NULL, NULL);
/*!40000 ALTER TABLE `pesapal_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `posts` (
  `post_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `post_added_by` bigint unsigned NOT NULL DEFAULT '1',
  `post_date_added` datetime DEFAULT NULL,
  `post_description` longtext NOT NULL,
  `post_title` varchar(50) NOT NULL DEFAULT '',
  `post_slug` varchar(50) DEFAULT NULL,
  `post_status_id` int NOT NULL DEFAULT '1',
  `comment_status` varchar(20) NOT NULL DEFAULT 'open',
  `post_category_id` int DEFAULT NULL,
  `post_password` varchar(20) NOT NULL DEFAULT '',
  `post_featured_image` varchar(200) NOT NULL DEFAULT '',
  `to_ping` text,
  `pinged` text,
  `post_modified` datetime DEFAULT NULL,
  `post_modified_gmt` datetime DEFAULT NULL,
  `post_content_filtered` longtext,
  `post_parent` bigint unsigned NOT NULL DEFAULT '0',
  `guid` varchar(255) NOT NULL DEFAULT '',
  `menu_order` int NOT NULL DEFAULT '0',
  `post_type` varchar(20) NOT NULL DEFAULT 'post',
  `post_mime_type` varchar(100) NOT NULL DEFAULT '',
  `comment_count` bigint NOT NULL DEFAULT '0',
  PRIMARY KEY (`post_id`) USING BTREE,
  KEY `post_parent` (`post_parent`) USING BTREE,
  KEY `post_author` (`post_added_by`) USING BTREE,
  KEY `type_status_date` (`post_type`,`post_status_id`,`post_date_added`,`post_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;

/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `post_categories` (
  `post_category_id` int NOT NULL AUTO_INCREMENT,
  `post_category_added_by` int NOT NULL,
  `post_category_name` varchar(255) NOT NULL,
  `post_category_slug` longtext,
  `post_category_status_id` int NOT NULL DEFAULT '1',
  `post_category_date_added` datetime DEFAULT NULL,
  PRIMARY KEY (`post_category_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `post_categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `post_categories` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `post_comments` (
  `post_comment_id` int NOT NULL AUTO_INCREMENT,
  `post_comment_added_by` int NOT NULL,
  `post_id` int NOT NULL,
  `is_customer` int DEFAULT NULL,
  `post_comment_parent_id` int DEFAULT NULL,
  `post_comment` longtext,
  `post_comment_status_id` int NOT NULL DEFAULT '1',
  `post_comment_date_added` datetime DEFAULT NULL,
  PRIMARY KEY (`post_comment_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `post_comments` DISABLE KEYS */;
/*!40000 ALTER TABLE `post_comments` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `roles` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `role_uid` varchar(200) NOT NULL,
  `role_added_by` int NOT NULL,
  `role_name` varchar(200) NOT NULL,
  `role_date_added` datetime NOT NULL,
  `role_post_status` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`role_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `role_permissions` (
  `role_permissions_id` int NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL,
  `permission_id` int NOT NULL,
  PRIMARY KEY (`role_permissions_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `role_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `role_permissions` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `sendgrid_settings` (
  `sendgrid_id` int NOT NULL AUTO_INCREMENT,
  `sendgrid_api_key` varchar(255) NOT NULL,
  PRIMARY KEY (`sendgrid_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `sendgrid_settings` DISABLE KEYS */;
INSERT INTO `sendgrid_settings` (`sendgrid_id`, `sendgrid_api_key`) VALUES
	(1, '');
/*!40000 ALTER TABLE `sendgrid_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `sessions` (
  `session_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `customer_id` int DEFAULT NULL,
  `session_hash` varchar(64) NOT NULL,
  `redirect_to` varchar(256) DEFAULT NULL,
  `session_date_added` datetime NOT NULL,
  PRIMARY KEY (`session_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `smtp_settings` (
  `smtp_id` int NOT NULL AUTO_INCREMENT,
  `smtp_host` varchar(255) NOT NULL,
  `smtp_encryption` varchar(255) NOT NULL,
  `smtp_username` varchar(255) NOT NULL,
  `smtp_password` varchar(255) NOT NULL,
  `smtp_port` varchar(255) NOT NULL,
  PRIMARY KEY (`smtp_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `smtp_settings` DISABLE KEYS */;
INSERT INTO `smtp_settings` (`smtp_id`, `smtp_host`, `smtp_encryption`, `smtp_username`, `smtp_password`, `smtp_port`) VALUES
	(1, '', '', '', '', '');
/*!40000 ALTER TABLE `smtp_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `social_profiles` (
  `social_profile_id` int NOT NULL AUTO_INCREMENT,
  `social_profile_added_by` int DEFAULT NULL,
  `social_profile_name` varchar(255) DEFAULT NULL,
  `social_profile_slug` varchar(255) DEFAULT NULL,
  `social_profile_icon` varchar(255) DEFAULT NULL,
  `social_profile_link` longtext,
  `social_profile_status_id` int NOT NULL,
  `social_profile_date_added` datetime DEFAULT NULL,
  PRIMARY KEY (`social_profile_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `social_profiles` DISABLE KEYS */;
/*!40000 ALTER TABLE `social_profiles` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `sslcommerz_settings` (
  `sslcommerz_id` int NOT NULL AUTO_INCREMENT,
  `sslcommerz_status` int NOT NULL,
  `sslcommerz_endpoint_url` varchar(255) NOT NULL,
  `sslcommerz_validation_url` varchar(255) NOT NULL,
  `sslcommerz_store_id` varchar(255) DEFAULT NULL,
  `sslcommerz_password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`sslcommerz_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `sslcommerz_settings` DISABLE KEYS */;
INSERT INTO `sslcommerz_settings` (`sslcommerz_id`, `sslcommerz_status`, `sslcommerz_endpoint_url`, `sslcommerz_validation_url`, `sslcommerz_store_id`, `sslcommerz_password`) VALUES
	(1, 1, 'https://securepay.sslcommerz.com/gwprocess/v4/api.php', 'https://securepay.sslcommerz.com/validator/api/validationserverAPI.php', NULL, NULL),
	(2, 0, 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php', 'https://sandbox.sslcommerz.com/validator/api/validationserverAPI.php', NULL, NULL);
/*!40000 ALTER TABLE `sslcommerz_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `stable_diffusion_engines` (
  `stable_diffusion_engine_id` int NOT NULL AUTO_INCREMENT,
  `stable_diffusion_engine` varchar(255) DEFAULT NULL,
  `stable_diffusion_engine_slug` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`stable_diffusion_engine_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `stable_diffusion_engines` DISABLE KEYS */;
/*!40000 ALTER TABLE `stable_diffusion_engines` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `stripe_settings` (
  `stripe_id` int NOT NULL AUTO_INCREMENT,
  `stripe_status` int NOT NULL,
  `stripe_secret_key` varchar(200) NOT NULL,
  `stripe_publishable_key` varchar(200) NOT NULL,
  PRIMARY KEY (`stripe_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `stripe_settings` DISABLE KEYS */;
INSERT INTO `stripe_settings` (`stripe_id`, `stripe_status`, `stripe_secret_key`, `stripe_publishable_key`) VALUES
	(1, 1, '', ''),
	(2, 0, '', '');
/*!40000 ALTER TABLE `stripe_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `subscriptions` (
  `subscription_id` int NOT NULL AUTO_INCREMENT,
  `subscription_uid` varchar(50) NOT NULL,
  `user_id` int NOT NULL,
  `subscription_added_by` int NOT NULL,
  `subscription_name` varchar(100) DEFAULT NULL,
  `package_id` int DEFAULT NULL,
  `payment_option_id` varchar(200) DEFAULT NULL,
  `transaction_id` varchar(200) NOT NULL,
  `transaction_reference` varchar(255) DEFAULT NULL,
  `transaction_status` varchar(255) DEFAULT NULL,
  `transaction_session_id` varchar(255) DEFAULT NULL,
  `subscription_items` longtext,
  `subscription_cost` float(11,2) NOT NULL,
  `subscription_duration` int NOT NULL,
  `subscription_duration_type` varchar(100) DEFAULT NULL,
  `subscription_start_date` datetime NOT NULL,
  `subscription_end_date` datetime NOT NULL,
  `subscription_status_id` int DEFAULT '1',
  `subscription_date_added` datetime NOT NULL,
  `subscription_date_activated` datetime DEFAULT NULL,
  `subscription_date_cancelled` datetime DEFAULT NULL,
  `subscription_post_status` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`subscription_id`),
  UNIQUE KEY `transaction_id` (`transaction_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `subscriptions` DISABLE KEYS */;
/*!40000 ALTER TABLE `subscriptions` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `subscription_status` (
  `subscription_status_id` int NOT NULL AUTO_INCREMENT,
  `subscription_status` varchar(200) NOT NULL,
  `subscription_status_colour` varchar(200) NOT NULL,
  `subscription_status_fa` varchar(200) NOT NULL,
  PRIMARY KEY (`subscription_status_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `subscription_status` DISABLE KEYS */;
INSERT INTO `subscription_status` (`subscription_status_id`, `subscription_status`, `subscription_status_colour`, `subscription_status_fa`) VALUES
	(1, 'pending', 'primary', 'clock-o'),
	(2, 'approved', 'success', 'check'),
	(3, 'cancelled', 'danger', 'close');
/*!40000 ALTER TABLE `subscription_status` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `sub_permissions` (
  `sub_permission_id` int NOT NULL AUTO_INCREMENT,
  `permission_id` int NOT NULL,
  `sub_permission_name` varchar(50) DEFAULT NULL,
  `sub_permission_shortname` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`sub_permission_id`),
  UNIQUE KEY `sub_permission_shortname` (`sub_permission_shortname`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `sub_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sub_permissions` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `supported_currencies` (
  `supported_currency_id` int NOT NULL AUTO_INCREMENT,
  `supported_currency_iso` varchar(3) NOT NULL,
  `supported_currency_symbol` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`supported_currency_id`)
) ENGINE=MyISAM AUTO_INCREMENT=136 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `supported_currencies` DISABLE KEYS */;
INSERT INTO `supported_currencies` (`supported_currency_id`, `supported_currency_iso`, `supported_currency_symbol`) VALUES
	(1, 'USD', '$'),
	(2, 'AED', NULL),
	(3, 'AFN', NULL),
	(4, 'ALL', NULL),
	(5, 'AMD', NULL),
	(6, 'ANG', NULL),
	(7, 'AOA', NULL),
	(8, 'ARS', NULL),
	(9, 'AUD', NULL),
	(10, 'AWG', NULL),
	(11, 'AZN', NULL),
	(12, 'BAM', NULL),
	(13, 'BBD', NULL),
	(14, 'BIF', NULL),
	(15, 'BDT', NULL),
	(16, 'BGN', NULL),
	(17, 'BMD', NULL),
	(18, 'BND', NULL),
	(19, 'BOB', NULL),
	(20, 'BRL', NULL),
	(21, 'BSD', NULL),
	(22, 'BWP', NULL),
	(23, 'BZD', NULL),
	(24, 'CAD', NULL),
	(25, 'CDF', NULL),
	(26, 'CHF', NULL),
	(27, 'CLP', NULL),
	(28, 'CNY', NULL),
	(29, 'COP', NULL),
	(30, 'CRC', NULL),
	(31, 'CVE', NULL),
	(32, 'CZK', NULL),
	(33, 'DJF', NULL),
	(34, 'DKK', NULL),
	(35, 'DOP', NULL),
	(36, 'DZD', NULL),
	(37, 'EGP', NULL),
	(38, 'ETB', NULL),
	(39, 'EUR', '&euro;'),
	(40, 'FJD', NULL),
	(41, 'FKP', NULL),
	(42, 'GBP', '&pound;'),
	(43, 'GEL', NULL),
	(44, 'GIP', NULL),
	(45, 'GMD', NULL),
	(46, 'GNF', NULL),
	(47, 'GTQ', NULL),
	(48, 'GYD', NULL),
	(49, 'HKD', NULL),
	(50, 'HNL', NULL),
	(51, 'HRK', NULL),
	(52, 'HTG', NULL),
	(53, 'HUF', NULL),
	(54, 'IDR', NULL),
	(55, 'ILS', NULL),
	(56, 'INR', '&#8377;'),
	(57, 'ISK', NULL),
	(58, 'JMD', NULL),
	(59, 'JPY', NULL),
	(60, 'KES', 'Ksh'),
	(61, 'KGS', NULL),
	(62, 'KHR', NULL),
	(63, 'KMF', NULL),
	(64, 'KYD', NULL),
	(65, 'KRW', NULL),
	(66, 'KZT', NULL),
	(67, 'LAK', NULL),
	(68, 'LBP', NULL),
	(69, 'LKR', NULL),
	(70, 'LRD', NULL),
	(71, 'LSL', NULL),
	(72, 'MAD', NULL),
	(73, 'MDL', NULL),
	(74, 'MGA', NULL),
	(75, 'MKD', NULL),
	(76, 'MMK', NULL),
	(77, 'MNT', NULL),
	(78, 'MOP', NULL),
	(79, 'MRO', NULL),
	(80, 'MUR', NULL),
	(81, 'MVR', NULL),
	(82, 'MWK', NULL),
	(83, 'MXN', NULL),
	(84, 'MYR', NULL),
	(85, 'MZN', NULL),
	(86, 'NAD', NULL),
	(87, 'NGN', NULL),
	(88, 'NIO', NULL),
	(89, 'NOK', NULL),
	(90, 'NPR', NULL),
	(91, 'NZD', NULL),
	(92, 'PAB', NULL),
	(93, 'PEN', NULL),
	(94, 'PGK', NULL),
	(95, 'PHP', NULL),
	(96, 'PKR', NULL),
	(97, 'PLN', NULL),
	(98, 'PYG', NULL),
	(99, 'QAR', NULL),
	(100, 'RON', NULL),
	(101, 'RSD', NULL),
	(102, 'RUB', NULL),
	(103, 'RWF', NULL),
	(104, 'SAR', NULL),
	(105, 'SBD', NULL),
	(106, 'SCR', NULL),
	(107, 'SEK', NULL),
	(108, 'SGD', NULL),
	(109, 'SHP', NULL),
	(110, 'SLL', NULL),
	(111, 'SOS', NULL),
	(112, 'SRD', NULL),
	(113, 'STD', NULL),
	(114, 'SZL', NULL),
	(115, 'THB', NULL),
	(116, 'TJS', NULL),
	(117, 'TOP', NULL),
	(118, 'TRY', NULL),
	(119, 'TTD', NULL),
	(120, 'TWD', NULL),
	(121, 'TZS', NULL),
	(122, 'UAH', NULL),
	(123, 'UGX', NULL),
	(124, 'UYU', NULL),
	(125, 'UZS', NULL),
	(126, 'VND', NULL),
	(127, 'VUV', NULL),
	(128, 'WST', NULL),
	(129, 'XAF', NULL),
	(130, 'XCD', NULL),
	(131, 'XOF', NULL),
	(132, 'XPF', NULL),
	(133, 'YER', NULL),
	(134, 'ZAR', NULL),
	(135, 'ZMW', NULL);
/*!40000 ALTER TABLE `supported_currencies` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `supported_datetime_formats` (
  `supported_datetime_format_id` int NOT NULL AUTO_INCREMENT,
  `supported_datetime_format` varchar(200) NOT NULL,
  PRIMARY KEY (`supported_datetime_format_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `supported_datetime_formats` DISABLE KEYS */;
INSERT INTO `supported_datetime_formats` (`supported_datetime_format_id`, `supported_datetime_format`) VALUES
	(1, 'Y-m-d H:i:s'),
	(2, 'd-m-Y H:i:s'),
	(3, 'Y-m-d g:i a'),
	(4, 'd-m-Y g:i a'),
	(5, 'j F Y g:i a'),
	(6, 'custom');
/*!40000 ALTER TABLE `supported_datetime_formats` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `supported_date_formats` (
  `supported_date_format_id` int NOT NULL AUTO_INCREMENT,
  `supported_date_format` varchar(200) NOT NULL,
  PRIMARY KEY (`supported_date_format_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `supported_date_formats` DISABLE KEYS */;
INSERT INTO `supported_date_formats` (`supported_date_format_id`, `supported_date_format`) VALUES
	(1, 'Y-m-d'),
	(2, 'd-m-Y'),
	(3, 'j F Y'),
	(4, 'j M Y'),
	(5, 'custom');
/*!40000 ALTER TABLE `supported_date_formats` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `temp_data` (
  `temp_data_id` int NOT NULL AUTO_INCREMENT,
  `temp_data_name` longtext,
  `temp_data_action` longtext,
  `temp_data_added_by` int DEFAULT NULL,
  `temp_data_date_added` datetime NOT NULL,
  PRIMARY KEY (`temp_data_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `temp_data` DISABLE KEYS */;
/*!40000 ALTER TABLE `temp_data` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `timezones` (
  `timezone_id` int NOT NULL AUTO_INCREMENT,
  `timezone` varchar(255) DEFAULT NULL,
  `timezone_gmt` varchar(255) DEFAULT NULL,
  `timezone_name` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`timezone_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=113 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `timezones` DISABLE KEYS */;
INSERT INTO `timezones` (`timezone_id`, `timezone`, `timezone_gmt`, `timezone_name`) VALUES
	(1, 'Pacific/Midway', 'GMT-11:00', 'Midway Island'),
	(2, 'US/Samoa', 'GMT-11:00', 'Samoa'),
	(3, 'US/Hawaii', 'GMT-10:00', 'Hawaii'),
	(4, 'US/Alaska', 'GMT-09:00', 'Alaska'),
	(5, 'US/Pacific', 'GMT-08:00', 'Pacific Time (US &amp; Canada)'),
	(6, 'America/Tijuana', 'GMT-08:00', 'Tijuana'),
	(7, 'US/Arizona', 'GMT-07:00', 'Arizona'),
	(8, 'US/Mountain', 'GMT-07:00', 'Mountain Time (US &amp; Canada)'),
	(9, 'America/Chihuahua', 'GMT-07:00', 'Chihuahua'),
	(10, 'America/Mazatlan', 'GMT-07:00', 'Mazatlan'),
	(11, 'America/Mexico_City', 'GMT-06:00', 'Mexico City'),
	(12, 'America/Monterrey', 'GMT-06:00', 'Monterrey'),
	(13, 'Canada/Saskatchewan', 'GMT-06:00', 'Saskatchewan'),
	(14, 'US/Central', 'GMT-06:00', 'Central Time (US &amp; Canada)'),
	(15, 'US/Eastern', 'GMT-05:00', 'Eastern Time (US &amp; Canada)'),
	(16, 'US/East-Indiana', 'GMT-05:00', 'Indiana (East)'),
	(17, 'America/Bogota', 'GMT-05:00', 'Bogota'),
	(18, 'America/Lima', 'GMT-05:00', 'Lima'),
	(19, 'America/Caracas', 'GMT-04:30', 'Caracas'),
	(20, 'Canada/Atlantic', 'GMT-04:00', 'Atlantic Time (Canada)'),
	(21, 'America/La_Paz', 'GMT-04:00', 'La Paz'),
	(22, 'America/Santiago', 'GMT-04:00', 'Santiago'),
	(23, 'Canada/Newfoundland', 'GMT-03:30', 'Newfoundland'),
	(24, 'America/Buenos_Aires', 'GMT-03:00', 'Buenos Aires'),
	(25, 'Greenland', 'GMT-03:00', 'Greenland'),
	(26, 'Atlantic/Stanley', 'GMT-02:00', 'Stanley'),
	(27, 'Atlantic/Azores', 'GMT-01:00', 'Azores'),
	(28, 'Atlantic/Cape_Verde', 'GMT-01:00', 'Cape Verde Is.'),
	(29, 'Africa/Casablanca', 'GMT', 'Casablanca'),
	(30, 'Europe/Dublin', 'GMT', 'Dublin'),
	(31, 'Europe/Lisbon', 'GMT', 'Lisbon'),
	(32, 'Europe/London', 'GMT', 'London'),
	(33, 'Africa/Monrovia', 'GMT', 'Monrovia'),
	(34, 'Europe/Amsterdam', 'GMT+01:00', 'Amsterdam'),
	(35, 'Europe/Belgrade', 'GMT+01:00', 'Belgrade'),
	(36, 'Europe/Berlin', 'GMT+01:00', 'Berlin'),
	(37, 'Europe/Bratislava', 'GMT+01:00', 'Bratislava'),
	(38, 'Europe/Brussels', 'GMT+01:00', 'Brussels'),
	(39, 'Europe/Budapest', 'GMT+01:00', 'Budapest'),
	(40, 'Europe/Copenhagen', 'GMT+01:00', 'Copenhagen'),
	(41, 'Europe/Ljubljana', 'GMT+01:00', 'Ljubljana'),
	(42, 'Europe/Madrid', 'GMT+01:00', 'Madrid'),
	(43, 'Europe/Paris', 'GMT+01:00', 'Paris'),
	(44, 'Europe/Prague', 'GMT+01:00', 'Prague'),
	(45, 'Europe/Rome', 'GMT+01:00', 'Rome'),
	(46, 'Europe/Sarajevo', 'GMT+01:00', 'Sarajevo'),
	(47, 'Europe/Skopje', 'GMT+01:00', 'Skopje'),
	(48, 'Europe/Stockholm', 'GMT+01:00', 'Stockholm'),
	(49, 'Europe/Vienna', 'GMT+01:00', 'Vienna'),
	(50, 'Europe/Warsaw', 'GMT+01:00', 'Warsaw'),
	(51, 'Europe/Zagreb', 'GMT+01:00', 'Zagreb'),
	(52, 'Europe/Athens', 'GMT+02:00', 'Athens'),
	(53, 'Europe/Bucharest', 'GMT+02:00', 'Bucharest'),
	(54, 'Africa/Cairo', 'GMT+02:00', 'Cairo'),
	(55, 'Africa/Harare', 'GMT+02:00', 'Harare'),
	(56, 'Europe/Helsinki', 'GMT+02:00', 'Helsinki'),
	(57, 'Europe/Istanbul', 'GMT+02:00', 'Istanbul'),
	(58, 'Asia/Jerusalem', 'GMT+02:00', 'Jerusalem'),
	(59, 'Europe/Kiev', 'GMT+02:00', 'Kyiv'),
	(60, 'Europe/Minsk', 'GMT+02:00', 'Minsk'),
	(61, 'Europe/Riga', 'GMT+02:00', 'Riga'),
	(62, 'Europe/Sofia', 'GMT+02:00', 'Sofia'),
	(63, 'Europe/Tallinn', 'GMT+02:00', 'Tallinn'),
	(64, 'Europe/Vilnius', 'GMT+02:00', 'Vilnius'),
	(65, 'Asia/Baghdad', 'GMT+03:00', 'Baghdad'),
	(66, 'Asia/Kuwait', 'GMT+03:00', 'Kuwait'),
	(67, 'Africa/Nairobi', 'GMT+03:00', 'Nairobi'),
	(68, 'Asia/Riyadh', 'GMT+03:00', 'Riyadh'),
	(69, 'Europe/Moscow', 'GMT+03:00', 'Moscow'),
	(70, 'Asia/Tehran', 'GMT+03:30', 'Tehran'),
	(71, 'Asia/Baku', 'GMT+04:00', 'Baku'),
	(72, 'Europe/Volgograd', 'GMT+04:00', 'Volgograd'),
	(73, 'Asia/Muscat', 'GMT+04:00', 'Muscat'),
	(74, 'Asia/Tbilisi', 'GMT+04:00', 'Tbilisi'),
	(75, 'Asia/Yerevan', 'GMT+04:00', 'Yerevan'),
	(76, 'Asia/Kabul', 'GMT+04:30', 'Kabul'),
	(77, 'Asia/Karachi', 'GMT+05:00', 'Karachi'),
	(78, 'Asia/Tashkent', 'GMT+05:00', 'Tashkent'),
	(79, 'Asia/Kolkata', 'GMT+05:30', 'Kolkata'),
	(80, 'Asia/Kathmandu', 'GMT+05:45', 'Kathmandu'),
	(81, 'Asia/Yekaterinburg', 'GMT+06:00', 'Ekaterinburg'),
	(82, 'Asia/Almaty', 'GMT+06:00', 'Almaty'),
	(83, 'Asia/Dhaka', 'GMT+06:00', 'Dhaka'),
	(84, 'Asia/Novosibirsk', 'GMT+07:00', 'Novosibirsk'),
	(85, 'Asia/Bangkok', 'GMT+07:00', 'Bangkok'),
	(86, 'Asia/Jakarta', 'GMT+07:00', 'Jakarta'),
	(87, 'Asia/Krasnoyarsk', 'GMT+08:00', 'Krasnoyarsk'),
	(88, 'Asia/Chongqing', 'GMT+08:00', 'Chongqing'),
	(89, 'Asia/Hong_Kong', 'GMT+08:00', 'Hong Kong'),
	(90, 'Asia/Kuala_Lumpur', 'GMT+08:00', 'Kuala Lumpur'),
	(91, 'Australia/Perth', 'GMT+08:00', 'Perth'),
	(92, 'Asia/Singapore', 'GMT+08:00', 'Singapore'),
	(93, 'Asia/Taipei', 'GMT+08:00', 'Taipei'),
	(94, 'Asia/Ulaanbaatar', 'GMT+08:00', 'Ulaan Bataar'),
	(95, 'Asia/Urumqi', 'GMT+08:00', 'Urumqi'),
	(96, 'Asia/Irkutsk', 'GMT+09:00', 'Irkutsk'),
	(97, 'Asia/Seoul', 'GMT+09:00', 'Seoul'),
	(98, 'Asia/Tokyo', 'GMT+09:00', 'Tokyo'),
	(99, 'Australia/Adelaide', 'GMT+09:30', 'Adelaide'),
	(100, 'Australia/Darwin', 'GMT+09:30', 'Darwin'),
	(101, 'Asia/Yakutsk', 'GMT+10:00', 'Yakutsk'),
	(102, 'Australia/Brisbane', 'GMT+10:00', 'Brisbane'),
	(103, 'Australia/Canberra', 'GMT+10:00', 'Canberra'),
	(104, 'Pacific/Guam', 'GMT+10:00', 'Guam'),
	(105, 'Australia/Hobart', 'GMT+10:00', 'Hobart'),
	(106, 'Australia/Melbourne', 'GMT+10:00', 'Melbourne'),
	(107, 'Pacific/Port_Moresby', 'GMT+10:00', 'Port Moresby'),
	(108, 'Australia/Sydney', 'GMT+10:00', 'Sydney'),
	(109, 'Asia/Vladivostok', 'GMT+11:00', 'Vladivostok'),
	(110, 'Asia/Magadan', 'GMT+12:00', 'Magadan'),
	(111, 'Pacific/Auckland', 'GMT+12:00', 'Auckland'),
	(112, 'Pacific/Fiji', 'GMT+12:00', 'Fiji');
/*!40000 ALTER TABLE `timezones` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `topups` (
  `topup_id` int NOT NULL AUTO_INCREMENT,
  `topup_uid` varchar(50) NOT NULL,
  `user_id` int NOT NULL,
  `topup_added_by` int NOT NULL,
  `topup_name` varchar(100) DEFAULT NULL,
  `topup_plan_id` int DEFAULT NULL,
  `payment_option_id` varchar(200) DEFAULT NULL,
  `transaction_id` varchar(200) NOT NULL,
  `transaction_reference` varchar(255) DEFAULT NULL,
  `transaction_status` varchar(255) DEFAULT NULL,
  `transaction_session_id` varchar(255) DEFAULT NULL,
  `topup_items` longtext,
  `topup_cost` float(11,2) NOT NULL,
  `topup_status_id` int DEFAULT '1',
  `topup_date_added` datetime NOT NULL,
  `topup_date_activated` datetime DEFAULT NULL,
  `topup_post_status` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`topup_id`),
  UNIQUE KEY `transaction_id` (`transaction_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `topups` DISABLE KEYS */;
/*!40000 ALTER TABLE `topups` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `topup_plans` (
  `topup_plan_id` int NOT NULL AUTO_INCREMENT,
  `topup_plan_type` varchar(50) DEFAULT NULL,
  `topup_plan_quantity` int DEFAULT NULL,
  `topup_plan_cost` float(11,2) DEFAULT NULL,
  `topup_plan_featured` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`topup_plan_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `topup_plans` DISABLE KEYS */;
/*!40000 ALTER TABLE `topup_plans` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `toyyibpay_settings` (
  `toyyibpay_id` int NOT NULL AUTO_INCREMENT,
  `toyyibpay_status` int DEFAULT NULL,
  `toyyibpay_url` varchar(255) DEFAULT NULL,
  `toyyibpay_secret_key` varchar(255) DEFAULT NULL,
  `toyyibpay_category` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`toyyibpay_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `toyyibpay_settings` DISABLE KEYS */;
INSERT INTO `toyyibpay_settings` (`toyyibpay_id`, `toyyibpay_status`, `toyyibpay_url`, `toyyibpay_secret_key`, `toyyibpay_category`) VALUES
	(1, 1, 'https://toyyibpay.com', NULL, NULL),
	(2, 0, 'https://dev.toyyibpay.com', '7ogsyti7-dfa0-5ru4-dhtm-6pvujaqm2bpr', '4v1vz3kq');
/*!40000 ALTER TABLE `toyyibpay_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `twocheckout_settings` (
  `twocheckout_id` int NOT NULL AUTO_INCREMENT,
  `twocheckout_status` int NOT NULL,
  `twocheckout_publishable_key` varchar(200) NOT NULL,
  `twocheckout_private_key` varchar(255) NOT NULL,
  `twocheckout_account_number` varchar(255) NOT NULL,
  PRIMARY KEY (`twocheckout_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `twocheckout_settings` DISABLE KEYS */;
INSERT INTO `twocheckout_settings` (`twocheckout_id`, `twocheckout_status`, `twocheckout_publishable_key`, `twocheckout_private_key`, `twocheckout_account_number`) VALUES
	(1, 1, '', '', ''),
	(2, 0, '', '', '');
/*!40000 ALTER TABLE `twocheckout_settings` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `user_uid` varchar(200) NOT NULL,
  `role_id` int DEFAULT '0',
  `referred_by` int DEFAULT NULL,
  `firstname` varchar(200) NOT NULL,
  `lastname` varchar(200) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `company` varchar(100) DEFAULT NULL,
  `calling_code` varchar(11) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `password` varchar(256) NOT NULL,
  `country_id` int DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `postal_code` varchar(100) DEFAULT NULL,
  `zip_code` varchar(15) DEFAULT NULL,
  `state` varchar(200) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `description` longtext,
  `date_added` datetime DEFAULT NULL,
  `last_ip` varchar(40) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `last_password_change` datetime DEFAULT NULL,
  `passkey` varchar(32) DEFAULT NULL,
  `new_pass_key_requested` datetime DEFAULT NULL,
  `user_otp` int DEFAULT NULL,
  `two_factor_authentication` varchar(255) DEFAULT NULL,
  `longitude` varchar(300) DEFAULT NULL,
  `latitude` varchar(300) DEFAULT NULL,
  `default_language` varchar(40) DEFAULT NULL,
  `default_currency` int NOT NULL DEFAULT '0',
  `default_billing` int DEFAULT NULL,
  `default_shipping` int DEFAULT NULL,
  `payout_mode_id` int DEFAULT NULL,
  `payout_address` longtext,
  `profile_image` varchar(150) DEFAULT 'default_user.png',
  `user_remaining_words` int DEFAULT NULL,
  `user_remaining_images` int DEFAULT NULL,
  `user_status_id` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `user_uid` (`user_uid`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `user_package_history` (
  `user_package_history_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `transaction_type` varchar(100) DEFAULT NULL,
  `package_id` int DEFAULT NULL,
  `openai_template_id` int DEFAULT NULL,
  `old` int DEFAULT NULL,
  `current` int DEFAULT NULL,
  `tokens_used` int DEFAULT NULL,
  `user_package_history_comment` longtext,
  `user_package_history_added_by` int DEFAULT NULL,
  `user_package_history_date_added` datetime DEFAULT NULL,
  PRIMARY KEY (`user_package_history_id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `user_package_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_package_history` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `user_permissions` (
  `user_permission_id` int NOT NULL AUTO_INCREMENT,
  `permission_id` int NOT NULL,
  `user_id` int NOT NULL,
  PRIMARY KEY (`user_permission_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `user_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_permissions` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `user_status` (
  `user_status_id` int NOT NULL AUTO_INCREMENT,
  `user_status` varchar(200) NOT NULL,
  `user_status_colour` varchar(200) NOT NULL,
  `user_status_fa` varchar(200) NOT NULL,
  PRIMARY KEY (`user_status_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

/*!40000 ALTER TABLE `user_status` DISABLE KEYS */;
INSERT INTO `user_status` (`user_status_id`, `user_status`, `user_status_colour`, `user_status_fa`) VALUES
	(4, 'deleted', 'danger', 'close'),
	(1, 'active', 'success', 'check'),
	(2, 'inactive', 'warning', 'exclamation'),
	(3, 'deactivated', 'inverse', 'user-times');
/*!40000 ALTER TABLE `user_status` ENABLE KEYS */;

CREATE TABLE IF NOT EXISTS `voguepay_settings` (
  `voguepay_id` int NOT NULL AUTO_INCREMENT,
  `voguepay_status` int DEFAULT NULL,
  `voguepay_url` varchar(255) DEFAULT NULL,
  `voguepay_merchant_id` varchar(255) DEFAULT NULL,
  `voguepay_developer_code` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`voguepay_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

/*!40000 ALTER TABLE `voguepay_settings` DISABLE KEYS */;
INSERT INTO `voguepay_settings` (`voguepay_id`, `voguepay_status`, `voguepay_url`, `voguepay_merchant_id`, `voguepay_developer_code`) VALUES
	(1, 1, 'https://pay.voguepay.com', NULL, NULL),
	(2, 0, 'https://pay.voguepay.com', NULL, NULL);
/*!40000 ALTER TABLE `voguepay_settings` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
