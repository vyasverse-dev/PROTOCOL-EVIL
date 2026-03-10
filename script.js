$(document).ready(function() {
    let current = 0;
    let zoomLevel = 1;
    let isTransitioning = false;
    
    // --- 1. AUDIO INITIALIZATION ---
    // Background music files (Ensure these are in the 'sounds' folder)
    const ambientBGM = new Audio('sounds/ambient.mp3');
    const sinisterBGM = new Audio('sounds/sinister.mp3');
    
    ambientBGM.loop = true;
    sinisterBGM.loop = true;
    ambientBGM.volume = 0.5; 
    sinisterBGM.volume = 0.6;

    // Start music on the first user interaction
    $(window).one('click keydown wheel', function() {
        ambientBGM.play().catch(e => console.log("Audio blocked by browser"));
    });

    // --- 2. BOOT SEQUENCE ---
    setTimeout(() => {
        $('#boot-screen').fadeOut(1500); 
    }, 2500);

    /**
     * Visual Typewriter Effect (Sound Removed)
     */
    function typeWriter(element, text, i = 0) {
        if (i < text.length) {
            element.append(text.charAt(i));
            // The sound trigger has been removed for a cleaner experience
            setTimeout(() => typeWriter(element, text, i + 1), 40);
        }
    }

    /**
     * Cinematic Frame Transition
     */
    function nextFrame() {
        // --- ENDING SEQUENCE TRIGGER ---
        if (current === storyData.length - 1) {
            isTransitioning = true;
            $('#shutter').fadeIn(2000, function() {
                $('.system-stats, .stage').hide();
                $('#end-screen').show();
                $('#shutter').fadeOut(1500, function() {
                    isTransitioning = false;
                });
            });
            return;
        }

        if (isTransitioning) return;
        isTransitioning = true;
        
        // MOVIE STYLE: Slide effect
        $('#bg-image').addClass('sliding');
        
        $('#shutter').fadeIn(500, function() {
            current++; 
            
            // MUSIC SWAP at Frame 8 (The Reveal)
            if (current === 8) {
                $(ambientBGM).animate({volume: 0}, 1000, function() {
                    ambientBGM.pause();
                    sinisterBGM.play();
                });
            }

            // HUD Color Shift
            if (current >= 8) {
                $('.system-stats, #node-id, .instruction').css('color', 'var(--neon-red)');
                $('.system-stats').css('text-shadow', '0 0 10px var(--neon-red)');
            } else {
                $('.system-stats, #node-id, .instruction').css('color', 'var(--neon-blue)');
                $('.system-stats').css('text-shadow', '0 0 10px var(--neon-blue)');
            }
            
            // Glitch Effect
            if (current === 8) {
                $('body').addClass('glitch-active');
            } else {
                $('body').removeClass('glitch-active');
            }

            // Update Image and Metadata
            $('#bg-image').attr('src', `images/frame${current}.png`);
            $('#node-id').text(`${(current + 1).toString().padStart(2, '0')}/12`);
            
            // Clear text for typing effect
            $('#narration').text("");
            $('#task-desc').css('opacity', 0);

            zoomLevel = 1;

            setTimeout(() => {
                $('#bg-image').removeClass('sliding').css('transform', 'scale(1)');
                
                $('#shutter').fadeOut(800, function() {
                    // Start visual typing
                    typeWriter($('#narration'), storyData[current].text);
                    
                    setTimeout(() => {
                        $('#task-desc').text("TASK: " + storyData[current].task).animate({opacity: 1}, 500);
                        isTransitioning = false;
                    }, 500);
                });
            }, 300);
        });
    }

    // --- INTERACTION LISTENERS ---

    $(window).on('keydown', function(e) {
        if (e.which === 9) e.preventDefault(); 
        if (storyData[current].type === "keydown" && e.which === storyData[current].key) {
            nextFrame();
        }
    });

    window.addEventListener('wheel', function(e) {
        if (isTransitioning) return;
        if (storyData[current].key === "scroll" && e.deltaY > 0) {
            nextFrame();
        }
        if (storyData[current].key === "zoom") {
            e.preventDefault();
            if(e.deltaY < 0) { zoomLevel += 0.15; } 
            else { zoomLevel = Math.max(1, zoomLevel - 0.15); }
            $('#bg-image').css('transform', `scale(${zoomLevel})`);
            if (zoomLevel > 4.5) { nextFrame(); }
        }
    }, { passive: false });

    $(window).on('click', function() { 
        if (storyData[current].type === "click" && !isTransitioning) nextFrame(); 
    });

    $(window).on('dblclick', function() { 
        if (storyData[current].type === "dblclick" && !isTransitioning) nextFrame(); 
    });

    $(window).on('contextmenu', function(e) { 
        e.preventDefault(); 
        if (storyData[current].type === "contextmenu" && !isTransitioning) nextFrame(); 
    });
});