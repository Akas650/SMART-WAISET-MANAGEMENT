(function () {
    var video = document.querySelector('[data-tutorial-video]');
    var voiceButton = document.querySelector('[data-voice-toggle]');
    var status = document.querySelector('[data-voice-status]');

    if (!video || !voiceButton || !status) {
        return;
    }

    var supported = 'speechSynthesis' in window && 'SpeechSynthesisUtterance' in window;
    var voiceEnabled = false;
    var activeCue = -1;
    var automaticVoiceAttempted = false;
    var automaticVoicePending = false;
    var automaticVoiceTimeout = null;
    var cues = [
        { start: 0, end: 4, text: 'Welcome to CleanCity. Create an account or sign in.' },
        { start: 4, end: 8, text: 'Report waste and include the location.' },
        { start: 8, end: 12, text: 'Choose a date to request pickup.' },
        { start: 12, end: 16, text: 'Track status updates from your dashboard.' }
    ];

    if (!supported) {
        voiceButton.disabled = true;
        status.textContent = 'Voice narration is not supported in this browser.';
    }

    function cueAtCurrentTime() {
        var currentTime = video.currentTime;
        for (var index = 0; index < cues.length; index += 1) {
            if (currentTime >= cues[index].start && currentTime < cues[index].end) {
                return index;
            }
        }

        return currentTime < cues[0].start ? 0 : cues.length - 1;
    }

    function updateVoiceButton() {
        voiceButton.setAttribute('aria-pressed', voiceEnabled ? 'true' : 'false');
        voiceButton.textContent = voiceEnabled ? 'Turn off voice assistant' : 'Enable voice assistant';
    }

    function failVoice(message, error) {
        if (automaticVoiceTimeout !== null) {
            window.clearTimeout(automaticVoiceTimeout);
            automaticVoiceTimeout = null;
        }

        automaticVoicePending = false;
        voiceEnabled = false;
        activeCue = -1;
        updateVoiceButton();
        window.speechSynthesis.cancel();
        status.textContent = message;
        if (error) {
            console.error('CleanCity voice narration failed.', error);
        }
    }

    function speakCue(index) {
        if (!voiceEnabled || !supported || index === activeCue) {
            return;
        }

        window.speechSynthesis.cancel();
        activeCue = index;

        var utterance = new SpeechSynthesisUtterance(cues[index].text);
        utterance.lang = document.documentElement.lang || 'en-US';
        utterance.rate = 1.1;
        utterance.onstart = function () {
            if (!voiceEnabled) {
                return;
            }

            if (automaticVoiceTimeout !== null) {
                window.clearTimeout(automaticVoiceTimeout);
                automaticVoiceTimeout = null;
            }

            automaticVoicePending = false;
            status.textContent = 'Voice assistant is speaking.';
        };
        utterance.onerror = function (event) {
            if (event.error === 'canceled' || event.error === 'interrupted') {
                return;
            }

            failVoice(
                'Voice narration was blocked. Click Enable voice assistant to try again.',
                event.error
            );
        };
        window.speechSynthesis.speak(utterance);
    }

    function playVideo() {
        var playRequest = video.play();
        if (playRequest && typeof playRequest.catch === 'function') {
            playRequest.catch(function (error) {
                status.textContent = 'Automatic playback was blocked. Press play to start the video.';
                console.error('CleanCity tutorial video could not start automatically.', error);
            });
        }
    }

    function startVoiceAssistant(automatic) {
        voiceEnabled = true;
        updateVoiceButton();

        if (video.ended) {
            video.currentTime = 0;
            activeCue = -1;
        }

        if (automatic) {
            automaticVoicePending = true;
            status.textContent = 'Starting the voice assistant. If it is blocked, use the button to enable narration.';
            automaticVoiceTimeout = window.setTimeout(function () {
                if (automaticVoicePending && voiceEnabled) {
                    failVoice(
                        'Your browser blocked automatic voice narration. Click Enable voice assistant to hear it.'
                    );
                }
            }, 3000);
        } else {
            automaticVoicePending = false;
            status.textContent = 'Voice assistant is on. Narration follows the tutorial.';
        }

        playVideo();
        speakCue(cueAtCurrentTime());
    }

    video.addEventListener('timeupdate', function () {
        if (voiceEnabled) {
            speakCue(cueAtCurrentTime());
        }
    });

    video.addEventListener('play', function () {
        if (voiceEnabled) {
            window.speechSynthesis.resume();
            speakCue(cueAtCurrentTime());
        }
    });

    video.addEventListener('pause', function () {
        if (voiceEnabled) {
            window.speechSynthesis.pause();
        }
    });

    video.addEventListener('seeking', function () {
        if (voiceEnabled) {
            window.speechSynthesis.cancel();
            activeCue = -1;
        }
    });

    video.addEventListener('ended', function () {
        activeCue = -1;
    });

    voiceButton.addEventListener('click', function () {
        if (voiceEnabled) {
            voiceEnabled = false;
            automaticVoicePending = false;
            if (automaticVoiceTimeout !== null) {
                window.clearTimeout(automaticVoiceTimeout);
                automaticVoiceTimeout = null;
            }

            updateVoiceButton();
            window.speechSynthesis.cancel();
            activeCue = -1;
            status.textContent = 'Voice narration is off. The video will continue silently.';
            return;
        }

        startVoiceAssistant(false);
    });

    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion) {
        status.textContent = 'Autoplay is off due to your reduced-motion setting. Press play or enable the voice assistant.';
    } else if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    playVideo();
                    if (supported && !voiceEnabled && !automaticVoiceAttempted) {
                        automaticVoiceAttempted = true;
                        startVoiceAssistant(true);
                    }
                } else if (!video.paused) {
                    video.pause();
                }
            });
        }, { threshold: 0.25 });
        observer.observe(video);
    } else {
        playVideo();
        if (supported && !automaticVoiceAttempted) {
            automaticVoiceAttempted = true;
            startVoiceAssistant(true);
        }
    }
}());
