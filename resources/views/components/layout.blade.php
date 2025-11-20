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

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <x-partials.navigation />
        <main>
            {{ $slot }}
        </main>
        <x-partials.footer />

        <!-- Contact Form JavaScript -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const contactForm = document.getElementById('contactForm');
                if (contactForm) {
                    contactForm.addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        const submitBtn = document.getElementById('contactSubmitBtn');
                        const btnText = document.getElementById('contactBtnText');
                        const spinner = document.getElementById('contactSpinner');
                        const messageDiv = document.getElementById('contactMessage');
                        
                        // Show loading state
                        submitBtn.disabled = true;
                        btnText.textContent = 'Sending...';
                        spinner.classList.remove('hidden');
                        
                        // Get form data
                        const formData = new FormData(contactForm);
                        
                        // Send AJAX request
                        fetch('{{ route("contact.send") }}', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            // Reset button state
                            submitBtn.disabled = false;
                            btnText.textContent = 'Send Message';
                            spinner.classList.add('hidden');
                            
                            // Show message
                            messageDiv.classList.remove('hidden');
                            if (data.success) {
                                messageDiv.className = 'mt-4 p-4 rounded-lg bg-green-100 text-green-800 border border-green-200';
                                messageDiv.textContent = data.message;
                                contactForm.reset();
                            } else {
                                messageDiv.className = 'mt-4 p-4 rounded-lg bg-red-100 text-red-800 border border-red-200';
                                messageDiv.textContent = data.message;
                            }
                            
                            // Hide message after 5 seconds
                            setTimeout(() => {
                                messageDiv.classList.add('hidden');
                            }, 5000);
                        })
                        .catch(error => {
                            // Reset button state
                            submitBtn.disabled = false;
                            btnText.textContent = 'Send Message';
                            spinner.classList.add('hidden');
                            
                            // Show error message
                            messageDiv.classList.remove('hidden');
                            messageDiv.className = 'mt-4 p-4 rounded-lg bg-red-100 text-red-800 border border-red-200';
                            messageDiv.textContent = 'Sorry, there was an error sending your message. Please try again later.';
                            
                            setTimeout(() => {
                                messageDiv.classList.add('hidden');
                            }, 5000);
                        });
                    });
                }
            });

            // Global SweetAlert handler for success/error messages
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#ec4899',
                    timer: 3000,
                    timerProgressBar: true
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: '{{ session('error') }}',
                    confirmButtonColor: '#ec4899'
                });
            @endif

            @if(session('info'))
                Swal.fire({
                    icon: 'info',
                    title: 'Information',
                    text: '{{ session('info') }}',
                    confirmButtonColor: '#ec4899'
                });
            @endif

            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error!',
                    html: '<ul style="text-align: left;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                    confirmButtonColor: '#ec4899'
                });
            @endif
        </script>
    </body>
</html>
