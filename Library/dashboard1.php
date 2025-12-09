<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$booksFile = 'books.json';

$books = file_exists($booksFile) ? json_decode(file_get_contents($booksFile), true) : [];
if (!is_array($books)) $books = [];

// Filter books for the current user
$user_books = array_filter($books, fn($b) => ($b['user_id'] ?? null) == $_SESSION['user_id']);

$total = count($user_books);
$read = count(array_filter($user_books, fn($b) => ($b['status'] ?? '') === 'Read'));
$reading = count(array_filter($user_books, fn($b) => ($b['status'] ?? '') === 'Currently Reading')); 
$unread = count(array_filter($user_books, fn($b) => ($b['status'] ?? '') === 'To Read'));
$favorites = count(array_filter($user_books, fn($b) => ($b['favorite'] ?? false) === true));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Tracker</title>
   <link rel="stylesheet" href="styles.css"> 
</head>
<body>

    <div class="container">
        <aside class="sidebar">
            <div class="profile-icon">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                </svg>
            </div>
            
            <div class="sidebar-label">STATUS</div>
            
            <div class="stat-card">
                <div class="stat-count"><?php echo $total; ?></div>
                <div class="stat-card-title">Total Books</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-count"><?php echo $read; ?></div>
                <div class="stat-card-title">Books Read</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-count"><?php echo $unread; ?></div>
                <div class="stat-card-title">To Read</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-count"><?php echo $favorites; ?></div>
                <div class="stat-card-title">Favorite Books</div>
            </div>
        </aside>
        

         <main class="main-content">
            <section class="hero-section">
                <img src="https://images.unsplash.com/photo-1544716278-ca5e3f4ace71?q=80&w=2000&auto=format&fit=crop" alt="Fantasy Book Cover" class="hero-image">
                <div class="hero-overlay"></div>
                
                <div class="hero-badge">
                    <span class="badge badge-imdb">Rating 4.5 ⭐</span>
                    <span class="badge badge-trending">Science Fiction</span>
                </div>

                <div class="hero-content">
                    <h1 class="hero-title">DUNE</h1>
                    <p class="hero-description">
                        Set in the distant future, the story of Paul Atreides, whose family accepts control of the desert planet Arrakis, the only source of the universe's most vital spice. A saga of politics, religion, and ecology.
                    </p>
                    <div class="hero-buttons">
                        <button class="btn btn-primary">📚 Read Now</button>
                        <button class="btn btn-secondary">⬇ Download/Buy</button>
                        <button class="btn btn-icon">⋯</button>
                    </div>
                    <div class="hero-logo">
                        <span style="font-size: 18px; font-weight: 600;">eBook</span>
                    </div>
                </div>
            </section>

          <div class="carousel-header">
                <h2 class="carousel-title">MY COLLECTION</h2>
                <a href="#" class="add-book-btn" id="add-book-trigger">+ Add Book</a>
            </div>

            <div class="carousel-container-with-nav">
                <button id="prev-btn" class="nav-btn left-btn">◀</button>
                <div class="carousel" id="book-carousel">
                    <div class="group">
                        
                        <?php foreach ($user_books as $book): ?>
                        <div class="card book-card" data-book-id="<?php echo htmlspecialchars($book['id']); ?>">
                            <?php if ($book['favorite'] ?? false): ?>
                                <div class="favorite-badge">⭐</div>
                            <?php endif; ?>
                            <span class="card-title"><?php echo htmlspecialchars($book['title'] ?? 'ID: ' . $book['id']); ?></span>
                        </div>
                        <?php endforeach; ?>
                        
                    </div>
                </div>
                <button id="next-btn" class="nav-btn right-btn">▶</button>
            </div>
        </main>
    </div>

     <div id="book-modal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <div id="modal-body-content">
                </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>