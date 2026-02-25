<?php 

class Book{

  public $title;
  public $author;
  public $year;
  public $isAvailable = true;

    public function __construct($title, $author, $year){
        $this->title =$title;
        $this->author = $author;
        $this->year = $year;
    }

    public function borrowBook(){
        $this->isAvailable = false;
        return "The book $this->title has been borrowed. <br>";
    }

    public function returnBook(){
        $this->isAvailable = true;
        return "The book $this->title has been returned. <br>";
    }

    public function displayBookInfo(){
        echo "Title: ".$this-> title.'<br>';
        echo "Author: " .$this->author.'<br>';
        echo "Year: " .$this->year.'<br>';
        echo "Status: " .($this->isAvailable? "Available" : "Not Available") . '<br>';
    }
    }

    $bookOne = new Book("Percy Jackson: The Lightning Thief", "Rick Riordan", "2005");
    
    
    echo $bookOne->displayBookInfo() . '<br>';    
    echo $bookOne->borrowBook() . '<br>';
    echo $bookOne->displayBookInfo() . '<br>';   
    echo $bookOne->returnBook() . '<br>';
    echo $bookOne->displayBookInfo() . '<br>';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 11</title>
</head>
<body> 
    
</body>
</html>