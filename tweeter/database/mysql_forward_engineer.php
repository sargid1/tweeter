<!-- -- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema tweeter
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema tweeter
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `tweeter` DEFAULT CHARACTER SET utf8 ;
USE `tweeter` ;

-- -----------------------------------------------------
-- Table `tweeter`.`tweetusers`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `tweeter`.`tweetusers` (
  `userId` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(45) NOT NULL,
  `password` VARCHAR(45) NOT NULL,
  `profile` VARCHAR(255) NULL,
  `openid` VARCHAR(45) NULL,
  `user_type` INT NOT NULL,
  `md5_sum` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`userId`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `tweeter`.`tweetpost`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `tweeter`.`tweetpost` (
  `postId` INT NOT NULL AUTO_INCREMENT,
  `userId` INT NOT NULL,
  `post_text` VARCHAR(255) NULL,
  `post_image` VARCHAR(255) NULL,
  `status` INT NOT NULL,
  `md5_sum` VARCHAR(255) NULL,
  `created_at` DATETIME NULL DEFAULT DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL DEFAULT DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`postId`),
  INDEX `tweetpost_userId_idx` (`userId` ASC) VISIBLE,
  CONSTRAINT `tweetpost_userId`
    FOREIGN KEY (`userId`)
    REFERENCES `tweeter`.`tweetusers` (`userId`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `tweeter`.`tweetpost_likes`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `tweeter`.`tweetpost_likes` (
  `likeId` INT NOT NULL AUTO_INCREMENT,
  `postId` INT NOT NULL,
  `userId` INT NOT NULL,
  `status` INT NOT NULL,
  `md5_sum` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL DEFAULT DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL DEFAULT DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`likeId`),
  INDEX `tweetpost_likesId_idx` (`postId` ASC) VISIBLE,
  INDEX `tweetpost_likesuserId_idx` (`userId` ASC) VISIBLE,
  CONSTRAINT `tweetpost_likespostId`
    FOREIGN KEY (`postId`)
    REFERENCES `tweeter`.`tweetpost` (`postId`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `tweetpost_likesuserId`
    FOREIGN KEY (`userId`)
    REFERENCES `tweeter`.`tweetusers` (`userId`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `tweeter`.`tweetpost_comments`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `tweeter`.`tweetpost_comments` (
  `commentId` INT NOT NULL AUTO_INCREMENT,
  `userId` INT NOT NULL,
  `postId` INT NOT NULL,
  `comment_text` VARCHAR(255) NULL,
  `comment_img` VARCHAR(255) NULL,
  `status` INT NOT NULL,
  `md5_sum` VARCHAR(255) NULL,
  `created_at` DATETIME NULL DEFAULT DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL DEFAULT DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`commentId`),
  INDEX `tweetpost_commentspostId_idx` (`postId` ASC) VISIBLE,
  INDEX `tweetpost_commentuserId_idx` (`userId` ASC) VISIBLE,
  CONSTRAINT `tweetpost_commentspostId`
    FOREIGN KEY (`postId`)
    REFERENCES `tweeter`.`tweetpost` (`postId`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `tweetpost_commentuserId`
    FOREIGN KEY (`userId`)
    REFERENCES `tweeter`.`tweetusers` (`userId`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS; -->
