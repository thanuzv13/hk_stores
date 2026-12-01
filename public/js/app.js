document.addEventListener('DOMContentLoaded', () => {
    // 1. Theme Selector
    const themeSelect = document.getElementById('theme-select');
    const body = document.body;

    // Load saved theme or default to saffron
    const savedTheme = localStorage.getItem('vcd-theme') || 'saffron';
    applyTheme(savedTheme);
    if (themeSelect) {
        themeSelect.value = savedTheme;
    }

    if (themeSelect) {
        themeSelect.addEventListener('change', (e) => {
            const selectedTheme = e.target.value;
            applyTheme(selectedTheme);
            localStorage.setItem('vcd-theme', selectedTheme);
        });
    }

    function applyTheme(themeName) {
        // Remove existing theme classes
        body.className = body.className.split(' ').filter(c => !c.startsWith('theme-')).join(' ');
        
        // Add new theme class
        body.classList.add(`theme-${themeName}`);
    }

    // 2. Full Screen Reading Mode
    const fullscreenBtn = document.getElementById('fullscreen-btn');
    const exitFullscreenBtn = document.getElementById('exit-fullscreen-btn');

    if (fullscreenBtn) {
        fullscreenBtn.addEventListener('click', () => {
            body.classList.add('fullscreen-mode');
        });
    }

    if (exitFullscreenBtn) {
        exitFullscreenBtn.addEventListener('click', () => {
            body.classList.remove('fullscreen-mode');
        });
    }

    // Handle Escape key to exit fullscreen
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && body.classList.contains('fullscreen-mode')) {
            body.classList.remove('fullscreen-mode');
        }
    });

    // 3. Mobile Navigation Menu Toggle
    const mobileToggle = document.querySelector('.mobile-nav-toggle');
    const navMenu = document.querySelector('.nav-menu');

    if (mobileToggle && navMenu) {
        mobileToggle.addEventListener('click', () => {
            navMenu.classList.toggle('show');
        });
    }

    // 4. Lyrics Tab Control
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.lyrics-content');

    if (tabBtns.length > 0) {
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-tab');

                tabBtns.forEach(b => b.classList.remove('active'));
                tabContents.forEach(c => c.classList.remove('active'));

                btn.classList.add('active');
                const targetContent = document.getElementById(`lyrics-${target}`);
                if (targetContent) {
                    targetContent.classList.add('active');
                }
            });
        });
    }

    // 5. Custom Audio Player & Controls
    const audioPlayer = document.getElementById('audio-element');
    const playBtn = document.getElementById('play-btn');
    const progressBar = document.getElementById('progress-bar');
    const progressBarContainer = document.getElementById('progress-container');
    const currentTimeText = document.getElementById('current-time');
    const durationText = document.getElementById('duration');

    if (audioPlayer && playBtn) {
        playBtn.addEventListener('click', () => {
            if (audioPlayer.paused) {
                audioPlayer.play();
                playBtn.innerHTML = '⏸';
            } else {
                audioPlayer.pause();
                playBtn.innerHTML = '▶';
            }
        });

        audioPlayer.addEventListener('timeupdate', () => {
            const percent = (audioPlayer.currentTime / audioPlayer.duration) * 100;
            if (progressBar) progressBar.style.width = `${percent}%`;
            if (currentTimeText) currentTimeText.textContent = formatTime(audioPlayer.currentTime);
        });

        audioPlayer.addEventListener('loadedmetadata', () => {
            if (durationText) durationText.textContent = formatTime(audioPlayer.duration);
        });

        if (progressBarContainer) {
            progressBarContainer.addEventListener('click', (e) => {
                const rect = progressBarContainer.getBoundingClientRect();
                const clickX = e.clientX - rect.left;
                const width = rect.width;
                const duration = audioPlayer.duration;
                if (duration) {
                    audioPlayer.currentTime = (clickX / width) * duration;
                }
            });
        }

        // Loop functionality
        const loopBtn = document.getElementById('loop-btn');
        if (loopBtn) {
            audioPlayer.loop = false;
            loopBtn.addEventListener('click', () => {
                audioPlayer.loop = !audioPlayer.loop;
                loopBtn.classList.toggle('active', audioPlayer.loop);
            });
        }
    }

    // Popovers Toggling (Add to playlist, downloads, options)
    const openPlaylistBtn = document.getElementById('open-playlist-btn');
    const playlistPopover = document.getElementById('playlist-popover');
    const openDownloadBtn = document.getElementById('open-download-btn');
    const downloadPopover = document.getElementById('download-popover');
    const openMoreBtn = document.getElementById('open-more-btn');
    const morePopover = document.getElementById('more-popover');

    function closeAllPopovers() {
        if (playlistPopover) playlistPopover.style.display = 'none';
        if (downloadPopover) downloadPopover.style.display = 'none';
        if (morePopover) morePopover.style.display = 'none';
        if (openPlaylistBtn) openPlaylistBtn.classList.remove('active');
        if (openDownloadBtn) openDownloadBtn.classList.remove('active');
        if (openMoreBtn) openMoreBtn.classList.remove('active');
    }

    function togglePopover(btn, popover) {
        if (!popover) return;
        const isVisible = popover.style.display === 'block';
        closeAllPopovers();
        if (!isVisible) {
            popover.style.display = 'block';
            btn.classList.add('active');
        }
    }

    if (openPlaylistBtn) {
        openPlaylistBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            togglePopover(openPlaylistBtn, playlistPopover);
        });
    }

    if (openDownloadBtn) {
        openDownloadBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            togglePopover(openDownloadBtn, downloadPopover);
        });
    }

    if (openMoreBtn) {
        openMoreBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            togglePopover(openMoreBtn, morePopover);
        });
    }

    // Click outside popovers to close
    document.addEventListener('click', (e) => {
        const isPopoverClick = e.target.closest('.player-popover') || 
                             e.target.id === 'open-playlist-btn' || 
                             e.target.id === 'open-download-btn' || 
                             e.target.id === 'open-more-btn';
        if (!isPopoverClick) {
            closeAllPopovers();
        }
    });

    // YouTube Drawer slide-up overlay
    const toggleYoutubeBtn = document.getElementById('toggle-youtube-btn');
    const youtubeDrawer = document.getElementById('youtube-drawer');
    const closeYoutubeBtn = document.getElementById('close-youtube-btn');

    if (toggleYoutubeBtn && youtubeDrawer) {
        toggleYoutubeBtn.addEventListener('click', () => {
            youtubeDrawer.style.display = youtubeDrawer.style.display === 'block' ? 'none' : 'block';
            closeAllPopovers();
        });
    }

    if (closeYoutubeBtn && youtubeDrawer) {
        closeYoutubeBtn.addEventListener('click', () => {
            youtubeDrawer.style.display = 'none';
        });
    }

    function formatTime(seconds) {
        if (isNaN(seconds)) return '0:00';
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
    }

    // 6. Simple i18n Dictionary for English and Telugu
    const translations = {
        en: {
            home: "Home",
            library: "Songs Library",
            authors: "Authors",
            playlists: "Playlists",
            contact_us: "Contact Us",
            login: "Login",
            logout: "Logout",
            register: "Register",
            search_placeholder: "Search songs by title...",
            search: "Search",
            lyrics_english: "English Lyrics",
            lyrics_telugu: "Telugu Lyrics",
            lyrics_translation: "Translation",
            fullscreen: "Full Screen Mode",
            exit_fullscreen: "Exit Full Screen"
        },
        te: {
            home: "హోమ్",
            library: "పాటల గ్రంథాలయం",
            authors: "రచయితలు",
            playlists: "ప్లేలిస్టులు",
            contact_us: "సంప్రదించండి",
            login: "లాగిన్",
            logout: "లాగ్ అవుట్",
            register: "రిజిస్టర్",
            search_placeholder: "శీర్షిక ద్వారా వెతకండి...",
            search: "వెతకండి",
            lyrics_english: "ఇంగ్లీష్ లిరిక్స్",
            lyrics_telugu: "తెలుగు లిరిక్స్",
            lyrics_translation: "అనువాదం",
            fullscreen: "పూర్తి స్క్రీన్ మోడ్",
            exit_fullscreen: "పూర్తి స్క్రీన్ నుండి నిష్క్రమించు"
        }
    };

    const langSelect = document.getElementById('lang-select');
    if (langSelect) {
        const currentLang = localStorage.getItem('vcd-lang') || 'en';
        langSelect.value = currentLang;
        applyTranslations(currentLang);

        langSelect.addEventListener('change', (e) => {
            const selected = e.target.value;
            localStorage.setItem('vcd-lang', selected);
            applyTranslations(selected);
        });
    }

    function applyTranslations(lang) {
        if (!translations[lang]) return;
        const dict = translations[lang];
        
        document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.getAttribute('data-i18n');
            if (dict[key]) {
                if (el.tagName === 'INPUT' && (el.type === 'text' || el.type === 'search')) {
                    el.placeholder = dict[key];
                } else {
                    el.textContent = dict[key];
                }
            }
        });
    }

    // 7. Dynamic Lyrics Font Scaling
    const decreaseTextBtn = document.getElementById('decrease-text-btn');
    const increaseTextBtn = document.getElementById('increase-text-btn');
    const currentTextSizeSpan = document.getElementById('current-text-size');
    
    if (decreaseTextBtn && increaseTextBtn && currentTextSizeSpan) {
        let textScale = parseFloat(localStorage.getItem('vcd-text-scale')) || 1.0;
        
        const applyTextScale = (scale) => {
            document.documentElement.style.setProperty('--lyrics-text-scale', scale);
            currentTextSizeSpan.textContent = `${Math.round(scale * 100)}%`;
            localStorage.setItem('vcd-text-scale', scale);
        };
        
        // Apply initially
        applyTextScale(textScale);
        
        decreaseTextBtn.addEventListener('click', () => {
            if (textScale > 0.6) {
                textScale = parseFloat((textScale - 0.1).toFixed(1));
                applyTextScale(textScale);
            }
        });
        
        increaseTextBtn.addEventListener('click', () => {
            if (textScale < 2.0) {
                textScale = parseFloat((textScale + 0.1).toFixed(1));
                applyTextScale(textScale);
            }
        });
    }
});
