import cv2

# Load the Haar cascade for face detection
face_cap = cv2.CascadeClassifier(cv2.data.haarcascades + "haarcascade_frontalface_default.xml")

# Start video capture
video_cap = cv2.VideoCapture(0)

if not video_cap.isOpened():
    print("Error: Could not open video capture.")
    exit()

while True:
    ret, video_data = video_cap.read()
    if not ret:
        break

    # Convert frame to grayscale
    col = cv2.cvtColor(video_data, cv2.COLOR_BGR2GRAY)

    # Detect faces
    faces = face_cap.detectMultiScale(
        col,
        scaleFactor=1.1,
        minNeighbors=5,
        minSize=(30, 30)
    )

    # Draw rectangles around detected faces
    for (x, y, w, h) in faces:
        cv2.rectangle(video_data, (x, y), (x + w, y + h), (0, 255, 0), 2)

    # Show live video
    cv2.imshow("video_live", video_data)

    # Press 'a' to exit
    if cv2.waitKey(10) & 0xFF == ord("a"):
        break

video_cap.release()
cv2.destroyAllWindows()
