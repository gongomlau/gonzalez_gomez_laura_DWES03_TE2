class BoReadingok implements JsonSerializable {
    private int $id;
    private int $book_id;
    private string $start_date;
    private string $end_date;
    private int $rating;
    private string $comments;
    

    public function __construc($id, $book_id, $start_date, $end_date, $rating, $comments)
	{
	$this->id = $id;
	$this->book_id = $book_id;
	$this->$start_date = $start_date;
    $this->end_date = $end_date;
	$this->rating = $rating;
	$this->$comments = $comments;
    }
    
    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'book_id' => $this->book_id,
            'start_date' => $this->start_date,
            'end_date'  => $this->end_date,
            'rating'   => $this->rating,
            'comments'  => $this->comments,
        ];
    }

	/**
	 * GETTERS
	 */ 
	public function getId() 
    {
		return $this->id;
	}

	public function getBook_id()
	{
		return $this->book_id;
	}

	public function getStart_date()
	{
		return $this->start_date;
	}

    public function getEnd_date()
    {
        return $this->end_date;
    }

	public function getRating()
	{
		return $this->rating;
	}

	public function getComments()
	{
		return $this->comments;
	}

    /**
     * SETTERS
     */ 

    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

	public function setBook_id($book_id)
	{
		$this->book_id = $book_id;

		return $this;
	}

    public function setStart_date($start_date)
    {
        $this->start_date = $start_date;

        return $this;
    }

    public function setEnd_date($end_date)
    {
        $this->end_date = $end_date;

        return $this;
    }

	public function setRating($rating)
	{
		$this->rating = $rating;

		return $this;
	}

	public function setComments($comments)
	{
		$this->comments = $comments;

		return $this;
	}

}