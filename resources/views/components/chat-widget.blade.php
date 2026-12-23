@php
    $greetings = [
        ['Hey hungry human! 👋', "I'm Kebah AI, basically a kebab expert who never gets full. Ask me about prices, offers or where to find us. English, বাংলা or Banglish, all welcome!"],
        ['Assalamu alaikum! 🔥', "I'm Kebah AI. My job? Making your stomach happy and your wallet calm. Ask me anything about our menu!"],
        ["Psst… you look hungry 👀", "I'm Kebah AI. I know every skewer, every price and every offer. Try me, in English, বাংলা or Banglish!"],
        ['Welcome to the grill zone! 🍢', "I'm Kebah AI. I can't cook, but I can tell you exactly what to eat. Ask away!"],
        ["Pet e ki ichhe kortese? 😋", "I'm Kebah AI! Tell me what you're craving and I'll find it on our menu. English, বাংলা, Banglish, sob chole!"],
        ['Hi there, foodie! 🔥', "I'm Kebah AI. Warning: talking to me may cause sudden kebab cravings. Ask about our menu, offers or location!"],
    ];
    $greetIndex = array_rand($greetings);
    [$greetTitle, $greetText] = $greetings[$greetIndex];
@endphp

<button type="button" class="chat-fab" data-chat-open
        aria-label="Chat with Kebah AI" aria-controls="chat-panel" aria-expanded="false">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>
        <path d="M8.5 12h.01M12 12h.01M15.5 12h.01"/>
    </svg>
    <span class="chat-fab-label">Kebah AI</span>
</button>

<section id="chat-panel" class="chat" data-endpoint="{{ route('chat') }}"
         data-greetings="{{ json_encode($greetings) }}" data-greet-index="{{ $greetIndex }}"
         aria-label="Kebah AI chat" aria-hidden="true" inert>
    <header class="chat-head">
        <span class="chat-avatar"><img src="/images/logo-icon.png" alt="" width="40" height="40"></span>
        <div>
            <strong>Kebah AI</strong>
            <small><span class="chat-online"></span> Online · replies instantly</small>
        </div>
        <button type="button" class="chat-close" data-chat-close aria-label="Close chat">✕</button>
    </header>

    <div class="chat-log" data-chat-log data-lenis-prevent aria-live="polite">
        <div class="msg-row bot">
            <span class="msg-avatar"><img src="/images/logo-icon.png" alt="" width="22" height="22"></span>
            <div class="msg msg-bot">
                <p class="msg-title">{{ $greetTitle }}</p>
                <p>{{ $greetText }}</p>
            </div>
        </div>
    </div>

    <div class="chat-suggest" data-chat-suggest>
        <button type="button">What should I eat? 🤤</button>
        <button type="button">Eid offer ache? 🎉</button>
        <button type="button">Apnara kothay? 📍</button>
        <button type="button">Tell me a joke 😄</button>
    </div>

    <form class="chat-form" data-chat-form>
        <input type="text" name="q" maxlength="500" autocomplete="off"
               placeholder="Ask Kebah AI..." aria-label="Your message" required>
        <button type="submit" aria-label="Send">➤</button>
    </form>
</section>
