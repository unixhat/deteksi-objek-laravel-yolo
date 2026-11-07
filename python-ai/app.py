import os

from flask import Flask, request, jsonify
from ultralytics import YOLO

app = Flask(__name__)
model = YOLO("yolov8n.pt")


@app.route("/detect", methods=["POST"])
def detect():
    file = request.files["image"]
    path = "temp.jpg"
    file.save(path)
    results = model(path)
    objects = []
    for r in results:
        names = r.names
        for c in r.boxes.cls:
            objects.append(names[int(c)])
    return jsonify({"objects": list(set(objects))})


# Local run as in the video: 127.0.0.1. The tanya.guru container sets FLASK_HOST=0.0.0.0.
app.run(host=os.environ.get("FLASK_HOST", "127.0.0.1"), port=5000)
