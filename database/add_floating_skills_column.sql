ALTER TABLE `profile` ADD COLUMN `hero_floating_skills` TEXT NULL AFTER `typed_roles`;

-- Set the initial default values for the floating skills to match the frontend
UPDATE `profile` SET `hero_floating_skills` = '[{"icon":"devicon-php-plain","text":"PHP Expert"},{"icon":"devicon-mysql-plain","text":"MySQL"},{"icon":"devicon-react-original","text":"ReactJS"},{"icon":"devicon-wordpress-plain","text":"WordPress"}]';
