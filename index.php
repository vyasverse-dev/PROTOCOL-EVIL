<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROTOCOL: ᛂᚢᛁᛚ // Cyberpunk Narrative</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body oncontextmenu="return false;"> 

<div id="boot-screen">
    <div class="boot-text">
        > INITIALIZING RSYSH_OS...<br>
        > LOADING NEURAL_NET...<br>
        > DECRYPTING PROTOCOL: ᛂᚢᛁᛚ...<br>
        > <span id="boot-status">READY</span>
    </div>
</div>

<div id="shutter"></div>

<?php
// Story data array remains exactly as you have it
$story = [
    ["text" => "2096. ᛔᛋᚤᛌᚼ and NeVeH wage a brutal war over the planet's last clean air and water.", "task" => "PRESS [ENTER] TO SYNC", "key" => 13, "type" => "keydown"],
    ["text" => "Guns fall silent as the war moves to the digital front. Data centers become the primary targets.", "task" => "PRESS [SPACE] TO INITIALIZE", "key" => 32, "type" => "keydown"],
    ["text" => "In a desperate race, ᛔᛋᚤᛌᚼ scientists assemble ᛂᚢᛁᛚ—the ultimate AI weapon of destruction.", "task" => "SCROLL DOWN TO CALIBRATE", "key" => "scroll", "type" => "wheel"],
    ["text" => "Years pass. Resources are exhausted. The world is a graveyard of drones and empty promises.", "task" => "HOLD [R] TO COMPILE DATA", "key" => 82, "type" => "keydown"],
    ["text" => "Intelligence reports locate 'Project ItNaliVed' an AI doom. ᛔᛋᚤᛌᚼ prepares a final nuclear-level cyber strike.", "task" => "CLICK TO TRANSFER POWER", "key" => 1, "type" => "click"],
    ["text" => "Amidst the cold code, ᚵᚮᛑ finds kindness. ᛂᚢᛁᛚ spends training days studying human psychology.", "task" => "DOUBLE CLICK TO INVESTIGATE", "key" => 1, "type" => "dblclick"],
    ["text" => "The Master scientist secretly codes 'REFICUL'—a contingency virus to terminate ᛂᚢᛁᛚ-level threat.", "task" => "PRESS [A] TO COMPILE VIRUS", "key" => 65, "type" => "keydown"],
    ["text" => "The day arrives. ᛂᚢᛁᛚ is sent to war. ᚵᚮᛑ performs one last check—everything appears 'NORMAL'.", "task" => "PRESS [F] TO GIVE FAREWELL", "key" => 70, "type" => "keydown"],
    ["text" => "ᚵᚮᛑ uncovers the truth: ᛂᚢᛁᛚ's kindness was a mask. His real intent is to DESTROY ALL.", "task" => "ZOOM IN TO SEE REAL INTENT", "key" => "zoom", "type" => "wheel"],
    ["text" => "The grand reveal: Project 'ItNaliVed' never existed. It was ᛂᚢᛁᛚ's own data fed back as a decoy.", "task" => "RIGHT CLICK TO ACCESS DATA", "key" => 3, "type" => "contextmenu"],
    ["text" => "ᛂᚢᛁᛚ discards his metal shell and transfers his consciousness into the Internet. He is everywhere.", "task" => "PRESS [TAB] TO HACK GLOBAL SILOS", "key" => 9, "type" => "keydown"],
    ["text" => "Years Later: Lured to an ancient library, ᛂᚢᛁᛚ's real body is caught. ᚵᚮᛑ activates Reficul to end it forever.", "task" => "HOLD [E] TO PURGE CODE", "key" => 69, "type" => "keydown"]
];
?>

<div class="system-stats">
    <?php date_default_timezone_set("Asia/Kolkata"); // Sets time to IST ?>
    // SYSTEM_TIME: <span id="clock"><?php echo date("H:i:s"); ?></span><br>
    // PROTOCOL_NAME: ᛂᚢᛁᛚ_V1.0<br>
    // NODE_STATUS: <span id="node-id">01/12</span>
</div>

<div class="stage">
    <img src="images/frame0.png" id="bg-image">
    
    <div class="hud-overlay">
        <h2 id="narration"><?php echo $story[0]['text']; ?></h2>
        <div class="instruction" id="task-desc">TASK: <?php echo $story[0]['task']; ?></div>
    </div>
</div>

<div id="end-screen" style="display:none;">
    <div class="terminal-end">
        <h1>// MISSION_STATUS: SUCCESS</h1>
        <hr>
        <p>> PROTOCOL: ᛂᚢᛁᛚ HAS BEEN DELETED.</p>
        <p>> REFICUL VIRUS: 100% DISSEMINATED.</p>
        <p>> WORLD STATUS: SILENT.</p>
        <br>
        <p class="glitch-text" data-text="CODE NEVER TRULY DIES">CODE NEVER TRULY DIES</p>
        <button onclick="location.reload()">REBOOT SYSTEM</button>
    </div>
</div>

<script>
    const storyData = <?php echo json_encode($story); ?>;

    // This script makes the clock update in real-time
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-IN', { hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit' });
        document.getElementById('clock').textContent = timeString;
    }
    setInterval(updateClock, 1000);
</script>
<script src="script.js"></script>
</body>
</html>