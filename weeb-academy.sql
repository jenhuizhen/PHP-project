CREATE DATABASE Weeb_Academy;

CREATE TABLE Categories (
	CategoryID CHAR(4) NOT NULL PRIMARY KEY,
	CategoryName VARCHAR(50) NOT NULL
);

CREATE TABLE Users (
	UserID CHAR(6) NOT NULL PRIMARY KEY,
	Username VARCHAR(50) NOT NULL,
	UserEmail VARCHAR(100) NOT NULL,
	UserPassword VARCHAR(255) NOT NULL,
	UserRole VARCHAR(10) NOT NULL
);

CREATE TABLE Posts (
	PostID char(6) NOT NULL PRIMARY KEY,
	UserID char(6) DEFAULT NULL,
	CategoryID char(4) DEFAULT NULL,
	Title varchar(100) NOT NULL,
	Description varchar(255) DEFAULT NULL,
	EmbedLink varchar(255) DEFAULT NULL,
	UploadDate datetime DEFAULT current_timestamp(),
    FOREIGN KEY (UserID) REFERENCES Users(UserID),
    FOREIGN KEY (CategoryID) REFERENCES Categories(CategoryID)
);

CREATE TABLE Comments (
	CommentID char(6) NOT NULL PRIMARY KEY,
	UserID char(6) DEFAULT NULL,
	PostID char(6) DEFAULT NULL,
	CommentText varchar(255) DEFAULT NULL,
	CommentDate datetime DEFAULT current_timestamp(),
    FOREIGN KEY (UserID) REFERENCES Users(UserID),
    FOREIGN KEY (PostID) REFERENCES Posts(PostID)
);