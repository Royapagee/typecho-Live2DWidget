# Live2D-Widget 看板娘 for Typecho

<img width="1600" height="687" alt="Live2DWidget-Advanced" src="https://github.com/user-attachments/assets/530202fc-1206-423b-8371-26ff1e890ffc" />


> **basic 分支 · 轻量版（v1.0.0）**

在任意 Typecho 主题右下角显示一个可交互的 Live2D 看板娘：换模型、换皮肤、一言、玩小游戏、拍照、拖拽……纯本地、离线可用，**无需任何外部 API**。

基于 [live2d-widget](https://github.com/stevenjoezhang/live2d-widget) 封装，通过 Typecho Hook 自动注入资源，**无需修改任何主题文件**，对任何主题开箱即用。

---

## 🧭 需要 AI 对话功能？请看 advanced 分支

本分支（basic）是**轻量稳定版**，看板娘的「一言」按钮只返回一句随机名言 / 吐槽，**不接入大模型，不需要申请任何 API Key**。

如果你希望**点击看板娘就能直接聊天**（大模型驱动、带角色扮演），请切换到 **advanced 分支**：

👉 **[advanced 分支](../../tree/advanced)（v2.2.0 · AI 对话版）**

| 下载 advanced | 方式 |
| --- | --- |
| 下载 ZIP | <https://github.com/Royapagee/typecho-Live2DWidget/archive/refs/heads/advanced.zip> |
| Git Clone | `git clone -b advanced https://github.com/Royapagee/typecho-Live2DWidget.git` |

两个分支的功能对比如下。

## 📊 分支功能对比

| 功能 | basic（本分支 · 轻量版 v1.0.0） | advanced（AI 对话版 v2.2.0） |
| --- | --- | --- |
| 插件版本 | v1.0.0 | v2.2.0 |
| 看板娘显示、换模型、换皮肤、拖拽 | ✅ | ✅ |
| 内置模型（22娘 / 33娘，38 套皮肤，离线） | ✅ | ✅ |
| 飞机大战 / 拍照截图 / 关于 / 隐藏 | ✅ | ✅ |
| 「一言」按钮 | 随机句子（hitokoto.cn） | **与看板娘 AI 对话** |
| 大模型对话 | ❌ | ✅ OpenAI 兼容接口 |
| 角色扮演（character.md 人设） | ❌ | ✅ |
| 对话历史（浏览器本地） | ❌ | ✅ |
| 自定义悬停 / 点击提示 | ✅ | ✅ |
| 远程模型库（live2d_api） | ✅ | ✅ |
| 需要外部 API | ❌ 零依赖 | 需配置 OpenAI 兼容接口 |
| 模型导入（新增本地模型） | ✅ | ✅ |

> 简单说：**basic = 纯看板娘（零配置，开箱即用）**；**advanced = 看板娘 + 可聊天**（多填一组 API 配置即可）。

## ✨ 特性

- 🎨 **主题无关**：通过 `Widget\Archive` 的 `header` / `footer` Hook 自动注入，任何主题都有效
- 🌐 **自适应域名**：所有资源 URL 基于当前请求动态计算，本机开发 / 线上部署 / 更换域名均无需修改配置
- 🧸 **双模型**：内置 Bilibili 站娘 22娘、33娘 两套 Cubism2 模型，共 **38 套皮肤**，全部本地化、离线可用
- 🎮 **工具栏**：一言（随机句子）、飞机大战、切换模型、切换皮肤、拍照截图、关于、隐藏看板娘
- 🖱️ **拖拽**：可自由拖动看板娘位置
- 📱 **移动端**：屏幕宽度 < 768px 时可按配置隐藏（默认隐藏）
- ✏️ **任意主题适配**：可自定义「悬停 / 点击提示」选择器规则，让提示语跟随你的主题元素
- 🌐 **远程模式**：可选接入自建 live2d_api，使用海量线上模型

## 📦 安装

1. 下载本分支源码并解压，将 `Live2DWidget` 目录复制到 `usr/plugins/` 下：

   ```
   usr/plugins/Live2DWidget/
   ├── Plugin.php          # 插件主体（Hook 注入 + 配置面板）
   ├── Action.php          # 动态生成模型 / 提示词配置（action/live2d-tips）
   ├── README.md
   └── assets/
       ├── dist/           # 前端资源（样式、脚本、提示词配置）
       ├── 22/             # 22娘模型
       └── 33/             # 33娘模型
   ```

2. 后台「控制台 → 插件」中启用 **Live2D-Widget**。
3. 清除浏览器缓存后刷新前台，右下角即可看到看板娘。

> 如果主题模板中已硬编码过旧的 live2d-widget（如 `<script src=".../autoload.js"></script>`），请删除该行，避免重复加载。

## ⚙️ 配置说明

| 配置项 | 说明 |
| --- | --- |
| 模型来源 | `本地模型`（默认，内置 22/33）/ `远程 Live2D API`（需自建 fghrsh/live2d_api） |
| 远程 API 地址 | 选择远程模式时填写，如 `https://your-domain/live2d_api/` |
| 工具栏按钮 | 多选，控制右下角显示哪些功能按钮 |
| 支持拖拽 | 是否允许鼠标拖拽移动看板娘 |
| 移动端显示 | 屏幕宽度 < 768px 时是否显示（默认隐藏） |
| 日志级别 | 浏览器控制台输出级别：error / warn / info / trace |
| 自定义悬停提示（JSON） | 覆盖默认的「鼠标悬停提示」规则，用于适配当前主题 |
| 自定义点击提示（JSON） | 覆盖默认的「鼠标点击提示」规则 |

## 📥 模型导入

插件支持三种模型来源，任选其一。

### 1. 使用内置模型（默认，无需任何操作）

开箱即用 22娘 / 33娘 两套模型，共 38 套皮肤，点击「切换模型」「切换皮肤」即可切换。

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

4. 刷新前台，点击「切换模型」即可看到新模型。

> - 每个 `model.*.json` 会被解析为一套皮肤；`model.default.json` 为默认皮肤，命名保持 `model.` 前缀即可。
> - 模型文件内的 `model`、`textures`、`motions` 路径均相对于该模型目录。
> - 本地模式下插件会自动生成模型列表（覆盖 `waifu-tips.json` 中的默认值），无需手动编辑该文件。

### 3. 使用远程模型库

1. 自建 [fghrsh/live2d_api](https://github.com/fghrsh/live2d_api) 或其他兼容服务；
2. 配置面板「模型来源」选择「远程 Live2D API」；
3. 填入远程 API 地址，如 `https://your-domain/live2d_api/`。

此时本地 22/33 模型不再使用，可享用海量线上模型。

## 🚀 插件使用方法

1. **下载**本分支源码：
   - GitHub：<https://github.com/Royapagee/typecho-Live2DWidget/archive/refs/heads/basic.zip>
   - 或 `git clone -b basic https://github.com/Royapagee/typecho-Live2DWidget.git`
2. **部署**：将 `Live2DWidget` 目录上传至 Typecho 站点的 `usr/plugins/` 下（目录名必须为 `Live2DWidget`）。
3. **启用**：后台「控制台 → 插件」→ 找到 **Live2D-Widget** → 启用。
4. **配置**（可选）：默认配置即可开箱即用；如需调整移动端显示、自定义提示语等，点击插件「设置」。
5. **查看效果**：清除浏览器缓存，刷新前台，右下角出现看板娘。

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

**提示语不随主题元素出现？**
内置选择器面向通用主题，请按上文「适配任意主题」配置自定义规则。

**换肤 / 换模型后刷新失效？**
切换记录保存在浏览器，换浏览器或清除缓存后会重置为默认。

**如何彻底隐藏看板娘？**
点击右下角「隐藏」按钮即可；需要重新显示时点击左下角的悬浮开关。

**如何让看板娘会聊天？**
basic 分支不包含对话功能，请切换到 [advanced 分支](../../tree/advanced) 使用 AI 对话。

## 📄 开源许可

本项目基于 [live2d-widget](https://github.com/stevenjoezhang/live2d-widget)（MIT License）二次封装，前端运行时、模型资源版权归原作者及其权利方所有。二次开发或分发请保留原项目版权声明。
