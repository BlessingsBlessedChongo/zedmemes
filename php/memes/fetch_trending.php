<?php
session_start();
require_once "../db.php";

$sql = "SELECT memes.id AS meme_id, memes.image_path, users.username,
            (SELECT COUNT(*) FROM reactions WHERE meme_id = memes.id AND type = 'like') AS likes,
            (SELECT COUNT(*) FROM reactions WHERE meme_id = memes.id AND type = 'upvote') AS upvotes
        FROM memes
        JOIN users ON memes.user_id = users.id
        ORDER BY likes + upvotes DESC, memes.uploaded_at DESC
        LIMIT 30";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($meme = $result->fetch_assoc()) {
        $meme_id = $meme['meme_id'];
        $img = htmlspecialchars($meme['image_path']);
        $username = htmlspecialchars($meme['username']);
        $likes = $meme['likes'];
        $upvotes = $meme['upvotes'];

        echo "
        <div class='bg-white rounded-lg shadow hover:shadow-lg overflow-hidden meme-card relative'>
          <img src='../$img' alt='Meme' class='w-full h-auto object-cover'>
          <div class='p-3 border-t flex items-center justify-between'>
            <div class='text-xs text-gray-600'>Posted by $username</div>
            <div class='space-x-2 text-sm'>
              <button class='react-btn text-blue-600 font-semibold hover:scale-110 transition transform' data-meme='$meme_id' data-type='like'>
                👍 <span id='like-count-$meme_id'>$likes</span>
              </button>
              <button class='react-btn text-green-600 font-semibold hover:scale-110 transition transform' data-meme='$meme_id' data-type='upvote'>
                🔺 <span id='upvote-count-$meme_id'>$upvotes</span>
              </button>
              <button class='share-btn text-purple-600' data-link='" . $_SERVER['HTTP_HOST'] . "/$img'>🔗</button>
              <button class='download-btn text-gray-700' data-url='../$img'>⬇️</button>
            </div>
          </div>
        </div>
        ";
    }
} else {
    echo "<p class='col-span-full text-center text-gray-500'>No trending memes found.</p>";
}
