<?php
class Book {
    public $title;
    public $author;
    public function __construct($title, $author) {
        $this->title = $title;
        $this->author = $author;
    }
}
$book = new Book("PHP Basics", "Web Technologies Team");
echo $book->title . " by " . $book->author;
?>
