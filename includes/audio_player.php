<?php if (isLoggedIn() && !isAdmin()): ?>
<style>
    #audioFab {
        position: fixed; bottom: 25px; right: 25px; width: 60px; height: 60px;
        background: #00a8ff; border-radius: 50%; display: flex; align-items: center;
        justify-content: center; color: white; font-size: 1.5rem; cursor: pointer;
        box-shadow: 0 5px 15px rgba(0,168,255,0.4); z-index: 1051; border: none;
    }
    #audioWidget {
        position: fixed; bottom: 25px; right: 25px; width: 320px; background: #fff;
        border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); z-index: 1050;
        display: none; flex-direction: column; overflow: hidden;
    }
    .audio-header {
        background: #1e272e; color: white; padding: 12px 15px;
        display: flex; justify-content: space-between; align-items: center;
    }
    .audio-body { padding: 15px; }
    .audio-playlist {
        list-style: none; padding: 0; margin: 15px 0 0 0;
        max-height: 120px; overflow-y: auto;
    }
    .audio-playlist li {
        padding: 10px; background: #f4f7f6; margin-bottom: 5px;
        border-radius: 8px; cursor: pointer; font-size: 0.9rem;
        transition: 0.2s; display: flex; align-items: center;
    }
    .audio-playlist li:hover { background: #e2e8f0; }
    .audio-playlist li.active { background: #00a8ff; color: white; }
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<button id="audioFab" class="btn"><i class="bi bi-headphones"></i></button>

<div id="audioWidget">
    <div class="audio-header">
        <span class="fw-bold"><i class="bi bi-music-player-fill me-2"></i>Listening Audio</span>
        <button id="closeAudioWidget" class="btn btn-sm btn-danger p-0 px-2"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="audio-body">
        <audio id="globalAudio" controls style="width: 100%;"></audio>
        <ul class="audio-playlist" id="audioPlaylist">
            <li data-src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" onclick="playTrack(this)">
                <i class="bi bi-play-circle me-2"></i> Conversation: Library
            </li>
            <li data-src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3" onclick="playTrack(this)">
                <i class="bi bi-play-circle me-2"></i> Lecture: Biology
            </li>
            <li data-src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3" onclick="playTrack(this)">
                <i class="bi bi-play-circle me-2"></i> Talk: History
            </li>
        </ul>
    </div>
</div>

<script>
    const fab = document.getElementById('audioFab');
    const widget = document.getElementById('audioWidget');
    const closeBtn = document.getElementById('closeAudioWidget');
    const audio = document.getElementById('globalAudio');

    fab.addEventListener('click', function () {
        widget.style.display = 'flex';
        fab.style.display = 'none';
    });
    closeBtn.addEventListener('click', function () {
        widget.style.display = 'none';
        fab.style.display = 'flex';
        audio.pause();
    });

    function playTrack(element) {
        const src = element.getAttribute('data-src');
        audio.src = src;
        audio.play();

        document.querySelectorAll('#audioPlaylist li').forEach(function (li) {
            li.classList.remove('active');
            li.querySelector('i').className = 'bi bi-play-circle me-2';
        });
        element.classList.add('active');
        element.querySelector('i').className = 'bi bi-pause-circle me-2';
    }
</script>
<?php endif; ?>