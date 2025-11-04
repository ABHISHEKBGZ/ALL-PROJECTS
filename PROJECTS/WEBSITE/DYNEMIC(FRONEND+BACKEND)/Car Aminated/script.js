var audio = document.createElement('audio');
audio.setAttribute('src','sound.mp3');
audio.setAttribute('src','sound.mp3');
audio.loop = true;
audio.play();
document.onkeydown = function (e) {
    console.log("Key code is: ", e.keyCode)
    if (e.keyCode == 39) {
        track.classList.remove('carmove');
    }
}