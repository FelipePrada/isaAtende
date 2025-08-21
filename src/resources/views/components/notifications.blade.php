<div
    x-data="{
        show: false,
        message: '',
        type: 'success',
        notify(msg, tipo = 'success') {
            this.message = msg;
            this.type = tipo;
            this.show = true;
            setTimeout(() => this.show = false, 5000);
        }
    }"
    x-init="
        setTimeout(() => {
            @if($errors->any())
                notify(@js($errors->first()), 'error');
            @elseif(session('success'))
                notify(@js(session('success')), 'success');
            @endif
        }, 100);

        window.addEventListener('notify', e => {
            notify(e.detail.message, e.detail.type);
        });
    "
    x-show="show"
    x-transition
    x-bind:class="type === 'success' ? 'bg-green-600' : 'bg-red-600'"
    class="fixed top-4 right-4 px-4 py-2 text-white rounded shadow-lg"
    style="z-index: 9999;"
>
    <span x-text="message"></span>
</div>
