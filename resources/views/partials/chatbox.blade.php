<div id="chatbox" class="chatbox"
     data-list="{{ $listUrl }}" data-send="{{ $sendUrl }}" data-delete="{{ $deleteUrl }}">
    <div class="messages"></div>
    <form class="composer">
        <textarea rows="2" maxlength="2000" placeholder="Type a message… (Enter to send, Shift+Enter for new line)" required></textarea>
        <button class="btn">Send</button>
    </form>
</div>
