<?php

namespace TypechoPlugin\Live2DWidget;

use Typecho\Plugin\PluginInterface;
use Typecho\Widget\Helper\Form;
use Typecho\Widget\Helper\Form\Element\Checkbox;
use Typecho\Widget\Helper\Form\Element\Radio;
use Typecho\Widget\Helper\Form\Element\Select;
use Typecho\Widget\Helper\Form\Element\Text;
use Typecho\Widget\Helper\Form\Element\Textarea;
use Utils\Helper;

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

/**
 * Live2D-Widget 看板娘
 *
 * 在任意 Typecho 主题右下角显示 Live2D 看板娘。
 *
 * @package Live2D-Widget
 * @author 罗伊
 * @version 2.2.0
 * @link 
 */
class Plugin implements PluginInterface
{
    /** 插件版本号，用于资源缓存刷新 */
    private const VERSION = '2.2.0';

    /** 插件资源根路径（相对 usr/plugins 的 URL） */
    private const ASSET_DIR = '/Live2DWidget/assets';

    /** 默认配置 */
    private static array $defaults = [
        'modelSource'      => 'local',
        'cdnPath'          => '',
        'tools'            => ['hitokoto', 'asteroids', 'switch-model', 'switch-texture', 'photo', 'info', 'quit'],
        'drag'             => '1',
        'showOnMobile'     => '0',
        'logLevel'         => 'warn',
        'customMouseover'  => '',
        'customClick'      => '',
        'openaiApiUrl'     => 'https://api.openai.com/v1/',
        'openaiApiKey'     => '',
        'openaiModel'      => 'gpt-4o-mini',
        'openaiTemperature'=> '0.7',
        'openaiVerifySsl'  => '1',
    ];

    /** 已注入标记，防止 header/footer 重复输出 */
    private static bool $injected = false;

    /**
     * 激活插件：注册前台 Hook 与 Action 路由
     */
    public static function activate()
    {
        \Typecho\Plugin::factory('Widget\Archive')->header = __CLASS__ . '::header';
        \Typecho\Plugin::factory('Widget\Archive')->footer = __CLASS__ . '::footer';
        Helper::addAction('live2d-tips', 'TypechoPlugin\Live2DWidget\Action');
        Helper::addAction('live2d-chat', 'TypechoPlugin\Live2DWidget\ChatAction');

        // 若从未配置过则预写默认配置，避免页面读取配置时抛出异常
        try {
            Helper::options()->plugin('Live2DWidget');
        } catch (\Exception $e) {
            Helper::configPlugin('Live2DWidget', self::$defaults);
        }
    }

    /**
     * 禁用插件：移除 Action 路由
     */
    public static function deactivate()
    {
        Helper::removeAction('live2d-tips');
        Helper::removeAction('live2d-chat');
    }

