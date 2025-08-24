<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pencucian</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <h1 class="text-2xl font-bold mb-2">Terima Kasih, {{ $order->car->customer->name }}!</h1>
            <p class="text-gray-600">Mobil Anda: {{ $order->car->plate_number }} ({{ $order->car->type }})</p>
            <hr class="my-4">

            <div id="status-section">
                <p class="text-lg">Nomor Antrian Anda:</p>
                <p id="queue-number" class="text-5xl font-bold text-blue-600">{{ $order->queue_number ?? '-' }}</p>

                <p class="text-lg mt-4">Status:</p>
                <p id="status-text" class="text-3xl font-semibold text-green-600">{{ $order->status }}</p>
            </div>

            <div id="completed-section" class="hidden text-center">
                <p class="text-3xl font-semibold text-green-600">SELESAI!</p>
                <p class="mt-2">Silakan datang kembali!</p>
            </div>
        </div>
    </div>

    <script type="module">
        // Ambil data order dari PHP ke JS
        const orderId = {{ $order->id }};

        // Dengarkan channel privat untuk order ini
        Echo.private(`order.${orderId}`)
            .listen('OrderStatusUpdated', (e) => {
                console.log('Status baru diterima:', e.order);

                // Update tampilan HTML dengan data baru
                document.getElementById('queue-number').innerText = e.order.queue_number ?? '-';
                document.getElementById('status-text').innerText = e.order.status;

                if (e.order.status === 'COMPLETED') {
                    document.getElementById('status-section').classList.add('hidden');
                    document.getElementById('completed-section').classList.remove('hidden');
                }
            });
    </script>
</body>

</html>
