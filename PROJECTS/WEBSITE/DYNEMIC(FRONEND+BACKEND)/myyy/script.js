const videoItems = document.querySelectorAll('.video-item');
const videoPlayer = document.getElementById('videoPlayer');
const videoSource = document.getElementById('videoSource');
const playPauseButton = document.getElementById('playPauseButton');
const backButton = document.getElementById('backButton');
const uploadInput = document.getElementById('uploadInput');
const qualitySelect = document.getElementById('qualitySelect');
let currentVideoIndex = null;

// Define available video sources for each quality
const videoSources = {
    "video1.mp4": {
        720: "videos/video1_720.mp4",
        480: "videos/video1_480.mp4",
        360: "videos/video1_360.mp4",
        144: "videos/video1_144.mp4"
    },
    "video2.mp4": {
        720: "videos/video2_720.mp4",
        480: "videos/video2_480.mp4",
        360: "videos/video2_360.mp4",
        144: "videos/video2_144.mp4"
    },
    "video3.mp4": {
        720: "videos/video3_720.mp4",
        480: "videos/video3_480.mp4",
        360: "videos/video3_360.mp4",
        144: "videos/video3_144.mp4"
    }
};

// Play/Pause functionality
playPauseButton.addEventListener('click', function() {
    if (videoPlayer.paused) {
        videoPlayer.play();
        playPauseButton.textContent = 'Pause';
    } else {
        videoPlayer.pause();
        playPauseButton.textContent = 'Play';
    }
});

// Back functionality
backButton.addEventListener('click', function() {
    if (currentVideoIndex !== null) {
        videoItems[currentVideoIndex].style.border = "none"; // Remove highlight from previous item
        currentVideoIndex = null; // Reset current index
        videoSource.src = ""; // Stop the video
        videoPlayer.load(); // Load the player
        playPauseButton.textContent = 'Play'; // Reset play button
    }
});

// Video item selection
videoItems.forEach((item, index) => {
    item.addEventListener('click', function() {
        const videoUrl = this.getAttribute('data-video-url');
        currentVideoIndex = index; // Set current video index

        // Set video source based on selected quality
        const selectedQuality = qualitySelect.value;
        videoSource.src = videoSources[videoUrl.split('/').pop()][selectedQuality];
        
        videoPlayer.load();
        videoPlayer.play();
        playPauseButton.textContent = 'Pause'; // Set play button to pause
        videoItems.forEach(i => i.style.border = "none"); // Remove highlight from all items
        this.style.border = "2px solid #007bff"; // Highlight current item
    });
});

// Quality selection functionality
qualitySelect.addEventListener('change', function() {
    if (currentVideoIndex !== null) {
        const videoUrl = videoItems[currentVideoIndex].getAttribute('data-video-url');
        const selectedQuality = this.value;
        videoSource.src = videoSources[videoUrl.split('/').pop()][selectedQuality];
        videoPlayer.load();
        videoPlayer.play(); // Play the selected quality
    }
});

// Upload functionality
uploadInput.addEventListener('change', function() {
    const file = uploadInput.files[0];
    if (file) {
        const videoUrl = URL.createObjectURL(file); // Create a URL for the uploaded video
        const videoTitle = `Uploaded Video ${videoList.children.length + 1}`; // Generate a title for the video
        const thumbnailUrl = "thumbnails/default_thumbnail.jpg"; // Set a default thumbnail

        // Create a new video item
        const newVideoItem = document.createElement('div');
        newVideoItem.classList.add('video-item');
        newVideoItem.setAttribute('data-video-url', videoUrl);
        newVideoItem.innerHTML = `<img src="${thumbnailUrl}" alt="${videoTitle}"><p>${videoTitle}</p>`;
        videoList.appendChild(newVideoItem);

        // Add event listener to the new video item
        newVideoItem.addEventListener('click', function() {
            videoSource.src = videoUrl;
            videoPlayer.load();
            videoPlayer.play();
            playPauseButton.textContent = 'Pause'; // Set play button to pause
            currentVideoIndex = videoList.children.length - 1; // Set current index to the last video
            videoItems.forEach(i => i.style.border = "none"); // Remove highlight from all items
            newVideoItem.style.border = "2px solid #007bff"; // Highlight current item
        });

        // Automatically play the uploaded video
        videoSource.src = videoUrl;
        videoPlayer.load();
        videoPlayer.play();
        playPauseButton.textContent = 'Pause'; // Set play button to pause

        // Clear the file input
        uploadInput.value = '';
    } else {
        alert('Please select a video file to upload.');
    }
});

// Home button functionality
document.getElementById('homeButton').addEventListener('click', function() {
    videoSource.src = ""; // Stop the video
    videoPlayer.load(); // Load the player
    playPauseButton.textContent = 'Play'; // Reset play button
    videoItems.forEach(i => i.style.border = "none"); // Remove highlight from all items
    currentVideoIndex = null; // Reset current index
});