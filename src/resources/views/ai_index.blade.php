<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Assistant</title>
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

        .hero {
            text-align: center;
            margin-bottom: 56px;
        }

        .hero-badge {
            display: inline-block;
            padding: 6px 16px;
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            border-radius: 999px;
            margin-bottom: 20px;
        }

        .hero-title {
            font-size: 42px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -1px;
            line-height: 1.2;
            margin-bottom: 14px;
        }

        .hero-subtitle {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.75);
            line-height: 1.6;
        }

        .cards {
            display: flex;
            gap: 24px;
            width: 100%;
            max-width: 720px;
        }

        .card {
            flex: 1;
            background: #ffffff;
            border-radius: 20px;
            padding: 36px 32px;
            text-decoration: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.22);
        }

        .card-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 4px;
        }

        .card-icon.purple {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .card-icon.teal {
            background: linear-gradient(135deg, #11998e, #38ef7d);
        }

        .card-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #b0b3c6;
        }

        .card-title {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a2e;
            letter-spacing: -0.3px;
        }

        .card-desc {
            font-size: 14px;
            color: #8b8fa8;
            line-height: 1.6;
        }

        .card-arrow {
            margin-top: auto;
            padding-top: 20px;
            font-size: 13px;
            font-weight: 600;
            color: #667eea;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .card-arrow.teal-text {
            color: #11998e;
        }

        @media (max-width: 600px) {
            .cards {
                flex-direction: column;
            }

            .hero-title {
                font-size: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="hero">
        <span class="hero-badge">Powered by Laravel AI SDK</span>
        <h1 class="hero-title">AI Assistant</h1>
        <p class="hero-subtitle">質問を入力して、AIが生成した回答をすぐに確認できます。</p>
    </div>

    <div class="cards">
        <a href="/question" class="card">
            <div class="card-icon purple">💬</div>
            <span class="card-label">New</span>
            <p class="card-title">質問する</p>
            <p class="card-desc">AIへの質問を入力して、回答を生成します。</p>
            <span class="card-arrow">質問画面へ &rarr;</span>
        </a>

        <a href="/ansers" class="card">
            <div class="card-icon teal">📋</div>
            <span class="card-label">History</span>
            <p class="card-title">回答一覧</p>
            <p class="card-desc">これまでに生成された質問と回答の一覧を確認できます。</p>
            <span class="card-arrow teal-text">一覧画面へ &rarr;</span>
        </a>
    </div>
</body>
</html>