    /**
     * 获取插件配置面板
     *
     * @param Form $form 配置面板
     */
    public static function config(Form $form)
    {
        $modelSource = new Radio(
            'modelSource',
            [
                'local'  => _t('本地模型（插件自带的 22 / 33 看板娘）'),
                'remote' => _t('远程 Live2D API（需自建 fghrsh/live2d_api）'),
            ],
            'local',
            _t('模型来源'),
            _t('默认使用插件内置的本地模型，完全离线，无需外链。')
        );
        $form->addInput($modelSource);

        $cdnPath = new Text(
            'cdnPath',
            null,
            '',
            _t('远程 API 地址'),
            _t('选择“远程 Live2D API”时填写，例如 https://your-domain/live2d_api/')
        );
        $form->addInput($cdnPath);

        $tools = new Checkbox(
            'tools',
            [
                'hitokoto'       => _t('一言（对话）'),
                'asteroids'      => _t('飞机大战（小游戏）'),
                'switch-model'   => _t('切换模型'),
                'switch-texture' => _t('切换皮肤'),
                'photo'          => _t('拍照截图'),
                'info'           => _t('关于'),
                'quit'           => _t('隐藏看板娘'),
            ],
            self::$defaults['tools'],
            _t('工具栏按钮'),
            _t('看板娘右下角的功能按钮，可多选。')
        );
        $form->addInput($tools);

        $drag = new Radio(
            'drag',
            ['1' => _t('开启'), '0' => _t('关闭')],
            '1',
            _t('支持拖拽'),
            _t('是否允许用鼠标拖拽移动看板娘。')
        );
        $form->addInput($drag);

        $mobile = new Radio(
            'showOnMobile',
            ['1' => _t('显示'), '0' => _t('隐藏')],
            '0',
            _t('移动端显示'),
            _t('屏幕宽度小于 768px 时是否显示看板娘，默认隐藏。')
        );
        $form->addInput($mobile);

        $logLevel = new Select(
            'logLevel',
            ['error' => 'error', 'warn' => 'warn', 'info' => 'info', 'trace' => 'trace'],
            'warn',
            _t('日志级别'),
            _t('浏览器控制台的输出级别，默认 warn。')
        );
        $form->addInput($logLevel);

        $mouseover = new Textarea(
            'customMouseover',
            null,
            '',
            _t('自定义悬停提示（JSON）'),
            _t('可选。为适配当前主题，可填写 JSON 数组覆盖默认的“鼠标悬停提示”规则。')
                . '<br><pre>[{"selector":".your-menu a","text":["提示语1","提示语2"]}]</pre>'
        );
        $form->addInput($mouseover);

        $click = new Textarea(
            'customClick',
            null,
            '',
            _t('自定义点击提示（JSON）'),
            _t('可选。格式同上，覆盖默认的“鼠标点击提示”规则。')
        );
        $form->addInput($click);

        $openaiApiUrl = new Text(
            'openaiApiUrl',
            null,
            self::$defaults['openaiApiUrl'],
            _t('OpenAI API 地址'),
            _t('例如 https://api.openai.com/v1/，需以 / 结尾或至少包含 /v1')
        );
        $form->addInput($openaiApiUrl);

        $openaiApiKey = new Text(
            'openaiApiKey',
            null,
            self::$defaults['openaiApiKey'],
            _t('OpenAI API Key'),
            _t('服务端代理调用，不会暴露给浏览器。')
        );
        $form->addInput($openaiApiKey);

        $openaiModel = new Text(
            'openaiModel',
            null,
            self::$defaults['openaiModel'],
            _t('OpenAI 模型'),
            _t('例如 gpt-4o-mini、gpt-3.5-turbo')
        );
        $form->addInput($openaiModel);

        $openaiTemperature = new Text(
            'openaiTemperature',
            null,
            self::$defaults['openaiTemperature'],
            _t('对话温度（temperature）'),
            _t('0 ~ 2 之间，数值越大回复越随机，默认 0.7')
        );
        $form->addInput($openaiTemperature);

        $openaiVerifySsl = new Radio(
            'openaiVerifySsl',
            ['1' => _t('验证（默认，安全）'), '0' => _t('不验证（自签名证书）')],
            '1',
            _t('API SSL 证书验证'),
            _t('若调用自建/本地 OpenAI 兼容 API 时提示 “self-signed certificate in certificate chain”，请选择“不验证”。')
        );
        $form->addInput($openaiVerifySsl);
    }

    /**
     * 个人用户的配置面板
     *
     * @param Form $form
     */
    public static function personalConfig(Form $form)
    {
    }

    /**
     * 头部 Hook：输出样式与引导脚本
     *
     * @param mixed $header
     * @param mixed $archive
     */
    public static function header($header, $archive)
    {
        self::inject();
    }

    /**
     * 底部 Hook：兜底注入（部分主题可能不调用 $this->header()）
     *
     * @param mixed $archive
     */
    public static function footer($archive)
    {
        self::inject();
    }

    /**
     * 读取插件配置，缺省值兜底
     *
     * @return array
     */
    public static function settings(): array
    {
        try {
            $config = Helper::options()->plugin('Live2DWidget');
            $result = [];
            foreach (self::$defaults as $key => $value) {
                $result[$key] = $config->{$key} ?? $value;
            }

            return $result;
        } catch (\Exception $e) {
            return self::$defaults;
        }
    }

