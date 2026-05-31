<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>質問する — AI Assistant</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            padding: 24px;
        }

        .nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 32px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .nav-brand {
            font-size: 15px;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
            letter-spacing: -0.2px;
        }

        .nav-links {
            display: flex;
            gap: 8px;
        }

        .nav-link {
            padding: 7px 16px;
            font-size: 13px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.2s, color 0.2s;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
        }

        .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }

        .card {
            background: #ffffff;
            border-radius: 20px;
            padding: 48px 40px;
            width: 100%;
            max-width: 560px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        }

        .card-title {
            font-size: 22px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 8px;
            letter-spacing: -0.3px;
        }

        .card-subtitle {
            font-size: 14px;
            color: #8b8fa8;
            margin-bottom: 32px;
        }

        .label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #4a4a6a;
            margin-bottom: 10px;
        }

        .input {
            width: 100%;
            padding: 14px 18px;
            font-size: 15px;
            color: #1a1a2e;
            background: #f5f6fa;
            border: 2px solid transparent;
            border-radius: 12px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            resize: vertical;
            min-height: 120px;
            line-height: 1.6;
            font-family: inherit;
        }

        .input::placeholder {
            color: #b0b3c6;
        }

        .input:focus {
            background: #ffffff;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
        }

        .btn {
            display: block;
            width: 100%;
            margin-top: 20px;
            padding: 15px;
            font-size: 16px;
            font-weight: 600;
            color: #ffffff;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            letter-spacing: 0.3px;
            transition: opacity 0.2s, transform 0.1s;
            font-family: inherit;
        }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .btn:active {
            transform: translateY(0);
        }

        .footer-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-link:hover {
            color: #ffffff;
        }
    </style>
</head>
<body>
    <nav class="nav">
        <a href="/ai_index" class="nav-brand">AI Assistant</a>
        <div class="nav-links">
            <a href="/question" class="nav-link active">質問する</a>
            <a href="/ansers" class="nav-link">回答一覧</a>
        </div>
    </nav>

    <div class="card">
        <p class="card-title">AI に質問する</p>
        <p class="card-subtitle">疑問に思ったことを何でも聞いてみましょう。</p>

        <form action="/question" method="POST">
            @csrf
            <label class="label" for="question">質問事項を入力してください</label>
            <textarea
                id="question"
                name="question"
                class="input"
                placeholder="例：Laravelのルーティングはどのように動作しますか？"
            ></textarea>

            <button class="btn" type="submit">回答を生成</button>
        </form>
    </div>

    <a href="/ansers" class="footer-link">回答一覧を見る &rarr;</a>
</body>
</html>
