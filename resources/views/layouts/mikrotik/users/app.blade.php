<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Load Google Font Inter & JetBrains Mono -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">
    <!-- Load Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        html { -webkit-text-size-adjust: 100%; }
        body { overscroll-behavior-y: contain; }
        #checkoutPanel, #paymentInstructionModal > div:last-child { -webkit-overflow-scrolling: touch; }
        @media (max-width: 639px) {
            #checkoutModal, #paymentInstructionModal { align-items: flex-end; }
            #checkoutPanel { width: 100%; border-left: 0; border-right: 0; border-bottom: 0; }
            #paymentMethodsContainer label { align-items: flex-start; }
            #paymentMethodsContainer label > div:last-child { margin-left: auto; }
        }
        @media (prefers-reduced-motion: reduce) {
            #checkoutPanel, #checkoutBackdrop { transition-duration: 0.01ms !important; }
        }
    </style>
</head>
@yield('content')
</html>