    /**
     * 本地模型目录列表（顺序与 waifu-tips.json 中 models 一致）
     *
     * @return array
     */
    public static function modelDirs(): array
    {
        return ['22', '33'];
    }

    /**
     * 计算插件静态资源根 URL。
     *
     * 基于当前请求动态计算（rootUrl），而非数据库中的站点地址，
     * 因此本机开发 / 线上部署 / 更换域名时无需修改配置，兼容性更好。
     *
     * @return string 形如 https://example.com/usr/plugins/Live2DWidget/assets
     */
    public static function baseUrl(): string
    {
        return \Typecho\Common::url(__TYPECHO_PLUGIN_DIR__, Helper::options()->rootUrl) . self::ASSET_DIR;
    }

    /**
     * 注入 CSS 与引导脚本（保证仅注入一次）
     */
    private static function inject(): void
    {
        if (self::$injected) {
            return;
        }
        self::$injected = true;

        $options = Helper::options();
        $config = self::settings();

        $baseUrl = self::baseUrl();
        $tipsUrl = \Typecho\Common::url('action/live2d-tips', $options->index);
        $chatUrl = \Typecho\Common::url('action/live2d-chat', $options->index);

        echo '<link rel="stylesheet" href="' . $baseUrl . '/dist/waifu.css?v=' . self::VERSION . '">' . "\n";
        echo '<script>' . self::bootstrap($config, $baseUrl, $tipsUrl, $chatUrl) . '</script>' . "\n";
    }

    /**
     * 生成内联引导脚本（替代 autoload.js，动态注入资源路径与配置）
     *
     * @param array $config
     * @param string $baseUrl 插件静态资源根 URL（…/Live2DWidget/assets）
     * @param string $tipsUrl 动态配置 JSON 的地址（action/live2d-tips）
     * @param string $chatUrl 对话代理地址（action/live2d-chat）
     * @return string
     */
    private static function bootstrap(array $config, string $baseUrl, string $tipsUrl, string $chatUrl): string
    {
        $ver = self::VERSION;
        $toolsJson = json_encode($config['tools'] ?: [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $logLevelJson = json_encode($config['logLevel'] ?: 'warn');
        $drag = '1' === (string) $config['drag'] ? 'true' : 'false';
        $showOnMobile = '1' === (string) $config['showOnMobile'] ? 'true' : 'false';
        $cdnJson = 'remote' === $config['modelSource'] && !empty($config['cdnPath'])
            ? ', cdnPath: ' . json_encode($config['cdnPath'], JSON_UNESCAPED_SLASHES)
            : '';

        return <<<JS
(function () {
    // 移动端隐藏
    if ({$showOnMobile} === false && screen.width < 768) { return; }
    // 避免图片资源跨域问题
    var OriginalImage = window.Image;
    window.Image = function () {
        var img = new OriginalImage(arguments[0], arguments[1]);
        img.crossOrigin = 'anonymous';
        return img;
    };
    window.Image.prototype = OriginalImage.prototype;
    window.live2dChatConfig = {
        chatUrl: '{$chatUrl}',
        path: '{$baseUrl}/dist/',
        ver: '{$ver}'
    };
    var path = '{$baseUrl}/dist/';
    var tag = document.createElement('script');
    tag.type = 'module';
    tag.src = path + 'waifu-tips.js?v={$ver}';
    tag.onload = function () {
        window.initWidget({
            waifuPath: '{$tipsUrl}',
            cubism2Path: path + 'live2d.min.js?v={$ver}',
            cubism5Path: 'https://cubism.live2d.com/sdk-web/cubismcore/live2dcubismcore.min.js',
            tools: {$toolsJson},
            logLevel: {$logLevelJson},
            drag: {$drag}{$cdnJson}
        });
        var chatTag = document.createElement('script');
        chatTag.type = 'module';
        chatTag.src = path + 'live2d-chat.js?v={$ver}';
        document.head.appendChild(chatTag);
    };
    document.head.appendChild(tag);
})();
JS;
    }
}
