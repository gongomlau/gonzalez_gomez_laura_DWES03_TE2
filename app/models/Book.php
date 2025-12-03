class Book implements JsonSerializable {
    private int $id;
    private string $title;
    private string $author;
    private string $genre;
    private int $pages;
    private string $synopsis;
    private string $isbn;
    private string $cover;

    public function __construc($id, $title, $author, $genre, $pages, $synopsis, $isbn, $cover)
	{
	$this->id = $id;
	$this->title = $title;
	$this->$author = $author;
    $this->genre = $genre;
	$this->pages = $pages;
	$this->$synopsis = $synopsis;
    $this->$isbn = $isbn;
    $this->$cover = $cover;
    }
    
    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'author' => $this->author,
            'genre'  => $this->genre,
            'pages'   => $this->pages,
            'synopsis'  => $this->synopsis,
            'isbn' => $this->isbn,
            'cover'   => $this->cover
        ];
    }

	/**
	 * GETTERS
	 */ 
	public function getId() 
    {
		return $this->id;
	}

	public function getTitle()
	{
		return $this->title;
	}

	public function getAuthor()
	{
		return $this->author;
	}

    public function getGenre()
    {
        return $this->genre;
    }

	public function getPages()
	{
		return $this->pages;
	}

	public function getSynopsis()
	{
		return $this->synopsis;
	}
    
    public function getIsbn()
    {
        return $this->isbn;
    }

    public function getCover()
    {
        return $this->cover;
    }

    /**
     * SETTERS
     */ 

    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

	public function setTitle($title)
	{
		$this->title = $title;

		return $this;
	}

    public function setAuthor($author)
    {
        $this->author = $author;

        return $this;
    }

    public function setGenre($genre)
    {
        $this->genre = $genre;

        return $this;
    }

	public function setPages($pages)
	{
		$this->pages = $pages;

		return $this;
	}

	public function setSynopsis($synopsis)
	{
		$this->synopsis = $synopsis;

		return $this;
	}

    public function setIsbn($isbn)
    {
        $this->isbn = $isbn;

        return $this;
    }
    
    public function setCover($cover)
    {
        $this->cover = $cover;

        return $this;
    }
}