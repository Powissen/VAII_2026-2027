ALTER TABLE `users`
  ADD COLUMN IF NOT EXISTS `full_name` varchar(100) DEFAULT NULL AFTER `login`,
  ADD COLUMN IF NOT EXISTS `phone` varchar(30) DEFAULT NULL AFTER `password`,
  ADD COLUMN IF NOT EXISTS `street` varchar(150) DEFAULT NULL AFTER `phone`,
  ADD COLUMN IF NOT EXISTS `city` varchar(100) DEFAULT NULL AFTER `street`,
  ADD COLUMN IF NOT EXISTS `zip` varchar(20) DEFAULT NULL AFTER `city`,
  ADD COLUMN IF NOT EXISTS `country` varchar(100) DEFAULT 'Slovensko' AFTER `zip`,
  ADD COLUMN IF NOT EXISTS `company_info` varchar(200) DEFAULT NULL AFTER `country`;
