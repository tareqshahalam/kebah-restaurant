<style>
    /* ---------- সাধারণ ---------- */
    body { font-size: 16px; }
    .fi-btn { border-radius: 14px !important; min-height: 44px; font-weight: 600; }
    .fi-input-wrp { border-radius: 12px !important; min-height: 46px; }
    .fi-input-wrp input, .fi-input-wrp textarea, .fi-input-wrp select { font-size: 16px !important; }
    .fi-section { border-radius: 20px !important; }
    .fi-sidebar-item-button { border-radius: 12px !important; padding-block: 10px !important; }

    /* ---------- স্বাগত কার্ড ---------- */
    .kb-welcome {
        background: linear-gradient(135deg, #1a0a05 0%, #3b0d0a 55%, #e2231a 140%);
        color: #fff3e0; border-radius: 24px; padding: 28px;
        box-shadow: 0 10px 30px rgba(226, 35, 26, .18);
    }
    .kb-welcome-head { display: flex; gap: 16px; align-items: center; }
    .kb-welcome h2 { font-size: 1.6rem; font-weight: 800; margin: 0; }
    .kb-welcome p { margin: 4px 0 0; opacity: .85; }
    .kb-wave { font-size: 2.6rem; display: inline-block; animation: kb-wave 2.2s ease-in-out infinite; transform-origin: 70% 70%; }
    @keyframes kb-wave { 0%,60%,100% { transform: rotate(0) } 10%,30% { transform: rotate(16deg) } 20%,40% { transform: rotate(-8deg) } }

    .kb-tiles { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; margin-top: 24px; }
    .kb-tile {
        display: flex; flex-direction: column; gap: 4px;
        background: rgba(255, 243, 224, .08); border: 1px solid rgba(247, 197, 69, .25);
        border-radius: 18px; padding: 18px; color: inherit; text-decoration: none;
        transition: transform .2s ease, background .2s ease, border-color .2s ease;
    }
    .kb-tile:hover, .kb-tile:active { transform: translateY(-3px); background: rgba(247, 197, 69, .14); border-color: #f7c548; }
    .kb-tile-icon { font-size: 1.8rem; }
    .kb-tile strong { font-size: 1.05rem; }
    .kb-tile small { opacity: .75; }
    .kb-tip { margin-top: 20px !important; font-size: .9rem; color: #f7c548; opacity: 1 !important; }

    /* ---------- ফোনের নিচের বার ---------- */
    .kb-bottom-nav { display: none; }
    @media (max-width: 1023px) {
        body { padding-bottom: 84px; }
        .kb-bottom-nav {
            display: flex; position: fixed; inset: auto 12px 12px 12px; z-index: 50;
            justify-content: space-around; align-items: center;
            background: #140806; border: 1px solid rgba(247, 197, 69, .3);
            border-radius: 22px; padding: 8px 6px; box-shadow: 0 8px 28px rgba(0, 0, 0, .35);
        }
        .kb-bottom-nav a, .kb-bottom-nav button {
            display: flex; flex-direction: column; align-items: center; gap: 2px;
            color: #fff3e0; text-decoration: none; background: none; border: 0;
            padding: 6px 12px; border-radius: 14px; font: inherit; cursor: pointer;
            transition: background .2s ease, transform .15s ease;
        }
        .kb-bottom-nav a:active, .kb-bottom-nav button:active { transform: scale(.92); }
        .kb-bottom-nav span { font-size: 1.35rem; line-height: 1; }
        .kb-bottom-nav small { font-size: .72rem; opacity: .85; }
        .kb-bottom-nav .is-active { background: #e2231a; }
        .kb-welcome { padding: 20px; }
        .kb-welcome h2 { font-size: 1.3rem; }
        .kb-tiles { grid-template-columns: 1fr 1fr; }
    }

    @media (prefers-reduced-motion: reduce) {
        .kb-wave { animation: none; }
        .kb-tile, .kb-bottom-nav a { transition: none; }
    }
    /* ---------- Floating Save button at bottom ---------- */
    .kb-save-bar {
        position: sticky; bottom: 16px; z-index: 20;
        display: flex; justify-content: flex-end;
    }
    .kb-save-bar .fi-btn { box-shadow: 0 10px 30px rgba(226, 35, 26, .35); }
    @media (max-width: 1023px) {
        .kb-save-bar { bottom: 96px; justify-content: stretch; }
        .kb-save-bar .fi-btn { width: 100%; }
    }
</style>
