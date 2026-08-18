<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 0; }
        body {
            font-family: Helvetica, Arial, sans-serif;
            background-color: #031427;
            color: #d3e4fe;
            margin: 0;
            padding: 0;
        }
        .frame {
            border: 3px solid #d2bbff;
            margin: 30px;
            padding: 60px;
            text-align: center;
        }
        .label {
            font-size: 12px;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: #d2bbff;
        }
        .title {
            font-size: 40px;
            font-weight: bold;
            margin: 20px 0;
            color: #ffffff;
        }
        .name {
            font-size: 30px;
            color: #d2bbff;
            margin: 30px 0;
        }
        .course {
            font-size: 20px;
            margin-bottom: 30px;
        }
        .meta {
            font-size: 11px;
            color: #ccc3d8;
            margin-top: 60px;
        }
    </style>
</head>
<body>
    <div class="frame">
        <div class="label">Octavia &mdash; Certificate of Completion</div>
        <div class="title">Certificate of Completion</div>
        <p>This certifies that</p>
        <div class="name">{{ $user->name }}</div>
        <p>has successfully completed the course</p>
        <div class="course">{{ $course->title }}</div>
        <div class="meta">
            Certificate No. {{ $certificateNumber }} &mdash; Issued {{ $issuedAt->format('F j, Y') }}
        </div>
    </div>
</body>
</html>
