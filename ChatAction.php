<?php

namespace TypechoPlugin\Live2DWidget;

use Typecho\Widget;
use Utils\Helper;

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

/**
 * Live2D 对话代理
 *
 * 处理 action/live2d-chat 请求：
 * - 接收前端对话消息与当前模型 ID
 * - 根据模型目录下的 character.md 注入 system prompt
 * - 代理请求后台配置的 OpenAI 兼容 API，返回大模型回复
 */
class ChatAction extends Widget implements \Widget\ActionInterface
{
    public function execute()
    {
    }

    public function action()
    {
        $options = Helper::options();
        $config = Plugin::settings();

        header('Content-Type: application/json; charset=' . $options->charset);

        $input = json_decode((string) file_get_contents('php://input'), true);
        if (!is_array($input) || empty($input['messages']) || !is_array($input['messages'])) {
            echo json_encode(['error' => '缺少对话内容']);
            return;
        }

        $messages = $input['messages'];
        $modelId = isset($input['modelId']) ? (int) $input['modelId'] : 0;

        $apiUrl = trim((string) ($config['openaiApiUrl'] ?? ''));
        $apiKey = trim((string) ($config['openaiApiKey'] ?? ''));
        $model = trim((string) ($config['openaiModel'] ?? ''));
        $temperature = (float) ($config['openaiTemperature'] ?? 0.7);
        $temperature = max(0, min(2, $temperature));
        $verifySsl = '1' === (string) ($config['openaiVerifySsl'] ?? '1');

        if ($apiUrl === '' || $apiKey === '' || $model === '') {
            echo json_encode(['error' => 'OpenAI 配置不完整，请在插件设置中填写 API 地址、API Key 和模型']);
            return;
        }

        $systemPrompt = $this->loadCharacter($modelId);
        if ($systemPrompt !== '') {
            array_unshift($messages, ['role' => 'system', 'content' => $systemPrompt]);
        }

        $payload = [
            'model' => $model,
            'messages' => $messages,
            'temperature' => $temperature,
        ];

        $reply = $this->requestOpenAI($apiUrl, $apiKey, $payload, $verifySsl);
        echo json_encode($reply, JSON_UNESCAPED_UNICODE);
    }

    /**
     * 读取当前模型目录下的 character.md 作为 system prompt
     *
     * @param int $modelId 模型在本地模型列表中的索引
     * @return string
     */
    private function loadCharacter(int $modelId): string
    {
        $dirs = Plugin::modelDirs();
        if (!isset($dirs[$modelId])) {
            return '';
        }

        $file = __DIR__ . '/assets/' . $dirs[$modelId] . '/character.md';
        if (!is_file($file)) {
            return '';
        }

        $content = file_get_contents($file);
        return $content === false ? '' : trim($content);
    }

    /**
     * 调用 OpenAI 兼容 API
     *
     * @param string $apiUrl 基础地址，如 https://api.openai.com/v1/
     * @param string $apiKey
     * @param array $payload
     * @param bool $verifySsl 是否校验证书（自签名证书环境可传 false）
     * @return array
     */
    private function requestOpenAI(string $apiUrl, string $apiKey, array $payload, bool $verifySsl = true): array
    {
        // 兼容多种填法：带 /v1、不带 /v1、直接填完整 chat/completions 地址
        $url = rtrim($apiUrl, '/');
        if (strpos($url, '/chat/completions') === false) {
            if (strpos($url, '/v1') === false) {
                $url .= '/v1';
            }
            $url .= '/chat/completions';
        }
        $body = json_encode($payload, JSON_UNESCAPED_UNICODE);

        if (function_exists('curl_init')) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $apiKey,
            ]);
            curl_setopt($ch, CURLOPT_TIMEOUT, 60);
            if (!$verifySsl) {
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            }

            $response = curl_exec($ch);
            $error = curl_error($ch);
            $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($response === false) {
                return ['error' => '请求失败：' . $error];
            }

            return $this->parseResponse($response, $httpCode);
        }

        // 无 cURL 扩展时的兜底方案
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $apiKey,
                ],
                'content' => $body,
                'timeout' => 60,
            ],
            'ssl' => $verifySsl ? [] : [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
        ]);

        $response = @file_get_contents($url, false, $context);
        if ($response === false) {
            return ['error' => '请求失败，请检查 API 地址或服务器网络'];
        }

        return $this->parseResponse($response, 200);
    }

    /**
     * 解析 OpenAI 返回的 JSON
     *
     * @param string $response
     * @param int $httpCode
     * @return array
     */
    private function parseResponse(string $response, int $httpCode): array
    {
        $data = json_decode($response, true);
        if (!is_array($data)) {
            return ['error' => '接口返回异常，无法解析'];
        }

        if ($httpCode !== 200 || isset($data['error'])) {
            $message = $data['error']['message'] ?? ('HTTP ' . $httpCode);
            return ['error' => 'API 错误：' . $message];
        }

        if (isset($data['choices'][0]['message']['content'])) {
            return ['reply' => $data['choices'][0]['message']['content']];
        }

        return ['error' => '接口返回异常，缺少回复内容'];
    }
}
