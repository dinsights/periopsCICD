<!DOCTYPE html>
<html>
<head>
    <title>Redirecting to File</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            fetch('{{ route('confirm-file-view') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    file_id: {{ $file->id }}
                })
            }).finally(() => {
             // window.location.href = '{{ $file->file_url }}';
              const fileUrl = '{{ $file->file_url }}';
                const ext = fileUrl.split('.').pop().toLowerCase();

                if (ext === 'docx') {
                    // Preview with Google Docs Viewer
                    const googleViewerUrl = 'https://docs.google.com/gview?url=' + encodeURIComponent(fileUrl) + '&embedded=true';
                    window.location.href = googleViewerUrl;
                } else {
                     window.location.href = fileUrl;
                }
            });
        });
    </script>
    <style>
        body { margin: 0; padding: 0; }
    </style>
</head>
<body></body>
</html>





<!-- <!DOCTYPE html>
<html>
<head>
    <title>Confirm File Preview</title>
</head>
<body style="font-family: sans-serif; text-align: center; padding-top: 80px;">
    <h2>You're about to view a file</h2>
    <p>Please confirm you want to view this file. This helps us protect your data and track access securely.</p>

    <form method="POST" action="{{ route('confirm-file-view') }}">
        @csrf
        <input type="hidden" name="file_id" value="{{ $file->id }}">
        <button type="submit" style="padding: 10px 20px; background-color: #3490dc; color: white; border: none; border-radius: 5px; font-size: 16px;">
            View File
        </button>
    </form>
</body>
</html> -->

 