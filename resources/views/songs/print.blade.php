<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Lyrics: {{ $song->title }}</title>
    <style>
        body {
            font-family: Georgia, 'Times New Roman', serif;
            line-height: 1.65;
            color: #000;
            background-color: #fff;
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
        }
        h1 {
            font-size: 28px;
            margin-bottom: 5px;
            text-align: center;
        }
        .author {
            font-style: italic;
            font-size: 16px;
            color: #555;
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #ccc;
            padding-bottom: 15px;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            margin-top: 30px;
            margin-bottom: 15px;
            text-transform: uppercase;
            border-bottom: 1px dashed #ccc;
            padding-bottom: 5px;
        }
        .lyrics {
            font-size: 15px;
            white-space: pre-line;
            margin-bottom: 40px;
        }
        .print-btn-container {
            text-align: center;
            margin-bottom: 30px;
        }
        .btn-print {
            background-color: #f37021;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
            font-weight: bold;
        }
        .btn-print:hover {
            background-color: #d84315;
        }
        @media print {
            .print-btn-container {
                display: none;
            }
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="print-btn-container">
        <button onclick="window.print()" class="btn-print">Print / Save as PDF</button>
    </div>

    <h1>{{ $song->title }}</h1>
    <div class="author">By {{ $song->author ? $song->author->name : 'Traditional' }}</div>

    <div class="section-title">English Lyrics</div>
    <div class="lyrics">{{ $song->lyrics_english }}</div>

    @if($song->lyrics_telugu)
        <div class="section-title">Telugu Lyrics</div>
        <div class="lyrics" style="font-size: 17px; line-height: 1.8;">{{ $song->lyrics_telugu }}</div>
    @endif

    @if($song->lyrics_translation)
        <div class="section-title">Meaning / Translation</div>
        <div class="lyrics">{{ $song->lyrics_translation }}</div>
    @endif
</body>
</html>
