@include('errors.layout', [
    'code' => $code ?? '500',
    'label' => $label ?? 'Gangguan Layanan',
    'heading' => $heading ?? 'Terjadi Gangguan',
    'description' => $description ?? 'Permintaan belum dapat diselesaikan saat ini.',
])

