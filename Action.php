<?php

namespace TypechoPlugin\Live2DWidget;

use Typecho\Widget;
use Utils\Helper;

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

/**
 * Live2D 动态配置生成
 *
 * 处理 action/live2d-tips 请求，动态生成 waifu-tips.json：
 * - 将 models 替换为插件本地模型的绝对 URL（本地模式）
 * - 用配置面板中的自定义规则覆盖默认的悬停/点击提示
 */
class Action extends Widget implements \Widget\ActionInterface
{
    public function execute()
    {
    }

    public function action()
    {
        $options = Helper::options();
        $config = Plugin::settings();

        // 读取内置默认配置 JSON
        $file = __DIR__ . '/assets/dist/waifu-tips.json';
        $data = json_decode((string) file_get_contents($file), true);
        if (!is_array($data)) {
            $data = [];
        }

        // 本地模型模式：动态生成模型路径列表（基于当前请求，适配本机/线上环境）
        if ('remote' !== $config['modelSource']) {
            $data['models'] = self::localModels(Plugin::baseUrl());
        }

        // 自定义规则覆盖默认规则（用于适配任意主题）
        if (!empty($config['customMouseover'])) {
            $custom = json_decode($config['customMouseover'], true);
            if (is_array($custom)) {
                $data['mouseover'] = $custom;
            }
        }
        if (!empty($config['customClick'])) {
            $custom = json_decode($config['customClick'], true);
            if (is_array($custom)) {
                $data['click'] = $custom;
            }
        }

        header('Content-Type: application/json; charset=' . $options->charset);
        header('Cache-Control: public, max-age=3600');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * 扫描插件 assets 下的本地模型，生成模型路径列表
     *
     * @param string $base 插件静态资源根 URL（如 https://example.com/usr/plugins/Live2DWidget/assets）
     * @return array
     */
    private static function localModels(string $base): array
    {
        $base = rtrim($base, '/') . '/';
        $models = [];

        foreach (['22', '33'] as $dir) {
            $files = glob(__DIR__ . '/assets/' . $dir . '/model.*.json');
            if (empty($files)) {
                continue;
            }
            sort($files);

            $paths = [];
            foreach ($files as $file) {
                $paths[] = $base . $dir . '/' . basename($file);
            }
            $models[] = ['name' => $dir, 'paths' => $paths];
        }

        return $models;
    }
}
