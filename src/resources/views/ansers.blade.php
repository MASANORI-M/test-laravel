<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>回答一覧 — AI Assistant</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            padding: 100px 24px 48px;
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
            z-index: 10;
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

        .container {
            max-width: 720px;
            margin: 0 auto;
        }

        .page-header {
            margin-bottom: 32px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .page-subtitle {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
        }

        .list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .item {
            background: #ffffff;
            border-radius: 16px;
            padding: 28px 32px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .item-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }

        .item-badge {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .item-badge.q {
            background: #ede9fe;
            color: #6d28d9;
        }

        .item-badge.a {
            background: #d1fae5;
            color: #065f46;
        }

        .item-badge.pending {
            background: #fef9c3;
            color: #92400e;
        }

        .item-badge.failed {
            background: #fee2e2;
            color: #991b1b;
        }

        .item-date {
            font-size: 12px;
            color: #b0b3c6;
            margin-left: auto;
        }

        .item-question {
            font-size: 15px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 12px;
            line-height: 1.5;
        }

        .divider {
            border: none;
            border-top: 1px solid #f0f0f5;
            margin: 16px 0;
        }

        .item-answer {
            font-size: 14px;
            color: #4a4a6a;
            line-height: 1.7;
        }

        .item-answer h1, .item-answer h2, .item-answer h3 {
            font-weight: 700;
            color: #1a1a2e;
            margin: 16px 0 8px;
        }

        .item-answer h1 { font-size: 18px; }
        .item-answer h2 { font-size: 16px; }
        .item-answer h3 { font-size: 14px; }

        .item-answer p {
            margin-bottom: 10px;
        }

        .item-answer ul, .item-answer ol {
            padding-left: 20px;
            margin-bottom: 10px;
        }

        .item-answer li {
            margin-bottom: 4px;
        }

        .item-answer code {
            background: #f0f0f8;
            color: #6d28d9;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 13px;
            font-family: 'Courier New', monospace;
        }

        .item-answer pre {
            background: #1a1a2e;
            color: #e2e8f0;
            padding: 16px;
            border-radius: 10px;
            overflow-x: auto;
            margin-bottom: 10px;
        }

        .item-answer pre code {
            background: none;
            color: inherit;
            padding: 0;
            font-size: 13px;
        }

        .item-answer blockquote {
            border-left: 3px solid #667eea;
            padding-left: 12px;
            color: #8b8fa8;
            margin-bottom: 10px;
        }

        .item-answer strong { font-weight: 700; color: #1a1a2e; }
        .item-answer em { font-style: italic; }
        .item-answer hr { border: none; border-top: 1px solid #f0f0f5; margin: 12px 0; }

        .empty-state {
            text-align: center;
            padding: 72px 0;
        }

        .empty-icon {
            font-size: 56px;
            margin-bottom: 20px;
        }

        .empty-title {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 8px;
        }

        .empty-desc {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.65);
            margin-bottom: 28px;
        }

        .btn-outline {
            display: inline-block;
            padding: 12px 28px;
            font-size: 14px;
            font-weight: 600;
            color: #ffffff;
            border: 2px solid rgba(255, 255, 255, 0.5);
            border-radius: 12px;
            text-decoration: none;
            transition: background 0.2s, border-color 0.2s;
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: #ffffff;
        }
    </style>
</head>
<body>
    <nav class="nav">
        <a href="/ai_index" class="nav-brand">AI Assistant</a>
        <div class="nav-links">
            <a href="/question" class="nav-link">質問する</a>
            <a href="/ansers" class="nav-link active">回答一覧</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1 class="page-title">回答一覧</h1>
            <p class="page-subtitle">生成された質問と回答の履歴です。</p>
        </div>

        @if ($ansers->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <p class="empty-title">まだ回答がありません</p>
                <p class="empty-desc">質問を入力して、最初の回答を生成してみましょう。</p>
                <a href="/question" class="btn-outline">質問する</a>
            </div>
        @else
            <div class="list">
                @foreach ($ansers as $anser)
                    <div class="item">
                        <div class="item-meta">
                            <span class="item-badge q">Q</span>
                            <span class="item-date">{{ $anser->created_at->format('Y-m-d H:i') }}</span>
                        </div>
                        <p class="item-question">{{ $anser->question }}</p>
                        <hr class="divider">
                        <div class="item-meta">
                            @if ($anser->status === 1)
                                <span class="item-badge a">A</span>
                            @elseif ($anser->status === 2)
                                <span class="item-badge failed">生成失敗</span>
                            @else
                                <span class="item-badge pending">生成中...</span>
                            @endif
                        </div>
                        <div class="item-answer markdown-body" data-markdown="{{ e($anser->answer ?? '回答を生成できませんでした。') }}"></div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script>
        document.querySelectorAll('.markdown-body').forEach(el => {
            el.innerHTML = marked.parse(el.dataset.markdown);
        });
    </script>
</body>
</html>
