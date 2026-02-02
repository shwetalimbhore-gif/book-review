<h2>Add Book</h2>

<form method="POST" action="/books">
    @csrf

    <input type="text" name="title" placeholder="Book Title"><br><br>
    <input type="text" name="author" placeholder="Author"><br><br>
    <textarea name="review" placeholder="Review"></textarea><br><br>
    <input type="number" name="rating" min="1" max="5"><br><br>

    <button type="submit">Save Book</button>
</form>
