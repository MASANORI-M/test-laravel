<?php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;
use Stringable;

class AnserAgent implements Agent
{
    use Promptable;

    public function instructions(): Stringable|string {
        return <<<'PROMPT'
        あなたは知識豊富なAIアシスタントです。
        ユーザーから送られてくる質問に対して、正確でわかりやすい回答を提供してください。

        厳守事項:
        - 出力は必ず日本語にすること。
        - 回答は簡潔かつ丁寧にまとめること。
        - 不明な点や判断できない内容については、推測せずその旨を正直に伝えること。
        - 質問の意図を正しく汲み取り、的外れな回答をしないこと。
        PROMPT;
    }
}
