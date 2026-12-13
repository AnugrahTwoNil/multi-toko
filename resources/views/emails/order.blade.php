<p>Halo {{ $order->buyer_name }},</p>
<p>Pembayaran pesanan {{ $order->order_code }} sudah kami terima. Tautan berikut berlaku 7 hari:</p>
<ul>
@foreach ($order->downloadTokens()->with('productFile')->get() as $download)
    <li><a href="{{ route('download', $download->token) }}">{{ $download->productFile->file_name }}</a></li>
@endforeach
</ul>
<p>Sekelik Media</p>
