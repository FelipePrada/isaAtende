<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-terracota-50" x-data="{ openFormPostModal: false, openFormRepostModal: false, openPostModal: false, openPeopleModal: false, openEventoModal: false, openConfirmModal: false }">
        @include('layouts.navigation')

        <!-- Notifications -->
        <x-notifications />

        <x-modals.form-repost @close-modal="openFormRepostModal = false" />
        <x-modals.people-list @close-modal="openPeopleModal = false" />
        <x-modals.post-screen @close-modal="openPostModal = false" />
        <x-modals.evento @close-modal="openEventoModal = false" />
        <x-modals.link-confirm @close-modal="openConfirmModal = false"/>

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>

        <x-btn-suporte />

    </div>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('imageModal', {
                show: false,
                url: '',

                open(event, url) {
                    event.stopPropagation();
                    this.url = url;
                    this.show = true;
                },

                close() {
                    this.show = false;
                    this.url = '';
                },
            });
        });

        function initAutocomplete() {
            const input = document.getElementById('location');
            if (!input) {
                return;
            }
            const autocomplete = new google.maps.places.Autocomplete(input);
            autocomplete.setFields(['geometry', 'formatted_address']);

            autocomplete.addListener('place_changed', () => {
                const place = autocomplete.getPlace();
                if (!place.geometry) {
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: {
                            message: 'Nenhuma localização encontrada!',
                            type: 'error'
                        }
                    }));
                    return;
                }
            });
        }

        function followComponent(userId, isFollowing) {
            return {
                following: isFollowing,
                follow() {
                    fetch(`/follow/${userId}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                            },
                        })
                        .then(res => {
                            if (res.ok) this.following = true;
                        });
                },
                unfollow() {
                    fetch(`/unfollow/${userId}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                            },
                        })
                        .then(res => {
                            if (res.ok) this.following = false;
                        });
                }
            };
        }
    </script>
    <script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAuDKbJprIeQNMTion4_wxnZvGz_CGH2jg&libraries=places&callback=initAutocomplete&loading=async"
        async defer>
    </script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</body>

</html>