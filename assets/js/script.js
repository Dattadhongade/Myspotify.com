console.log("Final Optimized JS Loaded");

document.addEventListener("DOMContentLoaded", () => {

    // =====================================================
    // BASE URL SAFETY
    // =====================================================
    if (typeof baseURL === "undefined") {
        console.error("baseURL missing!");
        // We still continue for things like password toggle, etc.
    }

    // =====================================================
    // COMMON DOM REFERENCES
    // =====================================================
    const songList       = document.getElementById("songList");
    const playBtn        = document.getElementById("play");
    const nextBtn        = document.getElementById("next");
    const prevBtn        = document.getElementById("previous");
    const seekbar        = document.querySelector(".seekbar");
    const circle         = document.querySelector(".circle");
    const songInfo       = document.querySelector(".songinfo");
    const songTime       = document.querySelector(".songtime");
    const volumeControl  = document.querySelector(".range input");
    const volumeIcon     = document.querySelector(".volume img");

    const searchBox      = document.getElementById("search");
    const searchCloseBtn = document.querySelector(".search_input_icons .close");

    const playlistCards  = document.querySelectorAll(".card");
    const leftSection    = document.querySelector(".left-section");
    const rightSection   = document.querySelector(".right-section");
    const backBtn        = document.getElementById("backMobile");

    // =====================================================
    // 1) MUSIC PLAYER + PLAYLIST + SEARCH
    // =====================================================
    if (songList && playBtn && typeof baseURL !== "undefined") {

        let audio        = new Audio();
        let currentSongs = [];
        let currentIndex = 0;

        // ---------- Time Format ----------
        const formatTime = (sec) => {
            if (!sec || isNaN(sec)) return "00:00";
            return (
                String(Math.floor(sec / 60)).padStart(2, "0") +
                ":" +
                String(Math.floor(sec % 60)).padStart(2, "0")
            );
        };

        // ---------- Reset all play icons ----------
        const updatePlayIcons = (active = null) => {
            document.querySelectorAll(".play-btn img").forEach((img) => {
                img.src = baseURL + "assets/icons/play.svg";
            });

            if (active !== null) {
                document
                    .querySelectorAll(`.play-btn[data-index="${active}"] img`)
                    .forEach((img) => (img.src = baseURL + "assets/icons/pause.svg"));
            }
        };

        // ---------- Play Song ----------
        function playSong(index) {
            const song = currentSongs[index];
            if (!song) return;

            const audioURL = song.audio.includes("uploads/songs/")
                ? baseURL + song.audio
                : baseURL + "uploads/songs/" + song.audio;

            currentIndex = index;
            audio.src = audioURL;

            // Handle play promise safely (AbortError, etc.)
            audio.play()
                .then(() => {
                    updatePlayIcons(index);
                    if (playBtn) playBtn.src = baseURL + "assets/icons/pause.svg";
                    if (songInfo)
                        songInfo.innerHTML = `<b>${song.title}</b> — ${song.artist}`;
                })
                .catch((err) => {
                    console.warn("Audio play interrupted:", err);
                });
        }

        // ---------- Like / Unlike ----------
        function attachLikeButtons() {
            document.querySelectorAll(".like-icon").forEach((icon) => {
                const songId = icon.dataset.songId;

                let likedSongs = JSON.parse(localStorage.getItem("likedSongs") || "[]");

                if (likedSongs.includes(songId)) {
                    icon.style.filter =
                        "invert(65%) sepia(94%) saturate(332%) hue-rotate(65deg)";
                }

                icon.onclick = (e) => {
                    e.stopPropagation();

                    fetch(baseURL + "BackendController/toggleLike", {
                        method: "POST",
                        headers: { "Content-Type": "application/x-www-form-urlencoded" },
                        body: "song_id=" + songId,
                    })
                        .then((res) => res.json())
                        .then((data) => {
                            if (!data.status) return;

                            let likedSongs = JSON.parse(
                                localStorage.getItem("likedSongs") || "[]"
                            );

                            if (data.liked) {
                                icon.style.filter =
                                    "invert(65%) sepia(94%) saturate(332%) hue-rotate(65deg)";
                                if (!likedSongs.includes(songId))
                                    likedSongs.push(songId);
                            } else {
                                icon.style.filter = "";
                                likedSongs = likedSongs.filter((id) => id != songId);
                            }

                            localStorage.setItem(
                                "likedSongs",
                                JSON.stringify(likedSongs)
                            );
                        });
                };
            });
        }

        // ---------- Render Song List (left side) ----------
        function renderSongs(songs) {
            currentSongs = songs || [];

            if (!songs || songs.length === 0) {
                songList.innerHTML =
                    '<p style="text-align:center;color:#b3b3b3;">No songs found.</p>';
                return;
            }

            let html = "";
            songs.forEach((song, i) => {
                const img = song.playlist_img
                    ? baseURL + song.playlist_img
                    : baseURL + "uploads/default-song.png";

                html += `
                <div class="song_row" data-index="${i}">
                    <ul class="list_data">
                        <li class="sr_no"><span>${i + 1}</span></li>

                        <li class="list_img">
                            <img src="${img}" width="50">
                            <div class="play-btn hover-play" data-index="${i}">
                                <img src="${baseURL}assets/icons/play.svg">
                            </div>
                        </li>

                        <li class="song_data">
                            <div class="data">
                                <div class="song_title">${song.title}</div>
                                <div class="details">${song.artist}</div>
                            </div>
                        </li>

                        <li>
                            <div class="play-btn main-play" data-index="${i}">
                                <img src="${baseURL}assets/icons/play.svg">
                            </div>
                        </li>

                        <li>
                            <img class="invert like-icon"
                                data-song-id="${song.song_id}"
                                src="${baseURL}assets/icons/like.svg">
                        </li>
                    </ul>
                </div>`;
            });

            songList.innerHTML = html;

            document.querySelectorAll(".play-btn").forEach((btn) =>
                btn.addEventListener("click", () => {
                    const index = parseInt(btn.dataset.index);
                    if (currentIndex === index && !audio.paused) {
                        audio.pause();
                        updatePlayIcons();
                        if (playBtn) playBtn.src = baseURL + "assets/icons/play.svg";
                        return;
                    }
                    playSong(index);
                })
            );

            attachLikeButtons();
        }

        // ---------- Load All Songs ----------
        function loadAllSongs() {
            songList.innerHTML =
                '<p style="text-align:center;color:#b3b3b3;">Loading songs...</p>';

            fetch(baseURL + "BackendController/getAllSongs")
                .then((res) => res.json())
                .then((songs) => {
                    renderSongs(songs);
                })
                .catch((err) => {
                    console.log("LoadAllSongs Error:", err);
                    songList.innerHTML =
                        '<p style="text-align:center;color:red;">Error loading songs.</p>';
                });
        }

        // ---------- Load Songs by Playlist ----------
        function loadSongsByPlaylist(id) {
            songList.innerHTML =
                '<p style="color:#b3b3b3;text-align:center;">Loading songs...</p>';

            if (typeof likedPlaylistId !== "undefined" && id == likedPlaylistId) {
                fetch(baseURL + "BackendController/getLikedSongs/" + id)
                    .then((res) => res.json())
                    .then((songs) => renderSongs(songs));
                return;
            }

            fetch(baseURL + "BackendController/getSongsByPlaylist/" + id)
                .then((res) => res.json())
                .then((songs) => renderSongs(songs));
        }

        // ---------- Player main buttons ----------
        if (playBtn) {
            playBtn.onclick = () => {
                if (!audio.src) return;
                if (audio.paused) {
                    audio.play()
                        .then(() => {
                            updatePlayIcons(currentIndex);
                            playBtn.src = baseURL + "assets/icons/pause.svg";
                        })
                        .catch((err) => console.warn("Play interrupted:", err));
                } else {
                    audio.pause();
                    updatePlayIcons();
                    playBtn.src = baseURL + "assets/icons/play.svg";
                }
            };
        }

        if (nextBtn) {
            nextBtn.onclick = () => {
                if (currentIndex < currentSongs.length - 1) playSong(currentIndex + 1);
            };
        }

        if (prevBtn) {
            prevBtn.onclick = () => {
                if (currentIndex > 0) playSong(currentIndex - 1);
            };
        }

        // ---------- Time + Seek bar ----------
        if (audio && seekbar && circle && songTime) {
            audio.addEventListener("timeupdate", () => {
                const total = audio.duration;
                if (!total) return;

                const percent = (audio.currentTime / total) * 100;
                circle.style.left = percent + "%";

                songTime.innerHTML =
                    formatTime(audio.currentTime) + " / " + formatTime(total);
            });

            seekbar.onclick = (e) => {
                const percent = e.offsetX / seekbar.offsetWidth;
                audio.currentTime = percent * audio.duration;
            };
        }

        // ---------- Volume ----------
        if (volumeControl && volumeIcon) {
            volumeControl.oninput = (e) => {
                audio.volume = e.target.value / 100;
                volumeIcon.src =
                    audio.volume === 0
                        ? baseURL + "assets/icons/mute.svg"
                        : baseURL + "assets/icons/volume.svg";
            };
        }

        // ---------- Playlist card click handler ----------
        if (playlistCards.length) {
            playlistCards.forEach((card) => {
                card.addEventListener("click", () => {
                    const id = card.dataset.playlistId;
                    if (id) {
                        loadSongsByPlaylist(id);
                        // store last playlist
                        localStorage.setItem("lastPlaylistId", id);
                    }
                });
            });
        }

        // ---------- Search functionality ----------
        if (searchBox) {
            searchBox.addEventListener("input", function () {
                const keyword = this.value.trim();

                if (keyword.length === 0) {
                    loadAllSongs();
                    return;
                }

                songList.innerHTML =
                    '<p style="text-align:center;color:#b3b3b3;">Searching songs...</p>';

                fetch(
                    baseURL +
                        "BackendController/searchSongs?q=" +
                        encodeURIComponent(keyword)
                )
                    .then((res) => res.json())
                    .then((songs) => {
                        renderSongs(songs);
                    })
                    .catch((err) => {
                        console.log("Search Error:", err);
                        songList.innerHTML =
                            '<p style="text-align:center;color:red;">Error loading search results.</p>';
                    });
            });
        }

        if (searchCloseBtn && searchBox) {
            searchCloseBtn.addEventListener("click", () => {
                searchBox.value = "";
                loadAllSongs();
            });
        }

        // ---------- Restore last playlist or load all ----------
        const lp = localStorage.getItem("lastPlaylistId");
        if (lp) {
            loadSongsByPlaylist(lp);
        } else {
            loadAllSongs();
        }
    } // end player block


    // =====================================================
    // 2) PASSWORD SHOW / HIDE TOGGLE
    // =====================================================
    const passwordInput = document.getElementById("loginPassword");
    const toggleBtn     = document.getElementById("togglePassword");

    if (passwordInput && toggleBtn) {
        const icon = toggleBtn.querySelector("i");

        toggleBtn.addEventListener("click", () => {
            const type = passwordInput.type === "password" ? "text" : "password";
            passwordInput.type = type;

            if (icon) {
                icon.classList.toggle("bi-eye");
                icon.classList.toggle("bi-eye-slash");
            }
        });
    }

    // =====================================================
    // 3) MOBILE SIDEBAR TOGGLE (LEFT / RIGHT SECTION)
    // =====================================================
    if (leftSection && rightSection) {

        if (playlistCards.length) {
            playlistCards.forEach(card => {
                card.addEventListener("click", () => {
                    if (window.innerWidth <= 600) {
                        leftSection.style.display  = "block";
                        rightSection.style.display = "none";
                    }
                });
            });
        }

        if (backBtn) {
            backBtn.addEventListener("click", () => {
                if (window.innerWidth <= 600) {
                    leftSection.style.display  = "none";
                    rightSection.style.display = "block";
                }
            });
        }

        // Ensure both are visible again on desktop
        window.addEventListener("resize", () => {
            if (window.innerWidth > 600) {
                leftSection.style.display  = "block";
                rightSection.style.display = "block";
            }
        });
    }

});
document.addEventListener("DOMContentLoaded", () => {
    const toggleBtn  = document.getElementById("toggle-btn");
    const sidebar    = document.getElementById("sidebar");
    const navbar     = document.getElementById("navbar");
    const collap     = document.getElementById("collap");   // main content wrapper

    if (!toggleBtn || !sidebar || !navbar) return;

    toggleBtn.addEventListener("click", () => {

        // Toggle sidebar collapse
        sidebar.classList.toggle("collapsed");

        // Expand navbar
        navbar.classList.toggle("expanded");

        // Expand content body
        if (collap) {
            collap.classList.toggle("expanded");
        }
    });

    // Auto-expand if window becomes large (desktop)
    window.addEventListener("resize", () => {
        if (window.innerWidth > 768) {
            sidebar.classList.remove("collapsed");
            navbar.classList.remove("expanded");
            if (collap) collap.classList.remove("expanded");
        }
    });
});
