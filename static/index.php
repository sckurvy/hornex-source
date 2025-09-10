<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Hornex.PRO</title>
	<meta name="viewport" content="user-scalable=no,width=device-width,height=device-height,initial-scale=1,shrink-to-fit=no,viewport-fit=cover,maximum-scale=1">
	<meta name="description" content="Fight mobs in an online multiplayer garden and collect petals.">
	<meta name="keywords" content="florr.io, florr, hornex, hornex.io, hornex.pro, florr2, io games, florr like game, survival io game, free games, online games, florr.io 2">
	<meta name="image" content="https://hornex.pro/cover.png">
	<meta property="og:type" content="website">
	<meta property="og:title" content="Hornex.PRO">
	<meta property="og:description" content="Fight mobs in an online multiplayer garden and collect petals.">
	<meta property="og:image" content="https://hornex.pro/cover.png">
	<meta property="og:url" content="https://hornex.pro">
	<meta name="twitter:title" content="Hornex.PRO">
	<meta name="twitter:description" content="Fight mobs in an online multiplayer garden and collect petals.">
	<meta name="twitter:image" content="https://hornex.pro/cover.png">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="msapplication-TileColor" content="#1ea761">
	<meta name="theme-color" content="#1ea761">
	<link rel="shortcut icon" href="favicon.png">
	<link rel="apple-touch-icon" sizes="48x48" href="icons/icon-48x48.png">
	<link rel="apple-touch-icon" sizes="72x72" href="icons/icon-72x72.png">
	<link rel="apple-touch-icon" sizes="96x96" href="icons/icon-96x96.png">
	<link rel="apple-touch-icon" sizes="144x144" href="icons/icon-144x144.png">
	<link rel="apple-touch-icon" sizes="192x192" href="icons/icon-192x192.png">
	<link rel="apple-touch-icon" sizes="256x256" href="icons/icon-256x256.png">
	<link rel="apple-touch-icon" sizes="512x512" href="icons/icon-512x512.png">
	<link rel="manifest" href="manifest.json">
	<style>::-webkit-scrollbar{width:5px}::-webkit-scrollbar-thumb{background:rgba(0,0,0,.15);border-radius:2px}::selection{color:#fff;background:rgba(0,0,0,.5)}*{-webkit-tap-highlight-color:transparent;outline:0;-webkit-user-select:none;user-select:none}body{margin:0;overflow:hidden;font-family:'Fredoka One';user-select:none;touch-action:none}body.change-font{font-family:Ubuntu}#canvas{position:fixed;left:0;top:0;width:100%;height:100%}[stroke]{--stroke-size:0.15em;position:relative;color:#fff}[stroke]:before{content:attr(stroke);-webkit-text-stroke:var(--stroke-size) #000}[stroke]:after{content:attr(stroke);color:inherit;position:absolute;left:0;top:0}.common,.hud,.tooltips{position:fixed;left:0;top:0;width:100%;height:100%;pointer-events:none}.common>*{pointer-events:all}.hud{opacity:.9}.scoreboard{position:absolute;right:15px;top:15px;display:grid;grid-auto-flow:row;place-items:center;font-size:11px}.scoreboard-title{font-size:17px;margin-bottom:8px}.scores{display:grid;grid-auto-flow:row;grid-gap:3px;min-width:160px}.scores .progress{overflow:hidden}.progress{--color:#3edd8b;background:#3b3b3b;width:160px;font-size:15px;height:1em;border-radius:.5em;border:.14em solid #3b3b3b;position:relative;box-sizing:border-box;display:grid;place-items:center;align-content:center}.bar{position:absolute;left:0;top:0;min-width:.85em;height:100%;width:100%;background:var(--color);border-radius:.5em}.progress span{font-size:.7em;margin-bottom:.1em}.player-count{margin-top:6px}.menu{position:fixed;left:0;top:0;width:100%;height:100%}.grid{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);margin-top:-65px;display:grid;place-items:center;grid-template-areas:'title title' 'nick-info .' 'nickname play' 'zones zones';opacity:0;transition:all .4s}.grid.show{opacity:1}.spawn-zones{grid-area:zones;display:flex;margin-top:4px}.spawn-zones .btn{margin-right:3px;font-size:10px;padding:3px 4px;border-width:2px}.spawn-zones .btn.active{border-color:#fff}.btn.off{cursor:unset;background:#aaa!important;pointer-events:all}.btn.off span{pointer-events:none}.spawn-zones .btn .tooltip{min-width:unset;margin-bottom:0;transform:translate(-50%,10px);bottom:unset;top:100%;z-index:99999999}.spawn-zones .btn:not(.off) .tooltip{display:none}.title{--stroke-size:0.1em;font-size:44px;margin-bottom:15px;grid-area:title}.nick-info{margin-bottom:3px;font-size:13px;grid-area:nick-info;margin-top:800px}.grid.show .nick-info{margin-top:0}.textbox{width:250px;border:3px solid #000;margin-right:6px;padding:2px;color:#000;font-size:20px;font-family:inherit;outline:0}.nickname{grid-area:nickname}.btn{font-size:13px;background-color:#aaa;padding:5px 10px;border:3px solid rgba(0,0,0,.3);border-radius:5px;cursor:pointer;position:relative;white-space:nowrap;display:grid;place-content:center;align-items:center;grid-auto-flow:column}.btn.active,.desktop .btn:not(:active):hover,.mobile .btn:active{background-image:linear-gradient(to bottom,hsla(0,0%,100%,.1) 50%,hsla(0,0%,100%,.1) 100%)}[data-icon]{font-size:40px;width:1em;height:1em;border-width:.075em;border-radius:.12em;padding:0}[data-icon] svg{width:.7em;height:.7em;fill:#fff}.play-btn{border-width:4px;border-radius:6px;font-size:16px;padding:4px 12px;background-color:#1dd129;grid-area:play}.btn-group{position:absolute;left:10px;bottom:10px;display:grid;grid-gap:5px;grid-auto-flow:row}.btn-group.top{bottom:unset;top:10px;grid-auto-flow:column}.btn-group.top .btn{font-size:30px}.discord-btn{background-color:#5865f2}.insta-btn{background-color:#ff3a4d}.connecting{--stroke-size:0.1em;position:absolute;left:50%;top:-200px;transform:translate(-50%,-100%);font-size:40px;opacity:0}.connecting.show{top:50%;opacity:1}.connecting,.nick-info{transition:all 1s cubic-bezier(.11,.69,.3,.98)}.score-overlay{position:fixed;left:0;top:0;width:100%;height:100%;display:grid;place-items:center;background:rgba(0,0,0,.4);animation:score-overlay .5s forwards}@keyframes score-overlay{from{opacity:0}to{opacity:1}}.score-area{display:grid;grid-auto-flow:row;place-items:center;font-size:12px;animation:score-area 1s forwards;position:relative}@keyframes score-area{from{transform:scale(0)}to{transform:scale(.9)}}.score-row{display:grid;grid-auto-flow:column;place-items:center;margin:15px 0;grid-gap:25px}.score-col{display:grid;grid-auto-flow:row;place-items:center;grid-gap:5px}.score-item{display:grid;grid-template-columns:80px 80px;justify-items:center;place-items:start;grid-gap:10px;white-space:nowrap}.score-item :nth-child(1){place-self:end;align-self:center;font-size:13px}.score-item :nth-child(2){font-size:16px}.killer{font-size:15px;margin-top:4px}.my-player{width:160px;height:160px;margin:-30px;border-radius:7px}.continue-btn{font-size:13px;padding:8px 20px;background-color:#ffd046}.btn.red{background-color:#f54949}.info{background:rgba(0,0,0,.4);border-radius:5px;padding:6px 8px;text-align:center;display:grid;place-items:center;grid-gap:3px}.info-title{font-size:14px;color:coral}.death-info{max-width:190px;margin-top:8px}.waveroom-info{position:absolute;right:100%;margin-right:20px;top:0;width:225px}.circle{position:fixed;left:50%;top:50%;transform:translate(-50%,-50%);width:max(140vw,140vh);height:max(140vw,140vh);border-radius:50%;font-size:0;box-shadow:inset 0 0 0 1em #000;transition:all .5s;pointer-events:none}.circle.show{font-size:max(70vw,70vh)}.loader{position:fixed;left:0;top:0;width:100%;height:100%;color:#fff;background:#222;font-size:70px;font-family:Arial;font-weight:bolder;display:grid;place-items:center;z-index:999}.dialog{position:absolute;width:360px;height:330px;background:#aaa;left:70px;bottom:10px;border:4px solid rgba(0,0,0,.2);border-radius:5px;transition:all .3s;display:flex;flex-direction:column;padding:6px;opacity:0;transform:translate(0,150%)}.dialog.top{top:50px;left:10px;bottom:unset;transform:translate(-150%,0)}.dialog.expand,.mobile .common>.dialog:not(.top):not(.builds){left:0;bottom:0;width:100%!important;height:100%!important;max-height:100%!important;box-sizing:border-box;border-radius:0}.dialog.top.expand{top:0}.dialog.show{opacity:1;transform:none}.dialog-header{font-size:16px;display:grid;place-items:center;margin-bottom:10px}.dialog .btn{border-width:2px;font-size:12px;padding:4px}.dialog-content{height:100%;overflow-y:auto;font-size:11px}.mob-gallery .dialog-content{overflow-y:auto;display:grid;grid-gap:5px;margin:auto;grid-template-columns:repeat(var(--num-tiers),1fr);place-content:start;padding-right:5px}.mob-gallery .dialog-content>.petal{overflow:hidden}.mob-gallery{width:unset;height:400px}.dialog-content .petal,.slot{font-size:42px}.slot{width:1em;height:1em;background:rgba(0,0,0,.2);border-radius:2px}.changelog,.changelog-btn{background:#9bb56b}.changelog.expand{background:#9bb56b80}.changelog{width:360px;height:270px}.dialog-content.empty{display:grid;place-content:center}.credits,.settings{height:auto}.credits{width:190px}.credits .dialog-content,.settings .dialog-content{display:grid;grid-auto-flow:row;grid-gap:3px}.credits .dialog-content>*{margin:0 auto;text-align:center}label{display:flex;align-items:center;cursor:pointer}.checkbox{width:20px;height:20px;background:#666;border:3px solid rgba(0,0,0,.2);border-radius:2px;appearance:none;-webkit-appearance:none;position:relative;margin-right:8px;cursor:pointer}.checkbox:after{content:' ';position:absolute;left:50%;top:50%;width:0;height:0;background:#ccc;transition:all .2s;transform:translate(-50%,-50%)}.checkbox:checked:after{width:100%;height:100%}.petal-rows{position:absolute;left:50%;bottom:25px;transform:translate(-50%,0);display:grid;grid-gap:6px;grid-auto-flow:row;place-items:center}.mobile .hud .petal-rows{left:80px;transform:none;place-items:start}.petals{position:relative;display:grid;grid-gap:6px;grid-auto-flow:column}.petal{position:relative;font-size:50px;width:1em;height:1em;box-shadow:inset 0 0 0 .06em rgba(0,0,0,.2);border-radius:.06em;background:#b4ff5d;cursor:pointer;transition:.5s font-size}.petal-bg{position:absolute;width:100%;height:100%;transform-origin:0 0;transform:translate(.06em,.06em) scale(.88)}.petal.empty{position:relative;background:#eee;cursor:default}.petals .petal{font-size:50px!important}.petals.small{grid-gap:5px}.petals.small .petal{font-size:40px!important}.petal-key{position:absolute;left:50%;top:100%;transform:translate(-50%,2px);font-size:9px}.petal-name{position:absolute;left:50%;bottom:13%;font-size:.16em;transform:translate(-50%,0);white-space:nowrap}.petals>.petal-key{top:50%;right:100%;left:unset;transform:translate(-5px,-50%)}.petal.picked{position:absolute!important;z-index:999}.hud .petal:not(.picked){top:0!important;left:0!important;pointer-events:all}.petal:not(.empty) *{pointer-events:none}.debug-info{position:absolute;right:4px;bottom:2px;font-size:9px;pointer-events:none}.mob-gallery,.mobs-btn{background-color:#dbd74b}.inventory,.inventory-btn{background-color:#5a9fdb}.inventory.expand{background:#5a9fdb70}.absorb,.absorb-btn{background-color:#895adb}.tooltip{position:absolute;left:50%;bottom:100%;transform:translate(-50%,-10px);padding:5px;background:rgba(0,0,0,.5);border-radius:5px;min-width:200px;max-width:400px;font-size:10px;pointer-events:none;z-index:999;opacity:0;transition:opacity .2s}.tooltip>:last-child{margin-bottom:0}.desktop :hover>.tooltip,.mobile :active>.tooltip{opacity:1}.tooltip-title{font-size:19px}.tooltip-subtitle{color:#b5f75e}.petal-reload{position:absolute;right:5px;top:7px}.tooltip-desc{margin:12px 0}.petal-info{display:grid;grid-auto-flow:column;place-content:start;grid-gap:4px}.petal-drop-row{margin:5px 0 0 5px}.petal-drop{font-size:36px;margin-bottom:10px;margin-right:8px;margin-left:0;margin-top:0;display:inline-block}.drop-rate{position:absolute;top:100%;left:50%;transform:translate(-50%,2px);font-size:.2em}.reload{font-size:1.5em;transform:rotate(90deg);display:grid;margin-top:-.23em}.alert{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%) scale(.9);display:grid;place-items:center;grid-gap:5px}.alert-title{--stroke-size:0.1em;font-size:42px;white-space:nowrap}.alert-info{font-size:15px}.reload-btn{background-color:#ff685b;margin-top:30px;font-size:16px;padding:7px 14px}.reload-timer{margin-top:2px;font-size:12px}.petal-count{position:absolute;left:85%;top:8%;font-size:.26em;transform:translate(-50%,-50%) rotate(35deg)}.petal-count.small{font-size:.2em}.inventory{width:290px;max-height:450px;height:unset}.inventory .dialog-content{display:flex;flex-direction:column;align-items:center;margin-top:5px}.inventory-petals{margin-top:20px;text-align:center}.mobile .inventory-petals{max-width:500px}.inventory-petals .petal{display:inline-block;margin:0 10px 10px 0;font-size:44px}.btn-group .tooltip{min-width:unset;left:100%;top:50%;bottom:unset;transform:translate(10px,-50%);font-size:11px}.btn-group.top .tooltip{left:50%;top:100%;bottom:unset;margin-top:8px;transform:translate(-50%,0)}.settings-btn .tooltip{left:0!important;transform:none!important}.close-btn,.expand-btn{position:absolute;right:5px;top:5px;background:#bb5455;font-size:14px!important;padding:2px!important;border-radius:5px!important}.expand-btn{right:31px;background:#da9b5b}.switch-btn{position:absolute;top:5px;right:31px;font-size:11px!important;padding:2px 7px!important;background:#da9b5b}.switched .switch-btn{background:#895adb}.switched .absorb,.switched .absorb-btn{background:#da9b5b}.close{position:relative;width:1em;height:1em;opacity:.6;cursor:pointer}.close:after,.close:before{content:' ';position:absolute;left:50%;top:50%;width:100%;height:22%;transform:translate(-50%,-50%) rotate(-45deg);background:#fff}.close:after{transform:translate(-50%,-50%) rotate(45deg)}.petal.spin{animation:spin-petal .3s forwards}@keyframes spin-petal{from{transform:rotate(-360deg) scale(0)}to{transform:rotate(0) scale(1)}}.absorb{height:460px;width:unset}.absorb .dialog-content{display:flex;flex-direction:column;align-items:center;height:92%;overflow-y:unset}.absorb-row{display:flex;flex-direction:row;justify-content:center;align-items:center;margin-top:25px;grid-gap:30px;position:relative}.box{position:relative;width:65px;height:65px;background:rgba(0,0,0,.2);outline:0 solid rgba(0,0,0,.2);transition:.2s outline,.2s border-radius}.absorb-petals-btn,.craft-btn,.gamble-petals-btn{background:#bb5559;padding:4px 8px!important}.gamble-petals-btn{background:#b743a8;margin-top:4px}.gamble-petals-btn .tooltip{min-width:unset;max-width:unset;bottom:unset;top:100%;transform:translate(-50%,5px)}.level-progress{width:80%;font-size:28px;margin:20px auto 15px auto;border-width:.1em}.level-progress span{font-size:10px}.level-progress .bar{background:#f5ff66}.next-level{position:absolute;bottom:100%;right:10px;margin-bottom:6px!important;font-size:9px!important}.xp{position:absolute;right:8px}.absorb-petals{flex:1;overflow-y:auto;margin-top:5px;display:grid;grid-gap:5px;grid-template-columns:repeat(var(--num-tiers),1fr);place-content:start;padding-right:15px;padding-left:5px;padding-top:10px}.absorb-rarity-btns{display:flex;grid-gap:5px;margin-left:-16px;margin-top:5px;justify-content:space-between;width:417px}.absorb-rarity-btns .btn{width:42px;height:16px;font-size:9px;padding:0}.absorb-petals .petal{font-size:42px}.absorb-petals .petal-count{z-index:1}.box .petal{margin-left:-.5em;margin-top:-.5em;transition:.2s all;font-size:65px}.box.expand{border-radius:50%;outline-width:25px}.box.expand .petal{font-size:40px}.btn.disabled{background:#aaa!important;pointer-events:none!important}.prediction{opacity:.2}.chat{position:absolute;left:75px;bottom:12px;display:flex;flex-direction:column-reverse;pointer-events:none}.mobile .chat{left:80px;bottom:130px}.chat-input{margin:0;font-size:10px!important;width:220px!important;border-radius:4px;border-width:0!important;padding:5px 7px!important;margin-top:6px;pointer-events:all;background:rgba(0,0,0,.4);margin-left:-2px;pointer-events:all}.chat-input:not(:focus),.chat-input:not(:focus)::placeholder{color:#fff}.chat-input:focus{box-shadow:inset 0 0 0 2px #000;background:#fff}.chat-content{display:grid;grid-gap:4px;grid-auto-flow:row;font-size:10px;overflow-y:hidden;max-height:80vh}.chat-item{display:grid;place-content:start;grid-auto-flow:column;grid-gap:4px;animation:chat-item .3s forwards;transform-origin:0 50%}@keyframes chat-item{from{transform:scale(0)}to{transform:scale(1)}}.chat-input.hide-chat:not(:focus)+.chat-content{display:none}.chat-input:focus+.chat-content{overflow-y:auto;pointer-events:all}.chat-input:focus+.chat-content>*{opacity:1!important}.chat-name{color:#777;max-width:180px;overflow:hidden;white-space:nowrap}.chat-cap{display:inline-flex;overflow:hidden;max-width:180px;white-space:nowrap}.joystick,.touch-btn{position:absolute;border-radius:50%;background:rgba(0,0,0,.5);pointer-events:all;width:130px;height:130px}.touch-btn{color:#ccc;font-size:30px;display:grid;place-content:center}.joystick{transform:translate(-50%,-50%)}.joystick-knob{position:absolute;left:50%;top:50%;height:16px;margin-top:-8px;border-radius:8px;background:#000;width:50%;opacity:.7;transform-origin:left center}.joystick-knob:after{content:' ';position:absolute;top:50%;left:100%;transform:translate(-50%,-50%);width:60px;height:60px;border-radius:50%;background:#000}.angry-btn{right:110px;bottom:135px;width:120px;height:120px}.sad-btn{width:75px;height:75px;right:50px;bottom:70px}.swap-btn{width:75px;height:75px;right:14px;bottom:157px}.desktop .touch-btn{display:none!important}.craft-btn{position:relative;background:#1edadd}.craft-rate{position:absolute;left:50%;top:100%;transform:translate(-50%,2px);font-size:10px}.craft .absorb-row{margin:25px 0}.container{position:relative;width:130px;height:110px;margin-right:10px}.container .slot{position:absolute;transform:translate(-50%,-50%);display:grid;place-content:center;transition:.1s transform,.1s opacity}.craft .petal.craft-disable,.craft.craft-disable .absorb-petals .petal:not(.craft-enable){filter:grayscale(1);pointer-events:none}.container>.petal{position:absolute!important;left:50%;top:50%;margin:-.5em 0 0 -.5em;font-size:52px;display:none}.container.show-petal .slot{transform:translate(-50%,-50%) scale(0);opacity:0;pointer-events:none}.container.show-petal>.petal{display:unset}.minimap{position:absolute;right:190px;top:15px;width:80px;height:80px;background:rgba(0,0,0,.15);border-radius:3px;transition:width .4s,height .4s;pointer-events:all;box-shadow:0 0 0 1px #333;image-rendering:pixelated;background-size:100% 100%}.minimap span{font-size:9px;opacity:0;transform:translate(-50%,-50%) scale(0);transition:all .3s}.minimap-dot{position:absolute;width:3px;height:3px;transform:translate(-50%,-50%);border-radius:50%;background:#fff;box-shadow:0 0 0 1px #222}.desktop .minimap:hover,.minimap.active,.mobile .minimap:active{width:180px;height:180px}.desktop .minimap:hover span,.minimap.active span,.mobile .minimap:active span{opacity:1;transform:translate(-50%,-50%) scale(1)}.minimap-cross{position:absolute;font-size:10px;transform:translate(-50%,-50%) rotate(45deg);opacity:1;color:#ef3333}.minimap-dot span{position:absolute;left:50%;bottom:0;transform-origin:50% 100%}.minimap-line{width:66.66%;height:1em;font-size:1px;background:#333;position:absolute;top:33.33%;left:0;transform:translate(0,-50%)}.minimap-line.vr{left:66.66%;width:1px;height:33.33%;transform:translate(-50%,-50%)}.minimap-line.bottom{top:66.66%;right:0;left:unset}.minimap-line.bottom.vr{right:66.66%}.zone{position:absolute;left:50%;top:20px;transform:translate(-50%,0);display:flex;align-items:center;flex-direction:column;font-size:12px}.zone-name{font-size:22px;margin-top:1px;margin-bottom:12px}.zone .progress{margin-bottom:7px;width:260px;font-size:24px;border-width:.1em;overflow:hidden}.zone .progress span{font-size:11px;margin-bottom:0}.zone-mobs{width:700px;text-align:center}.zone .petal{cursor:unset;margin:0 .12em .12em 0;border-radius:.1em;display:inline-block;font-size:36px}.grid .petal-rows{top:100%;margin-top:15px;bottom:unset}.clown{position:absolute;left:50%;bottom:10px;transform:translate(-50%,0);width:200px;height:50px}.stats,.stats-btn{background:#dd5c5c}.stats{width:320px;height:auto}.stats .dialog-content{text-align:center}.stat{background:rgba(0,0,0,.2);padding:4px 8px;border-radius:4px;border:2px solid rgba(0,0,0,.2);display:inline-flex;flex-direction:column;align-items:center;white-space:nowrap;margin:0 4px 4px 0}.stat-name{font-size:9px;color:#eee;margin-bottom:1px}.stat-value{font-size:12px}.flower-stats{position:absolute;left:6px;top:0;font-size:9px;background:rgba(0,0,0,.2);padding:6px;border-radius:0 0 5px 5px}.collected{position:absolute;right:10px;bottom:20px;background:rgba(0,0,0,.4);padding:6px;border-radius:5px;width:210px;text-align:center;animation:collected 1s forwards}@keyframes collected{from{transform:translate(120%,0)}to{transform:translate(0,0)}}.collected-title{font-size:15px;margin-top:3px;margin-bottom:8px;white-space:nowrap}.collected-petals{max-height:450px;overflow-y:auto}.collected-petals .petal{margin:2px 4px;font-size:40px;display:inline-block}.player-list,.player-list-btn{background:#48b138}.player-list.expand{background:#48b13870}.player-list{width:400px;height:400px}.dialog-content.table{display:grid;grid-template-columns:auto auto auto auto;align-content:start;grid-gap:5px;padding:5px;font-size:11px}.dialog-content.table>*{display:grid;place-content:center;text-align:center}.player-list-info{font-size:9px;margin:8px auto}.copy{cursor:pointer}.copy:active{background:rgba(0,0,0,.1);outline:4px solid rgba(0,0,0,.1)}.censor{position:absolute;left:5px;top:5px;font-size:11px}.censor-cb{width:18px;height:18px;margin-right:4px}.mobile .expand-btn{display:none}.log-line{width:100%;height:4px;border-radius:3px;background:rgba(0,0,0,.15);margin:10px 0;margin-top:13px}.log-title{font-size:13px}.log-content{margin:8px;font-size:10px}.changelog{height:auto;max-height:280px}.changelog .dialog-content{padding:5px}.username-area{margin:auto;font-size:10px;margin-top:2px}.username-row{display:flex;margin-top:3px}.username-input{font-size:10px;border-width:2px;width:150px;margin-right:4px}.claim-btn{font-size:10px!important;padding:2px 4px!important;background:#20e12d}.big-dialog{background:#00000080}.profile{animation:profile .3s forwards;z-index:9}@keyframes profile{from{transform:translate(0,100%);opacity:0}to{transform:none;opacity:1}}.big-dialog>.dialog-content{text-align:center}.big-dialog .dialog{position:relative;top:0;left:0;transform:none;opacity:1;display:inline-flex;margin:5px;max-height:360px}.profile .petal-rows{position:relative;left:0;top:0;margin:auto;margin-bottom:10px;transform:none}.lb-btn{background:#e9b626}.spinner-wrapper{display:grid;place-content:center;width:100%;height:100%}.spinner{width:60px;height:60px;border:8px solid transparent;border-top-color:hsla(0,0%,100%,.75);border-radius:50%;animation:spinner .5s linear infinite}@keyframes spinner{from{transform:rotate(0)}to{transform:rotate(360deg)}}.lb .dialog{width:unset;height:unset}.lb>.dialog-content{padding:0 100px}.lb .dialog-content .dialog-content{display:flex;flex-direction:column}.glb-item{display:flex;justify-content:space-between;padding:4px 8px;cursor:pointer;margin-bottom:2px;min-width:270px;border-radius:2px}.glb-item:not(:active):hover{background:rgba(0,0,0,.1)}.total-accounts{font-size:10px}.server-area{position:absolute;left:50%;top:8px;transform:translate(-50%,0);display:grid;place-items:center;grid-auto-columns:1fr;grid-gap:5px;font-size:13px}.server-area .full{grid-column:span 3}.mobile .server-area .full{grid-column:span 3}.server-area .btn{padding:0;height:38px;width:65px;display:grid;place-content:center;place-items:center;grid-auto-flow:row}.server-area .btn.active{border-color:#fff}.small{font-size:10px}.global-user-count{font-size:9px;margin-top:2px}.btn-group.right{left:unset;right:10px;align-items:center}.btn-group.right .btn{font-size:12px;padding:4px 8px;border-width:2px}.discord-area{display:flex;align-items:center}.discord-avatar{width:44px;height:44px;background:#000;border-radius:50%;margin:0 8px;background-size:100% 100%}.discord-user{font-size:15px}.login-btn{background:#7655fb}.logout-btn{background:#d1372c;font-size:11px!important;padding:3px 6px!important}.dc-group .tooltip{left:unset!important;right:-1px!important;transform:none!important}.export-btn .tooltip{right:-50px!important}.leave-btn{align-self:center;font-size:22px!important;background:#c53737;transform:translate(0,-600%);transition:.3s;border-width:2px;border-radius:5px}.leave-btn .close{font-size:.7em;opacity:.8}.leave-btn.show{transform:none}.rewards-btn{position:absolute;left:50%;top:100%;background:inherit;padding:1px 6px;padding-bottom:4px;border-radius:4px;border-top-left-radius:0;border-top-right-radius:0;transform:translate(-50%,0);white-space:nowrap;cursor:pointer;font-size:8px}.rewards{height:400px;background:#4867db}.rewards.expand{background:#4867db80}.btn-key{position:absolute;top:1px;right:2px;font-size:8px}.banned{position:absolute;left:5px;top:16px;transform:rotate(-20deg);background:#ff2828;padding:4px 8px;border-radius:4px}.warning{position:absolute;left:50%;bottom:150px;transform:translate(-50%,0) scale(0);opacity:0;pointer-events:none;padding:5px;border-radius:4px;background:rgba(0,0,0,.4);transition:.3s all;font-size:9px;width:240px;display:grid;grid-auto-flow:column;place-items:center;grid-gap:5px}.warning.show{opacity:1;transform:translate(-50%,0) scale(1,1)}.warning-title{color:#e74b4b;font-size:16px;margin-bottom:2px}.timer{width:28px;height:28px;border:5px solid #222;border-radius:50%;background-color:#222;background-image:conic-gradient(transparent var(--angle),#a83535 var(--angle))}.warning.top{top:160px;bottom:unset}.warning.center{bottom:unset;left:unset;top:50%;right:calc(50% + 80px);transform:translate(0,-50%) scale(0)}.warning.center.show{transform:translate(0,-50%) scale(1)}.promo{position:absolute;left:calc(50% + 270px);top:calc(50% - 100px);width:140px;height:140px;cursor:pointer;transform:translate(-50%,-50%)}.watch-ad{left:calc(50% - 270px);display:grid;place-content:center;text-align:center;font-size:17px}.watch-ad .rainbow-text{animation-duration:1s;pointer-events:none}.desktop .promo:hover:not(:active){box-shadow:0 0 0 1px #000,0 0 0 3px #d33,0 0 0 4px #222}.data{background:rgba(0,0,0,.3)}.data-top-area{position:absolute;top:10px;left:10px;display:grid;grid-gap:5px;font-size:11px}.data-title{font-size:30px;margin-bottom:3px}.data .dialog-header{margin-bottom:15px}.data .dialog-content,.data .dialog-header{font-size:12px;display:flex;align-items:center;flex-direction:column}.petal-container{text-align:center;margin-top:2px;margin-bottom:7px;max-width:900px}.petal-container .petal{display:inline-block;margin:5px;outline:3px solid rgba(0,0,0,.15)}.hide-all .ads,.hide-all .circle,.hide-all .common>:not(.no-hide),.hide-all .hud,.hide-all .menu,.hide-all .score-overlay{top:99999px;visibility:hidden;opacity:0;transition:none}.hide-all .game-stats{top:unset!important;opacity:unset!important;display:none}.username-link{color:#54fff1;cursor:pointer}.username-link:hover{color:#fff}.data .petal{font-size:50px}.data .petal-count{z-index:1}.shop,.shop-btn{background:#3edb65}.shop .dialog-content{display:grid;grid-template-columns:1fr 1fr;grid-template-rows:auto auto;grid-gap:5px}.shop-item,.shop-overlay{display:grid;grid-auto-flow:row;grid-gap:2px;place-content:center;justify-items:center;text-align:center;padding:5px}.shop-item{background:rgba(0,0,0,.1);border-radius:5px}.shop-title{font-size:15px}.buy-btn{margin-top:10px;background:#fcdf03}.cost{font-size:26px;margin-bottom:3px}.key-input{width:75%;font-size:11px;border-width:2px;margin-top:8px;margin-bottom:4px;margin-right:0}.shop{height:410px}.buy-btn,.dismiss-btn,.submit-btn{padding:4px 7px!important}.submit-btn{background-color:#fa53ff}.shop-overlay{position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);box-sizing:border-box}.shop-overlay .petal{font-size:60px;margin:15px 0}.rainbow-text{animation:text-rainbow infinite .5s}@keyframes text-rainbow{0%{color:#f87676}25%{color:#76f8aa}50%{color:#76aaf8}75%{color:#de76f8}100%{color:#f87676}}.bg-rainbow{animation:bg-rainbow infinite 1s}.zone-name.rainbow-text{animation-duration:1s}@keyframes bg-rainbow{0%{background-color:#f87676}25%{background-color:#76f8aa}50%{background-color:#76aaf8}75%{background-color:#de76f8}100%{background-color:#f87676}}.invalid{animation:invalid .3s}@keyframes invalid{0%,100%{background:#fff;transform:none}10%{background:#f87676}25%,75%{transform:translate(5px,0)}50%{transform:translate(-5px)}}.overlay-title{color:#ff6464;font-size:24px;margin-bottom:1px}.dismiss-btn{margin-top:15px;background:#ff6464}.link:hover:not(:active){color:#2bbdeb!important;cursor:pointer}.claimer{color:#ffe65d;font-size:16px;margin-bottom:4px}.hide-clown .clown,.hide-clown .clown-label{display:none}.id-group{position:absolute;top:100%;margin-top:5px;display:grid;grid-gap:3px;grid-auto-flow:column;right:0}.id-group .btn{font-size:10px!important;padding:3px 5px!important}.export-btn{background:#a9dd30}.import-btn{background:#d36935}.ads{position:absolute;left:0;top:0;width:100%;height:100%;pointer-events:none}.ads *{pointer-events:all}.ad-vr{position:absolute;left:10px;top:60px;transform-origin:0 0;transform:scale(.45)}.mobile .ad-vr{transform:scale(.45)}.ad-hr{position:absolute;bottom:10px;left:50%;transform-origin:50% 100%;transform:translate(-50%,0) scale(.5)}.mobile .ad-hr{transform:translate(-50%,0) scale(.4)}.ad-blocker{width:970px;height:220px;background:rgba(0,0,0,.3);font-size:22px;display:grid;place-content:center;place-items:center}.ad-blocker-title{color:#f44;font-size:40px;margin-bottom:10px}.watch-ad.loading{pointer-events:none;background:rgba(0,0,0,.2);border-radius:5px}.watch-ad.loading span{display:none}.watch-ad:not(.loading) .spinner{display:none}.video{--col:#000;--ocol:#333;position:absolute;top:unset;left:unset;right:10px;bottom:10px;width:auto;height:auto;padding:10px;display:grid;place-items:center;transform:unset;cursor:unset;padding-top:45px}.video>*{pointer-events:none}.tv-wrapper{transform-origin:50% 100%;transition:.5s all}.video:not(:hover) .tv-wrapper{margin:0 -25px;margin-top:-5px;transform:scale(.75)}.tv{position:relative;width:190px;height:100px;background:var(--col);box-shadow:0 0 0 4px var(--ocol);border-radius:10px;padding:12px;display:flex}.screen{width:100%;height:100%;box-shadow:0 0 0 3px var(--ocol);border-radius:13px;margin-right:12px;background:#111;display:grid;place-items:center;overflow:hidden;background-position:center;background-size:cover;pointer-events:all;cursor:pointer}.play-icon{font-size:30px;border-top:.5em solid transparent;border-bottom:.5em solid transparent;border-left:1em solid #fff;height:0;display:none;background:rgba(0,0,0,.5);box-shadow:0 0 0 200px rgba(0,0,0,.5)}.desktop .screen:hover:not(:active) .play-icon{display:unset}.tv-btns{display:flex;flex-direction:column;justify-content:space-around}.tv-btn{width:15px;height:16px;border-radius:6px;background:#3da741;box-shadow:inset 0 0 0 3px rgba(0,0,0,.3);pointer-events:all;cursor:pointer}.desktop .tv-btn:hover:not(:active),.mobile .tv-btn:active{box-shadow:inset 0 0 0 3px hsla(0,0%,100%,.3)}.tv-prev{background:#a73d3d}.arc{position:absolute;left:50%;top:0;border-radius:50%;width:50px;height:35px;transform:translate(-50%,-50%)}.antennae,.arc{box-shadow:0 0 0 3px var(--ocol);background:var(--col);z-index:-1}.antennae{position:absolute;left:50%;top:0;height:50px;width:4px;transform:translate(-50%,-100%) rotate(45deg);transform-origin:50% 100%;border-radius:5px}.antennae:first-child{transform:translate(-50%,-100%) rotate(-45deg)}.collected-rarities{position:absolute;left:50%;bottom:100%;background:inherit;border-radius:inherit;border-bottom-left-radius:0;border-bottom-right-radius:0;padding:4px 8px;padding-top:3px;display:grid;place-items:center;font-size:9px;transform:translate(-50%,0);white-space:nowrap;grid-template-columns:1fr 1fr;grid-column-gap:6px}.inventory-rarities,.lottery-rarities{display:grid;place-items:center;white-space:nowrap;grid-template-columns:1fr 1fr;grid-column-gap:6px;padding:5px;border-radius:7px;background:rgba(0,0,0,.2);font-size:10px}.lottery-rarities{border-top-left-radius:0;border-bottom-left-radius:0;transform:translateX(-6px)}.inventory-rarities{border-bottom-left-radius:0;border-bottom-right-radius:0;transform:translateY(6px);margin:auto}.shop-info{opacity:1!important;z-index:unset}.desktop .shop-btn:hover .shop-info,.mobile .shop-btn:active .shop-info{opacity:0!important}.anim-reverse{animation-direction:reverse}.shop-terms{grid-column:span 2;padding:0}.lottery,.lottery-btn{background:#c33cc5}.lottery.expand{background:#c33cc5a0}.lottery{width:500px;height:450px}.tabs{display:flex;width:100%}.tab{display:grid;place-content:center;padding:5px;width:100%;border-bottom:4px solid rgba(0,0,0,.1);font-size:13px;cursor:pointer}.desktop .tab:not(:active):hover,.mobile .tab:active,.tab.active{border-color:rgba(0,0,0,.2)}.lottery .dialog-header{display:unset}.dialog-title-wrapper{display:flex;place-content:center}.lottery .inventory-petals{margin:auto;margin-top:10px}.gamble-users{display:flex;flex-direction:column;grid-gap:2px}.gamble-user{padding:4px;display:flex;flex-direction:row;justify-content:space-between;cursor:pointer}.gamble-user:hover{background:rgba(0,0,0,.1)}.lottery-status{display:flex;justify-content:center;align-items:center;flex-direction:column;font-size:11px;padding-top:8px;flex:1}.lottery-status-area{display:flex;grid-gap:5px;align-items:center}.lottery-timer{font-size:16px;margin-bottom:5px;color:#f8fb61}.lottery-winner{font-size:16px;color:#8eff74;cursor:pointer}.lottery-winner:hover{color:#fff}.gamble-user.me>*{color:#fbe150}.msg-overlay{position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);pointer-events:all}.msg{position:absolute;left:50%;top:50%;width:90%;max-width:400px;transform:translate(-50%,-50%);padding:5px;border-radius:5px;background:rgba(0,0,0,.5);font-size:10px;animation:msg .5s forwards}@keyframes{from{opacity:0}to{opacity:1}}.msg-title{font-size:19px;margin-bottom:12px}.msg-footer{margin-top:13px;margin-bottom:7px}.msg-btn-row{grid-auto-flow:column;display:grid;grid-gap:5px}.yes-btn{background:#d2d549}.no-btn{background:#e73a3a}.builds-btn{position:absolute;left:100%;bottom:100%;transform:rotate(90deg);transform-origin:0 100%;margin-left:5px;pointer-events:all;padding:3px 6px;font-size:10px;background:#e97935}.builds{left:unset;right:0;bottom:0;height:100%;transform:translate(150%,0);box-sizing:border-box;background:#e97935bb;border-top-right-radius:0;border-bottom-right-radius:0;width:500px}.desktop .hud .petal-rows.right{left:0;transform:none;right:13px;place-items:end}.desktop .hud .petal-rows.right .builds-btn{transform:unset;left:unset;right:0;margin-left:0;margin-bottom:5px}.build{display:flex;flex-direction:column;align-items:center;margin-bottom:15px}.build .petal{font-size:35px!important;margin:3px;display:inline-block}.build-petals{text-align:center}.build-row{display:flex;grid-gap:4px}.build .btn{font-size:10px;padding:3px 5px}.build-save-btn{background:#46c746}.build-load-btn{background:#d14a81}.build-info{font-size:9px;display:flex;flex-direction:column;align-items:center;text-align:center;margin-bottom:10px}.off .gamble-prediction{display:none}.gamble-prediction{position:absolute;left:100%;top:50%;transform:translate(8px,-50%);font-size:10px}.ui-scale{grid-gap:5px;margin:auto}select{font-family:inherit;font-size:11px;padding:0;margin:0;width:95px;border:2px solid #000;border-radius:2px;background:hsla(0,0%,100%,.8)}select::-webkit-scrollbar-thumb{background:rgba(0,0,0,.4)}.data-top-area label{grid-gap:5px}.data-search-result{position:absolute;left:0;top:100%;margin-top:5px;display:flex;flex-direction:column;grid-gap:4px}.data-search-item{background:rgba(0,0,0,.4);padding:4px;display:flex;flex-direction:column;align-items:start;grid-gap:1px;border:3px solid rgba(0,0,0,.1);cursor:pointer}.data-search-item:hover{background:hsla(0,0%,100%,.4)}.data-search{font-size:inherit;width:100px;border-width:2px;margin:0}.data-top-area select{background:#fff;font-size:inherit}.clear-build-btn{position:absolute;left:5px;top:5px;background:#5a6dff;font-size:10px!important}.absorb-clear-btn{position:absolute;right:100%;top:50%;transform:translate(-6px,-50%);background:#d73030;font-size:10px!important;transition:.1s}.expand+.absorb-clear-btn{transform:translate(-30px,-50%)}.settings-items{text-align:center}.settings-items label{width:170px;display:inline-flex}.settings-btns{grid-gap:6px;display:flex;place-self:center;margin-top:4px}.settings-btns .btn{padding:4px 10px}.hide-zone-mobs .zone-mobs{display:none!important}.toast{position:absolute;left:50%;top:10px;padding:4px 6px;background:rgba(0,0,0,.3);border-radius:5px;font-size:11px;pointer-events:none}.hide-scoreboard .scoreboard{display:none}.hide-scoreboard .minimap{right:15px}.msg-warning{position:absolute;top:9px;right:35px;color:#fb2d2d;font-size:12px}.export-row{display:flex;grid-gap:5px;margin-top:15px;align-items:center}.export-row .textbox{font-size:13px;width:100%;flex:1;margin-right:0}.export-row .checkbox{margin:0}.export-row .btn{font-size:10px;padding:4px 6px}.btn.green{background:#37fd37}.btn.orange{background:#fd9130}.find-user{position:absolute;left:8px;top:8px;display:flex;grid-gap:5px}.find-user-input{margin:0;font-size:11px;width:140px}.find-user-btn{font-size:11px;padding:3px 8px!important}.game-stats,.game-stats-btn{background:#d420ff}.game-stats{width:250px;height:unset}.game-stats .dialog-content{display:flex;flex-direction:column;grid-gap:4px;align-items:center}.game-stats .dialog-content .btn{background:0 0;align-self:stretch}.game-stats .spinner-wrapper{width:200px;height:200px;margin:auto}.sandbox-btn{position:absolute;left:100%;top:50%;margin-left:3px;transform:translate(-50%,-50%) rotate(90deg) translateY(-50%)}.triep-btn{background:#f36363;position:absolute;right:100%;top:50%;margin-left:3px;transform:translate(-50%,-50%) rotate(-90deg) translateY(100%)}.rainbow-bg{animation:bg-rainbow infinite .5s}@keyframes bg-rainbow{0%{background-color:#f87676}25%{background-color:#76f8aa}50%{background-color:#76aaf8}75%{background-color:#de76f8}100%{background-color:#f87676}}</style>
	<link href="https://fonts.googleapis.com/css?family=Fredoka+One" rel="preload" as="style" type="text/css">
	<link href="https://fonts.googleapis.com/css?family=Fredoka+One" rel="stylesheet" type="text/css">

	<link href="https://fonts.googleapis.com/css?family=Ubuntu:700" rel="preload" as="style" type="text/css">
	<link href="https://fonts.googleapis.com/css?family=Ubuntu:700" rel="stylesheet" type="text/css">
	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-YEF7XWRCWL"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());

	  gtag('config', 'G-YEF7XWRCWL');
	</script>
	<script>
		window.aiptag = window.aiptag || {cmd: []};
		aiptag.cmd.display = aiptag.cmd.display || [];
		aiptag.cmd.player = aiptag.cmd.player || [];
		//CMP tool settings
		aiptag.cmp = {
			show: true,
			position: "centered",  //centered, bottom
			button: false,
			buttonText: "Privacy settings",
			buttonPosition: "bottom-left" //bottom-left, bottom-right, top-left, top-right
		}
		aiptag.cmd.player.push(function() {
			aiptag.adplayer = new aipPlayer({
				AD_WIDTH: 960,
				AD_HEIGHT: 540,
				AD_DISPLAY: 'center', //default, fullscreen, center, fill
				LOADING_TEXT: 'loading advertisement',
				PREROLL_ELEM: function(){return document.getElementById('preroll')},
				AIP_COMPLETE: function (state)  {
					/*******************
					 ***** WARNING *****
					 *******************
					 Please do not remove the PREROLL_ELEM
					 from the page, it will be hidden automaticly.
					*/
					
					//alert("Preroll Ad Completed: " + state);
					window.aip_complete(state);
				}
			});
		});

		function show_preroll() {
			//check if the adslib is loaded correctly or blocked by adblockers etc.
			if (typeof aiptag.adplayer !== 'undefined') {
				aiptag.cmd.player.push(function() { aiptag.adplayer.startPreRoll(); });
			} else {
				//Adlib didnt load this could be due to an adblocker, timeout etc.
				//Please add your script here that starts the content, this usually is the same script as added in AIP_COMPLETE.
				alert("Ad Could not be loaded, load your content here");
				aiptag.adplayer.aipConfig.AIP_COMPLETE();
			}
		}
	</script>
	<script async src="//api.adinplay.com/libs/aiptag/pub/AMF/hornex.pro/tag.min.js"></script>
</head>
<body class="hide-clown">
	<div id="preroll"></div>
	<canvas id="canvas"></canvas>
	<div class="hud">
		<div class="scoreboard">
			<div class="scoreboard-title" stroke="Scoreboard"></div>
			<div class="scores"></div>
			<div class="player-count" stroke="0 flowers, 0 users"></div>
			<div class="global-user-count" stroke="0 total users"></div>
		</div>
		

		<!-- <div class="zone">
			<div stroke="You are in"></div>
			<div class="zone-name" stroke="Common"></div>
			<div class="zone-mobs"></div>
		</div> -->

		<div class="minimap">
			<div class="minimap-line"></div>
			<div class="minimap-line bottom"></div>
			<div class="minimap-line vr"></div>
			<div class="minimap-line vr bottom"></div>
			<div class="minimap-dot">
				<span stroke="you"></span>
			</div>
			<div class="minimap-cross" stroke="✚"></div>
		</div>

		<div class="joystick move-js">
			<div class="joystick-knob"></div>
		</div>
		<div class="touch-btn angry-btn">A</div>
		<div class="touch-btn sad-btn">B</div>
		<div class="touch-btn swap-btn">R</div>
	</div>
	<div class="score-overlay">
		<div class="score-area">
			<span stroke="You were killed by:"></span>
			<span class="killer" stroke="An unknown sussy baka"></span>
			<div class="score-row">
				<div class="score-col">
					<div class="score-item">
						<span stroke="Max Score:"></span>
						<span class="max-score" stroke="0"></span>
					</div>
					<div class="score-item">
						<span stroke="Total Kills:"></span>
						<span class="total-kills" stroke="0"></span>
					</div>
					<div class="score-item">
						<span stroke="Time Alive:"></span>
						<span class="time-alive" stroke="0s"></span>
					</div>
					<div class="score-item">
						<span stroke="Petals Picked:"></span>
						<span class="petals-picked" stroke="0"></span>
					</div>
					<div class="score-item">
						<span stroke="Max Wave:"></span>
						<span class="max-wave" stroke="0"></span>
					</div>
				</div>
				<div class="score-col">
					<div class="my-player"></div>
				</div>
			</div>
			<div class="btn continue-btn">
				<span stroke="Continue"></span>
			</div>
			<div class="death-info info">
				<div stroke="You will respawn at next wave if the waves are still running."></div>
			</div>
			<div class="waveroom-info info">
				<div class="info-title" stroke="The Waverooms"></div>
				<div stroke="1. The loot you collect in Waveroom is not your final loot. You only get to keep a fraction of your total loot. The more petals you collect, the more chance you have of keeping it."></div>
				<div stroke="2. Your account is not saved in Waveroom. You can craft or absorb all your petals and then get them back when you leave."></div>
				<div stroke="3. All craft rates are 2x in Waveroom."></div>
			</div>
		</div>
		<div class="collected">
			<div class="collected-rarities"></div>
			<div class="collected-title">
				<span stroke="Collected this run"></span>
			</div>
			<div class="collected-petals"></div>
		</div>
	</div>
	<div class="menu">

		<div class="promo featured"></div>
		<div class="promo watch-ad">
			<span class="rainbow-text" stroke="WATCH AD FOR MORE PETAL DAMAGE!"></span>
			<div class="spinner"></div>
		</div>

		<div class="promo video">
			<div class="tv-wrapper">
				<div class="tv">
					<div class="antennae"></div>
					<div class="antennae"></div>
					<div class="arc"></div>
					<div class="screen">
						<div class="play-icon"></div>
					</div>
					<div class="tv-btns">
						<div class="tv-btn tv-prev"></div>
						<div class="tv-btn tv-next"></div>
					</div>
				</div>
			</div>
		</div>

		<div class="grid">
			<div class="title" stroke="hornex.pro"></div>
			<div class="nick-info" stroke="This sussy flower is called..."></div>
			<input class="textbox nickname" type="text" tabindex="-1">
			<div class="btn play-btn">
				<span stroke="Play"></span>
			</div>


			<div class="petal-rows">
				<div class="btn builds-btn">
					<span stroke="Builds"></span>
				</div>
				<div class="petals">
					<div class="petal-key" stroke="[R]"></div>
				</div>
				<div class="petals small"></div>
			</div>

			<div class="spawn-zones"></div>
		</div>

		<div class="btn-group top right dc-group">
			<div class="discord-area">
				<div class="discord-user" stroke="User"></div>
				<div class="discord-avatar"></div>	
				<div class="btn logout-btn">
					<span stroke="Logout"></span>
				</div>
			</div>
			<div class="btn login-btn">
				<span stroke="Sign in with Discord"></span>
				<div class="tooltip">
					<span stroke="Save your progress accross devices"></span>
				</div>
			</div>
			<div class="id-group">
				<div class="btn export-btn">
					<span stroke="Export"></span>
					<div class="tooltip">
						<span stroke="Export your account's password"></span>
					</div>
				</div>
				<div class="btn import-btn">
					<span stroke="Import"></span>
					<div class="tooltip">
						<span stroke="Import account by password"></span>
					</div>
				</div>
			</div>
		</div>

		<div class="server-area">
			<span class="full" stroke="Server"></span>
		</div>

		<div class="clown"></div>
		<div class="connecting" stroke="Connecting..."></div>
	</div>
	<div class="ads">
		<div class="ad-hr ad-blocker" style="display:none">
			<div class="ad-blocker-title" stroke="AD BLOCKER DETECTED!"></div>
			<div stroke="Please disable your AD blocker to support the game."></div>
			<div class="rainbow-text" stroke="Blocking ads reduces your crafting success rate by 10%."></div>
			<br>
			<div stroke="There are no video ads. Only banner ads. Allowing ads won't hurt anything."></div>
		</div>
		<div id="hornex-pro_970x250" class="ad-hr">
			<script type="text/javascript">
				aiptag.cmd.display.push(function() { aipDisplayTag.display('hornex-pro_970x250'); });
			</script>
		</div>
		<div id="hornex-pro_300x600" class="ad-vr">
			<script type="text/javascript">
				aiptag.cmd.display.push(function() { aipDisplayTag.display('hornex-pro_300x600'); });
			</script>
		</div>
	</div>
	<div class="common">
		<div class="chat">
			<input type="text" class="textbox chat-input" placeholder="Press [Enter] or click here to chat" tabindex="-1">
			<div class="chat-content"></div>
		</div>

		<div class="btn-group top">
			<div class="btn settings-btn" data-icon="gear">
				<div class="tooltip"><span stroke="Settings"></span></div>
			</div>
			<div class="btn changelog-btn" data-icon="scroll">
				<div class="tooltip"><span stroke="Changelog"></span></div>
			</div>
			<div class="btn stats-btn" data-icon="graph">
				<div class="tooltip"><span stroke="Your Stats"></span></div>
			</div>
			<div class="btn lb-btn" data-icon="trophy">
				<div class="tooltip"><span stroke="Global Leaderboard"></span></div>
			</div>
			<div class="btn game-stats-btn" data-icon="data">
				<div class="tooltip"><span stroke="Game Stats"></span></div>
			</div>
			<div class="btn insta-btn" data-icon="instagram">
				<div class="tooltip"><span stroke="Follow us on Instagram for good luck!"></span></div>
			</div>
			<div class="btn discord-btn" data-icon="discord">
				<div class="tooltip"><span stroke="Join our Discord community!"></span></div>
			</div>
			<div class="btn leave-btn" data-icon="none">
				<div class="close"></div>
				<div class="tooltip"><span stroke="Leave game"></span></div>
			</div>
		</div>

		<div class="btn-group">
			<div class="btn player-list-btn" data-icon="users">
				<div class="tooltip"><span stroke="Users"></span></div>
			</div>
			<div class="btn shop-btn" data-icon="shop">
				<div class="tooltip shop-info">
					<div class="rainbow-text" stroke="New Items!"></div>
				</div>
				<div class="tooltip"><span stroke="Shop"></span></div>
			</div>
			<div class="btn lottery-btn" data-icon="dice">
				<div class="tooltip"><span stroke="Lottery"></span></div>
			</div>
			<div class="btn inventory-btn" data-icon="bag">
				<div class="tooltip"><span stroke="Inventory"></span></div>
				<div class="btn-key" stroke="[X]"></div>
			</div>
			<div class="btn absorb-btn" data-icon="food">
				<div class="tooltip"><span stroke="Absorb"></span></div>
				<div class="btn-key" stroke="[C]"></div>
			</div>
			<div class="btn mobs-btn" data-icon="paw">
				<div class="tooltip"><span stroke="Mobs Gallery"></span></div>
				<div class="btn-key" stroke="[V]"></div>
			</div>
		</div>

		<div class="dialog top stats">
			<div class="dialog-header"><span stroke="Your Profile"></span></div>
			<div class="btn close-btn">
				<div class="close"></div>
			</div>
			<div class="dialog-content"></div>
			<div class="stat username-area">
				<span stroke="Pick a username for yourself!"></span>
				<div class="username-row">
					<input type="text" class="textbox username-input" placeholder="Enter username..." tabindex="-1">
					<div class="btn claim-btn">
						<span stroke="Claim"></span>
					</div>
				</div>
			</div>
		</div>

		<div class="dialog builds">
			<div class="dialog-header">
				<div stroke="Builds"></div>
				<div class="btn clear-build-btn">
					<span stroke="Clear Build"></span>
				</div>
			</div>
			<div class="build-info">
				<div stroke="Press L+NumberKey to load"></div>
				<div stroke="Press L+Shift+NumberKey to save"></div>
			</div>
			<div class="btn close-btn">
				<div class="close"></div>
			</div>
			<div class="dialog-content"></div>
		</div>

		<div class="dialog top game-stats">
			<div class="dialog-header"><span stroke="Game Stats"></span></div>
			<div class="btn close-btn">
				<div class="close"></div>
			</div>
			<div class="dialog-content">
				<div class="spinner-wrapper">
					<div class="spinner"></div>
				</div>
			</div>
		</div>

		<div class="dialog top changelog">
			<div class="dialog-header"><span stroke="Changelog"></span></div>
			<div class="btn expand-btn" data-icon="resize"></div>
			<div class="btn close-btn">
				<div class="close"></div>
			</div>
			<div class="dialog-content"></div>
		</div>
		<div class="dialog top settings">
			<div class="dialog-header"><span stroke="Settings"></span></div>
			<div class="btn close-btn">
				<div class="close"></div>
			</div>
			<div class="dialog-content">
				<label class="ui-scale">
					<span stroke="UI Scale:"></span>
					<select tabindex="-1"></select>
				</label>

				<div class="settings-items">
					<label>
						<input type="checkbox" class="checkbox keyboard-cb">
						<span stroke="[K] Keyboard Controls"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox helper-cb">
						<span stroke="Show Movement Helper"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox hitbox-cb">
						<span stroke="[F] Show Hitbox"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox grid-cb">
						<span stroke="[G] Show Grid"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox debug-cb">
						<span stroke="[L] Show Debug Info"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox fixed-name-cb">
						<span stroke="[U] Fixed Name Size"></span>
					</label>
					<label class="clown-label">
						<input type="checkbox" class="checkbox clown-cb">
						<span stroke="Show Clown"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox scale-cb">
						<span stroke="Min UI Scaling"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox shake-cb">
						<span stroke="Screen Shake"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox damage-cb">
						<span stroke="Show Damage"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox hide-chat-cb">
						<span stroke="Hide Chat"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox anti-spam-cb">
						<span stroke="Anti Chat Spam"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox low-quality-cb">
						<span stroke="Low Quality"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox right-align-petals-cb">
						<span stroke="Right Align Petals"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox show-population-cb">
						<span stroke="Show Population"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox show-bg-grid-cb">
						<span stroke="Show Background Grid"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox show-scoreboard-cb">
						<span stroke="Show Scoreboard"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox fixed-mob-health-cb">
						<span stroke="Fixed Mob Health Size"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox fixed-player-health-cb">
						<span stroke="Fixed Player Health Size"></span>
					</label>
					<label>
						<input type="checkbox" class="checkbox change-font-cb">
						<div style="text-align:left">
							<div stroke="Change Font"></div>
							<div stroke="(Reload for icons)"></div>
						</div>
					</label>
					<label>
						<input type="checkbox" class="checkbox show-health-cb">
						<span stroke="[Y] Show Health"></span>
					</label>
				</div>

				<div class="settings-btns">
					<div class="btn credits-btn">
						<span stroke="Credits"></span>
					</div>
					<div class="btn privacy-btn">
						<span stroke="Privacy Policy"></span>
					</div>
					<div class="btn terms-btn">
						<span stroke="Terms & Condition"></span>
					</div>
				</div>
			</div>
		</div>
		<div class="dialog top credits">
			<div class="dialog-header"><span stroke="Credits"></span></div>
			<div class="btn close-btn">
				<div class="close"></div>
			</div>
			<div class="dialog-content">
				<div stroke="A game by Zertalious"></div>
				<div></div>
				<div></div>
				<div stroke="Special thanks to:"></div>
				<div stroke="Beta Testers"></div>
				<div stroke="M28"></div>
				<div></div>
				<div stroke="Some icons were taken from svgrepo.com"></div>
			</div>
		</div>

		<div class="dialog player-list">
			<div class="dialog-header"><span stroke="Player List"></span></div>
			<div class="btn close-btn">
				<div class="close"></div>
			</div>
			<label class="censor">
				<input type="checkbox" class="checkbox censor-cb" checked="checked">
				<span stroke="Censor"></span>
			</label>
			<div class="btn expand-btn" data-icon="resize"></div>
			<div class="player-list-info" stroke="(click to copy fields)"></div>
			<div class="dialog-content table"></div>
		</div>

		<div class="dialog rewards">
			<div class="dialog-header"><span stroke="Level Rewards"></span></div>
			<div class="btn close-btn">
				<div class="close"></div>
			</div>
			<div class="btn expand-btn" data-icon="resize"></div>
			<div class="dialog-content table"></div>
		</div>

		<div class="dialog lottery">
			<div class="btn close-btn">
				<div class="close"></div>
			</div>
			<div class="btn expand-btn" data-icon="resize"></div>
			<div class="dialog-header">
				<div class="dialog-title-wrapper">
					<span stroke="Lottery"></span>
				</div>
				<div class="tabs">
					<div class="tab active">
						<span stroke="Petals"></span>
					</div>
					<div class="tab">
						<span stroke="Gamblers"></span>
					</div>
				</div>
			</div>
			<div class="dialog-content">
				<div class="inventory-petals">
					<span stroke="No petals in here yet."></span>
				</div>
				<div class="lottery-users"></div>
			</div>
			<div class="lottery-status-area">
				<div class="lottery-rarities" style="display:none"></div>
				<div class="lottery-status">
					<div stroke="A lucky participant gets all petals in:"></div>
					<div class="lottery-timer" stroke="0s"></div>

					<div stroke="Previous winner:"></div>
					<div class="lottery-winner" stroke="Zertalious"></div>
				</div>
			</div>
		</div>

		<div class="dialog mob-gallery">
			<div class="dialog-header"><span stroke="Mob Gallery"></span></div>
			<div class="btn close-btn">
				<div class="close"></div>
			</div>
			<div class="dialog-content"></div>
		</div>
		<div class="dialog shop">
			<div class="dialog-header"><span stroke="Shop"></span></div>
			<div class="dialog-content">
				<div class="shop-item">
					<div class="cost" stroke="$499.99"></div>
					<div class="shop-title rainbow-text anim-reverse" stroke="x1 Hyper Petal"></div>
					<div stroke="Get 1 random Hyper petal by purchasing a serial key!"></div>
					<div class="btn buy-btn hyper-buy">
						<span stroke="Purchase"></span>
					</div>
				</div>
				<div class="shop-item">
					<div class="shop-title" stroke="Already have?"></div>
					<div stroke="Enter key below and test your luck now!"></div>
					<input type="text" placeholder="Enter key..." class="textbox key-input" tabindex="-1">
					<div class="btn submit-btn">
						<span stroke="Submit"></span>
					</div>
				</div>
				<div class="shop-item">
					<div class="cost" stroke="$49.99"></div>
					<div class="shop-title rainbow-text" stroke="x1 Super Petal"></div>
					<div stroke="Get a random Super petal by purchasing a serial key!"></div>
					<div class="btn buy-btn super-buy">
						<span stroke="Purchase"></span>
					</div>
				</div>
				<div class="shop-item">
					<div class="cost" stroke="$19.99"></div>
					<div class="shop-title rainbow-text anim-reverse" stroke="x10 Ultra Petal"></div>
					<div stroke="Get 10 random Ultra petals by purchasing a serial key!"></div>
					<div class="btn buy-btn ultra-buy">
						<span stroke="Purchase"></span>
					</div>
				</div>
				<div class="shop-item shop-terms">
					<div class="shop-title" stroke="Terms:"></div>
					<div stroke="1. Asking for refund will lead to your account getting banned."></div>
					<div stroke="2. If you face any other issues, let us know in our Discord server."></div>
				</div>
				<div class="shop-overlay">
					<div class="btn dismiss-btn">
						<span stroke="Dismiss"></span>
					</div>
					<!-- <div class="spinner-wrapper">
						<div class="spinner"></div>
					</div>
					<div class="shop-title" stroke="CONGRATULATIONS!"></div>
					<div stroke="You have won a petal!"></div>
					<div class="petal spin"></div>
					<div stroke="(click to take in inventory)"></div> -->
				</div>
			</div>
			<div class="btn close-btn">
				<div class="close"></div>
			</div>
		</div>
		<div class="dialog inventory">
			<div class="dialog-header"><span stroke="Inventory"></span></div>
			<div class="btn expand-btn" data-icon="resize"></div>
			<div class="btn close-btn">
				<div class="close"></div>
			</div>
			<div class="dialog-content">
				<div stroke="Drag to equip petal"></div>
				<div class="inventory-petals"></div>
			</div>
			<div class="inventory-rarities"></div>
		</div>
		<div class="dialog absorb">
			<div class="btn close-btn">
				<div class="close"></div>
			</div>
			<div class="btn switch-btn">
				<div stroke="Switch"></div>
			</div>
			<div class="dialog-header"><span stroke="Absorb"></span></div>
			<div class="dialog-content">
				<div class="absorb-row">
					<div class="box"></div>
					<div class="btn absorb-clear-btn">
						<span stroke="Clear"></span>
					</div>
					<div>
						<div class="btn absorb-petals-btn">
							<span stroke="Absorb"></span>
						</div>
						<div class="btn gamble-petals-btn">
							<div class="tooltip"><span stroke="Proceed with caution. Very risky!"></span></div>
							<span stroke="Gamble"></span>
							<div class="gamble-prediction"></div>
						</div>
					</div>
				</div>
				<div class="flower-stats">
					<div class="rewards-btn">
						<span stroke="View Rewards"></span>
					</div>
				</div>
				<div class="progress level-progress">
					<div class="bar prediction"></div>
					<div class="bar main"></div>
					<span class="level" stroke="Level 100 - 20/10000 XP"></span>
					<span class="xp" stroke="+4.5m XP"></span>
					<span class="next-level" stroke="Next level: +1 SP" style="display:none"></span>
				</div>
				<div stroke="Eat petals to gain XP"></div>
				<div stroke="WARNING: Petals will be destroyed in the process"></div>
				<!-- <div class="absorb-row">
					<div class="container"></div>
					<div class="btn craft-btn">
						<span stroke="Craft"></span>
						<div class="craft-rate" stroke="?% success rate"></div>
					</div>
				</div>
				<div stroke="Combine 5 of the same petal to craft an upgrade"></div>
				<div stroke="Failure will destroy 1-4 petals"></div> -->
				<div class="absorb-petals"></div>
				<div class="absorb-rarity-btns"></div>
			</div>
		</div>

		<div class="dialog big-dialog expand lb">
			<div class="btn close-btn">
				<div class="close"></div>
			</div>
			<div class="find-user">
				<input type="text" tabindex="-1" placeholder="Enter Username..." class="textbox find-user-input">
				<div class="btn find-user-btn orange">
					<span stroke="Find"></span>
				</div>
			</div>
			<div class="dialog-header">
				<span stroke="Global Leaderboard"></span>
				<div class="total-accounts"></div>
			</div>
			<div class="dialog-content">
				<div class="spinner-wrapper">
					<div class="spinner"></div>
				</div>
			</div>
		</div>

		<div class="debug-info"></div>
	</div>
	<div class="tooltips"></div>
	<div class="circle"></div>
	<div class="loader">Loading...</div>
	<script>window.isDevelopmentMode=false;</script>
	<script type="module" onerror="alert('Failed to load game script file. Reload page to retry.');location.reload();" src="211a1f0e0915221053191d707b952119.js"></script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'97d0e31f98376818',t:'MTc1NzUyNzg3OQ=='};var a=document.createElement('script');a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>