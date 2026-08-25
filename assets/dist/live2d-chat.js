/**
 * Live2D 对话面板
 *
 * 将一言按钮替换为“打开对话”入口，向 action/live2d-chat 发送消息并展示回复。
 */
(function () {
    const cfg = window.live2dChatConfig || {};
    const chatUrl = cfg.chatUrl;
    const basePath = cfg.path || '';
    const LS_KEY = 'live2d_chat_messages';
    const LS_MODEL = 'live2d_chat_model';

    const state = {
        messages: [],
        currentModelId: null,
        isOpen: false,
        isLoading: false,
    };

    function init() {
        if (!chatUrl) {
            return;
        }
        injectStylesheet();
        injectModal();
        loadHistory();
        // 主入口：waifu-tips.js 的一言按钮点击后派发该事件
        window.addEventListener('live2d:open-chat', openChat);
        // 兜底：若加载的是旧的 waifu-tips.js（未派发事件），仍接管按钮点击
        bindHitokoto();
    }

    function injectStylesheet() {
        // waifu.css 已包含对话样式，这里仅作兜底；如果以后拆分为独立 CSS 可在此加载
    }

    function injectModal() {
        if (document.getElementById('live2d-chat-modal')) {
            return;
        }

        const html = `
<div id="live2d-chat-modal" class="live2d-chat-modal">
    <div class="live2d-chat-header">
        <span class="live2d-chat-title">和看板娘聊天</span>
        <button class="live2d-chat-close" title="关闭">×</button>
    </div>
    <div class="live2d-chat-body"></div>
    <div class="live2d-chat-footer">
        <input type="text" class="live2d-chat-input" placeholder="想对我说点什么？" autocomplete="off" maxlength="500">
        <button class="live2d-chat-send" title="发送">➤</button>
    </div>
</div>`;
        const wrapper = document.createElement('div');
        wrapper.innerHTML = html;
        const modal = wrapper.firstElementChild;

        const closeBtn = modal.querySelector('.live2d-chat-close');
        const sendBtn = modal.querySelector('.live2d-chat-send');
        const input = modal.querySelector('.live2d-chat-input');

        closeBtn.addEventListener('click', closeChat);
        sendBtn.addEventListener('click', sendMessage);
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });

        // 挂载到看板娘容器内，使其随小人拖拽一起移动
        mountToWaifu(modal);
    }

    function mountToWaifu(modal) {
        const tryMount = () => {
            const waifu = document.getElementById('waifu');
            if (waifu) {
                waifu.appendChild(modal);
                return true;
            }
            return false;
        };
        if (tryMount()) {
            return;
        }
        let attempts = 0;
        const timer = setInterval(() => {
            attempts += 1;
            if (tryMount() || attempts > 30) {
                clearInterval(timer);
                if (!modal.parentNode) {
                    document.body.appendChild(modal); // 兜底：看板娘未注入时挂到 body
                }
            }
        }, 200);
    }

    function getModal() {
        return document.getElementById('live2d-chat-modal');
    }

    function bindHitokoto() {
        const tryBind = () => {
            const btn = document.getElementById('waifu-tool-hitokoto');
            if (!btn) {
                return false;
            }
            // 复制并替换，移除原一言事件监听
            const clone = btn.cloneNode(true);
            btn.parentNode.replaceChild(clone, btn);
            clone.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                openChat();
            });
            clone.setAttribute('title', '和我聊天');
            return true;
        };

        if (tryBind()) {
            return;
        }

        let attempts = 0;
        const timer = setInterval(() => {
            attempts += 1;
            if (tryBind() || attempts > 30) {
                clearInterval(timer);
            }
        }, 200);
    }

    function openChat() {
        const modal = getModal();
        if (!modal) {
            return;
        }
        state.isOpen = true;
        modal.classList.add('live2d-chat-active');
        renderMessages();
        scrollToBottom();
        const input = modal.querySelector('.live2d-chat-input');
        if (input) {
            input.focus();
        }
    }

    function closeChat() {
        const modal = getModal();
        if (!modal) {
            return;
        }
        state.isOpen = false;
        modal.classList.remove('live2d-chat-active');
    }

    function getModelId() {
        const raw = localStorage.getItem('modelId');
        const id = parseInt(raw, 10);
        return isNaN(id) ? 0 : id;
    }

    function loadHistory() {
        try {
            const saved = localStorage.getItem(LS_KEY);
            const model = localStorage.getItem(LS_MODEL);
            if (saved) {
                state.messages = JSON.parse(saved) || [];
            }
            state.currentModelId = model !== null ? parseInt(model, 10) : null;
        } catch (e) {
            state.messages = [];
        }
    }

    function saveHistory() {
        try {
            localStorage.setItem(LS_KEY, JSON.stringify(state.messages.slice(-20)));
            localStorage.setItem(LS_MODEL, String(state.currentModelId));
        } catch (e) {
            // 忽略存储失败
        }
    }

    function appendMessage(role, content) {
        state.messages.push({ role, content });
        if (state.messages.length > 20) {
            state.messages = state.messages.slice(-20);
        }
        saveHistory();
        renderMessages();
        scrollToBottom();
    }

    function renderMessages() {
        const modal = getModal();
        if (!modal) {
            return;
        }
        const body = modal.querySelector('.live2d-chat-body');
        body.innerHTML = '';

        if (state.messages.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'live2d-chat-empty';
            empty.textContent = '点击一言按钮可以和我聊天哦～';
            body.appendChild(empty);
            return;
        }

        state.messages.forEach((msg) => {
            if (msg.role === 'system') {
                return;
            }
            const row = document.createElement('div');
            row.className = 'live2d-chat-row live2d-chat-' + msg.role;
            const bubble = document.createElement('div');
            bubble.className = 'live2d-chat-bubble';
            bubble.textContent = msg.content;
            row.appendChild(bubble);
            body.appendChild(row);
        });

        if (state.isLoading) {
            const row = document.createElement('div');
            row.className = 'live2d-chat-row live2d-chat-assistant live2d-chat-loading';
            const bubble = document.createElement('div');
            bubble.className = 'live2d-chat-bubble';
            bubble.textContent = '思考中…';
            row.appendChild(bubble);
            body.appendChild(row);
        }
    }

    function scrollToBottom() {
        const modal = getModal();
        if (!modal) {
            return;
        }
        const body = modal.querySelector('.live2d-chat-body');
        body.scrollTop = body.scrollHeight;
    }

    async function sendMessage() {
        const modal = getModal();
        const input = modal.querySelector('.live2d-chat-input');
        const text = input.value.trim();
        if (!text || state.isLoading) {
            return;
        }

        input.value = '';
        appendMessage('user', text);
        state.isLoading = true;
        renderMessages();
        scrollToBottom();

        const modelId = getModelId();
        state.currentModelId = modelId;
        saveHistory();

        try {
            const payload = {
                messages: state.messages.slice(-20).filter((m) => m.role !== 'system'),
                modelId: modelId,
            };
            const response = await fetch(chatUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            });
            const text = await response.text();
            let data = null;
            try {
                data = JSON.parse(text);
            } catch (e) {
                // 返回的不是 JSON（常见于 action 未注册，返回了 HTML 页面）
                appendMessage('assistant', '对话服务异常：接口返回的不是 JSON，请检查插件是否已重新启用（或 ChatAction.php 是否已部署）。');
                return;
            }
            if (data.error) {
                appendMessage('assistant', '出错啦：' + data.error);
            } else if (data.reply) {
                appendMessage('assistant', data.reply);
            } else {
                appendMessage('assistant', '没有收到回复，再试一次吧。');
            }
        } catch (err) {
            appendMessage('assistant', '网络开小差了：' + (err.message || '请求失败'));
        } finally {
            state.isLoading = false;
            renderMessages();
            scrollToBottom();
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
