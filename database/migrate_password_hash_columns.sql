USE `library`;

ALTER TABLE `admin`
  MODIFY `Password` varchar(255) NOT NULL;

ALTER TABLE `tblstudents`
  MODIFY `Password` varchar(255) DEFAULT NULL;
