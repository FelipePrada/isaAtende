<section>
    <header>
        <h2 class="text-lg font-medium text-terracota-800">
            {{ __('Foto de Perfil') }}
        </h2>

        <p class="mt-1 text-sm text-terracota-600">
            {{ __("Visualize/atualize a foto do seu perfil.") }}
        </p>
    </header>

    <div class="flex justify-center mt-10">
        <div style="width: 250px; height: 250px; position: relative; border: 2px solid #f59e0b; border-radius: 50%; overflow: hidden;">
            <img
                id="profile-img"
                src="{{ Auth::user()->image_path ? asset('storage/' . Auth::user()->image_path) : asset('img/default-user.png') }}"
                alt="{{ Auth::user()->name }}"
                style="width: 100%; height: 100%; object-fit: cover; display: block;"
            >
        </div>
    </div>

    <!-- Formulário de upload da imagem -->
    <form method="post" action="{{ route('profile.picture.update') }}" enctype="multipart/form-data" class="space-y-6" id="profile-picture-form">
        @csrf
        @method('patch')

        <!-- Campo de upload -->
        <div>
            <x-input-label for="image" :value="__('Alterar foto do perfil')" class="text-terracota-600" />
            <input id="image" type="file" name="image" accept="image/*"
                class="block mt-1 w-full text-terracota-600 bg-terracota-200 border border-white/20 rounded-md shadow-sm" />
            <x-input-error :messages="$errors->get('image')" class="mt-2" />
        </div>

        <input type="hidden" name="cropped_image" id="cropped_image" />

        <!-- Botão salvar -->
        <div class="flex items-center gap-4">
            <x-primary-button type="submit">{{ __('Salvar') }}</x-primary-button>
        </form>
        
    <!-- Formulário separado para deletar -->
    <form method="POST" action="{{ route('profile.picture.destroy') }}" onsubmit="return confirm('Tem certeza que deseja deletar a imagem de perfil?')">
        @csrf
        @method('DELETE')
        <x-danger-button type="submit">{{ __('Deletar Imagem') }}</x-danger-button>
    </form>
    
    <!-- Mensagens de status -->
    @if (session('status') === 'profile-picture-updated')
    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
    class="text-sm text-green-600 mt-2">{{ __('Salvo.') }}</p>
    @endif
    
    @if (session('status') === 'profile-picture-deleted')
    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
    class="text-sm text-red-500 mt-2">{{ __('Imagem de perfil deletada com sucesso.') }}</p>
    @endif
    </div>
</section>

<!-- Import CropperJS -->
<link rel="stylesheet" href="{{ asset('assets/cropperjs/cropper.min.css') }}" />
<script src="{{ asset('assets/cropperjs/cropper.min.js') }}"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
$(function() {
    var image = document.getElementById('profile-img');
    var cropper;

    $("#image").on('change', function(e) {
        var files = e.target.files;
        if (files && files.length > 0) {
            var file = files[0];
            var reader = new FileReader();

            reader.onload = function(event) {
                if (cropper) {
                    cropper.destroy();
                }
                image.src = event.target.result;

                cropper = new Cropper(image, {
                    aspectRatio: 1, // quadrado
                    viewMode: 3,
                    autoCropArea: 1,
                    background: false,
                    guides: false,
                    center: true,
                    movable: true,
                    zoomable: true,
                    rotatable: false,
                    scalable: false,
                    cropBoxResizable: true,
                    dragMode: 'move',
                    ready() {
                        // Ajustar cropBox para o tamanho da imagem
                        const containerData = cropper.getContainerData();
                        const cropBoxSize = Math.min(containerData.width, containerData.height);
                        cropper.setCropBoxData({
                            width: cropBoxSize,
                            height: cropBoxSize,
                        });
                    }
                });
            };
            reader.readAsDataURL(file);
        }
    });

    $("#profile-picture-form").on('submit', function(e) {
        if (cropper) {
            e.preventDefault(); // previne envio antes de preparar cropped_image

            var canvas = cropper.getCroppedCanvas({
                width: 500,
                height: 500,
                imageSmoothingQuality: 'high'
            });

            var croppedDataUrl = canvas.toDataURL('image/png');
            $("#cropped_image").val(croppedDataUrl);

            this.submit();
        }
    });
});
</script>
