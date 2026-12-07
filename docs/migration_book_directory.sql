ALTER TABLE book
    MODIFY COLUMN Author TEXT NOT NULL,
    MODIFY COLUMN Publisher VARCHAR(255) NOT NULL;

CREATE TABLE IF NOT EXISTS author (
    AuthorID INT NOT NULL AUTO_INCREMENT,
    Name VARCHAR(255) NOT NULL,
    Description TEXT NULL,
    AvatarURL VARCHAR(2048) NULL,
    Status TINYINT NOT NULL DEFAULT 1,
    PRIMARY KEY (AuthorID),
    INDEX idx_author_name (Name),
    INDEX idx_author_status (Status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS publisher (
    PublisherID INT NOT NULL AUTO_INCREMENT,
    Name VARCHAR(255) NOT NULL,
    Description TEXT NULL,
    LogoURL VARCHAR(2048) NULL,
    Status TINYINT NOT NULL DEFAULT 1,
    PRIMARY KEY (PublisherID),
    INDEX idx_publisher_name (Name),
    INDEX idx_publisher_status (Status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS book_author (
    BookID INT NOT NULL,
    AuthorID INT NOT NULL,
    SortOrder INT NOT NULL DEFAULT 0,
    PRIMARY KEY (BookID, AuthorID),
    INDEX idx_book_author_author (AuthorID),
    CONSTRAINT fk_directory_author_book
        FOREIGN KEY (BookID)
        REFERENCES book(BookID)
        ON DELETE CASCADE,
    CONSTRAINT fk_directory_author_record
        FOREIGN KEY (AuthorID)
        REFERENCES author(AuthorID)
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS book_publisher (
    BookID INT NOT NULL,
    PublisherID INT NOT NULL,
    PRIMARY KEY (BookID),
    INDEX idx_book_publisher_publisher (PublisherID),
    CONSTRAINT fk_directory_publisher_book
        FOREIGN KEY (BookID)
        REFERENCES book(BookID)
        ON DELETE CASCADE,
    CONSTRAINT fk_directory_publisher_record
        FOREIGN KEY (PublisherID)
        REFERENCES publisher(PublisherID)
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;