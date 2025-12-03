class Reading implements JsonSerializable {
    private int $id;
    private int $bookId;
    private string $startDate;
    private string $endDate;
    private int $rating;
    private string $comments;
    

    public function __construct($id, $bookId, $startDate, $endDate, $rating, $comments)
	{
	$this->id = (int)$id;
	$this->bookId = (int)$bookId;
	$this->startDate = $startDate;
    $this->endDate = $endDate;
	$this->rating = (int)$rating;
	$this->comments = $comments;
    }
    
    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'bookId' => $this->bookId,
            'startDate' => $this->startDate,
            'endDate'  => $this->endDate,
            'rating'   => $this->rating,
            'comments'  => $this->comments,
        ];
    }

	/**
	 * GETTERS
	 */

	public function getId() { return $this->id; }

	public function getBookId() { return $this->bookId; }

	public function getStartDate() { return $this->startDate; }

    public function getEndDate() { return $this->endDate; }

	public function getRating() { return $this->rating; }

	public function getComments() { return $this->comments; }

    /**
     * SETTERS
     */ 

    public function setId($id) {
        $this->id = (int)$id;
        return $this;
    }

	public function setBookId($bookId) {
		$this->bookId = (int)$bookId;
		return $this;
	}

    public function setStartDate($startDate) {
        $this->startDate = $startDate;
        return $this;
    }

    public function setEndDate($endDate) {
        $this->endDate = $endDate;
        return $this;
    }

	public function setRating($rating) {
		$this->rating = $rating;
		return $this;
	}

	public function setComments($comments) {
		$this->comments = $comments;
		return $this;
	}

}