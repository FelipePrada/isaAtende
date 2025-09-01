@props(['open' => false])
<link rel="stylesheet" href="{{ asset('assets/cropperjs/cropper.min.css') }}" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<x-modal name="openFormPostModal" :width="'full'" :maxWidth="'3xl'">
    <div x-data="postForm()" class="text-white">
        <h2 class="text-3xl font-bold mb-6 text-center" x-text="form.id ? 'Editar Post' : 'Criar Post'"></h2>

        <form :action="form.id ? '{{ url('posts') }}/' + form.id : '{{ route('posts.store') }}'"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            <template x-if="form.id">
                <input type="hidden" name="_method" value="PUT">
            </template>

            <div>
                <x-input-label for="content" :value="__('Conteúdo')" class="text-white text-lg" />
                <textarea
                    id="content"
                    name="content"
                    x-model="form.content"
                    class="block mt-2 w-full border-gray-300 bg-gray-900 border-gray-700 text-white rounded-md shadow-sm focus:border-terracota-500 focus:ring-terracota-500 p-3"
                    rows="4"></textarea>
                <x-input-error :messages="$errors->get('content')" class="mt-2" />
            </div>

            <div class="pb-4">
                <x-input-label for="media" :value="__('Imagens ou Vídeo')" class="text-white text-lg" />
                <input
                    id="media"
                    type="file"
                    name="media[]"
                    accept="image/*,video/*"
                    multiple
                    class="block mt-2 w-full text-white bg-gray-900 border border-gray-700 rounded-md shadow-sm p-3" />
                <x-input-error :messages="$errors->get('media')" class="mt-2" />
            </div>

            <div class="flex justify-center">
                <button
                    type="button"
                    id="clear-media"
                    class="hidden mt-2 mx-auto text-center inline-flex items-center px-2 py-1 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Limpar arquivos
                </button>
            </div>

            <div class="img-container hidden flex justify-center border border-gray-700 md:max-w-[400px] lg:max-w-[400px] max-w-[300px] aspect-square mx-auto relative">
                <div id="preview-counter" class="absolute bottom-2 left-1/2 -translate-x-1/2 bg-gray-800 bg-opacity-75 text-white text-sm px-3 py-1 rounded-full hidden z-[999]">
                    Imagem 1 de 1
                </div>
                <button type="button" id="prev-btn" class="absolute left-0 top-1/2 -translate-y-1/2 bg-gray-800 text-white w-10 h-10 rounded-full shadow-md hidden" style="z-index: 999;">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div id="loading-overlay">
                    Enviando...
                </div>
                <img class="rounded" id="profile-img" style="width: 100%; height: 100%; object-fit: contain; display: none;">
                <video controls class="rounded" id="profile-video" style="width: 100%; height: 100%; object-fit: contain; display: none;">
                    <source id="video-source">
                    Seu navegador não suporta o vídeo.
                </video>
                <button type="button" id="next-btn" class="absolute right-0 top-1/2 -translate-y-1/2 bg-gray-800 text-white w-10 h-10 rounded-full shadow-md hidden" style="z-index: 999;">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>

            <div class="flex items-center justify-end mt-6">
                <x-primary-button class="ml-4 px-6 py-3 text-lg">
                    <span x-text="form.id ? 'Atualizar' : 'Publicar'">></span>
                </x-primary-button>
            </div>
        </form>
    </div>
</x-modal>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="{{ asset('assets/cropperjs/cropper.min.js') }}"></script>

