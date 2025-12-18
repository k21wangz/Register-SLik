<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body { font-family: sans-serif; }
        .page-break { page-break-after: always; }
        .container { text-align: center; }
        img {
            max-width: 100%;
            max-height: 900px;
            margin-top: 20px;
        }
        .header {
            margin-bottom: 20px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
        }
        h2 { margin: 0; }
        p { margin: 5px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Register Permohonan SLIK</h2>
        <p>Nomor: {{ $data['register_number'] }}</p>
        <p>Pemohon: {{ $data['applicant_name'] }}</p>
        <p>Tanggal: {{ $data['date'] }}</p>
    </div>

    @foreach($images as $key => $imagePath)
        @if(!is_array($imagePath))
            <div class="container page-break">
                <h3>{{ ucwords(str_replace('_', ' ', $key)) }}</h3>
                <img src="{{ $imagePath }}" alt="{{ $key }}">
            </div>
        @else
            @foreach($imagePath as $index => $subPath)
                 <div class="container page-break">
                    <h3>Supporting Document {{ $index + 1 }}</h3>
                    <img src="{{ $subPath }}" alt="Supporting Doc">
                </div>
            @endforeach
        @endif
    @endforeach
</body>
</html>
