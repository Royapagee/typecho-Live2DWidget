# Live2D-Widget 看板娘 for Typecho

<img width="1600" height="687" alt="Live2DWidget-Advanced" src="https://github.com/user-attachments/assets/c2733b48-4b0c-408d-81fa-bcb3d7e614f0" />

> **advanced 分支 · AI 对话版（v2.2.0）**

在任意 Typecho 主题右下角显示一个可交互的 Live2D 看板娘：**点击即可与看板娘聊天**，还能换模型、换皮肤、玩小游戏、拍照、拖拽……

基于 [live2d-widget](https://github.com/stevenjoezhang/live2d-widget) 封装，通过 Typecho Hook 自动注入资源，**无需修改任何主题文件**，对任何主题开箱即用。

---

## 🧭 分支说明

本仓库提供两个分支，满足不同需求：

- **advanced（本分支 · AI 对话版）**：在完整看板娘功能之上接入大模型对话，点击「一言」即可与看板娘聊天，支持角色扮演（22娘 / 33娘 各有独立人设）。
- **basic（轻量版）**：纯看板娘，零配置、零外部依赖，「一言」仅为随机句子。**不需要对话功能、希望开箱即用的，推荐使用 [basic 分支](../../tree/basic)。**

| 下载 advanced | 方式 |
| --- | --- |
| 下载 ZIP | <https://github.com/Royapagee/typecho-Live2DWidget/archive/refs/heads/advanced.zip> |
| Git Clone | `git clone -b advanced https://github.com/Royapagee/typecho-Live2DWidget.git` |

## 📊 分支功能对比

| 功能 | basic（轻量版 v1.0.0） | advanced（本分支 v2.2.0） |
|---|---|---|
| 看板娘显示、换模型、换皮肤、拖拽 | ✅ | ✅ |
| 内置模型（22娘 / 33娘，38 套皮肤） | ✅ | ✅ |
| 飞机大战 / 拍照截图 / 关于 / 隐藏 | ✅ | ✅ |
| 「一言」按钮 | 随机句子（hitokoto.cn） | **AI 对话** |
| 大模型对话 | ❌ | ✅ |
| 角色扮演（character.md 人设） | ❌ | ✅ |
| 对话历史（浏览器本地，最近 20 条） | ❌ | ✅ |
| 自定义悬停 / 点击提示 | ✅ | ✅ |
| 远程模型库（live2d_api） | ✅ | ✅ |
| 需要外部 API | 无 | OpenAI 兼容接口（服务端代理，Key 不外泄） |

> 对话功能需要一个 **OpenAI 兼容**的接口地址与 API Key（OpenAI 官方、国内大模型平台的兼容接口、自建 vLLM / Ollama 等均可）。

## ✨ 特性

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

## 💬 AI 对话功能

启用插件后，点击右下角的「一言」按钮即可打开对话面板，与当前看板娘聊天。

- **服务端代理**：对话请求由 `ChatAction.php` 在 Typecho 后台转发到 OpenAI 兼容 API，API Key 只存于服务端，不会出现在前端代码里。
- **角色扮演**：对话人设读取自对应模型目录下的 `character.md`（如 [assets/22/character.md](assets/22/character.md)、[assets/33/character.md](assets/33/character.md)），作为 system prompt 注入。切换模型后，看板娘会「变成」对应的角色。
- **历史记忆**：最近 20 条对话保存在浏览器本地，刷新页面后可继续。
- **界面风格**：聊天面板与插件提示框保持一致的半透明米色、边框、阴影与晃动动画，并会跟随看板娘一起拖拽移动。

> 远程模型模式下没有本地 `character.md`，对话会退化为普通模型回复。

## 📦 安装

1. 将 `Live2DWidget` 目录复制到 `usr/plugins/` 下：

   ```
   usr/plugins/Live2DWidget/
   ├── Plugin.php          # 插件主体（Hook 注入 + 配置面板）
   ├── Action.php          # 动态生成模型 / 提示词配置（action/live2d-tips）
   ├── ChatAction.php      # AI 对话代理（action/live2d-chat）
   ├── README.md
   └── assets/
       ├── dist/           # 前端资源（样式、脚本、对话组件）
       ├── 22/             # 22娘模型 + character.md 人设
       └── 33/             # 33娘模型 + character.md 人设
   ```

2. 后台「控制台 → 插件」中启用 **Live2D-Widget**。
3. 清除浏览器缓存后刷新前台，即可在右下角看到看板娘。

> 如果主题模板中已硬编码过旧的 live2d-widget（如 `<script src=".../autoload.js"></script>`），请删除该行，避免重复加载。

## ⚙️ 配置说明

| 配置项 | 说明 |
|---|---|
| 模型来源 | `本地模型`（默认，内置 22/33）/ `远程 Live2D API`（需自建 fghrsh/live2d_api） |
| 远程 API 地址 | 选择远程模式时填写，如 `https://your-domain/live2d_api/` |
| 工具栏按钮 | 多选，控制右下角显示哪些功能按钮 |
| 支持拖拽 | 是否允许鼠标拖拽移动看板娘 |
| 移动端显示 | 屏幕宽度 < 768px 时是否显示（默认隐藏） |
| 日志级别 | 浏览器控制台输出级别：error / warn / info / trace |
| 自定义悬停提示（JSON） | 覆盖默认的「鼠标悬停提示」规则，用于适配当前主题 |
| 自定义点击提示（JSON） | 覆盖默认的「鼠标点击提示」规则 |
| OpenAI API 地址 | OpenAI 兼容接口基础地址，如 `https://api.openai.com/v1/` |
| OpenAI API Key | 服务端代理调用，不会暴露给浏览器 |
| OpenAI 模型 | 如 `gpt-4o-mini`、`gpt-3.5-turbo`、`deepseek-chat` 等 |
| 对话温度（temperature） | 0 ~ 2，默认 0.7，越大回复越随机 |
| API SSL 证书验证 | 默认验证（安全）。若调用自建 / 本地 API 提示 `self-signed certificate`，选「不验证」 |

## 📥 模型导入

插件支持三种模型来源，任选其一。

### 1. 使用内置模型（默认，无需任何操作）

开箱即用 22娘 / 33娘 两套模型（各配 `character.md` 人设），共 38 套皮肤，点击「切换模型」「切换皮肤」即可切换。

### 2. 导入新的本地模型（Cubism2 格式）

1. 准备一个 Cubism2 格式的模型目录，至少包含：
   - `model.*.json` —— 模型配置（可多个，每个代表一套皮肤）
   - `*.moc` —— 模型网格文件
   - 贴图文件夹（如 `*.1024/` 或任意命名）
   - `motions/` —— 动作文件（可选）
2. 将整个目录放入插件的 `assets/` 下，例如 `assets/42/`
3. 打开 `Action.php`，在 `localModels()` 方法的目录数组中追加新目录名：

   ```php
   // 原为 ['22', '33']
   foreach (['22', '33', '42'] as $dir) {
   ```

4. 打开 `Plugin.php`，在 `modelDirs()` 中同步追加（顺序需与上方保持一致，用于对话人设索引）：

   ```php
   return ['22', '33', '42'];
   ```

5. **（可选但推荐）为人设对话创建人设文件**：在 `assets/42/` 下新建 `character.md`，描述该角色的性格、说话风格、行为特征、禁忌等，对话时会作为 system prompt 注入：

   ```markdown
   # 角色设定：XX
   你是……（性格、说话风格、行为特征、禁忌……）
   ```

6. 刷新前台，点击「切换模型」即可看到新模型；与该模型聊天时会自动套用其 `character.md` 人设。

> - 每个 `model.*.json` 会被解析为一套皮肤；`model.default.json` 为默认皮肤，命名保持 `model.` 前缀即可。
> - 模型文件内的 `model`、`textures`、`motions` 路径均相对于该模型目录。
> - 本地模式下插件会自动生成模型列表（覆盖 `waifu-tips.json` 中的默认值），无需手动编辑该文件。

### 3. 使用远程模型库

1. 自建 [fghrsh/live2d_api](https://github.com/fghrsh/live2d_api) 或其他兼容服务；
2. 配置面板「模型来源」选择「远程 Live2D API」；
3. 填入远程 API 地址，如 `https://your-domain/live2d_api/`。

此时本地 22/33 模型不再使用；因远程模型无本地 `character.md`，对话会退化为普通模型回复。

## 🚀 插件使用方法

1. **下载**本分支源码：
   - GitHub：<https://github.com/Royapagee/typecho-Live2DWidget/archive/refs/heads/advanced.zip>
   - 或 `git clone -b advanced https://github.com/Royapagee/typecho-Live2DWidget.git`
2. **部署**：将 `Live2DWidget` 目录上传至 Typecho 站点的 `usr/plugins/` 下（目录名必须为 `Live2DWidget`）。
3. **启用**：后台「控制台 → 插件」→ 找到 **Live2D-Widget** → 启用。
4. **配置对话**（开启 AI 对话必需）：在插件「设置」中填写 **OpenAI API 地址**、**API Key**、**模型** 三项（如 `https://api.openai.com/v1/` + 官方 Key + `gpt-4o-mini`；国内用户可用 DeepSeek / 通义 / 智谱等兼容接口）；可调整「对话温度」；调用自建 / 本地 API 若提示证书错误，将「API SSL 证书验证」设为「不验证」。
5. **查看效果**：清除浏览器缓存，刷新前台，点击右下角「一言」即可与看板娘聊天。

## 🎯 适配任意主题（重要）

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

## ❓ 常见问题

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

**不需要对话功能，只要一个轻量看板娘？**
请切换到 [basic 分支](../../tree/basic)，纯本地、零配置、零外部依赖。

## 📄 开源许可

本项目基于 [live2d-widget](https://github.com/stevenjoezhang/live2d-widget)（MIT License）二次封装，前端运行时、模型资源版权归原作者及其权利方所有。二次开发或分发请保留原项目版权声明。
