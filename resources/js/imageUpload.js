export default () => ({
    isDragging: false,
    imageUrl: '',

    handleDrop(event) {
        this.isDragging = false;
        const files = event.dataTransfer.files;
        
        if (files.length > 0 && files[0].type.startsWith('image/')) {
            this.$refs.fileInput.files = files;
            this.handleFileSelect({ target: this.$refs.fileInput });
        }
    },

    handleFileSelect(event) {
        const file = event.target.files[0];
        if (file && file.type.startsWith('image/')) {
            // For now just log the file, we'll handle the upload later
            console.log('File selected:', file);
        }
    },

    captureImage() {
        // Check if the device supports getUserMedia
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            console.log('Camera capture not supported');
            return;
        }

        // Create video element for camera stream
        const video = document.createElement('video');
        video.style.display = 'none';
        document.body.appendChild(video);

        navigator.mediaDevices.getUserMedia({ video: true })
            .then(stream => {
                video.srcObject = stream;
                video.play();

                // After stream starts, take a snapshot
                video.onplaying = () => {
                    // Create canvas and draw video frame
                    const canvas = document.createElement('canvas');
                    canvas.width = video.videoWidth;
                    canvas.height = video.videoHeight;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(video, 0, 0);

                    // Stop video stream and remove elements
                    stream.getTracks().forEach(track => track.stop());
                    video.remove();

                    // Convert canvas to blob
                    canvas.toBlob(blob => {
                        // For now just log the blob, we'll handle the upload later
                        console.log('Image captured:', blob);
                    }, 'image/jpeg');
                };
            })
            .catch(error => {
                console.error('Error accessing camera:', error);
                video.remove();
            });
    }
});