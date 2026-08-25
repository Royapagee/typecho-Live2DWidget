# Live2D-Widget 看板娘 for Typecho

在任意 Typecho 主题右下角显示一只可交互的 Live2D 看板娘：可以聊天、换模型、换皮肤、玩小游戏、拍照、拖拽……

基于 [live2d-widget](https://github.com/stevenjoezhang/live2d-widget) 封装，通过 Typecho Hook 自动注入资源，**无需修改任何主题文件**，对任何主题开箱即用。

## 特性

- 🎨 **主题无关**：通过 `Widget\Archive` 的 `header` / `footer` Hook 自动注入，任何主题都有效
- 🌐 **自适应域名**：所有资源 URL 基于当前请求动态计算，本机开发 / 线上部署 / 更换域名均无需修改配置
- 🧸 **双看板娘**：内置 Bilibili 站娘 22娘、33娘 两套 Cubism2 模型，共 **38 套皮肤**，全部本地化、离线可用
- 💬 **AI 对话**：点击「一言」按钮即可与看板娘聊天，服务端代理调用 OpenAI 兼容接口，API Key 不暴露
- 🎭 **角色扮演**：每个模型配有 `character.md` 人设文件，22娘 元气满满、33娘 冷静三无，切换模型即切换人设
- 🎮 **工具栏**：一言（对话）、飞机大战、切换模型、切换皮肤、拍照截图、关于、隐藏看板娘
- 🖱️ **拖拽**：可自由拖动看板娘，聊天面板会跟随小人一起移动
- 🫧 **毛玻璃 UI**：聊天面板与提示框保持同款半透明米色 + 晃动动画，视觉浑然一体
- 📱 **移动端**：可按配置隐藏（默认宽度 < 768px 时隐藏）
- ✏️ **任意主题适配**：可自定义「悬停 / 点击提示」选择器规则，让提示语跟随你的主题元素
- 🌐 **远程模式**：可选接入自建 live2d_api，使用海量线上模型

## 安装

1. 将 `Live2DWidget` 目录复制到 `usr/plugins/` 下：

   ```
   usr/plugins/Live2DWidget/
   ├── Plugin.php          # 插件主体（Hook 注入 + 配置面板）
   ├── Action.php          # 动态生成 waifu-tips.json（action/live2d-tips）
   ├── ChatAction.php      # AI 对话代理（action/live2d-chat）
   ├── README.md
   └── assets/
       ├── dist/           # 前端资源（样式、脚本、提示词配置）
       ├── 22/             # 22娘模型 + character.md 人设
       └── 33/             # 33娘模型 + character.md 人设
   ```

2. 后台「控制台 → 插件」中启用 **Live2D-Widget**。
3. 清除浏览器缓存后刷新前台，即可在右下角看到看板娘。

> 如果主题模板中已硬编码过旧的 live2d-widget（如 `<script src=".../autoload.js"></script>`），请删除该行，避免重复加载。

## 配置说明

| 配置项 | 说明 |
|---|---|
| 模型来源 | `本地模型`（默认，内置 22/33）/ `远程 Live2D API`（需自建 fghrsh/live2d_api） |
| 远程 API 地址 | 选择远程模式时填写，如 `https://your-domain/live2d_api/` |
| 工具栏按钮 | 多选，控制右下角显示哪些功能按钮 |
| 支持拖拽 | 是否允许鼠标拖拽移动看板娘 |
| 移动端显示 | 屏幕宽度 < 768px 时是否显示看板娘（默认隐藏） |
| 日志级别 | 浏览器控制台输出级别：error / warn / info / trace |
| 自定义悬停提示（JSON） | 覆盖默认的「鼠标悬停提示」规则，用于适配当前主题 |
| 自定义点击提示（JSON） | 覆盖默认的「鼠标点击提示」规则 |
| OpenAI API 地址 | OpenAI 兼容接口基础地址，如 `https://api.openai.com/v1/` |
| OpenAI API Key | 服务端代理调用，不会暴露给浏览器 |
| OpenAI 模型 | 如 `gpt-4o-mini`、`gpt-3.5-turbo` |
| 对话温度（temperature） | 0 ~ 2，默认 0.7，越大回复越随机 |
| API SSL 证书验证 | 默认验证（安全）。若调用自建 / 本地 API 提示 `self-signed certificate`，选「不验证」 |

## AI 对话功能

启用插件后，点击右下角的「一言」按钮即可打开对话面板，与当前看板娘聊天。

- **服务端代理**：对话请求由 `ChatAction.php` 在 Typecho 后台转发到 OpenAI 兼容 API，API Key 只存于服务端，不会出现在前端代码里。
- **角色扮演**：每个人的对话人设读取自对应模型目录下的 `character.md`（如 [assets/22/character.md](assets/22/character.md)、[assets/33/character.md](assets/33/character.md)），作为 system prompt 注入。切换模型后，看板娘会"变成"对应的角色。
- **历史记忆**：最近 20 条对话保存在浏览器本地，刷新页面后可继续。
- **界面风格**：聊天面板与插件提示框保持完全一致的半透明米色、边框、阴影与晃动动画，并会跟随看板娘一起拖拽移动（隐藏滚动条，暖焦糖色系，观感舒适）。

> 远程模型模式下没有本地 `character.md`，对话会退化为普通模型回复。

## 适配任意主题（重要）

内置的悬停 / 点击提示选择器面向通用主题。要让提示语跟随你的主题元素，请在配置面板的「自定义悬停提示」中填写符合当前主题的 JSON 数组：

```json
[
  {
    "selector": ".site-nav a",
    "text": ["快看看这里都有什么呢？"]
  },
  {
    "selector": ".widget-title",
    "text": ["这是侧边栏的小标题～"]
  }
]
```

- `selector`：CSS 选择器，鼠标移入该元素时触发提示
- `text`：提示文本数组，每次随机展示一条；文本中的 `{text}` 会被替换为当前元素的文字

「自定义点击提示」格式相同，触发方式为鼠标点击。

**如何找到主题元素的选择器？** 在浏览器中右键目标元素 →「检查」，复制其 class，如 `<a class="menu-item-home">` 对应选择器 `.menu-item-home`；也可以使用组合选择器如 `.menu-item-home a`。

## 远程模型模式

选择「远程 Live2D API」并填入自建 [fghrsh/live2d_api](https://github.com/fghrsh/live2d_api) 的地址即可使用海量线上模型。此时本地 22/33 模型不再使用，AI 对话也不再注入本地 `character.md` 人设。

## 常见问题

**看板娘没有显示？**
1. 确认插件已启用；
2. 按 F12 打开控制台，查看是否有 `[Live2D Widget]` 报错；
3. 确认「移动端显示」已开启（手机 / 窄窗口访问时默认隐藏）；
4. 资源地址基于当前请求自动生成，若站点有反向代理，请确认 HTTPS 头正确传递。

**对话报「OpenAI 配置不完整」？**
在插件设置中完整填写 OpenAI API 地址、API Key 与模型三项；地址支持多种填法（带 `/v1`、不带 `/v1`、或直接填完整的 `chat/completions` 地址）。

**提示语不随主题元素出现？**
内置选择器面向通用主题，请按上文「适配任意主题」配置自定义规则。

**换肤 / 换模型后刷新失效？**
切换记录保存在浏览器，换浏览器或清除缓存后会重置为默认。

**如何彻底隐藏看板娘？**
点击右下角「隐藏」按钮即可；需要重新显示时点击左下角的悬浮开关。

## 开源许可

本项目基于 [live2d-widget](https://github.com/stevenjoezhang/live2d-widget)（MIT License）二次封装，前端运行时、模型资源版权归原作者及其权利方所有。二次开发或分发请保留原项目版权声明。