<script>
    function postForm() {
        return {
            form: {
                id: null,
                content: '',
                media: null
            },
            clearAll() {
                this.form.id = null;
                this.form.content = '';
                this.form.media = null;
                $('#clear-media').trigger('click');
            },
            init() {
                window.addEventListener('edit-post', (e) => {
                    const data = e.detail;
                    this.form.id = data.id;
                    this.form.content = data.content;
                    window.dispatchEvent(new CustomEvent('openFormPostModal'));
                });

                window.addEventListener('modal-closed', (e) => {
                    if (e.detail === 'openFormPostModal' && this.form.id) {
                        this.clearAll();
                    }
                });
            }
        };
    }

    $(function() {
        let image = $('#profile-img')[0];
        let video = $('#profile-video')[0];
        let videoSource = $('#video-source')[0];
        let cropper;
        let files = [];
        let fileDataUrls = []; // DataURL das imagens originais
        let cropStates = [];
        let currentIndex = 0;

        function updatePreview() {
            let file = files[currentIndex];
            if (!file) return;

            let fileType = file.type;

            $('#prev-btn').toggle(currentIndex > 0);
            $('#next-btn').toggle(currentIndex < files.length - 1);

            if (fileType.startsWith('image/')) {
                $("#profile-video").hide();
                $("#profile-img").hide();

                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }

                image.src = fileDataUrls[currentIndex];

                image.onload = () => {
                    cropper = new Cropper(image, {
                        aspectRatio: 1,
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
                            const containerData = cropper.getContainerData();
                            const cropBoxSize = Math.min(containerData.width, containerData.height);
                            cropper.setCropBoxData({
                                width: cropBoxSize,
                                height: cropBoxSize,
                            });

                            const savedState = cropStates[currentIndex];
                            if (savedState && savedState.canvasData && savedState.cropBoxData) {
                                setTimeout(() => {
                                    try {
                                        cropper.setCanvasData(savedState.canvasData);
                                        cropper.setCropBoxData(savedState.cropBoxData);
                                    } catch (error) {
                                        console.warn('Erro ao restaurar cropper state:', error);
                                    }
                                }, 50);
                            }
                            $("#profile-img").show();
                            $("#preview-counter").removeClass('hidden').show().text(`Imagem ${currentIndex + 1} de ${files.filter(f => f.type.startsWith('image/')).length}`);
                        }
                    });
                };

            } else if (fileType.startsWith('video/')) {
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }

                $("#profile-img").hide();
                $("#profile-video").hide();

                videoSource.src = URL.createObjectURL(file);
                video.load();

                video.onloadeddata = () => {
                    $("#profile-video").show();
                };

                $('#prev-btn, #next-btn, #preview-counter').hide();
            }
        }

        function saveCurrentCrop() {
            if (files[currentIndex] && files[currentIndex].type.startsWith('image/') && cropper) {
                cropStates[currentIndex] = {
                    cropBoxData: cropper.getCropBoxData(),
                    canvasData: cropper.getCanvasData()
                };
            }
        }

        $("#media").on('change', function(event) {
            files = Array.from(event.target.files);
            fileDataUrls = new Array(files.length);
            cropStates = new Array(files.length);

            const imageCount = files.filter(f => f.type.startsWith('image/')).length;
            const videoCount = files.filter(f => f.type.startsWith('video/')).length;

            if (videoCount > 1 || (videoCount === 1 && imageCount > 0)) {
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: {
                        message: 'Você pode enviar até 5 imagens ou 1 vídeo.',
                        type: 'error'
                    }
                }));
                $(this).val('');
                files = [];
                $('#profile-img, #profile-video').hide();
                $('#prev-btn, #next-btn, #preview-counter').hide();
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
                return;
            }

            if (imageCount > 5) {
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: {
                        message: 'Você pode enviar até 5 imagens ou 1 vídeo.',
                        type: 'error'
                    }
                }));
                $(this).val('');
                files = [];
                $('#profile-img, #profile-video').hide();
                $('#prev-btn, #next-btn, #preview-counter').hide();
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
                return;
            }

            let loadPromises = files.map((file, index) => {
                return new Promise((resolve) => {
                    if (file.type.startsWith('image/')) {
                        let reader = new FileReader();
                        reader.onload = function(e) {
                            fileDataUrls[index] = e.target.result;
                            resolve();
                        };
                        reader.readAsDataURL(file);
                    } else {
                        fileDataUrls[index] = null; // para vídeos
                        resolve();
                    }
                });
            });

            Promise.all(loadPromises).then(() => {
                currentIndex = 0;
                if (files.length > 0) {
                    $('.img-container, #clear-media').removeClass('hidden');
                    updatePreview();
                }
            });
        });

        $('#prev-btn').on('click', function() {
            saveCurrentCrop();
            if (currentIndex > 0) {
                currentIndex--;
                updatePreview();
            }
        });

        $('#next-btn').on('click', function() {
            saveCurrentCrop();
            if (currentIndex < files.length - 1) {
                currentIndex++;
                updatePreview();
            }
        });

        $("form").on('submit', function(e) {
            e.preventDefault();
            $('#loading-overlay').css('display', 'flex');

            saveCurrentCrop(); // salva o estado atual

            let croppedDataUrls = [];

            // Função assíncrona para processar cada imagem sequencialmente
            async function processCropsSequentially() {
                for (let i = 0; i < files.length; i++) {
                    if (files[i].type.startsWith('image/')) {
                        currentIndex = i;

                        // Atualiza preview e instancia cropper
                        updatePreview();

                        // Aguarda a cropper estar pronta
                        await new Promise((resolve) => {
                            setTimeout(() => {
                                const savedState = cropStates[i];
                                if (savedState && savedState.canvasData && savedState.cropBoxData) {
                                    setTimeout(() => {
                                        try {
                                            cropper.setCanvasData(savedState.canvasData);
                                            cropper.setCropBoxData(savedState.cropBoxData);
                                        } catch (error) {
                                            console.warn('Erro ao restaurar cropper state:', error);
                                        }
                                    }, 50);
                                }

                                // Dá um pequeno delay para garantir que os estados sejam aplicados
                                setTimeout(() => {
                                    const croppedDataUrl = cropper.getCroppedCanvas({
                                        width: 1080,
                                        height: 1080
                                    }).toDataURL('image/jpeg');

                                    croppedDataUrls[i] = croppedDataUrl;
                                    resolve();
                                }, 200); // Ajustável: 100-300ms dependendo do desempenho
                            }, 100);
                        });
                    }
                }
            }

            processCropsSequentially().then(() => {
                // Cria campos ocultos para cada cropped image
                croppedDataUrls.forEach(function(imageData) {
                    if (imageData) {
                        $('<input>').attr({
                            type: 'hidden',
                            name: 'cropped_images[]',
                            value: imageData
                        }).appendTo('form');
                    }
                });

                // Envia o formulário
                e.target.submit();
            });
        });

        function limpaArquivos() {
            $('#media').val('');
            files = [];
            fileDataUrls = [];
            cropStates = [];
            currentIndex = 0;

            if (cropper) {
                cropper.destroy();
                cropper = null;
            }

            $('#profile-img, #profile-video').hide();
            $('#prev-btn, #next-btn, #preview-counter').hide();
            $('.img-container, #clear-media').addClass('hidden');
        }

        $('#clear-media').on('click', limpaArquivos);
    });
</script>