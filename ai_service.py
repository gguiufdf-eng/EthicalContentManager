from flask import Flask, request, jsonify
from flask_cors import CORS

app = Flask(__name__)
CORS(app)

@app.route('/')
def home():
    return "✅ خدمة الذكاء الاصطناعي تعمل بنجاح!"

@app.route('/generate_reply', methods=['POST'])
def generate_reply():
    try:
        data = request.get_json()
        comment = data.get('comment', '')
        
        if not comment:
            return jsonify({"error": "No comment provided"}), 400
        
        # رد بسيط مؤقت
        reply = f"شكراً على تعليقك: '{comment}'. هذه خدمة اختبار."
        
        return jsonify({
            "original_comment": comment,
            "ai_reply": reply
        })
    except Exception as e:
        return jsonify({"error": str(e)}), 500

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5001, debug=True)
